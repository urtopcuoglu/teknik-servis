@extends('layouts.admin')
@section('title', 'Ürün Yönetimi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Ürün Yönetimi</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Yeni Ürün Ekle
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Filtreler -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.products.index') }}" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Ara (Ad, SKU, Barkod...)" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-select">
                    <option value="">Tüm Kategoriler</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @foreach($category->children as $child)
                            <option value="{{ $child->id }}" {{ request('category_id') == $child->id ? 'selected' : '' }}>
                                &nbsp;&nbsp;→ {{ $child->name }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="condition" class="form-select">
                    <option value="">Tüm Durumlar</option>
                    <option value="new" {{ request('condition') == 'new' ? 'selected' : '' }}>Sıfır</option>
                    <option value="second_hand" {{ request('condition') == 'second_hand' ? 'selected' : '' }}>İkinci El</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="stock_status" class="form-select">
                    <option value="">Tüm Stoklar</option>
                    <option value="in" {{ request('stock_status') == 'in' ? 'selected' : '' }}>Stokta Var</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Düşük Stok</option>
                    <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Stokta Yok</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary">Filtrele</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Temizle</a>
            </div>
        </form>
    </div>
</div>

<!-- Ürün Listesi -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Resim</th>
                        <th>Ürün Adı</th>
                        <th>Kategori</th>
                        <th>SKU</th>
                        <th>Durum</th>
                        <th>Stok</th>
                        <th>Alış</th>
                        <th>Satış</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="width: 50px; height: 50px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                @if($product->brand || $product->model)
                                    <br><small class="text-muted">{{ $product->brand }} {{ $product->model }}</small>
                                @endif
                            </td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td><code>{{ $product->sku }}</code></td>
                            <td>
                                <span class="badge bg-{{ $product->condition === 'new' ? 'success' : 'info' }}">
                                    {{ $product->condition_text }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $product->stock_status_color }}">
                                    {{ $product->stock_quantity }}
                                </span>
                                <small class="d-block text-muted">{{ $product->stock_status_text }}</small>
                            </td>
                            <td>{{ number_format($product->purchase_price, 2) }} ₺</td>
                            <td>{{ number_format($product->sale_price, 2) }} ₺</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.products.show', $product) }}" class="btn btn-info" title="Görüntüle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning" title="Düzenle">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Sil">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-2">Henüz ürün eklenmemiş.</p>
                                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">İlk Ürünü Ekle</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@endpush

