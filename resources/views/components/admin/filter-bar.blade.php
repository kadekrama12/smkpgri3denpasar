{{--
    |--------------------------------------------------------------------------
    | Filter bar untuk halaman daftar di Dashboard Admin
    |--------------------------------------------------------------------------
    |
    | Satu komponen untuk semua modul supaya
    | tampilan, nama parameter, dan perilakunya
    | konsisten:
    |
    |   - q         : kata kunci pencarian
    |   - sort      : kunci urut (whitelist server)
    |   - dari      : tanggal awal
    |   - sampai    : tanggal akhir
    |   - status    : aktif / nonaktif (opsional)
    |   - kategori  : kategori (opsional)
    |   - per_page  : jumlah data per halaman
    |
    | Semua state disimpan di query string
    | supaya bisa di-refresh dan dibagikan.
    |
    | <x-admin.filter-bar
    |     :action="route('admin.berita.index')"
    |     :search="$filter['q']"
    |     :sort="$filter['sort']"
    |     :sort-options="['az' => 'A-Z (Judul)', ...]"
    |     :dari="$filter['dari']"
    |     :sampai="$filter['sampai']"
    |     :per-page="$filter['per_page']"
    |     :reset-url="route('admin.berita.index')" />
    |
    --}}

@props([
    'action' => '',
    'search' => '',
    'searchPlaceholder' => 'Cari data...',
    'sort' => 'terbaru',
    'sortOptions' => [],
    'perPage' => 10,
    'perPageOptions' => [10, 25, 50],
    'dari' => null,
    'sampai' => null,
    'showDate' => true,
    'showStatus' => false,
    'status' => '',
    'statusOptions' => [],
    'showCategory' => false,
    'category' => '',
    'categoryOptions' => [],
    'resetUrl' => null,
    'summary' => null,
])

<form method="GET"
      action="{{ $action }}"
      class="admin-filter-bar"
      data-filter-bar>

    <div class="row g-2 align-items-end">

        {{-- PENCARIAN --}}

        <div class="col-12 col-lg-4 col-xl-3">

            <label class="admin-filter-label"
                   for="filterSearch">
                Cari
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>

                <input type="search"
                       id="filterSearch"
                       name="q"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="{{ $searchPlaceholder }}"
                       autocomplete="off"
                       data-filter-search>

                <button type="button"
                        class="btn btn-outline-secondary"
                        data-filter-clear
                        aria-label="Hapus kata kunci pencarian"
                        @if (! $search) hidden @endif>

                    <i class="bi bi-x-lg"></i>

                </button>

            </div>

        </div>


        {{-- URUTKAN --}}

        @if (! empty($sortOptions))

            <div class="col-12 col-sm-6 col-lg-2">

                <label class="admin-filter-label"
                       for="filterSort">
                    Urutkan
                </label>

                <select id="filterSort"
                        name="sort"
                        class="form-select"
                        data-filter-select>

                    @foreach ($sortOptions as $key => $label)

                        <option value="{{ $key }}"
                                @selected($sort === $key)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

            </div>

        @endif


        {{-- TANGGAL DARI --}}

        @if ($showDate)

            <div class="col-6 col-lg-2">

                <label class="admin-filter-label"
                       for="filterDari">
                    Dari tanggal
                </label>

                <input type="date"
                       id="filterDari"
                       name="dari"
                       value="{{ $dari }}"
                       class="form-control"
                       data-filter-select>

            </div>


            {{-- TANGGAL SAMPAI --}}

            <div class="col-6 col-lg-2">

                <label class="admin-filter-label"
                       for="filterSampai">
                    Sampai
                </label>

                <input type="date"
                       id="filterSampai"
                       name="sampai"
                       value="{{ $sampai }}"
                       class="form-control"
                       data-filter-select>

            </div>

        @endif


        {{-- STATUS --}}

        @if ($showStatus && ! empty($statusOptions))

            <div class="col-12 col-sm-6 col-lg-2">

                <label class="admin-filter-label"
                       for="filterStatus">
                    Status
                </label>

                <select id="filterStatus"
                        name="status"
                        class="form-select"
                        data-filter-select>

                    <option value="">
                        Semua
                    </option>

                    @foreach ($statusOptions as $key => $label)

                        <option value="{{ $key }}"
                                @selected($status === $key)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

            </div>

        @endif


        {{-- KATEGORI --}}

        @if ($showCategory && ! empty($categoryOptions))

            <div class="col-12 col-sm-6 col-lg-2">

                <label class="admin-filter-label"
                       for="filterKategori">
                    Kategori
                </label>

                <select id="filterKategori"
                        name="kategori"
                        class="form-select"
                        data-filter-select>

                    <option value="">
                        Semua
                    </option>

                    @foreach ($categoryOptions as $key => $label)

                        <option value="{{ $key }}"
                                @selected($category === $key)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

            </div>

        @endif


        {{-- JUMLAH PER HALAMAN --}}

        <div class="col-6 col-lg-2">

            <label class="admin-filter-label"
                   for="filterPerPage">
                Per halaman
            </label>

            <select id="filterPerPage"
                    name="per_page"
                    class="form-select"
                    data-filter-select>

                @foreach ($perPageOptions as $jumlah)

                    <option value="{{ $jumlah }}"
                            @selected((int) $perPage === (int) $jumlah)>
                        {{ $jumlah }}
                    </option>

                @endforeach

            </select>

        </div>


        {{-- TOMBOL --}}

        <div class="col-12 col-lg-auto admin-filter-buttons">

            <div class="d-flex flex-wrap gap-2">

                <button type="submit"
                        class="btn btn-primary btn-sm">
                    <i class="bi bi-funnel me-1"></i>
                    Terapkan
                </button>

                @if ($resetUrl)
                    <a href="{{ $resetUrl }}"
                       class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                @endif

            </div>

        </div>

    </div>


    {{-- RINGKASAN --}}

    <div class="admin-filter-foot">

        <p class="admin-filter-summary mb-0">
            @if ($summary)
                {{ $summary }}
            @else
                <i class="bi bi-info-circle me-1"></i>
                Gunakan pencarian untuk menyaring data.
            @endif
        </p>

    </div>

</form>
