<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a href="{{ route('home') }}">
    <img src="{{ asset('img/ImgL1.jpg') }}" alt="شعار التدريب" style="height: 50px;">
</a>

            <ul class="nav-links">
                <li><a href="{{ route('home') }}">الرئيسية</a></li>
                <li><a href="{{ route('about') }}">من نحن</a></li>
                <li><a href="{{ route('internship') }}">التدريب</a></li>
                <li><a href="{{ route('apply') }}">سجّل</a></li>
                <li><a href="{{ route('contact') }}">تواصل معنا</a></li>
            </ul>
        </div>
    </nav>

    <main class="content">
        @yield('content')
    </main>

    <footer class="footer">
        <p> © 2025 بانوراما القصيم | جميع الحقوق محفوظة </p>
    </footer>

</body>
</html>
