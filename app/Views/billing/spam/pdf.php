<?php
$fmt = static function ($v, int $d = 2) {
    return $v === null || $v === '' ? '-' : number_format((float) $v, $d, ',', '.');
};
$int = static function ($v) {
    return $v === null || $v === '' ? '-' : number_format((float) $v, 0, ',', '.');
};
$pct = static function ($v) {
    return $v === null || $v === '' ? '-' : number_format((float) $v * 100, 2, ',', '.') . '%';
};

$totalSum = static function (array $rows, string $key) {
    $n = 0;
    foreach ($rows as $r) {
        if ($r[$key] !== null) {
            $n += (float) $r[$key];
        }
    }
    return $n;
};
$totalAvg = static function (array $rows, string $key) {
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
?>
<div style="text-align:center; margin-bottom:8px;">
    <div style="font-size:13px; font-weight:bold;">DATA TEKNIS KEBERFUNGSIAN SPAM KABUPATEN GORONTALO UTARA <?= (int) $tahun ?></div>
</div>

<div class="table">
    <table style="font-size:5.5px;">
        <thead>
            <tr style="font-weight:bold; text-align:center;">
                <th rowspan="2">No</th>
                <th rowspan="2">Nama SPAM</th>
                <th rowspan="2">Titik Koordinat</th>
                <th rowspan="2">Est. Jarak Ibukota Prov.</th>
                <th rowspan="2">Dibangun Oleh</th>
                <th rowspan="2">Tahun Dibangun SPAM</th>
                <th rowspan="2">Lokasi SPAM</th>
                <th rowspan="2">Wilayah Pelayanan</th>
                <th colspan="2">Jumlah Penduduk (jiwa)</th>
                <th colspan="3">Unit Air Baku</th>
                <th colspan="5">Kapasitas IPA (L/det)</th>
                <th colspan="2">Volume Air Terjual</th>
                <th rowspan="2">Idle Capacity (L/det)</th>
                <th rowspan="2">Sistem Pengaliran</th>
                <th rowspan="2">% NRW</th>
                <th rowspan="2">% NRW (distribusi - vol terjual) / distribusi</th>
                <th colspan="3">Pelayanan Unit SR</th>
                <th rowspan="2">Lembaga Pengelola</th>
                <th rowspan="2">Status Keberfungsian</th>
                <th rowspan="2">Keterangan</th>
            </tr>
            <tr style="font-weight:bold; text-align:center;">
                <th>Adm.</th>
                <th>Teknis</th>
                <th>Nama Sumber</th>
                <th>Tahun Dibangun</th>
                <th>Kapasitas Pengambilan (L/det)</th>
                <th>Terpasang</th>
                <th>Produksi</th>
                <th>Distribusi</th>
                <th>Distribusi (m3/tahun)</th>
                <th>Distribusi (L/det)</th>
                <th>m3/thn</th>
                <th>L/det</th>
                <th>Total</th>
                <th>Aktif</th>
                <th>Terpasang</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows): ?>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td style="text-align:center;"><?= (int) $r['no'] ?></td>
                        <td><?= esc($r['nama_spam']) ?></td>
                        <td><?= esc($r['titik_koordinat'] ?? '-') ?></td>
                        <td style="text-align:center;"><?= esc($r['est_jarak_ibukota_prov'] ?? '-') ?></td>
                        <td style="text-align:center;"><?= esc($r['dibangun_oleh'] ?? '-') ?></td>
                        <td style="text-align:center;"><?= $r['tahun_dibangun_spam'] ?? '-' ?></td>
                        <td><?= esc($r['lokasi_spam'] ?? '-') ?></td>
                        <td><?= esc($r['wilayah_pelayanan'] ?? '-') ?></td>
                        <td style="text-align:right;"><?= $int($r['jumlah_penduduk_jiwa_adm']) ?></td>
                        <td style="text-align:right;"><?= $int($r['jumlah_penduduk_jiwa_teknis']) ?></td>
                        <td><?= esc($r['unit_air_baku_nama_sumber'] ?? '-') ?></td>
                        <td style="text-align:center;"><?= $r['unit_air_baku_tahun_dibangun'] ?? '-' ?></td>
                        <td style="text-align:right;"><?= $fmt($r['unit_air_baku_kapasitas_pengambilan_l_det']) ?></td>
                        <td style="text-align:right;"><?= $fmt($r['kapasitas_ipa_l_det_terpasang']) ?></td>
                        <td style="text-align:right;"><?= $fmt($r['kapasitas_ipa_l_det_produksi']) ?></td>
                        <td style="text-align:right;"><?= $fmt($r['kapasitas_ipa_l_det_distribusi']) ?></td>
                        <td style="text-align:right;"><?= $int($r['kapasitas_ipa_l_det_distribusi_m3_tahun']) ?></td>
                        <td style="text-align:right;"><?= $fmt($r['kapasitas_ipa_l_det_distribusi_l_det'], 4) ?></td>
                        <td style="text-align:right;"><?= $int($r['volume_air_terjual_m3_thn']) ?></td>
                        <td style="text-align:right;"><?= $fmt($r['volume_air_terjual_l_det'], 4) ?></td>
                        <td style="text-align:right;"><?= $fmt($r['idle_capacity_l_det'], 4) ?></td>
                        <td style="text-align:center;"><?= esc($r['sistem_pengaliran'] ?? '-') ?></td>
                        <td style="text-align:right;"><?= $pct($r['nrw']) ?></td>
                        <td style="text-align:right;"><?= $pct($r['nrw_distribusi_vol_terjual_distribusi']) ?></td>
                        <td style="text-align:right;"><?= $int($r['pelayanan_unit_sr']) ?></td>
                        <td style="text-align:right;"><?= $int($r['pelayanan_unit_sr_aktif']) ?></td>
                        <td style="text-align:right;"><?= $int($r['pelayanan_unit_sr_terpasang']) ?></td>
                        <td><?= esc($r['lembaga_pengelola'] ?? '-') ?></td>
                        <td style="text-align:center;"><?= esc($r['status_keberfungsian'] ?? '-') ?></td>
                        <td><?= esc($r['keterangan'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="font-weight:bold;">
                    <td colspan="8" style="text-align:center;">TOTAL</td>
                    <td style="text-align:right;"><?= $int($totalSum($rows, 'jumlah_penduduk_jiwa_adm')) ?></td>
                    <td style="text-align:right;"><?= $int($totalSum($rows, 'jumlah_penduduk_jiwa_teknis')) ?></td>
                    <td colspan="2"></td>
                    <td style="text-align:right;"><?= $fmt($totalSum($rows, 'unit_air_baku_kapasitas_pengambilan_l_det')) ?></td>
                    <td style="text-align:right;"><?= $fmt($totalSum($rows, 'kapasitas_ipa_l_det_terpasang')) ?></td>
                    <td style="text-align:right;"><?= $fmt($totalSum($rows, 'kapasitas_ipa_l_det_produksi')) ?></td>
                    <td style="text-align:right;"><?= $fmt($totalSum($rows, 'kapasitas_ipa_l_det_distribusi')) ?></td>
                    <td style="text-align:right;"><?= $int($totalSum($rows, 'kapasitas_ipa_l_det_distribusi_m3_tahun')) ?></td>
                    <td style="text-align:right;"><?= $fmt($totalSum($rows, 'kapasitas_ipa_l_det_distribusi_l_det'), 4) ?></td>
                    <td style="text-align:right;"><?= $int($totalSum($rows, 'volume_air_terjual_m3_thn')) ?></td>
                    <td style="text-align:right;"><?= $fmt($totalSum($rows, 'volume_air_terjual_l_det'), 4) ?></td>
                    <td style="text-align:right;"><?= $fmt($totalSum($rows, 'idle_capacity_l_det'), 4) ?></td>
                    <td></td>
                    <td style="text-align:right;"><?= $pct($totalAvg($rows, 'nrw')) ?></td>
                    <td style="text-align:right;"><?= $pct($totalAvg($rows, 'nrw_distribusi_vol_terjual_distribusi')) ?></td>
                    <td style="text-align:right;"><?= $int($totalSum($rows, 'pelayanan_unit_sr')) ?></td>
                    <td style="text-align:right;"><?= $int($totalSum($rows, 'pelayanan_unit_sr_aktif')) ?></td>
                    <td style="text-align:right;"><?= $int($totalSum($rows, 'pelayanan_unit_sr_terpasang')) ?></td>
                    <td colspan="3"></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="31" style="text-align:center;">Tidak Ada Data</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
