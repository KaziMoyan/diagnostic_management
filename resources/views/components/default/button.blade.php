<button {{ $attributes->merge(['class' => 'btn '.$class,'type' => $type]) }}>
    {{ $slot }}
</button>
