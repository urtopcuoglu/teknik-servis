@extends('layouts.admin')

@section('title', 'Kişiyi Düzenle')

@section('content')
<h2 class="mb-3">Kişiyi Düzenle</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.contacts.update', $contact) }}" class="card shadow-sm">
    @csrf
    @method('PUT')
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Ad Soyad *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $contact->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Firma</label>
                <input type="text" name="company" class="form-control" value="{{ old('company', $contact->company) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Pozisyon</label>
                <input type="text" name="position" class="form-control" value="{{ old('position', $contact->position) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Telefon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $contact->phone) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">E-posta</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $contact->email) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tür</label>
                <select name="type" class="form-select">
                    <option value="">Seçiniz</option>
                    <option value="tedarikci" @selected(old('type', $contact->type)==='tedarikci')>Tedarikçi</option>
                    <option value="musteri" @selected(old('type', $contact->type)==='musteri')>Müşteri</option>
                    <option value="diger" @selected(old('type', $contact->type)==='diger')>Diğer</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Etiketler (virgülle ayırın)</label>
                <input type="text" name="tags" class="form-control" value="{{ old('tags', $contact->tags) }}" placeholder="örn: kurumsal,indirim">
            </div>
            <div class="col-12">
                <label class="form-label">Not</label>
                <textarea name="notes" class="form-control" rows="4">{{ old('notes', $contact->notes) }}</textarea>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary">İptal</a>
        <button class="btn btn-primary">Güncelle</button>
    </div>
</form>
@endsection
