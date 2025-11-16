@extends('layouts.admin')

@section('title', 'Müşteriler')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="m-0">Müşteriler</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.customers.export.csv', request()->only(['q'])) }}" class="btn btn-outline-secondary">CSV Dışa Aktar</a>
        <a href="{{ route('admin.customers.export.excel', request()->only(['q'])) }}" class="btn btn-outline-success">Excel Dışa Aktar</a>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">Yeni Müşteri</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="GET" action="{{ route('admin.customers.index') }}" class="row g-2 mb-3">
    <div class="col-sm-6 col-md-4 col-lg-3">
        <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Ara: ad, telefon, e-posta...">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit">Filtrele</button>
    </div>
    @if(($q ?? '') !== '')
    <div class="col-auto">
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-dark">Temizle</a>
    </div>
    @endif
</form>

<form method="POST" action="{{ route('admin.customers.import') }}" class="mb-3" enctype="multipart/form-data">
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
                        <th>Telefon</th>
                        <th>E-posta</th>
                        <th>Adres</th>
                        <th style="width: 180px;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>{{ $customer->full_name }}</td>
                        <td>
                            @if($customer->phone)
                                <a href="tel:{{ $customer->phone }}" class="text-decoration-none">{{ $customer->phone }}</a>
                            @endif
                        </td>
                        <td>
                            @if($customer->email)
                                <a href="mailto:{{ $customer->email }}" class="text-decoration-none">{{ $customer->email }}</a>
                            @endif
                        </td>
                        <td class="text-truncate" style="max-width: 200px;" title="{{ $customer->address }}">
                            {{ \Illuminate\Support\Str::limit($customer->address, 40) }}
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-info">Detay</a>
                                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                                <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Sil</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Henüz kayıt yok.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($customers instanceof \Illuminate\Contracts\Pagination\Paginator || $customers instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
        <div class="card-footer d-flex justify-content-end">
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection

