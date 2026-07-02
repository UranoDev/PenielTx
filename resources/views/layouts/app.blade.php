<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="@yield('meta_description', setting('site_description', 'Iglesia Cristiana Peniel Tequisquiapan - Un lugar para conocer a Dios y caminar en comunidad.'))">
    <meta name="keywords" content="@yield('meta_keywords', 'iglesia, cristiana, peniel, tequisquiapan, queretaro, biblia, fe, comunidad')">
    <meta name="author" content="{{ setting('site_name', 'Iglesia Cristiana Peniel Tequisquiapan') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="@yield('title') | {{ setting('site_name_short', 'Peniel') }}">
    <meta property="og:description" content="@yield('meta_description', setting('site_description', 'Iglesia Cristiana Peniel Tequisquiapan - Un lugar para conocer a Dios y caminar en comunidad.'))">
    <meta property="og:image" content="@yield('meta_image', function_exists('setting') && setting('site_logo') ? asset(setting('site_logo')) : asset('logo.jpeg'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ request()->url() }}">
    <meta property="twitter:title" content="@yield('title') | {{ setting('site_name_short', 'Peniel') }}">
    <meta property="twitter:description" content="@yield('meta_description', setting('site_description', 'Iglesia Cristiana Peniel Tequisquiapan - Un lugar para conocer a Dios y caminar en comunidad.'))">
    <meta property="twitter:image" content="@yield('meta_image', function_exists('setting') && setting('site_logo') ? asset(setting('site_logo')) : asset('logo.jpeg'))">

    <title>@yield('title') | {{ setting('site_name_short', 'Peniel') }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ setting('site_favicon', asset('favicon.ico')) }}" type="image/x-icon">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-[#111827] bg-white">
    @include('layouts.partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('layouts.partials.footer')

    <!-- Mobile Menu Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('menu-icon');

            if (btn && menu) {
                btn.addEventListener('click', function () {
                    menu.classList.toggle('hidden');
                    if (icon) {
                        if (menu.classList.contains('hidden')) {
                            icon.className = 'fa-solid fa-bars text-2xl';
                        } else {
                            icon.className = 'fa-solid fa-xmark text-2xl';
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
