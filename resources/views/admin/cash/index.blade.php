@extends('layouts.admin')

@section('title','Kasa Hareketleri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Kasa Hareketleri</h2>
    <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary">Satışlara Dön</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="GET" action="{{ route('admin.cash.index') }}" class="row g-2 mb-3">
    <div class="col-auto">
        <input type="date" name="date" value="{{ $date }}" class="form-control" />
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit">Filtrele</button>
    </div>
    @if($date)
    <div class="col-auto">
        <a href="{{ route('admin.cash.index') }}" class="btn btn-outline-dark">Temizle</a>
    </div>
    @endif
</form>

<form method="POST" action="{{ route('admin.cash.store') }}" class="card shadow-sm mb-4">
    @csrf
    <div class="card-body row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Tarih *</label>
            <input type="date" name="movement_date" class="form-control" value="{{ now()->toDateString() }}" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Tür *</label>
            <select name="type" class="form-select" required>
                <option value="in">Giriş</option>
                <option value="out">Çıkış</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Tutar *</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Kategori</label>
            <input type="text" name="category" class="form-control" placeholder="örn: kira">
        </div>
        <div class="col-md-3">
            <label class="form-label">Açıklama</label>
            <input type="text" name="description" class="form-control">
        </div>
        <div class="col-12 d-flex justify-content-end">
            <button class="btn btn-primary">Ekle</button>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tarih</th>
                        <th>Tür</th>
                        <th>Kategori</th>
                        <th>Tutar</th>
                        <th>Açıklama</th>
                        <th style="width:100px;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($movements as $m)
                    <tr>
                        <td>{{ $m->movement_date->format('d.m.Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $m->type==='in' ? 'success':'danger' }}">{{ $m->type==='in' ? 'Giriş':'Çıkış' }}</span>
                        </td>
                        <td>{{ $m->category ?? '-' }}</td>
                        <td>₺{{ number_format($m->amount,2,',','.') }}</td>
                        <td>{{ $m->description ?? '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.cash.destroy', $m) }}" onsubmit="return confirm('Silinsin mi?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Sil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Kayıt yok.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end">
        {{ $movements->links() }}
    </div>
</div>
@endsection

