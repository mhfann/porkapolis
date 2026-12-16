<!-- Modal Create Pengeluaran -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('admin.pengeluaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Tambah Data Pengeluaran</h5>
                    <button class="close" type="button" data-bs-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">×</span></button>
                </div>

                <div class="modal-body">

                    <div class="form-group mb-3">
                        <label for="createTanggal">Tanggal</label>
                        <input type="date" name="tanggal" id="createTanggal" class="form-control"
                            value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')
                        <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="createJumlah">Jumlah</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="text" inputmode="numeric" name="jumlah" id="createJumlah" class="form-control"
                                value="{{ old('jumlah') }}" placeholder="Masukkan jumlah" required
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                        </div>
                        @error('jumlah')
                        <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="createKeterangan">Keterangan</label>
                        <textarea name="keterangan" id="createKeterangan" class="form-control" rows="3"
                            placeholder="Masukkan keterangan..." required>{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                        <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label for="bukti">Bukti <small class="text-muted">(wajib, JPG/PNG/PDF, maks 2 MB)</small></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="buktiAddon">Upload</span>
                            </div>
                            <div class="custom-file">
                                <input type="file" name="bukti" id="bukti" class="custom-file-input"
                                    accept=".jpg,.jpeg,.png,.pdf" aria-describedby="buktiAddon" required>
                                <label class="custom-file-label text-truncate" for="bukti" data-browse="Pilih">Pilih file</label>
                            </div>
                        </div>
                        <small id="buktiError" class="text-danger"></small>
                        @error('bukti')
                        <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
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
    document.getElementById('bukti').addEventListener('change', function() {
        var file = this.files[0];
        var label = this.nextElementSibling;
        var error = document.getElementById('buktiError');

        error.textContent = '';

        if (file && file.size > 2 * 1024 * 1024) {
            error.textContent = 'Ukuran file melebihi 2 MB. Pilih file yang lebih kecil.';
            this.value = '';
            file = null;
        }

        label.textContent = file ? file.name : 'Pilih file';
    });

    @if($errors->any())
    // Buka kembali modal jika validasi gagal
    window.addEventListener('load', function() {
        new bootstrap.Modal(document.getElementById('createModal')).show();
    });
    @endif
</script>
<!-- End Modal Create Pengeluaran -->