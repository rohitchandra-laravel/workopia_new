@props([
    'url' => '/',
    'icon' => null,
    'block' => null,
    'bgColorClass' => 'bg-yellow-500',
    'hoverColorClass' => 'hover:bg-yellow-600',
    'textColorClass' => 'text-black',
    'blockClass' => null,
])


<a href="{{ $url }}"
    class="{{ $bgColorClass }} {{ $hoverColorClass }} {{ $textColorClass }} {{ $block ? 'block' : '' }} px-4 py-2 rounded hover:shadow-md transition duration-300">
    @if ($icon)
        <i class="fa fa-{{ $icon }} mr-1"></i>
    @endif
    {{ $slot }}

</a>
