{{-- resources/views/tiktok_orders_vip/create.blade.php --}}
<x-home-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Đặt đơn TikTok VIP</h2>
    </x-slot>

    <div class="text-center" style="margin: 12px">
        <!-- Tiêu đề -->
        <h2 class="mb-3" style="font-size: 24px;">
        MUA VIEW          
        </h2>
    </div>

    <div class="py-6 form-box">
        <div class="max-w-2xl mx-auto">
            @if (session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form id="vip-order-form" method="POST" action="{{ route('tiktok-orders-vip.store') }}" novalidate>
                        @csrf

                        {{-- Link TikTok --}}
                        <div class="mb-3">
                            <label class="form-label">Link TikTok <span class="text-danger">*</span></label>
                            <input type="url" name="link" id="tiktok-link" class="form-control"
                                placeholder="https://www.tiktok.com/@user/video/..." required>
                            <div id="link-error" class="text-danger small mt-1" style="display:none;"></div>
                            @error('link')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>

                        {{-- Số view --}}
                        <div class="mb-3">
                            <label class="form-label">Số view <span class="text-danger">*</span></label>
                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                min="100"
                                step="100"
                                class="form-control"
                                value="100"
                                inputmode="numeric"
                                required>
                            @error('quantity')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>

                        {{-- QUICK TAGS --}}
                        <div class="mt-2 d-flex flex-wrap gap-2" id="quick-qty">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill qty-chip" data-qty="1000">1K</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill qty-chip" data-qty="2000">2K</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill qty-chip" data-qty="10000">10K</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill qty-chip" data-qty="20000">20K</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill qty-chip" data-qty="50000">50K</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill qty-chip" data-qty="100000">100K</button>
                        </div>

                        {{-- Tổng xu --}}
                        <div class="mb-3 mt-3">
                            <strong>Tổng xu:</strong> <span id="total-xu">50</span>
                        </div>
                        <input type="hidden" name="order_type" value="paid">

                        <button type="submit" class="btn btn-primary w-100">Đặt đơn VIP</button>
                    </form>

                    <hr style="margin-top:12px">
                    <div class="text-center" style="padding: 12px;">
                    <p class="fw-semibold mb-2">
                        <span>Nạp xu để sử dụng dịch vụ Không giới hạn!</span>
                    </p>
                    <a href="{{ route('upgrade') }}" class="btn btn-warning fw-semibold">
                        Nạp xu ngay
                    </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-home-layout>

<script>
    (() => {
        const form = document.getElementById('vip-order-form');
        const linkInput = document.getElementById('tiktok-link');
        const linkErrorEl = document.getElementById('link-error');
        const quantityEl = document.getElementById('quantity');
        const totalXuEl = document.getElementById('total-xu');

        // Đơn giá xu / 1 view
        const UNIT_XU = 0.5;

        const nf = new Intl.NumberFormat('vi-VN', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        });

        function calcTotal() {
            const q = parseInt(quantityEl.value, 10) || 0;
            const total = q * UNIT_XU;
            totalXuEl.textContent = Number.isInteger(total) ?
                nf.format(total) :
                total.toFixed(2).replace(/\.?0+$/, '');
        }

        // Chuẩn hoá quantity về bội 100, min = 100
        function normalizeQuantity() {
            let v = parseInt(quantityEl.value || '0', 10);
            if (!Number.isFinite(v) || v < 100) v = 100;
            if (v % 100 !== 0) v = Math.round(v / 100) * 100;
            quantityEl.value = v;
            calcTotal();
            return v;
        }

        // TikTok patterns
        const patterns = [
            /^https?:\/\/(www\.)?tiktok\.com\/@[\w\.\-]+\/video\/\d+(?:[\/\?#].*)?$/i,
            /^https?:\/\/(vm|vt)\.tiktok\.com\/[A-Za-z0-9._-]+\/?(?:\?.*)?$/i,
            /^https?:\/\/(www\.)?tiktok\.com\/t\/[A-Za-z0-9._-]+\/?(?:\?.*)?$/i,
            /^https?:\/\/m\.tiktok\.com\/v\/\d+\.html(?:\?.*)?$/i,
        ];
        const isValidTikTokLink = (url) => patterns.some(rx => rx.test(url.trim()));

        function showLinkError(msg) {
            linkErrorEl.style.display = 'block';
            linkErrorEl.textContent = msg;
            linkInput.classList.add('is-invalid');
        }

        function clearLinkError() {
            linkErrorEl.style.display = 'none';
            linkErrorEl.textContent = '';
            linkInput.classList.remove('is-invalid');
        }

        // Validate link realtime (KHÔNG chặn gõ)
        linkInput.addEventListener('input', () => {
            const val = linkInput.value.trim();
            if (!val) {
                clearLinkError();
                return;
            }
            isValidTikTokLink(val) ?
                clearLinkError() :
                showLinkError('Link TikTok không hợp lệ. Hãy dùng link video hoặc link rút gọn vm/vt/t của TikTok.');
        });

        // Khi đang gõ: chỉ tính tổng (không ép bội 100)
        quantityEl.addEventListener('input', calcTotal);

        // Khi rời ô: chuẩn hoá về bội 100
        quantityEl.addEventListener('blur', normalizeQuantity);

        // Khởi tạo tổng
        calcTotal();

        // QUICK TAGS: set số và chuẩn hoá ngay
        document.getElementById('quick-qty')?.addEventListener('click', (e) => {
            const btn = e.target.closest('.qty-chip');
            if (!btn) return;
            const qty = parseInt(btn.dataset.qty, 10);
            if (Number.isFinite(qty)) {
                quantityEl.value = qty;
                normalizeQuantity();
                quantityEl.focus();
            }
        });

        // Chặn submit nếu link sai; chuẩn hoá quantity trước khi gửi
        form.addEventListener('submit', (e) => {
            const val = linkInput.value.trim();
            if (!isValidTikTokLink(val)) {
                e.preventDefault();
                showLinkError('Link TikTok không hợp lệ. Vui lòng kiểm tra lại.');
                linkInput.focus();
                return;
            }
            normalizeQuantity();
        });
    })();
    // QUICK TAGS highlight active
    document.getElementById('quick-qty')?.addEventListener('click', (e) => {
        const btn = e.target.closest('.qty-chip');
        if (!btn) return;
        // bỏ active cũ
        document.querySelectorAll('.qty-chip').forEach(b => b.classList.remove('active'));
        // gán active cho nút vừa bấm
        btn.classList.add('active');

        const qty = parseInt(btn.dataset.qty, 10);
        if (Number.isFinite(qty)) {
            quantityEl.value = qty;
            normalizeQuantity();
            quantityEl.focus();
        }
    });

</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Service",
      "@id": "https://free30s.com/tang-view-tiktok#service",
      "name": "Tăng View TikTok",
      "provider": { "@id": "https://free30s.com/#org" },
      "areaServed": "VN",
      "serviceType": "TikTok Views",
      "url": "https://free30s.com/tang-view-tiktok",
      "description": "Dịch vụ tăng view TikTok miễn phí 100%, lên ngay lập tức, an toàn, không giới hạn lượt gửi.",
      "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "VND",
        "availability": "https://schema.org/InStock"
      }
    },
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Trang chủ",
          "item": "https://free30s.com/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Tăng View TikTok",
          "item": "https://free30s.com/tang-view-tiktok"
        }
      ]
    }
  ]
}
</script>