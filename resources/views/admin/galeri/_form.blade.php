{{--
    Form Galeri.

    Sengaja hanya berisi satu isian:
    UNGGAH FOTO.

    expected $item: null atau model Galeri
--}}

<div class="row justify-content-center">

    <div class="col-lg-6">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4 text-center">

                {{-- PREVIEW --}}

                <x-admin.image-upload
                    name="image"
                    label="Pilih Foto"
                    :value="$item->image ?? null"
                    required
                    help="Format JPG, PNG, atau WebP. Maksimal 4 MB." />

                <button type="submit"
                        class="btn btn-primary w-100 mt-3">

                    <i class="bi bi-cloud-arrow-up me-1"></i>

                    {{ $item ? 'Ganti Foto' : 'Unggah Foto' }}

                </button>

                <a href="{{ route('admin.galeri.index') }}"
                   class="btn btn-light w-100 mt-2">

                    Batal

                </a>

            </div>

        </div>


        {{-- INFO --}}

        <div class="alert alert-info border-0 shadow-sm mt-3">

            <i class="bi bi-info-circle me-2"></i>

            <span class="small">
                Foto akan otomatis tampil di slider
                Galeri pada halaman depan website.
                Anda bisa menghapus atau
                menyembunyikan foto kapan saja.
            </span>

        </div>

    </div>

</div>