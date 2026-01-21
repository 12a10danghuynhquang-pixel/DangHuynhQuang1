<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Portfolio cá nhân - @yield('title')</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        header, footer { background: #f2f2f2; padding: 15px; }
        nav a { margin-right: 15px; text-decoration: none; }
    </style>
</head>
<body>

<header>
    <h2>Portfolio cá nhân</h2>
    <nav>
        <a href="{{ route('portfolio.home') }}">Trang chủ</a>
        <a href="{{ route('portfolio.projects') }}">Dự án</a>
        <a href="{{ route('portfolio.contact') }}">Liên hệ</a>
    </nav>
</header>

<hr>

<main>
    @yield('content')
</main>

<hr>

<footer>
    <p>© 2026 - Portfolio cá nhân</p>
</footer>

</body>
</html>
