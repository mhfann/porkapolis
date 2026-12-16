<!-- Modal Edit Pemasukan -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="editForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Ubah Data Pemasukan</h5>
                    <button class="close" type="button" data-bs-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-body">

                    @if ($errors->any() && old('_method') === 'PUT')
                    <div class="alert alert-danger" id="editErrors" role="alert">
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="form-group mb-3">
                        <label for="edit_tanggal">Tanggal</label>
                        <input type="date" id="edit_tanggal" name="tanggal" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="edit_keterangan">Keterangan</label>
                        <textarea id="edit_keterangan" name="keterangan" class="form-control" rows="3"
                            placeholder="Masukkan keterangan..." required></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="edit_jumlah">Jumlah</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="text" id="edit_jumlah" inputmode="numeric" name="jumlah" class="form-control"
                                placeholder="Masukkan jumlah" required
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="edit_bukti">Bukti <small class="text-muted">(kosongkan jika tidak diganti, JPG/PNG/PDF, maks 2 MB)</small></label>

                        <div id="edit_bukti_lama" class="d-none mb-2">
                            <a href="#" target="_blank" rel="noopener"
                                class="d-flex align-items-center border rounded p-2 text-decoration-none">
                                <img id="editBuktiGambar" class="rounded border d-none" alt=""
                                    style="width: 56px; height: 56px; object-fit: cover;">
                                <span id="editBuktiIkon" class="d-flex align-items-center justify-content-center rounded bg-light"
                                    style="width: 56px; height: 56px;">
                                    <i class="fas fa-file fa-lg text-secondary"></i>
                                </span>
                                <span class="ml-3 flex-grow-1">
                                    <span class="d-block font-weight-bold text-dark">Bukti saat ini</span>
                                    <small class="text-muted">Klik untuk melihat ukuran penuh</small>
                                </span>
                                <i class="fas fa-external-link-alt text-secondary mr-2"></i>
                            </a>
                        </div>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="editBuktiAddon">Upload</span>
                            </div>
                            <div class="custom-file">
                                <input type="file" id="edit_bukti" name="bukti" class="custom-file-input"
                                    accept=".jpg,.jpeg,.png,.pdf" aria-describedby="editBuktiAddon">
                                <label class="custom-file-label text-truncate" for="edit_bukti" data-browse="Pilih">Pilih file baru</label>
                            </div>
                        </div>
                        <small id="editBuktiError" class="text-danger"></small>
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
        var modal = document.getElementById('editModal');
        var form = document.getElementById('editForm');
        var input = document.getElementById('edit_bukti');
        var label = input.nextElementSibling;
        var error = document.getElementById('editBuktiError');

        input.addEventListener('change', function() {
            var file = input.files[0];
            error.textContent = '';

            if (file && file.size > 2 * 1024 * 1024) {
                error.textContent = 'Ukuran file melebihi 2 MB. Pilih file yang lebih kecil.';
                input.value = '';
                file = null;
            }

            label.textContent = file ? file.name : 'Pilih file';
        });

        // Kosongkan file dan pesan error saat modal ditutup
        modal.addEventListener('hidden.bs.modal', function() {
            var errors = document.getElementById('editErrors');
            if (errors) errors.remove();

            input.value = '';
            label.textContent = 'Pilih file';
            error.textContent = '';
        });

        // Simpan URL update, dipakai lagi jika validasi gagal
        form.addEventListener('submit', function() {
            sessionStorage.setItem('editPemasukanAction', form.action);
        });

        @if($errors->any() && old('_method') === 'PUT')
        window.addEventListener('load', function() {
            var action = sessionStorage.getItem('editPemasukanAction');
            if (!action) return;

            form.action = action;
            document.getElementById('edit_tanggal').value = @json(old('tanggal'));
            document.getElementById('edit_keterangan').value = @json(old('keterangan'));
            document.getElementById('edit_jumlah').value = @json(old('jumlah'));
            new bootstrap.Modal(modal).show();
        });
        @endif

        // Tampilkan gambar mini atau ikon sesuai jenis bukti
        var link = document.querySelector('#edit_bukti_lama a');
        var gambar = document.getElementById('editBuktiGambar');
        var ikon = document.getElementById('editBuktiIkon');

        function tampilkanGambar(ya) {
            gambar.classList.toggle('d-none', !ya);
            ikon.classList.toggle('d-none', ya);
            ikon.classList.toggle('d-flex', !ya);
        }

        gambar.addEventListener('load', function() {
            tampilkanGambar(true);
        });
        gambar.addEventListener('error', function() {
            tampilkanGambar(false);
        });

        function perbaruiBukti() {
            var url = link.getAttribute('href');
            var pdf = /\.pdf($|[?#])/i.test(url || '');

            tampilkanGambar(false);
            gambar.removeAttribute('src');
            ikon.querySelector('i').className = pdf ?
                'fas fa-file-pdf fa-lg text-danger' :
                'fas fa-file fa-lg text-secondary';

            if (url && url !== '#' && !pdf) gambar.src = url;
        }

        new MutationObserver(perbaruiBukti).observe(link, {
            attributes: true,
            attributeFilter: ['href']
        });
    })();
</script>
<!-- End Modal Edit Pemasukan -->