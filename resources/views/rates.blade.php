<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>為替チャート — 円ドル / 円ユーロ（過去6ヶ月）</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js" defer></script>
    <style>
        :root {
            --bg: #0b1220;
            --panel: #121a2b;
            --fg: #f1f5f9;
            --muted: #94a3b8;
            --usd: #38bdf8;
            --eur: #fbbf24;
            --line: rgba(148, 163, 184, 0.25);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            font-family: "Hiragino Sans", "Noto Sans JP", "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at 12% 8%, #1e3a5f 0%, transparent 42%),
                radial-gradient(circle at 88% 90%, #312e81 0%, transparent 38%),
                var(--bg);
            color: var(--fg);
            padding: 1.5rem clamp(1rem, 3vw, 2.5rem) 2.5rem;
        }
        header {
            max-width: 1100px;
            margin: 0 auto 1.5rem;
        }
        h1 {
            font-size: clamp(1.6rem, 3.5vw, 2.2rem);
            letter-spacing: -0.02em;
            margin-bottom: 0.4rem;
        }
        .sub {
            color: var(--muted);
            font-size: 0.98rem;
            line-height: 1.55;
        }
        .sub a { color: var(--usd); }
        .grid {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            gap: 1.25rem;
        }
        .panel {
            background: color-mix(in srgb, var(--panel) 92%, transparent);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 1rem 1rem 0.75rem;
        }
        .panel h2 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        .panel h2 .tag {
            display: inline-block;
            margin-left: 0.45rem;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--muted);
            vertical-align: middle;
        }
        .chart-wrap {
            position: relative;
            height: min(340px, 52vw);
        }
        footer {
            max-width: 1100px;
            margin: 1.25rem auto 0;
            color: var(--muted);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>為替レート（過去約6ヶ月）</h1>
        <p class="sub">
            期間: {{ $start }} 〜 {{ $end }}　／　
            データ: <a href="https://www.frankfurter.app" rel="noopener" target="_blank">Frankfurter / ECB</a>
        </p>
    </header>

    <div class="grid">
        <section class="panel" aria-labelledby="usd-title">
            <h2 id="usd-title">円ドル <span class="tag">USD → JPY</span></h2>
            <div class="chart-wrap">
                <canvas id="usdChart" role="img" aria-label="円ドル為替チャート"></canvas>
            </div>
        </section>

        <section class="panel" aria-labelledby="eur-title">
            <h2 id="eur-title">円ユーロ <span class="tag">EUR → JPY</span></h2>
            <div class="chart-wrap">
                <canvas id="eurChart" role="img" aria-label="円ユーロ為替チャート"></canvas>
            </div>
        </section>
    </div>

    <footer>
        平日のECB参照レートです（土日・祝は欠損し得ます）。ローカルDBにキャッシュして再読込を高速化しています。
    </footer>

    <script>
        window.__FX__ = {!! $fxJson !!};

        document.addEventListener('DOMContentLoaded', () => {
            const fx = window.__FX__;
            const commonOptions = (color) => ({
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        labels: { color: '#cbd5e1' },
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const v = ctx.parsed.y;
                                return v == null ? 'データなし' : `${ctx.dataset.label}: ${v.toFixed(2)} 円`;
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#94a3b8',
                            maxTicksLimit: 8,
                            maxRotation: 0,
                        },
                        grid: { color: 'rgba(148,163,184,0.12)' },
                    },
                    y: {
                        ticks: {
                            color: '#94a3b8',
                            callback: (v) => `${v} 円`,
                        },
                        grid: { color: 'rgba(148,163,184,0.12)' },
                    },
                },
                elements: {
                    point: { radius: 0, hitRadius: 6, hoverRadius: 3 },
                    line: { borderWidth: 2, borderColor: color, tension: 0.15 },
                },
            });

            const makeChart = (canvasId, series, color) => {
                const ctx = document.getElementById(canvasId);
                if (!ctx || typeof Chart === 'undefined') return;
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: series.labels,
                        datasets: [{
                            label: series.label,
                            data: series.values,
                            spanGaps: true,
                            backgroundColor: color + '33',
                            fill: true,
                        }],
                    },
                    options: commonOptions(color),
                });
            };

            makeChart('usdChart', fx.usd, '#38bdf8');
            makeChart('eurChart', fx.eur, '#fbbf24');
        });
    </script>
</body>
</html>
