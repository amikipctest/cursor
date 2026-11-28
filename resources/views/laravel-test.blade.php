<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Test Page</title>
    <style>
        :root {
            --bg: #0f172a;
            --fg: #f8fafc;
            --accent: #38bdf8;
            --muted: #94a3b8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: "Segoe UI", system-ui, sans-serif;
            background:
                radial-gradient(circle at 20% 20%, #1e3a5f 0%, transparent 45%),
                radial-gradient(circle at 80% 70%, #0c4a6e 0%, transparent 40%),
                var(--bg);
            color: var(--fg);
            padding: 2rem;
        }
        main {
            max-width: 40rem;
            text-align: center;
        }
        h1 {
            font-size: clamp(2rem, 6vw, 3.25rem);
            letter-spacing: -0.03em;
            margin-bottom: 0.75rem;
        }
        h1 span { color: var(--accent); }
        p {
            color: var(--muted);
            font-size: 1.125rem;
            line-height: 1.6;
        }
        .meta {
            margin-top: 1.5rem;
            font-size: 0.95rem;
            color: var(--accent);
        }
    </style>
</head>
<body>
    <main>
        <h1><span>Laravel</span> Test Page</h1>
        <p>This is the Laravel scaffold verification page for the cursor repository.</p>
        <p class="meta">Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</p>
    </main>
</body>
</html>
