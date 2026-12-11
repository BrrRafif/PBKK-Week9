# PasakRimba – Sewa Alat Camping & Pendakian
 
Aplikasi web untuk menyewa perlengkapan camping dan pendakian. Pelanggan dapat melihat katalog, mengecek ketersediaan alat pada tanggal tertentu, mengisi keranjang, membuat pesanan sewa, dan mengunggah bukti pembayaran. Admin mengelola data alat, memverifikasi pembayaran, dan memperbarui status sewa.
 
## Cara kerja
 
- **Stok berdasarkan tanggal.** Unit tersedia = total stok dikurangi unit yang sudah dipesan oleh pesanan aktif pada tanggal yang bertabrakan. Pesanan yang menunggu pembayaran, menunggu verifikasi, atau sedang disewa sama-sama menahan stok.
- **Checkout aman dari bentrokan.** Saat pesanan dibuat, baris data alat dikunci (`SELECT … FOR UPDATE`) di dalam transaksi database, sehingga dua pelanggan tidak bisa memesan unit terakhir yang sama secara bersamaan.
- **Harga tersimpan saat pemesanan.** Setiap item pesanan menyimpan harga sewa per hari saat dipesan, jadi perubahan harga di kemudian hari tidak memengaruhi pesanan yang sudah ada.
- **Alur status pesanan:** menunggu pembayaran → (pelanggan mengunggah bukti) → menunggu verifikasi → (admin memverifikasi) → sedang disewa → selesai. Pelanggan hanya bisa membatalkan pesanan sebelum membayar; admin bisa membatalkannya kapan saja sebelum selesai. Pesanan yang sudah selesai atau batal tidak bisa diubah lagi.
- **Pendapatan** di dashboard dihitung dari pesanan yang sedang disewa atau sudah selesai.
- **Batasan.** Lama sewa maksimal (14 hari) dan jumlah maksimal per item (20) diatur di `app/Config/PasakRimba.php`.
 
## Instalasi
 
**1. Ambil proyek dan pasang dependensi.**
 
```
git clone https://github.com/BrrRafif/PBKK-Week9.git
cd PBKK-Week9/toko-online
composer install
```
 
**2. Buat file `.env`** 
 
**3. Buat database, tabel, dan data contoh.** 
 
**4. Jalankan aplikasi.**
 
```
php spark serve --port 8081
```
