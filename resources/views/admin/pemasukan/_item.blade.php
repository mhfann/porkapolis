{{-- Satu baris menu --}}
<div class="item-row">
    <div class="item-menu">
        <select name="items[{{ $index }}][menu_id]" class="form-control menu-select" aria-label="Menu" required>
            <option value="">-- Pilih Menu --</option>
            @foreach ($menu as $m)
            <option value="{{ $m->id }}" data-harga="{{ $m->harga }}" @if (($item['menu_id'] ?? '' )==$m->id) selected @endif>
                {{ $m->nama_menu }} - Rp{{ number_format($m->harga, 0, ',', '.') }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="item-angka">
        <input type="number" name="items[{{ $index }}][qty]" class="form-control qty-input" placeholder="Qty"
            aria-label="Qty" min="1" inputmode="numeric" value="{{ $item['qty'] ?? '' }}" required>
        <div class="subtotal-display">Rp0</div>
    </div>
    <button type="button" class="btn btn-outline-danger remove-row" aria-label="Hapus menu" title="Hapus menu">
        <i class="fas fa-trash fa-sm"></i>
    </button>
</div>