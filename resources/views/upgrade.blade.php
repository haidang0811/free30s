<x-home-layout>
    <div class="form-box">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        {{-- Flash messages --}}
        <div id="flash-messages">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" data-autoclose="true">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert" data-autoclose="true">
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3 p-md-4">
                <div class="text-center">
                    <div class="usage-rules-title" style="text-align:center;font-size:1.25rem;font-weight:600;">
                        <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Nâng cấp trải nghiệm VIP
                    </div>
                    <div class="text-muted small">Nạp tiền để mở khóa giới hạn lượt xem cao hơn và bỏ chờ/captcha.</div>
                </div>

                {{-- HDSD chung --}}
                <div class="alert alert-primary my-3">
                    <div class="d-flex">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <div>
                            <div><strong>Hướng dẫn:</strong></div>
                            <ul class="mb-0 ps-3">
                                <li>Số dư sẽ được cộng tự động trong <strong>10 phút</strong>. Nếu nạp sau 22h, tiền sẽ được cộng lúc 8h sáng hôm sau.</li>
                                <li>Hỗ trợ (Zalo): <strong>{{ $zaloPhone }}</strong></li>
                                <li>Hỗ trợ (Gmail): <strong>{{ $gmail }}</strong></li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- TABS --}}
                <ul class="nav nav-tabs mb-3" id="payTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="momo-tab" data-bs-toggle="tab" data-bs-target="#momo-pane" type="button" role="tab" aria-controls="momo-pane" aria-selected="true">
                            <i class="bi bi-qr-code me-1"></i> MoMo
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="bank-tab" data-bs-toggle="tab" data-bs-target="#bank-pane" type="button" role="tab" aria-controls="bank-pane" aria-selected="false">
                            <i class="bi bi-bank me-1"></i> Ngân hàng
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="payTabsContent">
                    {{-- Pane: MoMo --}}
                    <div class="tab-pane fade show active" id="momo-pane" role="tabpanel" aria-labelledby="momo-tab" tabindex="0">
                        <div class="card border-0 shadow-sm qr-container mb-3">
                            <div class="p-3 p-md-4 text-center">
                                <div class="qr-title fw-semibold mb-2">Quét mã QR MoMo</div>
                                <div class="qr-image-wrapper mb-2">
                                    <img src="{{ asset('qrmomo1.png') }}" alt="MoMo QR" style="max-width:220px">
                                </div>
                            </div>
                            <div class="row g-2 justify-content-center small text-muted">
                                <div class="col-auto"><strong>Mono:</strong></div>
                                <div class="col-auto"><strong>Chủ TK:</strong>ĐINH TRUNG TOÁN</div>
                                <div class="col-auto"><strong>Số ĐT:</strong> 0948924773</div>
                            </div>
                        </div>
                    </div>

                    {{-- Pane: Bank --}}
                    <div class="tab-pane fade" id="bank-pane" role="tabpanel" aria-labelledby="bank-tab" tabindex="0">
                        <div class="card border-0 shadow-sm qr-container mb-3">
                            <div class="p-3 p-md-4">
                                <div class="text-center">
                                    <div class="qr-title fw-semibold mb-2">Quét mã QR Ngân hàng</div>
                                    <div class="qr-image-wrapper mb-2">
                                        <img src="{{ asset('ngan_hang.png') }}" alt="MoMo QR" style="max-width:220px">
                                    </div>
                                </div>

                                <div class="row g-2 justify-content-center small text-muted">
                                    <div class="col-auto"><strong>Ngân hàng:</strong>Sacom bank</div>
                                    <div class="col-auto"><strong>Chủ TK:</strong>ĐINH TRUNG TOÁN</div>
                                    <div class="col-auto"><strong>Số TK:</strong> 070077298965</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center text-muted small mt-2">Sau khi thanh toán, vui lòng chờ hệ thống chuyển hướng hoặc quay về Trang chủ.</div>
                {{-- Form chọn mệnh giá + ghi nhận --}}
                <div class="col-12">
                    @auth
                    <form method="POST" action="{{ route('upgrade.store') }}" class="card border-0 shadow-sm">
                        @csrf
                        <div class="card-body">
                            <label for="amount_vnd" class="form-label fw-semibold">
                                <i class="bi bi-cash-coin me-1"></i>
                                <span id="amount-desc">
                                    Chọn mệnh giá (VND) {{ number_format($defaultAmount,0,',',',') }} VND = {{ number_format($defaultAmount,0,',',',') }} xu
                                </span>
                            </label>

                            <select id="amount_vnd" name="amount_vnd" class="form-select mb-2">
                                <option value="10000" @selected($defaultAmount==10000)>10,000 VND</option>
                                <option value="50000" @selected($defaultAmount==50000)>50,000 VND</option>
                                <option value="100000" @selected($defaultAmount==100000)>100,000 VND</option>
                                <option value="300000" @selected($defaultAmount==300000)>300,000 VND</option>
                                <option value="1000000" @selected($defaultAmount==1000000)>1,000,000 VND</option>
                                <option value="5000000" @selected($defaultAmount==5000000)>5,000,000 VND</option>
                            </select>

                            <div class="mb-3 d-flex align-items-center">
                                <small class="text-muted" style="font-size: 18px;">
                                    <span id="note-label">Nội dung chuyển khoản: </span>
                                    <code id="transfer-note">S{{ $user->id }}</code>
                                </small>
                                <button type="button" id="copy-note" class="btn btn-sm btn-outline-secondary ms-2">
                                    <i class="bi bi-clipboard"></i> Sao chép
                                </button>
                            </div>

                            {{-- optional: gửi note lên server --}}
                            <input type="hidden" name="transfer_note" id="transfer_note_hidden" value="S{{ $user->id }}">
                            <input type="hidden" name="payment_method" id="payment_method" value="momo">

                            <button class="btn btn-primary w-100">
                                <i class="bi bi-lightning-charge-fill me-1"></i> Xác nhận nạp tiền
                            </button>
                        </div>
                    </form>
                    @else
                    <div class="alert alert-warning">
                        Vui lòng <a href="{{ route('login') }}">đăng nhập</a> để ghi nhận yêu cầu nạp tiền.
                    </div>
                    @endauth
                </div>

                <div class="col-12 text-center">
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary mt-3">
                        <i class="bi bi-arrow-left-circle me-1"></i> Quay lại Trang chủ
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-home-layout>

{{-- Scripts --}}
<script>
    (function() {
        const sel = document.getElementById('amount_vnd');
        const noteEl = document.getElementById('transfer-note');
        const descEl = document.getElementById('amount-desc');
        const copyBtn = document.getElementById('copy-note');
        const noteLbl = document.getElementById('note-label');
        const hidden = document.getElementById('transfer_note_hidden');
        const pmInput = document.getElementById('payment_method');
        const userId = "{{ $user->id }}";

        function fmt(n) {
            return (+n).toLocaleString('en-US');
        } // đổi 'vi-VN' nếu muốn 10.000

        function updateAmountUI() {
            const amt = sel.value || "{{ $defaultAmount }}";
            descEl.textContent = `Chọn mệnh giá (VND) ${fmt(amt)} VND = ${fmt(amt)} xu`;
            updateNote(); // đồng bộ note theo số tiền
        }

        function updateNote() {
            const amt = sel.value || "{{ $defaultAmount }}";
            const note = `S${userId}`;
            noteEl.textContent = note;
            if (hidden) hidden.value = note;
        }

        // Đổi nhãn theo tab
        const momoTab = document.getElementById('momo-tab');
        const bankTab = document.getElementById('bank-tab');

        function setMethod(method) {
            pmInput.value = method; // 'momo' | 'bank'
            noteLbl.textContent = (method === 'bank') ?
                'Nội dung chuyển khoản Ngân hàng:' :
                'Nội dung chuyển khoản MoMo:';
        }

        momoTab?.addEventListener('shown.bs.tab', () => setMethod('momo'));
        bankTab?.addEventListener('shown.bs.tab', () => setMethod('bank'));

        // Init
        setMethod('momo');
        updateAmountUI();
        sel.addEventListener('change', updateAmountUI);

        // Copy
        copyBtn.addEventListener('click', () => {
            navigator.clipboard.writeText(noteEl.textContent).then(() => {
                copyBtn.innerHTML = '<i class="bi bi-clipboard-check"></i> Đã sao chép';
                setTimeout(() => copyBtn.innerHTML = '<i class="bi bi-clipboard"></i> Sao chép', 1500);
            });
        });

        // Tự đóng flash
        const alerts = document.querySelectorAll('#flash-messages .alert[data-autoclose="true"]');
        alerts.forEach((el) => {
            setTimeout(() => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
                bsAlert.close();
            }, 5000);
        });
    })();
</script>