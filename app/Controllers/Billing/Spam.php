<?php

namespace App\Controllers\Billing;

use App\Controllers\BaseController;
use App\Libraries\XlsxWriter;
use Hermawan\DataTables\DataTable;

/**
 * Data Teknis SPAM (Keberfungsian SPAM per tahun).
 *
 * Tabel: m_spam (lihat database/m_spam.sql, docs/data-teknis-spam.md).
 * Kolom turunan dihitung ulang saat simpan agar konsisten dengan rumus
 * Excel sumber:
 *   R (distribusi L/det) = Q / 31536
 *   T (terjual L/det)    = S / 31536
 *   U (idle capacity)    = N - R
 *   X (% NRW distribusi) = (R - T) / R   (NULL jika R = 0)
 *
 * URL halaman: /billing/spam. Endpoint AJAX memakai autoRoute
 * (/Billing/Spam/data, dst) dan otomatis terdeteksi Billing lewat
 * prefix 'billing'.
 */
class Spam extends BaseController
{
    var $title;

    /** Kolom yang boleh diisi dari form. */
    private const KOLOM_INPUT = [
        'tahun',
        'no',
        'nama_spam',
        'titik_koordinat',
        'est_jarak_ibukota_prov',
        'dibangun_oleh',
        'tahun_dibangun_spam',
        'lokasi_spam',
        'id_kec',
        'id_kelurahan',
        'wilayah_pelayanan',
        'jumlah_penduduk_jiwa_adm',
        'jumlah_penduduk_jiwa_teknis',
        'unit_air_baku_nama_sumber',
        'unit_air_baku_tahun_dibangun',
        'unit_air_baku_kapasitas_pengambilan_l_det',
        'kapasitas_ipa_l_det_terpasang',
        'kapasitas_ipa_l_det_produksi',
        'kapasitas_ipa_l_det_distribusi',
        'kapasitas_ipa_l_det_distribusi_m3_tahun',
        'volume_air_terjual_m3_thn',
        'sistem_pengaliran',
        'nrw',
        'pelayanan_unit_sr',
        'pelayanan_unit_sr_aktif',
        'pelayanan_unit_sr_terpasang',
        'lembaga_pengelola',
        'status_keberfungsian',
        'keterangan',
    ];

    /** Kolom turunan (dihitung, bukan dari form). */
    private const KOLOM_TURUNAN = [
        'kapasitas_ipa_l_det_distribusi_l_det',
        'volume_air_terjual_l_det',
        'idle_capacity_l_det',
        'nrw_distribusi_vol_terjual_distribusi',
    ];

    /** Kolom numerik yang boleh NULL (string kosong -> NULL). */
    private const KOLOM_NUMERIK = [
        'tahun_dibangun_spam',
        'id_kec',
        'id_kelurahan',
        'jumlah_penduduk_jiwa_adm',
        'jumlah_penduduk_jiwa_teknis',
        'unit_air_baku_tahun_dibangun',
        'unit_air_baku_kapasitas_pengambilan_l_det',
        'kapasitas_ipa_l_det_terpasang',
        'kapasitas_ipa_l_det_produksi',
        'kapasitas_ipa_l_det_distribusi',
        'kapasitas_ipa_l_det_distribusi_m3_tahun',
        'volume_air_terjual_m3_thn',
        'nrw',
        'pelayanan_unit_sr',
        'pelayanan_unit_sr_aktif',
        'pelayanan_unit_sr_terpasang',
    ];

    public function __construct()
    {
        $this->title = 'Data Teknis SPAM';
    }

    public function index()
    {
        $data['title']  = $this->title;
        $data['tahun']  = $this->daftarTahun();
        $data['kecamatan'] = $this->db->table('t_kecamatan')
            ->select('id_kec, kecamatan')
            ->orderBy('kecamatan', 'ASC')
            ->get()
            ->getResultArray();
        $data['kelurahan'] = $this->db->table('t_kelurahan l')
            ->select('l.id_kelurahan, l.kelurahan, l.id_kec, k.kecamatan')
            ->join('t_kecamatan k', 'k.id_kec = l.id_kec', 'left')
            ->orderBy('k.kecamatan', 'ASC')
            ->orderBy('l.kelurahan', 'ASC')
            ->get()
            ->getResultArray();

        return view('billing/spam/main', $data);
    }

    private function daftarTahun(): array
    {
        $rows = $this->db->table('m_spam')
            ->select('tahun')
            ->distinct()
            ->orderBy('tahun', 'DESC')
            ->get()
            ->getResultArray();

        $tahun = array_map(static fn ($r) => (int) $r['tahun'], $rows);

        if (empty($tahun)) {
            $tahun = [(int) date('Y')];
        }

        if (! in_array((int) date('Y'), $tahun, true)) {
            array_unshift($tahun, (int) date('Y'));
        }

        return $tahun;
    }

    public function data()
    {
        $tahun = (int) ($this->request->getVar('tahun') ?: date('Y'));

        // Kolom ditulis satu per satu: Hermawan\DataTables salah mengurai
        // select 'tabel.*' (hanya kolom terakhir yang didaftarkan), dan
        // alias tabel 'm_spam s' membuatnya membaca tabel 's'.
        $kolom = array_merge(['id'], self::KOLOM_INPUT, self::KOLOM_TURUNAN);
        $select = array_map(static fn ($k) => 'm_spam.' . $k, $kolom);
        $select[] = 't_kecamatan.kecamatan AS kecamatan';
        $select[] = 't_kelurahan.kelurahan AS kelurahan';

        $builder = $this->db->table('m_spam')
            ->select(implode(', ', $select))
            ->join('t_kecamatan', 't_kecamatan.id_kec = m_spam.id_kec', 'left')
            ->join('t_kelurahan', 't_kelurahan.id_kelurahan = m_spam.id_kelurahan', 'left')
            ->where('m_spam.tahun', $tahun)
            ->orderBy('m_spam.no', 'ASC');

        return DataTable::of($builder)
            ->add('action', function ($row) {
                return "
                <div class='dropdown'>
                    <button class='btn btn-sm' type='button' data-bs-toggle='dropdown' aria-expanded='false'>
                        <i class='fa fa-ellipsis-v text-black'></i>
                    </button>
                    <ul class='dropdown-menu border border-dark py-0'>
                        <li>
                            <a class='dropdown-item text-black' href='#' onclick='edit({$row->id})'>
                                <i class='fa-solid fa-pen-to-square text-warning pe-1'></i> Edit
                            </a>
                        </li>
                        <li>
                            <a class='dropdown-item text-black' href='#' onclick='hapus({$row->id})'>
                                <i class='fa-solid fa-trash text-danger pe-1'></i> Hapus
                            </a>
                        </li>
                    </ul>
                </div>";
            })
            ->toJson(true);
    }

    /**
     * Total baris untuk footer tabel (mengikuti rumus Excel: SUM untuk
     * angka, AVERAGE untuk NRW kolom W & X).
     */
    public function ringkasan()
    {
        $tahun = (int) ($this->request->getVar('tahun') ?: date('Y'));

        $rows = $this->db->table('m_spam')
            ->where('tahun', $tahun)
            ->get()
            ->getResultArray();

        $sum = static function (string $key) use ($rows) {
            $n = 0;
            foreach ($rows as $r) {
                if ($r[$key] !== null) {
                    $n += (float) $r[$key];
                }
            }
            return $n;
        };

        $avg = static function (string $key) use ($rows) {
            $n = 0;
            $c = 0;
            foreach ($rows as $r) {
                if ($r[$key] !== null) {
                    $n += (float) $r[$key];
                    $c++;
                }
            }
            return $c > 0 ? $n / $c : null;
        };

        return $this->response->setJSON([
            'jumlah_penduduk_jiwa_adm'                => $sum('jumlah_penduduk_jiwa_adm'),
            'jumlah_penduduk_jiwa_teknis'             => $sum('jumlah_penduduk_jiwa_teknis'),
            'unit_air_baku_kapasitas_pengambilan_l_det' => $sum('unit_air_baku_kapasitas_pengambilan_l_det'),
            'kapasitas_ipa_l_det_terpasang'           => $sum('kapasitas_ipa_l_det_terpasang'),
            'kapasitas_ipa_l_det_produksi'            => $sum('kapasitas_ipa_l_det_produksi'),
            'kapasitas_ipa_l_det_distribusi'          => $sum('kapasitas_ipa_l_det_distribusi'),
            'kapasitas_ipa_l_det_distribusi_m3_tahun' => $sum('kapasitas_ipa_l_det_distribusi_m3_tahun'),
            'kapasitas_ipa_l_det_distribusi_l_det'    => $sum('kapasitas_ipa_l_det_distribusi_l_det'),
            'volume_air_terjual_m3_thn'               => $sum('volume_air_terjual_m3_thn'),
            'volume_air_terjual_l_det'                => $sum('volume_air_terjual_l_det'),
            'idle_capacity_l_det'                     => $sum('idle_capacity_l_det'),
            'nrw'                                     => $avg('nrw'),
            'nrw_distribusi_vol_terjual_distribusi'   => $avg('nrw_distribusi_vol_terjual_distribusi'),
            'pelayanan_unit_sr'                       => $sum('pelayanan_unit_sr'),
            'pelayanan_unit_sr_aktif'                 => $sum('pelayanan_unit_sr_aktif'),
            'pelayanan_unit_sr_terpasang'             => $sum('pelayanan_unit_sr_terpasang'),
        ]);
    }

    public function new()
    {
        $data = $this->dataForm(null);
        $html = ['html' => view('billing/spam/modal/new', $data)];
        echo json_encode($html);
    }

    public function edit()
    {
        $id   = (int) $this->request->getVar('id');
        $row  = $this->db->table('m_spam')->where('id', $id)->get()->getRowArray();
        $data = $this->dataForm($row ?: []);

        $html = ['html' => view('billing/spam/modal/edit', $data)];
        echo json_encode($html);
    }

    private function dataForm(?array $row): array
    {
        return [
            'title'     => $this->title,
            'row'       => $row ?? [],
            'tahun'     => $this->daftarTahun(),
            'kecamatan' => $this->db->table('t_kecamatan')->select('id_kec, kecamatan')->orderBy('kecamatan')->get()->getResultArray(),
            'kelurahan' => $this->db->table('t_kelurahan l')
                ->select('l.id_kelurahan, l.kelurahan, l.id_kec, k.kecamatan')
                ->join('t_kecamatan k', 'k.id_kec = l.id_kec', 'left')
                ->orderBy('k.kecamatan')->orderBy('l.kelurahan')
                ->get()->getResultArray(),
        ];
    }

    /**
     * Simpan (insert/update) atau hapus (ID tanpa data lain).
     */
    public function master()
    {
        $post = $this->request->getPost();

        // Hapus: ID saja, tanpa field lain (sama seperti Master\Jabatan).
        if (isset($post['ID']) && count($post) === 1 && empty($post['nama_spam'])) {
            $this->db->table('m_spam')->where('id', (int) $post['ID'])->delete();
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil dihapus']);
        }

        if (empty(trim((string) ($post['nama_spam'] ?? '')))) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Nama SPAM wajib diisi']);
        }

        $data = [];
        foreach (self::KOLOM_INPUT as $kolom) {
            // Nomor urut selalu otomatis (lihat di bawah).
            if ($kolom === 'no' || ! array_key_exists($kolom, $post)) {
                continue;
            }
            $nilai = $post[$kolom];
            if ($nilai === '' || $nilai === null) {
                $nilai = null;
            }
            if (in_array($kolom, self::KOLOM_NUMERIK, true) && $nilai !== null) {
                $nilai = (float) $nilai;
            }
            $data[$kolom] = $nilai;
        }

        $data['tahun'] = (int) ($data['tahun'] ?? date('Y'));

        // Kolom turunan (rumus Excel).
        $q = $data['kapasitas_ipa_l_det_distribusi'] ?? null;
        $s = $data['volume_air_terjual_m3_thn'] ?? null;
        $n = $data['kapasitas_ipa_l_det_produksi'] ?? null;

        $r = $q !== null ? (float) $q / 31536 : null;
        $t = $s !== null ? (float) $s / 31536 : null;
        $u = ($n !== null && $r !== null) ? (float) $n - $r : null;
        $x = ($r !== null && $t !== null && $r != 0) ? ($r - $t) / $r : null;

        $data['kapasitas_ipa_l_det_distribusi_l_det'] = $r;
        $data['volume_air_terjual_l_det']             = $t;
        $data['idle_capacity_l_det']                  = $u;
        $data['nrw_distribusi_vol_terjual_distribusi'] = $x;
        $data['updated_at']                           = date('Y-m-d H:i:s');

        $id = isset($post['ID']) ? (int) $post['ID'] : null;

        if ($id) {
            // No tidak diubah saat edit; tahun boleh dipindah (no tetap).
            $this->db->table('m_spam')->where('id', $id)->update($data);
            $msg = 'Data berhasil diperbarui';
        } else {
            // No otomatis: nomor terbesar tahun itu + 1.
            $max = $this->db->table('m_spam')
                ->selectMax('no')
                ->where('tahun', $data['tahun'])
                ->get()
                ->getRow();
            $data['no']         = ((int) ($max->no ?? 0)) + 1;
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('m_spam')->insert($data);
            $msg = 'Data berhasil disimpan';
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => $msg,
            'tahun'   => (int) $data['tahun'],
        ]);
    }

    public function modal_export_pdf()
    {
        $msg = ['html' => view('billing/spam/modal/pdf')];
        echo json_encode($msg);
    }

    public function export_pdf()
    {
        $tahun = (int) ($this->request->getVar('tahun') ?: date('Y'));

        $rows = $this->db->table('m_spam s')
            ->select('s.*, k.kecamatan, l.kelurahan')
            ->join('t_kecamatan k', 'k.id_kec = s.id_kec', 'left')
            ->join('t_kelurahan l', 'l.id_kelurahan = s.id_kelurahan', 'left')
            ->where('s.tahun', $tahun)
            ->orderBy('s.no', 'ASC')
            ->get()
            ->getResultArray();

        $html = view('billing/spam/pdf', ['rows' => $rows, 'tahun' => $tahun]);
        $page = view('pdf/landscape', ['html' => $html, 'kopCenter' => true]);

        $mpdf = new \Mpdf\Mpdf([
            'mode'             => 'utf-8',
            'format'           => 'A3',
            'orientation'      => 'L',
            'default_font_size' => 7,
            'default_font'     => 'arial',
            'tempDir'          => WRITEPATH . 'mpdf_temp',
        ]);

        $mpdf->WriteHTML($page);
        $mpdf->SetTitle('DATA TEKNIS SPAM ' . $tahun);
        $this->response->setHeader('Content-Type', 'application/pdf');
        $mpdf->Output('PDF', 'I');
    }

    /**
     * Export Excel (.xlsx) layout mengikuti tabel Excel sumber.
     */
    public function export_excel()
    {
        $tahun = (int) ($this->request->getVar('tahun') ?: date('Y'));

        $rows = $this->db->table('m_spam')
            ->where('tahun', $tahun)
            ->orderBy('no', 'ASC')
            ->get()
            ->getResultArray();

        $totalSum = static function (string $key) use ($rows) {
            $n = 0;
            foreach ($rows as $r) {
                if ($r[$key] !== null) {
                    $n += (float) $r[$key];
                }
            }
            return $n;
        };
        $totalAvg = static function (string $key) use ($rows) {
            $n = 0;
            $c = 0;
            foreach ($rows as $r) {
                if ($r[$key] !== null) {
                    $n += (float) $r[$key];
                    $c++;
                }
            }
            return $c > 0 ? $n / $c : null;
        };

        $xlsx = new XlsxWriter();
        $sh = $xlsx->addSheet('DATA TEKNIS SPAM ' . $tahun);

        $widths = [4, 26, 24, 14, 12, 9, 30, 36, 10, 10, 22, 9, 12, 10, 10, 10, 14, 12, 14, 12, 12, 12, 8, 14, 9, 10, 10, 20, 16, 24];
        foreach ($widths as $i => $w) {
            $xlsx->setWidth($sh, $i, $w);
        }

        $numCols = 30;

        // Kolom A..AD (30 kolom) mengikuti Excel sumber:
        // A No, B Nama, C Koordinat, D Jarak, E Dibangun, F Tahun SPAM,
        // G Lokasi, H Wilayah, I:J Penduduk, K:M Air Baku, N:R IPA,
        // S:T Vol Terjual, U Idle, V Sistem, W NRW, X NRW distribusi,
        // Y:AA SR, AB Lembaga, AC Status, AD Keterangan.

        // Baris 1: judul
        $xlsx->addRow($sh, [['v' => 'DATA TEKNIS KEBERFUNGSIAN SPAM KABUPATEN GORONTALO UTARA ' . $tahun, 's' => 1]], 20);
        $xlsx->merge($sh, 'A1:' . XlsxWriter::colName($numCols - 1) . '1');

        // Baris 2: header 1
        $h1 = array_fill(0, $numCols, ['v' => '', 's' => 3]);
        $h1[0]  = ['v' => 'No.', 's' => 3];
        $h1[1]  = ['v' => 'Nama SPAM', 's' => 3];
        $h1[2]  = ['v' => 'Titik Koordinat', 's' => 3];
        $h1[3]  = ['v' => 'Est. Jarak Ibukota Prov.', 's' => 3];
        $h1[4]  = ['v' => 'Dibangun Oleh', 's' => 3];
        $h1[5]  = ['v' => 'Tahun dibangun SPAM', 's' => 3];
        $h1[6]  = ['v' => 'Lokasi SPAM', 's' => 3];
        $h1[7]  = ['v' => 'Wilayah Pelayanan', 's' => 3];
        $h1[8]  = ['v' => 'Jumlah Penduduk (jiwa)', 's' => 3];
        $h1[10] = ['v' => 'Unit Air Baku', 's' => 3];
        $h1[13] = ['v' => 'Kapasitas IPA (L/det)', 's' => 3];
        $h1[18] = ['v' => 'Volume Air Terjual', 's' => 3];
        $h1[20] = ['v' => 'Idle Capacity (L/det)', 's' => 3];
        $h1[21] = ['v' => 'Sistem Pengaliran', 's' => 3];
        $h1[22] = ['v' => '% NRW', 's' => 3];
        $h1[23] = ['v' => '% NRW ((distribusi - vol terjual) / distribusi)', 's' => 3];
        $h1[24] = ['v' => 'Pelayanan Unit SR', 's' => 3];
        $h1[27] = ['v' => 'Lembaga Pengelola', 's' => 3];
        $h1[28] = ['v' => 'Status Keberfungsian', 's' => 3];
        $h1[29] = ['v' => 'Keterangan', 's' => 3];
        $xlsx->addRow($sh, $h1, 30);

        $merges = [
            'A2:A3', 'B2:B3', 'C2:C3', 'D2:D3', 'E2:E3', 'F2:F3', 'G2:G3', 'H2:H3',
            'I2:J2', 'K2:M2', 'N2:R2', 'S2:T2',
            'U2:U3', 'V2:V3', 'W2:W3', 'X2:X3', 'Y2:Y3', 'Z2:Z3', 'AA2:AA3', 'AB2:AB3', 'AC2:AC3', 'AD2:AD3',
        ];

        // Header 2 (baris 3)
        $h2 = array_fill(0, $numCols, ['v' => '', 's' => 3]);
        $h2[8]  = ['v' => 'Adm.', 's' => 3];
        $h2[9]  = ['v' => 'Teknis', 's' => 3];
        $h2[10] = ['v' => 'Nama Sumber', 's' => 3];
        $h2[11] = ['v' => 'Tahun Dibangun', 's' => 3];
        $h2[12] = ['v' => 'Kapasitas Pengambilan (L/det)', 's' => 3];
        $h2[13] = ['v' => 'Terpasang', 's' => 3];
        $h2[14] = ['v' => 'Produksi', 's' => 3];
        $h2[15] = ['v' => 'Distribusi', 's' => 3];
        $h2[16] = ['v' => 'Distribusi (m3/tahun)', 's' => 3];
        $h2[17] = ['v' => 'Distribusi (L/det)', 's' => 3];
        $h2[18] = ['v' => 'm3/thn', 's' => 3];
        $h2[19] = ['v' => 'L/det', 's' => 3];
        $h2[24] = ['v' => 'Total', 's' => 3];
        $h2[25] = ['v' => 'Aktif', 's' => 3];
        $h2[26] = ['v' => 'Terpasang', 's' => 3];
        $xlsx->addRow($sh, $h2, 30);

        foreach ($merges as $m) {
            $xlsx->merge($sh, $m);
        }

        // Data
        foreach ($rows as $r) {
            $xlsx->addRow($sh, [
                ['v' => (int) $r['no'], 's' => 2],
                ['v' => $r['nama_spam'], 's' => 2],
                ['v' => $r['titik_koordinat'], 's' => 2],
                ['v' => $r['est_jarak_ibukota_prov'], 's' => 2],
                ['v' => $r['dibangun_oleh'], 's' => 2],
                ['v' => $r['tahun_dibangun_spam'] !== null ? (int) $r['tahun_dibangun_spam'] : null, 's' => 2],
                ['v' => $r['lokasi_spam'], 's' => 2],
                ['v' => $r['wilayah_pelayanan'], 's' => 2],
                ['v' => $r['jumlah_penduduk_jiwa_adm'] !== null ? (int) $r['jumlah_penduduk_jiwa_adm'] : null, 's' => 2],
                ['v' => $r['jumlah_penduduk_jiwa_teknis'] !== null ? (int) $r['jumlah_penduduk_jiwa_teknis'] : null, 's' => 2],
                ['v' => $r['unit_air_baku_nama_sumber'], 's' => 2],
                ['v' => $r['unit_air_baku_tahun_dibangun'] !== null ? (int) $r['unit_air_baku_tahun_dibangun'] : null, 's' => 2],
                ['v' => $r['unit_air_baku_kapasitas_pengambilan_l_det'] !== null ? (float) $r['unit_air_baku_kapasitas_pengambilan_l_det'] : null, 's' => 4],
                ['v' => $r['kapasitas_ipa_l_det_terpasang'] !== null ? (float) $r['kapasitas_ipa_l_det_terpasang'] : null, 's' => 4],
                ['v' => $r['kapasitas_ipa_l_det_produksi'] !== null ? (float) $r['kapasitas_ipa_l_det_produksi'] : null, 's' => 4],
                ['v' => $r['kapasitas_ipa_l_det_distribusi'] !== null ? (float) $r['kapasitas_ipa_l_det_distribusi'] : null, 's' => 4],
                ['v' => $r['kapasitas_ipa_l_det_distribusi_m3_tahun'] !== null ? (float) $r['kapasitas_ipa_l_det_distribusi_m3_tahun'] : null, 's' => 4],
                ['v' => $r['kapasitas_ipa_l_det_distribusi_l_det'] !== null ? (float) $r['kapasitas_ipa_l_det_distribusi_l_det'] : null, 's' => 5],
                ['v' => $r['volume_air_terjual_m3_thn'] !== null ? (float) $r['volume_air_terjual_m3_thn'] : null, 's' => 4],
                ['v' => $r['volume_air_terjual_l_det'] !== null ? (float) $r['volume_air_terjual_l_det'] : null, 's' => 5],
                ['v' => $r['idle_capacity_l_det'] !== null ? (float) $r['idle_capacity_l_det'] : null, 's' => 5],
                ['v' => $r['sistem_pengaliran'], 's' => 2],
                ['v' => $r['nrw'] !== null ? (float) $r['nrw'] : null, 's' => 6],
                ['v' => $r['nrw_distribusi_vol_terjual_distribusi'] !== null ? (float) $r['nrw_distribusi_vol_terjual_distribusi'] : null, 's' => 6],
                ['v' => $r['pelayanan_unit_sr'] !== null ? (int) $r['pelayanan_unit_sr'] : null, 's' => 2],
                ['v' => $r['pelayanan_unit_sr_aktif'] !== null ? (int) $r['pelayanan_unit_sr_aktif'] : null, 's' => 2],
                ['v' => $r['pelayanan_unit_sr_terpasang'] !== null ? (int) $r['pelayanan_unit_sr_terpasang'] : null, 's' => 2],
                ['v' => $r['lembaga_pengelola'], 's' => 2],
                ['v' => $r['status_keberfungsian'], 's' => 2],
                ['v' => $r['keterangan'], 's' => 2],
            ]);
        }

        // Baris TOTAL
        $nrwAvg  = $totalAvg('nrw');
        $nrwdAvg = $totalAvg('nrw_distribusi_vol_terjual_distribusi');
        $xlsx->addRow($sh, [
            ['v' => 'TOTAL', 's' => 3],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => (float) $totalSum('jumlah_penduduk_jiwa_adm'), 's' => 8],
            ['v' => (float) $totalSum('jumlah_penduduk_jiwa_teknis'), 's' => 8],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => (float) $totalSum('unit_air_baku_kapasitas_pengambilan_l_det'), 's' => 8],
            ['v' => (float) $totalSum('kapasitas_ipa_l_det_terpasang'), 's' => 8],
            ['v' => (float) $totalSum('kapasitas_ipa_l_det_produksi'), 's' => 8],
            ['v' => (float) $totalSum('kapasitas_ipa_l_det_distribusi'), 's' => 8],
            ['v' => (float) $totalSum('kapasitas_ipa_l_det_distribusi_m3_tahun'), 's' => 8],
            ['v' => (float) $totalSum('kapasitas_ipa_l_det_distribusi_l_det'), 's' => 4],
            ['v' => (float) $totalSum('volume_air_terjual_m3_thn'), 's' => 8],
            ['v' => (float) $totalSum('volume_air_terjual_l_det'), 's' => 4],
            ['v' => (float) $totalSum('idle_capacity_l_det'), 's' => 4],
            ['v' => '', 's' => 2],
            ['v' => $nrwAvg, 's' => 6],
            ['v' => $nrwdAvg, 's' => 6],
            ['v' => (float) $totalSum('pelayanan_unit_sr'), 's' => 8],
            ['v' => (float) $totalSum('pelayanan_unit_sr_aktif'), 's' => 8],
            ['v' => (float) $totalSum('pelayanan_unit_sr_terpasang'), 's' => 8],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
            ['v' => '', 's' => 2],
        ]);

        $filename = 'DATA_TEKNIS_SPAM_' . $tahun . '.xlsx';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($xlsx->toString());
    }
}
