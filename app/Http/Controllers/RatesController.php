<?php

namespace App\Http\Controllers;

use App\Services\FrankfurterRateService;
use Illuminate\View\View;

class RatesController extends Controller
{
    public function __invoke(FrankfurterRateService $rates): View
    {
        $payload = $rates->halfYearSeries();
        $usd = $payload['series']['USD'];
        $eur = $payload['series']['EUR'];

        return view('rates', [
            'start' => $payload['start'],
            'end' => $payload['end'],
            'source' => $payload['source'],
            'usd' => $usd,
            'eur' => $eur,
            'fxJson' => json_encode([
                'usd' => [
                    'label' => $usd['label'],
                    'labels' => $usd['labels'],
                    'values' => $usd['values'],
                ],
                'eur' => [
                    'label' => $eur['label'],
                    'labels' => $eur['labels'],
                    'values' => $eur['values'],
                ],
            ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);
    }
}
