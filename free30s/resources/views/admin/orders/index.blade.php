<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Điều phối đơn hàng toàn hệ thống') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 overflow-hidden p-6 dark:bg-gray-900 dark:border-gray-800">
                @if (session('success'))
                    <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 font-medium text-sm text-red-600 dark:text-red-400">
                        {{ session('error') }}
                    </div>
                @endif
                @if (session('info'))
                    <div class="mb-4 font-medium text-sm text-blue-600 dark:text-blue-400">
                        {{ session('info') }}
                    </div>
                @endif

                <div class="flex flex-col gap-4 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        {{ __('Orders Overview') }}
                    </h3>
                </div>

                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <form method="GET" class="flex flex-wrap gap-3 p-4 mb-6">
                        <div>
                            <label for="filter_search" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Search') }}</label>
                            <input id="filter_search" type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="mt-1 w-52 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100" placeholder="{{ __('Order ID, URL, user...') }}">
                        </div>

                        <div>
                            <label for="filter_status" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Status') }}</label>
                            @php
                                $currentStatus = $filters['status'] ?? 'pending';
                            @endphp
                            <select id="filter_status" name="status" class="mt-1 w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100">
                                <option value="all" @selected($currentStatus === 'all')>{{ __('All') }}</option>
                                <option value="pending" @selected($currentStatus === 'pending')>{{ __('Pending') }}</option>
                                <option value="processing" @selected($currentStatus === 'processing')>{{ __('Processing') }}</option>
                                <option value="completed" @selected($currentStatus === 'completed')>{{ __('Completed') }}</option>
                                <option value="cancelled" @selected($currentStatus === 'cancelled')">{{ __('Cancelled') }}</option>
                                <option value="failed" @selected($currentStatus === 'failed')">{{ __('Failed') }}</option>
                            </select>
                        </div>

                        <div>
                            <label for="filter_service" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Service') }}</label>
                            <select id="filter_service" name="service_id" class="mt-1 w-52 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100">
                                <option value="">{{ __('All') }}</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}" @selected(($filters['service_id'] ?? '') == $service->id)>{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="filter_date_from" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('From') }}</label>
                            <input id="filter_date_from" type="date" name="date_from" class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100" value="{{ $filters['date_from'] ?? '' }}">
                        </div>

                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('To') }}</label>
                            <input id="filter_date_to" type="date" name="date_to" class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100" value="{{ $filters['date_to'] ?? '' }}">
                        </div>

                        <div>
                            <label class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-2 border border-[#1b1b18] bg-[#1b1b18] text-white text-sm leading-normal transition ease-in-out duration-150 hover:bg-black hover:border-black focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-gray-50 dark:focus:ring-offset-gray-900 disabled:opacity-50 rounded-md">
                                {{ __('Filter') }}
                            </button>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-gray-700 text-sm leading-normal transition ease-in-out duration-150 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:ring-offset-2 rounded-md dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300">
                            <tr>
                                <th scope="col" class="px-6 py-3">{{ __('ID') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('User') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Service') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Quantity') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Total Price') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Tags') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Status') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Created At') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                    <td class="px-6 py-4 font-mono text-gray-900 dark:text-gray-100">#{{ $order->id }}</td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                        {{ optional($order->user)->name ?? __('Guest') }}
                                        @if ($order->user)
                                            <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $order->user->email }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                        {{ optional($order->boosterService)->name ?? __('N/A') }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                        {{ number_format($order->quantity) }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                        {{ number_format($order->total_price, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                        @php
                                            $tags = array_filter((array) data_get($order->meta_data, 'tags', []));
                                        @endphp
                                        @if ($tags !== [])
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($tags as $tag)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wide">
                                                        {{ $tag }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-xs uppercase tracking-wide text-gray-400 dark:text-gray-500">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wide
                                            @switch($order->status)
                                                @case('pending') text-yellow-800 dark:text-yellow-300 @break
                                                @case('processing') text-blue-800 dark:text-blue-300 @break
                                                @case('completed') text-green-800 dark:text-green-300 @break
                                                @case('cancelled') text-red-800 dark:text-red-300 @break
                                                @case('failed') text-rose-800 dark:text-rose-300 @break
                                                @default text-gray-800  dark:text-gray-200
                                            @endswitch
                                        ">
                                            {{ __(ucfirst($order->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                        <time datetime="{{ $order->created_at->toIso8601String() }}" data-localized-datetime>
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </time>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        @if ($order->status === 'pending')
                                            <div class="flex items-center gap-2 justify-end">
                                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="processing">
                                                    <button type="submit" class="text-indigo-600 hover:text-indigo-900 ml-2">
                                                        {{ __('Process') }}
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="text-red-600 hover:text-red-900 ml-2">
                                                        {{ __('Cancel') }}
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('No actions available') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                        {{ __('No orders found for the selected filters.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
