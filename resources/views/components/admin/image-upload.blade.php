{{--
    Komponen upload gambar untuk modul CRUD.

    Pakai:
    <x-admin.image-upload
        name="image"
        label="Foto Utama"
        :value="$item->image ?? null"
        folder="berita"
        required
    />
--}}

@props([
    'name',
    'label',
    'value' => null,
    'help' => 'Format JPG, PNG, atau WebP. Maksimal 4 MB.',
    'required' => false,
    'height' => 180,
])

<div class="mb-4">

    <label class="form-label fw-semibold">
        {{ $label }}

        @if ($required)
            <span class="text-danger">*</span>
        @else
            <span class="text-muted fw-normal">(opsional)</span>
        @endif
    </label>

    <div class="image-upload-preview mb-2"
         style="max-width: 320px;">

        @if ($value)
            <img src="{{ asset('storage/' . $value) }}"
                 alt="Preview {{ $label }}"
                 id="preview-{{ $name }}">

            <div class="image-upload-empty d-none"
                 id="empty-{{ $name }}">
                <i class="bi bi-image"></i>
                <span>Belum ada gambar</span>
            </div>
        @else
            <img src=""
                 alt=""
                 class="d-none"
                 id="preview-{{ $name }}">

            <div class="image-upload-empty"
                 id="empty-{{ $name }}">
                <i class="bi bi-image"></i>
                <span>Belum ada gambar</span>
            </div>
        @endif

    </div>

    <input type="file"
           name="{{ $name }}"
           id="input-{{ $name }}"
           class="form-control @error($name) is-invalid @enderror"
           accept="image/jpeg,image/png,image/webp"
           onchange="previewImage('{{ $name }}')">

    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

    <div class="form-text">
        {{ $help }}
    </div>

</div>

@push('scripts')
<script>

function previewImage(field)
{
    const input =
        document.getElementById(
            'input-' + field
        );

    const preview =
        document.getElementById(
            'preview-' + field
        );

    const empty =
        document.getElementById(
            'empty-' + field
        );


    if (!input || !input.files || !input.files[0]) {
        return;
    }


    const reader = new FileReader();

    reader.onload = function (event) {

        preview.src = event.target.result;
        preview.classList.remove('d-none');
        empty.classList.add('d-none');

    };

    reader.readAsDataURL(input.files[0]);

}

</script>
@endpush