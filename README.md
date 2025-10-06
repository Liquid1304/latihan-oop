# 🧩 Konsep Lanjutan OOP - Praktikum PHP

Project ini dibuat untuk latihan **Object Oriented Programming (OOP)** dalam bahasa **PHP**, meliputi:
- Inheritance (pewarisan class)
- Interface
- Polymorphism

## 📂 Struktur File
| File | Deskripsi |
|------|------------|
| `User.php` | Abstract class dasar untuk semua user |
| `Mahasiswa.php` | Class turunan dari `User`, mewakili Mahasiswa |
| `Dosen.php` | Class turunan `User` yang mengimplementasikan `Notifikasi` dan `Login` |
| `Staff.php` | Class turunan `User` dengan tambahan properti `departemen` |
| `Login.php` | Interface untuk method `login($username, $password)` |
| `Notifikasi.php` | Interface untuk method `kirimNotifikasi($pesan)` |
| `index.php` | File utama untuk menampilkan hasil eksekusi OOP |
| `.gitignore` | File untuk mengabaikan file tidak penting di GitHub |
| `README.md` | Dokumentasi project |

## ⚙️ Cara Menjalankan
1. Clone repository ini ke komputer kamu:
   ```bash
   git clone https://github.com/<username>/<repo-name>.git
   ```
2. Jalankan server PHP lokal:
   ```bash
   php -S localhost:8000
   ```
3. Buka di browser:
   ```
   http://localhost:8000/index.php
   ```

## 💻 Contoh Output
```
Info User:
Winda Amelia adalah seorang Mahasiswa
Budi adalah seorang Dosen
Citra adalah seorang Staff di departemen Keuangan
------------------------------------------------
Polymorphism: Winda Amelia memiliki peran sebagai Mahasiswa
Login berhasil untuk Mahasiswa Winda Amelia
Polymorphism: Budi memiliki peran sebagai Dosen
Login berhasil untuk Dosen Budi
Polymorphism: Citra memiliki peran sebagai Staff
------------------------------------------------
Mengirim notifikasi ke Dosen Budi: Jadwal kuliah besok dibatalkan.
```
