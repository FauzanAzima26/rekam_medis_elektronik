<div class="modal fade" id="modalUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple">
        <div class="modal-content">
            <div class="modal-body">

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>

                <div class="text-center mb-6">
                    <h4 class="mb-2">Tambah Pengguna Baru</h4>
                    <p>Tambahkan akun pengguna baru ke sistem RME Klinik Bonam Medika.</p>
                </div>

                <form id="formUser" class="row g-6" onsubmit="return false">
                    @csrf

                    <input type="hidden" name="userId" id="userId">

                    {{-- Nama Lengkap --}}
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="name">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control name"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="off">

                        <div class="invalid-feedback" id="error-name"></div>
                    </div>

                    {{-- Email --}}
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control email"
                            placeholder="contoh@gmail.com"
                            autocomplete="off">

                        <div class="invalid-feedback" id="error-email"></div>
                    </div>

                    {{-- Password --}}
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="password">
                            Password
                        </label>

                        <div class="input-group">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control password"
                                placeholder="Masukkan password"
                                autocomplete="new-password">

                            <span class="input-group-text cursor-pointer toggle-password">
                                <i class="ti ti-eye-off"></i>
                            </span>
                        </div>

                        <div class="invalid-feedback" id="error-password"></div>
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="password_confirmation">
                            Konfirmasi Password
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password"
                            autocomplete="new-password">

                        <div class="invalid-feedback"
                            id="error-password_confirmation"></div>
                    </div>

                    {{-- Role --}}
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="role">
                            Role Pengguna
                        </label>

                        <select id="role" name="role" class="form-select">
                            <option value="" disabled>-- Pilih Role Pengguna --</option>
                            <option value="OWNER">Owner</option>
                            <option value="DOKTER">Dokter</option>
                            <option value="RESEPSIONIS">Resepsionis</option>
                        </select>

                        <div class="invalid-feedback" id="error-role"></div>
                    </div>

                    {{-- Status --}}
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="status">
                            Status Akun
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="select2 form-select status"
                            data-placeholder="Pilih Status">

                            <option value="Aktif" selected>Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>

                        <div class="invalid-feedback" id="error-status"></div>
                    </div>

                    {{-- Tombol --}}
                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-success me-3">
                            <i class="ti ti-device-floppy me-1"></i>
                            Simpan User
                        </button>

                        <button
                            type="reset"
                            class="btn btn-label-secondary"
                            data-bs-dismiss="modal">
                            Batal
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>