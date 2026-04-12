<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Điều hành người dùng') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 mb-4">
                <div class="flex justify-end">
                    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                        {{ __('Add User') }}
                    </a>
                </div>
            </div>
            <div class="bg-white overflow-hidden">
                <div class="p-6 lg:p-8 bg-white border border-gray-200">
                    <form method="GET" class="flex flex-wrap gap-3 p-4 mb-6">
                        <div>
                            <label for="search" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Search') }}</label>
                            <input id="search" type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="mt-1 w-48 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="{{ __('Name or email') }}">
                        </div>
                        <div>
                            <label for="role" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Role') }}</label>
                            <select id="role" name="role" class="mt-1 w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">{{ __('All') }}</option>
                                <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>{{ __('Administrator') }}</option>
                                <option value="user" @selected(($filters['role'] ?? '') === 'user')>{{ __('User') }}</option>
                            </select>
                        </div>
                        <div>
                            <label for="created_from" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Created From') }}</label>
                            <input id="created_from" type="date" name="created_from" class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" value="{{ $filters['created_from'] ?? '' }}">
                        </div>
                        <div>
                            <label for="created_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Created To') }}</label>
                            <input id="created_to" type="date" name="created_to" class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" value="{{ $filters['created_to'] ?? '' }}">
                        </div>
                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-1.5 border border-[#1b1b18] bg-[#1b1b18] text-white text-sm leading-normal transition ease-in-out duration-150 hover:bg-black hover:border-black focus:outline-none focus:ring-2 focus:ring-[#FF4433]/40 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] disabled:opacity-50 dark:bg-[#eeeeec] dark:border-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:hover:border-white rounded-none">
                                {{ __('Filter') }}
                            </button>
                        </div>
                        <div>
                            <label for="filter_date_to" class="block text-xs uppercase tracking-wide text-[#A1A09A]">&nbsp;</label>
                            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Name') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Email') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Role') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Balance') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <span class="sr-only">{{ __('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($users as $user)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($user->is_admin)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ __('Administrator') }}
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ __('User') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if ($user->wallet)
                                            {{ $user->wallet->balance }}
                                        @else
                                            {{ __('N/A') }}
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-900 ml-2">{{ __('Edit') }}</a>
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('{{ __('Are you sure you want to delete this user?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 ml-2">{{ __('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
