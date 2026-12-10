<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Konfigurasi filter untuk satu halaman
 * daftar di Dashboard Admin.
 *
 * Dipakai di semua controller index supaya
 * tidak ada duplikasi kode. Controller
 * cukup menulis:
 *
 *   $filter = new ListFilter([
 *       'search' => ['title', 'kategori'],
 *       'sort'   => ['az' => ['title', 'asc']],
 *       'date'   => 'created_at',
 *   ]);
 *
 *   $items = $filter->apply(Model::query(), $request)
 *       ->paginate($filter->perPage($request))
 *       ->withQueryString();
 *
 * Semua state filter tersimpan di query
 * string supaya bisa di-refresh, dibagikan,
 * dan tetap aktif saat pindah halaman.
 */
class ListFilter
{
    /**
     * @var array<int, string>
     */
    public array $searchColumns = [];

    /**
     * @var array<string, array{0: string, 1: string}>
     */
    public array $sortMap = [];

    public ?string $dateColumn = null;

    public ?string $statusColumn = null;

    public ?string $categoryColumn = null;

    /**
     * @var array<string, string>
     */
    public array $categoryValues = [];

    /**
     * @var array<int, int>
     */
    public array $perPageOptions = [10, 25, 50];

    public int $defaultPerPage = 10;

    public string $defaultSort = 'terbaru';

    public function __construct(array $config = [])
    {
        $this->searchColumns =
            $config['search'] ?? [];

        $this->sortMap =
            $config['sort'] ?? [];

        $this->dateColumn =
            $config['date'] ?? null;

        $this->statusColumn =
            $config['status'] ?? null;

        $this->categoryColumn =
            $config['categoryColumn'] ?? null;

        $this->categoryValues =
            $config['category'] ?? [];

        if (isset($config['perPageOptions'])) {
            $this->perPageOptions =
                $config['perPageOptions'];
        }

        if (isset($config['defaultPerPage'])) {
            $this->defaultPerPage =
                (int) $config['defaultPerPage'];
        }

        if (isset($config['defaultSort'])) {
            $this->defaultSort =
                $config['defaultSort'];
        }
    }

    /**
     * Terapkan semua filter ke query.
     */
    public function apply(
        Builder $query,
        Request $request
    ): Builder {
        if (! empty($this->searchColumns)) {
            $query = $query->search(
                $request->query('q'),
                $this->searchColumns
            );
        }

        $query = $query->sortBy(
            $this->sortKey($request),
            $this->sortMap
        );

        if ($this->dateColumn) {
            $query = $query->dateRange(
                $request->query('dari'),
                $request->query('sampai'),
                $this->dateColumn
            );
        }

        $query = $this->applyStatus(
            $query,
            $request
        );

        return $this->applyCategory(
            $query,
            $request
        );
    }

    /**
     * Filter status aktif / nonaktif.
     */
    protected function applyStatus(
        Builder $query,
        Request $request
    ): Builder {
        if (! $this->statusColumn) {
            return $query;
        }

        $status = (string) $request->query(
            'status',
            ''
        );

        if ($status === 'aktif') {
            $query->where(
                $this->statusColumn,
                true
            );
        } elseif ($status === 'nonaktif') {
            $query->where(
                $this->statusColumn,
                false
            );
        }

        return $query;
    }

    /**
     * Filter kategori (hanya nilai yang
     * ada di whitelist yang dipakai).
     */
    protected function applyCategory(
        Builder $query,
        Request $request
    ): Builder {
        if (! $this->categoryColumn) {
            return $query;
        }

        $kategori = (string) $request->query(
            'kategori',
            ''
        );

        if (isset($this->categoryValues[$kategori])) {
            $query->where(
                $this->categoryColumn,
                $this->categoryValues[$kategori]
            );
        }

        return $query;
    }

    /**
     * Jumlah data per halaman (10/25/50).
     */
    public function perPage(Request $request): int
    {
        $jumlah = (int) $request->query(
            'per_page',
            $this->defaultPerPage
        );

        if (! in_array(
            $jumlah,
            $this->perPageOptions,
            true
        )) {
            return $this->defaultPerPage;
        }

        return $jumlah;
    }

    /**
     * Nilai filter yang sedang aktif,
     * dipakai oleh komponen filter bar.
     */
    public function meta(Request $request): array
    {
        return [
            'q' => trim(
                (string) $request->query('q', '')
            ),

            'sort' => $this->sortKey($request),

            'dari' => $this->tanggal(
                $request->query('dari')
            ),

            'sampai' => $this->tanggal(
                $request->query('sampai')
            ),

            'status' => (string) $request->query(
                'status',
                ''
            ),

            'kategori' => (string) $request->query(
                'kategori',
                ''
            ),

            'per_page' => $this->perPage($request),
        ];
    }

    /**
     * Kunci urut yang sedang aktif.
     */
    public function sortKey(Request $request): string
    {
        $sort = (string) $request->query(
            'sort',
            $this->defaultSort
        );

        if (! isset($this->sortMap[$sort])) {
            return $this->defaultSort;
        }

        return $sort;
    }

    /**
     * Normalisasi tanggal Y-m-d.
     */
    protected function tanggal($nilai): ?string
    {
        $nilai = trim((string) $nilai);

        if ($nilai === '') {
            return null;
        }

        $waktu = \DateTime::createFromFormat(
            'Y-m-d',
            $nilai
        );

        if (! $waktu
            || $waktu->format('Y-m-d') !== $nilai
        ) {
            return null;
        }

        return $nilai;
    }
}
