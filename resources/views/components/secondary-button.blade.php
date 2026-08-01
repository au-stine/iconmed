<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-surface']) }}>
    {{ $slot }}
</button>
