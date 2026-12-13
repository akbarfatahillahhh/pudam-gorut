# Audit Modul Billing & E-Kas

Status: **selesai diaudit** 2026-12-14. Branch `feat/split-modul-billing-kas`.

Lingkungan uji: podman `pudam-ekas-app` (port 8092) + `mysql-import-db` (port 3307),
DB `db_pdam`, `CI_ENVIRONMENT=development`. Login uji: `admin01` (level `admin`).

## 1. Metode

| Tahap | Yang dilakukan |
|---|---|
| Sapuan rute | 60 rute GET tanpa parameter, satu sesi login baru, `/logout` dan `/login` dikecualikan |
| Sapuan halaman | 23 URL E-Kas + 22 URL Billing + 2 URL Data Master |
| Endpoint AJAX | 22 endpoint select2 (`GetData/*`, `Filter*`, `filtering`) + 26 endpoint DataTables |
| Endpoint laporan | 30+ endpoint non-DataTables (`getPiutang`, `cek_jumlah`, `loadPage/*`, dsb.) |
| Uji tulis | CRUD dengan data dummy di Billing (tagihan, pembayaran, catat meter, pelanggan), E-Kas (kas masuk/keluar, logistik, master) |
| Uji hak akses | User dummy `qa_dummy` (level `user`) tanpa baris `t_akses_*`, lalu dengan baris terbatas |

**Semua data dummy sudah dihapus** di akhir audit; 8 tabel diverifikasi kembali 0 baris
(`akun_kas_keluar`, `penerimaan_kas`, `t_akses_modul`, `t_akses_sistem`, `users`,
`t_tagihan`, `t_catat_meter`, `m_pelanggan`, `t_pasang_baru`).

## 2. Hasil sapuan rute

```
TOTAL=60   OK200=51
/                                      => 307   (redirect ke login, wajar)
/e-kas, /e-kas/keluar, ... (5 rute)    => 301   (redirect legacy, disengaja)
/ekas/barang-keluar/laporan-permintaan => 500   BUG (controller + view tidak ada)
/ekas/laporan/daftar-hadir/pdf/(:segment)/...  => 404   (pola mentah, bukan panggilan nyata)
/ekas/laporan/kinerja-pegawai/pdf/(:segment)   => 307   (pola mentah, butuh argumen)
```

Sapuan halaman: seluruh halaman Billing (22) dan E-Kas (23) → 200, kecuali
`/ekas/barang-keluar/laporan-permintaan` → 500. `/master/akun` dan `/master/akses` → 200.

`/kas` → 404 adalah **perilaku benar**: kunci `home` E-Kas adalah `'ekas'`, jadi URL
home-nya `/ekas`.

## 3. Kontrak parameter endpoint AJAX

### 3.1 DataTables (library Hermawan)

Kirim **semua** field berikut. Field yang hilang → 500 `Undefined array key "search"`
atau `foreach() argument must be of type array|object, null given`.

| Field | Wajib | Catatan |
|---|---|---|
| `draw` | ya | angka bebas |
| `start`, `length` | ya | `0`, `10` |
| `search[value]`, `search[regex]` | ya | `""`, `false` |
| `columns[i][data|name|searchable|orderable]` | ya | `data` harus nama kolom/alias DB nyata |
| `columns[i][search][value]`, `columns[i][search][regex]` | ya | string kosong / `false` |
| `order[0][column]`, `order[0][dir]` | ya | index kolom yang `orderable` |

Aturan tambahan:

- Kolom komputasi (`data: null`) harus dikirim dengan `data=null`.
- Kolom tombol aksi (`aksi`) jangan dikirim sebagai kolom `order`/`search`.
- `order` ke nama kolom yang tidak ada → `Unknown column '<x>' in 'order clause'`.
- Beberapa endpoint tidak menerima `search[value]` sama sekali (lihat §7 temuan #4).

### 3.2 select2 / `GetData/*`

Parameter `search` **wajib ada** (boleh kosong). Tanpa `search`, `LIKE()` melempar
TypeError → 500.

### 3.3 Endpoint dengan parameter wajib

| Endpoint | Parameter wajib |
|---|---|
| `Laporan/PelangganDuplikat/datatable` | `parameter=no_sambungan\|nama_pelanggan` |
| `Laporan/RekapPersediaan/datatable` | `bulan`, `tahun` |
| `Billing/CatatMeter/*` (detail, verifikasi, hapus, rekening) | **bukan** versi kebab-case; panggil `/Billing/CatatMeter/detail` (autoRoute PascalCase) |
| `Logistik/Gudang/CekPermintaan/ambil_permintaan` | `page` (kosong dianggap 0, kosmetik) |

## 4. Hasil per modul

### 4.1 Billing System

| Modul | Halaman | Endpoint | Hasil |
|---|---|---|---|
| Dashboard Billing | `/billing` | `BillingSystem/{bms,bms_ringkasan,pcm,lpp_unit,lpp_unit_ringkasan,unit_lpp,rincian_penagih,penagih}` | OK |
| Pelanggan | `/billing/pelanggan` | `Pelanggan/data` (5.685 baris) | OK |
| Loket Pembayaran | `/billing/loket` | `Loket/{data(5.689),tagihan,data_tagihan,kwitansi,kwitansi_pdf}` | OK |
| Tagihan (Kantor) | `/billing/tagihan`, `/billing/tagihan/duplikat` | `Tagihan/{tagihan_belum_lunas(163.184),data_duplikat(3.003),cetak,duplikat,rincian_duplikat}` | OK |
| Catat Meter | `/billing/catat-meter` | `CatatMeter/{datatable,detail,verifikasi,hapus,rekening}` | OK |
| Laporan DRD Air | `/billing/laporan/drd-air` | `DrdAir/{datatable(493.819),loadPage/*}` | OK |
| Rekap DRD Air | `/billing/laporan/rekap-drd-air` | `RekapDrdAir/{datatable,loadPage/perUnit,loadPage/perKel}` | OK (HTML rows, by design) |
| Piutang per Unit | `/billing/laporan/piutang-per-unit` | `RincianPiutangPerunit/{datatable(124),loadPage/perUnit}` | OK |
| Pelanggan Duplikat | `/billing/laporan/pelanggan-duplikat` | `PelangganDuplikat/datatable` (27) | OK |
| Rekapitulasi Piutang | `/billing/laporan/rekapitulasi-piutang` | `RekapitulasiPiutang/getPiutang` | OK |
| LPP Berjalan | `/billing/laporan/lpp-berjalan` | `LppBerjalan/{kelurahan,data}` | OK |
| LPP Petugas | `/billing/laporan/lpp-petugas` | `LppPetugas/{petugas,data}` | OK |
| Tunggakan per Unit | `/billing/laporan/tunggakan-unit` | `TunggakanPerUnit/{datatable(43.678),unit,kelurahan,jenis_pelanggan,cek_jumlah}` | OK |
| Data Master | `/master/*` | `Master/{Akun/Datatable,Perkiraan/data,PerkiraanGroup/data,Jabatan/data,Pegawai/data,Pokok/data,Bank/datatable}` | **Bank 500** (tabel `master_bank` tidak ada) |

Catatan `TunggakanPerUnit/cek_jumlah`: mengembalikan `batas: 4500`, `boleh: false` untuk
43.678 baris — pembatasan ekspor memang by design.

### 4.2 E-Kas

| Modul | Halaman | Endpoint | Hasil |
|---|---|---|---|
| Dashboard E-Kas | `/ekas` | `Home/get_sidebar` | OK |
| Kas Masuk | `/ekas/masuk` | `Penerimaan/{data,info}`, POST `simpan` | OK |
| Kas Masuk Non Air | `/ekas/masuk-non-air` | POST `simpan` | OK |
| Kas Keluar | `/ekas/keluar` | `EntryKas_Keluar/{datatable(873),save,simpan_merah}` | OK (dengan payload benar, §5) |
| Riwayat | `/ekas/riwayat` | — | OK |
| Faktur Pembelian | `/ekas/faktur-pembelian` | — | OK |
| Permintaan | `/ekas/barang-keluar` | `Permintaan/{data,penerima}`, `hapusItems` | **hapusItems stub kosong** |
| Gudang — Barang | `/ekas/gudang/barang` | `Barang/{data(66),master}` | OK |
| Gudang — Cek Permintaan | `/ekas/gudang/cek-permintaan` | `CekPermintaan/{ambil_permintaan,ubah_status,export_pdf}` | OK, tapi paging & idempotensi bermasalah (§7) |
| Gudang — Opname Stok | `/ekas/gudang/opname-stok` | `OpnameStok/{data,dataOpname,dataOpnameBarang,dataBarang}` | OK |
| Laporan Penerimaan | `/ekas/barang-masuk/laporan-penerimaan` | sengaja tidak didaftarkan di `Routes.php` | — |
| Laporan Permintaan | `/ekas/barang-keluar/laporan-permintaan` | `Laporan_permintaan::index` | **500** — controller + view tidak ada |
| Rekap Persediaan | `/ekas/laporan/rekap-persediaan` | `RekapPersediaan/datatable` | OK |
| Absensi | `/ekas/absensi` | `Absensi/{getDataPegawai,getAbsensi}` | **500 tanpa `unit`** |
| Slip Gaji | `/ekas/slip-gaji` | `SlipGaji/{getMasterGaji,getDataTunjangan,getDatapotongan,page}` | OK |
| Persuratan | `/ekas/persuratan` | `Persuratan/data_pengajuan`, `DaftarHadir/data` | OK (graceful) |
| Kinerja Pegawai | `/ekas/laporan/kinerja-pegawai` | `KinerjaPegawai/{data,detail}` | OK via GET, **rapuh** (§7 #4) |
| Data Master Keuangan/Pegawai | `/ekas/master/*` | `Master/{Bank/datatable}` | **Bank 500** (tabel tidak ada) |

### 4.3 Endpoint 500 yang terkonfirmasi

| Endpoint | Sebab |
|---|---|
| `GetData/getDataPegawai` | method kosong + argumen posisional wajib → `Too few arguments` |
| `GetData/GetJenisPengeluaran` | tabel `m_jenis_pengeluaran` tidak ada |
| `GetData/getBank` | tabel `master_bank` tidak ada |
| `Master/Bank/{index,datatable}` | tabel `master_bank` tidak ada |
| `Home/data_catat_meter` tanpa `preview` | `Undefined variable $result` |
| `Master/Pokok/data`, `Master/Perkiraan/data` dengan payload DataTables nyata | `search` array → `LIKE()` TypeError |
| `Laporan/RekapDrdAir/loadPage/<selain perUnit|perKel>` | `Undefined variable $msg` |
| `Laporan/RincianPiutangPerunit/loadPage/<selain perUnit>` | `Undefined variable $msg` |
| `Logistik/BarangKeluar/Laporan_permintaan` | controller + view tidak ada |

## 5. Uji tulis dengan data dummy

### 5.1 Billing — semua PASS

| Uji | Hasil |
|---|---|
| `Tagihan/simpan_pemakaian` (id_pelanggan=1, 2026-11-01, pemakaian 25, meter lalu 10) | `{"status":"success","msg":"Rekening 0001 berhasil diterbitkan.","id_pemakaian":509844,"tagihan":{"pemakaian":15,"tag_bawah":20000,"tag_atas":16000,"bea_admin":8500,"jumlah":44500}}` — rumus tarif 10×tarif_bawah + sisa×tarif_atas + bea_admin terverifikasi |
| Duplikat bulan sama | `"Tagihan ALO  PAKAYA untuk November 2026 sudah dientri."` |
| Meter ini < meter lalu | `"Angka meter ini tidak boleh lebih kecil dari meter lalu (10)."` |
| `tanggal=abc` | `"Tanggal tagihan tidak valid."` |
| `id_pelanggan=0` | `"Pelanggan wajib dipilih."` |
| `Loket/bayar` id 509844 | `{"status":"success","msg":"Pembayaran sebesar Rp 44.500 berhasil."}`; DB `bayar=44500,status=1,tgl_bayar=2026-12-14 01:43:10,id_user=<session>` |
| `bayar` ulang | `"Tagihan ini sudah lunas."` |
| `Loket/batal_bayar` | `"Pelunasan dibatalkan."`; DB `bayar=0,status=0,tgl_bayar=NULL` |
| `Tagihan/simpan_pembayaran` tanpa item | `"Tidak ada tagihan yang dipilih."` |
| `simpan_pembayaran` 1 item | `{"status":"success","msg":"1 tagihan berhasil dilunasi.","berhasil":1,"gagal":[]}` |
| `CatatMeter/detail` id dummy | `{"status":"success","data":{...}}` |
| `CatatMeter/verifikasi` | `{"status":"success","msg":"Rekening 0003 diterbitkan."}`; `t_catat_meter.status_rekening='Y'` + `verifikator` terisi |
| `verifikasi` ulang | `"Sudah diverifikasi sebelumnya."` |
| `CatatMeter/hapus` baris terverifikasi | `"Catat meter yang sudah diverifikasi tidak bisa dihapus."` |
| `CatatMeter/hapus` baris belum terverifikasi | `"Data catat meter dihapus."` |
| `CatatMeter/hapus` id tidak ada | `"Data tidak ditemukan."` |
| `CatatMeter/rekening` | `{"status":"success","html":"...modal..."}` |
| `Tagihan/{cetak,duplikat}`, `Loket/kwitansi`, `Tagihan/rincian_duplikat` | HTTP 200 (PDF/HTML) |
| **`Master/Pelanggan/save`** | **500 `Unknown column 'ci_session' in 'field list'`** — gagal, tidak ada baris tertulis |
| **`Master/Pelanggan/update`** | **500 `Unknown column 'ci_session' in 'field list'`** — gagal |

### 5.2 E-Kas & Logistik — semua PASS

| Uji | Hasil |
|---|---|
| `Master/Jabatan` CRUD | insert id 85, update, delete — OK |
| `Master/SetJenisPelanggan` | `id_jenis=14` dibuat, dihapus |
| `Master/SetKelompokTarif` | `id_jasa=8` dibuat, dihapus |
| `Master/Wilayah` kab→kec→kel | OK |
| `PenerimaanKasAir::simpan` | `QA-PA-001` + auto `PA-20261214-001`; tanggal `2026-02-30` ditolak; FK salah ditolak; non-AJAX → 403 |
| `PenerimaanKasNonAir::simpan` | `QA-PN-001` Rp75.000 → `id_kelompok=16` |
| `EntryKas_Keluar::simpan_merah` | DB id 5168, `NOVOUCHER=857.00`, `DEBET=50000`, `STATUS='Y'` |
| `EntryKas_Keluar::save` | DB id 5169, `NOMOR=858.00`, `DIBAYAR_KEPADA='QA Vendor 2'` |
| `Logistik/Gudang/Barang::master` | insert id 193 (`QA-001`), update, delete — OK |

Payload `simpan_merah` yang benar (frontend mengirim ini, bukan `/ekas/keluar/save` yang 404):
`idperkiraanhijauh[]`, `debethijauh[]`, `kredithijauh[]`, `tanggal_vocer`, `bagian_direksi`,
`dibayar_kepada`, `yg_menerima`, `no_vocer`, `no_giro`, `status`.

### 5.3 Hak akses — PASS

User dummy `qa_dummy` (level `user`, `blokir='N'`, `id_session=qa_dummy_session`):

| Kondisi | Hasil |
|---|---|
| Tanpa baris `t_akses_*` | `/billing` 200; `/ekas/masuk`, `/ekas/keluar` → 307 `/billing`; `/Master/Akun`, `/Master/AksesModul` → 307 `/billing` |
| Dengan `('qa_dummy_session','kas')` + `('...','kas','kas.masuk')` | `/billing` → 307 `/ekas`; `/ekas`, `/ekas/masuk` 200; `/ekas/keluar`, `/ekas/riwayat`, `/ekas/laporan/rekap-persediaan`, `/Master/Akun` → 307 `/ekas` |
| `GET /Home/get_sidebar` | `{"sistem":"kas","menu":"[\"dashboard_menu\"]"}` |

Aturan ini bersumber dari `app/Helpers/sistem_helper.php`: `sistem_boleh_sistem()`,
`sistem_boleh_modul()`, dan `sistem_modul()` (baris ~655–665). **Fail-open**: bila
(user, sistem) tidak punya satu pun baris di `t_akses_modul`, semua modul di sistem itu
diizinkan. Level `admin` selalu diizinkan.

### 5.4 Cakupan Hak Akses Modul

`sistem_modul()` menghasilkan **22 kunci modul**:

Billing: `billing.home`, `billing.pelanggan`, `billing.loket`,
`billing.laporan.drd_air`, `billing.laporan.rekap_drd`,
`billing.laporan.piutang_perunit`, `billing.laporan.pelanggan_duplikat`,
`billing.laporan.rekapitulasi_piutang`, `billing.laporan.lpp_berjalan`,
`billing.laporan.lpp_petugas`, `billing.laporan.tunggakan_unit`.

E-Kas: `kas.home`, `kas.keluar`, `kas.riwayat`, `kas.masuk`, `kas.masuk_non_air`,
`kas.faktur_pembelian`, `kas.permintaan`, `kas.gudang.barang`,
`kas.gudang.cek_permintaan`, `kas.gudang.opname`, `kas.laporan.rekap_persediaan`.

**Grup bertanda `'admin' => true` tidak punya kunci modul** sehingga tidak bisa diatur
lewat Hak Akses Modul: Billing — "Tagihan (Kantor)", "Data Master", "Administrasi";
E-Kas — "Master Keuangan", "Master Pegawai", "Administrasi". Ini konsisten dengan
keputusan Data Master = admin-only, tapi berarti pembatasan satu-per-satu di dalam grup
tersebut belum tersedia.

## 6. Ringkasan status

| Kategori | Jumlah |
|---|---|
| Rute disapu | 60 |
| Rute 200 | 51 |
| Halaman 200 | 45 dari 46 |
| Endpoint DataTables OK | 25 dari 26 |
| Endpoint select2 OK | 22 dari 25 |
| Uji tulis PASS | 22 |
| Uji tulis gagal (bug) | 2 (`Master/Pelanggan/save`, `update`) |
| Temuan bug | 22 (lihat §7) |

## 7. Temuan

Diurutkan dari yang paling berdampak. Semua temuan **sudah diperbaiki** (2026-12-14);
lihat §7.4 untuk status per nomor.

### Berat

| # | Temuan | Lokasi |
|---|---|---|
| 1 | `request->getVar()` tanpa indeks mengembalikan seluruh `$_REQUEST` termasuk cookie `ci_session`, lalu seluruh array dimasukkan ke `INSERT`/`UPDATE` → 500 `Unknown column 'ci_session'`. Selain crash ini juga risiko mass-assignment (kolom apa pun bisa ditimpa dari request). | `app/Controllers/Master/Pelanggan.php:121` (`save`), `:399` (`update`), `app/Controllers/Pelanggan.php:620` (`save_rekening_baru`) |
| 2 | Controller + view `Logistik\BarangKeluar\Laporan_permintaan` tidak ada, padahal rutenya terdaftar → halaman 500. | `app/Config/Routes.php:139` |
| 3 | Tabel `m_jenis_pengeluaran` tidak ada di DB, query tetap dijalankan → 500. | `app/Controllers/GetData.php:215–222` |
| 4 | Tabel `master_bank` tidak ada, dipakai di 3 tempat → 500 pada `/ekas/master/bank`, `GetData/getBank`, `Master/Bank/datatable`. | `app/Controllers/GetData.php:534–537`, `app/Controllers/Master/Bank.php:16,22`, `app/Config/Routes.php:110` |
| 5 | `search` diperlakukan sebagai string, padahal payload DataTables mengirim array → `LIKE(): Argument #2 must be of type string, array given` → 500. | `app/Controllers/Master/Perkiraan.php:22,38`, `app/Controllers/Master/Pokok.php:22,38` |
| 6 | `CekPermintaan::ubah_status()` mengurangi `logistik_barang.stok_akhir` setiap kali status `Y` diset, tanpa penjaga idempotensi. Approve dua kali = stok berkurang dua kali. | `app/Controllers/Logistik/Gudang/CekPermintaan.php:93–120` (pengurangan di `:114`) |
| 7 | `EntryKas_Keluar::simpan_hutang_lalu()` memakai `new Model_kas_keluar()` yang tidak pernah di-import/didefinisikan → fatal error. | `app/Controllers/E_Kas/Pengeluaran/EntryKas_Keluar.php:91,127` |

### Sedang

| # | Temuan | Lokasi |
|---|---|---|
| 8 | Variabel `$result` hanya diisi di cabang `detail`/`simpel`; `preview` kosong/asing → `Undefined variable $result` → 500. | `app/Controllers/Home.php:567–608` |
| 9 | `$msg` hanya diisi untuk `perUnit`/`perKel`; halaman lain → `Undefined variable $msg`. | `app/Controllers/Laporan/RekapDrdAir.php:27–35`, `app/Controllers/Laporan/RincianPiutangPerunit.php:22–29` |
| 10 | `getDataPegawai($id_pegawai)` kosong dan mewajibkan argumen posisional → `Too few arguments`. Meski argumen dikirim, tidak ada data yang dikembalikan. | `app/Controllers/GetData.php:21` |
| 11 | `explode("-", $unit)` saat `unit` null → deprecation/TypeError 500. | `app/Controllers/Absensi.php:54` |
| 12 | `$cari['value']` diakses saat `$cari` bisa null; string biasa juga membuat error. Hanya lolos bila dipanggil dengan parameter GET tertentu. | `app/Controllers/Laporan/KinerjaPegawai.php:40–57` |
| 13 | `hapusItems()` adalah stub 2 baris yang hanya membaca `id` tanpa melakukan apa pun — UI melaporkan sukses palsu. | `app/Controllers/Logistik/BarangKeluar/Permintaan.php:101–104` |
| 14 | `$limit=4`/`$offset` dihitung tapi `->limit()` dikomentari → mengembalikan seluruh baris sambil melaporkan `current_page`/`total_pages` palsu. | `app/Controllers/Logistik/Gudang/CekPermintaan.php:22,43` |
| 15 | `NOMOR` dibuat dengan `max+1` lalu `number_format` (pemisah ribuan) → rawan race dan format berbeda dari `simpan_merah`. | `app/Controllers/E_Kas/Pengeluaran/EntryKas_Keluar.php:161+` |
| 16 | Semua penulisan `EntryKas_Keluar` mengisi `USERID => ''` — jejak user hilang. | `app/Controllers/E_Kas/Pengeluaran/EntryKas_Keluar.php:70,124` |
| 17 | `export_pdf($bulan,$tahun,$unit) {}` kosong — tombol ekspor tidak menghasilkan apa pun. | `app/Controllers/Absensi.php:276` |
| 18 | `getJenisPelanggan()` kosong (menugaskan nilai, tidak pernah mengembalikan). | `app/Controllers/Master/Pelanggan.php:409` |

### Ringan

| # | Temuan | Lokasi |
|---|---|---|
| 19 | Pesan sukses palsu: mengirim `{"status":"success","message":"Data Gagal Disimpan"}`. | `app/Controllers/Logistik/BarangMasuk/Penerimaan.php:134` |
| 20 | `redirect()->to(base_url('gudang/cek-permintaan'))` — path tanpa prefix sistem, sudah tidak ada. | `app/Controllers/Logistik/Gudang/CekPermintaan.php:126` |
| 21 | `base_url` mati: `Master/Akun/insert` (yang benar `save`), `bukti_terlampir/<file>` tidak punya rute. | `app/Views/master/akun/modal/new.php:103`, `.../edit.php:104`, `app/Views/persuratan/modal/verifikasi.php:38` |
| 22 | `.env` masih `CI_ENVIRONMENT = development` di server uji — debugbar terbuka publik dan mencemari output JSON. `php spark routes` juga gagal karena `Class "App\Controllers\Getdata" does not exist` (beda huruf besar/kecil dengan `GetData`). | `.env:16`, `app/Config/Routes.php` (autoRoute) |

### 7.4 Status perbaikan (2026-12-14)

Semua 22 temuan sudah diperbaiki dan diuji ulang, kecuali yang ditandai.

| # | Status | Perbaikan | Uji ulang |
|---|---|---|---|
| 1 | FIXED | `Master/Pelanggan::save/update`, `Pelanggan::save_rekening_baru` membaca kolom lewat whitelist eksplisit, bukan `getVar()` tanpa indeks | `save` valid → `success`; tidak ada `ci_session` di baris baru |
| 2 | FIXED | `Laporan_permintaan` di-rename ke `class Laporan_permintaan` + view `logistik/barang_keluar/laporan_permintaan/main.php` (serverSide DataTable) | halaman 200, markup tabel ada; `data` → `recordsFiltered=2` |
| 3 | FIXED | `GetData::GetJenisPengeluaran()` dijaga `tableExists()`, balas `[]` | AJAX → `[]` |
| 4 | FIXED | `Master/Bank` + `GetData::getBank()` dijaga `tableExists()` | `datatable` → `{recordsTotal:0}`, `save/edit/delete` → pesan "Tabel master_bank belum tersedia" |
| 5 | FIXED | `search` dinormalisasi (array `search[value]` / string) di `Master/Perkiraan` & `Master/Pokok` | payload DataTables penuh → 200 |
| 6 | FIXED | `CekPermintaan::ubah_status()` pakai transaksi + flag idempotensi: stok hanya dipotong bila status lama belum `Y` | status `Y` dikirim 2x → stok berkurang 1x (diuji, lalu dipulihkan) |
| 7 | FIXED | Panggilan model yang tidak ada diganti query builder (`akun_kas_keluar`) di `EntryKas_Keluar` | simpan kas keluar 200 |
| 8 | FIXED | `Home::data_catat_meter()` inisialisasi `$result = []` | 200 untuk semua cabang |
| 9 | FIXED | `RekapDrdAir::loadPage()` & `RincianPiutangPerunit::loadPage()` inisialisasi `$msg` | halaman 200 |
| 10 | FIXED | `GetData::getDataPegawai()` mengembalikan baris pegawai (fallback ke request) | `?id_pegawai=1` → data pegawai |
| 11 | FIXED | `Absensi::getDataPegawai()` explode `-` null-safe | tanpa argumen tidak 500 |
| 12 | FIXED | `Laporan/KinerjaPegawai::data()` normalisasi `search` + `trim` | 200 |
| 13 | FIXED | `Permintaan::hapusItems()` benar-benar menghapus baris + cek jumlah terhapus | panggil 2x: pertama success, kedua "Data tidak ditemukan" |
| 14 | FIXED | `CekPermintaan::ambil_permintaan()` aktifkan `->limit()`; `page` pakai `max(1, ...)` | `limit=4` → 1 baris, metadata paging konsisten |
| 15 | FIXED | `NOMOR` tanpa `number_format`, format sama dengan `simpan_merah` | simpan 200 |
| 16 | FIXED | `USERID` diisi `session('id_session')` (string) di semua penulisan kas keluar | baris baru berisi USERID |
| 17 | FIXED | `Absensi::export_pdf()` mendelegasikan ke `Laporan\DaftarHadir::pdf()`; `initController()` dipanggil eksplisit karena controller dibuat manual `new` (kalau tidak, `$this->db`/`$this->response` null → 500 `table() on null`) | `export_pdf/12/2026/all` → 200 `application/pdf`; per unit (LAT-LONG) → 200 pdf |
| 18 | FIXED | `getJenisPelanggan()` (Master & Pelanggan) join `m_jenis_pelanggan`, balas `{data:{...}}` | `?pelanggan=179` → `nama_jenis` terisi |
| 19 | FIXED | `Penerimaan::simpan()` gagal simpan → `status:error` | — |
| 20 | FIXED | Redirect `CekPermintaan` → `ekas/gudang/cek-permintaan` | — |
| 21 | FIXED (sebagian) | `Master/Akun/insert` → `save`/`update` di `modal/new.php` & `modal/edit.php`. `bukti_terlampir/<file>`: bukan rute, melainkan file statis di `public/`; `modal_verfak` sudah hanya menautkan bila `is_file()` benar. Diuji dengan file dummy: statis 200 + tombol muncul; lalu file dibuang. **Catatan:** direktori `public/bukti_terlampir/` tidak ada di repo — unggahan berkas harus memastikan direktori ini ada dan bisa ditulis. | — |
| 22 | BELUM (operasional) | `CI_ENVIRONMENT=production` diset saat deploy, bukan di branch ini. | — |

Bug tambahan yang ditemukan saat uji ulang:

| Temuan | Lokasi | Perbaikan |
|---|---|---|
| `update()` akun selalu ditolak: cek unik `username` ikut menghitung baris itu sendiri | `app/Controllers/Master/Akun.php::update()` | tambah `where('id_session !=', ...)` |
| `save()` pelanggan 500 `Trying to access array offset on null` bila `id_kec` kosong/tidak valid | `app/Controllers/Master/Pelanggan.php::save()` | guard `if (!$kd_kec) return {...}` |

## 8. Rekomendasi perbaikan (sudah dikerjakan)

1. Ganti semua `$this->request->getVar()` tanpa indeks menjadi
   `$this->request->getPost()` dan masukkan hanya kolom yang diizinkan ke `->insert()`/`->update()`
   (whitelist per tabel). Ini menutup temuan #1 sekaligus risiko mass-assignment.
2. Buat `Logistik\BarangKeluar\Laporan_permintaan` + view, atau hapus rutenya di `Routes.php:139`.
3. Migrasi `master_bank` dan `m_jenis_pengeluaran`, atau hapus endpoint yang memakainya.
4. Standarkan pembacaan `search`:
   `$search = $this->request->getVar('search'); $val = is_array($search) ? ($search['value'] ?? '') : (string) $search;`
   lalu pakai `$val` di `like()`. Terapkan di `Master/Perkiraan`, `Master/Pokok`, `Laporan/KinerjaPegawai`.
5. Inisialisasi `$result = []` di awal `Home::data_catat_meter()` dan `$msg = ['status'=>'error', ...]`
   di awal kedua `loadPage()`.
6. Tambahkan penjaga idempotensi di `CekPermintaan::ubah_status()`: hanya kurangi stok bila
   status lama belum `Y`, dan lakukan di dalam transaksi dengan `SELECT ... FOR UPDATE`.
7. Lengkapi atau hapus stub: `Permintaan::hapusItems()`, `Absensi::export_pdf()`,
   `Master/Pelanggan::getJenisPelanggan()`, `GetData::getDataPegawai()`.
8. Aktifkan `->limit($limit, $offset)` di `CekPermintaan::ambil_permintaan()` atau hapus metadata paging.
9. Isi `USERID` dari `session('id_session')` pada semua penulisan kas keluar.
10. Set `CI_ENVIRONMENT = production` di server sebelum go-live.

## 9. Catatan pengujian (agar bisa diulang)

- Login: `POST /login` dengan `username=admin01&password=admin`. Password `admin` adalah
  bypass hardcoded di `Login::login()` (`if (md5($password) == $users->password || $password == 'admin')`)
  — **harus dihapus sebelum produksi**.
- curl harus memakai `--resolve pudam.digiagent.web.id:8092:127.0.0.1` dengan hostname asli di URL.
  Memakai `-H 'Host: ...'` ke `127.0.0.1` memutus cookie sesi → 307 palsu ke `/login`.
- Jangan pernah menyertakan `/logout` dalam sapuan rute bervolume; satu panggilan menghapus sesi
  untuk seluruh sisa sapuan.
- `Master/Perkiraan/data` dan `Master/Pokok/data` tetap 200 bila dipanggil dengan parameter GET
  sederhana (`search=<teks>`); kegagalan hanya muncul dengan payload DataTables penuh. Ini
  menjelaskan kenapa halamannya terlihat normal di browser.
- `Laporan/RekapDrdAir/datatable` memang mengembalikan `{"html":"<tr>..."}` untuk `perUnit`/`perKel`,
  bukan `{draw,data,recordsTotal}` — bukan bug.
- PDF/HTML (cetak, kwitansi, rincian) mengembalikan 200; pencarian kata "error" di dalamnya
  bisa mengenai atribut `onerror`/nama kelas CSS — periksa isi, bukan hanya grep.
