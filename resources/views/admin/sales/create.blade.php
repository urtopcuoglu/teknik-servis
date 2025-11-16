@extends('layouts.admin')

@section('title','Yeni Satış')

@section('content')
<h2 class="mb-3">Yeni Satış</h2>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.sales.store') }}" class="card shadow-sm" id="saleForm">
    @csrf
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Ürün *</label>
                <select name="product_id" id="product_id" class="form-select" required>
                    <option value="">Seçiniz</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}"
                                data-stock="{{ $p->stock_quantity }}"
                                data-price="{{ $p->sale_price }}"
                                @selected(old('product_id')==$p->id)>
                            {{ $p->name }} (Stok: {{ $p->stock_quantity }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Müşteri (opsiyonel)</label>
                <select name="customer_id" class="form-select">
                    <option value="">Seçiniz</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Adet *</label>
                <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="{{ old('quantity',1) }}" required>
                <small class="text-muted">Mevcut stok: <span id="stockInfo">-</span></small>
            </div>
            <div class="col-md-4">
                <label class="form-label">Birim Fiyat *</label>
                <input type="number" step="0.01" name="unit_price" id="unit_price" class="form-control" value="{{ old('unit_price') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Ödeme Yöntemi *</label>
                <select name="payment_method" class="form-select" required>
                    <option value="cash" @selected(old('payment_method')==='cash')>Nakit</option>
                    <option value="card" @selected(old('payment_method')==='card')>Kart</option>
                    <option value="transfer" @selected(old('payment_method')==='transfer')>Havale</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Satış Tarihi *</label>
                <input type="date" name="sale_date" class="form-control" value="{{ old('sale_date', now()->toDateString()) }}" required>
            </div>
            <div class="col-md-8">
                <label class="form-label">Toplam Tutar</label>
                <input type="text" id="totalPrice" class="form-control bg-light" readonly>
            </div>
            <div class="col-12">
                <label class="form-label">Not</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary">İptal</a>
        <button type="submit" class="btn btn-primary">Kaydet</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');
    const unitPriceInput = document.getElementById('unit_price');
    const totalPriceInput = document.getElementById('totalPrice');
    const stockInfo = document.getElementById('stockInfo');

    // Ürün seçildiğinde fiyatı otomatik doldur
    productSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const price = selectedOption.getAttribute('data-price');
            const stock = selectedOption.getAttribute('data-stock');

            unitPriceInput.value = price || '';
            stockInfo.textContent = stock || '0';

            calculateTotal();
        } else {
            unitPriceInput.value = '';
            stockInfo.textContent = '-';
            totalPriceInput.value = '';
        }
    });

    // Toplam hesapla
    function calculateTotal() {
        const quantity = parseFloat(quantityInput.value) || 0;
        const unitPrice = parseFloat(unitPriceInput.value) || 0;
        const total = quantity * unitPrice;

        totalPriceInput.value = total > 0 ? '₺' + total.toFixed(2).replace('.', ',') : '';
    }

    quantityInput.addEventListener('input', calculateTotal);
    unitPriceInput.addEventListener('input', calculateTotal);

    // Form submit kontrolü
    document.getElementById('saleForm').addEventListener('submit', function(e) {
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        if (selectedOption.value) {
            const stock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
            const quantity = parseInt(quantityInput.value) || 0;

            if (quantity > stock) {
                e.preventDefault();
                alert('Yetersiz stok! Mevcut stok: ' + stock);
                return false;
            }
        }
    });
});
</script>
@endpush

