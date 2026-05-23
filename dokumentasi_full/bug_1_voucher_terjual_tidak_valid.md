# Bug 1: Data Voucher Terjual Tidak Valid (Tidak Tercatat)

## Deskripsi Masalah
Banyak kode voucher yang pada kenyataannya sudah terjual dan digunakan oleh pelanggan, namun di dalam menu **"Voucher Terjual"** pada aplikasi tidak tercatat sama sekali (masih dianggap belum terjual).

## Akar Penyebab Masalah (Root Cause)

Berdasarkan analisis pada file `app/Http/Controllers/VoucherController.php` (khususnya pada method `sold()`), sistem memiliki celah pada alur sinkronisasi data dari MikroTik ke Database aplikasi:

1. **Sinkronisasi Mengandalkan "Active Users" Saat Halaman Dimuat**
   Aplikasi mencatat sebuah voucher menjadi "Terjual" (kolom `first_login_at` di database diisi) **hanya** apabila aplikasi mendeteksi pengguna tersebut sedang aktif (online) di MikroTik (`/ip/hotspot/active/print`) tepat pada momen halaman "Voucher Terjual" dibuka oleh Admin.
   *Skenario kegagalan:* Jika pelanggan login, memakai internet, lalu offline (disconnect) **sebelum** Admin membuka halaman menu Voucher Terjual, sistem akan melewatkan data tersebut dan gagal mencatatnya.

2. **Tidak Mengecek Uptime di Daftar User**
   Aplikasi tidak melakukan pengecekan `uptime` pada daftar seluruh user (`/ip/hotspot/user/print`). Jika pengecekan ini dilakukan, sistem seharusnya bisa mengetahui bahwa voucher telah dipakai (uptime > 0) meskipun pelanggan sedang tidak online.

3. **Tidak Adanya Sistem Webhook/API Trigger dari Router**
   Script `on-login` yang ditanam pada profile hotspot MikroTik hanya berfungsi untuk mengaktifkan scheduler auto-remove (menghapus user ketika masa aktif habis). Script tersebut tidak mengirimkan webhook atau notifikasi API ke sistem saat login pertama terjadi.

4. **Auto-Remove Menghilangkan Bukti (Data Loss)**
   Scheduler MikroTik akan otomatis menghapus user saat masa aktifnya berakhir. Apabila admin sama sekali belum membuka halaman "Voucher Terjual" selama masa aktif tersebut, maka saat voucher dihapus oleh MikroTik, aplikasi kehilangan satu-satunya sumber data (Single Source of Truth). Akibatnya, voucher tersebut akan selamanya berstatus "Belum Terjual" di database aplikasi.

## Dampak
- Laporan penjualan voucher sangat tidak akurat.
- Pendapatan (Revenue) yang ditampilkan di dashboard tidak sesuai dengan penjualan aslinya.
- Terjadi selisih pelaporan antara voucher yang di-generate dengan yang tercatat terjual.

## Rekomendasi Perbaikan
1. **Pendekatan Push (Webhook dari MikroTik):**
   Modifikasi script `on-login` di MikroTik agar mengirim HTTP Request (fetch/curl API) ke aplikasi Hotpot ketika user melakukan login. Aplikasi Hotpot dapat menyediakan endpoint API khusus (contoh: `/api/mikrotik/webhook/login`) untuk menerima data ini dan langsung mengupdate status `first_login_at` di database secara real-time.
2. **Pendekatan Pull (Cronjob Sync):**
   Membuat *cronjob/task scheduling* di Laravel (misal setiap 5 menit) untuk menarik data dari MikroTik (`/ip/hotspot/user/print`), mengecek `uptime` > 0, lalu melakukan update database. Cara ini lebih baik dibandingkan menunggu admin membuka halaman menu.
