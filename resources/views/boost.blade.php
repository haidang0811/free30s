<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="index,follow">

<title>Free30s – Gửi yêu cầu tăng view TikTok miễn phí, nhanh & an toàn</title>
<meta name="description" content="ree30s giúp bạn tăng view TikTok miễn phí 100%, view lên ngay lập tức, không giới hạn lượt gửi, không quảng cáo làm phiền, dễ sử dụng và an toàn.">

<!-- Canonical -->
<link rel="canonical" href="https://free30s.com/boost">

<!-- Favicon -->
<link rel="icon" href="https://free30s.com/favicon.ico">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="Free30s">
<meta property="og:title" content="Free30s – Tăng view TikTok miễn phí">
<meta property="og:description" content="Gửi yêu cầu tăng view TikTok miễn phí 100%, nhanh, an toàn, không quảng cáo.">
<meta property="og:url" content="https://free30s.com/boost">
<meta property="og:image" content="https://free30s.com/og-image.jpg">

</head>
<body class="p-5">
  <main class="container">
    <header class="mb-4">
      <h1 class="h3">Gửi yêu cầu tăng view TikTok</h1>
      <p class="text-muted mb-0">Miễn phí 100% • Xử lý nhanh • Không quảng cáo làm phiền</p>
    </header>

    <section aria-labelledby="boost-form">
      <h2 id="boost-form" class="visually-hidden">Form gửi yêu cầu tăng view</h2>
      <form method="POST" action="/boost" novalidate>
        @csrf
        <div class="mb-3">
          <label for="link" class="form-label">Link video TikTok</label>
          <input
            type="url"
            id="link"
            name="link"
            class="form-control"
            inputmode="url"
            placeholder="https://www.tiktok.com/@user/video/123..."
            pattern="https?://([a-z]+\.)?tiktok\.com/.+"
            required
            aria-describedby="linkHelp">
          <div id="linkHelp" class="form-text">Dán đường dẫn video TikTok hợp lệ.</div>
        </div>

        <div class="mb-3">
          <label for="quantity" class="form-label">Số lượng view</label>
          <input
            type="number"
            id="quantity"
            name="quantity"
            class="form-control"
            min="100"
            step="100"
            placeholder="Ví dụ: 1000"
            required
          >
        </div>

        <button type="submit" class="btn btn-primary">Gửi yêu cầu</button>
      </form>
    </section>
  </main>

  <!-- JS (nếu cần) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
