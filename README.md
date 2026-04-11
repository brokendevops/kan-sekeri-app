# Kan Şekeri Takip Sistemi 🩸

Kan Şekeri Takip Sistemi, diyabetli bireylerin veya kan şekeri seviyelerini düzenli takip etmesi gereken kişiler için geliştirilmiş modern ve Türkçe bir web uygulamasıdır. Ölçümlerinizi saniyeler içinde kaydedebilir, grafikler üzerinden analiz edebilir ve cihazdan dışa aktarılan CSV dosyalarını sisteme yükleyebilirsiniz.

---

## ✨ Özellikler

### 🩺 Kan Şekeri Takibi
- **Tek Tıkla Kayıt:** Açlık, Tokluk ve Gece ölçümleri için tek tıkla kayıt butonları (menü açmaya gerek yok)
- **Akıllı Zaman:** Kayıt zamanı otomatik olarak şu an olarak doldurulur, istenirse değiştirilebilir
- **İsteğe Bağlı Notlar:** Her ölçüme kısa not ekleme imkânı (örn. "Yemekten sonra iyi hissettim")
- **Renk Kodlu Tablo:** Değerler tehlike seviyesine göre renklendirilir (kırmızı > 140, sarı < 70, yeşil normal)

### 📊 Tarih Filtreleme ve İstatistikler
- **Hızlı Filtreler:** Bugün / Son 7 Gün / Son 30 Gün / Son 90 Gün / Tümü butonlarıyla tek tıkla filtreleme
- **Özel Tarih Aralığı:** Başlangıç ve bitiş tarihi seçerek istediğiniz dönemi görüntüleme
- **İstatistik Kartları (seçili döneme göre):**
  - 🟣 Tahmini HbA1c (A1C) yüzdesi (ADAG formülü: `A1C = (ortalama mg/dL + 46.7) / 28.7`)
  - 🔵 Dönem ortalaması (mg/dL)
  - 🔴 En yüksek değer
  - 🟢 En düşük değer
  - Toplam ölçüm sayısı

### 📈 Görsel Analiz (Chart.js)
- Seçili döneme ait ölçümlerin interaktif çizgi grafiği
- Ölçüm türüne göre renk kodlu noktalar (Açlık = mavi, Tokluk = yeşil, Gece = mor)
- Grafik üzerine gelindiğinde değer ve tür bilgisi görüntülenir

### 📁 Toplu CSV İçe Aktarma
- Glükometre cihazlarının (örn. Accu-Chek, FreeStyle, mySugr vb.) dışa aktardığı CSV dosyalarını doğrudan yükleme
- **Sürükle-Bırak arayüzü** ile kolay yükleme
- Türkçe tarih formatı desteği ("10 Nis 2026" gibi)
- Etiket bazlı otomatik tür tespiti: "Açlık", "Yemekten önce" → Açlık | "Yemekten sonra" → Tokluk
- Saat bazlı akıllı tür tahmini (etiket yoksa): 22:00–06:00 → Gece, 06:00–10:00 → Açlık

### 🌙 Dark / Light Tema
- Navigasyon çubuğundaki ay/güneş ikonuyla tek tıkta tema değiştirme
- Tercih `localStorage`'a kaydedilir, sayfa yenilenince hatırlanır
- Sistem temasına göre otomatik başlangıç (işletim sistemi dark modundaysa uygulama da dark açılır)

### 🔐 Kullanıcı Yönetimi (Laravel Breeze)
- Türkçe giriş, kayıt ve profil sayfaları
- Güvenli oturum yönetimi
- Her kullanıcının ölçümleri birbirinden izole

---

## 🚀 Kullanılan Teknolojiler

| Katman | Teknoloji |
|---|---|
| Backend | Laravel 11 / PHP 8.2 |
| Frontend | Blade Templates, Tailwind CSS, Alpine.js |
| Grafik | Chart.js |
| Kimlik Doğrulama | Laravel Breeze |
| Veritabanı | MySQL |
| CSV / Excel | PhpSpreadsheet |

---

## ⚙️ Kurulum

```bash
# 1. Repoyu klonlayın
git clone https://github.com/brokendevops/kan-sekeri-app.git
cd kan-sekeri-app

# 2. PHP bağımlılıklarını kurun
composer install

# 3. Node.js paketlerini kurun ve derleyin
npm install
npm run build

# 4. .env dosyasını oluşturun ve yapılandırın
cp .env.example .env
php artisan key:generate

# 5. .env içinde veritabanı ayarlarını yapın (DB_DATABASE, DB_USERNAME, DB_PASSWORD)

# 6. Veritabanı tablolarını oluşturun
php artisan migrate

# 7. Geliştirme sunucusunu başlatın
php artisan serve
```

Uygulama varsayılan olarak `http://127.0.0.1:8000` adresinde çalışır.

---

## 📋 CSV Dosya Formatı

Sisteme yüklenecek CSV dosyasının aşağıdaki sütun sırasını içermesi gerekir:

```
Tarih, Saat, Etiketler, Kan Şekeri (mg/dL), ...
"10 Nis 2026", "17:57:59", "Açlık", "95", ...
```

> mySugr ve benzeri uygulamaların dışa aktardığı CSV dosyaları bu formatı destekler.
