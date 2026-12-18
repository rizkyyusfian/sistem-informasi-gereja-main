# Sistem Informasi Gereja

Prototipe aplikasi multi-tenant untuk pengelolaan paroki, umat, kegiatan, reservasi dan laporan. Portal pusat memakai localhost dan alamat masing-masing paroki memakai subdomain localhost.

## Teknologi

Laravel 13.48.0, Jetstream 5, Livewire 3, Spatie Multitenancy 4, MariaDB, Laravel Excel, Dompdf dan Laravel Mix. Gunakan PHP CLI 8.4 dan Composer 2 untuk dependensi terkunci. Periksa versi dengan `php -v` sebelum instalasi. PHP 8.2 bawaan beberapa versi XAMPP terlalu lama.

## Menjalankan salinan lokal

Gunakan server database terisolasi dan basis data kosong khusus demo. Jangan gunakan data umat atau akun produksi.

1. Jalankan `composer install --no-scripts --no-plugins`, lalu `cp .env.example .env` dan `php artisan key:generate`.
2. Buat tiga basis data kosong khusus demo bernama p7_paroki, p7_pagi dan p7_senja. Gunakan DB_HOST=127.0.0.1 dan isi DB_PORT, DB_USERNAME serta DB_PASSWORD dengan konfigurasi pengguna demo. Atur DB_SOCKET bila perlu. APP_ENV harus local, APP_DEBUG false, DB_CONNECTION landlord dan DB_DATABASE p7_paroki.
3. Ekspor DEMO_LANDLORD_PASSWORD dalam sesi terminal memakai sandi uji acak minimal 16 karakter. Simpan sementara di pengelola sandi. Buka terminal Bash atau Zsh dan jalankan perintah berikut.

```sh
php artisan migrate --database=landlord --path=database/migrations/landlord
for db in p7_pagi p7_senja; do
    DB_TENANT_DATABASE="$db" php artisan migrate --database=tenant || break
    DB_TENANT_DATABASE="$db" php artisan db:seed --database=landlord --class=PortfolioSeeder || break
done
unset DEMO_LANDLORD_PASSWORD
php artisan serve --host=127.0.0.1 --port=8740
```

4. Buka [pusat](http://localhost:8740), [Embun Pagi](http://pagi.localhost:8740), dan [Pelita Senja](http://senja.localhost:8740). Akun simulasi memakai admin@example.test untuk pusat serta pagi@example.test dan senja@example.test untuk paroki masing-masing. Seeder mengisi dua paroki, akun, lingkungan, kelompok dan pengaturan. Aset hasil build disertakan. Untuk pengembangan frontend, lihat skrip Laravel Mix di package.json.

## Batas penggunaan

Beranda, login akun simulasi dan dasbor admin pusat serta kedua paroki telah diuji. Cookie sesi satu paroki tidak membuka dasbor admin paroki lain. Host tidak dikenal ditolak. Jalankan `vendor/bin/phpunit --filter PortfolioDemoTest` untuk menguji pembatasan demo tanpa MariaDB. Pembuatan dan penghapusan basis data dari dasbor, penghapusan akun pusat dan unggahan berkas sengaja dinonaktifkan. Aplikasi dibatasi ke lingkungan lokal atau pengujian. Migrasi lama belum menghasilkan tabel misa_users dan tobat_users. Alur reservasi, impor, ekspor, dan pemeriksaan izin pada fitur lain masih perlu diuji. Jangan beri akses penghapusan basis data kepada akun aplikasi demo. Simpan berkas pribadi di luar web root. Jangan publikasikan riwayat repositori lama.

## Kontribusi dan lisensi

[Muhammad Rizky Yusfian Yusuf](https://github.com/rizkyyusfian) (@rizkyyusfian). Kontribusi kode asli menggunakan [MIT](LICENSE). Lisensi, atribusi dan hak atas komponen pihak ketiga, logo, data serta aset tetap pada pemilik masing-masing.
