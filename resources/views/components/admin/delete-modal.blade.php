{{--
    |--------------------------------------------------------------------------
    | Modal konfirmasi hapus (reusable)
    |--------------------------------------------------------------------------
    |
    | Dipakai semua halaman daftar di Dashboard
    | Admin.
    |
    | Tombol hapus memakai atribut:
    |   data-bs-toggle="modal"
    |   data-bs-target="#{{ $id }}"
    |   data-hapus-url="..."
    |   data-hapus-judul="..."
    |
    | JavaScript di layouts/admin.blade.php
    | membaca atribut tersebut dan mengisi
    | form + judul di dalam modal.
    |
    --}}

@props([
    'id' => 'modalHapus',
    'title' => 'Hapus Data',
    'catatan' => 'Tindakan ini tidak dapat dibatalkan.',
])

<div class="modal fade"
     id="{{ $id }}"
     tabindex="-1"
     aria-labelledby="{{ $id }}Label"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title"
                    id="{{ $id }}Label">
                    {{ $title }}
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"></button>

            </div>

            <div class="modal-body">

                <p class="mb-0">
                    Yakin ingin menghapus
                    <strong data-hapus-judul></strong>?
                </p>

                <p class="text-muted small mb-0 mt-2">
                    {{ $catatan }}
                </p>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                    Batal
                </button>

                <form action="#"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>
                        Ya, Hapus
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>
