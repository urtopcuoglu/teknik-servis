@extends('layouts.admin')

@section('title', 'Yeni Servis Kaydı')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Yeni Servis Kaydı</h2>
    <a href="{{ route('admin.service.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Geri
    </a>
</div>

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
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

<form method="POST" action="{{ route('admin.service.store') }}" class="card shadow-sm">
    @csrf
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Müşteri *</label>
                <div class="d-flex gap-2">
                    <select name="customer_id" id="customer_id" class="form-select" required>
                        <option value="">Müşteri Seçiniz</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id')==$customer->id)>
                                {{ $customer->full_name }} - {{ $customer->phone }}
                            </option>
                        @endforeach
                    </select>
                    <a href="{{ route('admin.customers.create') }}" class="btn btn-outline-primary" target="_blank" title="Yeni Müşteri">
                        <i class="bi bi-plus"></i>
                    </a>
                </div>
                <small class="text-muted">Müşteri listede yoksa yeni ekleyebilirsiniz</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kaydı Alan Personel</label>
                <select name="received_by" class="form-select">
                    <option value="">Seçiniz (Varsayılan: Siz)</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected(old('received_by')==$user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Marka *</label>
                <input type="text" name="brand" class="form-control" value="{{ old('brand') }}" placeholder="örn: Apple" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Model *</label>
                <input type="text" name="model" class="form-control" value="{{ old('model') }}" placeholder="örn: iPhone 12 Pro" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kayıt Tarihi *</label>
                <input type="date" name="received_date" class="form-control" value="{{ old('received_date', now()->toDateString()) }}" required>
            </div>

            <div class="col-12">
                <label class="form-label">Problem Açıklaması *</label>
                <textarea name="problem_description" class="form-control" rows="5" placeholder="Cihazın problemi detaylı olarak yazınız..." required>{{ old('problem_description') }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Notlar (Opsiyonel)</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Ek notlar...">{{ old('notes') }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">İşlemi Yapan Personel *</label>
                <select name="staff_id" class="form-select" required>
                    <option value="">Seçiniz</option>
                    @foreach($staff as $s)
                        <option value="{{ $s->id }}" @selected(old('staff_id')==$s->id)>
                            {{ $s->full_name }} @if($s->user) ({{ $s->user->email ?? $s->user->username }}) @else - (kullanıcı yok) @endif
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Not: Kullanıcı hesabı olmayan personel seçilemez.</small>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('admin.service.index') }}" class="btn btn-outline-secondary">İptal</a>
        <button type="submit" class="btn btn-primary">Kaydet</button>
    </div>
</form>
@endsection
