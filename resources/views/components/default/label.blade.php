<label {{ $attributes->merge(['required' => $required,'for' => $for]) }}>
    {{ $slot }}
</label>
