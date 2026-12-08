-- Tabel Penandaan Area Operasi (Laki-laki & Perempuan) RSIA IBI
-- Menyimpan metadata tindakan pra-operasi beserta data coretan (JSON) & hasil gambar penanda area operasi

CREATE TABLE IF NOT EXISTS `penandaan_area_operasi` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_rawat` varchar(17) NOT NULL,
  `tanggal` datetime NOT NULL COMMENT 'Tanggal & Jam Operasi',
  `ruangan` varchar(100) DEFAULT NULL,
  `berat_badan` varchar(20) DEFAULT NULL,
  `prosedur` varchar(255) DEFAULT NULL,
  `diagnosa_medik` varchar(255) DEFAULT NULL,
  `jenis_operasi` varchar(150) DEFAULT NULL,
  `kd_dokter` varchar(20) NOT NULL COMMENT 'Dokter Operator',
  `nip` varchar(20) DEFAULT NULL COMMENT 'Petugas/Perawat Pencatat',
  `jenis_kelamin_diagram` enum('L','P') NOT NULL DEFAULT 'P' COMMENT 'Diagram yang ditandai (L=Laki-laki, P=Perempuan)',
  `koordinat_penanda` longtext DEFAULT NULL COMMENT 'JSON vector strokes penandaan',
  `gambar_penanda` longtext DEFAULT NULL COMMENT 'Hasil gambar diagram + tanda (Base64 Data URI)',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_penanda_no_rawat` (`no_rawat`),
  KEY `idx_penanda_kd_dokter` (`kd_dokter`),
  KEY `idx_penanda_tanggal` (`tanggal`),
  CONSTRAINT `penandaan_area_operasi_ibfk_1` FOREIGN KEY (`no_rawat`) REFERENCES `reg_periksa` (`no_rawat`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `penandaan_area_operasi_ibfk_2` FOREIGN KEY (`kd_dokter`) REFERENCES `dokter` (`kd_dokter`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
