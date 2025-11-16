@extends('layouts.admin')

@section('title', 'Müşteriyi Düzenle')

@section('content')
<h2 class="mb-3">Müşteriyi Düzenle</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="card shadow-sm">
    @csrf
    @method('PUT')
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Ad *</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $customer->first_name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Soyad *</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $customer->last_name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Telefon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">E-posta</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Adres</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $customer->address) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Notlar</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $customer->notes) }}</textarea>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">İptal</a>
        <button class="btn btn-primary">Güncelle</button>
    </div>
</form>
@endsection

