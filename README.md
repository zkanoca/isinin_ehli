# İşin Ehli

İşin Ehli, hizmet arayan müşterileri ustalar ve hizmet verenlerle buluşturan ücretsiz bir platformdur. Ziyaretçiler hizmet verenleri kategoriye, hizmete ve şehre göre arayabilir; üyeler profillerini panelden yönetir. Site tamamen ücretsizdir, isteyen üyeler gönüllü olarak bahşiş gönderebilir.

Canlı site: https://isinehli.zkanoca.com

## Özellikler

- **Hizmet veren arama:** Ana sayfada metin, kategori, hizmet ve şehir (81 il) filtreleriyle arama.
- **Kategoriler:** Kategori ve hizmet kataloğu (`/kategoriler`).
- **Hizmet veren profilleri:** Her hizmet veren için herkese açık profil sayfası (`/hizmet-veren/{slug}`).
- **Üye paneli** (`/panel`): Müşteri ve hizmet veren olarak kayıt, giriş ve profil düzenleme.
- **Yönetim paneli** (`/admin`): Kategori, hizmet, kullanıcı ve bahşiş yönetimi, platform istatistikleri.
- **Bahşiş** (`/bahsis`): Banka havalesi veya harici ödeme bağlantısıyla gönüllü destek; ödemeler yönetici tarafından onaylanır.

## Teknolojiler

- PHP 8.3+ ve Laravel 13
- Livewire 4 (tek dosyalı sayfa bileşenleri, `resources/views/pages`)
- Filament 5 (yönetim ve üye panelleri)
- Tailwind CSS ve Vite
- MySQL

## Kurulum

Gereksinimler: PHP 8.3+, Composer, Node.js ve MySQL.

```bash
git clone https://github.com/zkanoca/isinin_ehli.git
cd isinin_ehli
cp .env.example .env
```

`.env` dosyasında veritabanı bilgilerini (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) doldurun, ardından:

```bash
composer run setup
php artisan db:seed
```

`composer run setup` bağımlılıkları kurar, uygulama anahtarını üretir, migration'ları çalıştırır ve ön yüzü derler. `db:seed` örnek kataloğu, deneme hesaplarını ve 40 örnek hizmet vereni oluşturur.

Geliştirme sunucusunu başlatmak için:

```bash
composer run dev
```

Laragon kullanıyorsanız site `http://isinin_ehli.test` adresinden açılır.

## Deneme hesapları

`db:seed` sonrası tüm hesapların şifresi `password`'dür.

| Rol | E-posta | Panel |
| --- | --- | --- |
| Yönetici | `admin@isininehli.test` | `/admin` |
| Müşteri | `musteri@isininehli.test` | `/panel` |
| Hizmet veren | `usta@isininehli.test` | `/panel` |

Bu hesaplar yalnızca yerel geliştirme içindir; canlı ortamda seed çalıştırmayın.

## Yapılandırma

Bahşiş ödeme bilgileri `.env` dosyasından okunur:

| Değişken | Açıklama |
| --- | --- |
| `TIP_IBAN` | Havale için IBAN |
| `TIP_ACCOUNT_HOLDER` | Hesap sahibi |
| `TIP_BANK_NAME` | Banka adı |
| `TIP_PAYMENT_URL` | Harici ödeme bağlantısı (isteğe bağlı) |

Bahşiş tutarları, alt ve üst sınırlar ile şehir listesi [config/isinin_ehli.php](config/isinin_ehli.php) dosyasındadır.

## Testler

```bash
php artisan test --compact
```

## Lisans

Bu proje [MIT lisansı](https://opensource.org/licenses/MIT) ile lisanslanmıştır.
