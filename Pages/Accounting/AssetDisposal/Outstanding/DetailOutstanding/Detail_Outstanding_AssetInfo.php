<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center">
        <h3 class="card-title text-sm mb-0">Asset Depreciation Information</h3>
        <div class="card-tools ml-auto d-flex">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>

    <div class="card-body" style="height: 350px;">
        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Acquisition Date
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo datetoindo($TanggalPerolehan); ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Acquisition Cost
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo number_format($HargaPerolehan, 2); ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Asset Category
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo $NmAssetKat; ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Useful Life
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo $NmMsAssetGroup; ?>
            </div>
        </div>

        <br>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Last Depr Date
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo DateToIndo($TanggalPenyusutanAkhirGlobal); ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Accumulated Depr
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo number_format($TotalAkumulasiPenyusutan, 2); ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Book Value
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo number_format($BookValue, 2); ?>
            </div>
        </div>

    </div>
</div>