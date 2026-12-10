{{--
    |--------------------------------------------------------------------------
    | Breadcrumb halaman
    |--------------------------------------------------------------------------
    |
    | Dipakai di hero halaman gelap (Humas,
    | Kurikulum, dst) supaya pengguna tahu
    | posisi halaman sekarang.
    |
    | <x-breadcrumb :items="[
    |     ['label' => 'Humas', 'url' => null],
    |     ['label' => 'Partnership', 'url' => null],
    | ]" />
    |
    --}}

@props([
    'items' => [],
])

<nav class="page-crumb"
     aria-label="Breadcrumb">

    @foreach ($items as $item)

        @if (! $loop->first)
            <i class="bi bi-chevron-right crumb-sep"
               aria-hidden="true"></i>
        @endif

        @if (! empty($item['url']))
            <a href="{{ $item['url'] }}">
                {{ $item['label'] }}
            </a>
        @else
            <span aria-current="page">
                {{ $item['label'] }}
            </span>
        @endif

    @endforeach

</nav>
