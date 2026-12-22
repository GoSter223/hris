-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 17 Agu 2025 pada 22.40
-- Versi server: 8.0.30
-- Versi PHP: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hris`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cuti`
--

CREATE TABLE `cuti` (
  `id` bigint UNSIGNED NOT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_cuti` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_pengajuan` date NOT NULL,
  `tgl_awal` date NOT NULL,
  `tgl_akhir` date NOT NULL,
  `hari` int NOT NULL,
  `keperluan_cuti` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approval1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approve1` enum('0','1','2') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `tgl_approve1` date DEFAULT NULL,
  `alasan_reject1` text COLLATE utf8mb4_unicode_ci,
  `approval2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approve2` enum('0','1','2') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `tgl_approve2` date DEFAULT NULL,
  `alasan_reject2` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_mutasi_pajak_pegawai`
--

CREATE TABLE `data_mutasi_pajak_pegawai` (
  `id` bigint UNSIGNED NOT NULL,
  `pegawai_id` bigint UNSIGNED NOT NULL,
  `tipe_mutasi` enum('MASUK','KELUAR') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` int NOT NULL,
  `periode_awal` date NOT NULL,
  `periode_akhir` date NOT NULL,
  `pendapatan_netto` decimal(15,2) NOT NULL,
  `pph21_terbayar` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `izin`
--

CREATE TABLE `izin` (
  `id` bigint UNSIGNED NOT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_izin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_pengajuan` date NOT NULL,
  `tgl_awal` date NOT NULL,
  `tgl_akhir` date NOT NULL,
  `hari` int NOT NULL,
  `alasan_izin` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `eviden` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approval1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approve1` enum('0','1','2') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `tgl_approve1` date DEFAULT NULL,
  `alasan_reject1` text COLLATE utf8mb4_unicode_ci,
  `approval2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approve2` enum('0','1','2') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `tgl_approve2` date DEFAULT NULL,
  `alasan_reject2` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_cuti`
--

CREATE TABLE `jenis_cuti` (
  `id` bigint UNSIGNED NOT NULL,
  `kd_cuti` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_cuti` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `max_hari` int DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jenis_cuti`
--

INSERT INTO `jenis_cuti` (`id`, `kd_cuti`, `nama_cuti`, `deskripsi`, `max_hari`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'CT001', 'Cuti Tahunan', 'Cuti tahunan untuk karyawan tetap, maksimal 12 hari per tahun', 12, 1, '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(2, 'CT002', 'Cuti Sakit', 'Cuti sakit dengan surat keterangan dokter', NULL, 1, '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(3, 'CT003', 'Cuti Melahirkan', 'Cuti melahirkan untuk karyawan wanita, maksimal 3 bulan', 90, 1, '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(4, 'CT004', 'Cuti Haid', 'Cuti haid untuk karyawan wanita, maksimal 2 hari per bulan', 2, 1, '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(5, 'CT005', 'Cuti Menikah', 'Cuti pernikahan untuk karyawan, maksimal 3 hari', 3, 1, '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(6, 'CT006', 'Cuti Kematian Keluarga', 'Cuti duka cita untuk kematian keluarga dekat, maksimal 3 hari', 3, 1, '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(7, 'CT007', 'Cuti Khitan/Baptis Anak', 'Cuti untuk acara khitan/baptis anak, maksimal 2 hari', 2, 1, '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(8, 'CT008', 'Cuti Besar', 'Cuti besar setelah bekerja 6 tahun berturut-turut', NULL, 1, '2025-08-17 08:47:01', '2025-08-17 08:47:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konsumsi`
--

CREATE TABLE `konsumsi` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pengajuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pemesan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_acara` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uraian_acara` text COLLATE utf8mb4_unicode_ci,
  `rincian_makanan` text COLLATE utf8mb4_unicode_ci,
  `tanggal_acara` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------

--
-- Struktur dari tabel `master_area`
--

CREATE TABLE `master_area` (
  `id` bigint UNSIGNED NOT NULL,
  `kd_region` bigint UNSIGNED NOT NULL,
  `kd_area` bigint UNSIGNED NOT NULL,
  `nama_area` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_mapping_akun`
--

CREATE TABLE `master_mapping_akun` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_akun` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uraian` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_project`
--

CREATE TABLE `master_project` (
  `id` bigint UNSIGNED NOT NULL,
  `kd_project` bigint NOT NULL,
  `kd_region` bigint UNSIGNED NOT NULL,
  `kd_area` bigint UNSIGNED NOT NULL,
  `nama_project` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `uraian_pekerjaan` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_region`
--

CREATE TABLE `master_region` (
  `id` bigint UNSIGNED NOT NULL,
  `kd_region` bigint UNSIGNED NOT NULL,
  `nama_region` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `master_region`
--

INSERT INTO `master_region` (`id`, `kd_region`, `nama_region`, `created_at`, `updated_at`) VALUES
(1, 1, 'Region 1', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(2, 2, 'Region 2', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(3, 3, 'Region 3', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(4, 4, 'Region 4', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(5, 5, 'Region 5', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(6, 6, 'Region 6', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(7, 7, 'Region 7', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(8, 8, 'Region 8', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(9, 9, 'Region 9', '2025-08-17 08:47:01', '2025-08-17 08:47:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_unit`
--

CREATE TABLE `master_unit` (
  `id` bigint UNSIGNED NOT NULL,
  `kd_region` int NOT NULL,
  `kd_area` int NOT NULL,
  `kd_unit` bigint UNSIGNED NOT NULL,
  `nama_unit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `master_unit`
--

INSERT INTO `master_unit` (`id`, `kd_region`, `kd_area`, `kd_unit`, `nama_unit`, `created_at`, `updated_at`) VALUES
(1, 6, 19, 20, 'Unit 20', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(2, 3, 11, 21, 'Unit 21', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(3, 5, 12, 22, 'Unit 22', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(4, 2, 13, 23, 'Unit 23', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(5, 3, 17, 24, 'Unit 24', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(6, 6, 13, 25, 'Unit 25', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(7, 8, 15, 26, 'Unit 26', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(8, 4, 11, 27, 'Unit 27', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(9, 1, 16, 28, 'Unit 28', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(10, 8, 17, 29, 'Unit 29', '2025-08-17 08:47:01', '2025-08-17 08:47:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_vendor`
--

CREATE TABLE `master_vendor` (
  `id` bigint UNSIGNED NOT NULL,
  `bp_code` int NOT NULL,
  `bp_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `menus`
--

CREATE TABLE `menus` (
  `id` bigint UNSIGNED NOT NULL,
  `group_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menus`
--

INSERT INTO `menus` (`id`, `group_name`, `menu_name`, `menu_slug`, `created_at`, `updated_at`) VALUES
(1, 'DASHBOARD', 'Berdasarkan Unit', 'berdasarkan-unit', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(2, 'DASHBOARD', 'Status Kepegawaian', 'status-kepegawaian', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(3, 'DASHBOARD', 'Jenis Jabatan', 'jenis-jabatan', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(4, 'DASHBOARD', 'Jenis Kelamin', 'jenis-kelamin', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(5, 'DASHBOARD', 'Jenjang Jabatan', 'jenjang-jabatan', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(6, 'DASHBOARD', 'pendidikan', 'pendidikan', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(7, 'KEPEGAWAIAN', 'Personal Data', 'personal-data', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(8, 'KEPEGAWAIAN', 'Pengangkatan', 'pengangkatan', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(9, 'KEPEGAWAIAN', 'Pemberhentian', 'pemberhentian', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(10, 'KEPEGAWAIAN', 'Pos. Management', 'pos-management', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(11, 'KEPEGAWAIAN', 'Data Master', 'data-master', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(12, 'HXMS-API', 'Rest API', 'rest-api', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(13, 'HXMS-API', 'Export-CSV', 'export-csv', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(14, 'PEGAWAI', 'Data Pegawai', 'data-pegawai', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(15, 'PEGAWAI', 'Pegawai Non Aktif', 'pegawai-non-aktif', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(16, 'PEGAWAI', 'Restore Pegawai', 'restore-pegawai', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(17, 'PEGAWAI', 'Pengaturan Email & Telepon', 'pengaturan-email-telepon', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(18, 'SPPD', 'Rincian SPPD', 'rincian-sppd', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(19, 'SPPD', 'Validasi SPPD', 'validasi-sppd', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(20, 'SPPD', 'Restitusi', 'restitusi', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(21, 'SPPD', 'Pembayaran SPPD', 'pembayaran-sppd', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(22, 'SPPD', 'Pembayaran Restitusi', 'pembayaran-restitusi', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(23, 'SPPD', 'Monitoring Approval', 'monitoring-approval', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(24, 'SPPD', 'Biaya SPPD', 'biaya-sppd', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(25, 'SPPD', 'Bantuan Mutasi', 'bantuan-mutasi', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(26, 'SPPD', 'Master Kota', 'master-kota', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(27, 'ABSENSI', 'Absensi Harian', 'absensi-harian', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(28, 'ABSENSI', 'Rekap Absensi', 'rekap-absensi', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(29, 'ABSENSI', 'Monitoring SPPD', 'monitoring-sppd', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(30, 'ABSENSI', 'Monitoring Cuti', 'monitoring-cuti', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(31, 'ABSENSI', 'Monitoring Izin', 'monitoring-izin', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(32, 'ABSENSI', 'Pengaturan Absensi', 'pengaturan-absensi', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(33, 'ABSENSI', 'Libur Nasional', 'libur-nasional', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(34, 'CUTI / IZIN', 'Rincian Cuti', 'rincian-cuti', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(35, 'CUTI / IZIN', 'Sisa Cuti Tahunan', 'sisa-cuti-tahunan', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(36, 'CUTI / IZIN', 'Rincian Izin', 'rincian-izin', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(37, 'CUTI / IZIN', 'Rekapitulasi Izin', 'rekapitulasi-izin', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(38, 'Konsumsi', 'Pengajuan Konsumsi', 'pengajuan-konsumsi', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(39, 'PAYROLL', 'Master Gaji', 'master-gaji', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(40, 'PAYROLL', 'Proses Payroll', 'proses-payroll', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(41, 'PAYROLL', 'Laporan Payroll', 'laporan-payroll', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(42, 'PAYROLL', 'Lock Payroll', 'lock-payroll', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(43, 'PAYROLL', 'Pend. Mutasi', 'pend-mutasi', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(44, 'PAYROLL', 'Suplisi', 'suplisi', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(45, 'PAYROLL', 'THR', 'thr', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(46, 'PAYROLL', 'Tunj. Cuti', 'tunj-cuti', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(47, 'PAYROLL', 'IKS', 'iks', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(48, 'PAYROLL', 'IKP', 'ikp', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(49, 'PAYROLL', 'Tunj. Winduan', 'tunj-winduan', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(50, 'PAYROLL', 'Natura', 'natura', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(51, 'PAYROLL', 'Pesangon', 'pesangon', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(52, 'PAYROLL', 'Tantiem', 'tantiem', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(53, 'PAYROLL', 'Kartu', 'kartu', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(54, 'PAYROLL', 'Rekap', 'rekap', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(55, 'Perpajakan', 'Beban PPH', 'beban-pph', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(56, 'Perpajakan', 'SPT Masa', 'spt-masa', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(57, 'Perpajakan', 'SPT Tahunan', 'spt-tahunan', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(58, 'Perpajakan', 'SPT Tahunan Manual', 'spt-tahunan-manual', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(59, 'Perpajakan', 'Kartu Penghasilan', 'kartu-penghasilan', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(60, 'Perpajakan', 'Pengaturan KPP', 'pengaturan-kpp', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(61, 'Perpajakan', 'Master Mapping', 'master-mapping', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(62, 'Perpajakan', 'Mapping Pajak', 'mapping-pajak', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(63, 'Perpajakan', 'List Pajak Tanpa PTKP', 'list-pajak-tanpa-ptkp', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(64, 'Perpajakan', 'Netto & PPH Mutasi Masuk', 'netto-pph-mutasi-masuk', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(65, 'Perpajakan', 'Netto & PPh Mutasi Keluar', 'netto-pph-mutasi-keluar', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(66, 'SAP-API', 'Lumpsum SPPD', 'lumpsum-sppd', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(67, 'SAP-API', 'Restitusi SPPD', 'restitusi-sppd', '2025-08-17 08:47:01', '2025-08-17 08:47:01'),
(68, 'SAP-API', 'Payroll', 'payroll', '2025-08-17 08:47:01', '2025-08-17 08:47:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_resets_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2023_08_03_005344_create_master_unit', 1),
(5, '2023_08_03_005530_create_master_region_table', 1),
(6, '2023_08_03_015120_create_master_area_table', 1),
(7, '2023_08_03_015121_create_master_project_table', 1),
(8, '2023_08_03_062625_create_users_table', 1),
(9, '2023_08_04_040335_create_master_vendor_table', 1),
(10, '2025_08_12_005347_create_menus_table', 1),
(11, '2025_08_12_005431_create_user_menu_access_table', 1),
(12, '2025_08_12_005449_create_pegawai_table', 1),
(13, '2025_08_13_070328_add_comprehensive_fields_to_pegawai_table', 1),
(14, '2025_08_14_035404_create_master_konsumsi_table', 1),
(15, '2025_08_14_123228_create_izin_table', 1),
(16, '2025_08_14_123237_create_cuti_table', 1),
(17, '2025_08_14_123250_create_jenis_cuti_table', 1),
(18, '2025_08_15_000001_create_m_agama', 1),
(19, '2025_08_15_000002_create_m_alasan_berhenti', 1),
(20, '2025_08_15_000003_create_m_business_area', 1),
(21, '2025_08_15_000004_create_m_cluster', 1),
(22, '2025_08_15_000005_create_m_company_code', 1),
(23, '2025_08_15_000006_create_m_dahan_profesi', 1),
(24, '2025_08_15_000007_create_m_dahan_profesilama', 1),
(25, '2025_08_15_000008_create_m_edata', 1),
(26, '2025_08_15_000009_create_m_ee_group', 1),
(27, '2025_08_15_000010_create_m_ee_subgroup', 1),
(28, '2025_08_15_000011_create_m_gelar_belakang', 1),
(29, '2025_08_15_000012_create_m_gol_darah', 1),
(30, '2025_08_15_000013_create_m_gelar_depan', 1),
(31, '2025_08_15_000014_create_m_grade', 1),
(32, '2025_08_15_000016_create_m_jenis_alamat', 1),
(33, '2025_08_15_000017_create_m_jenis_asuransi', 1),
(34, '2025_08_15_000018_create_m_jenis_award', 1),
(35, '2025_08_15_000019_create_m_jenis_diklat', 1),
(36, '2025_08_15_000020_create_m_jenis_dplk', 1),
(37, '2025_08_15_000021_create_m_jenis_jabatan', 1),
(38, '2025_08_15_000022_create_m_jenis_kelamin', 1),
(39, '2025_08_15_000023_create_m_jenis_keluarga', 1),
(40, '2025_08_15_000024_create_m_jenis_pendidikan', 1),
(41, '2025_08_15_000025_create_m_kabupaten', 1),
(42, '2025_08_15_000026_create_m_keterangan_mutasi', 1),
(43, '2025_08_15_000027_create_m_keterangan_pendidikan', 1),
(44, '2025_08_15_000028_create_m_negara', 1),
(45, '2025_08_15_000029_create_m_pekerjaan', 1),
(46, '2025_08_15_000030_create_m_pln_group', 1),
(47, '2025_08_15_000031_create_m_posisi_kunci', 1),
(48, '2025_08_15_000032_create_m_provinsi', 1),
(49, '2025_08_15_000033_create_m_reason', 1),
(50, '2025_08_15_000034_create_m_status_kewarganegaraan', 1),
(51, '2025_08_15_000035_create_m_status_nikah', 1),
(52, '2025_08_15_000036_create_m_suku', 1),
(53, '2025_08_15_000037_create_m_title', 1),
(54, '2025_08_15_000038_create_m_satuan', 1),
(55, '2025_08_15_000041_create_m_jenjang_jabatan', 1),
(56, '2025_08_16_012453_create_pengaturan_kpp_table', 1),
(57, '2025_08_16_012723_create_master_mapping_akun_table', 1),
(58, '2025_08_16_012759_create_riwayat_kalkulasi_pajak_table', 1),
(59, '2025_08_16_012837_create_data_mutasi_pajak_pegawai_table', 1),
(60, '2025_08_17_000201_add_personal_data_full_to_pegawai', 2),
(61, '2025_08_17_000202_alter_m_ee_group_keterangan_nullable', 3),
(62, '2025_08_17_000203_add_phones_and_npwp_to_pegawai', 4),
(63, '2025_08_17_000300_create_pemberhentian_table', 5),
(64, '2025_08_17_000204_ensure_tanggal_capeg_column_on_pegawai', 6),
(65, '2025_08_17_000310_create_pos_management_table', 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_agama`
--

CREATE TABLE `m_agama` (
  `id` int UNSIGNED NOT NULL,
  `id_agama` varchar(3) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_agama`
--

INSERT INTO `m_agama` (`id`, `id_agama`, `label`) VALUES
(1, 'ISL', 'Islam');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_alasan_berhenti`
--

CREATE TABLE `m_alasan_berhenti` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `name` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `m_alasan_berhenti`
--

INSERT INTO `m_alasan_berhenti` (`id`, `kode`, `name`) VALUES
(1, 'AB01', 'PHK Karena Perjanjian Bersama');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_business_area`
--

CREATE TABLE `m_business_area` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_business_area`
--

INSERT INTO `m_business_area` (`id`, `kode`, `label`) VALUES
(1, '1201', 'Non Holding');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_cluster`
--

CREATE TABLE `m_cluster` (
  `id` int NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_company_code`
--

CREATE TABLE `m_company_code` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_company_code`
--

INSERT INTO `m_company_code` (`id`, `kode`, `label`) VALUES
(1, '1200', 'Non Holding');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_dahan_profesi`
--

CREATE TABLE `m_dahan_profesi` (
  `id` int NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `kode_pohon_bisnis` varchar(2) NOT NULL DEFAULT '',
  `kode_pohon_profesi` varchar(5) NOT NULL DEFAULT '',
  `label` varchar(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_dahan_profesilama`
--

CREATE TABLE `m_dahan_profesilama` (
  `id` int NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `pohon_bisnis` varchar(200) NOT NULL DEFAULT '',
  `pohon_profesi` varchar(200) NOT NULL DEFAULT '',
  `dahan_profesi` varchar(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_edata`
--

CREATE TABLE `m_edata` (
  `id` int NOT NULL,
  `nama_data` varchar(120) NOT NULL DEFAULT '',
  `nama_tabel` varchar(120) NOT NULL DEFAULT '',
  `nama_file` varchar(255) NOT NULL DEFAULT '',
  `nama_tabel_update` varchar(60) NOT NULL DEFAULT '',
  `url_api` varchar(250) NOT NULL DEFAULT '',
  `url` varchar(200) NOT NULL DEFAULT '',
  `status` varchar(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_ee_group`
--

CREATE TABLE `m_ee_group` (
  `id` int UNSIGNED NOT NULL,
  `kode_ee_group` varchar(10) NOT NULL DEFAULT '',
  `ee_group` varchar(200) NOT NULL DEFAULT '',
  `keterangan` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_ee_group`
--

INSERT INTO `m_ee_group` (`id`, `kode_ee_group`, `ee_group`, `keterangan`) VALUES
(1, '0', 'Direksi', 'DIREKSI');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_ee_subgroup`
--

CREATE TABLE `m_ee_subgroup` (
  `id` int UNSIGNED NOT NULL,
  `kode_ee_subgroup` varchar(300) NOT NULL DEFAULT '',
  `ee_subgroup` varchar(200) NOT NULL DEFAULT '',
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `kode_ee_group` varchar(30) NOT NULL DEFAULT '',
  `ee_group` varchar(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_ee_subgroup`
--

INSERT INTO `m_ee_subgroup` (`id`, `kode_ee_subgroup`, `ee_subgroup`, `keterangan`, `kode_ee_group`, `ee_group`) VALUES
(1, 'EES5', 'Organik Non HCMS', NULL, '0', 'Direksi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_gelar_belakang`
--

CREATE TABLE `m_gelar_belakang` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_gelar_belakang`
--

INSERT INTO `m_gelar_belakang` (`id`, `kode`, `label`) VALUES
(1, 'GB1', 'AhT');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_gelar_depan`
--

CREATE TABLE `m_gelar_depan` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_gelar_depan`
--

INSERT INTO `m_gelar_depan` (`id`, `kode`, `label`) VALUES
(1, 'GD1', 'Dra.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_gol_darah`
--

CREATE TABLE `m_gol_darah` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_gol_darah`
--

INSERT INTO `m_gol_darah` (`id`, `kode`, `label`) VALUES
(1, 'GOLD1', 'A+');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_grade`
--

CREATE TABLE `m_grade` (
  `id` int UNSIGNED NOT NULL,
  `kode_grade` varchar(30) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_grade`
--

INSERT INTO `m_grade` (`id`, `kode_grade`, `label`) VALUES
(1, 'GRD2', 'INTEGRATION 2');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jenis_alamat`
--

CREATE TABLE `m_jenis_alamat` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(60) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_jenis_alamat`
--

INSERT INTO `m_jenis_alamat` (`id`, `kode`, `label`) VALUES
(1, 'JA1', 'Alamat Domisili');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jenis_asuransi`
--

CREATE TABLE `m_jenis_asuransi` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `name` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `m_jenis_asuransi`
--

INSERT INTO `m_jenis_asuransi` (`id`, `kode`, `name`) VALUES
(1, 'JA01', 'Dana Pensiun');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jenis_award`
--

CREATE TABLE `m_jenis_award` (
  `id` int NOT NULL,
  `kode_award` varchar(4) NOT NULL DEFAULT '',
  `label` varchar(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jenis_diklat`
--

CREATE TABLE `m_jenis_diklat` (
  `id` int NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jenis_dplk`
--

CREATE TABLE `m_jenis_dplk` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `jenis_dplk` varchar(60) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_jenis_dplk`
--

INSERT INTO `m_jenis_dplk` (`id`, `kode`, `jenis_dplk`) VALUES
(1, 'JDPLK1', 'DANA PENSIUN PLN');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jenis_jabatan`
--

CREATE TABLE `m_jenis_jabatan` (
  `id` int NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(120) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jenis_kelamin`
--

CREATE TABLE `m_jenis_kelamin` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_jenis_kelamin`
--

INSERT INTO `m_jenis_kelamin` (`id`, `kode`, `label`) VALUES
(1, 'JK1', 'Male');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jenis_keluarga`
--

CREATE TABLE `m_jenis_keluarga` (
  `id` int UNSIGNED NOT NULL,
  `id_jenis_keluarga` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(60) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_jenis_keluarga`
--

INSERT INTO `m_jenis_keluarga` (`id`, `id_jenis_keluarga`, `label`) VALUES
(1, '1', '1 - Istri/Suami');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jenis_pendidikan`
--

CREATE TABLE `m_jenis_pendidikan` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(3) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_jenis_pendidikan`
--

INSERT INTO `m_jenis_pendidikan` (`id`, `kode`, `label`) VALUES
(1, 'Z1', 'Z1 - Otodidak / SD Tidak');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jenjang_jabatan`
--

CREATE TABLE `m_jenjang_jabatan` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(160) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `m_jenjang_jabatan`
--

INSERT INTO `m_jenjang_jabatan` (`id`, `kode`, `label`) VALUES
(1, 'JJ2', 'MANAJEMEN MENENGAH');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_kabupaten`
--

CREATE TABLE `m_kabupaten` (
  `id` int UNSIGNED NOT NULL,
  `id_kabupaten` varchar(4) NOT NULL DEFAULT '',
  `id_provinsi` varchar(3) NOT NULL DEFAULT '',
  `nama_kabupaten` varchar(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_kabupaten`
--

INSERT INTO `m_kabupaten` (`id`, `id_kabupaten`, `id_provinsi`, `nama_kabupaten`) VALUES
(1, '1102', '11', 'Kabupaten Aceh Singkil'),
(2, '1103', '11', 'Kabupaten Aceh Selatan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_keterangan_mutasi`
--

CREATE TABLE `m_keterangan_mutasi` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `name` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `m_keterangan_mutasi`
--

INSERT INTO `m_keterangan_mutasi` (`id`, `kode`, `name`) VALUES
(1, 'KM01', 'PKWT');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_keterangan_pendidikan`
--

CREATE TABLE `m_keterangan_pendidikan` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_keterangan_pendidikan`
--

INSERT INTO `m_keterangan_pendidikan` (`id`, `kode`, `label`) VALUES
(2, 'KP1', 'Dasar Pengangkatan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_negara`
--

CREATE TABLE `m_negara` (
  `id` int UNSIGNED NOT NULL,
  `kode_negara` varchar(2) NOT NULL DEFAULT '',
  `nama_negara` varchar(60) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_negara`
--

INSERT INTO `m_negara` (`id`, `kode_negara`, `nama_negara`) VALUES
(1, 'AD', 'AD - Andorra');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_pekerjaan`
--

CREATE TABLE `m_pekerjaan` (
  `id` int UNSIGNED NOT NULL,
  `label` varchar(160) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_pekerjaan`
--

INSERT INTO `m_pekerjaan` (`id`, `label`) VALUES
(1, 'BELUM BEKERJA'),
(2, 'IBU RUMAH TANGGA');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_pln_group`
--

CREATE TABLE `m_pln_group` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(60) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_pln_group`
--

INSERT INTO `m_pln_group` (`id`, `kode`, `label`) VALUES
(1, '1000', 'PT PLN (PERSERO)');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_posisi_kunci`
--

CREATE TABLE `m_posisi_kunci` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `label` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `m_posisi_kunci`
--

INSERT INTO `m_posisi_kunci` (`id`, `kode`, `label`) VALUES
(1, 'PK1', 'Posisi Kunci 1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_provinsi`
--

CREATE TABLE `m_provinsi` (
  `id` int UNSIGNED NOT NULL,
  `id_provinsi` varchar(3) NOT NULL DEFAULT '',
  `nama_provinsi` varchar(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_provinsi`
--

INSERT INTO `m_provinsi` (`id`, `id_provinsi`, `nama_provinsi`) VALUES
(1, '11', 'Aceh');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_reason`
--

CREATE TABLE `m_reason` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(120) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_reason`
--

INSERT INTO `m_reason` (`id`, `kode`, `label`) VALUES
(1, 'RG1', 'Pengangkatan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_satuan`
--

CREATE TABLE `m_satuan` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(60) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_satuan`
--

INSERT INTO `m_satuan` (`id`, `kode`, `label`) VALUES
(1, 'SL2', 'Weeks');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_status_kewarganegaraan`
--

CREATE TABLE `m_status_kewarganegaraan` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_status_kewarganegaraan`
--

INSERT INTO `m_status_kewarganegaraan` (`id`, `kode`, `label`) VALUES
(1, 'SK1', 'WNI');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_status_nikah`
--

CREATE TABLE `m_status_nikah` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_status_nikah`
--

INSERT INTO `m_status_nikah` (`id`, `kode`, `label`) VALUES
(1, 'SNI1', 'Lajang');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_suku`
--

CREATE TABLE `m_suku` (
  `id` int UNSIGNED NOT NULL,
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_suku`
--

INSERT INTO `m_suku` (`id`, `label`) VALUES
(1, 'ACEH');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_title`
--

CREATE TABLE `m_title` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(2) NOT NULL DEFAULT '',
  `label` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `m_title`
--

INSERT INTO `m_title` (`id`, `kode`, `label`) VALUES
(1, 'T1', 'Bpk'),
(2, 'T2', 'Ibu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawai`
--

CREATE TABLE `pegawai` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `known_as` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_id` int UNSIGNED DEFAULT NULL,
  `gelar_depan_id` int UNSIGNED DEFAULT NULL,
  `gelar_belakang_id` int UNSIGNED DEFAULT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npwp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_utama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_cadangan_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_cadangan_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_cadangan_3` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_darurat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penempatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grade` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grade_id` int UNSIGNED DEFAULT NULL,
  `pendidikan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jurusan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_payroll` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `atas_nama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_integrasi` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `tanggal_capeg` date DEFAULT NULL,
  `tanggal_pegawai` date DEFAULT NULL,
  `project` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_bergabung` date DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status_kepegawaian` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_mutasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan_mutasi_id` int UNSIGNED DEFAULT NULL,
  `akses` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ttl` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `negara_kelahiran_id` int UNSIGNED DEFAULT NULL,
  `jenis_kelamin_id` int UNSIGNED DEFAULT NULL,
  `agama_id` int UNSIGNED DEFAULT NULL,
  `status_nikah_id` int UNSIGNED DEFAULT NULL,
  `tanggal_nikah` date DEFAULT NULL,
  `kewarganegaraan_id` int UNSIGNED DEFAULT NULL,
  `gol_darah_id` int UNSIGNED DEFAULT NULL,
  `suku_id` int UNSIGNED DEFAULT NULL,
  `jenis_dplk_id` int UNSIGNED DEFAULT NULL,
  `id_dplk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_dplk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_bpjs_kesehatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_bpjs_ketenagakerjaan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pegawai`
--

INSERT INTO `pegawai` (`id`, `nama`, `known_as`, `title_id`, `gelar_depan_id`, `gelar_belakang_id`, `nip`, `nip`, `nik`, `npwp`, `email`, `phone`, `phone_utama`, `phone_cadangan_1`, `phone_cadangan_2`, `phone_cadangan_3`, `phone_darurat`, `address`, `position`, `penempatan`, `grade`, `grade_id`, `pendidikan`, `jurusan`, `bank`, `bank_payroll`, `no_rekening`, `atas_nama`, `status_integrasi`, `tanggal_masuk`, `tanggal_capeg`, `tanggal_pegawai`, `project`, `email_1`, `email_2`, `tanggal_bergabung`, `start_date`, `end_date`, `status_kepegawaian`, `jenis`, `jenis_mutasi`, `keterangan_mutasi_id`, `akses`, `ttl`, `tempat_lahir`, `tanggal_lahir`, `negara_kelahiran_id`, `jenis_kelamin_id`, `agama_id`, `status_nikah_id`, `tanggal_nikah`, `kewarganegaraan_id`, `gol_darah_id`, `suku_id`, `jenis_dplk_id`, `id_dplk`, `bank_dplk`, `no_bpjs_kesehatan`, `no_bpjs_ketenagakerjaan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'syahril faizal', 'ical', 1, NULL, NULL, '6793163', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 'Mandiri', '23324', 'ical', 'integrated', '2025-08-18', NULL, '2025-08-18', NULL, NULL, NULL, NULL, '2025-08-18', '9999-12-31', NULL, NULL, NULL, 1, NULL, NULL, 'Balikpapan', '2025-08-18', 1, 1, 1, 1, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, '2025-08-17 12:29:10', '2025-08-17 14:39:57', '2025-08-17 14:39:57'),
(2, 'eff', 'wfsef', 1, 1, 1, '223342343211', NULL, '2342343', '43243', NULL, NULL, '0895700524632', '324234', '234324', '234234', '22423', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 'Mandiri', '3453453', 'icalfbf', 'integrated', '2025-08-18', NULL, '2025-08-18', NULL, NULL, NULL, NULL, '2025-08-18', '9999-12-31', NULL, NULL, NULL, 1, NULL, NULL, 'Balikpapan', '2025-08-18', 1, 1, 1, 1, NULL, 1, 1, 1, 1, '4324234', 'Mandiri', '345435', '34345', '2025-08-17 13:53:30', '2025-08-17 14:39:54', '2025-08-17 14:39:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemberhentian`
--

CREATE TABLE `pemberhentian` (
  `id` int UNSIGNED NOT NULL,
  `nip` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `nama` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `person_grade` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phdp_terakhir` decimal(18,2) DEFAULT NULL,
  `agama_id` int UNSIGNED DEFAULT NULL,
  `jenis_kelamin_id` int UNSIGNED DEFAULT NULL,
  `nik` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_dplk_id` int UNSIGNED DEFAULT NULL,
  `no_peserta` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `tgl_masuk` date DEFAULT NULL,
  `tgl_capeg` date DEFAULT NULL,
  `tgl_tetap` date DEFAULT NULL,
  `tgl_berhenti` date DEFAULT NULL,
  `tahun_pemberhentian` smallint DEFAULT NULL,
  `alasan_berhenti_id` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan_kpp`
--

CREATE TABLE `pengaturan_kpp` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kpp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_1` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_2` text COLLATE utf8mb4_unicode_ci,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npwp_pemotong` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pemotong` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `npwp_pejabat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pejabat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan_penandatangan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pos_management`
--

CREATE TABLE `pos_management` (
  `id` int UNSIGNED NOT NULL,
  `kode_posisi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `nama_posisi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `nip` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_key` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_level` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ftk` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `posisi_kunci_id` int UNSIGNED DEFAULT NULL,
  `kode_posisi_atasan_langsung` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_posisi_atasan_langsung` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_kalkulasi_pajak`
--

CREATE TABLE `riwayat_kalkulasi_pajak` (
  `id` bigint UNSIGNED NOT NULL,
  `pegawai_id` bigint UNSIGNED NOT NULL,
  `kpp_id` bigint UNSIGNED NOT NULL,
  `tahun_pajak` int NOT NULL,
  `bulan_pajak` int NOT NULL,
  `tipe_kalkulasi` enum('BEBAN_PPH','SPT_MASA','SPT_TAHUNAN','SPT_TAHUNAN_MANUAL') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_urut` int NOT NULL,
  `gaji` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tunjangan_pph` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tunjangan_lainnya` decimal(15,2) NOT NULL DEFAULT '0.00',
  `honorarium` decimal(15,2) NOT NULL DEFAULT '0.00',
  `benefit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `natura` decimal(15,2) NOT NULL DEFAULT '0.00',
  `penghasilan_non_rutin` decimal(15,2) NOT NULL DEFAULT '0.00',
  `rutin_bruto_bulan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `rutin_biaya_jabatan_bulan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `rutin_iuran_pensiun_bulan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `rutin_bruto_disetahunkan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `rutin_biaya_jabatan_disetahunkan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `rutin_iuran_pensiun_disetahunkan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `rutin_biaya_pengangguran_disetahunkan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `rutin_netto_disetahunkan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_bruto` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_biaya_jabatan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_iuran_pensiun` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_biaya_pengangguran` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_netto` decimal(15,2) NOT NULL DEFAULT '0.00',
  `netto_masa_sebelumnya` decimal(15,2) NOT NULL DEFAULT '0.00',
  `netto_untuk_pkp` decimal(15,2) NOT NULL DEFAULT '0.00',
  `ptkp` decimal(15,2) NOT NULL DEFAULT '0.00',
  `pkp` decimal(15,2) NOT NULL DEFAULT '0.00',
  `pph_setahun` decimal(15,2) NOT NULL DEFAULT '0.00',
  `pph_sudah_dipotong` decimal(15,2) NOT NULL DEFAULT '0.00',
  `pph_terutang_setahun` decimal(15,2) NOT NULL DEFAULT '0.00',
  `pph_terutang_rutin_bulan_ini` decimal(15,2) NOT NULL DEFAULT '0.00',
  `pph_terutang_non_rutin_bulan_ini` decimal(15,2) NOT NULL DEFAULT '0.00',
  `pph_terutang_total_bulan_ini` decimal(15,2) NOT NULL DEFAULT '0.00',
  `beban_pph` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birthplace` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kd_region` bigint UNSIGNED NOT NULL,
  `kd_unit` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `nip`, `username`, `password`, `email`, `email_verified_at`, `phone`, `address`, `role`, `photo`, `birthplace`, `birthdate`, `gender`, `position`, `kd_region`, `kd_unit`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Administrator HRIS', 'OPR001', 'administrator', '$2y$10$uETNjibE7b07RyGwCRnqJOCEZGbOV7Dbuti2bDcpOBu8PcDQU4Z8S', 'admin@example.com', NULL, '081234567890', 'Jl. Administrator No. 1', 'administrator', NULL, NULL, NULL, NULL, 'Admin Administrator', 6, 23, '2025-08-17 08:47:01', '2025-08-17 08:47:01', NULL),
(2, 'Keuangan HRIS', 'USR001', 'Keuangan', '$2y$10$Lw9rf9K93lY/6/6rxJryROcEXoZaerFSiKi2M7x8BpIzy1X6OqGJG', 'keuangan@example.com', NULL, '087654321098', 'Jl. Keuangan No. 1', 'keuangan', NULL, NULL, NULL, NULL, 'Karyawan', 6, 23, '2025-08-17 08:47:01', '2025-08-17 08:47:01', NULL),
(3, 'SDM HRIS', 'ADM001', 'SDM', '$2y$10$mvDWORGajYOHSlYeYFjDtuGcws21e70VyIkMTqlwKkJBgZtGgnYl.', 'sdm@example.com', NULL, '081122334455', 'Jl. Admin No. 1', 'sdm', NULL, NULL, NULL, NULL, 'VP SDM', 6, 23, '2025-08-17 08:47:01', '2025-08-17 08:47:01', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_menu_access`
--

CREATE TABLE `user_menu_access` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `menu_id` bigint UNSIGNED NOT NULL,
  `can_create` tinyint(1) NOT NULL DEFAULT '0',
  `can_read` tinyint(1) NOT NULL DEFAULT '0',
  `can_update` tinyint(1) NOT NULL DEFAULT '0',
  `can_delete` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cuti`
--
ALTER TABLE `cuti`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cuti_nip_index` (`nip`),
  ADD KEY `cuti_tgl_awal_tgl_akhir_index` (`tgl_awal`,`tgl_akhir`);

--
-- Indeks untuk tabel `data_mutasi_pajak_pegawai`
--
ALTER TABLE `data_mutasi_pajak_pegawai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `data_mutasi_pajak_pegawai_pegawai_id_foreign` (`pegawai_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `izin`
--
ALTER TABLE `izin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `izin_nip_index` (`nip`),
  ADD KEY `izin_tgl_awal_tgl_akhir_index` (`tgl_awal`,`tgl_akhir`);

--
-- Indeks untuk tabel `jenis_cuti`
--
ALTER TABLE `jenis_cuti`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jenis_cuti_kd_cuti_unique` (`kd_cuti`);

--
-- Indeks untuk tabel `konsumsi`
--
ALTER TABLE `konsumsi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_area`
--
ALTER TABLE `master_area`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `master_area_kd_area_unique` (`kd_area`),
  ADD KEY `master_area_kd_region_foreign` (`kd_region`);

--
-- Indeks untuk tabel `master_mapping_akun`
--
ALTER TABLE `master_mapping_akun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `master_mapping_akun_kode_akun_unique` (`kode_akun`);

--
-- Indeks untuk tabel `master_project`
--
ALTER TABLE `master_project`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `master_project_kd_project_unique` (`kd_project`),
  ADD KEY `master_project_kd_region_foreign` (`kd_region`),
  ADD KEY `master_project_kd_area_foreign` (`kd_area`);

--
-- Indeks untuk tabel `master_region`
--
ALTER TABLE `master_region`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `master_region_kd_region_unique` (`kd_region`);

--
-- Indeks untuk tabel `master_unit`
--
ALTER TABLE `master_unit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `master_unit_kd_unit_unique` (`kd_unit`);

--
-- Indeks untuk tabel `master_vendor`
--
ALTER TABLE `master_vendor`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `menus_menu_slug_unique` (`menu_slug`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_agama`
--
ALTER TABLE `m_agama`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_alasan_berhenti`
--
ALTER TABLE `m_alasan_berhenti`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_business_area`
--
ALTER TABLE `m_business_area`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_company_code`
--
ALTER TABLE `m_company_code`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_ee_group`
--
ALTER TABLE `m_ee_group`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_ee_subgroup`
--
ALTER TABLE `m_ee_subgroup`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_gelar_belakang`
--
ALTER TABLE `m_gelar_belakang`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_gelar_depan`
--
ALTER TABLE `m_gelar_depan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_gol_darah`
--
ALTER TABLE `m_gol_darah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_grade`
--
ALTER TABLE `m_grade`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_jenis_alamat`
--
ALTER TABLE `m_jenis_alamat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_jenis_asuransi`
--
ALTER TABLE `m_jenis_asuransi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_jenis_dplk`
--
ALTER TABLE `m_jenis_dplk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_jenis_kelamin`
--
ALTER TABLE `m_jenis_kelamin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_jenis_keluarga`
--
ALTER TABLE `m_jenis_keluarga`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_jenis_pendidikan`
--
ALTER TABLE `m_jenis_pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_jenjang_jabatan`
--
ALTER TABLE `m_jenjang_jabatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_kabupaten`
--
ALTER TABLE `m_kabupaten`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_keterangan_mutasi`
--
ALTER TABLE `m_keterangan_mutasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_keterangan_pendidikan`
--
ALTER TABLE `m_keterangan_pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_negara`
--
ALTER TABLE `m_negara`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_pekerjaan`
--
ALTER TABLE `m_pekerjaan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_pln_group`
--
ALTER TABLE `m_pln_group`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_posisi_kunci`
--
ALTER TABLE `m_posisi_kunci`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_provinsi`
--
ALTER TABLE `m_provinsi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_reason`
--
ALTER TABLE `m_reason`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_satuan`
--
ALTER TABLE `m_satuan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_status_kewarganegaraan`
--
ALTER TABLE `m_status_kewarganegaraan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_status_nikah`
--
ALTER TABLE `m_status_nikah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_suku`
--
ALTER TABLE `m_suku`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_title`
--
ALTER TABLE `m_title`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pegawai_nip_unique` (`nip`),
  ADD UNIQUE KEY `pegawai_email_unique` (`email`);

--
-- Indeks untuk tabel `pemberhentian`
--
ALTER TABLE `pemberhentian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengaturan_kpp`
--
ALTER TABLE `pengaturan_kpp`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `pos_management`
--
ALTER TABLE `pos_management`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `riwayat_kalkulasi_pajak`
--
ALTER TABLE `riwayat_kalkulasi_pajak`
  ADD PRIMARY KEY (`id`),
  ADD KEY `riwayat_kalkulasi_pajak_pegawai_id_foreign` (`pegawai_id`),
  ADD KEY `riwayat_kalkulasi_pajak_kpp_id_foreign` (`kpp_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_kd_region_foreign` (`kd_region`),
  ADD KEY `users_kd_unit_foreign` (`kd_unit`);

--
-- Indeks untuk tabel `user_menu_access`
--
ALTER TABLE `user_menu_access`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_menu_access_user_id_menu_id_unique` (`user_id`,`menu_id`),
  ADD KEY `user_menu_access_menu_id_foreign` (`menu_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `cuti`
--
ALTER TABLE `cuti`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `data_mutasi_pajak_pegawai`
--
ALTER TABLE `data_mutasi_pajak_pegawai`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `izin`
--
ALTER TABLE `izin`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jenis_cuti`
--
ALTER TABLE `jenis_cuti`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `konsumsi`
--
ALTER TABLE `konsumsi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `master_area`
--
ALTER TABLE `master_area`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `master_mapping_akun`
--
ALTER TABLE `master_mapping_akun`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `master_project`
--
ALTER TABLE `master_project`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `master_region`
--
ALTER TABLE `master_region`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `master_unit`
--
ALTER TABLE `master_unit`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `master_vendor`
--
ALTER TABLE `master_vendor`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT untuk tabel `m_agama`
--
ALTER TABLE `m_agama`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_alasan_berhenti`
--
ALTER TABLE `m_alasan_berhenti`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_business_area`
--
ALTER TABLE `m_business_area`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_company_code`
--
ALTER TABLE `m_company_code`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_ee_group`
--
ALTER TABLE `m_ee_group`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_ee_subgroup`
--
ALTER TABLE `m_ee_subgroup`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_gelar_belakang`
--
ALTER TABLE `m_gelar_belakang`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_gelar_depan`
--
ALTER TABLE `m_gelar_depan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_gol_darah`
--
ALTER TABLE `m_gol_darah`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_grade`
--
ALTER TABLE `m_grade`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_jenis_alamat`
--
ALTER TABLE `m_jenis_alamat`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_jenis_asuransi`
--
ALTER TABLE `m_jenis_asuransi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_jenis_dplk`
--
ALTER TABLE `m_jenis_dplk`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_jenis_kelamin`
--
ALTER TABLE `m_jenis_kelamin`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_jenis_keluarga`
--
ALTER TABLE `m_jenis_keluarga`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_jenis_pendidikan`
--
ALTER TABLE `m_jenis_pendidikan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_jenjang_jabatan`
--
ALTER TABLE `m_jenjang_jabatan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_kabupaten`
--
ALTER TABLE `m_kabupaten`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `m_keterangan_mutasi`
--
ALTER TABLE `m_keterangan_mutasi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_keterangan_pendidikan`
--
ALTER TABLE `m_keterangan_pendidikan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `m_negara`
--
ALTER TABLE `m_negara`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_pekerjaan`
--
ALTER TABLE `m_pekerjaan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `m_pln_group`
--
ALTER TABLE `m_pln_group`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_posisi_kunci`
--
ALTER TABLE `m_posisi_kunci`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_provinsi`
--
ALTER TABLE `m_provinsi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_reason`
--
ALTER TABLE `m_reason`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_satuan`
--
ALTER TABLE `m_satuan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_status_kewarganegaraan`
--
ALTER TABLE `m_status_kewarganegaraan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_status_nikah`
--
ALTER TABLE `m_status_nikah`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_suku`
--
ALTER TABLE `m_suku`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `m_title`
--
ALTER TABLE `m_title`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pemberhentian`
--
ALTER TABLE `pemberhentian`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengaturan_kpp`
--
ALTER TABLE `pengaturan_kpp`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pos_management`
--
ALTER TABLE `pos_management`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `riwayat_kalkulasi_pajak`
--
ALTER TABLE `riwayat_kalkulasi_pajak`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `user_menu_access`
--
ALTER TABLE `user_menu_access`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `data_mutasi_pajak_pegawai`
--
ALTER TABLE `data_mutasi_pajak_pegawai`
  ADD CONSTRAINT `data_mutasi_pajak_pegawai_pegawai_id_foreign` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `master_area`
--
ALTER TABLE `master_area`
  ADD CONSTRAINT `master_area_kd_region_foreign` FOREIGN KEY (`kd_region`) REFERENCES `master_region` (`kd_region`);

--
-- Ketidakleluasaan untuk tabel `master_project`
--
ALTER TABLE `master_project`
  ADD CONSTRAINT `master_project_kd_area_foreign` FOREIGN KEY (`kd_area`) REFERENCES `master_area` (`kd_area`),
  ADD CONSTRAINT `master_project_kd_region_foreign` FOREIGN KEY (`kd_region`) REFERENCES `master_region` (`kd_region`);

--
-- Ketidakleluasaan untuk tabel `riwayat_kalkulasi_pajak`
--
ALTER TABLE `riwayat_kalkulasi_pajak`
  ADD CONSTRAINT `riwayat_kalkulasi_pajak_kpp_id_foreign` FOREIGN KEY (`kpp_id`) REFERENCES `pengaturan_kpp` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `riwayat_kalkulasi_pajak_pegawai_id_foreign` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_kd_region_foreign` FOREIGN KEY (`kd_region`) REFERENCES `master_region` (`kd_region`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_kd_unit_foreign` FOREIGN KEY (`kd_unit`) REFERENCES `master_unit` (`kd_unit`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `user_menu_access`
--
ALTER TABLE `user_menu_access`
  ADD CONSTRAINT `user_menu_access_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_menu_access_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
