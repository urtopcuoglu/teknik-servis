@extends('layouts.admin')

@section('title', 'Rehber')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="m-0">Rehber</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.contacts.export.csv', request()->only(['q','type','tag'])) }}" class="btn btn-outline-secondary">CSV Dışa Aktar</a>
        <a href="{{ route('admin.contacts.export.excel', request()->only(['q','type','tag'])) }}" class="btn btn-outline-success">Excel Dışa Aktar</a>
        <a href="{{ route('admin.contacts.create') }}" class="btn btn-primary">Yeni Kişi</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="GET" action="{{ route('admin.contacts.index') }}" class="row g-2 mb-3">
    <div class="col-sm-6 col-md-4 col-lg-3">
        <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Ara: ad, firma, ...">
    </div>
    <div class="col-sm-3 col-md-3 col-lg-2">
        <select name="type" class="form-select">
            <option value="">Tür (hepsi)</option>
            <option value="tedarikci" @selected(($type ?? '')==='tedarikci')>Tedarikçi</option>
            <option value="musteri" @selected(($type ?? '')==='musteri')>Müşteri</option>
            <option value="diger" @selected(($type ?? '')==='diger')>Diğer</option>
        </select>
    </div>
    <div class="col-sm-3 col-md-3 col-lg-2">
        <input type="text" name="tag" value="{{ $tag ?? '' }}" class="form-control" placeholder="Etiket">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit">Filtrele</button>
    </div>
    @if(($q ?? '') !== '' || ($type ?? '') !== '' || ($tag ?? '') !== '')
    <div class="col-auto">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-dark">Temizle</a>
    </div>
    @endif
</form>

<form method="POST" action="{{ route('admin.contacts.import') }}" class="mb-3" enctype="multipart/form-data">
    @csrf
    <div class="row g-2 align-items-center">
        <div class="col-auto">
            <label class="form-label mb-0">CSV İçe Aktar:</label>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <input type="file" name="file" class="form-control" accept=".csv,text/csv">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit">Yükle</button>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ad Soyad</th>
                        <th>Firma</th>
                        <th>Pozisyon</th>
                        <th>Telefon</th>
                        <th>E-posta</th>
                        <th>Not</th>
                        <th style="width: 140px;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($contacts as $contact)
                    <tr>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->company }}</td>
                        <td>{{ $contact->position }}</td>
                        <td>
                            @if($contact->phone)
                                <a href="tel:{{ $contact->phone }}" class="text-decoration-none">{{ $contact->phone }}</a>
                            @endif
                        </td>
                        <td>
                            @if($contact->email)
                                <a href="mailto:{{ $contact->email }}" class="text-decoration-none">{{ $contact->email }}</a>
                            @endif
                        </td>
                        <td class="text-truncate" style="max-width: 240px;" title="{{ $contact->notes }}">
                            {{ \Illuminate\Support\Str::limit($contact->notes, 60) }}
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.contacts.edit', $contact) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                                <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Sil</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Henüz kayıt yok.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($contacts instanceof \Illuminate\Contracts\Pagination\Paginator || $contacts instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
        <div class="card-footer d-flex justify-content-end">
            {{ $contacts->links() }}
        </div>
    @endif
</div>
@endsection
