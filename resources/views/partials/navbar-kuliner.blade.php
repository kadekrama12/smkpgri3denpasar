{{--
    | navbar-expand-xl : menu penuh pada
    | lebar >= 1200px. Pada 1200-1279px
    | dipaksa collapsed lewat CSS
    | supaya batasnya tepat 1280px.
--}}

<nav class="navbar navbar-expand-xl culinary-navbar">

    <div class="container">

        {{-- LOGO SEKOLAH --}}

        <a
            href="{{ route('home') }}"
            class="navbar-brand culinary-brand"
        >

            <div class="brand-logo">

                <img
                    src="{{ asset('assets/images/logo.jpg') }}"
                    alt="Logo SMK PGRI 3 Denpasar"
                >

            </div>


            <div class="brand-text">

                <strong>
                    SMK PGRI 3
                </strong>

                <span>
                    DENPASAR
                </span>

            </div>

        </a>


        {{-- KEMBALI KE BERANDA --}}

        <a
            href="{{ route('home') }}"
            class="btn culinary-back-button"
        >

            <i class="bi bi-arrow-left"></i>

            <span>
                Kembali ke Beranda
            </span>

        </a>

    </div>

</nav>