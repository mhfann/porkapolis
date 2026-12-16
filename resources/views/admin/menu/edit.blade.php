<!-- Modal Ubah Menu -->
@php
$gagalUbah = $errors->any() && old('_method') === 'PUT';
@endphp
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="editForm" action="" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Ubah Menu</h5>
                    <button class="close" type="button" data-bs-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                </div>

                <div class="modal-body">

                    @if ($gagalUbah)
                    <div class="alert alert-danger" id="editErrors" role="alert">
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="edit_nama_menu">Nama Menu</label>
                        <input type="text" name="nama_menu" id="edit_nama_menu" class="form-control"
                            placeholder="Contoh: Nasi Goreng" maxlength="255" autocomplete="off" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-7">
                            <label for="edit_harga">Harga</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="text" inputmode="numeric" name="harga" id="edit_harga" class="form-control"
                                    placeholder="25000" autocomplete="off" required
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                            </div>
                        </div>
                        <div class="form-group col-5">
                            <label for="edit_stok">Stok</label>
                            <input type="text" inputmode="numeric" name="stok" id="edit_stok" class="form-control"
                                placeholder="0" autocomplete="off" required
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="edit_keterangan">Keterangan <small class="text-muted">(opsional)</small></label>
                        <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="3"
                            placeholder="Masukkan keterangan..."></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
    (function() {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        const btnSimpan = form.querySelector('[type="submit"]');
        const harga = document.getElementById('edit_harga');

        // Harga dari kolom decimal (25000.00) dijadikan 25000
        modal.addEventListener('shown.bs.modal', function() {
            harga.value = harga.value.replace(/\.\d{1,2}$/, '');
        });

        // Hapus pesan error lama, supaya tidak muncul di data lain
        modal.addEventListener('hidden.bs.modal', function() {
            const errors = document.getElementById('editErrors');
            if (errors) errors.remove();
        });

        // Simpan URL update (dipakai lagi jika validasi gagal) dan kunci tombol
        form.addEventListener('submit', function() {
            sessionStorage.setItem('editMenuAction', form.action);
            btnSimpan.disabled = true;
        });
        window.addEventListener('pageshow', function() {
            btnSimpan.disabled = false;
        });

        @if($gagalUbah)
        // Buka kembali modal jika validasi gagal
        window.addEventListener('load', function() {
            const action = sessionStorage.getItem('editMenuAction');
            if (!action) return;

            form.action = action;
            document.getElementById('edit_nama_menu').value = @json(old('nama_menu'));
            document.getElementById('edit_harga').value = @json(old('harga'));
            document.getElementById('edit_stok').value = @json(old('stok'));
            document.getElementById('edit_keterangan').value = @json(old('keterangan'));
            new bootstrap.Modal(modal).show();
        });
        @endif
    })();
</script>
<!-- End Modal Ubah Menu -->