@props([
    'active' => false,
    'type' => 'a'
])

@if ($type === 'a') 
    <a class="rounded-md px-3 py-2 text-sm {{$active ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'}}"
        aria-current="{{ $active ? 'page' : 'false' }}"
        {{ $attributes }}
        >{{ $slot }}</a>
@else
    <button class="rounded-md px-3 py-2 text-sm {{$active ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'}}"
    aria-current="{{ $active ? 'page' : 'false' }}"
        {{ $attributes }}
        >{{ $slot }}</button>
@endif
