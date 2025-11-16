@extends('layouts.admin')

@section('title','Personel Düzenle')

@section('content')
<h2 class="mb-3">Personel Düzenle</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.staff.update', $staff) }}" class="card shadow-sm">
    @csrf
    @method('PUT')
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Ad *</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $staff->first_name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Soyad *</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $staff->last_name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">TC Kimlik No</label>
                <input type="text" name="national_id" class="form-control" value="{{ old('national_id', $staff->national_id) }}" maxlength="11">
            </div>
            <div class="col-md-6">
                <label class="form-label">Telefon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $staff->phone) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Adres</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $staff->address) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Görev *</label>
                <input type="text" name="duty" class="form-control" value="{{ old('duty', $staff->duty) }}" required>
            </div>

            <div class="col-12 mt-2">
                <hr>
                <h5>Kullanıcı Hesabı (Opsiyonel)</h5>
            </div>
            <div class="col-md-4">
                <label class="form-label">Kullanıcı Adı</label>
                <input type="text" name="user_username" class="form-control" value="{{ old('user_username', optional($staff->user)->username) }}" placeholder="kullanici.adi">
            </div>
            <div class="col-md-4">
                <label class="form-label">E-posta</label>
                <input type="email" name="user_email" class="form-control" value="{{ old('user_email', optional($staff->user)->email) }}" placeholder="personel@firma.com">
            </div>
            <div class="col-md-4">
                <label class="form-label">Yeni Şifre (Opsiyonel)</label>
                <input type="password" name="user_password" class="form-control" placeholder="En az 6 karakter">
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary">İptal</a>
        <button class="btn btn-primary">Güncelle</button>
    </div>
</form>
@endsection
