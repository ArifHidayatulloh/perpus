@props(['type' => 'button', 'class' => ''])
<button {{ $attributes->merge(['type' => $type, 'class' => 'px-4 py-2 rounded ' . $class]) }}>
    {{ $slot }}
</button>
