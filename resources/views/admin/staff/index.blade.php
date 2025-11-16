@extends('layouts.admin')

@section('title','Personel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Personel Listesi</h2>
    <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Yeni Personel
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="GET" action="{{ route('admin.staff.index') }}" class="row g-2 mb-3">
    <div class="col-sm-8 col-md-6 col-lg-4">
        <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Ara: ad, soyad, tc, telefon, görev">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit">Filtrele</button>
    </div>
    @if(($q ?? '') !== '')
    <div class="col-auto">
        <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-dark">Temizle</a>
    </div>
    @endif
</form>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ad Soyad</th>
                        <th>TC Kimlik No</th>
                        <th>Telefon</th>
                        <th>Adres</th>
                        <th>Görev</th>
                        <th style="width: 150px;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($staff as $person)
                    <tr>
                        <td>{{ $person->full_name }}</td>
                        <td>{{ $person->national_id }}</td>
                        <td>
                            @if($person->phone)
                                <a href="tel:{{ $person->phone }}" class="text-decoration-none">{{ $person->phone }}</a>
                            @endif
                        </td>
                        <td class="text-truncate" style="max-width: 240px;" title="{{ $person->address }}">
                            {{ \Illuminate\Support\Str::limit($person->address, 60) }}
                        </td>
                        <td>{{ $person->duty }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.staff.edit', $person) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                                <form method="POST" action="{{ route('admin.staff.destroy', $person) }}" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Sil</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Henüz kayıt yok.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($staff instanceof \Illuminate\Contracts\Pagination\Paginator || $staff instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
        <div class="card-footer d-flex justify-content-end">
            {{ $staff->links() }}
        </div>
    @endif
</div>
@endsection

