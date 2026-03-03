# Panduan Memperbaiki Upload Foto

## Masalah yang Ditemukan
Upload foto gagal karena PHP upload limit terlalu kecil:
- `upload_max_filesize = 2M` (default XAMPP)
- `post_max_size = 8M` (default XAMPP)

Foto dari smartphone modern biasanya 3-8MB per file, jadi tidak bisa terupload!

## Solusi yang Sudah Diterapkan

### 1. Update .htaccess ✅
File `.htaccess` sudah diupdate dengan konfigurasi:
```apache
php_value upload_max_filesize 10M
php_value post_max_size 50M
php_value max_file_uploads 10
```

### 2. Improved Error Handling ✅
AdminController sekarang memiliki error handling yang detail dan akan menampilkan pesan error spesifik di dashboard.

### 3. Permission Fix ✅
Folder `public/uploads/` sudah di-chmod 777.

## Cara Testing

### 1. Restart Apache
**PENTING**: Setelah perubahan .htaccess, restart Apache di XAMPP!

1. Buka XAMPP Control Panel
2. Klik "Stop" pada Apache
3. Tunggu beberapa detik
4. Klik "Start" pada Apache

### 2. Test Upload
1. Login admin: http://localhost/ukk-rental-kos/?url=admin/login
2. Klik "Tambah Properti"
3. Isi semua field
4. **Pilih 3-5 foto** (tekan Ctrl/Cmd untuk multiple select)
5. Klik "Simpan"
6. Cek di dashboard - harusnya ada pesan sukses hijau

### 3. Lihat Pesan Error (jika masih gagal)
Jika upload masih gagal, dashboard akan menampilkan pesan error detail:
- ✅ Hijau: "Berhasil upload X foto"
- ⚠️ Kuning: "Beberapa foto gagal diupload" + detail error

## Jika Masih Gagal

### Opsi 1: Edit php.ini XAMPP (Recommended)
1. Buka XAMPP Control Panel
2. Klik "Config" di sebelah Apache
3. Pilih "PHP (php.ini)"
4. Cari dan edit baris berikut:
   ```ini
   upload_max_filesize = 10M
   post_max_size = 50M
   max_file_uploads = 10
   ```
5. Save file
6. Restart Apache

### Opsi 2: Kompres Foto Dulu
Jika tidak bisa edit php.ini:
1. Gunakan tool online seperti tinypng.com atau compressor.io
2. Kompres foto hingga < 2MB per foto
3. Upload foto yang sudah dikompres

## Verifikasi
Setelah restart Apache, cek apakah setting sudah berubah:
```bash
php -i | grep upload_max_filesize
```

Harusnya output: `upload_max_filesize => 10M => 10M`
