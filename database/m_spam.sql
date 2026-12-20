-- Data Teknis SPAM (Keberfungsian SPAM Kab. Gorontalo Utara).
--
-- Menyimpan data teknis tiap SPAM per tahun (snapshot, kolom `tahun`).
-- Sumber awal: DATA_TEKNIS_2026.json (Excel "DATA TEKNIS 2026",
-- sheet "DATA TEKNIS KEBERFUNGSIAN SPAM KABUPATEN GORONTALO UTARA 2026").
-- Dokumen: docs/data-teknis-spam.md
--
-- id_kec / id_kelurahan adalah tautan lunak (tanpa FK) ke t_kecamatan /
-- t_kelurahan; boleh NULL (mis. Monano: Desa Juriarti belum ada di
-- t_kelurahan, dicocokkan ke kecamatan saja).
--
-- Terapkan dengan:
--   podman exec -i mysql-import-db mysql -updam_user -p'#PDAMWater!' db_pdam \
--       < database/m_spam.sql

CREATE TABLE IF NOT EXISTS `m_spam` (
    `id`                                         INT           NOT NULL AUTO_INCREMENT,
    `tahun`                                      SMALLINT      NOT NULL,
    `baris`                                      SMALLINT      DEFAULT NULL COMMENT 'Nomor baris di Excel sumber',
    `no`                                         INT           NOT NULL DEFAULT 0,
    `nama_spam`                                  VARCHAR(150)  NOT NULL,
    `titik_koordinat`                            VARCHAR(100)  DEFAULT NULL,
    `est_jarak_ibukota_prov`                     VARCHAR(50)   DEFAULT NULL,
    `dibangun_oleh`                              VARCHAR(50)   DEFAULT NULL,
    `tahun_dibangun_spam`                        SMALLINT      DEFAULT NULL,
    `lokasi_spam`                                VARCHAR(150)  DEFAULT NULL,
    `id_kec`                                     INT           DEFAULT NULL,
    `id_kelurahan`                               INT           DEFAULT NULL,
    `wilayah_pelayanan`                          TEXT          DEFAULT NULL,
    `jumlah_penduduk_jiwa_adm`                   INT           DEFAULT NULL,
    `jumlah_penduduk_jiwa_teknis`                INT           DEFAULT NULL,
    `unit_air_baku_nama_sumber`                  VARCHAR(150)  DEFAULT NULL,
    `unit_air_baku_tahun_dibangun`               SMALLINT      DEFAULT NULL,
    `unit_air_baku_kapasitas_pengambilan_l_det`  DECIMAL(16,4) DEFAULT NULL,
    `kapasitas_ipa_l_det_terpasang`              DECIMAL(16,4) DEFAULT NULL,
    `kapasitas_ipa_l_det_produksi`               DECIMAL(16,4) DEFAULT NULL,
    `kapasitas_ipa_l_det_distribusi`             DECIMAL(16,4) DEFAULT NULL,
    `kapasitas_ipa_l_det_distribusi_m3_tahun`    DECIMAL(18,4) DEFAULT NULL,
    `kapasitas_ipa_l_det_distribusi_l_det`       DECIMAL(18,10) DEFAULT NULL COMMENT 'Kolom R = Q / 31536',
    `volume_air_terjual_m3_thn`                  DECIMAL(18,4) DEFAULT NULL,
    `volume_air_terjual_l_det`                   DECIMAL(18,10) DEFAULT NULL COMMENT 'Kolom T = S / 31536',
    `idle_capacity_l_det`                        DECIMAL(18,10) DEFAULT NULL COMMENT 'Kolom U = N - R',
    `sistem_pengaliran`                          VARCHAR(50)   DEFAULT NULL,
    `nrw`                                        DECIMAL(10,6) DEFAULT NULL COMMENT 'Kolom W, fraksi 0..1',
    `nrw_distribusi_vol_terjual_distribusi`      DECIMAL(16,10) DEFAULT NULL COMMENT 'Kolom X = (R - T) / R',
    `pelayanan_unit_sr`                          INT           DEFAULT NULL,
    `pelayanan_unit_sr_aktif`                    INT           DEFAULT NULL,
    `pelayanan_unit_sr_terpasang`                INT           DEFAULT NULL,
    `lembaga_pengelola`                          VARCHAR(150)  DEFAULT NULL,
    `status_keberfungsian`                       VARCHAR(50)   DEFAULT NULL,
    `keterangan`                                 TEXT          DEFAULT NULL,
    `created_at`                                 DATETIME      DEFAULT NULL,
    `updated_at`                                 DATETIME      DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_tahun_no` (`tahun`, `no`),
    KEY `idx_tahun` (`tahun`),
    KEY `idx_kec` (`id_kec`),
    KEY `idx_kelurahan` (`id_kelurahan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Seed 12 SPAM tahun 2026 (nilai persis dari DATA_TEKNIS_2026.json).
-- INSERT IGNORE: aman dijalankan ulang, tidak menimpa perubahan pengguna.
INSERT IGNORE INTO `m_spam` (`tahun`, `baris`, `no`, `nama_spam`, `titik_koordinat`, `est_jarak_ibukota_prov`, `dibangun_oleh`, `tahun_dibangun_spam`, `lokasi_spam`, `id_kec`, `id_kelurahan`, `wilayah_pelayanan`, `jumlah_penduduk_jiwa_adm`, `jumlah_penduduk_jiwa_teknis`, `unit_air_baku_nama_sumber`, `unit_air_baku_tahun_dibangun`, `unit_air_baku_kapasitas_pengambilan_l_det`, `kapasitas_ipa_l_det_terpasang`, `kapasitas_ipa_l_det_produksi`, `kapasitas_ipa_l_det_distribusi`, `kapasitas_ipa_l_det_distribusi_m3_tahun`, `kapasitas_ipa_l_det_distribusi_l_det`, `volume_air_terjual_m3_thn`, `volume_air_terjual_l_det`, `idle_capacity_l_det`, `sistem_pengaliran`, `nrw`, `nrw_distribusi_vol_terjual_distribusi`, `pelayanan_unit_sr`, `pelayanan_unit_sr_aktif`, `pelayanan_unit_sr_terpasang`, `lembaga_pengelola`, `status_keberfungsian`, `keterangan`, `created_at`, `updated_at`) VALUES
(2026, 9, 1, 'SPAM TOLONGIO', '51N 480736.87 E  88650.62 N', '± 56 Km', 'APBN', 2008, 'DESA TOLONGIO KEC. ANGGREK', 2, 32, 'TOLONGIO, ILODULUNGA,TUTUWOTO, HIYALO OYILE', NULL, NULL, NULL, 2013, 30, 10, 0, 0, 0, 0, 0, 0, 10, 'Pompa', NULL, NULL, NULL, NULL, NULL, 'PERUMDA TIRTA GERBANG EMAS', 'Tidak Berfungsi', 'akan difungsikan kembali saat pipa transmisi diperbaiki', NOW(), NOW()),
(2026, 10, 2, 'SPAM TITIDU', '51N  491112.28 E  91522.53 N', '± 69 Km', 'STRATEGIS', 2008, 'DESA TITIDU KEC. KWANDANG', 1, 18, 'PELABUHAN,KATIALADA,JEMER, CISADANE, MOLUO, TITIDU', 15560, 1526, 'Sungai Poso', 2010, 50, 10, 10, 5, 221832, 7.034246575, 99293, 3.148560375, 2.965753425, 'Gravitasi', 0.11, 0.7021894964, 1526, 1224, 1526, 'PERUMDA TIRTA GERBANG EMAS', 'Berfungsi', NULL, NOW(), NOW()),
(2026, 11, 3, 'SPAM POSSO / KWANDANG I', '51N  491112.28 E  91522.53 N', '± 69 Km', 'STRATEGIS', 2010, 'DESA POSSO KEC. KWANDANG', 1, 17, 'POSSO,BULALO,ALATA,LEBOTO, MOOTINELO, MOLINGKAPOTO, MOLSEL, BOTU NGOBUNGO', 13564, 1373, 'Sungai Poso', 2018, 50, 5, 5, 5, 111578, 3.53811517, NULL, NULL, 1.46188483, 'Pompa', 0.55, NULL, 1226, NULL, 1373, 'PERUMDA TIRTA GERBANG EMAS', 'Berfungsi', NULL, NOW(), NOW()),
(2026, 12, 4, 'SPAM KWANDANG II', '51N  489854.44 E  90041.58 N', '± 62 Km', 'DAK', 2023, 'DESA POSSO KEC. KWANDANG', 1, 17, NULL, NULL, NULL, 'Sungai Poso', 2018, 50, 20, 0, 0, 0, 0, 0, 0, 20, 'Gravitasi', NULL, NULL, NULL, NULL, NULL, 'PERUMDA TIRTA GERBANG EMAS', 'Tidak Berfungsi', 'akan difungsikan tahun 2026', NOW(), NOW()),
(2026, 13, 5, 'SPAM IKK SUMALATA / BULONTIO BARAT', '51N  434848.75 E  107637.67 N', '± 125 Km', 'STRATEGIS', 2009, 'DESA MEBONGO KEC. SUMALATA', 8, 89, 'MEBONGO,BULONTIO BARAT,BULONTIO TIMUR', 4050, 784, 'Sungai Mebongo, Sungai Buloila', 2009, 10, 10, 5, 5, 119783, 3.798294013, 104362, 3.309297311, 6.201705987, 'Pompa', 0.12, 0.1287411402, 784, 450, 784, 'PERUMDA TIRTA GERBANG EMAS', 'Berfungsi', NULL, NOW(), NOW()),
(2026, 14, 6, 'SPAM BULOILA', '51N 419832.28 E  109195.11 N', '± 153 Km', 'APBN', 2017, 'DESA TUMBA UTARA KEC. BULOILA', 8, 92, 'TUMBA,LELALATO,BULOILA', 3728, 722, 'Sungai Tumba', 2016, 20, 20, 8, 8, 195602, 6.202498732, 50663, 1.606513191, 13.79750127, 'Gravitasi', 0.74, 0.7409893559, 722, 511, 722, 'PERUMDA TIRTA GERBANG EMAS', 'Berfungsi', NULL, NOW(), NOW()),
(2026, 15, 7, 'SPAM TOLINGGULA', '51N 403125.46 E  110174.64 N', '± 166 Km', 'APBN', 2009, 'DESA ILOTUNGGULA KEC. TOLINGGULA', 10, 105, 'ILOTUNGGULA,TOLINGGULA ULU, TOLITEJAYA, TOLINGGULA TENGAH, MOLANGGA, ILOMANGGA, TOL PANTAI.', 10824, 1678, 'Sungai Tolinggula', 2010, 35, 10, 8, 8, 182214, 5.777968037, 118499, 3.75757864, 4.222031963, 'Pompa', 0.34, 0.3496712657, 1678, 1173, 1678, 'PERUMDA TIRTA GERBANG EMAS', 'Berfungsi', NULL, NOW(), NOW()),
(2026, 16, 8, 'SPAM IKK ANGGREK / ILANGATA', '51N  474683.14 E  93315.42 N', '± 64 Km', 'APBN', 2009, 'DESA ILANGATA KEC. ANGGREK', 2, 24, 'IBARAT,ILANGATA,', 7167, 542, 'Sungai Anggrek', 2017, 3, 10, 3, 3, 63205, 2.004217402, 36994, 1.173072045, 7.995782598, 'Pompa', 0.41, 0.4146982043, 542, 191, 542, 'PERUMDA TIRTA GERBANG EMAS', 'Berfungsi', NULL, NOW(), NOW()),
(2026, 17, 9, 'SPAM ATINGGOLA', '51N 511694.3 E  100692.02 N', '± 102 Km', 'APBN', 2016, 'DESSA OLUHUTA KEC. ATINGGOLA', 3, 42, 'INTERKONEKSI KECAMATAN ATINGGOLA & KECAMATAN GENTUMA RAYA', 12249, 1366, 'Sungai Sigaso', 2016, 40, 20, 7, 7, 132005, 4.185851091, 126121, 3.999270675, 15.81414891, 'Gravitasi', 0.4, 0.04457406916, 1366, 1025, 1366, 'PERUMDA TIRTA GERBANG EMAS', 'Berfungsi', NULL, NOW(), NOW()),
(2026, 18, 10, 'SPAM MONANO', NULL, NULL, 'APBN', 2010, 'DESA JURIATI KEC. MONANO', 6, NULL, 'MONANO,.ZURIATI,MONAS,TUDI, MOKONOU, PILOHULATA', 7164, 887, 'Sungai juriati', 2010, 30, 5, 5, 5, 77090, 2.444507864, 128539, 4.075944952, 2.555492136, 'Pompa', 0.02, -0.6673887664, 887, 662, 887, 'PERUMDA TIRTA GERBANG EMAS', 'Berfungsi', NULL, NOW(), NOW()),
(2026, 19, 11, 'SPAM GENTUMA', NULL, NULL, 'APBN', 2010, 'DESA MOTOMINGO KEC. GENTUMA RAYA', 5, 65, 'MOTOMINGO,MOLONGGOTA, GENTUMA, BOHUSAMI, PASALAE, KATAPANG,NANATI', 10171, 1129, 'sungai motomingo', 2010, 20, 10, 4, 4, 210863, 6.686421867, 58784, 1.864028412, 3.313578133, 'Pompa', 0.23, 0.721221836, 1129, 303, 1129, 'PERUMDA TIRTA GERBANG EMAS', 'Berfungsi', NULL, NOW(), NOW()),
(2026, 20, 12, 'SPAM BIAWU', '51N 413930.46 E  107164.52 N', '± 196 Km', 'APBN', 2016, 'DESA DIDINGGA KEC. BIAU', 4, 51, 'DIDINGGA,BUALO,OMUTO,BIAU, WINDU,TOPI', 5672, 560, 'Sungai Didingga', 2016, 35, 20, 7, 7, 176749, 5.604674023, 112861, 3.578798833, 14.39532598, 'Gravitasi', 0.36, 0.3614617339, 560, 419, 560, 'PERUMDA TIRTA GERBANG EMAS', 'Berfungsi', NULL, NOW(), NOW());
