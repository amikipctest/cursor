<?php

namespace Tests\Feature;

use App\Models\FxRate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RatesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_rates_page_renders_charts_from_cached_or_fetched_data(): void
    {
        Http::fake([
            'api.frankfurter.dev/*' => Http::response([
                'amount' => 1.0,
                'base' => 'USD',
                'start_date' => now()->subMonths(6)->toDateString(),
                'end_date' => now()->toDateString(),
                'rates' => [
                    now()->subDays(10)->toDateString() => ['JPY' => 150.12],
                    now()->subDays(5)->toDateString() => ['JPY' => 151.34],
                    now()->subDay()->toDateString() => ['JPY' => 152.01],
                ],
            ], 200),
        ]);

        // Seed EUR rows so the page still has series even if one HTTP fake path is shared.
        FxRate::query()->create([
            'rate_date' => now()->subDays(3)->toDateString(),
            'base' => 'EUR',
            'quote' => 'JPY',
            'rate' => 175.5,
        ]);

        $response = $this->get('/rates');

        $response->assertOk();
        $response->assertSee('円ドル', false);
        $response->assertSee('円ユーロ', false);
        $response->assertSee('usdChart', false);
        $response->assertSee('eurChart', false);
        $response->assertSee('chart.js', false);
    }
}
