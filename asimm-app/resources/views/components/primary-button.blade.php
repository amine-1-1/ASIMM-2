<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-asimm-500 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-asimm-600 focus:bg-asimm-600 active:bg-asimm-700 focus:outline-none focus:ring-2 focus:ring-asimm-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
