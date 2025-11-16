@extends('layouts.admin')

@section('title','Satışlar ve Kasa Yönetimi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Satışlar ve Kasa Yönetimi</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.sales.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Yeni Satış
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Tarih Filtresi --}}
<form method="GET" action="{{ route('admin.sales.index') }}" class="card shadow-sm mb-4">
    <div class="card-body d-flex align-items-end gap-2 flex-wrap">
        <div>
            <label class="form-label mb-1">Tarih Seç</label>
            <input type="date" name="date" value="{{ $date }}" class="form-control" onchange="this.form.submit()">
        </div>
        <div>
            <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary">Bugüne Dön</a>
        </div>
    </div>
</form>

{{-- İstatistik Kartları --}}
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card shadow-sm border-primary">
            <div class="card-body">
                <h6 class="card-title text-muted mb-2">Toplam Satış</h6>
                <p class="display-6 mb-0 text-primary fw-bold">₺{{ number_format($totalSales,2,',','.') }}</p>
                <small class="text-muted">Nakit: ₺{{ number_format($totalCash,2,',','.') }}</small><br>
                <small class="text-muted">Kart: ₺{{ number_format($totalCard,2,',','.') }}</small><br>
                <small class="text-muted">Havale: ₺{{ number_format($totalTransfer,2,',','.') }}</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <h6 class="card-title text-muted mb-2">Toplam Giriş</h6>
                <p class="display-6 mb-0 text-success fw-bold">₺{{ number_format($totalIn,2,',','.') }}</p>
                <small class="text-muted">Kasaya giren tutarlar</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card shadow-sm border-danger">
            <div class="card-body">
                <h6 class="card-title text-muted mb-2">Toplam Çıkış</h6>
                <p class="display-6 mb-0 text-danger fw-bold">₺{{ number_format($totalOut,2,',','.') }}</p>
                <small class="text-muted">Kasadan çıkan tutarlar</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card shadow-sm border-info">
            <div class="card-body">
                <h6 class="card-title text-muted mb-2">Net Tutar</h6>
                <p class="display-6 mb-0 {{ $netAmount >= 0 ? 'text-success' : 'text-danger' }} fw-bold">
                    ₺{{ number_format($netAmount,2,',','.') }}
                </p>
                <small class="text-muted">(Satış + Giriş) - Çıkış</small>
            </div>
        </div>
    </div>
</div>

{{-- Gün Sonu ve Hızlı İşlem Paneli --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-warning bg-opacity-10">
                <h5 class="mb-0"><i class="bi bi-check-circle"></i> Gün Sonu Al</h5>
            </div>
            <div class="card-body">
                @if($dayClosureExists)
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> Bu tarih için gün sonu zaten alınmış.
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.sales.dayClosure') }}">
                        @csrf
                        <input type="hidden" name="date" value="{{ $date }}">
                        <p class="mb-3">Seçili tarih (<strong>{{ \Carbon\Carbon::parse($date)->format('d.m.Y') }}</strong>) için gün sonu almak istediğinize emin misiniz?</p>
                        <button type="submit" class="btn btn-warning" onclick="return confirm('Gün sonu alındıktan sonra değişiklik yapılamaz. Devam etmek istediğinize emin misiniz?')">
                            <i class="bi bi-lock"></i> Gün Sonu Al
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-info bg-opacity-10">
                <h5 class="mb-0"><i class="bi bi-wallet2"></i> Hızlı Kasa Hareketi</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.sales.addCashMovement') }}">
                    @csrf
                    <input type="hidden" name="movement_date" value="{{ $date }}">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <select name="type" class="form-select form-select-sm" required>
                                <option value="in">Giriş (+)</option>
                                <option value="out">Çıkış (-)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="number" step="0.01" name="amount" class="form-control form-control-sm" placeholder="Tutar" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="category" class="form-control form-control-sm" placeholder="Kategori (opsiyonel)">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="description" class="form-control form-control-sm" placeholder="Açıklama (opsiyonel)">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-info btn-sm w-100">
                                <i class="bi bi-plus-circle"></i> Ekle
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Satışlar Listesi --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary bg-opacity-10">
        <h5 class="mb-0"><i class="bi bi-bag-check"></i> Satışlar ({{ $sales->count() }})</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ürün</th>
                        <th>Müşteri</th>
                        <th>Adet</th>
                        <th>Birim Fiyat</th>
                        <th>Toplam</th>
                        <th>Ödeme</th>
                        <th style="width:100px;">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td>{{ $sale->product->name }}</td>
                        <td>{{ optional($sale->customer)->full_name ?? '-' }}</td>
                        <td>{{ $sale->quantity }}</td>
                        <td>₺{{ number_format($sale->unit_price,2,',','.') }}</td>
                        <td><strong>₺{{ number_format($sale->total_price,2,',','.') }}</strong></td>
                        <td>
                            @php($map = ['cash'=>'Nakit','card'=>'Kart','transfer'=>'Havale'])
                            <span class="badge bg-secondary">{{ $map[$sale->payment_method] }}</span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.sales.destroy', $sale) }}" onsubmit="return confirm('Satışı silmek istediğinize emin misiniz? Stok geri eklenecek.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Sil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Bu tarihte satış yok.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Kasa Hareketleri Listesi --}}
<div class="card shadow-sm">
    <div class="card-header bg-success bg-opacity-10">
        <h5 class="mb-0"><i class="bi bi-cash-stack"></i> Kasa Hareketleri ({{ $movements->count() }})</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tür</th>
                        <th>Kategori</th>
                        <th>Tutar</th>
                        <th>Açıklama</th>
                        <th style="width:100px;">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($movements as $m)
                    <tr>
                        <td>
                            <span class="badge bg-{{ $m->type==='in' ? 'success':'danger' }}">
                                {{ $m->type==='in' ? 'Giriş (+)':'Çıkış (-)' }}
                            </span>
                        </td>
                        <td>{{ $m->category ?? '-' }}</td>
                        <td><strong>₺{{ number_format($m->amount,2,',','.') }}</strong></td>
                        <td>{{ \Illuminate\Support\Str::limit($m->description ?? '-', 60) }}</td>
                        <td>
                            @if($m->category !== 'Gün Sonu')
                            <form method="POST" action="{{ route('admin.cash.destroy', $m) }}" onsubmit="return confirm('Silinsin mi?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Sil</button>
                            </form>
                            @else
                            <small class="text-muted">Sabit</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Bu tarihte kasa hareketi yok.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

