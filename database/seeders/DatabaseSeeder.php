<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@rakhawijaya.dev'],
            [
                'name' => 'M. Rakha Mughits Wijaya',
                'password' => Hash::make('Password123!'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Categories
        $categoriesData = [
            [
                'name' => 'Media & News Publishing',
                'slug' => 'media-news',
                'description' => 'Platform media digital, portal berita daerah dan nasional dengan fokus performa tinggi dan tata kelola konten redaksi.',
            ],
            [
                'name' => 'Enterprise & Management System',
                'slug' => 'enterprise-system',
                'description' => 'Sistem informasi terpadu, aplikasi manajemen operasional internal, serta portal korporasi terstruktur.',
            ],
            [
                'name' => 'Agritech & Digital Platform',
                'slug' => 'agritech-platform',
                'description' => 'Inovasi teknologi digital untuk rantai pasok agrikultur, e-katalog, dan pemberdayaan komoditas lokal.',
            ],
            [
                'name' => 'Creative & Broadcasting Media',
                'slug' => 'broadcasting-media',
                'description' => 'Ekosistem live streaming, broadcasting interaktif, dan pengelolaan multimedia penyiaran.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['slug']] = Category::firstOrCreate(['slug' => $c['slug']], $c);
        }

        // 3. Technologies
        $technologiesData = [
            ['name' => 'Laravel 11', 'slug' => 'laravel', 'category' => 'Backend', 'icon' => 'laravel'],
            ['name' => 'PHP 8.3+', 'slug' => 'php', 'category' => 'Backend', 'icon' => 'php'],
            ['name' => 'MySQL', 'slug' => 'mysql', 'category' => 'Backend', 'icon' => 'mysql'],
            ['name' => 'Tailwind CSS', 'slug' => 'tailwind-css', 'category' => 'Frontend', 'icon' => 'tailwind'],
            ['name' => 'Alpine.js', 'slug' => 'alpine-js', 'category' => 'Frontend', 'icon' => 'alpine'],
            ['name' => 'Blade Templating', 'slug' => 'blade', 'category' => 'Frontend', 'icon' => 'blade'],
            ['name' => 'JavaScript (ES6+)', 'slug' => 'javascript', 'category' => 'Frontend', 'icon' => 'js'],
            ['name' => 'Linux & Server Admin', 'slug' => 'linux-server', 'category' => 'DevOps', 'icon' => 'linux'],
            ['name' => 'Nginx Web Server', 'slug' => 'nginx', 'category' => 'DevOps', 'icon' => 'nginx'],
            ['name' => 'Git & GitHub', 'slug' => 'git-github', 'category' => 'Tools', 'icon' => 'git'],
            ['name' => 'WordPress & CMS Management', 'slug' => 'wordpress-cms', 'category' => 'Media', 'icon' => 'wordpress'],
            ['name' => 'Broadcast & Video Infrastructure', 'slug' => 'video-infrastructure', 'category' => 'Media', 'icon' => 'video'],
        ];

        $techs = [];
        foreach ($technologiesData as $t) {
            $techs[$t['slug']] = Technology::firstOrCreate(['slug' => $t['slug']], $t);
        }

        // 4. Projects (9 Projects from blueprint)
        $projectsData = [
            [
                'title' => 'BeritaBandungRaya.com',
                'slug' => 'beritabandungraya-com',
                'category_slug' => 'media-news',
                'role' => 'Web & Infrastructure Administrator',
                'short_description' => 'Portal berita digital regional Bandung Raya dengan optimasi performa tinggi, stabilitas server, dan distribusi berita breaking news.',
                'description' => 'BeritaBandungRaya.com merupakan portal informasi regional yang menyajikan berita aktual seputar peristiwa perkotaan, pemerintahan daerah, ekonomi, dan gaya hidup di wilayah Bandung Raya. Pengelolaan teknis berfokus pada ketahanan arsitektur web dalam menghadapi lonjakan trafik pembaca, optimasi sistem pengiriman konten media berita, serta administrasi alur kerja redaksi secara efisien.',
                'responsibilities' => [
                    'Pengelolaan infrastruktur teknis web dan server hosting',
                    'Administrasi sistem manajemen konten serta workflow redaksi jurnalis',
                    'Optimasi kecepatan muat halaman (LCP/CWV) dan technical troubleshooting',
                    'Pemeliharaan kontinuitas uptime serta backup sistem basis data berkala',
                ],
                'key_features' => [
                    'High-availability News Engine untuk penanganan breaking news',
                    'Mobile-first Responsive Layout untuk kemudahan pembaca smartphone',
                    'SEO Optimized Article Taxonomy & Automatic Sitemap Generation',
                    'Secure Media Uploads & Caching Delivery System',
                ],
                'website_url' => 'https://beritabandungraya.com',
                'hero_image' => 'projects/beritabandungraya.jpg',
                'featured' => true,
                'published' => true,
                'sort_order' => 1,
                'tech_slugs' => ['laravel', 'php', 'mysql', 'tailwind-css', 'linux-server', 'nginx'],
            ],
            [
                'title' => 'Ekbisindo.com',
                'slug' => 'ekbisindo-com',
                'category_slug' => 'media-news',
                'role' => 'Web Administrator & Maintenance Specialist',
                'short_description' => 'Media informasi ekonomi dan bisnis nasional yang menyajikan analisis pasar, finansial perbankan, dan perkembangan industri modern.',
                'description' => 'Ekbisindo.com dirancang sebagai media rujukan para pelaku usaha, investor, dan praktisi bisnis Indonesia. Fokus teknis melibatkan pengelolaan integritas database, pemeliharaan keamanan website dari serangan siber, optimasi index artikel ekonomi di mesin pencari Google, dan penyajian tabel/grafik data bisnis yang bersih.',
                'responsibilities' => [
                    'Pemeliharaan integritas sistem database dan struktur artikel bisnis',
                    'Implementasi protokol keamanan web dan perlindungan serangan brute-force',
                    'Monitoring uptime server dan optimasi asset digital perbankan/pasar',
                ],
                'key_features' => [
                    'Kategorisasi Berita Finansial & Industri Terstruktur',
                    'Tipografi Profesional Ramah Pembaca Berita Panjang',
                    'Automated Database Backup & Caching Akurat',
                ],
                'website_url' => 'https://ekbisindo.com',
                'hero_image' => 'projects/ekbisindo.jpg',
                'featured' => true,
                'published' => true,
                'sort_order' => 2,
                'tech_slugs' => ['php', 'mysql', 'linux-server', 'git-github'],
            ],
            [
                'title' => 'JurnalIndonesiaUpdate.com',
                'slug' => 'jurnalindonesiaupdate-com',
                'category_slug' => 'media-news',
                'role' => 'Web Systems Specialist',
                'short_description' => 'Saluran media berita nasional yang menghadirkan update isu strategis, regulasi hukum, dan kebijakan publik Indonesia secara transparan.',
                'description' => 'Platform berita berskala nasional dengan ritme publikasi yang dinamis. Mengakomodasi kebutuhan ruang redaksi dalam mendistribusikan laporan mendalam, investigasi, dan rangkuman topik terhangat dengan navigasi yang responsif dan waktu muat instan di semua jenis perangkat.',
                'responsibilities' => [
                    'Technical troubleshooting dan pemeliharaan performa sistem web',
                    'Monitoring kapasitas server dan pengelolaan log aktivitas redaksi',
                    'Dukungan konfigurasi modul redaksi dan optimasi metadata berita',
                ],
                'key_features' => [
                    'Responsive Editorial Layout untuk artikel investigasi mendalam',
                    'Pencarian Arsip Berita Cepat & Navigasi Kategori Spesifik',
                    'Lightweight Asset Delivery untuk pembaca dengan koneksi terbatas',
                ],
                'website_url' => 'https://jurnalindonesiaupdate.com',
                'hero_image' => 'projects/jurnalindonesiaupdate.jpg',
                'featured' => false,
                'published' => true,
                'sort_order' => 3,
                'tech_slugs' => ['php', 'wordpress-cms', 'linux-server', 'nginx'],
            ],
            [
                'title' => 'LiputanBandung.com',
                'slug' => 'liputanbandung-com',
                'category_slug' => 'media-news',
                'role' => 'Web Operations & Content Delivery',
                'short_description' => 'Media peliputan gaya hidup metropolitan Bandung, pariwisata, seni budaya, dan kreativitas anak muda dengan galeri visual kaya.',
                'description' => 'Portal berita lifestyle dan dinamika kota Bandung yang mengutamakan sajian visual artistik, galeri foto liputan, serta kemudahan akses pembaca generasi digital. Sistem dioptimalkan untuk pengunggahan aset foto beresolusi tinggi tanpa membebani performa browser.',
                'responsibilities' => [
                    'Manajemen aset visual fotografi dan integrasi galeri liputan',
                    'Optimasi cache sistem, kompresi gambar WebP, dan lazy loading',
                    'Pembaruan rutin modul sistem dan audit keamanan berkala',
                ],
                'key_features' => [
                    'Photo Gallery & Rich Media Showcase Layout',
                    'Optimized Image Delivery dengan teknologi lazy loading',
                    'Integrasi tautan media sosial dan sharing multi-platform',
                ],
                'website_url' => 'https://liputanbandung.com',
                'hero_image' => 'projects/liputanbandung.jpg',
                'featured' => false,
                'published' => true,
                'sort_order' => 4,
                'tech_slugs' => ['php', 'javascript', 'mysql', 'linux-server'],
            ],
            [
                'title' => 'DestinasiBandung.co.id',
                'slug' => 'destinasibandung-co-id',
                'category_slug' => 'media-news',
                'role' => 'Web Platform Administrator',
                'short_description' => 'Panduan komprehensif destinasi wisata, kuliner legendaris, rekomendasi hotel, dan hiburan keluarga terfavorit di Jawa Barat.',
                'description' => 'Situs rujukan utama pariwisata Jawa Barat yang menyediakan direktori tempat rekreasi, review hotel berbintang, kafe estetik, serta agenda festival kota. Memudahkan wisatawan dalam menemukan rekomendasi perjalanan terbaik dengan visual interaktif.',
                'responsibilities' => [
                    'Pemeliharaan arsitektur direktori pariwisata dan sistem pencarian',
                    'Monitoring performa server dan response time saat akhir pekan/libur panjang',
                    'Pengaturan skema caching konten direktori favorit',
                ],
                'key_features' => [
                    'Direktori Wisata & Kuliner Interaktif Berdasarkan Wilayah',
                    'Sistem Rekomendasi Destinasi dan Tempat Menginap Populer',
                    'Desain Visual Menarik dengan Navigasi Cepat',
                ],
                'website_url' => 'https://destinasibandung.co.id',
                'hero_image' => 'projects/destinasibandung.jpg',
                'featured' => true,
                'published' => true,
                'sort_order' => 5,
                'tech_slugs' => ['php', 'mysql', 'javascript', 'linux-server'],
            ],
            [
                'title' => 'Inspira.tv',
                'slug' => 'inspira-tv',
                'category_slug' => 'broadcasting-media',
                'role' => 'Multimedia & Streaming Infrastructure',
                'short_description' => 'Ekosistem penyiaran digital dan televisi interaktif yang memadukan live streaming siaran dengan perpustakaan Video on Demand (VOD).',
                'description' => 'Platform penyiaran digital Inspira TV yang mengintegrasikan streaming siaran langsung bersama arsip program inspiratif, dokumenter, dan edukatif. Pengelolaan berfokus pada keandalan jalur streaming, kompatibilitas pemutar video lintas perangkat, dan manajemen distribusi konten siaran.',
                'responsibilities' => [
                    'Pengelolaan infrastruktur streaming dan distribusi video online',
                    'Dukungan operasional broadcast digital dan pemeliharaan portal web',
                    'Integrasi player video interaktif lintas platform desktop dan mobile',
                ],
                'key_features' => [
                    'Low-Latency Live Streaming Player Integration',
                    'Katalog Video on Demand (VOD) Terstruktur Berdasarkan Program',
                    'Player Adaptif Ramah Koneksi Seluler Rendah',
                ],
                'website_url' => 'https://inspira.tv',
                'hero_image' => 'projects/inspira.jpg',
                'featured' => true,
                'published' => true,
                'sort_order' => 6,
                'tech_slugs' => ['video-infrastructure', 'php', 'javascript', 'linux-server', 'nginx'],
            ],
            [
                'title' => 'Sentragaruda.id',
                'slug' => 'sentragaruda-id',
                'category_slug' => 'enterprise-system',
                'role' => 'Full-Stack Developer & System Maintainer',
                'short_description' => 'Profil korporat modern dan portal layanan resmi Sentra Garuda untuk representasi bisnis, kredibilitas, dan kemitraan strategis.',
                'description' => 'Website korporasi Sentra Garuda yang dirancang dengan estetika modern, minimalis, dan profesional. Menyajikan informasi lini layanan terpadu perusahaan, profil manajemen, serta formulir kemitraan bisnis dengan keamanan tinggi.',
                'responsibilities' => [
                    'Perancangan struktur halaman dan arsitektur tata kelola informasi layanan',
                    'Implementasi antarmuka responsif modern (UI/UX) berbasis komponen modular',
                    'Pengamanan server web, konfigurasi SSL/TLS, dan manajemen DNS domain',
                ],
                'key_features' => [
                    'Corporate Identity & Premium Clean Interface',
                    'Katalog Layanan Interaktif & Formulir Permohonan Kemitraan',
                    'Optimasi Waktu Muat Tinggi & Keamanan Kelas Enterprise',
                ],
                'website_url' => 'https://sentragaruda.id',
                'hero_image' => 'projects/sentragaruda.jpg',
                'featured' => true,
                'published' => true,
                'sort_order' => 7,
                'tech_slugs' => ['laravel', 'tailwind-css', 'php', 'mysql', 'git-github'],
            ],
            [
                'title' => 'Petikhasil.id',
                'slug' => 'petikhasil-id',
                'category_slug' => 'agritech-platform',
                'role' => 'Full-Stack Web Developer',
                'short_description' => 'Platform agritech digital yang memberdayakan hasil tani lokal untuk terhubung langsung dengan pasar modern dan konsumen bisnis.',
                'description' => 'Inisiatif platform digital agrikultur untuk memotong disparitas rantai pasok dan memperkenalkan komoditas pertanian unggulan. Dilengkapi katalog produk segar, informasi asal petani, dan alur permohonan suplai hasil panen langsung dari kebun.',
                'responsibilities' => [
                    'Pengembangan modul katalog produk agrikultur dan filter kategori komoditas',
                    'Penyusunan skema basis data relasional untuk komoditas dan mitra petani',
                    'Penerapan antarmuka interaktif responsif ramah pengguna (UI/UX)',
                ],
                'key_features' => [
                    'Katalog Komoditas Pertanian Segar dari Petani Lokal',
                    'Sistem Filter Kategori Sayur, Buah, dan Olahan Pangan',
                    'Alur Pemesanan & Permohonan Kerjasama Pasokan Efisien',
                ],
                'website_url' => 'https://petikhasil.id',
                'hero_image' => 'projects/petikhasil.jpg',
                'featured' => true,
                'published' => true,
                'sort_order' => 8,
                'tech_slugs' => ['laravel', 'tailwind-css', 'alpine-js', 'mysql', 'php'],
            ],
            [
                'title' => 'System-Sentragaruda.id',
                'slug' => 'system-sentragaruda-id',
                'category_slug' => 'enterprise-system',
                'role' => 'Full-Stack Developer & System Administrator',
                'short_description' => 'Aplikasi web enterprise internal dan dashboard operasional terintegrasi untuk manajemen data, alur kerja, dan kontrol sistem Sentra Garuda.',
                'description' => 'Aplikasi enterprise berbasis web untuk kebutuhan internal operasional Sentra Garuda. Menyediakan dashboard pemantauan aktivitas, sistem otorisasi multi-role (RBAC), pelacakan transaksi operasional harian, dan audit logging yang ketat.',
                'responsibilities' => [
                    'Pengembangan modul sistem manajemen internal dan transaksi basis data',
                    'Penerapan sistem otentikasi aman dan kontrol akses berbasis peran (RBAC)',
                    'Pemantauan integritas data, audit trail, serta logging aktivitas berkala',
                ],
                'key_features' => [
                    'Role-Based Access Control (RBAC) & Secure Session Management',
                    'Dashboard Visual Monitoring Operasional & Metrik Kinerja',
                    'Export Data Laporan, Log Audit Aktivitas, dan Otomasi Workflow',
                ],
                'website_url' => 'https://system.sentragaruda.id',
                'hero_image' => 'projects/system-sentragaruda.png',
                'featured' => true,
                'published' => true,
                'sort_order' => 9,
                'tech_slugs' => ['laravel', 'php', 'mysql', 'alpine-js', 'tailwind-css', 'linux-server'],
            ],
        ];

        foreach ($projectsData as $pData) {
            $cat = $categories[$pData['category_slug']] ?? null;
            if (!$cat) continue;

            $techSlugs = $pData['tech_slugs'];
            unset($pData['category_slug'], $pData['tech_slugs']);

            $pData['category_id'] = $cat->id;

            $project = Project::updateOrCreate(['slug' => $pData['slug']], $pData);

            $attachIds = [];
            foreach ($techSlugs as $ts) {
                if (isset($techs[$ts])) {
                    $attachIds[] = $techs[$ts]->id;
                }
            }
            $project->technologies()->sync($attachIds);
        }

        // 5. Experiences (fakta CV)
        $experiencesData = [
            [
                'company' => 'Berita Bandung Raya',
                'position' => 'Web Management & Infrastructure Administrator',
                'location' => 'Bandung, Jawa Barat',
                'start_date' => 'Desember 2024',
                'end_date' => 'April 2026',
                'is_current' => false,
                'description' => 'Mengelola platform website media, pemeliharaan infrastruktur teknis server, administrasi alur publikasi redaksi, serta penanganan kendala teknis (troubleshooting) guna menjamin ketersediaan berita tanpa hambatan.',
                'sort_order' => 1,
            ],
            [
                'company' => 'Inspira TV',
                'position' => 'Multimedia & System Infrastructure Specialist',
                'location' => 'Bandung, Jawa Barat',
                'start_date' => 'Mei 2026',
                'end_date' => 'Agustus 2026',
                'is_current' => false,
                'description' => 'Mengelola infrastruktur teknis penyiaran multimedia, kestabilan jaringan streaming siaran langsung pada platform web, pemeliharaan server pendukung, serta manajemen konten digital interaktif.',
                'sort_order' => 2,
            ],
        ];

        foreach ($experiencesData as $exp) {
            Experience::firstOrCreate([
                'company' => $exp['company'],
                'position' => $exp['position']
            ], $exp);
        }

        // 6. Education (fakta CV)
        Education::firstOrCreate(
            ['institution' => 'STMIK Mardira Indonesia'],
            [
                'program' => 'S1 Teknik Informatika',
                'start_year' => '2023',
                'end_year' => null,
                'is_current' => true,
                'description' => 'Menempuh studi Teknik Informatika dengan pendalaman komprehensif pada Manajemen Sistem Informasi, Administrasi Jaringan Komputer, dan Pengembangan Rekayasa Perangkat Lunak Web.',
            ]
        );

        // 7. Certificates (seperti blueprint)
        $certs = [
            [
                'title' => 'Full-Stack Web Development & Modern Frameworks',
                'issuer' => 'Professional IT Certification Platform',
                'issued_at' => '2025',
                'credential_url' => 'https://credential.example.com/rakha-fullstack',
            ],
            [
                'title' => 'Linux Server Administration & Cloud Infrastructure',
                'issuer' => 'IT Infrastructure Academy',
                'issued_at' => '2025',
                'credential_url' => 'https://credential.example.com/rakha-linux-infra',
            ],
        ];

        foreach ($certs as $cert) {
            Certificate::firstOrCreate(['title' => $cert['title']], $cert);
        }
    }
}
