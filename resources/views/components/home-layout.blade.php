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
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="https://free30s.com/">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <meta name="description" content="Free30s.com là hệ thống tăng view TikTok miễn phí 100%. Tăng view nhanh chóng, không quảng cáo, không cần đăng ký tài khoản. Trải nghiệm ngay hôm nay!">
    <!-- Các thẻ meta khác -->
    <meta property="og:title" content="Free30s - Tăng view TikTok miễn phí">
    <meta property="og:description" content="Free30s.com giúp bạn tăng view TikTok miễn phí, nhanh chóng, an toàn và không phiền toái.">
    <meta property="og:url" content="https://free30s.com/">
    <meta property="og:type" content="website">
    <!-- <meta property="og:image" content="https://free30s.com/images/preview.png"> -->

    <title>Tăng view video TikTok miễn phí – Free TikTok views</title>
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


    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Free30s",
  "url": "https://free30s.com/",
  "logo": "https://free30s.com/logo.png",
  "sameAs": [
    "https://www.facebook.com/free30s", 
    "https://www.tiktok.com/@free30s"
  ],
  "contactPoint": [{
    "@type": "ContactPoint",
    "contactType": "customer support",
    "email": "support@free30s.com",
    "telephone": "+84-948-924-773",
    "areaServed": "VN",
    "availableLanguage": ["vi","en"]
  }],
  "foundingDate": "2025",
  "address": {
    "@type": "PostalAddress",
    "addressCountry": "VN"
  }
}
</script>
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"WebSite",
  "url":"https://free30s.com/",
  "name":"Free30s",
  "potentialAction":{
    "@type":"SearchAction",
    "target":"https://free30s.com/search?q={query}",
    "query-input":"required name=query"
  }
}
</script>

<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"BreadcrumbList",
  "itemListElement":[
    {"@type":"ListItem","position":1,"name":"Trang chủ","item":"https://free30s.com/"},
    {"@type":"ListItem","position":2,"name":"Dịch vụ","item":"https://free30s.com/services"},
    {"@type":"ListItem","position":3,"name":"Đặt đơn TikTok VIP","item":"https://free30s.com/tiktok-vip"}
  ]
}
</script>

<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"Service",
  "name":"Tăng View TikTok VIP",
  "serviceType":"TikTok Views Boost",
  "brand":{"@type":"Brand","name":"Free30s"},
  "provider":{"@type":"Organization","name":"Free30s","url":"https://free30s.com/"},
  "areaServed":"VN",
  "description":"Dịch vụ tăng view TikTok nhanh, ổn định, không yêu cầu đăng ký tài khoản.",
  "termsOfService":"https://free30s.com/terms",
  "offers":{
    "@type":"Offer",
    "url":"https://free30s.com/tiktok-vip",
    "priceCurrency":"VND",
    "price":"10000",
    "priceValidUntil":"2026-12-31",
    "availability":"https://schema.org/InStock"
  },
  "hasMerchantReturnPolicy":{
    "@type":"MerchantReturnPolicy",
    "returnPolicyCategory":"https://schema.org/NoReturnsAccepted"
  }
}
</script>
</head>


<body class="font-sans antialiased" style="background: #f0f0f0;">
    <div class="">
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

