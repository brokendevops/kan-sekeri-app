# Kan Şekeri Takip Sistemi 🩸

Kan Şekeri Takip Sistemi, diyabetli bireylerin veya şeker seviyelerini düzenli ölçmesi gereken kişilerin ölçümlerini (Açlık, Tokluk, Gece) kolayca kaydedebildiği, grafikler üzerinden analiz edebildiği ve geçmiş ölçümlerini cihazdan dışa aktarılmış CSV dosyalarıyla sisteme yükleyebildiği modern bir web uygulamasıdır.

## ✨ Özellikler

- **Hızlı Veri Girişi:** Tek tıkla (Açlık, Tokluk veya Gece) ölçümleri tarih ve saate göre kolayca ekleme.
- **Detaylı Takip:** Tüm değerleri, renk kodlarına göre listeleyen şık tablo (Tehlikeli değerler kırmızı ile vurgulanır).
- **Görsel Analiz (Chart.js):** Kan şekeri trendinizi geçmişe dönük çizgi grafiği ile detaylı analiz edebilme.
- **Toplu Veri Yükleme (CSV):** Glükometre ve medikal cihazlardan alınan `.csv` uzantılı listeleri sürükle-bırak mantığıyla sisteme aktarım yapma.
- **Türkçeleştirilmiş Arayüz:** Laravel Breeze altyapısı kullanılarak hesabın, girişin ve profil yönetiminin tümüyle Türkçe sunulması.

## 🚀 Teknolojiler
- **Backend:** Laravel 11 / PHP
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Veritabanı:** MySQL
- **Veri Görselleştirme:** Chart.js

## ⚙️ Kurulum

Projenin yerel bilgisayarda çalıştırılması için gerekli adımlar:

1. Depoyu klonlayın:
   ```bash
   git clone https://github.com/KULLANICI_ADINIZ/kan_sekeri_app.git
   ```
2. Gerekli PHP bağımlılıklarını kurun:
   ```bash
   composer install
   ```
3. Node.js paketlerini kurarak kütüphaneleri dahil edin:
   ```bash
   npm install
   npm run build
   ```
4. `.env` dosyasını oluşturun ve veritabanı ayarlarını (MySQL veya SQLite) yapılandırın:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
5. Veritabanı tablolarını içeri aktarın:
   ```bash
   php artisan migrate
   ```
6. Geliştirme sunucusunu başlatın:
   ```bash
   php artisan serve
   ```
