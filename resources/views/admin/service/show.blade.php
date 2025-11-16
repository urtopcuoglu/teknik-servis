@extends('layouts.admin')

@section('title', 'Servis Kaydı Detay')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Servis Kaydı: {{ $record->record_number }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.service.edit', $record) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil"></i> Düzenle
        </a>
        <a href="{{ route('admin.service.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Geri
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    {{-- Kayıt Bilgileri --}}
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary bg-opacity-10">
                <h5 class="mb-0">Cihaz Bilgileri</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr>
                            <th style="width: 150px;">Kayıt No:</th>
                            <td><strong>{{ $record->record_number }}</strong></td>
                        </tr>
                        <tr>
                            <th>Durum:</th>
                            <td>
                                <span class="badge bg-{{ $record->status_color }} fs-6">
                                    {{ $record->status_label }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Müşteri:</th>
                            <td>
                                <a href="{{ route('admin.customers.show', $record->customer) }}" class="text-decoration-none">
                                    {{ $record->customer->full_name }}
                                </a>
                                <br>
                                <small class="text-muted">{{ $record->customer->phone }}</small>
                            </td>
                        </tr>
                        <tr>
                            <th>Marka:</th>
                            <td>{{ $record->brand }}</td>
                        </tr>
                        <tr>
                            <th>Model:</th>
                            <td>{{ $record->model }}</td>
                        </tr>
                        <tr>
                            <th>Problem:</th>
                            <td>{{ $record->problem_description }}</td>
                        </tr>
                        <tr>
                            <th>Kayıt Tarihi:</th>
                            <td>{{ $record->received_date->format('d.m.Y') }}</td>
                        </tr>
                        <tr>
                            <th>Kaydı Alan:</th>
                            <td>{{ optional($record->receivedBy)->name ?? '-' }}</td>
                        </tr>
                        @if($record->completed_date)
                        <tr>
                            <th>Tamamlanma:</th>
                            <td>{{ $record->completed_date->format('d.m.Y') }}</td>
                        </tr>
                        @endif
                        @if($record->cost)
                        <tr>
                            <th>Maliyet:</th>
                            <td>₺{{ number_format($record->cost, 2, ',', '.') }}</td>
                        </tr>
                        @endif
                        @if($record->notes)
                        <tr>
                            <th>Notlar:</th>
                            <td>{{ $record->notes }}</td>
                        </tr>
                        @endif>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- İşlem Geçmişi --}}
        <div class="card shadow-sm">
            <div class="card-header bg-success bg-opacity-10">
                <h5 class="mb-0">İşlem Geçmişi ({{ $record->updates->count() }})</h5>
            </div>
            <div class="card-body">
                @forelse($record->updates as $update)
                    <div class="border-start border-3 border-{{ $update->new_status === 'hazir' ? 'success' : ($update->new_status === 'iptal' ? 'danger' : 'primary') }} ps-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>Durum Değişti:</strong>
                                @if($update->old_status)
                                    <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $update->old_status)) }}</span>
                                    <i class="bi bi-arrow-right"></i>
                                @endif
                                <span class="text-{{ $update->new_status === 'hazir' ? 'success' : ($update->new_status === 'iptal' ? 'danger' : 'primary') }}">
                                    {{ ucfirst(str_replace('_', ' ', $update->new_status)) }}
                                </span>
                            </div>
                            <small class="text-muted">{{ $update->created_at->format('d.m.Y H:i') }}</small>
                        </div>
                        @if($update->note)
                            <p class="mb-0 mt-1">{{ $update->note }}</p>
                        @endif
                        <small class="text-muted">Güncelleyen: {{ optional($update->updatedBy)->name ?? 'Sistem' }}</small>
                    </div>
                @empty
                    <p class="text-muted mb-0">Henüz işlem kaydı yok.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Durum Güncelleme --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-warning bg-opacity-10">
                <h5 class="mb-0">Durum Güncelle</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.service.updateStatus', $record) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Yeni Durum</label>
                        <select name="status" class="form-select" required>
                            <option value="">Seçiniz</option>
                            <option value="yeni" @selected($record->status==='yeni')>Yeni</option>
                            <option value="parca_bekleniyor" @selected($record->status==='parca_bekleniyor')>Parça Bekleniyor</option>
                            <option value="atolyede" @selected($record->status==='atolyede')>Atölyede</option>
                            <option value="hazir" @selected($record->status==='hazir')>Hazır</option>
                            <option value="teslim_edildi" @selected($record->status==='teslim_edildi')>Teslim Edildi</option>
                            <option value="iptal" @selected($record->status==='iptal')>İptal</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Not (Opsiyonel)</label>
                        <textarea name="note" class="form-control" rows="3" placeholder="Güncelleme hakkında not..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-arrow-repeat"></i> Durumu Güncelle
                    </button>
                </form>
            </div>
        </div>

        {{-- Hızlı Aksiyonlar --}}
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-info bg-opacity-10">
                <h5 class="mb-0">Hızlı Aksiyonlar</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.service.edit', $record) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil"></i> Kaydı Düzenle
                    </a>
                    <a href="{{ route('admin.customers.show', $record->customer) }}" class="btn btn-outline-info">
                        <i class="bi bi-person"></i> Müşteri Detay
                    </a>
                    <form method="POST" action="{{ route('admin.service.destroy', $record) }}" onsubmit="return confirm('Bu kaydı silmek istediğinize emin misiniz?')" class="d-grid">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash"></i> Kaydı Sil
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

