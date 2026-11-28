<?php

namespace App\Services;

use App\Models\FxRate;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FrankfurterRateService
{
    private const API_BASE = 'https://api.frankfurter.dev/v1';

    /** @var list<string> */
    private const BASES = ['USD', 'EUR'];

    private const QUOTE = 'JPY';

    /**
     * Ensure the last ~6 months of daily rates are cached, then return chart series.
     *
     * @return array{
     *     start: string,
     *     end: string,
     *     source: string,
     *     series: array<string, array{label: string, base: string, labels: list<string>, values: list<float|null>}>
     * }
     */
    public function halfYearSeries(): array
    {
        $end = Carbon::today();
        $start = $end->copy()->subMonthsNoOverflow(6);

        foreach (self::BASES as $base) {
            $this->syncRange($base, $start, $end);
        }

        $labels = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $labels[] = $cursor->toDateString();
            $cursor->addDay();
        }

        $meta = [
            'USD' => '円ドル (USD/JPY)',
            'EUR' => '円ユーロ (EUR/JPY)',
        ];

        $series = [];
        foreach ($meta as $base => $label) {
            $rows = FxRate::query()
                ->where('base', $base)
                ->where('quote', self::QUOTE)
                ->whereBetween('rate_date', [$start->toDateString(), $end->toDateString()])
                ->orderBy('rate_date')
                ->get(['rate_date', 'rate'])
                ->keyBy(fn (FxRate $rate) => $rate->rate_date->toDateString());

            $values = [];
            foreach ($labels as $date) {
                $values[] = isset($rows[$date]) ? (float) $rows[$date]->rate : null;
            }

            $series[$base] = [
                'label' => $label,
                'base' => $base,
                'labels' => $labels,
                'values' => $values,
            ];
        }

        return [
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'source' => 'Frankfurter API (ECB reference rates) — https://www.frankfurter.app',
            'series' => $series,
        ];
    }

    private function syncRange(string $base, Carbon $start, Carbon $end): void
    {
        $existingCount = FxRate::query()
            ->where('base', $base)
            ->where('quote', self::QUOTE)
            ->whereBetween('rate_date', [$start->toDateString(), $end->toDateString()])
            ->count();

        $latestCached = FxRate::query()
            ->where('base', $base)
            ->where('quote', self::QUOTE)
            ->max('rate_date');

        // Refresh when empty, sparse, or missing recent business-day data.
        $needsRefresh = $existingCount < 80
            || $latestCached === null
            || Carbon::parse($latestCached)->lt($end->copy()->subWeekdays(3));

        if (! $needsRefresh) {
            return;
        }

        $url = sprintf(
            '%s/%s..%s?from=%s&to=%s',
            self::API_BASE,
            $start->toDateString(),
            $end->toDateString(),
            $base,
            self::QUOTE,
        );

        $response = Http::timeout(30)->acceptJson()->get($url);

        if (! $response->successful()) {
            Log::warning('Frankfurter API request failed', [
                'base' => $base,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return;
        }

        /** @var array<string, array<string, float|int>> $rates */
        $rates = $response->json('rates') ?? [];

        if ($rates === []) {
            return;
        }

        $now = now();
        $rows = [];
        foreach ($rates as $date => $quotes) {
            if (! isset($quotes[self::QUOTE])) {
                continue;
            }

            $rows[] = [
                'rate_date' => $date,
                'base' => $base,
                'quote' => self::QUOTE,
                'rate' => $quotes[self::QUOTE],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::transaction(function () use ($rows) {
            foreach (array_chunk($rows, 100) as $chunk) {
                FxRate::query()->upsert(
                    $chunk,
                    ['rate_date', 'base', 'quote'],
                    ['rate', 'updated_at'],
                );
            }
        });
    }
}
