<?php

namespace App\Controllers\Billing;

use App\Controllers\BaseController;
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
            if (! array_key_exists($kolom, $post)) {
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
        $data['no']    = (int) ($data['no'] ?? 0);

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

        // Cegah duplikat (tahun, no).
        $dup = $this->db->table('m_spam')
            ->where('tahun', $data['tahun'])
            ->where('no', $data['no']);
        if ($id) {
            $dup->where('id !=', $id);
        }
        if ($dup->countAllResults() > 0) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Nomor urut ' . $data['no'] . ' untuk tahun ' . $data['tahun'] . ' sudah dipakai',
            ]);
        }

        if ($id) {
            $this->db->table('m_spam')->where('id', $id)->update($data);
            $msg = 'Data berhasil diperbarui';
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('m_spam')->insert($data);
            $msg = 'Data berhasil disimpan';
        }

        return $this->response->setJSON(['status' => 'success', 'message' => $msg]);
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
        $page = view('pdf/landscape', ['html' => $html]);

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
}
