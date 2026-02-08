<div class="row">
    <div class="col-sm">
        <!-- MANUAL INPUT -->
        <div class="row">
            <div class="col-sm">
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title text-sm">Manual Input</h3>
                        <div class="card-tools">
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
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <?php
                                if (in_array('52_y', $ValidasiAccess)) {
                                    include 'ManualAsset/index.php';
                                } else {
                                    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- OUTSTANDING TRANS ==> BELI -->
        <div class="row">
            <div class="col-sm">
                <!-- BELI -->
                <div class="row">
                    <div class="col-sm">
                        <div class="card card-outline card-primary">
                            <div class="card-header">
                                <h3 class="card-title text-sm">Outstanding Transactions</h3>
                                <div class="card-tools">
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

                            <div class="card-body">

                                <?php
                                if (in_array('51_y', $ValidasiAccess)) {
                                    include 'View_AssetBeli.php';
                                } else {
                                    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>