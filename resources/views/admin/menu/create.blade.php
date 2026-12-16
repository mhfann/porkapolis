<!-- Modal Tambah Menu -->
@php
    $gagalTambah = $errors->any() && old('_method') !== 'PUT';
@endphp
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="createForm" action="{{ route('admin.menu.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Tambah Menu</h5>
                    <button class="close" type="button" data-bs-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                </div>

                <div class="modal-body">

                    @if ($gagalTambah)
                        <div class="alert alert-danger" id="createErrors" role="alert">
                            <ul class="mb-0 pl-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="create_nama_menu">Nama Menu</label>
                        <input type="text" name="nama_menu" id="create_nama_menu" class="form-control" value="{{ $gagalTambah ? old('nama_menu') : '' }}"
                            placeholder="Contoh: Nasi Goreng" maxlength="255" autocomplete="off" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-7">
                            <label for="create_harga">Harga</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="text" inputmode="numeric" name="harga" id="create_harga" class="form-control" value="{{ $gagalTambah ? old('harga') : '' }}"
                                    placeholder="25000" autocomplete="off" required
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                            </div>
                        </div>
                        <div class="form-group col-5">
                            <label for="create_stok">Stok</label>
                            <input type="text" inputmode="numeric" name="stok" id="create_stok" class="form-control" value="{{ $gagalTambah ? old('stok') : '' }}"
                                placeholder="0" autocomplete="off" required
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="create_keterangan">Keterangan <small class="text-muted">(opsional)</small></label>
                        <textarea name="keterangan" id="create_keterangan" class="form-control" rows="3"
                            placeholder="Masukkan keterangan...">{{ $gagalTambah ? old('keterangan') : '' }}</textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById('createForm');
        const btnSimpan = form.querySelector('[type="submit"]');

        // Cegah data tersimpan dua kali karena tombol diklik berulang
        form.addEventListener('submit', function () {
            btnSimpan.disabled = true;
        });
        window.addEventListener('pageshow', function () {
            btnSimpan.disabled = false;
        });

        @if ($gagalTambah)
            // Buka kembali modal jika validasi gagal
            window.addEventListener('load', function () {
                new bootstrap.Modal(document.getElementById('createModal')).show();
            });
        @endif
    })();
</script>
<!-- End Modal Tambah Menu -->