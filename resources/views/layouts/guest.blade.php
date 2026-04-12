<!DOCTYPE html>
<html lang="vi">

<head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-KRL5HVMQYH"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-KRL5HVMQYH');
</script>
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tăng view video TikTok miễn phí – Free TikTok views</title>

    <meta name="description" content="Free30s.com là hệ thống tăng view TikTok miễn phí 100%. Tăng view nhanh chóng, không quảng cáo, không cần đăng ký tài khoản. Trải nghiệm ngay hôm nay!">

    <!-- Các thẻ meta khác -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="canonical" href="https://free30s.com/">
    <meta property="og:title" content="Free30s - Tăng view TikTok miễn phí">
    <meta property="og:description" content="Free30s.com giúp bạn tăng view TikTok miễn phí, nhanh chóng, an toàn và không phiền toái.">
    <meta property="og:url" content="https://free30s.com/">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://free30s.com/favicon.ico">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/my-css.css') }}?ver={{ rand() }}">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/my-js.js') }}"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body class="font-sans antialiased" style="background: #f0f0f0;">
    <div class="min-h-screen ">
        @props(['currentConfig' => null])
        @include('layouts.menu-top', ['currentConfig' => $currentConfig])
        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
        @include('layouts.footer')
    </div>
</body>



</html>