<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-archiva-blue border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-archiva-dark focus:bg-archiva-dark active:bg-archiva-green focus:outline-none focus:ring-2 focus:ring-archiva-green focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
