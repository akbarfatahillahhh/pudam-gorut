<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-bottom bg-light">
                <div>
                    <h1 class="modal-title fs-5 mb-0" id="modalLabel">
                        <i class="fa fa-building-factory-2 me-1"></i> Edit <?= esc($title) ?>
                    </h1>
                    <div class="fs-2 text-muted mt-1">Isi data per bagian, lalu klik Simpan</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="background:#f8fafc">
                <form id="form-insert">
                    <?= view('billing/spam/modal/form', ['row' => $row, 'tahun' => $tahun, 'kecamatan' => $kecamatan, 'kelurahan' => $kelurahan]) ?>
                    <div class="spam-footer text-end">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-success px-3">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
