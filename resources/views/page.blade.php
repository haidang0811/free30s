<x-home-layout :currentConfig="$currentConfig">
    <div class="form-box">
        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
        <div class="text-center" style="margin: 12px">
            <!-- Tiêu đề -->
            <h1 class="mb-3 tiktok-text-shadow" style="font-size: 24px;">
            @if($currentConfig['views'] == 100)
            NHẬN NGAY 100 VIEW TIKTOK MIỄN PHÍ CHỈ VỚI VÀI CLICK!
            @endif
            @if($currentConfig['views'] == 200)
            NHẬN NGAY 200 VIEW TIKTOK MIỄN PHÍ CHỈ VỚI VÀI CLICK!
            @endif
            </h1>
            <!-- CTA -->
            <div>
                <h4 class="text-danger mb-0 text-center">
                    TRẢI NGHIỆM NGAY TRƯỚC KHI QUÁ MUỘN
                </h4>
                <div class="text-center mt-2">
                    <i class="text-danger bi bi-arrow-down-circle-fill text-danger arrow-fall small-arrow"></i>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('submit') }}" class="card border-0 shadow-sm" style="margin-bottom:1px;">
            @csrf
            <div class="card-body p-3 p-md-4">

                {{-- URL input with icon --}}
                <div class="input-group mb-3">
                    <span class="input-group-text bg-white"><i class="bi bi-link-45deg"></i></span>
                    <input type="text" id="tiktok-link" name="tiktok_url" class="form-control input-group-text" placeholder="TikTok video URL">
                    <input type="hidden" name="view_count" value="{{ $currentConfig['views'] }}">
                    <span class="input-group-text bg-white"><i class="bi bi-eye-fill me-1"></i>{{ $currentConfig['views'] }}</span>
                </div>



                @if(!empty($currentConfig['can_buy_packs']))
                <div class="mb-3">
                    <select id="quantity" name="quantity" class="form-select">
                        <option value="1000">1000 views - 1000 coins</option>
                        <option value="2000">2000 views - 2000 coins</option>
                        <option value="3000">3000 views - 3000 coins</option>
                    </select>
                </div>
                @endif


                {{-- reCAPTCHA v2 --}}
                @if(!empty($currentConfig['captcha']))
                <div class="g-recaptcha mb-3 my-google-captcha" data-sitekey="{{ config('services.recaptcha.sitekey') }}"></div>
                @endif

                {{-- Lỗi hiển thị riêng cho captcha (nếu muốn) --}}
                <div id="captcha-error" class="text-danger small"></div>

                {{-- Submit --}}
                <button id="submit-btn" class="btn btn-primary w-100">
                    <i class="bi bi-send-fill me-2"></i>GỬI
                </button>

                <div id="form-message" class="mt-3 small"></div>
                @auth
                <div class="form-message text-left">
                    <span id="co-mkt-new-user-message" class="co-mkt-message"></span>
                </div>
                @else
                <div class="form-message text-left">
                    <span id="co-mkt-guest-message" class="co-mkt-message"></span>
                </div>
                @endauth

            </div>
        </form>

        <div class="card border-0 shadow-sm mb-4 feature-box">
            @auth
            <div class="text-center my-4">
            <h5 class="fw-bold mb-3 text-danger">
                ⏱️ Tăng view ngay – không cần chờ đợi!
            </h5>
            <a href="{{ url('/orders/vip/create') }}" 
                class="btn btn-lg btn-danger fw-bold px-5 py-3 shadow">
                <i class="bi bi-lightning-charge-fill me-2"></i> MUA VIEW NGAY
            </a>
            </div>
            @else
            <!-- 2 CỘT: chỉ hiện >= md -->
            <div class="card-body p-3 p-md-4 d-none d-md-block">
            <div class="row">
                <div class="col-md-6">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> Trải nghiệm miễn phí
                    </li>
                    <li class="mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> View lên ngay lập tức
                    </li>
                    <li class="mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> Hỗ trợ sự cố 24/7
                    </li>
                </ul>
                </div>
                <div class="col-md-6">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                    <i class="bi bi-x-circle-fill text-danger me-2"></i> Không quảng cáo
                    </li>
                    <li class="mb-2">
                    <i class="bi bi-x-circle-fill text-danger me-2"></i> Không gắn link website
                    </li>
                    <li class="mb-2">
                    <i class="bi bi-x-circle-fill text-danger me-2"></i> Không cần đăng ký
                    </li>
                </ul>
                </div>
            </div>
            </div>

            <!-- CAROUSEL MOBILE: chỉ hiện < md -->
            <div id="featureCarousel" class="carousel slide d-md-none" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                <div class="p-3">
                    <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i> Trải nghiệm miễn phí
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i> View lên ngay lập tức
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i> Hỗ trợ sự cố 24/7
                    </li>
                    </ul>
                </div>
                </div>
                <!-- Slide 2 -->
                <div class="carousel-item">
                <div class="p-3">
                    <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="bi bi-x-circle-fill text-danger me-2"></i> Không quảng cáo
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-x-circle-fill text-danger me-2"></i> Không gắn link website
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-x-circle-fill text-danger me-2"></i> Không cần đăng ký
                    </li>
                    </ul>
                </div>
                </div>
            </div>
            </div>
            @endauth

    <!-- CTA đăng ký -->
    <hr>
    @auth
      <!-- 2 CỘT: chỉ hiện >= md -->
            <div class="card-body p-3 p-md-4 d-none d-md-block">
            <div class="row">
                <div class="col-md-6">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> Trải nghiệm mượt mà
                    </li>
                    <li class="mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> View lên ngay lập tức
                    </li>
                    <li class="mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> Hỗ trợ sự cố 24/7
                    </li>
                </ul>
                </div>
                <div class="col-md-6">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                    <i class="bi bi-x-circle-fill text-danger me-2"></i> Không chờ đợi
                    </li>
                    <li class="mb-2">
                    <i class="bi bi-x-circle-fill text-danger me-2"></i> Không nhập captcha
                    </li>
                    <li class="mb-2">
                    <i class="bi bi-x-circle-fill text-danger me-2"></i> Không giới hạn số lượng
                    </li>
                </ul>
                </div>
            </div>
            </div>

            <!-- CAROUSEL MOBILE: chỉ hiện < md -->
            <div id="featureCarousel" class="carousel slide d-md-none" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                <div class="p-3">
                    <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i> Trải nghiệm mượt mà
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i> View lên ngay lập tức
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i> Hỗ trợ sự cố 24/7
                    </li>
                    </ul>
                </div>
                </div>
                <!-- Slide 2 -->
                <div class="carousel-item">
                <div class="p-3">
                    <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="bi bi-x-circle-fill text-danger me-2"></i> Không chờ đợi
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-x-circle-fill text-danger me-2"></i> Không nhập captcha
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-x-circle-fill text-danger me-2"></i> Không giới hạn số lượng
                    </li>
                    </ul>
                </div>
                </div>
            </div>
            </div>
    @else
    <div class="text-center" style="padding: 12px;">
      <p class="fw-semibold mb-2">
        <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-underline">
            Đăng ký tài khoản
        </a>
        để nhận được Ưu đãi tăng cường!</span>
      </p>
      </div>
    @endauth
  </div>
</div>



        {{-- Marketing / CTA box --}}
        <!--div class="card border-0 shadow-sm mt-4">
            <div class="card-body text-center p-4">
                <i class="bi bi-megaphone-fill fs-3 text-primary">
                    FREE30S.COM <br></i>
                <div class="text-muted"><em>Hệ thống đang trong giai đoạn thử nghiệm</em></div>
                <a href="https://www.facebook.com/profile.php?id=61579216601271"
                    class="text-danger text-decoration-none fw-semibold"
                    target="_blank" rel="noopener noreferrer">
                    LIÊN HỆ HỖ TRỢ: ẤN VÀO ĐÂY
  </a>
            </div>
        </div-->

    </div>
</x-home-layout>



<script>
    $(document).ready(function() {
        $('#submit-btn').click(function(e) {
            e.preventDefault();

            const url = $('#tiktok-link').val().trim();
            const $btn = $(this);
            const $msg = $('#form-message');
            const $capErr = $('#captcha-error');

            // Xóa thông báo cũ
            $msg.text('').removeClass('error success');
            $capErr.text('');

            // Validate URL
            if (!url) {
                $msg.addClass('error').text('⚠️ Please enter TikTok link');
                return;
            }
            if (!/^https?:\/\/([a-z]+\.)?tiktok\.com\/.+$/.test(url)) {
                $msg.addClass('error').text('⚠️ Invalid TikTok link format');
                return;
            }

            // Nếu cấu hình yêu cầu captcha thì kiểm tra
            @if(!empty($currentConfig['captcha']))
            var recaptchaResponse = grecaptcha.getResponse();
            if (!recaptchaResponse) {
                $capErr.text('Please complete the reCAPTCHA.');
                return;
            }
            @else
            var recaptchaResponse = '';
            @endif

            // MKT
            let msg = document.getElementById("co-mkt-guest-message");
            if (msg) {
                // reset nội dung & ẩn trước
                msg.textContent = "";
                msg.classList.remove("show");

                // hiện nội dung 1
                msg.textContent = "Bạn có muốn nhận được nhiều view miễn phí hơn?";
                setTimeout(() => msg.classList.add("show"), 1000);

                // sau 5 giây → đổi sang nội dung 2
                setTimeout(() => {
                msg.classList.remove("show"); // ẩn đi
                setTimeout(() => {
                    msg.textContent =
                    "Đăng ký tài khoản ngay để nhận ưu đãi tăng cường!";
                    msg.classList.add("show"); // hiện lại với hiệu ứng fade in
                }, 1000); // đợi hiệu ứng ẩn (1s)
                }, 5000);
            }

            // MKT
            msg = document.getElementById("co-mkt-new-user-message");
            if (msg) {
                // reset nội dung & ẩn trước
                msg.textContent = "";
                msg.classList.remove("show");

                // hiện nội dung 1
                msg.textContent = "Bạn có ngân sách để tăng tương tác cho video?";
                setTimeout(() => msg.classList.add("show"), 1000);

                // sau 5 giây → đổi sang nội dung 2
                setTimeout(() => {
                msg.classList.remove("show"); // ẩn đi
                setTimeout(() => {
                    msg.textContent =
                    "MUA VIEW ngay để nhanh chóng hoàn thành mục tiêu!";
                    msg.classList.add("show"); // hiện lại với hiệu ứng fade in
                }, 1000); // đợi hiệu ứng ẩn (1s)
                }, 5000);
            }

            // Lấy thời gian chờ từ config
            let count = {{$currentConfig['wait']}};
            $btn.prop('disabled', true).text(`Vui lòng chờ ${count}s...`);

            const countdown = setInterval(() => {
                count--;
                $btn.text(`Vui lòng chờ ${count}s...`);
                if (count <= 0) {
                    clearInterval(countdown);
                    $btn.text('Đang gửi...');

                    const src = (function latestSource(){
                    try {
                        const raw = localStorage.getItem('sources');
                        if (raw) { const arr = JSON.parse(raw); if (Array.isArray(arr) && arr.length) return arr[arr.length - 1]; }
                    } catch(e){}
                    return localStorage.getItem('source') || '';
                    })();

                    $.ajax({
                        url: "{{ route('submit') }}",
                        method: "POST",
                        headers: {
                            'Accept': 'application/json'
                        },
                        data: {
                            order_type: "free",
                            _token: "{{ csrf_token() }}",
                            tiktok_url: url,
                            'g-recaptcha-response': recaptchaResponse,
                            _mkt_source: src,
                            _mkt_ua: navigator.userAgent || ''         
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                $msg.addClass('success').text(response.message);
                            } else {
                                $msg.addClass('error').text('❌ ' + response.message);
                            }
                            $btn.prop('disabled', false).html('<i class="bi bi-send-fill me-2"></i> Gửi');

                            @if(!empty($currentConfig['captcha']))
                            grecaptcha.reset();
                            @endif
                        },
                        error: function(xhr) {
                            let res = xhr.responseJSON;
                            if (res && res.errors) {
                                const firstError = Object.values(res.errors)[0][0];
                                $msg.addClass('error').text('❌ ' + firstError);
                            } else if (res && res.message) {
                                $msg.addClass('error').text('❌ ' + res.message);
                            } else {
                                $msg.addClass('error').text('❌ Lỗi. Vui lòng thử lại.');
                            }
                             $btn.prop('disabled', false).html('<i class="bi bi-send-fill me-2"></i> Gửi');

                            @if(!empty($currentConfig['captcha']))
                            grecaptcha.reset();
                            @endif
                        }
                    });
                }
            }, 1000);
        });
    });
</script>

<!-- Logs MKT --> 
@if(!empty($source))
<script>
(function () {
    var newSource = @json($source);
    var sources = JSON.parse(localStorage.getItem('sources') || "[]");

    if (!sources.includes(newSource)) {
        sources.push(newSource);
        localStorage.setItem('sources', JSON.stringify(sources));
    }

    console.log("Current sources:", sources);
})();
</script>
@endif