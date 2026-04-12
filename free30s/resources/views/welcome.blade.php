<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Khởi động cùng Free30s') }}
        </h2>
    </x-slot>

    <style>
        .landing-guide {
            position: relative;
            background-color: #111111;
        }

        .landing-guide::after {
            display: none;
        }

        .landing-guide-content {
            position: relative;
            z-index: 1;
        }

        .landing-guide-layout {
            display: grid;
            gap: clamp(1.5rem, 3vw, 2.5rem);
        }

        @media (min-width: 1024px) {
            .landing-guide-layout {
                grid-template-columns: minmax(220px, 260px) 1fr;
                align-items: start;
            }
        }

        .landing-guide-titles {
            display: grid;
            gap: 0.35rem;
        }

        .landing-guide-titles-wrapper {
            display: grid;
            gap: 0.9rem;
        }

        .landing-guide-titles-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .landing-guide-title {
            display: flex;
            align-items: flex-start;
            gap: 0.9rem;
            padding: 0.85rem 1rem;
            background-color: rgba(15, 15, 15, 0.95);
            border: 1px solid rgba(255, 68, 51, 0.2);
            color: rgba(237, 237, 236, 0.88);
            text-align: left;
            text-transform: none;
            letter-spacing: 0.01em;
            transition: border-color 160ms ease, color 160ms ease, background-color 160ms ease;
        }

        .landing-guide-title:hover,
        .landing-guide-title:focus-visible {
            border-color: rgba(255, 102, 85, 0.55);
            color: #ffffff;
            background-color: rgba(24, 24, 24, 0.95);
        }

        .landing-guide-title.is-active {
            border-color: rgba(255, 102, 85, 0.75);
            background-color: rgba(31, 31, 31, 0.95);
            color: #ffffff;
        }

        .landing-guide-title-index {
            font-size: 0.75rem;
            line-height: 1.1;
            font-weight: 700;
            color: rgba(239, 68, 68, 0.9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 1.85rem;
        }

        .landing-guide-title-copy {
            display: grid;
            gap: 0.2rem;
        }

        .landing-guide-title-text {
            font-size: 0.9rem;
            font-weight: 600;
            line-height: 1.25;
            color: currentColor;
        }

        .landing-guide-title-sub {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: rgba(237, 237, 236, 0.75);
        }

        .landing-guide-viewport {
            position: relative;
            overflow: hidden;
            background-color: rgba(0, 0, 0, 0.65);
            border: 1px solid rgba(255, 68, 51, 0.25);
        }

        .landing-guide-track {
            display: flex;
            transition: transform 450ms cubic-bezier(0.33, 1, 0.68, 1);
        }

        .landing-guide-slide {
            flex: 0 0 100%;
            min-width: 0;
            color: #f8f9fa;
            padding: clamp(1.5rem, 3vw, 2.5rem);
        }

        .landing-guide-slide h4 {
            font-size: clamp(1.125rem, 2vw, 1.5rem);
            text-transform: none;
            letter-spacing: 0.03em;
        }

        .landing-guide-summary {
            font-size: clamp(1rem, 2.2vw, 1.125rem);
            line-height: 1.6;
            color: rgba(248, 249, 250, 0.92);
            font-weight: 500;
            letter-spacing: 0.02em;
        }

        .landing-guide-points {
            display: grid;
            gap: 0.85rem;
            margin-top: 1.5rem;
        }

        .landing-guide-point {
            display: grid;
            grid-template-columns: minmax(1.7rem, 1.8rem) 1fr;
            gap: 1rem;
            align-items: start;
        }

        .landing-guide-point-index {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.7rem;
            height: 1.7rem;
            font-size: 0.72rem;
            font-weight: 600;
            background-color: rgba(239, 68, 68, 0.12);
            color: rgba(239, 68, 68, 0.95);
            border: 1px solid rgba(239, 68, 68, 0.5);
        }

        .landing-guide-point-title {
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.5;
            font-size: 0.95rem;
            letter-spacing: 0.01em;
        }

        .landing-guide-point-detail {
            margin-top: 0.35rem;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.68);
            line-height: 1.6;
            letter-spacing: 0.02em;
        }

        .landing-guide-progress {
            font-size: 0.78rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(237, 237, 236, 0.75);
        }

        .landing-guide-controls {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .landing-guide-controls button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            background: rgba(0, 0, 0, 0.65);
            color: #f9fafb;
            border: 1px solid rgba(255, 68, 51, 0.35);
            transition: transform 180ms ease, background 180ms ease, border-color 180ms ease;
        }

        .landing-guide-controls button:hover {
            transform: translateY(-1px);
            background: rgba(255, 68, 51, 0.25);
            border-color: rgba(255, 68, 51, 0.55);
        }

        .landing-guide-controls button:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            transform: none;
            background: rgba(0, 0, 0, 0.35);
        }

        .landing-guide-steps {
            display: flex;
            gap: 0.35rem;
        }

        .landing-guide-step {
            width: 0.85rem;
            height: 0.85rem;
            background: rgba(255, 255, 255, 0.25);
            transition: background 200ms ease, transform 200ms ease;
        }

        .landing-guide-step.is-active {
            background: #ef4444;
            transform: scale(1.05);
        }

        .landing-guide-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 1rem;
            padding: 0.65rem 1.25rem;
            background-color: #ef4444;
            color: #f9fafb;
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            border: 1px solid rgba(255, 255, 255, 0.18);
            transition: transform 180ms ease, background-color 160ms ease;
        }

        .landing-guide-cta:hover {
            transform: translateY(-1px);
            background-color: #f06464;
        }

        @media (max-width: 1023px) {
            .landing-guide-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .landing-guide-titles-controls {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.6rem;
            }

            .landing-guide-content {
                padding: 1.5rem;
            }

            .landing-guide-slide {
                padding: 1.5rem;
            }
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden">
                <div class="p-6 lg:p-8 bg-white border border-gray-200 space-y-6">
                    <h1 class="text-3xl font-semibold text-[#FF4433]">Khám phá các tính năng chính</h1>
                    <p class="text-gray-700 leading-relaxed">
                        Free30s giúp bạn thử nghiệm hiệu quả các chiến dịch mạng xã hội bằng công cụ fast-sampling, đặt đơn tối ưu và quản lý ví thông minh ngay trong một nền tảng.
                    </p>
                    <p class="text-gray-700 leading-relaxed">
                        Dưới đây là hướng dẫn nhanh để bạn kích hoạt trải nghiệm miễn phí, triển khai đơn hàng chính thức, quản lý hồ sơ cá nhân và theo dõi ngân sách an toàn.
                    </p>
                    
                    <div class="landing-guide-layout">
                        <div class="landing-guide-titles-wrapper">
                            <div class="landing-guide-titles-controls">
                                <div class="landing-guide-progress">
                                    <span data-guide-current>1</span>
                                    <span>/</span>
                                    <span data-guide-total>4</span>
                                </div>
                                <div class="landing-guide-controls">
                                    <button type="button" data-guide-prev aria-label="{{ __('Slide trước') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M12.79 14.387a.75.75 0 0 1-1.08.027l-3.5-3.25a.75.75 0 0 1 0-1.114l3.5-3.25a.75.75 0 1 1 1.02 1.102L9.832 10l2.978 2.598a.75.75 0 0 1-.02 1.79z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                    <button type="button" data-guide-next aria-label="{{ __('Slide tiếp theo') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M7.21 5.613a.75.75 0 0 1 1.08-.027l3.5 3.25a.75.75 0 0 1 0 1.114l-3.5 3.25a.75.75 0 1 1-1.02-1.102L10.168 10 7.19 7.402a.75.75 0 0 1 .02-1.79z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="landing-guide-titles" data-guide-titles>
                                <button type="button" class="landing-guide-title is-active" data-guide-title="0">
                                    <span class="landing-guide-title-index">01</span>
                                    <div class="landing-guide-title-copy">
                                        <span class="landing-guide-title-text">{{ __('Thử nhanh Fast Sampling') }}</span>
                                        <span class="landing-guide-title-sub">{{ __('Chạy thử trong 30 giây') }}</span>
                                    </div>
                                </button>
                                <button type="button" class="landing-guide-title" data-guide-title="1">
                                    <span class="landing-guide-title-index">02</span>
                                    <div class="landing-guide-title-copy">
                                        <span class="landing-guide-title-text">{{ __('Hồ sơ & bảo mật') }}</span>
                                        <span class="landing-guide-title-sub">{{ __('Đồng bộ cả đội') }}</span>
                                    </div>
                                </button>
                                <button type="button" class="landing-guide-title" data-guide-title="2">
                                    <span class="landing-guide-title-index">03</span>
                                    <div class="landing-guide-title-copy">
                                        <span class="landing-guide-title-text">{{ __('Đơn hàng chiến dịch') }}</span>
                                        <span class="landing-guide-title-sub">{{ __('Theo dõi từng bước') }}</span>
                                    </div>
                                </button>
                                <button type="button" class="landing-guide-title" data-guide-title="3">
                                    <span class="landing-guide-title-index">04</span>
                                    <div class="landing-guide-title-copy">
                                        <span class="landing-guide-title-text">{{ __('Ví tiền chiến dịch') }}</span>
                                        <span class="landing-guide-title-sub">{{ __('Giữ ngân sách chuẩn') }}</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                        <div class="landing-guide-content" data-guide-slider>
                            <div class="landing-guide-viewport">
                                <div class="landing-guide-track" data-guide-track>
                                    <article class="landing-guide-slide">
                                        <h4 class="font-semibold text-white">{{ __('Fast Sampling: chạy thử chiến dịch trong vài bước') }}</h4>
                                        <p class="landing-guide-summary">
                                            {{ __('Dùng gói thử miễn phí để kiểm tra nội dung có hút tương tác hay không trước khi chi ngân sách lớn.') }}
                                        </p>
                                        <div class="landing-guide-points">
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">1</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Chọn sẵn dịch vụ và số lượng mẫu gợi ý, bạn chỉ cần nhấn là hệ thống tự bật chiến dịch thử.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Mọi ưu đãi đã được cài đặt để bạn tập trung vào nội dung và mục tiêu cần kiểm chứng.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">2</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Mở phần mô tả dịch vụ để xem rõ yêu cầu và chuẩn bị link nội dung chuẩn chỉ trong vài phút.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Ô tổng phí tự động cập nhật, hiển thị phần hỗ trợ từ Free30s và chi phí bạn cần chi trả.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">3</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Nhấn Fast Sample, hoàn tất bước xác nhận reCAPTCHA 3 giây để gửi yêu cầu.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Đơn thử được gắn nhãn riêng trong Orders giúp bạn lọc và so sánh với chiến dịch thật.') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="/orders/fast-sampling" class="landing-guide-cta" target="_blank" rel="noopener">
                                            {{ __('Bắt đầu Fast Sampling') }}
                                        </a>
                                    </article>

                                    <article class="landing-guide-slide">
                                        <h4 class="font-semibold text-white">{{ __('Hồ sơ đội ngũ: cập nhật thông tin và bảo mật dễ dàng') }}</h4>
                                        <p class="landing-guide-summary">
                                            {{ __('Trang Profile gom toàn bộ cài đặt cá nhân giúp cả đội thống nhất nhận diện thương hiệu và giữ an toàn tài khoản.') }}
                                        </p>
                                        <div class="landing-guide-points">
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">1</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Đổi tên hiển thị, email, ảnh đại diện và thông tin liên hệ ngay trong tab Profile Information.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Mỗi thay đổi được lưu tức thì nên bạn luôn thấy kết quả giống nhau trên toàn hệ thống.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">2</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Tăng bảo mật với mục Update Password và bật xác thực hai bước chỉ với vài cú nhấp.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Quét QR, lưu mã dự phòng và nhập OTP tại chỗ để đáp ứng tiêu chuẩn an toàn của team.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">3</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Theo dõi thiết bị đang đăng nhập và chủ động đăng xuất từ xa nếu có dấu hiệu lạ.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Các thao tác nhạy cảm đều yêu cầu xác nhận lại mật khẩu để tránh sai sót.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">4</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Mời thêm thành viên bằng form đăng ký trực quan, có gợi ý tạo mật khẩu mạnh và checkbox điều khoản.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Nhờ đó quy trình onboarding gọn nhẹ cho cả marketer mới lẫn chuyên gia.') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="/user/profile" class="landing-guide-cta" target="_blank" rel="noopener">
                                            {{ __('Quản lý hồ sơ của bạn') }}
                                        </a>
                                    </article>

                                    <article class="landing-guide-slide">
                                        <h4 class="font-semibold text-white">{{ __('Orders: tạo và theo dõi chiến dịch dễ hiểu') }}</h4>
                                        <p class="landing-guide-summary">
                                            {{ __('Form đặt hàng chuẩn giúp bạn biến ý tưởng thành chiến dịch chính thức và xem tiến độ xử lý theo thời gian thực.') }}
                                        </p>
                                        <div class="landing-guide-points">
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">1</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Chọn dịch vụ, dán link nội dung và nhập số lượng; phần mô tả nhắc lại các yêu cầu quan trọng.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Bạn biết rõ cần chuẩn bị gì trước khi gửi cho đội vận hành.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">2</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Tổng phí tự động tính theo số lượng thực tế và trừ ngay phần Fast Sampling hoặc ưu đãi liên quan.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Khi xác nhận, ví sẽ trừ đúng số tiền nên ngân sách campaign luôn chính xác.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">3</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Đánh dấu fast sampling hoặc đơn chuẩn để lọc theo mục tiêu marketing.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Bộ lọc theo dịch vụ, trạng thái và thời gian giúp tìm lại đơn chỉ trong vài giây.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">4</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Trạng thái Pending, Processing, Completed hiển thị màu rõ ràng và luôn kèm ghi chú, link gốc.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Bạn mở lại URL chiến dịch, xem lịch sử và phân trang đầy đủ để báo cáo dễ dàng.') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="/orders" class="landing-guide-cta" target="_blank" rel="noopener">
                                            {{ __('Quản lý đơn hàng của bạn') }}
                                        </a>
                                    </article>

                                    <article class="landing-guide-slide">
                                        <h4 class="font-semibold text-white">{{ __('Wallet: quản lý tiền cho từng chiến dịch') }}</h4>
                                        <p class="landing-guide-summary">
                                            {{ __('Ví Free30s giúp bạn nạp, rút và kiểm soát dòng tiền chiến dịch tại một nơi duy nhất.') }}
                                        </p>
                                        <div class="landing-guide-points">
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">1</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Ba ô thống kê hiển thị số dư khả dụng, tiền đang chờ duyệt và tổng tiền đã nhận ngay khi mở trang.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Có dấu thời gian cập nhật để bạn báo cáo nhanh mà không cần xuất thêm file.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">2</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Tab Transactions liệt kê lịch sử ghi có/ghi nợ kèm loại giao dịch và ghi chú rõ ràng.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Bạn lọc theo loại, trạng thái, ngày để theo dõi từng chiến dịch hoặc kênh chi tiêu.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">3</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Sao chép mã giao dịch và xem trạng thái Pending hay Completed bằng nhãn màu dễ nhận biết.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Hỗ trợ gửi thông tin cho đội tài chính hoặc chăm sóc khách hàng chỉ trong vài giây.') }}</p>
                                                </div>
                                            </div>
                                            <div class="landing-guide-point">
                                                <span class="landing-guide-point-index">4</span>
                                                <div>
                                                    <p class="landing-guide-point-title">{{ __('Các tab Deposit và Withdraw hướng dẫn từng bước nhập số tiền, thông tin nhận và tải chứng từ.') }}</p>
                                                    <p class="landing-guide-point-detail">{{ __('Form kiểm tra lỗi giúp mọi yêu cầu nạp rút hợp lệ và minh bạch.') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="/wallet" class="landing-guide-cta" target="_blank" rel="noopener">
                                            {{ __('Điều phối ví ngay') }}
                                        </a>
                                    </article>
                                </div>
                            </div>
                            <div class="mt-6">
                                <div class="landing-guide-steps" data-guide-steps>
                                    <span class="landing-guide-step is-active"></span>
                                    <span class="landing-guide-step"></span>
                                    <span class="landing-guide-step"></span>
                                    <span class="landing-guide-step"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const layouts = document.querySelectorAll('.landing-guide-layout');
                layouts.forEach((layout) => {
                    const slider = layout.querySelector('[data-guide-slider]');
                    const track = slider ? slider.querySelector('[data-guide-track]') : null;
                    const slides = Array.from(track ? track.children : []);

                    if (!slider || !track || slides.length === 0) {
                        return;
                    }

                    const prevButton = layout.querySelector('[data-guide-prev]');
                    const nextButton = layout.querySelector('[data-guide-next]');
                    const currentElement = layout.querySelector('[data-guide-current]');
                    const totalElement = layout.querySelector('[data-guide-total]');
                    const stepsContainer = slider.querySelector('[data-guide-steps]');
                    const stepDots = Array.from(stepsContainer ? stepsContainer.children : []);
                    const titleButtons = Array.from(layout.querySelectorAll('[data-guide-title]'));

                    let index = 0;
                    const total = slides.length;

                    if (totalElement) {
                        totalElement.textContent = total;
                    }

                    const syncNavigation = () => {
                        stepDots.forEach((dot, dotIndex) => {
                            dot.classList.toggle('is-active', dotIndex === index);
                            dot.setAttribute('tabindex', dotIndex === index ? '0' : '-1');
                        });

                        titleButtons.forEach((button, buttonIndex) => {
                            const isActive = buttonIndex === index;
                            button.classList.toggle('is-active', isActive);
                            button.setAttribute('aria-current', isActive ? 'true' : 'false');
                            button.setAttribute('tabindex', isActive ? '0' : '-1');
                        });
                    };

                    const update = () => {
                        track.style.transform = `translateX(-${index * 100}%)`;

                        if (currentElement) {
                            currentElement.textContent = index + 1;
                        }

                        if (prevButton) {
                            prevButton.disabled = index === 0;
                        }

                        if (nextButton) {
                            nextButton.disabled = index === total - 1;
                        }

                        syncNavigation();
                    };

                    const goTo = (newIndex) => {
                        const clamped = Math.max(0, Math.min(total - 1, newIndex));
                        index = clamped;
                        update();
                    };

                    if (prevButton) {
                        prevButton.addEventListener('click', () => goTo(index - 1));
                    }

                    if (nextButton) {
                        nextButton.addEventListener('click', () => goTo(index + 1));
                    }

                    stepDots.forEach((dot, dotIndex) => {
                        dot.setAttribute('role', 'button');
                        dot.setAttribute('tabindex', dotIndex === 0 ? '0' : '-1');
                        dot.addEventListener('click', () => goTo(dotIndex));
                        dot.addEventListener('keydown', (event) => {
                            if (event.key === 'Enter' || event.key === ' ') {
                                event.preventDefault();
                                goTo(dotIndex);
                            }
                        });
                    });

                    titleButtons.forEach((button, buttonIndex) => {
                        button.setAttribute('role', 'tab');
                        button.addEventListener('click', () => goTo(buttonIndex));
                        button.addEventListener('keydown', (event) => {
                            if (event.key === 'Enter' || event.key === ' ') {
                                event.preventDefault();
                                goTo(buttonIndex);
                            }
                        });
                    });

                    update();
                });
            });
        </script>
    @endpush
</x-app-layout>
