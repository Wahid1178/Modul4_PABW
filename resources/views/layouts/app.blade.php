<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RuangPadang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body { margin:0; font-family: Arial, sans-serif; background:white; color:#333; }
        header { background:#007b8b; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
        header h2 { margin:0; }
        nav a { color:white; text-decoration:none; margin:0 10px; }
        nav a:hover { text-decoration:underline; }
        main { padding:20px; }
        footer { background:#f1f1f1; text-align:center; padding:10px; margin-top:40px; color:#555; }
    </style>
</head>
<body>
    <header>
        <h2>RuangPadang</h2>
        <nav>
            <a href="/">Beranda</a>
            <a href="/tentang">Tentang</a>
            <a href="/kontak">Kontak</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} RuangPadang</p>
    </footer>
</body>
</html>