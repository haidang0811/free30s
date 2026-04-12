<x-home-layout>
    <div class="container py-4" style="max-width: 980px;">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="title-func">
                <i class="bi bi-wallet2 me-2 text-warning"></i>
                Lịch sử nạp xu
            </h3>
        </div>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 1">
                            <tr class="text-muted small">
                                <th class="text-center" style="width:70px">STT</th>
                                <th style="width:220px">Thời gian</th>
                                <th>Nội dung CK</th>
                                <th class="text-end" style="width:160px">Số tiền (VND)</th>
                                <th class="text-end" style="width:130px">
                                    <i class="bi bi-coin"></i> Xu
                                </th>
                                <th class="text-center" style="width:140px">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topups as $i => $t)
                            @php
                            $statusMap = [
                            'pending' => ['Đang chờ','bg-warning text-dark'],
                            'success' => ['Thành công','bg-success'],
                            ];
                            [$label, $badgeClass] = $statusMap[$t->status] ?? ['Không rõ','bg-secondary'];
                            @endphp
                            <tr>
                                <td class="text-center fw-semibold">{{ $i + 1 }}</td>

                                <td>
                                    <div class="fw-semibold">{{ $t->created_at->format('d/m/Y H:i') }}</div>
                                    <div class="small text-muted">{{ $t->created_at->diffForHumans() }}</div>
                                </td>

                                <td>
                                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                                        {{ $t->transfer_note }}
                                    </span>
                                </td>

                                <td class="text-end fw-semibold">
                                    {{ number_format($t->amount_vnd)  }} vnđ
                                </td>

                                <td class="text-end fw-semibold">
                                    {{ number_format($t->coins) }} xu
                                </td>

                                <td class="text-center">
                                    <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2">
                                        <span class="d-inline-block me-1"
                                            style="width:.5rem;height:.5rem;border-radius:50%;background:#fff;opacity:.75"></span>
                                        {{ $label }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-receipt fs-3 d-block mb-2"></i>
                                        Chưa có giao dịch nào
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- Style nhẹ cho bảng --}}
    <style>
        .table> :not(caption)>*>* {
            padding: .3rem 1rem;
        }

        .table-hover tbody tr:hover {
            background: #f8f9fb;
        }
    </style>
</x-home-layout>