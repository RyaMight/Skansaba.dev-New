<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Kedaluwarsa - Skansaba.dev</title>
    <style>
        :root {
            color-scheme: light dark;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --primary: #0284c7;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0f172a;
                --card: #111827;
                --text: #f8fafc;
                --muted: #94a3b8;
                --border: #1f2937;
            }
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: var(--bg);
            color: var(--text);
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .card {
            width: 100%;
            max-width: 440px;
            padding: 32px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            text-align: center;
        }

        .icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: rgba(245, 158, 11, 0.12);
            color: #d97706;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 22px;
            line-height: 1.3;
        }

        p {
            margin: 0 0 24px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 11px 16px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: opacity 0.15s ease;
        }

        .btn:hover { opacity: 0.88; }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-secondary {
            background: transparent;
            border-color: var(--border);
            color: var(--text);
        }

        .hint {
            margin: 18px 0 0;
            font-size: 12px;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="icon" aria-hidden="true">
            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 4h.01M5 20h14a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.27 17A2 2 0 005 20z"/>
            </svg>
        </div>

        <h1>Halaman sudah kedaluwarsa</h1>
        <p>
            Sesi halaman login kamu sudah tidak valid. Ini biasanya terjadi karena halaman
            dibiarkan terbuka terlalu lama atau cookie sesi berubah. Muat ulang halaman,
            lalu coba login lagi.
        </p>

        <div class="actions">
            <button type="button" class="btn btn-primary" onclick="window.location.reload()">
                Muat Ulang Halaman
            </button>
            <a href="{{ url('/login') }}" class="btn btn-secondary">Kembali ke Login</a>
        </div>

        <p class="hint">
            Jika masih gagal, hapus cookie situs ini atau buka halaman dalam mode incognito.
        </p>
    </main>
</body>
</html>
