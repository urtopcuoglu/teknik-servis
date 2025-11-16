# Teknik Servis Modülü - Kullanım Kılavuzu

## ✅ Tamamlanan Özellikler

### 📋 Kayıt Yönetimi
- ✅ Yeni servis kaydı oluşturma
- ✅ Otomatik kayıt numarası (SRV-YYYYMMDD-0001)
- ✅ Marka ve model bilgisi
- ✅ Detaylı problem açıklaması
- ✅ Kayıt tarihi
- ✅ Kaydı alan personel seçimi (dropdown)
- ✅ Müşteri seçimi (mevcut müşteriler listesi)
- ✅ Yeni müşteri ekleme linki

### 🔄 Durum Takibi
**Durum Seçenekleri:**
- Yeni
- Parça Bekleniyor
- Atölyede
- Hazır
- Teslim Edildi
- İptal

### 📊 İşlem Güncellemeleri
- ✅ Durum değişikliği kayıtları
- ✅ Her güncelleme için not ekleme
- ✅ Güncelleyen personel kaydı
- ✅ Tarih/saat bilgisi
- ✅ İşlem geçmişi görüntüleme

### 👥 Müşteri Entegrasyonu
- ✅ Mevcut müşteri listesinden seçim
- ✅ Yeni müşteri ekleme (target="_blank")
- ✅ Eklenen müşteri otomatik listede görünür
- ✅ Müşteri detay sayfasına link

### 📈 Dashboard & İstatistikler
- ✅ Yeni kayıt sayısı
- ✅ Parça bekleyen kayıt sayısı
- ✅ Atölyedeki kayıt sayısı
- ✅ Hazır kayıt sayısı
- ✅ Durum bazlı filtreleme
- ✅ Arama (kayıt no, marka, model, müşteri)

---

## 🗂️ Oluşturulan Dosyalar

### Database
- `migrations/2025_11_16_000400_create_service_records_table.php`
- `migrations/2025_11_16_000401_create_service_updates_table.php`
- `seeders/ServiceSeeder.php`

### Models
- `app/Models/ServiceRecord.php`
- `app/Models/ServiceUpdate.php`

### Controller
- `app/Http/Controllers/Admin/ServiceController.php`

### Views
- `resources/views/admin/service/index.blade.php` (Liste)
- `resources/views/admin/service/create.blade.php` (Yeni Kayıt)
- `resources/views/admin/service/show.blade.php` (Detay)
- `resources/views/admin/service/edit.blade.php` (Düzenle)

### Routes
- `routes/web.php` (Service resource routes)

---

## 🚀 Kullanım

### 1. Teknik Servis Sayfasına Git
```
URL: http://127.0.0.1:8000/admin/service
```

### 2. Yeni Kayıt Oluştur
**Adımlar:**
1. "Yeni Kayıt" butonuna tıkla
2. **Müşteri Seç:**
   - Listeden mevcut müşteri seç
   - VEYA "+" butonuna bas → yeni sekme açılır → müşteri ekle → geri dön → sayfayı yenile
3. **Cihaz Bilgileri:**
   - Marka: Apple, Samsung, vb.
   - Model: iPhone 12, Galaxy S21, vb.
4. **Problem:** Detaylı açıklama yaz
5. **Personel:** Kaydı alan kişi (varsayılan: oturum açan kullanıcı)
6. **Tarih:** Kayıt tarihi (varsayılan: bugün)
7. **Notlar:** Opsiyonel ek bilgi
8. "Kaydet" → Detay sayfasına yönlendirilirsin

### 3. Durum Güncelleme
**Detay Sayfasında:**
1. Sağ tarafta "Durum Güncelle" paneli
2. Yeni durum seç:
   - Yeni → Parça Bekleniyor
   - Parça Bekleniyor → Atölyede
   - Atölyede → Hazır
   - Hazır → Teslim Edildi
3. Not ekle (opsiyonel)
4. "Durumu Güncelle"
5. İşlem geçmişinde kayıt görünür

### 4. Kayıt Düzenleme
1. Detay sayfasında "Düzenle" butonu
2. Bilgileri güncelle (müşteri, marka, model, problem, maliyet)
3. "Güncelle"

### 5. Filtreleme & Arama
**Liste Sayfasında:**
- **Durum Filtresi:** Dropdown'dan durum seç
- **Arama:** Kayıt no, marka, model veya müşteri adı gir
- "Filtrele" butonu
- "Temizle" ile filtreleri sıfırla

---

## 📊 Veritabanı Yapısı

### service_records Tablosu
```sql
- id (primary)
- record_number (unique, auto-generated)
- customer_id (foreign → customers)
- brand (string)
- model (string)
- problem_description (text)
- status (enum)
- received_by (foreign → users, nullable)
- received_date (date)
- completed_date (date, nullable)
- notes (text, nullable)
- cost (decimal, nullable)
- timestamps
- soft_deletes
```

### service_updates Tablosu
```sql
- id (primary)
- service_record_id (foreign → service_records)
- old_status (string, nullable)
- new_status (string)
- note (text, nullable)
- updated_by (foreign → users, nullable)
- timestamps
```

---

## 🎨 UI Özellikleri

### İstatistik Kartları
- **Yeni:** Mavi kenarlık, primary renk
- **Parça Bekleniyor:** Sarı kenarlık, warning renk
- **Atölyede:** Açık mavi kenarlık, info renk
- **Hazır:** Yeşil kenarlık, success renk

### Durum Badge'leri
- Yeni → Mavi (primary)
- Parça Bekleniyor → Sarı (warning)
- Atölyede → Açık mavi (info)
- Hazır → Yeşil (success)
- Teslim Edildi → Gri (secondary)
- İptal → Kırmızı (danger)

### İşlem Geçmişi
- Timeline görünümü
- Renkli border (durum bazlı)
- Tarih/saat damgası
- Güncelleyen personel
- Notlar

---

## 🧪 Test Senaryoları

### SENARYO 1: Yeni Kayıt (Mevcut Müşteri)
```
1. Teknik Servis → Yeni Kayıt
2. Müşteri: Ali Veli (listeden seç)
3. Marka: Apple
4. Model: iPhone 12
5. Problem: Ekran çatlak
6. Personel: Admin User
7. Tarih: Bugün
8. Kaydet
✅ Sonuç: Kayıt oluşturuldu, kayıt no otomatik
```

### SENARYO 2: Yeni Kayıt (Yeni Müşteri)
```
1. Teknik Servis → Yeni Kayıt
2. Müşteri dropdown → "+" butonu
3. Yeni sekmede müşteri ekle (örn: Fatma Yıldız)
4. Kaydet → Sekmeyi kapat
5. Ana sekmede sayfayı yenile (F5)
6. Müşteri listesinde Fatma Yıldız görünür
7. Fatma Yıldız'ı seç, kayıt oluştur
✅ Sonuç: Yeni müşteri listede görünüyor
```

### SENARYO 3: Durum Güncelleme
```
1. Liste → Kayıt detay
2. Durum: Yeni → Parça Bekleniyor
3. Not: "Ekran parçası sipariş edildi"
4. Durumu Güncelle
✅ Sonuç: Durum değişti, işlem geçmişinde kayıt var
```

### SENARYO 4: Tamamlama
```
1. Kayıt detay → Durum: Hazır → Teslim Edildi
2. Not: "Müşteriye teslim edildi"
3. Durumu Güncelle
✅ Sonuç: completed_date otomatik eklendi
```

### SENARYO 5: Filtreleme
```
1. Liste sayfası
2. Durum: Atölyede seç
3. Filtrele
✅ Sonuç: Sadece atölyedeki kayıtlar görünür
```

---

## 🔧 Geliştirme Notları

### Otomatik Kayıt Numarası
Format: `SRV-YYYYMMDD-0001`
- Gün bazlı sıralama
- ServiceRecord modelinde boot() metodu ile otomatik

### İlişkiler
```php
ServiceRecord::customer() → Customer
ServiceRecord::receivedBy() → User
ServiceRecord::updates() → ServiceUpdate[]
ServiceUpdate::updatedBy() → User
```

### Accessor'lar
```php
$record->status_label → "Parça Bekleniyor"
$record->status_color → "warning"
```

---

## 📝 Sonraki Adımlar (Opsiyonel)

- [ ] SMS bilgilendirme (cihaz hazır olunca)
- [ ] PDF fatura/fiş çıktısı
- [ ] QR kod ile cihaz takibi
- [ ] Tamir süresi tahmin algoritması
- [ ] Müşteri geçmişi (servis kayıtları)
- [ ] Parça stok entegrasyonu
- [ ] Teknisyen ataması
- [ ] Ücret hesaplama (parça + işçilik)

---

## ✅ HAZIR!

Teknik Servis modülü tamamen çalışır durumda. Test et ve kullanmaya başla! 🎉

**İlk test:**
```
1. http://127.0.0.1:8000/admin/service
2. "Yeni Kayıt" → Form doldur → Kaydet
3. Detay sayfasında "Durum Güncelle"
4. İşlem geçmişini gör
```

