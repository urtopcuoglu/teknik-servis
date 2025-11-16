@extends('layouts.admin')

@section('title', 'Servis Kaydı Düzenle')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Servis Kaydı Düzenle: {{ $record->record_number }}</h2>
    <a href="{{ route('admin.service.show', $record) }}" class="btn btn-outline-secondary">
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

<form method="POST" action="{{ route('admin.service.update', $record) }}" class="card shadow-sm">
    @csrf
    @method('PUT')
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Müşteri *</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">Müşteri Seçiniz</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id', $record->customer_id)==$customer->id)>
                            {{ $customer->full_name }} - {{ $customer->phone }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kaydı Alan Personel</label>
                <select name="received_by" class="form-select">
                    <option value="">Seçiniz</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected(old('received_by', $record->received_by)==$user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Marka *</label>
                <input type="text" name="brand" class="form-control" value="{{ old('brand', $record->brand) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Model *</label>
                <input type="text" name="model" class="form-control" value="{{ old('model', $record->model) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kayıt Tarihi *</label>
                <input type="date" name="received_date" class="form-control" value="{{ old('received_date', $record->received_date->format('Y-m-d')) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Maliyet</label>
                <input type="number" step="0.01" name="cost" class="form-control" value="{{ old('cost', $record->cost) }}" placeholder="0.00">
            </div>

            <div class="col-12">
                <label class="form-label">Problem Açıklaması *</label>
                <textarea name="problem_description" class="form-control" rows="5" required>{{ old('problem_description', $record->problem_description) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Notlar</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $record->notes) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">İşlemi Yapan Personel *</label>
                <select name="staff_id" class="form-select" required>
                    <option value="">Seçiniz</option>
                    @foreach($staff as $s)
                        <option value="{{ $s->id }}" @selected(old('staff_id', $selectedStaffId)==$s->id)>
                            {{ $s->full_name }} @if($s->user) ({{ $s->user->email ?? $s->user->username }}) @else - (kullanıcı yok) @endif
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('admin.service.show', $record) }}" class="btn btn-outline-secondary">İptal</a>
        <button type="submit" class="btn btn-primary">Güncelle</button>
    </div>
</form>
@endsection
