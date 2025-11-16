# Satış İşlemi Test Adımları

## Problem
Satış oluşturulduğunda:
- Satışlar sayfasında görünmüyor
- Stok düşmüyor

## Yapılan Düzeltmeler

### 1. SaleController Store Metodu
- Satış kaydedildikten sonra `sale_date` parametresiyle yönlendirme yapıldı
- Log kayıtları eklendi (debug için)
- Stok güncelleme işlemi korundu

### 2. Create Form İyileştirmeleri
- Ürün seçildiğinde otomatik fiyat doldurma
- Stok kontrolü (JavaScript)
- Toplam tutar hesaplama
- Yetersiz stok uyarısı

### 3. Index Sayfası
- Default tarih: bugün
- Seçili tarihe göre filtreleme
- Kartlar anlık güncelleniyor

## Test Adımları

1. Sunucuyu başlat:
```bash
php artisan serve
```

2. Giriş yap:
- URL: http://localhost:8000/login
- E-posta: admin@example.com
- Şifre: password

3. Satışlar sayfasına git:
- http://localhost:8000/admin/sales

4. Yeni Satış Ekle:
- "Yeni Satış" butonuna tıkla
- Ürün seç (otomatik fiyat gelecek)
- Adet gir
- Ödeme yöntemi seç
- Tarih: bugünün tarihi (default)
- "Kaydet"

5. Kontrol Et:
- Satışlar sayfasına yönlendirme (bugünün tarihi seçili)
- Oluşturulan satış listede görünmeli
- Kartlarda tutarlar güncellenmiş olmalı
- Ürünler sayfasında stok azalmış olmalı

## Debug
Log dosyasını kontrol et:
```bash
tail -f storage/logs/laravel.log
```

Veya PowerShell'de:
```powershell
Get-Content storage/logs/laravel.log -Tail 50 -Wait
```

## Beklenen Log Çıktısı
```
Sale data validated: [product_id, quantity, unit_price...]
Product found: [id, name, stock_before]
Sale created: [id, total]
Stock updated: [stock_after]
```

