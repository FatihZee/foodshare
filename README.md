<img src="https://capsule-render.vercel.app/api?type=waving&color=0:1c5d74,100:0d1e25&height=160&text=Welcome%20to%20FoodShare&fontSize=45&fontColor=F5F5F5&fontAlignY=45&animation=twinkling&desc=Reducing%20Food%20Waste%20in%20Campus%20Ecosystem&descSize=25&descAlignY=80&section=header" />

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/PHP-8.3-blue)](https://www.php.net/releases/8.3/)
[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-red)](https://laravel.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-orange)](https://www.mysql.com/)

**FoodShare** adalah platform berbasis web yang dirancang khusus untuk mengurangi pemborosan makanan di lingkungan kampus. Dengan menghubungkan kantin, individu, atau penyelenggara acara kampus sebagai *donatur* dengan mahasiswa yang membutuhkan makanan, FoodShare menciptakan ekosistem berbagi yang efisien, inklusif, dan berkelanjutan.

## 📖 Daftar Isi

- [Latar Belakang](#-latar-belakang)
- [Tujuan Proyek](#-tujuan-proyek)
- [Fitur Utama](#-fitur-utama)
- [Teknologi yang Digunakan](#️-teknologi-yang-digunakan)
- [Arsitektur Sistem](#-arsitektur-sistem)
- [Roles & Hak Akses](#-roles--hak-akses)
- [Alur Kerja Sistem](#-alur-kerja-sistem)
- [Instalasi dan Setup](#-instalasi-dan-setup)
- [Konfigurasi Environment](#-konfigurasi-environment)
- [Database Schema](#-database-schema)
- [API Documentation](#-api-documentation)
- [Testing](#-testing)
- [Deployment](#-deployment)
- [Timeline Pengembangan](#-timeline-pengembangan)
- [Tim Pengembang](#-tim-pengembang)
- [Kontribusi](#-kontribusi)
- [Lisensi](#-lisensi)
- [FAQ](#-faq)

## 🌍 Latar Belakang

### Masalah Global Food Waste
Menurut laporan FAO (Food and Agriculture Organization), sekitar **30-40% makanan di dunia terbuang** setiap tahunnya. Di Indonesia, pemborosan makanan mencapai **23-48 kg per kapita per tahun**. Sementara itu, banyak mahasiswa mengalami kesulitan finansial dan tidak mampu membeli makanan yang layak setiap harinya.

### Kondisi di Lingkungan Kampus
Di lingkungan kampus, berbagai sumber pemborosan makanan sering terjadi:
- **Kantin kampus** yang memiliki makanan berlebih di akhir hari
- **Acara-acara kampus** (seminar, workshop, rapat) yang menyisakan makanan
- **Mahasiswa atau dosen** yang membeli makanan berlebihan
- **Katering organisasi** yang overestimate jumlah peserta

### Dampak Negatif
Pemborosan makanan ini berdampak pada:
- **Lingkungan**: Emisi gas rumah kaca dari pembusukan makanan
- **Ekonomi**: Kerugian finansial bagi penyedia makanan
- **Sosial**: Ketimpangan akses terhadap makanan berkualitas

**FoodShare hadir sebagai solusi digital** untuk menjembatani kesenjangan ini dengan menciptakan platform yang menghubungkan surplus makanan dengan mahasiswa yang membutuhkan.

## 🎯 Tujuan Proyek

### Tujuan Utama
1. **Mengurangi Food Waste**: Mengurangi jumlah makanan terbuang di lingkungan kampus hingga 70%
2. **Meningkatkan Food Security**: Memastikan mahasiswa mendapat akses makanan berkualitas
3. **Membangun Komunitas Peduli**: Menciptakan kultur berbagi di lingkungan kampus
4. **Edukasi Berkelanjutan**: Meningkatkan kesadaran tentang pentingnya mengurangi food waste

### Tujuan Spesifik
- Menyalurkan minimal **porsi makanan** kepada mahasiswa
- Melibatkan minimal **donatur aktif** (kantin, UKM, individu)
- Mencapai **response time < 30 menit** untuk klaim donasi makanan
- Membangun database **artikel edukasi** tentang ketahanan pangan
- Mendukung pencapaian **SDGs Goal 2: Zero Hunger** dan **Goal 12: Responsible Consumption**

## 🚀 Fitur Utama

### 1. 📦 Manajemen Donasi Makanan
- **CRUD Donasi Lengkap**: Donatur dapat menambah, mengedit, melihat, dan menghapus donasi
- **Kategori Makanan**: Klasifikasi berdasarkan jenis (makanan berat, snack, minuman, buah)
- **Status Tracking**: Real-time status (Tersedia, Diklaim, Diambil, Expired)
- **Estimasi Porsi**: Informasi jumlah porsi yang tersedia
- **Expired Time**: Sistem otomatis menandai makanan yang sudah kadaluarsa

### 2. 🎯 Sistem Klaim Cerdas
- **Quick Claim**: Mahasiswa dapat mengklaim makanan dengan satu klik
- **Queue System**: Sistem antrian jika banyak yang ingin mengklaim
- **Instant Notification**: Notifikasi WhatsApp langsung saat berhasil mengklaim

### 3. 📱 Notifikasi Multi-Channel
- **WhatsApp Integration**: Notifikasi real-time via WhatsApp API Fonnte
- **In-App Notification**: Push notification dalam aplikasi

### 4. 🚨 Food Rescue System
- **Auto-Trigger**: Sistem otomatis mengaktifkan rescue jika makanan tidak diklaim dalam 30 menit
- **Food Rescuer Network**: Jaringan sukarelawan yang siap mengambil makanan
- **Emergency Distribution**: Distribusi darurat ke tempat-tempat yang membutuhkan

### 5. 👤 Anonymous Mode
- **Guest Access**: Donatur dan penerima dapat berpartisipasi tanpa registrasi

### 6. 📊 Dashboard Role-Based
#### Admin Dashboard
- **User Management**: Kelola semua pengguna dan role mereka
- **Content Moderation**: Validasi donasi dan artikel yang disubmit
- **System Settings**: Konfigurasi sistem dan parameter aplikasi

#### Donatur Dashboard
- **Donation History**: Riwayat lengkap semua donasi yang pernah dibuat
- **Performance Metrics**: Statistik tingkat klaim dan feedback
- **Quick Donation**: Fitur donation cepat untuk donatur reguler

#### Penerima Dashboard
- **Available Food**: Daftar makanan yang tersedia untuk diklaim
- **Claim History**: Riwayat makanan yang pernah diklaim
- **Wishlist**: Daftar makanan yang diinginkan
- **Review System**: Memberikan review dan rating untuk donasi

### 7. 📚 Artikel Edukasi & Community
- **Educational Content**: Artikel tentang food waste, nutrition, dan sustainability
- **Success Stories**: Showcase dampak positif dari aktivitas berbagi
- **Seasonal Campaigns**: Kampanye khusus pada momen tertentu (Ramadan, dll)

### 8. 🎁 Wishlist & Request System
- **Matching Algorithm**: Sistem yang mencocokkan donasi dengan wishlist

### 9. 📈 Analytics & Reporting
- **Real-time Dashboard**: Dashboard real-time untuk monitoring aktivitas

## 🛠️ Teknologi yang Digunakan

### Backend Technologies
| Komponen | Teknologi | Versi | Deskripsi |
|----------|-----------|-------|-----------|
| **Web Framework** | Laravel | 12.x | Framework PHP modern dengan arsitektur MVC |
| **Database** | MySQL | 8.0+ | Relational database untuk data utama |
| **Cache** | Redis | 7.0+ | In-memory cache untuk performa optimal |
| **Queue** | Laravel Queue | - | Background job processing |
| **File Storage** | Laravel Storage | - | File upload dan management |

### Frontend Technologies
| Komponen | Teknologi | Versi | Deskripsi |
|----------|-----------|-------|-----------|
| **CSS Framework** | Bootstrap | 3.x | Utility-first CSS framework |
| **Template Engine** | Blade | - | Laravel templating engine |
| **JavaScript** | Normal | 3.x | Lightweight reactive framework |
| **Icons** | Font Awesome | 2.x | Beautiful hand-crafted SVG icons |
| **Charts** | Chart.js | 4.x | Interactive charts dan graphs |

### Integration & Services
| Service | Provider | Purpose |
|---------|----------|---------|
| **WhatsApp API** | Fonnte | Notifikasi dan authentication |
| **Maps** | Google Maps API | Location services |

### Development Tools
| Tool | Purpose |
|------|---------|
| **Composer** | PHP dependency management |
| **PHPUnit** | Unit testing framework |
| **Laravel Dusk** | Browser testing |
| **Prettier** | Code style fixing |

## 📊 Arsitektur Sistem

### 1. Use Case Diagram
```
                           ┌────────────────────────┐
                           │        <<System>>      │
                           │       FoodShare App    │
                           └────────────────────────┘
                                      ▲
        ┌─────────────────────────────┼────────────────────────────┐
        │                             │                            │
┌─────────────┐               ┌──────────────┐              ┌──────────────┐
│    Admin    │               │   Donatur    │              │  Mahasiswa   │
└─────────────┘               └──────────────┘              └──────────────┘
        │                             │                            │
        │                             │                            │
        ▼                             ▼                            ▼
┌────────────────────┐      ┌────────────────────┐       ┌────────────────────┐
│ Kelola Pengguna     │     │ Tambah Donasi       │       │ Lihat Donasi       │
└────────────────────┘      └────────────────────┘       └────────────────────┘
        │                             │                            │
        ▼                             ▼                            ▼
┌────────────────────┐      ┌────────────────────┐       ┌────────────────────┐
│ Kelola Kategori     │     │ Edit / Hapus Donasi │       │ Klaim Donasi       │
└────────────────────┘      └────────────────────┘       └────────────────────┘
        │                             │                            │
        ▼                             ▼                            ▼
┌────────────────────┐      ┌────────────────────┐       ┌────────────────────┐
│ Validasi Artikel    │     │ Tulis Artikel       │       │ Beri Ulasan/Rating │
└────────────────────┘      └────────────────────┘       └────────────────────┘
        │                                                     │
        ▼                                                     ▼
┌────────────────────┐                                ┌────────────────────┐
│ Hapus Ulasan/Rating│                                │ Kelola Wishlist     │
└────────────────────┘                                └────────────────────┘

```

## 🧩 Roles & Hak Akses

### 1. 👨‍💼 Admin (Super User)
#### Hak Akses:
- ✅ **Full System Access**: Akses ke seluruh fitur aplikasi
- ✅ **User Management**: CRUD semua pengguna dan role
- ✅ **Content Moderation**: Approve/reject donasi dan artikel
- ✅ **System Configuration**: Mengatur parameter sistem
- ✅ **Analytics Access**: Melihat semua laporan dan statistik
- ✅ **Database Management**: Backup dan maintenance database

#### Fitur Khusus:
- Dashboard administrator lengkap
- Sistem notifikasi untuk aktivitas mencurigakan
- Tools untuk moderasi konten
- Export data untuk reporting
- Sistem audit trail

### 2. 🍽️ Donatur (Kantin/Individu/UKM)
#### Hak Akses:
- ✅ **Donation Management**: CRUD donasi makanan mereka sendiri
- ✅ **Category Management**: Mengelola kategori makanan
- ✅ **Article Publishing**: Menulis artikel edukasi (perlu approval admin)
- ✅ **Analytics**: Melihat statistik donasi mereka
- ✅ **Profile Management**: Update profil dan informasi kontak

#### Pembatasan:
- ❌ Tidak bisa mengakses user management
- ❌ Tidak bisa mengubah sistem settings

#### Sub-roles:
- **Kantin**: Donatur resmi kampus dengan fitur tambahan
- **Individual**: Mahasiswa/dosen yang sesekali berdonasi
- **Organization**: UKM atau organisasi kampus

### 3. 🎓 Mahasiswa/User (Penerima)
#### Hak Akses:
- ✅ **Browse Donations**: Melihat semua donasi yang tersedia
- ✅ **Claim Food**: Mengklaim makanan yang dibutuhkan
- ✅ **Wishlist Management**: Mengelola wishlist makanan
- ✅ **Review System**: Memberikan rating dan review
- ✅ **History Access**: Melihat riwayat klaim mereka

#### Pembatasan:
- ❌ Tidak bisa membuat donasi (kecuali upgrade ke donatur)
- ❌ Tidak bisa mengakses data pengguna lain
- ❌ Tidak bisa melihat analytics global

#### Fitur Khusus:
- Quick claim dengan satu tap
- Notifikasi personal untuk makanan sesuai wishlist
- Point system untuk user aktif
- Priority access berdasarkan kebutuhan

### 4. 🚨 Food Rescuer (Special Role)
#### Hak Akses:
- ✅ **Rescue Access**: Akses ke makanan yang tidak diklaim
- ✅ **Emergency Distribution**: Distribusi darurat
- ✅ **Rescue History**: Riwayat aktivitas rescue

#### Tanggung Jawab:
- Mengambil makanan yang tidak diklaim dalam 30 menit
- Mendistribusikan ke tempat-tempat yang membutuhkan
- Melaporkan kondisi makanan yang direscue
- Koordinasi dengan admin untuk improvement sistem

### 5. 👤 Anonymous User (Guest)
#### Hak Akses Terbatas:
- ✅ **Browse Limited**: Melihat donasi
- ✅ **Quick Claim**: Klaim dengan download PDF
- ✅ **Article Access**: Membaca artikel edukasi

#### Pembatasan:
- ❌ Tidak ada history
- ❌ Tidak ada wishlist
- ❌ Tidak ada review system
- ❌ Limited notifications

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:4daec8,100:091519&height=100&section=footer" />