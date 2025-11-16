@extends('layouts.admin')
@section('title', 'Ürün Detayı')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Ürün Detayı</h1>
    <div>
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Düzenle
        </a>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Geri Dön
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Genel Bilgiler</span>
                <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                    {{ $product->is_active ? 'Aktif' : 'Pasif' }}
                </span>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Ürün Adı:</th>
                        <td>{{ $product->name }}</td>
                    </tr>
                    <tr>
                        <th>Kategori:</th>
                        <td>{{ $product->category->path ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Durum:</th>
                        <td>
                            <span class="badge bg-{{ $product->condition === 'new' ? 'success' : 'info' }}">
                                {{ $product->condition_text }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Marka:</th>
                        <td>{{ $product->brand ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Model:</th>
                        <td>{{ $product->model ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Açıklama:</th>
                        <td>{{ $product->description ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Stok ve Fiyat Bilgileri</div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <div class="text-muted small">BARKOD</div>
                            <div class="h5 mb-0">{{ $product->barcode ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <div class="text-muted small">SKU</div>
                            <div class="h5 mb-0"><code>{{ $product->sku }}</code></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 bg-light">
                            <div class="text-muted small">STOK MİKTARI</div>
                            <div class="h3 mb-0">
                                <span class="badge bg-{{ $product->stock_status_color }}">
                                    {{ $product->stock_quantity }}
                                </span>
                                <small class="text-muted">(Min: {{ $product->min_stock_level }})</small>
                            </div>
                            <small class="text-{{ $product->stock_status_color }}">{{ $product->stock_status_text }}</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <div class="text-muted small">ALIŞ FİYATI</div>
                            <div class="h4 mb-0">{{ number_format($product->purchase_price, 2) }} ₺</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <div class="text-muted small">SATIŞ FİYATI</div>
                            <div class="h4 mb-0">{{ number_format($product->sale_price, 2) }} ₺</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 bg-success bg-opacity-10">
                            <div class="text-muted small">KAR MARJI</div>
                            <div class="h4 mb-0 text-success">
                                %{{ number_format($product->profit_margin, 2) }}
                            </div>
                            <small class="text-muted">
                                {{ number_format($product->sale_price - $product->purchase_price, 2) }} ₺
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Kayıt Bilgileri</div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="200">Oluşturulma:</th>
                        <td>{{ $product->created_at->format('d.m.Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Son Güncelleme:</th>
                        <td>{{ $product->updated_at->format('d.m.Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">Ürün Resmi</div>
            <div class="card-body text-center">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 300px;">
                        <div>
                            <i class="bi bi-image" style="font-size: 4rem;"></i>
                            <p class="mt-2">Resim Yok</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Hızlı İşlemler</div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Düzenle
                    </a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-trash"></i> Sil
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@endpush

