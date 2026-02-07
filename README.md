# 🏥 Sistem Manajemen Poliklinik

> **Technical Test - Digital Kreasi Muslim (DKM)**  
> Sistem manajemen poliklinik lengkap dengan CodeIgniter 4

[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-red.svg)](https://codeigniter.com/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue.svg)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange.svg)](https://www.mysql.com/)

---

## 📋 Deskripsi

Sistem ini mendemonstrasikan:
- ✅ Database Design & Relational Database
- ✅ CRUD Operations Complete
- ✅ Complex SQL JOIN Queries
- ✅ REST API with Filters
- ✅ PHP & JavaScript Algorithms
- ✅ Modern UI/UX

---

## 🚀 Quick Start (5 Menit)

### Option 1: Automatic Setup (Recommended)

#### Windows

```bash
setup.bat
```

#### Linux/Mac

```bash
chmod +x setup.sh
./setup.sh
```

### Option 2: Manual Setup

```bash
# 1. Buat database
CREATE DATABASE dev_paperless_hospital;

# 2. Copy environment file
cp env.example .env
# Edit .env dan set database credentials

# 3. Install dependencies
composer install

# 4. Run migrations
php spark migrate

# 5. Seed sample data
php spark db:seed PoliklinikSeeder

# 6. Start server
php spark serve

# 7. Open browser
http://localhost:8080
```

---

## 📦 Requirements

- **PHP** >= 7.4
- **MySQL/MariaDB** >= 5.7
- **Composer**
- **Web Browser**

---

## 🎯 Fitur Utama

### 1. Dashboard

- Overview statistik
- Chart pasien per dokter
- Registrasi terakhir

### 2. Master Data

- **Pasien** - CRUD complete
- **Poli** - CRUD complete
- **Dokter** - CRUD complete dengan relasi

### 3. Transaksi

- **Registrasi** - Auto-generate nomor antrian (001-999)
- **Pemeriksaan** - Data pemeriksaan lengkap

### 4. Laporan & Statistik

- **Filter Multi-Parameter**:
  - Range tanggal
  - Nama pasien
  - Nama dokter
- **Statistik Per Dokter** dengan GROUP BY

### 5. REST API
```
GET    /api/pasien                        # All data with JOIN
GET    /api/pasien?filters                # Filtered data
GET    /api/pasien/statistik-dokter       # Doctor statistics
POST   /api/pasien                        # Create
PUT    /api/pasien/{id}                   # Update
DELETE /api/pasien/{id}                   # Delete
```

### 6. Test Algoritma
- **PHP**: Hitung patung, Hasil terbesar pasangan
- **JavaScript**: Factorial, Konversi tahun ke abad

---

## 📁 Struktur Database

```
dev_paperless_hospital
├── pasien (PK: no_rekam_medis)
├── poli (PK: id_poli)
├── dokter (PK: kd_dokter, FK: id_poli)
├── registrasi_pasien (FK: no_rekam_medis, id_poli_tujuan)
└── periksa_pasien (FK: no_rekam_medis, kd_dokter)
```

---

## 🧪 Testing API dengan Postman

1. Import file: `POSTMAN_API_COLLECTION.json`
2. Set variable `base_url`: `http://localhost:8080`
3. Test endpoints:

```bash
# Get all data
GET /api/pasien

# Filter by date
GET /api/pasien?tgl_dari=2024-01-01&tgl_sampai=2024-12-31

# Filter by patient name
GET /api/pasien?nama_pasien=iwan

# Filter by doctor name  
GET /api/pasien?nama_dokter=sarah

# Get statistics
GET /api/pasien/statistik-dokter
```

---

## 📊 Sample Data

Setelah seeding, akan ada:
- 5 Poli (Gigi, Umum, Anak, Mata, THT)
- 5 Pasien
- 5 Dokter (D001-D005)
- 6 Registrasi
- 8 Data Pemeriksaan

---

## 🐛 Troubleshooting

### Error: "Undefined array key 'NIK'"

**Quick Fix:**
```bash
php spark migrate:refresh
php spark db:seed PoliklinikSeeder
php spark serve
```

Baca **TROUBLESHOOTING.md** untuk solusi lengkap.

### Error: "Database connection failed"

1. Check MySQL service running
2. Verify credentials di `.env`:
```env
database.default.hostname = localhost
database.default.database = dev_paperless_hospital
database.default.username = root
database.default.password = 
database.default.port = 3306
```

---

## 📁 Database Schema Detail

### Tabel-tabel

#### 1. pasien - Data pasien

- `no_rekam_medis` (PK)
- `nama_pasien`
- `NIK`

#### 2. poli - Data poliklinik

- `id_poli` (PK, auto increment)
- `nm_poli`

#### 3. dokter - Data dokter

- `kd_dokter` (PK)
- `nm_dokter`
- `id_poli` (FK → poli)

#### 4. registrasi_pasien - Data registrasi pasien

- `id` (PK, auto increment)
- `no_rekam_medis` (FK → pasien)
- `no_registrasi` (nomor antrian 001-999)
- `id_poli_tujuan` (FK → poli)
- `tgl_registrasi`

#### 5. periksa_pasien - Data pemeriksaan pasien

- `id` (PK, auto increment)
- `no_rekam_medis` (FK → pasien)
- `kd_dokter` (FK → dokter)
- `ket_diagnosa`

---

## 🛠️ Tech Stack

- **Backend**: CodeIgniter 4.7
- **Database**: MySQL/MariaDB
- **Frontend**: Bootstrap 5, Font Awesome
- **API**: RESTful JSON
- **JavaScript**: Vanilla JS

---

## 📝 Technical Highlights

### Query JOIN Kompleks
```php
// PeriksaPasienModel::getAllPasienData()
SELECT p.*, r.*, po.nm_poli, d.nm_dokter, pr.ket_diagnosa
FROM pasien p
LEFT JOIN registrasi_pasien r ON p.no_rekam_medis = r.no_rekam_medis
LEFT JOIN poli po ON r.id_poli_tujuan = po.id_poli
LEFT JOIN periksa_pasien pr ON p.no_rekam_medis = pr.no_rekam_medis
LEFT JOIN dokter d ON pr.kd_dokter = d.kd_dokter
WHERE ...
```

### Auto-Generate Nomor Antrian
```php
// RegistrasiPasienModel::generateNoRegistrasi()
// Format: 001-999 per hari per poli
$lastNo = $this->where('tgl_registrasi', $tgl)
               ->where('id_poli_tujuan', $poli)
               ->orderBy('no_registrasi', 'DESC')
               ->first();
return str_pad($nextNo, 3, '0', STR_PAD_LEFT);
```

---

## 📄 License

This project is for technical test purposes.

---

## 👨‍💻 Developer

Created for **Digital Kreasi Muslim (DKM)** Technical Test

---

## 🎯 Status

✅ **READY FOR DEMO**

---

**Good luck with your interview! 🚀**
