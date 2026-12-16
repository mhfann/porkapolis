{{-- Form pemasukan, dipakai oleh create.blade.php dan edit.blade.php --}}
@php
    $data = $pemasukan ?? null;

    $tanggal = old('tanggal', $data
        ? \Carbon\Carbon::parse($data->tanggal)->format('Y-m-d')
        : date('Y-m-d'));

    $itemsAwal = $data
        ? $data->details->map(fn ($d) => ['menu_id' => $d->menu_id, 'qty' => $d->qty])->all()
        : [];

    $items = array_values(old('items', $itemsAwal)) ?: [['menu_id' => '', 'qty' => '']];
@endphp

<style>
    .item-head,
    .item-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 110px 150px 40px;
        gap: .75rem;
        align-items: center;
    }

    .item-head {
        padding-bottom: .5rem;
        font-size: .875rem;
        font-weight: 700;
        border-bottom: 1px solid #e3e6f0;
    }

    .item-row {
        padding: .75rem 0;
        border-bottom: 1px solid #e3e6f0;
    }

    .subtotal-display {
        text-align: right;
        white-space: nowrap;
        color: #3a3b45;
    }

    .remove-row {
        width: 40px;
        height: 38px;
        padding: 0;
    }

    .remove-row:disabled {
        opacity: .35;
        cursor: not-allowed;
    }

    .input-tanggal {
        max-width: 260px;
    }

    @media (min-width: 992px) {
        .ringkasan {
            position: sticky;
            top: 1.5rem;
        }
    }

    /* HP: menu dan tombol hapus di atas, qty dan subtotal di bawah */
    @media (max-width: 767.98px) {
        .item-head {
            display: none;
        }

        .item-row {
            grid-template-columns: minmax(0, 1fr) 40px;
            gap: .5rem .75rem;
        }

        .item-row .item-menu { order: 1; }
        .item-row .remove-row { order: 2; }
        .item-row .item-angka { order: 3; grid-column: 1 / -1; }

        .input-tanggal {
            max-width: none;
        }
    }

    /* Di laptop, qty dan subtotal ikut kolom grid utama */
    .item-angka {
        display: contents;
    }

    @media (max-width: 767.98px) {
        .item-angka {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .item-angka .qty-input {
            width: 110px;
        }
    }
</style>

@if (session('error'))
    <div class="alert alert-danger" role="alert">
        <i class="fas fa-times-circle"></i> {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0 pl-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">

    {{-- Kiri: isian --}}
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="form-group mb-4">
                    <label for="tanggal" class="font-weight-bold">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control input-tanggal" value="{{ $tanggal }}" required>
                </div>

                <h2 class="h6 font-weight-bold text-gray-800 mb-3">Daftar Menu</h2>

                <div class="item-head" aria-hidden="true">
                    <span>Menu</span>
                    <span>Qty</span>
                    <span class="text-right">Subtotal</span>
                    <span></span>
                </div>

                <div id="itemsWrapper">
                    @foreach ($items as $i => $item)
                        @include('admin.pemasukan._item', ['index' => $i, 'item' => $item])
                    @endforeach
                </div>

                {{-- Baris kosong yang disalin saat tombol Tambah Menu diklik --}}
                <template id="itemTemplate">
                    @include('admin.pemasukan._item', ['index' => '__INDEX__', 'item' => []])
                </template>

                <button type="button" id="addRow" class="btn btn-outline-primary mt-3">
                    <i class="fas fa-plus fa-sm mr-1"></i> Tambah Menu
                </button>
            </div>
        </div>
    </div>

    {{-- Kanan: ringkasan dan tombol simpan --}}
    <div class="col-lg-4">
        <div class="card shadow mb-4 ringkasan border-bottom-{{ $pengaturan->tema }}">
            <div class="card-body">
                <h2 class="h6 font-weight-bold text-gray-800 mb-3">Ringkasan</h2>

                <div class="d-flex justify-content-between mb-2">
                    <span>Jenis menu</span>
                    <span id="jumlahMenu">0</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Jumlah porsi</span>
                    <span id="jumlahQty">0</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-baseline text-gray-900 mb-4">
                    <span class="font-weight-bold">Total</span>
                    <span class="h4 font-weight-bold mb-0">Rp<span id="grandTotal">0</span></span>
                </div>

                <button type="submit" id="btnSimpan" class="btn btn-primary btn-block">{{ $data ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a href="{{ route('admin.pemasukan.index') }}" class="btn btn-light btn-block">Batal</a>
            </div>
        </div>
    </div>

</div>

<script>
    (function () {
        const wrapper = document.getElementById('itemsWrapper');
        const template = document.getElementById('itemTemplate');
        const btnSimpan = document.getElementById('btnSimpan');
        const rupiah = new Intl.NumberFormat('id-ID');

        // Selalu bertambah, supaya index tidak pernah ganda walau ada baris yang dihapus
        let nextIndex = wrapper.querySelectorAll('.item-row').length;

        function perbarui() {
            const rows = wrapper.querySelectorAll('.item-row');
            const menuDipilih = new Set();
            let total = 0;
            let porsi = 0;

            rows.forEach(function (row) {
                const select = row.querySelector('.menu-select');
                const option = select.selectedOptions[0];
                const harga = parseInt(option ? option.dataset.harga : 0) || 0;
                const qty = parseInt(row.querySelector('.qty-input').value) || 0;
                const subtotal = harga * qty;

                row.querySelector('.subtotal-display').textContent = 'Rp' + rupiah.format(subtotal);
                row.querySelector('.remove-row').disabled = rows.length === 1;

                if (select.value) {
                    menuDipilih.add(select.value);
                    porsi += qty;
                }
                total += subtotal;
            });

            document.getElementById('jumlahMenu').textContent = menuDipilih.size;
            document.getElementById('jumlahQty').textContent = rupiah.format(porsi);
            document.getElementById('grandTotal').textContent = rupiah.format(total);
        }

        document.getElementById('addRow').addEventListener('click', function () {
            wrapper.insertAdjacentHTML('beforeend', template.innerHTML.replace(/__INDEX__/g, nextIndex++));
            perbarui();
            wrapper.lastElementChild.querySelector('.menu-select').focus();
        });

        wrapper.addEventListener('input', perbarui);
        wrapper.addEventListener('change', perbarui);
        wrapper.addEventListener('click', function (e) {
            const btn = e.target.closest('.remove-row');
            if (!btn) return;
            btn.closest('.item-row').remove();
            perbarui();
        });

        // Cegah data tersimpan dua kali karena tombol diklik berulang
        btnSimpan.form.addEventListener('submit', function () {
            btnSimpan.disabled = true;
        });
        window.addEventListener('pageshow', function () {
            btnSimpan.disabled = false;
            perbarui();
        });

        perbarui();
    })();
</script>