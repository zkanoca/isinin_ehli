<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Service sectors and the general services offered under each. Keywords are
 * extra words people type when searching (e.g. "musluk" finds plumbers).
 */
class CatalogSeeder extends Seeder
{
    /**
     * @var array<string, array{icon: string, description: string, services: array<string, string>}>
     */
    public const CATALOG = [
        'Tadilat & Boya' => [
            'icon' => 'heroicon-o-paint-brush',
            'description' => 'Boya badana, alçı, fayans, parke ve genel tadilat işleri.',
            'services' => [
                'Boya badana' => 'boyaci boya badana duvar tavan dis cephe',
                'Alçı & alçıpan' => 'alci alcipan asma tavan kartonpiyer bolme duvar',
                'Fayans & seramik' => 'fayans seramik banyo mutfak dosemesi',
                'Parke & zemin döşeme' => 'parke laminat zemin dosemesi',
                'Duvar kağıdı' => 'duvar kagidi kaplama',
                'Çatı & yalıtım' => 'cati izolasyon yalitim su yalitimi mantolama akinti',
                'Genel tadilat ustası' => 'tadilat usta renovasyon dekorasyon tamirat',
            ],
        ],
        'Elektrik' => [
            'icon' => 'heroicon-o-bolt',
            'description' => 'Elektrik tesisatı, arıza, aydınlatma ve güvenlik sistemleri.',
            'services' => [
                'Elektrikçi' => 'elektrik ariza priz sigorta kablo tesisat',
                'Aydınlatma & avize montajı' => 'avize lamba led aydinlatma montaj',
                'Güvenlik kamerası & alarm' => 'kamera alarm guvenlik diafon interkom',
                'Uydu & anten' => 'uydu anten canak tv kurulum',
            ],
        ],
        'Sıhhi Tesisat & Isıtma' => [
            'icon' => 'heroicon-o-fire',
            'description' => 'Su tesisatı, kombi, doğalgaz, klima ve tıkanıklık açma.',
            'services' => [
                'Su tesisatçısı' => 'tesisat musluk batarya su kacagi petek lavabo klozet',
                'Kombi & doğalgaz servisi' => 'kombi dogalgaz bakim petek temizligi isitma',
                'Klima montaj & bakım' => 'klima montaj bakim gaz dolumu sogutma',
                'Tıkanıklık açma' => 'tikaniklik gider lavabo tuvalet kanal acma',
            ],
        ],
        'Mobilya & Marangozluk' => [
            'icon' => 'heroicon-o-cube',
            'description' => 'Mobilya montajı, marangozluk, döşeme ve özel ölçü imalat.',
            'services' => [
                'Mobilya montajı' => 'mobilya montaj kurulum dolap gardirop ikea',
                'Marangoz' => 'marangoz ahsap kapi pencere dograma',
                'Mobilya tamiri & döşeme' => 'dosemeci koltuk kanepe tamir kumas',
                'Mutfak & banyo dolabı' => 'mutfak dolabi banyo dolabi ozel olcu imalat',
            ],
        ],
        'Temizlik' => [
            'icon' => 'heroicon-o-sparkles',
            'description' => 'Ev, ofis, halı, koltuk ve inşaat sonrası temizlik.',
            'services' => [
                'Ev temizliği' => 'ev temizlik gundelikci temizlikci',
                'Ofis temizliği' => 'ofis isyeri temizlik',
                'Halı & koltuk yıkama' => 'hali yikama koltuk yikama yatak',
                'İnşaat sonrası temizlik' => 'insaat sonrasi temizlik tadilat sonrasi',
                'Cam & dış cephe temizliği' => 'cam silme dis cephe temizlik',
            ],
        ],
        'Nakliyat' => [
            'icon' => 'heroicon-o-truck',
            'description' => 'Evden eve nakliyat ve parça eşya taşıma.',
            'services' => [
                'Evden eve nakliyat' => 'nakliyat tasima evden eve tasimacilik',
                'Parça eşya taşıma' => 'parca esya kamyonet tasima',
            ],
        ],
        'Tamir & Teknik Servis' => [
            'icon' => 'heroicon-o-wrench-screwdriver',
            'description' => 'Beyaz eşya, elektronik, telefon ve bilgisayar tamiri.',
            'services' => [
                'Beyaz eşya tamiri' => 'beyaz esya buzdolabi camasir makinesi bulasik makinesi firin tamir servis',
                'Elektronik tamir' => 'elektronik televizyon tv ses sistemi tamir',
                'Telefon & tablet tamiri' => 'telefon tablet ekran batarya tamir',
                'Bilgisayar tamiri' => 'bilgisayar laptop notebook format virus tamir',
                'Çilingir' => 'cilingir kilit kapi acma anahtar',
            ],
        ],
        'Otomotiv' => [
            'icon' => 'heroicon-o-wrench',
            'description' => 'Otomobil ve motosiklet bakım, tamir ve temizliği.',
            'services' => [
                'Otomobil tamir & bakım' => 'oto araba araç tamir bakim motor mekanik servis',
                'Oto elektrik' => 'oto elektrik aku mars far',
                'Kaporta & boya' => 'kaporta boya gocuk hasar',
                'Oto yıkama & detaylı temizlik' => 'oto yikama detayli temizlik pasta cila seramik kaplama',
                'Motosiklet tamiri' => 'motosiklet motor scooter tamir bakim',
                'Lastik & jant' => 'lastik jant balans rot',
            ],
        ],
        'Bilişim & Tasarım' => [
            'icon' => 'heroicon-o-computer-desktop',
            'description' => 'Web, yazılım, ağ kurulumu, tasarım ve dijital pazarlama.',
            'services' => [
                'Web geliştirme' => 'web sitesi yazilim e ticaret wordpress laravel php',
                'Mobil uygulama geliştirme' => 'mobil uygulama android ios',
                'Bilgisayar & ağ kurulumu' => 'ag network modem wifi sunucu kurulum',
                'Grafik tasarım' => 'grafik tasarim logo kartvizit afis',
                'Sosyal medya & dijital pazarlama' => 'sosyal medya reklam seo dijital pazarlama instagram',
                'Excel & veri analizi' => 'excel veri analizi rapor makro vba',
            ],
        ],
        'Özel Ders' => [
            'icon' => 'heroicon-o-academic-cap',
            'description' => 'Okul dersleri, sınav hazırlık, dil, müzik ve kodlama dersleri.',
            'services' => [
                'Matematik & fen dersi' => 'ozel ders matematik fizik kimya biyoloji',
                'Yabancı dil dersi' => 'ingilizce almanca ispanyolca dil dersi',
                'Sınav hazırlık (LGS/YKS)' => 'lgs yks tyt ayt kpss sinav hazirlik',
                'Müzik dersi' => 'muzik gitar piyano keman ders',
                'Kodlama & yazılım dersi' => 'kodlama yazilim programlama python ders',
            ],
        ],
        'Danışmanlık' => [
            'icon' => 'heroicon-o-briefcase',
            'description' => 'Hukuk, muhasebe, işletme ve psikolojik danışmanlık.',
            'services' => [
                'Hukuki danışmanlık' => 'avukat hukuk dava sozlesme',
                'Muhasebe & mali müşavirlik' => 'muhasebe mali musavir vergi beyanname sirket kurulusu',
                'İşletme danışmanlığı' => 'isletme danismanlik girisim is plani',
                'Psikolojik danışmanlık' => 'psikolog terapi psikolojik danisman',
            ],
        ],
        'Etkinlik & Fotoğraf' => [
            'icon' => 'heroicon-o-camera',
            'description' => 'Organizasyon, fotoğraf, video ve ikram hizmetleri.',
            'services' => [
                'Organizasyon & etkinlik' => 'organizasyon dugun nisan dogum gunu etkinlik',
                'Fotoğrafçı' => 'fotograf fotografci cekim dugun',
                'Video çekimi & kurgu' => 'video cekim kurgu montaj drone',
                'Catering & ikram' => 'catering yemek ikram',
            ],
        ],
        'Bahçe & Dış Mekan' => [
            'icon' => 'heroicon-o-sun',
            'description' => 'Bahçe bakımı, peyzaj ve ilaçlama.',
            'services' => [
                'Bahçe bakımı' => 'bahce bakim cim bicme budama bahcivan',
                'Peyzaj' => 'peyzaj bahce duzenleme',
                'İlaçlama & haşere kontrolü' => 'ilaclama hasere bocek fare',
            ],
        ],
        'Sağlık & Bakım' => [
            'icon' => 'heroicon-o-heart',
            'description' => 'Kişisel bakım, beslenme, spor ve evde bakım hizmetleri.',
            'services' => [
                'Kuaför & güzellik' => 'kuafor berber makyaj guzellik eve gelen',
                'Diyetisyen' => 'diyetisyen beslenme diyet',
                'Kişisel antrenör' => 'antrenor spor fitness pilates yoga',
                'Hasta & yaşlı bakımı' => 'hasta bakici yasli bakimi refakatci',
                'Çocuk bakımı' => 'bebek bakicisi cocuk bakimi dadi',
            ],
        ],
        'Evcil Hayvan' => [
            'icon' => 'heroicon-o-face-smile',
            'description' => 'Evcil hayvan bakımı, gezdirme ve eğitimi.',
            'services' => [
                'Köpek gezdirme & eğitimi' => 'kopek gezdirme egitim',
                'Evcil hayvan bakımı & pansiyon' => 'kedi kopek bakim pansiyon pet kuafor',
            ],
        ],
        'Çeviri, Yazı & Terzi' => [
            'icon' => 'heroicon-o-language',
            'description' => 'Çeviri, içerik yazarlığı ve terzilik.',
            'services' => [
                'Çeviri' => 'ceviri tercume yeminli tercuman',
                'İçerik yazarlığı & editörlük' => 'icerik yazari metin editor redaksiyon',
                'Terzi' => 'terzi tadilat paca dikis',
            ],
        ],
    ];

    public function run(): void
    {
        $categoryOrder = 0;

        foreach (self::CATALOG as $categoryName => $definition) {
            $category = Category::query()->updateOrCreate(
                ['slug' => Str::slug($categoryName, '-', 'tr')],
                [
                    'name' => $categoryName,
                    'icon' => $definition['icon'],
                    'description' => $definition['description'],
                    'sort_order' => ++$categoryOrder,
                ],
            );

            $serviceOrder = 0;

            foreach ($definition['services'] as $serviceName => $keywords) {
                Service::query()->updateOrCreate(
                    ['slug' => Str::slug($serviceName, '-', 'tr')],
                    [
                        'category_id' => $category->id,
                        'name' => $serviceName,
                        'keywords' => $keywords,
                        'sort_order' => ++$serviceOrder,
                    ],
                );
            }
        }
    }
}
