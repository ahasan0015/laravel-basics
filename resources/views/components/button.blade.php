@props([
    'disable' => false,
    'bg'=> 'dark',
    'herf'=> '#',
])

<button class="btn btn-{{ $bg }}" {{ $disable ? 'disabled': '' }}>
    {{ $slot }}
</button>
{{-- <button type="submit" class="btn btn-{{ $bg }}" {{ $disable ? 'disabled': '' }}>
    {{ $slot }}
</button> --}}