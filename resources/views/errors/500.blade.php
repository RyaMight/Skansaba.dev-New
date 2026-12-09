<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gangguan Server (500) - Skansaba.dev</title>
    <style>
        :root { color-scheme: light dark; --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --muted: #64748b; --border: #e2e8f0; --primary: #0284c7; }
        @media (prefers-color-scheme: dark) { :root { --bg: #030712; --card: #111827; --text: #f8fafc; --muted: #94a3b8; --border: #1f2937; } }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; background: var(--bg); color: var(--text); font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
        .card { width: 100%; max-width: 440px; padding: 32px; background: var(--card); border: 1px solid var(--border); border-radius: 16px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08); text-align: center; }
        .code { display: inline-block; margin-bottom: 14px; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; letter-spacing: 0.06em; background: rgba(245, 158, 11, 0.14); color: #d97706; }
        h1 { margin: 0 0 8px; font-size: 22px; line-height: 1.3; }
        p { margin: 0 0 24px; color: var(--muted); font-size: 14px; line-height: 1.6; }
        .actions { display: flex; flex-direction: column; gap: 10px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; width: 100%; padding: 11px 16px; border-radius: 10px; border: 1px solid transparent; font-size: 14px; font-weight: 700; text-decoration: none; cursor: pointer; transition: opacity 0.15s ease; }
        .btn:hover { opacity: 0.88; }
        .btn-primary { background: var(--primary); color: #ffffff; }
        .btn-secondary { background: transparent; border-color: var(--border); color: var(--text); }
    </style>
</head>
<body>
    <main class="card">
        <span class="code">ERROR 500</span>
        <h1>Terjadi Gangguan Sistem</h1>
        <p>Maaf, server sedang mengalami kendala sementara saat memproses permintaan Anda. Silakan coba beberapa saat lagi.</p>
        <div class="actions">
            <button type="button" class="btn btn-primary" onclick="window.location.reload()">Coba Lagi</button>
            <a href="{{ url('/') }}" class="btn btn-secondary">Kembali ke Beranda</a>
        </div>
    </main>
</body>
</html>
