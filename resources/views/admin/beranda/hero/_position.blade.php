{{--
    Formulir posisi fokus gambar hero.

    Nilai ini jadi style inline
    object-position pada elemen <img>,
    supaya wajah / objek utama foto
    tetap terlihat saat gambar dipotong
    (object-fit: cover) di berbagai
    ukuran layar.
--}}

<div class="mb-3">

    <label class="form-label fw-semibold">
        Posisi Fokus Foto
    </label>

    <select
        name="object_position"
        class="form-control @error('object_position') is-invalid @enderror"
    >

        @foreach (\App\Models\HeroSlide::POSISI as $value => $label)

            <option
                value="{{ $value }}"
                {{ old('object_position', $hero->object_position ?? 'center 25%') === $value ? 'selected' : '' }}
            >
                {{ $label }}
            </option>

        @endforeach

    </select>

    @error('object_position')

        <div class="invalid-feedback">
            {{ $message }}
        </div>

    @enderror

    <div class="form-text">
        Menentukan bagian foto yang tetap terlihat
        saat banner dipotong. Pilih
        <strong>Tengah 25%</strong> untuk foto
        yang fokusnya di bagian atas (wajah).
    </div>

</div>
