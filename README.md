# HRIS
Project Migrasi web dari stack project PHP Native dan EasyUI menjadi yang sekarang (Laravel + Template Baru).

### How To Use
1. Clone in Laragon or XAMPP Project
2. `composer install`
3. `cp .env.example .env` (unix) or `copy .env.example .env` (cmd) 
4. `php artisan key:generate`
5. `php artisan migrate`
6. `php artisan db:seed`
7. jalankan vite server `pnpm dev` (install dulu pnpm) 

### Roles User
- Superadmin
- Admin SDM
- Admin Keuangan

### Features / Pages
#### - - - MENU HXMS - - -
- Dashboard
  - Berdasarkan Unit
  - Status Pegawai
  - Jenis Jabatan
  - Jenis Kelamin
  - Jenjang Jabatan
  - Pendidikan
- Kepegawaian
  - Personal Data
  - Pengangkatan
  - Pemberhentian
  - Pos. Management
  - Data Master
- HXMS-API
#### - - - MENU SIPEG - - -
- Pegawai
  - Data Pegawai
  - Pegawai Non Aktif
  - Restore Pegawai
  - Pengaturan Email & Telp
- SPPD 
  - Rincian SPPD
  - Validasi SPPD
  - SPPD Siap Bayar
  - Restitusi
  - Pembayaran SPPD
  - Pembayaran Restitusi
  - Monitoring Approval
  - Biaya SPPD
  - Bantuan Mutasi
- Absensi
  - Absensi Harian
  - Rekap Absensi
  - Monitoring SPPD
  - Monitoring Cuti
  - Monitoring Izin
  - Pengaturan Absensi
  - Libur Nasional
- Cuti / Izin
  - Rincian Cuti
  - Sisa Cuti Tahunan
  - Rincian Izin
  - Rekapitulasi Izin
- Konsumsi [Pengajuan Konsumsi]
- Payroll
- Perpajakan
  - Beban PPh
  - SPT Masa
  - SPT Tahunan
  - SPT Tahunan Manual
  - Kartu Penghailan ???
  - Pengaturan KPP
  - Master Mapping
  - Mapping Pajak
  - List Pajak Tanpa PTKP
  - Netto & PPh Mutasi Masuk
  - Netto & PPh Mutasi Keluar
- SAP-API
- Master
  - Data Project
  - Master Penempatan
  - Data Vendor
