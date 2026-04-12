<x-home-layout>
    <div class="container py-4" style="max-width: 980px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="title-func">
                <i class="bi bi-list-check me-2 text-primary"></i>
                Lịch sử đặt đơn VIP
            </h3>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 1">
                            <tr class="text-muted small">
                                <th class="text-center" style="width:70px">STT</th>
                                <th style="width:200px">Thời gian</th>
                                <th>Link</th>
                                <th class="text-end" style="width:120px">Số view</th>
                                <th class="text-end" style="width:120px">Số coin</th>
                                <th class="text-center" style="width:140px">Trạng thái</th>
                                {{-- Nếu muốn thêm mã đơn provider:
                                <th style="width:160px">Order ID</th>
                                --}}
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($orders as $i => $o)
                                <tr>
                                    <td class="text-center fw-semibold">
                                        {{ ($orders->currentPage() - 1) * $orders->perPage() + $i + 1 }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">{{ $o->created_at?->format('d/m/Y H:i') }}</div>
                                        @if($o->created_at)
                                            <div class="small text-muted">{{ $o->created_at->diffForHumans() }}</div>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="text-truncate" style="max-width: 420px;">
                                            <a href="{{ $o->link }}" target="_blank" rel="noopener"
                                               class="text-decoration-none">
                                                {{ $o->link }}
                                            </a>
                                        </div>
                                    </td>

                                    <td class="text-end fw-semibold">
                                        {{ number_format($o->quantity) }}
                                    </td>
                                     <td class="text-end fw-semibold">
                                        {{ number_format($o->used_coin) }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge {{ $o->status_badge_class }} rounded-pill px-3 py-2">
                                            <span class="d-inline-block me-1"
                                                style="width:.5rem;height:.5rem;border-radius:50%;background:#fff;opacity:.75"></span>
                                            {{ $o->status_label }}
                                        </span>
                                    </td>

                                    {{-- Nếu hiển thị order_id:
                                    <td class="text-truncate" style="max-width: 160px;">
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-2">
                                            {{ $o->order_id ?? '—' }}
                                        </span>
                                    </td>
                                    --}}
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-receipt fs-3 d-block mb-2"></i>
                                            Chưa có đơn VIP nào
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($orders->hasPages())
                <div class="p-3">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Style nhẹ cho bảng --}}
    <style>
        .table> :not(caption)>*>* { padding: .3rem 1rem; }
        .table-hover tbody tr:hover { background: #f8f9fb; }
        /* Fix dark-mode Chrome làm mờ màu */
        @media (prefers-color-scheme: dark) {
            .table-hover tbody tr:hover { background: rgba(255,255,255,.05); }
        }
    </style>
</x-home-layout>
