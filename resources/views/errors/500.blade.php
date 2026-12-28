<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terjadi Gangguan — {{ config('quenchless.name', 'Quenchless Music') }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(ellipse 60% 45% at 50% 15%, rgba(201, 160, 92, 0.12), transparent 70%), #0E0E10;
            color: #F5F2EB;
            font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
            padding: 24px;
            text-align: center;
        }
        .card { max-width: 480px; }
        .code { font-size: 12px; font-weight: 600; letter-spacing: 0.24em; text-transform: uppercase; color: #C9A05C; }
        h1 { margin-top: 12px; font-size: 32px; line-height: 1.15; font-family: Georgia, serif; }
        p { margin-top: 14px; font-size: 15px; line-height: 1.6; color: #A8A59E; }
        .actions { margin-top: 28px; display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
        a {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 11px 22px; border-radius: 999px; font-size: 14px; font-weight: 600; text-decoration: none;
        }
        .primary { background: linear-gradient(135deg, #DFBA78, #C9A05C); color: #12100C; }
        .secondary { border: 1px solid rgba(255,255,255,0.18); color: #F5F2EB; }
    </style>
</head>
<body>
    <main class="card">
        <p class="code">Error 500</p>
        <h1>Sedang ada gangguan teknis</h1>
        <p>Maaf, server mengalami kendala sementara saat memuat halaman ini. Silakan muat ulang beberapa saat lagi atau kembali ke beranda.</p>
        <div class="actions">
            <a href="/" class="primary">Kembali ke Beranda</a>
            <a href="javascript:location.reload()" class="secondary">Muat Ulang</a>
        </div>
    </main>
</body>
</html>
