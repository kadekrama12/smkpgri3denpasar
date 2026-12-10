{{--
    |--------------------------------------------------------------------------
    | Tab navigasi antar sub-halaman admin
    |--------------------------------------------------------------------------
    |
    | Dipakai di modul humas yang punya beberapa
    | sub-halaman (Prakrin: Tentang / Alur /
    | Dokumen, BKK: Tentang / Fungsi / Lowongan).
    |
    | <x-admin.tabs :items="[
    |     ['label' => 'Tentang', 'url' => route('admin.prakerin.index'), 'active' => true],
    |     ['label' => 'Alur Kegiatan', 'url' => route('admin.prakerin.alur')],
    | ]" />
    |
    --}}

@props([
    'items' => [],
])

<div class="admin-tabs mb-4">

    @foreach ($items as $item)

        <a href="{{ $item['url'] }}"
           class="admin-tab {{ ! empty($item['active']) ? 'active' : '' }}">
            {{ $item['label'] }}
        </a>

    @endforeach

</div>
