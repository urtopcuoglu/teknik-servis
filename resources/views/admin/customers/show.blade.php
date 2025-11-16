@extends('layouts.admin')

@section('title', 'Müşteri Detay')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="m-0">Müşteri Detay: {{ $customer->full_name }}</h2>
    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Geri</a>
</div>

<div class="row g-4">
    <!-- Müşteri Bilgileri -->
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Müşteri Bilgileri</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr>
                            <th style="width: 120px;">Ad Soyad:</th>
                            <td>{{ $customer->full_name }}</td>
                        </tr>
                        <tr>
                            <th>Telefon:</th>
                            <td>
                                @if($customer->phone)
                                    <a href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>E-posta:</th>
                            <td>
                                @if($customer->email)
                                    <a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Adres:</th>
                            <td>{{ $customer->address ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Notlar:</th>
                            <td>{{ $customer->notes ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Kayıt Tarihi:</th>
                            <td>{{ $customer->created_at?->format('d.m.Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="mt-3">
                    <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-primary">Düzenle</a>
                </div>
            </div>
        </div>
    </div>

    <!-- İstatistikler (Geçici) -->
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Özet İstatistikler</h5>
            </div>
            <div class="card-body">
                <div class="row text-center g-3">
                    <div class="col-4">
                        <div class="border rounded p-3">
                            <h3 class="mb-1">0</h3>
                            <small class="text-muted">Satın Alım</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-3">
                            <h3 class="mb-1">0</h3>
                            <small class="text-muted">Servis İşlemi</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-3">
                            <h3 class="mb-1">₺0</h3>
                            <small class="text-muted">Toplam Ödeme</small>
                        </div>
                    </div>
                </div>
                <p class="text-muted mt-3 mb-0 small">
                    <i class="bi bi-info-circle"></i> Satın alım ve servis modülleri eklendikçe bu veriler gerçek değerleri gösterecek.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Satın Alımlar -->
<div class="card shadow-sm mt-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Satın Alımlar</h5>
        <span class="badge bg-secondary">Yakında</span>
    </div>
    <div class="card-body">
        <p class="text-muted mb-0">Satın alım modülü eklendiğinde müşterinin geçmiş alımları burada görünecek.</p>
    </div>
</div>

<!-- Teknik Servis İşlemleri -->
<div class="card shadow-sm mt-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Teknik Servis İşlemleri</h5>
        <span class="badge bg-secondary">Yakında</span>
    </div>
    <div class="card-body">
        <p class="text-muted mb-0">Servis modülü eklendiğinde müşterinin cihaz/ürün servis kayıtları burada görünecek.</p>
    </div>
</div>

<!-- Ödeme Geçmişi -->
<div class="card shadow-sm mt-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Ödeme Geçmişi</h5>
        <span class="badge bg-secondary">Yakında</span>
    </div>
    <div class="card-body">
        <p class="text-muted mb-0">Ödeme modülü eklendiğinde müşterinin tüm ödemeleri burada listelenecek.</p>
    </div>
</div>

@endsection

