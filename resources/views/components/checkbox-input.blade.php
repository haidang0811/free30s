@props(['disabled' => false, 'checked' => false])

<input
    type="checkbox"
    {{ $disabled ? 'disabled' : '' }}
    {{ $checked ? 'checked' : '' }}
    {!! $attributes->merge([
        'class' => 'rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800'
    ]) !!}>
