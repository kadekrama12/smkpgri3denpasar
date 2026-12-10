{{--
    Form bersama untuk akun admin & osis.

    expected $item: null atau model User
    expected $daftarPeran: array key => label
--}}

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold"
                               for="akun-nama">
                            Nama Lengkap
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               id="akun-nama"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $item->name ?? '') }}"
                               placeholder="Contoh: Operator Sekolah"
                               required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold"
                               for="akun-username">
                            Username
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               id="akun-username"
                               name="username"
                               class="form-control @error('username') is-invalid @enderror"
                               value="{{ old('username', $item->username ?? '') }}"
                               placeholder="Contoh: operator"
                               required>

                        @error('username')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold"
                               for="akun-email">
                            Email
                            <span class="text-danger">*</span>
                        </label>

                        <input type="email"
                               id="akun-email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $item->email ?? '') }}"
                               placeholder="nama@smkpgr3denpasar.sch.id"
                               required>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold"
                               for="akun-password">
                            Password
                            @if (! $item)
                                <span class="text-danger">*</span>
                            @endif
                        </label>

                        <input type="password"
                               id="akun-password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="{{ $item
                                    ? 'Kosongkan bila tidak diganti'
                                    : 'Minimal 8 karakter' }}"
                               @if (! $item) required @endif>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold"
                               for="akun-peran">
                            Peran
                            <span class="text-danger">*</span>
                        </label>

                        <select name="role"
                                id="akun-peran"
                                class="form-select @error('role') is-invalid @enderror"
                                required>

                            @foreach ($daftarPeran as $value => $label)

                                <option value="{{ $value }}"
                                        @selected(
                                            old(
                                                'role',
                                                $item->role ?? 'admin'
                                            ) === $value
                                        )>
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>

                        @error('role')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-text">
                            Admin: semua menu kecuali kelola akun
                            &amp; akses CRUD. OSIS: hanya menu Berita.
                        </div>

                    </div>


                    <div class="col-md-6 d-flex align-items-end">

                        <div class="form-check form-switch mb-2">
                            <input type="checkbox"
                                   class="form-check-input"
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   {{ old(
                                       'is_active',
                                       $item->is_active ?? true
                                   ) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold"
                                   for="is_active">
                                Aktifkan Akun
                            </label>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="col-lg-4">

        <div class="card border-0 shadow-sm"
             style="position: sticky; top: 100px;">

            <div class="card-body p-4">

                <button type="submit"
                        class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>
                    {{ $item ? 'Perbarui Akun' : 'Simpan Akun' }}
                </button>

                <a href="{{ route('admin.akun.index') }}"
                   class="btn btn-light w-100 mt-2">
                    Batal
                </a>

            </div>

        </div>

    </div>

</div>
