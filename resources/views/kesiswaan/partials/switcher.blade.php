{{--
    Pilihan kategori kesiswaan.
    Dipakai bersama oleh halaman
    kegiatan dan halaman struktur.
--}}

<div class="kesiswaan-switcher-wrap">

    <div class="container">

        <nav class="kesiswaan-switcher"
             aria-label="Pilih kategori kesiswaan">

            @foreach (\App\Models\Kesiswaan::KATEGORI as $key => $label)

                <a href="{{ route('kesiswaan.index', \App\Models\Kesiswaan::slugFor($key)) }}"
                   class="kesiswaan-switcher-btn {{ $kategori === $key ? 'active' : '' }}">

                    <i class="bi {{ \App\Models\Kesiswaan::ikonFor($key) }}"></i>

                    <span>{{ $label }}</span>

                </a>

            @endforeach

        </nav>

    </div>

</div>
