<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-mauve']) }}>
    {{ $slot }}
</button>
