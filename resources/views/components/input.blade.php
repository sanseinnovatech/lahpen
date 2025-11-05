@props(['disabled' => false])

<input
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge(['class' => '
        border-gray-300
        focus:border-blue-500
        focus:ring-blue-500
        rounded-lg
        shadow-sm
        p-2
        text-sm
        text-gray-700
        transition
        duration-200
        ease-in-out
        focus:outline-none
        disabled:bg-gray-100
        disabled:cursor-not-allowed
    ']) !!}
>
