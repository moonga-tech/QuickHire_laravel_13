@props(['user', 'size' => 'md'])

@php
$sizes = [
    'sm' => 'h-8 w-8 text-sm',
    'md' => 'h-12 w-12 text-xl',
    'lg' => 'h-16 w-16 text-2xl',
];
$cls = $sizes[$size] ?? $sizes['md'];
@endphp

@if ($user->avatar)
    <img src="{{ Storage::url($user->avatar) }}"
         class="{{ $cls }} rounded-full object-cover" />
@else
    <div class="{{ $cls }} rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-600">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
@endif
