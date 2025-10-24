<a {{ $attributes->merge([
    'class' => 'mt-4 bg-indigo-800 text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition-colors duration-300'
    ]) }}>
    {{ $slot }}
</a>