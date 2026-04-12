<x-home-layout>
  <div class="container py-5">
    <div class="text-center">
      <div class="display-1 fw-bold">404</div>
      <h1 class="h4 mt-3">Ôi… trang bạn tìm không tồn tại</h1>
      <p class="text-muted">Đường dẫn có thể đã bị đổi tên hoặc chưa bao giờ tồn tại.</p>

      <div class="d-flex gap-2 justify-content-center mt-3">
        <a href="{{ url('/') }}" class="btn btn-primary">
          <i class="bi bi-house-door"></i> Về trang chủ
        </a>
      </div>

    </div>
  </div>

  <script>
    setTimeout(function () {
      window.location.href = "{{ url('/') }}";
    }, 10000); // 10 seconds
  </script>
</x-home-layout>
