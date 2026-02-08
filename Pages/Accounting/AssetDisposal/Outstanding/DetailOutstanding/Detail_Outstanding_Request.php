<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center">
        <h3 class="card-title text-sm mb-0">Request Information</h3>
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
                Request ID
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo $IdDisposalHd; ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Asset ID
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo $IdAssetProject; ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Asset Name
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo ucfirst(strtolower($NmAsset)); ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Asset Owner
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo $IdProjectOwner . ' - ' . $NmProjectOwner; ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Last Asset Location
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo $LokasiAssetTampil; ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Request Posted By
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo $RequestPostBy . ' @ ' . $RequestPostDate; ?>
            </div>
        </div>

        <div class="row mb-2 hover-row">
            <div class="col-4 text-muted">
                Request Details
            </div>
            <div class="col text-center">
                :
            </div>
            <div class="col-7">
                <?php echo $PermintaanRequest; ?>
            </div>
        </div>
    </div>
</div>