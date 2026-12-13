<?= $this->extend('layouts/default') ?>
<?= $this->section('content') ?>
<div class="card border border-dark">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-12">
                <h5 class="card-title fw-semibold mb-4">Laporan <?= $title ?></h5>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table-laporan-permintaan" class="table table-sm table-bordered table-hover table-striped border-dark mb-0 w-100 align-middle pt-2">
                <thead class="text-black">
                    <tr>
                        <th class="text-center align-middle border-top border-dark">
                            <h6 class="fw-semibold mb-0">#</h6>
                        </th>
                        <th class="text-center align-middle border-top border-dark">
                            <h6 class="fw-semibold mb-0">TGL. PERMINTAAN</h6>
                        </th>
                        <th class="text-center align-middle border-top border-dark">
                            <h6 class="fw-semibold mb-0">BARANG</h6>
                        </th>
                        <th class="text-center align-middle border-top border-dark">
                            <h6 class="fw-semibold mb-0">SATUAN</h6>
                        </th>
                        <th class="text-center align-middle border-top border-dark">
                            <h6 class="fw-semibold mb-0">QTY</h6>
                        </th>
                    </tr>
                </thead>
                <tbody class="text-black"></tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
    $('#table-laporan-permintaan').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "<?= base_url('Logistik/BarangKeluar/Laporan_permintaan/data') ?>",
            type: "post",
        },
        columns: [
            { data: null, orderable: false, searchable: false, className: 'text-center' },
            { data: 'TANGGAL_PERMINTAAN', name: 'TANGGAL_PERMINTAAN' },
            { data: 'BARANG', name: 'BARANG' },
            { data: 'SATUAN', name: 'SATUAN' },
            { data: 'QTY', name: 'QTY', className: 'text-end' },
        ],
        createdRow: function(row, data, index) {
            $('td', row).eq(0).html(index + 1);
        }
    });
</script>
<?= $this->endSection() ?>
