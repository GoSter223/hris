-- IMPORT FILE INI KE DATABASE KALIAN

INSERT INTO `m_agama` (`id`, `id_agama`, `label`) VALUES
(1, 'ISL', 'Islam');

INSERT INTO `m_alasan_berhenti` (`id`, `kode`, `name`) VALUES
(1, 'AB01', 'PHK Karena Perjanjian Bersama');

INSERT INTO `m_business_area` (`id`, `kode`, `label`) VALUES
(1, '1201', 'Non Holding');

INSERT INTO `m_company_code` (`id`, `kode`, `label`) VALUES
(1, '1200', 'Non Holding');

INSERT INTO `m_ee_group` (`id`, `kode_ee_group`, `ee_group`, `keterangan`) VALUES
(1, '0', 'Direksi', 'DIREKSI');

INSERT INTO `m_ee_subgroup` (`id`, `kode_ee_subgroup`, `ee_subgroup`, `keterangan`, `kode_ee_group`, `ee_group`) VALUES
(1, 'EES5', 'Organik Non HCMS', NULL, '0', 'Direksi');

INSERT INTO `m_gelar_belakang` (`id`, `kode`, `label`) VALUES
(1, 'GB1', 'AhT');

INSERT INTO `m_gelar_depan` (`id`, `kode`, `label`) VALUES
(1, 'GD1', 'Dra.');

INSERT INTO `m_gol_darah` (`id`, `kode`, `label`) VALUES
(1, 'GOLD1', 'A+');


INSERT INTO `m_grade` (`id`, `kode_grade`, `label`) VALUES
(1, 'GRD2', 'INTEGRATION 2');

INSERT INTO `m_jenis_alamat` (`id`, `kode`, `label`) VALUES
(1, 'JA1', 'Alamat Domisili');

INSERT INTO `m_jenis_asuransi` (`id`, `kode`, `name`) VALUES
(1, 'JA01', 'Dana Pensiun');

INSERT INTO `m_jenis_dplk` (`id`, `kode`, `jenis_dplk`) VALUES
(1, 'JDPLK1', 'DANA PENSIUN PLN');

INSERT INTO `m_jenis_kelamin` (`id`, `kode`, `label`) VALUES
(1, 'JK1', 'Male');

INSERT INTO `m_jenis_keluarga` (`id`, `id_jenis_keluarga`, `label`) VALUES
(1, '1', '1 - Istri/Suami');

INSERT INTO `m_jenis_pendidikan` (`id`, `kode`, `label`) VALUES
(1, 'Z1', 'Z1 - Otodidak / SD Tidak');

INSERT INTO `m_jenjang_jabatan` (`id`, `kode`, `label`) VALUES
(1, 'JJ2', 'MANAJEMEN MENENGAH');

INSERT INTO `m_kabupaten` (`id`, `id_kabupaten`, `id_provinsi`, `nama_kabupaten`) VALUES
(1, '1102', '11', 'Kabupaten Aceh Singkil'),
(2, '1103', '11', 'Kabupaten Aceh Selatan');

INSERT INTO `m_keterangan_mutasi` (`id`, `kode`, `name`) VALUES
(1, 'KM01', 'PKWT');

INSERT INTO `m_keterangan_pendidikan` (`id`, `kode`, `label`) VALUES
(2, 'KP1', 'Dasar Pengangkatan');

INSERT INTO `m_negara` (`id`, `kode_negara`, `nama_negara`) VALUES
(1, 'AD', 'AD - Andorra');

INSERT INTO `m_pekerjaan` (`id`, `label`) VALUES
(1, 'BELUM BEKERJA'),
(2, 'IBU RUMAH TANGGA');

INSERT INTO `m_pln_group` (`id`, `kode`, `label`) VALUES
(1, '1000', 'PT PLN (PERSERO)');

INSERT INTO `m_posisi_kunci` (`id`, `kode`, `label`) VALUES
(1, 'PK1', 'Posisi Kunci 1');

INSERT INTO `m_provinsi` (`id`, `id_provinsi`, `nama_provinsi`) VALUES
(1, '11', 'Aceh');

INSERT INTO `m_reason` (`id`, `kode`, `label`) VALUES
(1, 'RG1', 'Pengangkatan');

INSERT INTO `m_satuan` (`id`, `kode`, `label`) VALUES
(1, 'SL2', 'Weeks');

INSERT INTO `m_status_kewarganegaraan` (`id`, `kode`, `label`) VALUES
(1, 'SK1', 'WNI');

INSERT INTO `m_status_nikah` (`id`, `kode`, `label`) VALUES
(1, 'SNI1', 'Lajang');

INSERT INTO `m_suku` (`id`, `label`) VALUES
(1, 'ACEH');

INSERT INTO `m_title` (`id`, `kode`, `label`) VALUES
(1, 'T1', 'Bpk'),
(2, 'T2', 'Ibu');