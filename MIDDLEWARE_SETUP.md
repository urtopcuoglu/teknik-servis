# IsAdmin Middleware - Kurulum Özeti

## ✅ Tamamlanan İşlemler

### 1. Middleware Kaydı
**Dosya:** `bootstrap/app.php`
```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'is_admin' => \App\Http\Middleware\IsAdmin::class,
    ]);
})
```

### 2. Middleware Kullanımı
**Dosya:** `routes/web.php`
```php
// Admin Routes
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});
```

### 3. Oluşturulan Yapılar

#### Veritabanı:
- ✅ `roles` tablosu (id, name, timestamps)
- ✅ `users` tablosu ile `role_id` ilişkisi (foreign key)

#### Modeller:
- ✅ `Role` model (HasMany ilişkisi ile users)
- ✅ `User` model (BelongsTo ilişkisi ile role)

#### Middleware:
- ✅ `IsAdmin` middleware (auth ve role kontrolü)

#### Seeder:
- ✅ `RoleSeeder` (admin, technician, customer rolleri)
- ✅ `DatabaseSeeder` (örnek admin ve test kullanıcıları)

#### Views:
- ✅ `resources/views/admin/dashboard.blade.php`

### 4. Örnek Kullanıcılar

| Email | Şifre | Role |
|-------|-------|------|
| admin@example.com | password | admin |
| test@example.com | password | customer |

## 🚀 Middleware Nasıl Çalışır?

1. Kullanıcı `/admin/dashboard` adresine gider
2. `auth` middleware önce kullanıcının giriş yapıp yapmadığını kontrol eder
3. `is_admin` middleware kullanıcının rolünü kontrol eder:
   - ❌ Giriş yapmamış → `/login` yönlendirir
   - ❌ Role admin değil → 403 hatası verir
   - ✅ Role admin → Sayfaya erişim verilir

## 📝 Kullanım Örnekleri

### Tek Bir Route'a Uygulama:
```php
Route::get('/admin/users', [UserController::class, 'index'])
    ->middleware(['auth', 'is_admin'])
    ->name('admin.users');
```

### Grup Route'lara Uygulama:
```php
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('services', ServiceController::class);
});
```

### Controller'da Uygulama:
```php
class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'is_admin']);
    }
}
```

## 🔍 Test Etme

1. Uygulamayı başlatın:
```bash
php artisan serve
```

2. Admin kullanıcı ile giriş yapın:
   - Email: `admin@example.com`
   - Şifre: `password`

3. Admin dashboard'a erişin:
   - URL: `http://localhost:8000/admin/dashboard`

4. Test kullanıcı ile giriş yapın:
   - Email: `test@example.com`
   - Şifre: `password`

5. Tekrar admin dashboard'a erişmeyi deneyin:
   - Sonuç: 403 Forbidden hatası almalısınız

## 🎯 Sonraki Adımlar

1. **Admin Panel Geliştirme:**
   - Kullanıcı yönetimi
   - Rol yönetimi
   - Servis yönetimi

2. **Diğer Middleware'ler:**
   - `IsTechnician` middleware
   - `IsCustomer` middleware

3. **Politikalar (Policies):**
   - Daha detaylı yetkilendirme için Laravel Policies kullanabilirsiniz

## 📚 Kaynaklar

- Laravel 11 Middleware: https://laravel.com/docs/11.x/middleware
- Laravel Authorization: https://laravel.com/docs/11.x/authorization

