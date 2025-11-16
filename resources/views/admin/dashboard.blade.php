@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h2 class="mb-4">Hoş Geldiniz</h2>

    {{-- Satış İstatistikleri --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-title text-muted mb-0">Günlük Satış</h6>
                        <i class="bi bi-calendar-day text-primary" style="font-size: 1.5rem;"></i>
                    </div>
                    <p class="display-5 mb-0 text-primary fw-bold">₺{{ number_format($dailySales ?? 0, 2, ',', '.') }}</p>
                    <small class="text-muted">Bugün</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-title text-muted mb-0">Haftalık Satış</h6>
                        <i class="bi bi-calendar-week text-success" style="font-size: 1.5rem;"></i>
                    </div>
                    <p class="display-5 mb-0 text-success fw-bold">₺{{ number_format($weeklySales ?? 0, 2, ',', '.') }}</p>
                    <small class="text-muted">Bu Hafta</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-title text-muted mb-0">Aylık Satış</h6>
                        <i class="bi bi-calendar-month text-info" style="font-size: 1.5rem;"></i>
                    </div>
                    <p class="display-5 mb-0 text-info fw-bold">₺{{ number_format($monthlySales ?? 0, 2, ',', '.') }}</p>
                    <small class="text-muted">Bu Ay</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Sistem İstatistikleri --}}
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Toplam Kullanıcı</h5>
                    <p class="display-6">{{ $usersCount ?? \App\Models\User::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Toplam Rol</h5>
                    <p class="display-6">{{ $rolesCount ?? \App\Models\Role::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Sizin Rolünüz</h5>
                    <p class="display-6">{{ $currentRoleName ?? optional(auth()->user())->role?->name }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-5">
        <div class="card-header">Roller</div>
        <div class="card-body">
            <table class="table table-sm table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Ad</th>
                    <th>Kullanıcı Sayısı</th>
                </tr>
                </thead>
                <tbody>
                @foreach(($roles ?? \App\Models\Role::withCount('users')->get()) as $role)
                    <tr>
                        <td>{{ $role->id }}</td>
                        <td>{{ $role->name }}</td>
                        <td>{{ $role->users_count }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
