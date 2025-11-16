@extends('layouts.admin')

@section('title', 'Yeni Kişi')

@section('content')
<h2 class="mb-3">Yeni Kişi</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.contacts.store') }}" class="card shadow-sm">
    @csrf
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Ad Soyad *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Firma</label>
                <input type="text" name="company" class="form-control" value="{{ old('company') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Pozisyon</label>
                <input type="text" name="position" class="form-control" value="{{ old('position') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Telefon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">E-posta</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tür</label>
                <select name="type" class="form-select">
                    <option value="">Seçiniz</option>
                    <option value="tedarikci" @selected(old('type')==='tedarikci')>Tedarikçi</option>
                    <option value="musteri" @selected(old('type')==='musteri')>Müşteri</option>
                    <option value="diger" @selected(old('type')==='diger')>Diğer</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Etiketler (virgülle ayırın)</label>
                <input type="text" name="tags" class="form-control" value="{{ old('tags') }}" placeholder="örn: kurumsal,indirim">
            </div>
            <div class="col-12">
                <label class="form-label">Not</label>
                <textarea name="notes" class="form-control" rows="4">{{ old('notes') }}</textarea>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary">İptal</a>
        <button class="btn btn-primary">Kaydet</button>
    </div>
</form>
@endsection
