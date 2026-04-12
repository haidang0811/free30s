<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Tạo & quản trị đơn hàng') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden mb-6">
                <div class="p-6 lg:p-8 border border-gray-200">
                    @if (session('success'))
                        <div class="mb-4 p-4 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 p-4 text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-4 text-red-700">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('orders.store') }}" class="space-y-6">
                        @csrf

                        @include('orders._form')

                        <div class="flex items-center justify-end">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                                {{ __('Place Order') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden">
                <div class="p-6 lg:p-8 bg-white border border-gray-200 space-y-6">
                    <h3 class="text-2xl font-semibold mb-6">{{ __('Your Orders') }}</h3>

                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('orders.index') }}" class="flex flex-wrap gap-3 items-center">
                        <!-- Filter by Service -->
                        <div>
                            <label for="filter_service_code" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Service') }}</label>
                            <select name="service_code" id="filter_service_code" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- {{ __('All Services') }} --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->code }}" @selected(request('service_code') == $service->code)>{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter by Status -->
                        <div>
                            <label for="filter_status" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Status') }}</label>
                            <select name="status" id="filter_status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- {{ __('All Statuses') }} --</option>
                                <option value="pending" @selected(request('status') == 'pending')>{{ __('Pending') }}</option>
                                <option value="processing" @selected(request('status') == 'processing')>{{ __('Processing') }}</option>
                                <option value="completed" @selected(request('status') == 'completed')>{{ __('Completed') }}</option>
                                <option value="cancelled" @selected(request('status') == 'cancelled')>{{ __('Cancelled') }}</option>
                                <option value="failed" @selected(request('status') == 'failed')>{{ __('Failed') }}</option>
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        
                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-1.5 border border-[#1b1b18] bg-[#1b1b18] text-white text-sm leading-normal transition ease-in-out duration-150 hover:bg-black hover:border-black focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] disabled:opacity-50 dark:bg-[#eeeeec] dark:border-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:hover:border-white rounded-none">
                                {{ __('Filter') }}
                            </button>
                        </div>
                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>

                    <!-- Orders Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Code') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Service') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Quantity') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('URL') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Total') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Tags') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($orders as $order)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-mono">{{ ('#' . $order->id) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ optional($order->boosterService)->name ?? __('N/A') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($order->quantity) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 truncate" style="max-width: 200px;">
                                            <a href="{{ $order->url }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">{{ $order->url }}</a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($order->total_price, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            @php
                                                $tags = array_filter((array) data_get($order->meta_data, 'tags', []));
                                            @endphp
                                            @if ($tags !== [])
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach ($tags as $tag)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs uppercase tracking-wide">
                                                            {{ $tag }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-xs text-gray-400 uppercase tracking-wide">—</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $statusClasses = [
                                                    'pending' => 'uppercase text-yellow-400',
                                                    'processing' => 'uppercase text-blue-400',
                                                    'completed' => 'uppercase text-green-400',
                                                    'cancelled' => 'uppercase text-red-400',
                                                    'failed' => 'uppercase text-rose-400',
                                                ];
                                            @endphp
                                            <span class="px-2 text-sm inline-flex {{ $statusClasses[$order->status] ?? 'text-gray-800' }}">
                                                {{ __(ucfirst($order->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <time datetime="{{ $order->created_at->toIso8601String() }}" data-localized-datetime>
                                                {{ $order->created_at->format('d/m/Y H:i') }}
                                            </time>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                            {{ __('No orders found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('orders._service-detail-modal')

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const serviceSelect = document.getElementById('service_code');
            const quantityShortcuts = document.querySelectorAll('.quantity-shortcut');
            const quantityInput = document.getElementById('quantity');
            const totalPriceText = document.getElementById('total_price_text');
            const totalPriceInput = document.getElementById('total_price_input');
            const serviceDetailsTrigger = document.querySelector('[data-role="service-details-trigger"]');
            const serviceDetailsModal = document.querySelector('[data-role="service-details-modal"]');
            const modalTitle = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-modal-title"]') : null;
            const modalDescription = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-modal-description"]') : null;
            const modalPrice = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-modal-price"]') : null;
            const modalBackdrop = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-details-backdrop"]') : null;
            const modalCloseButtons = serviceDetailsModal ? serviceDetailsModal.querySelectorAll('[data-role="service-modal-close"]') : [];
            const currencyLabel = @json(__('currency.xu'));
            const noDescriptionFallback = @json(__('orders.no_description'));

            function calculateTotalPrice() {
                const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
                const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
                const quantity = parseInt(quantityInput.value) || 0;
                const total = price * quantity;
                const formattedTotal = total.toFixed(2);

                totalPriceText.textContent = formattedTotal;
                totalPriceInput.value = formattedTotal;
            }

            function getSelectedServiceDetails() {
                if (!serviceSelect) {
                    return null;
                }

                const selectedOption = serviceSelect.selectedOptions[0];

                if (!selectedOption || !selectedOption.value) {
                    return null;
                }

                const optionName = selectedOption.dataset.name ? selectedOption.dataset.name.trim() : selectedOption.textContent.trim();

                return {
                    name: optionName,
                    description: selectedOption.dataset.description || '',
                    unitPrice: parseFloat(selectedOption.dataset.price) || 0
                };
            }

            function updateDetailsTrigger() {
                if (!serviceDetailsTrigger) {
                    return;
                }

                const details = getSelectedServiceDetails();

                if (!details) {
                    serviceDetailsTrigger.classList.add('hidden');
                    serviceDetailsTrigger.setAttribute('aria-hidden', 'true');
                    serviceDetailsTrigger.disabled = true;
                    return;
                }

                serviceDetailsTrigger.classList.remove('hidden');
                serviceDetailsTrigger.removeAttribute('aria-hidden');
                serviceDetailsTrigger.disabled = false;
            }

            function closeServiceModal() {
                if (!serviceDetailsModal) {
                    return;
                }

                serviceDetailsModal.classList.add('hidden');
                serviceDetailsModal.setAttribute('aria-hidden', 'true');
                document.removeEventListener('keydown', handleEscapeKey);
            }

            function openServiceModal(details) {
                if (!serviceDetailsModal) {
                    return;
                }

                if (modalTitle) {
                    modalTitle.textContent = details.name;
                }

                if (modalDescription) {
                    modalDescription.textContent = details.description || noDescriptionFallback;
                }

                if (modalPrice) {
                    modalPrice.textContent = `${details.unitPrice.toFixed(2)} ${currencyLabel}`;
                }

                serviceDetailsModal.classList.remove('hidden');
                serviceDetailsModal.setAttribute('aria-hidden', 'false');
                document.addEventListener('keydown', handleEscapeKey);
            }

            function handleEscapeKey(event) {
                if (event.key === 'Escape') {
                    closeServiceModal();
                }
            }

            if (serviceSelect) {
                serviceSelect.addEventListener('change', () => {
                    calculateTotalPrice();
                    updateDetailsTrigger();
                });
            }

            if (serviceDetailsTrigger) {
                serviceDetailsTrigger.addEventListener('click', () => {
                    const details = getSelectedServiceDetails();

                    if (details) {
                        openServiceModal(details);
                    }
                });
            }

            modalCloseButtons.forEach((button) => {
                button.addEventListener('click', closeServiceModal);
            });

            if (modalBackdrop) {
                modalBackdrop.addEventListener('click', closeServiceModal);
            }

            quantityInput.addEventListener('input', calculateTotalPrice);

            quantityShortcuts.forEach(button => {
                button.addEventListener('click', function () {
                    quantityInput.value = this.getAttribute('data-amount');
                    // Trigger input event to recalculate total price
                    quantityInput.dispatchEvent(new Event('input'));
                });
            });

            // Calculate total price on page load in case of old input
            calculateTotalPrice();
            updateDetailsTrigger();
        });
    </script>
    @endpush
</x-app-layout>
