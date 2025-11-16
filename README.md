# 🔧 Teknik Servis Yönetim Sistemi

Laravel tabanlı kapsamlı teknik servis ve işletme yönetim sistemi.

## 📋 Özellikler

### 🏢 Genel Yönetim
- **Dashboard**: Günlük, haftalık ve aylık satış raporları
- **Kullanıcı Yönetimi**: Rol tabanlı erişim kontrolü (Admin, Teknisyen)
- **Personel Yönetimi**: Personel bilgileri ve kullanıcı hesapları

### 📦 Ürün & Stok Yönetimi
- Kategori bazlı ürün yönetimi
- Stok takibi ve uyarı sistemi
- Barkod/Stok kodu ile ürün takibi
- Sıfır/İkinci el ürün ayrımı

### 👥 Müşteri & İletişim Yönetimi
- Müşteri kayıt ve takip sistemi
- Müşteri detay sayfaları (satın alımlar, servis geçmişi)
- Rehber (Tedarikçi/Müşteri kategorileri)
- CSV/Excel ile içe/dışa aktarma

### 💰 Satış & Kasa Yönetimi
- Günlük satış işlemleri
- Gün sonu işlemleri
- Kasa hareketleri (Giriş/Çıkış)
- Nakit, Kart, Havale ödeme türleri
- Otomatik stok güncellemesi

### 🔧 Teknik Servis
- Cihaz kayıt sistemi (Marka, Model, Problem)
- İşlem güncellemeleri (Parça bekleniyor, Atölyede, Hazır)
- Personel ataması
- Müşteri bağlantılı servis kayıtları

## 🚀 Kurulum

### Gereksinimler
- PHP 8.2+
- Composer
- Node.js & NPM
- SQLite veya MySQL

### Kurulum Adımları

```bash
# Projeyi klonlayın
git clone https://github.com/[kullanici-adi]/teknik-servis.git
cd teknik-servis

# Bağımlılıkları yükleyin
composer install
npm install

# .env dosyasını oluşturun
cp .env.example .env

# Uygulama anahtarını oluşturun
php artisan key:generate

# Veritabanını oluşturun ve migrate edin
php artisan migrate --seed

# Frontend assets'leri derleyin
npm run build

# Uygulamayı başlatın
php artisan serve
```

### Varsayılan Giriş Bilgileri
```
Email: admin@example.com
Şifre: password
```

## 🎨 Tema Renkleri
- Birincil: `#362c68`
- İkincil: `#2c2262`
- Vurgu: `#e1161c`
- Beyaz: `#ffffff`

## 📱 Sayfa Yapısı

- `/admin/dashboard` - Ana kontrol paneli
- `/admin/products` - Ürün yönetimi
- `/admin/categories` - Kategori yönetimi
- `/admin/contacts` - Rehber
- `/admin/customers` - Müşteri yönetimi
- `/admin/sales` - Satış işlemleri
- `/admin/cash` - Kasa hareketleri
- `/admin/service` - Teknik servis
- `/admin/staff` - Personel yönetimi

## 🛠️ Teknolojiler

- **Backend**: Laravel 11
- **Frontend**: Blade Templates, Bootstrap 5
- **Veritabanı**: SQLite (geliştirme), MySQL (production)
- **Build Tool**: Vite

## 📄 Lisans

Bu proje özel kullanım içindir.

## 👨‍💻 Geliştirme

```bash
# Geliştirme sunucusu
php artisan serve

# Frontend watch mode
npm run dev

# Veritabanı sıfırlama
php artisan migrate:fresh --seed
```

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
