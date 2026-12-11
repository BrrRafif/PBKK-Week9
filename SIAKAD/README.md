# SIAKAD FTEIC – CodeIgniter 4 + SB Admin 2
 
Sistem informasi akademik untuk fakultas FTEIC. Setiap data (mahasiswa, dosen, mata kuliah) terikat pada satu jurusan, dan setiap peran hanya melihat yang ia butuhkan: admin mengelola data induk, dosen mengisi nilai untuk mata kuliah yang ia ampu, dan mahasiswa mengisi KRS serta melihat transkripnya.
 
## Cara kerja
 
- **NRP otomatis, 10 digit:** `50` + kode jurusan (2) + angkatan (2) + `1` + nomor urut (3). Contoh: Sistem Informasi (26), angkatan 2025, mahasiswa pertama → `5026251001`.
- **NIDN otomatis, 10 digit:** `00` + tanggal lahir DDMMYY (6) + nomor urut (2). Contoh: lahir 12 Maret 1988 → `0012038801`.
- **Login awal:** mahasiswa dan dosen baru masuk dengan NRP/NIDN sebagai username sekaligus password. Password bisa diganti di halaman profil.
- **Aturan KRS:** mahasiswa hanya bisa mengambil mata kuliah dari jurusannya sendiri yang sudah memiliki dosen pengampu, maksimal 24 SKS. Mata kuliah yang jadwalnya bentrok dengan yang sudah diambil akan ditolak.
- **Skala nilai:**
 
| Nilai angka | Huruf | Bobot |
|---|---|---|
| 80–100 | A | 4,00 |
| 75–79 | AB | 3,50 |
| 70–74 | B | 3,00 |
| 65–69 | BC | 2,50 |
| 55–64 | C | 2,00 |
| 40–54 | D | 1,00 |
| 0–39 | E | 0,00 |
 
- **IPK** = jumlah (bobot × SKS) ÷ total SKS yang sudah dinilai. Mata kuliah bernilai E tidak dihitung sebagai SKS lulus.
- **Keutuhan data:** dosen pengampu harus berasal dari jurusan yang sama dengan mata kuliahnya, dan jurusan sebuah mata kuliah tidak bisa diubah jika sudah diambil mahasiswa. Menghapus mahasiswa atau dosen juga menghapus akun loginnya.
- Batas SKS dan format NRP/NIDN dapat diubah di `app/Config/Siakad.php`.
 
## Instalasi
 
**1. Ambil proyek dan pasang dependensi.**
 
```
git clone https://github.com/BrrRafif/PBKK-Week9.git
cd PBKK-Week9/SIAKAD
composer install
```
 
**2. Buat file `.env`** 
 
**3. Buat database, tabel, dan data contoh.** Nyalakan MySQL, lalu jalankan:
 
```
php spark db:create siakadDb
php spark migrate
php spark db:seed DataAwalSeeder
```
 
**4. Jalankan aplikasi.**
 
```
php spark serve
```
