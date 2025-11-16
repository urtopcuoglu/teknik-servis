@extends('layouts.admin')

@section('title', 'Teknik Servis')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Teknik Servis Kayıtları</h2>
    <a href="{{ route('admin.service.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Yeni Kayıt
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- İstatistikler --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-primary">
            <div class="card-body">
                <h6 class="text-muted mb-2">Yeni</h6>
                <p class="display-6 mb-0 text-primary fw-bold">{{ $stats['yeni'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-warning">
            <div class="card-body">
                <h6 class="text-muted mb-2">Parça Bekleniyor</h6>
                <p class="display-6 mb-0 text-warning fw-bold">{{ $stats['parca_bekleniyor'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-info">
            <div class="card-body">
                <h6 class="text-muted mb-2">Atölyede</h6>
                <p class="display-6 mb-0 text-info fw-bold">{{ $stats['atolyede'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <h6 class="text-muted mb-2">Hazır</h6>
                <p class="display-6 mb-0 text-success fw-bold">{{ $stats['hazir'] }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Filtreler --}}
<form method="GET" action="{{ route('admin.service.index') }}" class="card shadow-sm mb-4">
    <div class="card-body d-flex align-items-end gap-2 flex-wrap">
        <div>
            <label class="form-label mb-1">Durum</label>
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Tümü</option>
                <option value="yeni" @selected($status==='yeni')>Yeni</option>
                <option value="parca_bekleniyor" @selected($status==='parca_bekleniyor')>Parça Bekleniyor</option>
                <option value="atolyede" @selected($status==='atolyede')>Atölyede</option>
                <option value="hazir" @selected($status==='hazir')>Hazır</option>
                <option value="teslim_edildi" @selected($status==='teslim_edildi')>Teslim Edildi</option>
                <option value="iptal" @selected($status==='iptal')>İptal</option>
            </select>
        </div>
        <div class="flex-grow-1">
            <label class="form-label mb-1">Ara</label>
            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Kayıt no, marka, model, müşteri...">
        </div>
        <div>
            <button class="btn btn-outline-secondary" type="submit">Filtrele</button>
        </div>
        @if($status || $search)
        <div>
            <a href="{{ route('admin.service.index') }}" class="btn btn-outline-dark">Temizle</a>
        </div>
        @endif
    </div>
</form>

{{-- Kayıtlar Listesi --}}
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kayıt No</th>
                        <th>Müşteri</th>
                        <th>Marka/Model</th>
                        <th>Durum</th>
                        <th>Kayıt Tarihi</th>
                        <th>Personel</th>
                        <th style="width:120px;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($records as $record)
                    <tr>
                        <td><strong>{{ $record->record_number }}</strong></td>
                        <td>{{ $record->customer->full_name }}</td>
                        <td>{{ $record->brand }} {{ $record->model }}</td>
                        <td>
                            <span class="badge bg-{{ $record->status_color }}">
                                {{ $record->status_label }}
                            </span>
                        </td>
                        <td>{{ $record->received_date->format('d.m.Y') }}</td>
                        <td>{{ optional($record->receivedBy)->name ?? '-' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.service.show', $record) }}" class="btn btn-sm btn-outline-info" title="Detay">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.service.edit', $record) }}" class="btn btn-sm btn-outline-primary" title="Düzenle">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Kayıt bulunamadı.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end">
        {{ $records->links() }}
    </div>
</div>
@endsection

