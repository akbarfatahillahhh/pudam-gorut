<?php
$row = $row ?? [];
$v = static function (string $k, $default = '') use ($row) {
    return isset($row[$k]) && $row[$k] !== null ? $row[$k] : $default;
};
$isEdit = ! empty($row['id']);
?>
<?php if ($isEdit): ?>
    <input type="hidden" name="ID" value="<?= (int) $row['id'] ?>">
<?php endif; ?>

<div class="row g-2">
    <div class="col-lg-2">
        <label class="form-label mb-1">Tahun</label>
        <select name="tahun" class="form-select form-select-sm">
            <?php foreach ($tahun as $th): ?>
                <option value="<?= (int) $th ?>" <?= (int) $v('tahun', date('Y')) === (int) $th ? 'selected' : '' ?>><?= (int) $th ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-lg-1">
        <label class="form-label mb-1">No</label>
        <input type="text" class="form-control form-control-sm" value="<?= $isEdit ? (int) $v('no') : 'Otomatis' ?>" disabled>
    </div>
    <div class="col-lg-5">
        <label class="form-label mb-1">Nama SPAM *</label>
        <input type="text" name="nama_spam" class="form-control form-control-sm" value="<?= esc($v('nama_spam')) ?>" required>
    </div>
    <div class="col-lg-4">
        <label class="form-label mb-1">Status Keberfungsian</label>
        <select name="status_keberfungsian" class="form-select form-select-sm">
            <option value="">[ Pilih Status ]</option>
            <?php foreach (['Berfungsi', 'Tidak Berfungsi'] as $st): ?>
                <option value="<?= $st ?>" <?= $v('status_keberfungsian') === $st ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-lg-4">
        <label class="form-label mb-1">Titik Koordinat</label>
        <input type="text" name="titik_koordinat" class="form-control form-control-sm" value="<?= esc($v('titik_koordinat')) ?>" placeholder="51N ... E ... N">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">Est. Jarak Ibukota Prov.</label>
        <input type="text" name="est_jarak_ibukota_prov" class="form-control form-control-sm" value="<?= esc($v('est_jarak_ibukota_prov')) ?>" placeholder="± 56 Km">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">Dibangun Oleh</label>
        <input type="text" name="dibangun_oleh" class="form-control form-control-sm" value="<?= esc($v('dibangun_oleh')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">Tahun Dibangun SPAM</label>
        <input type="number" name="tahun_dibangun_spam" class="form-control form-control-sm" value="<?= esc($v('tahun_dibangun_spam')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">Lembaga Pengelola</label>
        <input type="text" name="lembaga_pengelola" class="form-control form-control-sm" value="<?= esc($v('lembaga_pengelola')) ?>">
    </div>

    <div class="col-lg-4">
        <label class="form-label mb-1">Lokasi SPAM</label>
        <input type="text" name="lokasi_spam" class="form-control form-control-sm" value="<?= esc($v('lokasi_spam')) ?>">
    </div>
    <div class="col-lg-3">
        <label class="form-label mb-1">Kecamatan</label>
        <select name="id_kec" id="id_kec" class="form-select form-select-sm">
            <option value="">[ Pilih Kecamatan ]</option>
            <?php foreach ($kecamatan as $k): ?>
                <option value="<?= (int) $k['id_kec'] ?>" <?= (int) $v('id_kec') === (int) $k['id_kec'] ? 'selected' : '' ?>><?= esc($k['kecamatan']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-lg-3">
        <label class="form-label mb-1">Kelurahan/Desa</label>
        <select name="id_kelurahan" id="id_kelurahan" class="form-select form-select-sm">
            <option value="">[ Pilih Kelurahan ]</option>
            <?php foreach ($kelurahan as $l): ?>
                <option value="<?= (int) $l['id_kelurahan'] ?>" data-kec="<?= (int) $l['id_kec'] ?>" <?= (int) $v('id_kelurahan') === (int) $l['id_kelurahan'] ? 'selected' : '' ?>><?= esc($l['kelurahan']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">Keterangan</label>
        <input type="text" name="keterangan" class="form-control form-control-sm" value="<?= esc($v('keterangan')) ?>">
    </div>

    <div class="col-12">
        <label class="form-label mb-1">Wilayah Pelayanan</label>
        <textarea name="wilayah_pelayanan" class="form-control form-control-sm" rows="2"><?= esc($v('wilayah_pelayanan')) ?></textarea>
    </div>

    <div class="col-12"><hr class="my-1"></div>

    <div class="col-lg-2">
        <label class="form-label mb-1">Penduduk Adm. (jiwa)</label>
        <input type="number" name="jumlah_penduduk_jiwa_adm" class="form-control form-control-sm" value="<?= esc($v('jumlah_penduduk_jiwa_adm')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">Penduduk Teknis (jiwa)</label>
        <input type="number" name="jumlah_penduduk_jiwa_teknis" class="form-control form-control-sm" value="<?= esc($v('jumlah_penduduk_jiwa_teknis')) ?>">
    </div>
    <div class="col-lg-3">
        <label class="form-label mb-1">Nama Sumber Air Baku</label>
        <input type="text" name="unit_air_baku_nama_sumber" class="form-control form-control-sm" value="<?= esc($v('unit_air_baku_nama_sumber')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">Tahun Air Baku</label>
        <input type="number" name="unit_air_baku_tahun_dibangun" class="form-control form-control-sm" value="<?= esc($v('unit_air_baku_tahun_dibangun')) ?>">
    </div>
    <div class="col-lg-3">
        <label class="form-label mb-1">Kapasitas Pengambilan (L/det)</label>
        <input type="number" step="any" name="unit_air_baku_kapasitas_pengambilan_l_det" class="form-control form-control-sm" value="<?= esc($v('unit_air_baku_kapasitas_pengambilan_l_det')) ?>">
    </div>

    <div class="col-lg-2">
        <label class="form-label mb-1">IPA Terpasang (L/det)</label>
        <input type="number" step="any" name="kapasitas_ipa_l_det_terpasang" id="ipa_terpasang" class="form-control form-control-sm" value="<?= esc($v('kapasitas_ipa_l_det_terpasang')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">IPA Produksi (L/det) [N]</label>
        <input type="number" step="any" name="kapasitas_ipa_l_det_produksi" id="ipa_produksi" class="form-control form-control-sm" value="<?= esc($v('kapasitas_ipa_l_det_produksi')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">IPA Distribusi (L/det) [P]</label>
        <input type="number" step="any" name="kapasitas_ipa_l_det_distribusi" id="ipa_distribusi" class="form-control form-control-sm" value="<?= esc($v('kapasitas_ipa_l_det_distribusi')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">Distribusi (m3/thn) [Q]</label>
        <input type="number" step="any" name="kapasitas_ipa_l_det_distribusi_m3_tahun" id="dist_m3" class="form-control form-control-sm" value="<?= esc($v('kapasitas_ipa_l_det_distribusi_m3_tahun')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">Vol. Terjual (m3/thn) [S]</label>
        <input type="number" step="any" name="volume_air_terjual_m3_thn" id="vol_m3" class="form-control form-control-sm" value="<?= esc($v('volume_air_terjual_m3_thn')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">Sistem Pengaliran</label>
        <input type="text" name="sistem_pengaliran" class="form-control form-control-sm" value="<?= esc($v('sistem_pengaliran')) ?>">
    </div>

    <div class="col-lg-2">
        <label class="form-label mb-1">% NRW (W, 0.11 = 11%)</label>
        <input type="number" step="any" name="nrw" class="form-control form-control-sm" value="<?= esc($v('nrw')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">SR Total</label>
        <input type="number" name="pelayanan_unit_sr" class="form-control form-control-sm" value="<?= esc($v('pelayanan_unit_sr')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">SR Aktif</label>
        <input type="number" name="pelayanan_unit_sr_aktif" class="form-control form-control-sm" value="<?= esc($v('pelayanan_unit_sr_aktif')) ?>">
    </div>
    <div class="col-lg-2">
        <label class="form-label mb-1">SR Terpasang</label>
        <input type="number" name="pelayanan_unit_sr_terpasang" class="form-control form-control-sm" value="<?= esc($v('pelayanan_unit_sr_terpasang')) ?>">
    </div>
</div>

<div class="alert alert-light border border-dark fs-2 mt-3 mb-0" id="previewTurunan">
    Kolom turunan dihitung otomatis saat simpan:
    R = Q/31536, T = S/31536, U = N-R, X = (R-T)/R.
</div>

<script>
    (function() {
        const $kel = $('#id_kelurahan');
        const semuaOpsi = $kel.find('option').clone();

        function saringKelurahan() {
            const kec = $('#id_kec').val();
            const terpilih = $kel.val();
            $kel.empty();
            semuaOpsi.each(function() {
                const $o = $(this);
                if (!$o.val() || !kec || $o.data('kec') == kec) {
                    $kel.append($o.clone());
                }
            });
            if ($kel.find('option[value="' + terpilih + '"]').length) {
                $kel.val(terpilih);
            }
        }

        $('#id_kec').on('change', function() {
            $kel.val('');
            saringKelurahan();
        });

        saringKelurahan();
    })();

    $('#form-insert').submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "<?= base_url('Billing/Spam/master') ?>",
            data: $(this).serialize(),
            dataType: "json",
            beforeSend: function() {
                Swal.fire({
                    icon: 'warning',
                    title: 'Loading...',
                    html: 'Sedang Diproses',
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
            },
            complete: function() {
                Swal.close();
            },
            success: function(response) {
                if (response.status == 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        $('#modal').modal('hide');
                        $('#table-spam').DataTable().ajax.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message || 'Terjadi kesalahan'
                    });
                }
            }
        });
    });
</script>
