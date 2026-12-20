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

<style>
    #form-insert .spam-label {
        font-size: 11px;
        letter-spacing: .02em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 3px;
    }
    #form-insert .spam-top {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
    }
    #form-insert .spam-tabs {
        gap: 4px;
        border-bottom: 1px solid #e2e8f0 !important;
        padding-bottom: 8px;
        margin-bottom: 0;
    }
    #form-insert .spam-tabs .nav-link {
        font-size: 12.5px;
        padding: 7px 12px;
        border-radius: 7px;
        white-space: nowrap;
    }
    #form-insert .spam-tabs .nav-link .spam-tab-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        font-size: 10px;
        margin-right: 5px;
        background: #e2e8f0;
        color: #475569;
    }
    #form-insert .spam-tabs .nav-link.active .spam-tab-num {
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }
    #form-insert .spam-pane {
        border: 1px solid #e2e8f0;
        border-top: 0;
        border-radius: 0 0 10px 10px;
        padding: 14px;
        background: #fff;
    }
    #form-insert .spam-section-title {
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin: 4px 0 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    #form-insert .spam-section-title i {
        color: var(--primary, #4b67ff);
    }
    #form-insert .input-group-text {
        font-size: 11px;
        background: #f1f5f9;
        color: #64748b;
        min-width: 44px;
        justify-content: center;
    }
    #form-insert .spam-derived {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        padding: 10px 12px;
    }
    #form-insert .spam-derived .spam-dv {
        font-size: 15px;
        font-weight: 700;
        color: #166534;
        font-variant-numeric: tabular-nums;
    }
    #form-insert .spam-derived .spam-dl {
        font-size: 10px;
        color: #15803d;
        text-transform: uppercase;
        letter-spacing: .03em;
    }
    /* Samakan ukuran input & select (termasuk input-group): 13px, tinggi 32px. */
    #form-insert .form-control,
    #form-insert .form-control-sm,
    #form-insert .form-select,
    #form-insert .form-select-sm {
        font-size: 13px !important;
        padding: 5px 10px !important;
        min-height: 32px !important;
        height: 32px;
        line-height: 1.4;
        border-radius: 6px;
        color: #334155;
    }
    #form-insert .form-select,
    #form-insert .form-select-sm {
        padding-right: 32px !important;
        background-position: right 10px center;
        background-size: 14px 10px;
        cursor: pointer;
    }
    #form-insert .input-group-sm > .form-control,
    #form-insert .input-group-sm > .input-group-text {
        font-size: 13px !important;
        padding: 5px 8px !important;
        min-height: 32px !important;
        height: 32px;
        border-radius: 6px;
    }
    #form-insert .input-group-sm > .form-control:not(:last-child),
    #form-insert .input-group-sm > .input-group-text:not(:last-child) {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    #form-insert .input-group-sm > .input-group-text:last-child,
    #form-insert .input-group-sm > .form-control:last-child {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
    #form-insert .input-group-sm > .input-group-text {
        font-weight: 600;
        letter-spacing: .01em;
    }
    #form-insert select.form-select-sm option {
        padding: 6px 10px;
        font-size: 13px;
    }
    #form-insert textarea.form-control {
        height: auto !important;
        min-height: 60px !important;
        resize: vertical;
        min-height: 60px;
    }
    #form-insert .spam-footer {
        position: sticky;
        bottom: 0;
        background: #fff;
        border-top: 1px solid #e2e8f0;
        padding: 10px 0 0;
        margin-top: 12px;
        z-index: 2;
    }
</style>

<div class="spam-top mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-lg-2">
            <label class="form-label spam-label">Tahun</label>
            <select name="tahun" id="spamTahun" class="form-select form-select-sm">
                <?php foreach ($tahun as $th): ?>
                    <option value="<?= (int) $th ?>" <?= (int) $v('tahun', date('Y')) === (int) $th ? 'selected' : '' ?>><?= (int) $th ?></option>
                <?php endforeach; ?>
                <option value="__baru">+ Tahun baru...</option>
            </select>
            <input type="number" id="spamTahunBaru" class="form-control form-control-sm mt-1 d-none" min="2000" max="2100" placeholder="mis. 2027" aria-label="Tahun baru">
        </div>
        <div class="col-lg-4">
            <label class="form-label spam-label">Nama SPAM <span class="text-danger">*</span></label>
            <input type="text" name="nama_spam" id="spamNama" class="form-control form-control-sm" value="<?= esc($v('nama_spam')) ?>" placeholder="Contoh: SPAM TOLONGIO" required autocomplete="off">
        </div>
        <div class="col-lg-2">
            <label class="form-label spam-label">Status</label>
            <select name="status_keberfungsian" class="form-select form-select-sm">
                <option value="">[ Pilih Status ]</option>
                <?php foreach (['Berfungsi', 'Tidak Berfungsi'] as $st): ?>
                    <option value="<?= $st ?>" <?= $v('status_keberfungsian') === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-lg-4">
            <label class="form-label spam-label">Lembaga Pengelola</label>
            <input type="text" name="lembaga_pengelola" class="form-control form-control-sm" value="<?= esc($v('lembaga_pengelola')) ?>">
        </div>
    </div>
</div>

<ul class="nav nav-pills spam-tabs" id="spamTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-lokasi" type="button" role="tab">
            <span class="spam-tab-num">1</span>Identitas &amp; Lokasi
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-penduduk" type="button" role="tab">
            <span class="spam-tab-num">2</span>Penduduk &amp; Air Baku
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-ipa" type="button" role="tab">
            <span class="spam-tab-num">3</span>IPA &amp; Distribusi
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-sr" type="button" role="tab">
            <span class="spam-tab-num">4</span>Pelayanan SR
        </button>
    </li>
</ul>

<div class="tab-content">
    <!-- Tab 1: Identitas & Lokasi -->
    <div class="tab-pane fade show active spam-pane" id="tab-lokasi" role="tabpanel">
        <div class="spam-section-title"><i class="fa fa-map-marker-alt"></i> Lokasi</div>
        <div class="row g-2 mb-3">
            <div class="col-lg-3">
                <label class="form-label spam-label">Kecamatan</label>
                <select name="id_kec" id="id_kec" class="form-select form-select-sm">
                    <option value="">[ Pilih Kecamatan ]</option>
                    <?php foreach ($kecamatan as $k): ?>
                        <option value="<?= (int) $k['id_kec'] ?>" <?= (int) $v('id_kec') === (int) $k['id_kec'] ? 'selected' : '' ?>><?= esc($k['kecamatan']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-3">
                <label class="form-label spam-label">Kelurahan / Desa</label>
                <select name="id_kelurahan" id="id_kelurahan" class="form-select form-select-sm">
                    <option value="">[ Pilih Kelurahan ]</option>
                    <?php foreach ($kelurahan as $l): ?>
                        <option value="<?= (int) $l['id_kelurahan'] ?>" data-kec="<?= (int) $l['id_kec'] ?>" <?= (int) $v('id_kelurahan') === (int) $l['id_kelurahan'] ? 'selected' : '' ?>><?= esc($l['kelurahan']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-6">
                <label class="form-label spam-label">Lokasi SPAM</label>
                <input type="text" name="lokasi_spam" class="form-control form-control-sm" value="<?= esc($v('lokasi_spam')) ?>" placeholder="Contoh: DESA TOLONGIO KEC. ANGGREK">
            </div>
            <div class="col-lg-6">
                <label class="form-label spam-label">Titik Koordinat</label>
                <input type="text" name="titik_koordinat" class="form-control form-control-sm" value="<?= esc($v('titik_koordinat')) ?>" placeholder="51N ... E ... N">
            </div>
            <div class="col-lg-6">
                <label class="form-label spam-label">Est. Jarak Ibukota Prov.</label>
                <input type="text" name="est_jarak_ibukota_prov" class="form-control form-control-sm" value="<?= esc($v('est_jarak_ibukota_prov')) ?>" placeholder="± 56 Km">
            </div>
            <div class="col-12">
                <label class="form-label spam-label">Wilayah Pelayanan</label>
                <textarea name="wilayah_pelayanan" class="form-control form-control-sm" rows="2" placeholder="Daftar desa/kelurahan dilayani"><?= esc($v('wilayah_pelayanan')) ?></textarea>
            </div>
        </div>

        <div class="spam-section-title"><i class="fa fa-info-circle"></i> Pembangunan &amp; Keterangan</div>
        <div class="row g-2">
            <div class="col-lg-2">
                <label class="form-label spam-label">Tahun Dibangun SPAM</label>
                <input type="number" name="tahun_dibangun_spam" class="form-control form-control-sm" value="<?= esc($v('tahun_dibangun_spam')) ?>" placeholder="2016">
            </div>
            <div class="col-lg-3">
                <label class="form-label spam-label">Dibangun Oleh</label>
                <input type="text" name="dibangun_oleh" class="form-control form-control-sm" value="<?= esc($v('dibangun_oleh')) ?>" placeholder="APBN / APBD / ...">
            </div>
            <div class="col-lg-2">
                <label class="form-label spam-label">Sistem Pengaliran</label>
                <input type="text" name="sistem_pengaliran" class="form-control form-control-sm" value="<?= esc($v('sistem_pengaliran')) ?>" placeholder="Gravitasi">
            </div>
            <div class="col-lg-5">
                <label class="form-label spam-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control form-control-sm" value="<?= esc($v('keterangan')) ?>">
            </div>
        </div>
    </div>

    <!-- Tab 2: Penduduk & Air Baku -->
    <div class="tab-pane fade spam-pane" id="tab-penduduk" role="tabpanel">
        <div class="spam-section-title"><i class="fa fa-users"></i> Jumlah Penduduk Terlayani</div>
        <div class="row g-2 mb-3">
            <div class="col-lg-3">
                <label class="form-label spam-label">Penduduk Adm. (jiwa)</label>
                <div class="input-group input-group-sm">
                    <input type="number" name="jumlah_penduduk_jiwa_adm" class="form-control" value="<?= esc($v('jumlah_penduduk_jiwa_adm')) ?>">
                    <span class="input-group-text">jiwa</span>
                </div>
            </div>
            <div class="col-lg-3">
                <label class="form-label spam-label">Penduduk Teknis (jiwa)</label>
                <div class="input-group input-group-sm">
                    <input type="number" name="jumlah_penduduk_jiwa_teknis" class="form-control" value="<?= esc($v('jumlah_penduduk_jiwa_teknis')) ?>">
                    <span class="input-group-text">jiwa</span>
                </div>
            </div>
        </div>

        <div class="spam-section-title"><i class="fa fa-water"></i> Unit Air Baku</div>
        <div class="row g-2">
            <div class="col-lg-5">
                <label class="form-label spam-label">Nama Sumber</label>
                <input type="text" name="unit_air_baku_nama_sumber" class="form-control form-control-sm" value="<?= esc($v('unit_air_baku_nama_sumber')) ?>" placeholder="Contoh: Sungai Didingga">
            </div>
            <div class="col-lg-3">
                <label class="form-label spam-label">Tahun Dibangun</label>
                <input type="number" name="unit_air_baku_tahun_dibangun" class="form-control form-control-sm" value="<?= esc($v('unit_air_baku_tahun_dibangun')) ?>" placeholder="2016">
            </div>
            <div class="col-lg-4">
                <label class="form-label spam-label">Kapasitas Pengambilan</label>
                <div class="input-group input-group-sm">
                    <input type="number" step="any" name="unit_air_baku_kapasitas_pengambilan_l_det" class="form-control" value="<?= esc($v('unit_air_baku_kapasitas_pengambilan_l_det')) ?>">
                    <span class="input-group-text">L/det</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 3: IPA & Distribusi -->
    <div class="tab-pane fade spam-pane" id="tab-ipa" role="tabpanel">
        <div class="spam-section-title"><i class="fa fa-industry"></i> Kapasitas IPA</div>
        <div class="row g-2 mb-3">
            <div class="col-lg-3">
                <label class="form-label spam-label">Terpasang</label>
                <div class="input-group input-group-sm">
                    <input type="number" step="any" name="kapasitas_ipa_l_det_terpasang" id="ipa_terpasang" class="form-control" value="<?= esc($v('kapasitas_ipa_l_det_terpasang')) ?>">
                    <span class="input-group-text">L/det</span>
                </div>
            </div>
            <div class="col-lg-3">
                <label class="form-label spam-label">Produksi <span class="text-muted">[N]</span></label>
                <div class="input-group input-group-sm">
                    <input type="number" step="any" name="kapasitas_ipa_l_det_produksi" id="ipa_produksi" class="form-control" value="<?= esc($v('kapasitas_ipa_l_det_produksi')) ?>">
                    <span class="input-group-text">L/det</span>
                </div>
            </div>
            <div class="col-lg-3">
                <label class="form-label spam-label">Distribusi <span class="text-muted">[P]</span></label>
                <div class="input-group input-group-sm">
                    <input type="number" step="any" name="kapasitas_ipa_l_det_distribusi" id="ipa_distribusi" class="form-control" value="<?= esc($v('kapasitas_ipa_l_det_distribusi')) ?>">
                    <span class="input-group-text">L/det</span>
                </div>
            </div>
        </div>

        <div class="spam-section-title"><i class="fa fa-tint"></i> Distribusi &amp; Penjualan Air</div>
        <div class="row g-2 mb-3">
            <div class="col-lg-3">
                <label class="form-label spam-label">Distribusi <span class="text-muted">[Q]</span></label>
                <div class="input-group input-group-sm">
                    <input type="number" step="any" name="kapasitas_ipa_l_det_distribusi_m3_tahun" id="dist_m3" class="form-control" value="<?= esc($v('kapasitas_ipa_l_det_distribusi_m3_tahun')) ?>">
                    <span class="input-group-text">m³/thn</span>
                </div>
            </div>
            <div class="col-lg-3">
                <label class="form-label spam-label">Volume Air Terjual <span class="text-muted">[S]</span></label>
                <div class="input-group input-group-sm">
                    <input type="number" step="any" name="volume_air_terjual_m3_thn" id="vol_m3" class="form-control" value="<?= esc($v('volume_air_terjual_m3_thn')) ?>">
                    <span class="input-group-text">m³/thn</span>
                </div>
            </div>
            <div class="col-lg-3">
                <label class="form-label spam-label">% NRW <span class="text-muted">[W]</span></label>
                <div class="input-group input-group-sm">
                    <input type="number" step="any" name="nrw" class="form-control" value="<?= esc($v('nrw')) ?>" placeholder="0.11">
                    <span class="input-group-text">rasio</span>
                </div>
                <div class="spam-label mt-1" style="text-transform:none">0.11 = 11%</div>
            </div>
        </div>

        <div class="spam-derived">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="spam-section-title mb-0" style="margin:0"><i class="fa fa-calculator"></i> Hasil Hitung Otomatis</div>
                <span class="badge bg-success-subtle text-success" style="font-size:10px">tersimpan saat Simpan</span>
            </div>
            <div class="row g-2 text-center">
                <div class="col-6 col-lg-3">
                    <div class="spam-dv" id="dvR">-</div>
                    <div class="spam-dl">R &middot; Distribusi (L/det) = Q / 31536</div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="spam-dv" id="dvT">-</div>
                    <div class="spam-dl">T &middot; Terjual (L/det) = S / 31536</div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="spam-dv" id="dvU">-</div>
                    <div class="spam-dl">U &middot; Idle Capacity = N &minus; R</div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="spam-dv" id="dvX">-</div>
                    <div class="spam-dl">X &middot; % NRW Distribusi = (R &minus; T) / R</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 4: Pelayanan SR -->
    <div class="tab-pane fade spam-pane" id="tab-sr" role="tabpanel">
        <div class="spam-section-title"><i class="fa fa-home"></i> Pelayanan Unit SR</div>
        <div class="row g-2">
            <div class="col-lg-4">
                <label class="form-label spam-label">Total SR</label>
                <div class="input-group input-group-sm">
                    <input type="number" name="pelayanan_unit_sr" class="form-control" value="<?= esc($v('pelayanan_unit_sr')) ?>">
                    <span class="input-group-text">unit</span>
                </div>
            </div>
            <div class="col-lg-4">
                <label class="form-label spam-label">SR Aktif</label>
                <div class="input-group input-group-sm">
                    <input type="number" name="pelayanan_unit_sr_aktif" class="form-control" value="<?= esc($v('pelayanan_unit_sr_aktif')) ?>">
                    <span class="input-group-text">unit</span>
                </div>
            </div>
            <div class="col-lg-4">
                <label class="form-label spam-label">SR Terpasang</label>
                <div class="input-group input-group-sm">
                    <input type="number" name="pelayanan_unit_sr_terpasang" class="form-control" value="<?= esc($v('pelayanan_unit_sr_terpasang')) ?>">
                    <span class="input-group-text">unit</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        const $form = $('#form-insert');
        const $tahun = $('#spamTahun');
        const $tahunBaru = $('#spamTahunBaru');

        $tahun.on('change', function() {
            if ($(this).val() === '__baru') {
                $tahunBaru.removeClass('d-none').focus();
            } else {
                $tahunBaru.addClass('d-none').val('');
            }
        });

        // --- Kelurahan mengikuti kecamatan ---
        const $kel = $('#id_kelurahan');
        const semuaOpsi = $kel.find('option').clone();
        const $kec = $('#id_kec');

        function saringKelurahan() {
            const kec = $kec.val();
            const terpilih = $kel.val();
            $kel.empty();
            $kel.append(semuaOpsi.first().clone());
            semuaOpsi.each(function() {
                const $o = $(this);
                if ($o.val() && (!kec || String($o.data('kec')) === String(kec))) {
                    $kel.append($o.clone());
                }
            });
            if ($kel.find('option[value="' + terpilih + '"]').length) {
                $kel.val(terpilih);
            }
        }

        $kec.on('change', function() {
            $kel.val('');
            saringKelurahan();
        });
        saringKelurahan();

        // --- Preview kolom turunan ---
        function angka(sel) {
            const val = $(sel).val();
            if (val === '' || val === null) return null;
            const n = parseFloat(val);
            return isNaN(n) ? null : n;
        }
        function fmt(n, dec) {
            return n === null ? '-' : n.toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec });
        }

        function hitungTurunan() {
            const n = angka('#ipa_produksi');
            const q = angka('#dist_m3');
            const s = angka('#vol_m3');

            const r = q !== null ? q / 31536 : null;
            const t = s !== null ? s / 31536 : null;
            const u = (n !== null && r !== null) ? n - r : null;
            const x = (r !== null && t !== null && r !== 0) ? (r - t) / r : null;

            $('#dvR').text(fmt(r, 4));
            $('#dvT').text(fmt(t, 4));
            $('#dvU').text(fmt(u, 2));
            $('#dvX').text(x === null ? '-' : (x * 100).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%');
        }

        $('#ipa_produksi, #dist_m3, #vol_m3').on('input', hitungTurunan);
        hitungTurunan();

        // --- Submit ---
        $form.off('submit').on('submit', function(e) {
            e.preventDefault();

            const nama = $('#spamNama');
            if (!nama.val().trim()) {
                nama.addClass('is-invalid').focus();
                const tab = bootstrap.Tab.getOrCreateInstance(document.querySelector('[data-bs-target="#tab-lokasi"]'));
                tab.show();
                return;
            }
            nama.removeClass('is-invalid');

            let kirim = $form.serializeArray();
            if ($tahun.val() === '__baru') {
                const th = parseInt($tahunBaru.val(), 10);
                if (!th || th < 2000 || th > 2100) {
                    $tahunBaru.addClass('is-invalid').focus();
                    return;
                }
                $tahunBaru.removeClass('is-invalid');
                kirim = kirim.filter(function(o) { return o.name !== 'tahun'; });
                kirim.push({ name: 'tahun', value: String(th) });
            }

            const $btn = $form.find('button[type="submit"]');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            $.ajax({
                type: 'POST',
                url: "<?= base_url('Billing/Spam/master') ?>",
                data: $.param(kirim),
                dataType: 'json',
            }).done(function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(function() {
                        $('#modal').modal('hide');
                        if (response.tahun) {
                            pilihTahun(response.tahun);
                        } else {
                            $('#table-spam').DataTable().ajax.reload();
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message || 'Terjadi kesalahan'
                    });
                }
            }).fail(function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan server (' + xhr.status + ')'
                });
            }).always(function() {
                $btn.prop('disabled', false).html('<i class="fa fa-save"></i> Simpan');
            });
        });
    })();
</script>
