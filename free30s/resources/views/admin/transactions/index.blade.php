<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Giám sát giao dịch ví') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 overflow-hidden p-6">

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

                <div class="flex flex-col gap-4 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        {{ __('Transactions Overview') }}
                    </h3>
                </div>

                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <form method="GET" class="flex flex-wrap gap-3 p-4 mb-6">
                        <div>
                            <label for="filter_search" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Search') }}</label>
                            <input id="filter_search" type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="mt-1 w-52 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100" placeholder="{{ __('User name or email') }}">
                        </div>

                        <div>
                            <label for="filter_type" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Type') }}</label>
                            <select id="filter_type" name="type" class="mt-1 w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100">
                                <option value="">{{ __('All') }}</option>
                                <option value="deposit" @selected(($filters['type'] ?? '') === 'deposit')>{{ __('Deposit') }}</option>
                                <option value="withdraw" @selected(($filters['type'] ?? '') === 'withdraw')>{{ __('Withdraw') }}</option>
                                <option value="transfer" @selected(($filters['type'] ?? '') === 'transfer')>{{ __('Transfer') }}</option>
                                <option value="payment" @selected(($filters['type'] ?? '') === 'payment')>{{ __('Payment') }}</option>
                            </select>
                        </div>

                        <div>
                            <label for="filter_status" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Status') }}</label>
                            @php
                                $currentStatus = $filters['status'] ?? 'pending';
                            @endphp
                            <select id="filter_status" name="status" class="mt-1 w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100">
                                <option value="all" @selected($currentStatus === 'all')>{{ __('All') }}</option>
                                <option value="pending" @selected($currentStatus === 'pending')>{{ __('Pending') }}</option>
                                <option value="completed" @selected($currentStatus === 'completed')>{{ __('Completed') }}</option>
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
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-2 border border-[#1b1b18] bg-[#1b1b18] text-white text-sm leading-normal transition ease-in-out duration-150 hover:bg-black hover:border-black focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-gray-50 dark:focus:ring-offset-gray-900 disabled:opacity-50 rounded-md">
                                {{ __('Filter') }}
                            </button>
                        </div>
                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-gray-700 text-sm leading-normal transition ease-in-out duration-150 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:ring-offset-2 rounded-md dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3">{{ __('ID') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('User') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Type') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Amount') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Date') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Details') }}</th>
                                <th scope="col" class="px-6 py-3"><span class="sr-only">{{ __('Actions') }}</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $transaction)
                                <tr class="bg-white border dark:bg-gray-800 dark:border-gray-700">
                                    <td class="px-6 py-4">{{ $transaction->id }}</td>
                                    <td class="px-6 py-4">{{ $transaction->payable->name }} (ID: {{ $transaction->payable->id }})</td>
                                    <td class="px-6 py-4 uppercase">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $transaction->type === 'deposit' ? 'text-green-800' : 'text-red-800' }}">
                                            {{ __($transaction->type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">{{ number_format($transaction->type === 'withdraw' ? abs($transaction->amountFloat) : $transaction->amountFloat, 2) }} {{ $transaction->wallet->currency }}</td>
                                    <td class="px-6 py-4">
                                        <time datetime="{{ $transaction->created_at->toIso8601String() }}" data-localized-datetime>
                                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                                        </time>
                                    </td>
                                    <td class="px-6 py-4 text-xs">
                                        @if($transaction->meta)
                                            @foreach($transaction->meta as $key => $value)
                                                <div><strong>{{ $key }}:</strong> {{ $value }}</div>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        @if (! $transaction->confirmed)
                                            <form action="{{ route('admin.transactions.confirm', $transaction) }}" method="POST" class="inline-block">
                                                @csrf
                                                <button type="submit" class="font-medium text-green-600 dark:text-green-500 hover:underline">{{ __('Confirm') }}</button>
                                            </form>
                                            <form action="{{ route('admin.transactions.reject', $transaction) }}" method="POST" class="inline-block ml-4">
                                                @csrf
                                                <button type="submit" class="font-medium text-red-600 dark:text-red-500 hover:underline">{{ __('Reject') }}</button>
                                            </form>
                                        @else
                                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('No actions available') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center">{{ __('No pending transactions found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
