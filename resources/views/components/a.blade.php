<a {{ $attributes->class([
    'text-sm font-semibold hover:text-gray-800',
    route($route) == url()->current() ? 'text-gray-800' : 'text-gray-400'
])->merge([
    'href' => route($route)
]) }}>
    {{ $slot }}
</a>
