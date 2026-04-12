<form method="POST" action="{{ route('wallet.deposit.store') }}" class="space-y-6">
    @csrf

    <div>
        <label for="deposit_amount" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Amount') }}</label>
        <div class="mt-1">
            <input id="deposit_amount" name="amount" type="number" min="0" step="0.01" required value="{{ old('amount') }}" class="w-full">
        </div>
        <p class="mt-2 text-xs text-[#A1A09A]">{{ __('Minimum deposit: :amount', ['amount' => $minimumDepositFormatted ?? '0']) }}</p>
        @error('amount')
            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="deposit_method" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Payment Method') }}</label>
        <div class="mt-1">
            <select id="deposit_method" name="method" required class="w-full">
                <option value="">{{ __('Select a method') }}</option>
                @foreach (($depositMethods ?? []) as $value => $label)
                    <option value="{{ $value }}" @selected(old('method') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        @error('method')
            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="deposit_notes" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Notes (optional)') }}</label>
        <div class="mt-1">
            <textarea id="deposit_notes" name="notes" rows="4" class="w-full">{{ old('notes') }}</textarea>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('wallet.dashboard') }}" class="inline-flex items-center px-4 py-2 border border-[#3E3E3A] text-xs uppercase tracking-widest text-[#EDEDEC] hover:text-[#FF4433] transition">
            {{ __('Cancel') }}
        </a>
        <button type="submit" class="inline-flex items-center px-5 py-2 bg-[#1b1b18] border border-[#1b1b18] text-white text-sm uppercase tracking-widest hover:bg-black hover:border-black transition">
            {{ __('Confirm Deposit') }}
        </button>
    </div>
</form>
