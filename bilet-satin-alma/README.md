# Bilet Satın Alma Platformu

Modern web teknolojileri kullanılarak geliştirilmiş bilet satın alma platformu.

## Özellikler

- 🎫 Bilet satın alma ve iptal etme
- 👥 Kullanıcı kayıt ve giriş sistemi
- 🏢 Firma yönetimi
- 🎟️ Kupon sistemi
- 📊 Admin paneli
- 📄 PDF bilet oluşturma
- 💳 Kredi sistemi

## Teknolojiler

- **Backend**: PHP 8.1
- **Veritabanı**: SQLite
- **Frontend**: HTML, CSS, JavaScript
- **PDF**: FPDF Library
- **Containerization**: Docker

## Kurulum

### Docker ile Çalıştırma

1. Projeyi klonlayın:
```bash
git clone https://github.com/zeynepazr/bilet-satin-alma.git
cd bilet-satin-alma
```

2. Docker container'ı başlatın:
```bash
docker-compose up --build
```

3. Tarayıcınızda `http://localhost:8080` adresine gidin.

### Manuel Kurulum

1. PHP 8.1+ ve Apache/Nginx kurulumu
2. SQLite desteği
3. Proje dosyalarını web sunucu dizinine kopyalayın
4. Veritabanı dosyası için yazma izni verin

## Kullanım

### Kullanıcı Rolleri

- **User**: Bilet satın alma, hesap yönetimi
- **Firma Admin**: Sefer yönetimi, firma paneli
- **Admin**: Sistem yönetimi, kullanıcı yönetimi

### Temel İşlemler

1. **Kayıt Ol**: Yeni kullanıcı hesabı oluşturun
2. **Giriş Yap**: Mevcut hesabınızla giriş yapın
3. **Sefer Seç**: Aktif seferleri görüntüleyin
4. **Bilet Al**: Koltuk seçimi yaparak bilet satın alın
5. **Biletlerim**: Satın aldığınız biletleri görüntüleyin

## API Endpoints

- `GET /api/bilet_al.php` - Aktif seferleri listele
- `POST /api/bilet_al.php` - Bilet satın al

## Veritabanı Yapısı

- **users**: Kullanıcı bilgileri
- **companies**: Firma bilgileri
- **trips**: Sefer bilgileri
- **tickets**: Bilet bilgileri
- **coupons**: Kupon bilgileri

## Geliştirme

### Docker ile Geliştirme

```bash
docker-compose up -d
docker-compose logs -f
docker-compose down
```

### Veritabanı Yönetimi

SQLite veritabanı `database/bilet_platformu.sqlite` dosyasında saklanır.
