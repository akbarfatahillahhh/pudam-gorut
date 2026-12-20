<?= $this->extend('layouts/main_billing') ?>
<?= $this->section('content') ?>

<div class="card border border-dark">
    <div class="card-body p-4">
        <style>
            .spam-toolbar {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                margin-bottom: 14px;
            }
            .spam-toolbar-right {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 10px;
            }
            .spam-year-box {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 4px 6px 4px 10px;
                flex-wrap: wrap;
            }
            .spam-year-pills {
                display: inline-flex;
                align-items: center;
                gap: 4px;
            }
            .spam-year-more.dropdown-toggle::after {
                margin-left: 4px;
                vertical-align: middle;
            }
            #spamYearMenu .dropdown-item {
                font-size: 12.5px;
                font-weight: 600;
                padding: 5px 12px;
            }
            #spamYearMenu .dropdown-item.active,
            #spamYearMenu .dropdown-item:active {
                background: var(--primary, #4b67ff);
                color: #fff;
            }
            .spam-year-box > label {
                font-size: 11px;
                font-weight: 700;
                letter-spacing: .03em;
                text-transform: uppercase;
                color: #64748b;
                margin: 0 2px 0 0;
                white-space: nowrap;
            }
            .spam-year-btn {
                border: 1px solid transparent;
                background: transparent;
                color: #475569;
                font-size: 12.5px;
                font-weight: 600;
                padding: 4px 12px;
                border-radius: 6px;
                line-height: 1.4;
                transition: all .15s ease;
                cursor: pointer;
            }
            .spam-year-btn:hover {
                background: #e2e8f0;
                color: #0f172a;
            }
            .spam-year-btn.active {
                background: var(--primary, #4b67ff);
                color: #fff;
                box-shadow: 0 2px 6px rgba(75, 103, 255, .3);
            }
            .spam-actions .btn {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                font-weight: 600;
            }
        </style>

        <div class="spam-toolbar">
            <div>
                <h5 class="card-title fw-semibold mb-0"><?= esc($title) ?></h5>
                <div class="fs-2 text-muted">Keberfungsian SPAM Kabupaten Gorontalo Utara</div>
            </div>
            <div class="spam-toolbar-right">
                <div class="spam-year-box" role="group" aria-label="Filter tahun">
                    <label><i class="fa fa-calendar-alt"></i> Tahun</label>
                    <input type="hidden" id="filterTahun" value="<?= (int) date('Y') ?>">
                    <div class="spam-year-pills" id="spamYearPills"></div>
                    <div class="dropdown d-none" id="spamYearMoreWrap">
                        <button type="button" class="spam-year-btn spam-year-more dropdown-toggle" id="spamYearMore" data-bs-toggle="dropdown" aria-expanded="false">Lainnya</button>
                        <ul class="dropdown-menu dropdown-menu-end" id="spamYearMenu"></ul>
                    </div>
                    <span id="spamYearData" class="d-none"><?= implode(',', array_map('intval', $tahun)) ?></span>
                </div>
                <div class="btn-group spam-actions" role="group">
                    <button type="button" class="btn btn-sm btn-outline-danger" id="exportPdf">
                        <i class="fa fa-file-pdf"></i> PDF
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success" id="btnExportExcel">
                        <i class="fa fa-file-excel"></i> Excel
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" id="btnAdd">
                        <i class="fa fa-plus-circle"></i> Tambah
                    </button>
                </div>
            </div>
        </div>

        <style>
            /* Satu tabel saja (tanpa scrollX): header sticky 2 baris.
               Baris ke-2 turun sebesar tinggi baris pertama (di-set via JS). */
            .table-responsive.spam-scroll {
                position: relative;
                max-height: 70vh;
                overflow: auto;
            }
            #table-spam thead th {
                position: sticky;
                z-index: 2;
                background-color: #f8fafc !important;
            }
            #table-spam thead tr:first-child th {
                top: 0;
            }
            #table-spam thead tr:nth-child(2) th {
                top: var(--spam-head-top, 0px);
            }
        </style>
        <div class="table-responsive spam-scroll">
            <table id="table-spam" class="table table-sm table-hover table-bordered border-dark text-nowrap mb-0 align-middle w-100">
                <thead class="text-black fs-2">
                    <tr class="text-center">
                        <th rowspan="2" class="align-middle">No</th>
                        <th rowspan="2" class="align-middle">Nama SPAM</th>
                        <th rowspan="2" class="align-middle">Titik Koordinat</th>
                        <th rowspan="2" class="align-middle">Est. Jarak Ibukota Prov.</th>
                        <th rowspan="2" class="align-middle">Dibangun Oleh</th>
                        <th rowspan="2" class="align-middle">Tahun Dibangun SPAM</th>
                        <th rowspan="2" class="align-middle">Lokasi SPAM</th>
                        <th rowspan="2" class="align-middle">Wilayah Pelayanan</th>
                        <th colspan="2" class="align-middle">Jumlah Penduduk (jiwa)</th>
                        <th colspan="3" class="align-middle">Unit Air Baku</th>
                        <th colspan="5" class="align-middle">Kapasitas IPA (L/det)</th>
                        <th colspan="2" class="align-middle">Volume Air Terjual</th>
                        <th rowspan="2" class="align-middle">Idle Capacity (L/det)</th>
                        <th rowspan="2" class="align-middle">Sistem Pengaliran</th>
                        <th rowspan="2" class="align-middle">% NRW</th>
                        <th rowspan="2" class="align-middle">% NRW (distribusi - vol terjual) / distribusi</th>
                        <th colspan="3" class="align-middle">Pelayanan Unit SR</th>
                        <th rowspan="2" class="align-middle">Lembaga Pengelola</th>
                        <th rowspan="2" class="align-middle">Status Keberfungsian</th>
                        <th rowspan="2" class="align-middle">Keterangan</th>
                        <th rowspan="2" class="align-middle">#</th>
                    </tr>
                    <tr class="text-center">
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
                <tbody class="text-black fs-2"></tbody>
                <tfoot class="text-black fs-2 fw-semibold"></tfoot>
            </table>
        </div>
    </div>
</div>
<div class="modal-place"></div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    const fmt = (v, d = 2) => (v === null || v === undefined || v === '') ? '-' : Number(v).toLocaleString('id-ID', {
        minimumFractionDigits: d,
        maximumFractionDigits: d
    });
    const int = (v) => (v === null || v === undefined || v === '') ? '-' : Number(v).toLocaleString('id-ID');

    // UTM (zone + E + N) -> lat/lon (WGS84), untuk link Google Maps.
    const utmKeLatLon = (zona, e, n, hem) => {
        const a = 6378137.0, f = 1 / 298.257223563, k0 = 0.9996;
        const e2 = f * (2 - f), ep2 = e2 / (1 - e2);
        const x = e - 500000.0;
        const y = (hem === 'S') ? n - 10000000.0 : n;
        const mu = (y / k0) / (a * (1 - e2 / 4 - 3 * e2 * e2 / 64 - 5 * Math.pow(e2, 3) / 256));
        const e1 = (1 - Math.sqrt(1 - e2)) / (1 + Math.sqrt(1 - e2));
        const p1 = mu + (3 * e1 / 2 - 27 * Math.pow(e1, 3) / 32) * Math.sin(2 * mu)
            + (21 * e1 * e1 / 16 - 55 * Math.pow(e1, 4) / 32) * Math.sin(4 * mu)
            + (151 * Math.pow(e1, 3) / 96) * Math.sin(6 * mu)
            + (1097 * Math.pow(e1, 4) / 512) * Math.sin(8 * mu);
        const C1 = ep2 * Math.pow(Math.cos(p1), 2), T1 = Math.pow(Math.tan(p1), 2);
        const N1 = a / Math.sqrt(1 - e2 * Math.pow(Math.sin(p1), 2));
        const R1 = a * (1 - e2) / Math.pow(1 - e2 * Math.pow(Math.sin(p1), 2), 1.5);
        const D = x / (N1 * k0);
        const lat = p1 - (N1 * Math.tan(p1) / R1) * (D * D / 2
            - (5 + 3 * T1 + 10 * C1 - 4 * C1 * C1 - 9 * ep2) * Math.pow(D, 4) / 24
            + (61 + 90 * T1 + 298 * C1 + 45 * T1 * T1 - 252 * ep2 - 3 * C1 * C1) * Math.pow(D, 6) / 720);
        const lon0 = ((zona - 1) * 6 - 180 + 3) * Math.PI / 180;
        const lon = lon0 + (D - (1 + 2 * T1 + C1) * Math.pow(D, 3) / 6
            + (5 - 2 * C1 + 28 * T1 - 3 * C1 * C1 + 8 * ep2 + 24 * T1 * T1) * Math.pow(D, 5) / 120) / Math.cos(p1);
        return [lat * 180 / Math.PI, lon * 180 / Math.PI];
    };

    // "51N 480736.87 E  88650.62 N" -> URL Google Maps; selain format UTM -> null.
    const mapsUrl = (teks) => {
        if (!teks) return null;
        const s = String(teks).trim();
        const utm = s.match(/^(\d{1,2})\s*([A-Z])\s+([\d.]+)\s*E\s+([\d.]+)\s*([NS])$/i);
        if (utm) {
            const [lat, lon] = utmKeLatLon(parseInt(utm[1], 10), parseFloat(utm[3]), parseFloat(utm[4]), utm[5].toUpperCase());
            return 'https://www.google.com/maps?q=' + lat.toFixed(6) + ',' + lon.toFixed(6);
        }
        const latlon = s.match(/^(-?\d+(?:\.\d+)?)\s*[,;]\s*(-?\d+(?:\.\d+)?)$/);
        if (latlon) {
            return 'https://www.google.com/maps?q=' + latlon[1] + ',' + latlon[2];
        }
        return null;
    };

    const kolom = [{
            data: 'no',
            class: 'text-center',
            searchable: false
        },
        {
            data: 'nama_spam',
            render: (d) => '<span class="fw-semibold">' + (d ?? '') + '</span>'
        },
        {
            data: 'titik_koordinat',
            render: (d, type) => {
                if (type !== 'display' || !d) return d ?? '';
                const url = mapsUrl(d);
                if (!url) return d;
                return '<a href="' + url + '" target="_blank" rel="noopener" class="text-primary text-decoration-underline" title="Buka di Google Maps">' + d + ' <i class="fa fa-external-link-alt fs-2"></i></a>';
            }
        },
        {
            data: 'est_jarak_ibukota_prov',
            class: 'text-center'
        },
        {
            data: 'dibangun_oleh',
            class: 'text-center'
        },
        {
            data: 'tahun_dibangun_spam',
            class: 'text-center'
        },
        {
            data: 'lokasi_spam'
        },
        {
            data: 'wilayah_pelayanan',
            class: 'text-wrap',
            width: '180px'
        },
        {
            data: 'jumlah_penduduk_jiwa_adm',
            class: 'text-end',
            render: (d) => int(d)
        },
        {
            data: 'jumlah_penduduk_jiwa_teknis',
            class: 'text-end',
            render: (d) => int(d)
        },
        {
            data: 'unit_air_baku_nama_sumber'
        },
        {
            data: 'unit_air_baku_tahun_dibangun',
            class: 'text-center'
        },
        {
            data: 'unit_air_baku_kapasitas_pengambilan_l_det',
            class: 'text-end',
            render: (d) => fmt(d)
        },
        {
            data: 'kapasitas_ipa_l_det_terpasang',
            class: 'text-end',
            render: (d) => fmt(d)
        },
        {
            data: 'kapasitas_ipa_l_det_produksi',
            class: 'text-end',
            render: (d) => fmt(d)
        },
        {
            data: 'kapasitas_ipa_l_det_distribusi',
            class: 'text-end',
            render: (d) => fmt(d)
        },
        {
            data: 'kapasitas_ipa_l_det_distribusi_m3_tahun',
            class: 'text-end',
            render: (d) => int(d)
        },
        {
            data: 'kapasitas_ipa_l_det_distribusi_l_det',
            class: 'text-end',
            render: (d) => fmt(d, 4)
        },
        {
            data: 'volume_air_terjual_m3_thn',
            class: 'text-end',
            render: (d) => int(d)
        },
        {
            data: 'volume_air_terjual_l_det',
            class: 'text-end',
            render: (d) => fmt(d, 4)
        },
        {
            data: 'idle_capacity_l_det',
            class: 'text-end',
            render: (d) => fmt(d, 4)
        },
        {
            data: 'sistem_pengaliran'
        },
        {
            data: 'nrw',
            class: 'text-end',
            render: (d) => (d === null || d === undefined) ? '-' : (Number(d) * 100).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%'
        },
        {
            data: 'nrw_distribusi_vol_terjual_distribusi',
            class: 'text-end',
            render: (d) => (d === null || d === undefined) ? '-' : (Number(d) * 100).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%'
        },
        {
            data: 'pelayanan_unit_sr',
            class: 'text-end',
            render: (d) => int(d)
        },
        {
            data: 'pelayanan_unit_sr_aktif',
            class: 'text-end',
            render: (d) => int(d)
        },
        {
            data: 'pelayanan_unit_sr_terpasang',
            class: 'text-end',
            render: (d) => int(d)
        },
        {
            data: 'lembaga_pengelola'
        },
        {
            data: 'status_keberfungsian',
            render: (d) => {
                const warna = d === 'Berfungsi' ? 'bg-success' : 'bg-danger';
                return d ? '<span class="badge ' + warna + ' rounded">' + d + '</span>' : '-';
            }
        },
        {
            data: 'keterangan',
            class: 'text-wrap',
            width: '160px'
        },
        {
            data: 'action',
            class: 'text-center',
            orderable: false,
            searchable: false
        },
    ];

    const table = $('#table-spam').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        order: [],
        ajax: {
            url: "<?= base_url('Billing/Spam/data') ?>",
            type: "post",
            data: function(d) {
                d.tahun = $('#filterTahun').val();
            }
        },
        columns: kolom,
        drawCallback: function() {
            const api = this.api();
            const $tf = $('#table-spam tfoot');
            if (!$tf.find('tr').length) {
                $tf.html('<tr>' + Array(31).fill('<td></td>').join('') + '</tr>');
            }
            $.getJSON("<?= base_url('Billing/Spam/ringkasan') ?>", { tahun: $('#filterTahun').val() }, function(t) {
                const cells = $tf.find('td');
                cells.eq(0).text('TOTAL');
                cells.eq(8).addClass('text-end').text(int(t.jumlah_penduduk_jiwa_adm));
                cells.eq(9).addClass('text-end').text(int(t.jumlah_penduduk_jiwa_teknis));
                cells.eq(12).addClass('text-end').text(fmt(t.unit_air_baku_kapasitas_pengambilan_l_det));
                cells.eq(13).addClass('text-end').text(fmt(t.kapasitas_ipa_l_det_terpasang));
                cells.eq(14).addClass('text-end').text(fmt(t.kapasitas_ipa_l_det_produksi));
                cells.eq(15).addClass('text-end').text(fmt(t.kapasitas_ipa_l_det_distribusi));
                cells.eq(16).addClass('text-end').text(int(t.kapasitas_ipa_l_det_distribusi_m3_tahun));
                cells.eq(17).addClass('text-end').text(fmt(t.kapasitas_ipa_l_det_distribusi_l_det, 4));
                cells.eq(18).addClass('text-end').text(int(t.volume_air_terjual_m3_thn));
                cells.eq(19).addClass('text-end').text(fmt(t.volume_air_terjual_l_det, 4));
                cells.eq(20).addClass('text-end').text(fmt(t.idle_capacity_l_det, 4));
                cells.eq(22).addClass('text-end').text(t.nrw === null ? '-' : (Number(t.nrw) * 100).toFixed(2) + '%');
                cells.eq(23).addClass('text-end').text(t.nrw_distribusi_vol_terjual_distribusi === null ? '-' : (Number(t.nrw_distribusi_vol_terjual_distribusi) * 100).toFixed(2) + '%');
                cells.eq(24).addClass('text-end').text(int(t.pelayanan_unit_sr));
                cells.eq(25).addClass('text-end').text(int(t.pelayanan_unit_sr_aktif));
                cells.eq(26).addClass('text-end').text(int(t.pelayanan_unit_sr_terpasang));
            });
        }
    });

    function aturTinggiHeader() {
        const baris1 = document.querySelector('#table-spam thead tr');
        if (baris1) {
            document.getElementById('table-spam').style.setProperty('--spam-head-top', Math.round(baris1.getBoundingClientRect().height) + 'px');
        }
    }
    aturTinggiHeader();
    $(window).on('resize', aturTinggiHeader);

    // Filter tahun: pill untuk tahun aktif + tahun terbaru (maks MAKS_PILL),
    // sisanya masuk dropdown "Lainnya" agar toolbar tidak memanjang.
    const MAKS_PILL = 2;
    let spamYears = ($('#spamYearData').text() || '').split(',')
        .map(function(x) { return parseInt(x, 10); })
        .filter(function(x) { return !isNaN(x); });

    function renderTahun() {
        const aktif = parseInt($('#filterTahun').val(), 10);
        if (spamYears.indexOf(aktif) === -1) spamYears.push(aktif);
        spamYears = Array.from(new Set(spamYears)).sort(function(a, b) { return b - a; });

        const pills = [aktif];
        for (let i = 0; i < spamYears.length && pills.length < MAKS_PILL; i++) {
            if (pills.indexOf(spamYears[i]) === -1) pills.push(spamYears[i]);
        }
        pills.sort(function(a, b) { return b - a; });
        const sisa = spamYears.filter(function(th) { return pills.indexOf(th) === -1; });

        const $pills = $('#spamYearPills').empty();
        pills.forEach(function(th) {
            $pills.append($('<button type="button" class="spam-year-btn"></button>')
                .toggleClass('active', th === aktif)
                .attr('data-tahun', th).data('tahun', th).text(th));
        });

        const $menu = $('#spamYearMenu').empty();
        sisa.forEach(function(th) {
            $menu.append($('<li></li>').append(
                $('<button type="button" class="dropdown-item"></button>')
                    .attr('data-tahun', th).data('tahun', th).text(th)
            ));
        });
        $('#spamYearMore').text('Lainnya (' + sisa.length + ')');
        $('#spamYearMoreWrap').toggleClass('d-none', sisa.length === 0);
    }

    function pilihTahun(th) {
        th = parseInt(th, 10);
        const berubah = parseInt($('#filterTahun').val(), 10) !== th;
        $('#filterTahun').val(th);
        renderTahun();
        if (berubah) $('#filterTahun').trigger('change');
    }

    $(document).on('click', '#spamYearPills .spam-year-btn', function() {
        if ($(this).hasClass('active')) return;
        pilihTahun($(this).data('tahun'));
    });
    $(document).on('click', '#spamYearMenu .dropdown-item', function() {
        pilihTahun($(this).data('tahun'));
    });

    renderTahun();

    $('#filterTahun').change(function() {
        table.ajax.reload();
    });

    $('#btnAdd').click(function() {
        $.ajax({
            type: "get",
            url: "<?= base_url('Billing/Spam/new') ?>",
            dataType: "json",
            success: function(response) {
                $('.modal-place').html("").html(response.html);
                $('.modal-place #modal').modal('show');
            }
        });
    });

    function edit(id) {
        $.ajax({
            type: "get",
            url: "<?= base_url('Billing/Spam/edit') ?>",
            data: { id: id },
            dataType: "json",
            success: function(response) {
                $('.modal-place').html("").html(response.html);
                $('.modal-place #modal').modal('show');
            }
        });
    }

    function hapus(id) {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Anda tidak akan bisa mengembalikan data ini!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "<?= base_url('Billing/Spam/master') ?>",
                    data: { ID: id },
                    dataType: "json",
                    success: function(response) {
                        if (response.status == 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => table.ajax.reload());
                        }
                    }
                });
            }
        });
    }

    $('#btnExportExcel').click(function(e) {
        e.preventDefault();
        window.location.href = "<?= base_url('Billing/Spam/export_excel') ?>?tahun=" + $('#filterTahun').val();
    });

    $('#exportPdf').click(function(e) {
        e.preventDefault();
        $.ajax({
            type: "get",
            url: "<?= base_url('Billing/Spam/modal_export_pdf') ?>",
            dataType: "json",
            success: function(response) {
                $('.modal-place').html("").html(response.html);
                $('.modal-place #modal').modal('show');
            }
        });
    });
</script>
<?= $this->endSection() ?>
