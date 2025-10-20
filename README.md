# eBook Management System

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2+-blue.svg" alt="PHP Version">
  <img src="https://img.shields.io/badge/Laravel-12.0+-red.svg" alt="Laravel Version">
  <img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License">
  <img src="https://img.shields.io/badge/Status-Production-orange.svg" alt="Status">
</p>

## 📋 Deskripsi Proyek

**Full Stack Dev Challenge** - Sistem manajemen eBook pembelajaran yang dibuat untuk **PT Kreasi Bintang Edukasi**. Aplikasi web ini memungkinkan pengguna untuk mengelola daftar eBook dengan fitur keamanan PDF yang ketat sesuai dengan persyaratan challenge.

### 🎯 Fitur Utama

- **🔐 Sistem Autentikasi Lengkap**: Login & Register dengan manajemen session yang proper
- **📚 Manajemen eBook**: Dashboard dengan tabel daftar eBook (No, Nama eBook, Actions)
- **📖 PDF Viewer Terintegrasi**: PDF terbuka di tab yang sama (tidak membuka tab baru)
- **🔒 Keamanan PDF Tingkat Lanjut**:
  - PDF tidak dapat didownload
  - Teks PDF tidak dapat dicopy
  - Deteksi dan warning saat user mencoba berpindah tab
- **🎨 UI Responsif**: Menggunakan Tailwind CSS untuk tampilan modern

## 🚀 Instalasi & Setup

### Prasyarat

- **PHP 8.2** atau lebih tinggi
- **Composer** untuk manajemen dependensi PHP
- **Node.js** dan **npm** untuk assets
- **MySQL** atau database server lainnya
- **Git** untuk version control

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd skill-test-kbe
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Setup Environment File**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**
   Edit file `.env` dan sesuaikan konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_username
   DB_PASSWORD=your_database_password
   ```

5. **Jalankan Migration**
   ```bash
   php artisan migrate
   ```

6. **Install Node Dependencies & Build Assets**
   ```bash
   npm install
   npm run build
   ```

7. **Seed Database (Opsional)**
   ```bash
   php artisan db:seed
   ```

## 🎯 Cara Menjalankan

### Development Mode
```bash
php artisan serve
```

Akses aplikasi di browser: `http://localhost:8000`

### Production Mode
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## 📖 Penggunaan

### 1. Registrasi & Login
- Akses halaman utama akan redirect ke login
- Buat akun baru atau login dengan akun existing
- Setelah berhasil login, akan diarahkan ke dashboard

### 2. Dashboard eBook
- Menampilkan tabel daftar eBook dengan kolom:
  - **No**: Nomor urut
  - **Nama eBook**: Judul eBook
  - **Action**: Tombol untuk view dan delete

### 3. PDF Viewer dengan Keamanan
- Klik tombol "Lihat" untuk membuka PDF
- PDF terbuka di tab yang sama
- Fitur keamanan aktif:
  - Tidak dapat download PDF
  - Tidak dapat copy teks
  - Warning muncul jika mencoba pindah tab

### 4. Manajemen eBook
- **Tambah eBook**: Upload file PDF baru
- **Hapus eBook**: Hapus eBook dari sistem
- **Lihat eBook**: Buka PDF dengan fitur keamanan

## 🛠️ Tech Stack

- **Backend**: Laravel 12.0+ (PHP 8.2+)
- **Frontend**: Blade Templates + Tailwind CSS
- **Database**: MySQL / SQLite
- **PDF Processing**: PDF.js dengan konfigurasi keamanan
- **Authentication**: Laravel Session-based Auth
- **Development Tools**: Vite, Composer, npm

## 📁 Struktur Project

```
skill-test-kbe/
├── app/                    # Application code
│   ├── Http/Controllers/   # Controllers (Auth, Ebook, Pdf)
│   └── Models/            # Eloquent models
├── database/              # Migrations & seeders
├── public/                # Public assets
├── resources/             # Views & frontend assets
├── routes/                # Route definitions
└── storage/               # File storage
```

## 🔧 Konfigurasi

### Environment Variables
File `.env` berisi konfigurasi penting:
- Database credentials
- Application key
- Session settings
- Mail configuration (jika diperlukan)

### PDF Security Settings
Konfigurasi PDF viewer di `resources/views/pdf-viewer.blade.php`:
- Disable text selection
- Disable download
- Tab switching detection

## 🧪 Testing

```bash
# Run PHP tests
php artisan test

# Run with coverage
php artisan test --coverage
```

## 🚀 Deployment

### Requirements untuk Production:
- Web server (Apache/Nginx)
- PHP 8.2+
- MySQL database
- SSL certificate (recommended)

### Environment Setup:
```bash
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

## 📝 Catatan Penting

### Penilaian Challenge:
- **Login & Register System**: Implementasi session yang baik
- **PDF Security Requirements**: No download, no copy, tab switching prevention
- **Clean Code**: Ikuti kaidah clean code
- **Ketepatan Waktu**: Waktu pengumpulan menjadi nilai tambah

### Data eBook Default:
Sistem menyediakan 3 eBook default sesuai dengan challenge:
- Assessment Siswa materials
- Additional learning resources

## 🤝 Contributing

1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📄 License

Distributed under the MIT License. See `LICENSE` file for more information.

## 📞 Kontak

**PT Kreasi Bintang Edukasi**
- WhatsApp: 0856-7724-154
- Email: Untuk informasi lebih lanjut

---

**Challenge Requirements Fulfilled:**
✅ One Page Web Application dengan PHP Laravel
✅ User Login & Register System dengan Session Management
✅ Dashboard dengan tabel list data eBook
✅ PDF Viewer di tab yang sama
✅ PDF Security: No Download, No Copy, Tab Switch Warning
✅ Responsive UI dengan Framework CSS
✅ Clean Code Implementation
