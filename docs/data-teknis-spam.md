# Data Teknis SPAM (Billing)

Status: **sudah dikerjakan** 2026-12-21. Halaman `/billing/spam`.

Mendigitalkan Excel **"DATA TEKNIS 2026"** (sheet *DATA TEKNIS KEBERFUNGSIAN
SPAM KABUPATEN GORONTALO UTARA 2026*, 12 SPAM) menjadi tabel `m_spam` di
sistem **Billing**. Sebelumnya `db_pdam` sama sekali tidak punya data/kolom
SPAM; angka Excel tidak bisa dihitung dari `m_pelanggan` / `t_tagihan`
(basisnya beda: SR terpasang Excel 10.567 vs pelanggan DB 10.360, SR aktif
5.958 vs 5.689; `t_tagihan.pemakaian_air` varchar kotor).

## 1. DDL tabel baru

Terapkan manual:

```bash
podman exec -i mysql-import-db mysql -updam_user -p'#PDAMWater!' db_pdam \
    < database/m_spam.sql
```

File SQL berisi `CREATE TABLE IF NOT EXISTS m_spam` + seed 12 baris tahun
2026 (`INSERT IGNORE`, aman dijalankan ulang). Salinan skema:

| Kolom | Tipe | Excel | Catatan |
|---|---|---|---|
| `id` | INT PK AI | | |
| `tahun` | SMALLINT | | snapshot per tahun; unik bersama `no` |
| `baris` | SMALLINT | | baris asli Excel (9–20) |
| `no` | INT | A | |
| `nama_spam` | VARCHAR(150) | B | wajib |
| `titik_koordinat` | VARCHAR(100) | C | teks UTM "51N ... E ... N" |
| `est_jarak_ibukota_prov` | VARCHAR(50) | D | teks "± 56 Km" |
| `dibangun_oleh` | VARCHAR(50) | E | |
| `tahun_dibangun_spam` | SMALLINT | F | |
| `lokasi_spam` | VARCHAR(150) | G | teks asli |
| `id_kec` | INT NULL | | tautan lunak ke `t_kecamatan.id_kec` |
| `id_kelurahan` | INT NULL | | tautan lunak ke `t_kelurahan.id_kelurahan` |
| `wilayah_pelayanan` | TEXT | H | |
| `jumlah_penduduk_jiwa_adm` | INT NULL | I | |
| `jumlah_penduduk_jiwa_teknis` | INT NULL | J | |
| `unit_air_baku_nama_sumber` | VARCHAR(150) | K | |
| `unit_air_baku_tahun_dibangun` | SMALLINT NULL | L | |
| `unit_air_baku_kapasitas_pengambilan_l_det` | DECIMAL(16,4) | M | |
| `kapasitas_ipa_l_det_terpasang` | DECIMAL(16,4) | N | |
| `kapasitas_ipa_l_det_produksi` | DECIMAL(16,4) | O | |
| `kapasitas_ipa_l_det_distribusi` | DECIMAL(16,4) | P | |
| `kapasitas_ipa_l_det_distribusi_m3_tahun` | DECIMAL(18,4) | Q | |
| `kapasitas_ipa_l_det_distribusi_l_det` | DECIMAL(18,10) | R | turunan = Q / 31536 |
| `volume_air_terjual_m3_thn` | DECIMAL(18,4) | S | |
| `volume_air_terjual_l_det` | DECIMAL(18,10) | T | turunan = S / 31536 |
| `idle_capacity_l_det` | DECIMAL(18,10) | U | turunan = N − R |
| `sistem_pengaliran` | VARCHAR(50) | V | |
| `nrw` | DECIMAL(10,6) | W | fraksi 0..1 (0.11 = 11%) |
| `nrw_distribusi_vol_terjual_distribusi` | DECIMAL(16,10) | X | turunan = (R − T) / R; NULL jika R = 0 |
| `pelayanan_unit_sr` | INT NULL | Y | |
| `pelayanan_unit_sr_aktif` | INT NULL | Z | |
| `pelayanan_unit_sr_terpasang` | INT NULL | AA | |
| `lembaga_pengelola` | VARCHAR(150) | AB | |
| `status_keberfungsian` | VARCHAR(50) | AC | Berfungsi / Tidak Berfungsi |
| `keterangan` | TEXT | AD | |
| `created_at`, `updated_at` | DATETIME | | |

Tanpa foreign key (konsisten tabel akses lama); `id_kec`/`id_kelurahan` boleh
NULL.

## 2. Relasi

- `id_kec` -> `t_kecamatan.id_kec`
- `id_kelurahan` -> `t_kelurahan.id_kelurahan`

Pemetaan awal dari `lokasi_spam`:

| SPAM | id_kec | id_kelurahan |
|---|---|---|
| Tolongio | 2 Anggrek | 32 Tolongio |
| Titidu | 1 Kwandang | 18 Titidu |
| Posso / Kwandang I | 1 Kwandang | 17 Poso |
| Kwandang II | 1 Kwandang | 17 Poso |
| IKK Sumalata / Bulontio Barat | 8 Sumalata | 89 Mebongo |
| Buloila | 8 Sumalata | 92 Tumba (teks: DESA TUMBA UTARA KEC. BULOILA) |
| Tolinggula | 10 Tolinggula | 105 Ilotunggulo |
| IKK Anggrek / Ilangata | 2 Anggrek | 24 Ilangata |
| Atinggola | 3 Atinggola | 42 Oluhuta |
| Monano | 6 Monano | NULL (Desa Juriarti tidak ada di `t_kelurahan`; terdekat Zuriyati 77) |
| Gentuma | 5 Gentuma Raya | 65 Motomingo |
| Biawu | 4 Biau | 51 Didingga |

Catatan: `Buloila` bukan kecamatan di `t_kecamatan` (ada kelurahan Buloila
id 82 di kec. Sumalata); `Buloila` di data lama juga tidak ada di
`t_kelurahan`. `wilayah_pelayanan` berisi daftar desa lintas kecamatan
(mis. Sumalata juga melayani Sumalata Timur), jadi disimpan teks, bukan
tabel relasi.

## 3. Rumus turunan (dihitung ulang saat simpan)

Di `Billing\Spam::master()`, sama persis dengan rumus Excel:

- R = Q / 31536
- T = S / 31536
- U = N − R
- X = (R − T) / R, NULL bila R = 0

Total di tabel/PDF memakai aturan Excel: SUM untuk kolom angka, AVERAGE
(abaikan NULL) untuk W (`nrw`) dan X.

## 4. Data quirks dari sumber

- Baris 1 SPAM TOLONGIO dan 4 SPAM KWANDANG II: banyak sel kosong; N=0/10/20
  dengan Q=0 sehingga R=0 dan U=N.
- Titidu & Posso/Kwandang I di Excel menggabung sel S10:S11, T10:T11,
  X10:X11, Z10:Z11. Nilai gabungan tersimpan di Titidu (S=99293); Posso
  dibiarkan NULL pada S/T/X/z_aktif; Y (SR) Posso = 1226, X10 dihitung dari
  (R10+R11−T10)/(R10+R11) = 0.7021894964.
- Monano: X = −0.6673887664 (negatif, nilai asli Excel; vol terjual >
  distribusi), NRW W = 0.02. Koordinat, jarak, penduduk, tahun air baku
  NULL.
- Gentuma: koordinat & jarak NULL.

## 5. Modul

- URL: `/billing/spam` (route eksplisit); endpoint AJAX autoRoute
  `/Billing/Spam/{data,ringkasan,new,edit,master,modal_export_pdf,export_pdf,export_excel}`.
- Menu: grup **Data Master** (admin-only) -> *Data Teknis SPAM*.
  `'billing/spam'` didaftarkan di `sistem_prefix_admin()`; sistemnya ikut
  prefix `'billing'` di `sistem_peta_prefix()`. Non-admin ditolak 307.
- Kolom `no` otomatis: saat tambah = nomor terbesar tahun itu + 1 (field
  di form read-only; saat edit tidak berubah).
- Fitur: filter tahun, tabel 31 kolom mirip Excel + baris TOTAL, modal
  tambah/edit (kecamatan -> kelurahan terfilter), hapus, export PDF A3
  landscape via mPDF (`WRITEPATH . 'mpdf_temp'`; kop tengah lewat flag
  `kopCenter => true` di `pdf/landscape.php`), export Excel
  (`/Billing/Spam/export_excel?tahun=`, tombol *Excel* di toolbar) memakai
  `App\Libraries\XlsxWriter` (ZipArchive, tanpa PhpSpreadsheet): 30 kolom
  A..AD, header 2 baris merged, baris TOTAL, format 2 desimal/4 desimal/%.

## 6. Hasil uji 2026-12-21

- `podman exec pudam-ekas-app php -l` semua file baru: OK.
- Login `admin01`: `/billing/spam` 200; `/Billing/Spam/data` 12 baris
  (select kolom ditulis eksplisit: Hermawan\DataTables salah urai
  `m_spam.*` — hanya kolom terakhir terbaca — dan alias tabel `m_spam s`
  membuatnya membaca tabel `s`);
  `/Billing/Spam/ringkasan?tahun=2026` cocok dengan total JSON
  (penduduk teknis 10567, IPA produksi 62, vol terjual 836116, NRW 32.80%,
  NRW distribusi 31.07%, SR aktif 5958).
- Insert uji (Q=10, S=15768, N=20) -> R=0.000317, T=0.5, U=19.99968,
  X=−1575.8; update & hapus OK, data kembali 12 baris.
- `export_pdf?tahun=2026` 200 `application/pdf` 137 KB (setelah kop
  center).
- `export_excel?tahun=2026` 200 `application/vnd.openxmlformats-*`
  6371 byte; semua XML dalam zip valid, baris 1 judul, 2-3 header, 12
  data, 16 TOTAL (I=90149, J=10567, S=836116, W=0.328, X=0.3107).
- Kolom Titik Koordinat di tabel: link ke Google Maps. Format asli
  `51N <E> E <N> N` (UTM zona 51N) dikonversi ke lat/lon WGS84 di JS
  (`utmKeLatLon`/`mapsUrl`); format `lat,lon` juga didukung; selain itu
  teks biasa.
- Login `admin04` (loket, non-admin): `/billing/spam` 307,
  `/Billing/Spam/data` 303 (ditolak).
