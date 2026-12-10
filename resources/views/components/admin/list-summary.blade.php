{{--
    |--------------------------------------------------------------------------
    | Ringkasan hasil daftar (Bahasa Indonesia)
    |--------------------------------------------------------------------------
    |
    | Contoh: "Menampilkan 1-10 dari 54 data".
    | Dipakai di atas pagination pada semua
    | halaman daftar di Dashboard Admin.
    |
    --}}

@props([
    'items' => null,
    'label' => 'data',
])

@if ($items)

    <p class="admin-list-summary">
        Menampilkan
        <strong>{{ $items->firstItem() ?? 0 }}</strong>-<strong>{{ $items->lastItem() ?? 0 }}</strong>
        dari
        <strong>{{ $items->total() }}</strong>
        {{ $label }}
    </p>

@endif
