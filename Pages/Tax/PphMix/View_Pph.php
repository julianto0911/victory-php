<div class="row">
    <div class="col-12 col-sm">
        <div class="card card-warning card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <?php
                    //Terima bukti potong
                    echo '<li class="nav-item">';
                    echo '<a class="nav-link ' . ($TabWindow == 1 ? 'active' : '') . '" data-toggle="pill" href="#Tab_1" role="tab"><i class="fa-solid fa-square-caret-down text-success"></i> Received</a>';
                    echo '</li>';


                    // Accrued
                    echo '<li class="nav-item">';
                    echo '<a class="nav-link ' . ($TabWindow == 2 ? 'active' : '') . '" data-toggle="pill" href="#Tab_2" role="tab"><i class="fa-solid fa-square-caret-up text-danger"></i> Accrued</a>';
                    echo '</li>';

                    // Paid Data
                    echo '<li class="nav-item">';
                    echo '<a class="nav-link ' . ($TabWindow == 3 ? 'active' : '') . '" data-toggle="pill" href="#Tab_3" role="tab"><i class="fa-solid fa-square-caret-up text-danger"></i> Paid Data</a>';
                    echo '</li>';

                    // Transaction
                    echo '<li class="nav-item">';
                    echo '<a class="nav-link ' . ($TabWindow == 4 ? 'active' : '') . '" data-toggle="pill" href="#Tab_4" role="tab"><i class="fa-solid fa-square-caret-up text-danger"></i> Transaction</a>';
                    echo '</li>';
                    ?>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <!-- TAB 1: Terima bukti potong -->
                    <div class="tab-pane fade <?php echo ($TabWindow == 1 ? 'show active' : ''); ?>" id="Tab_1" role="tabpanel">
                        <?php include 'TerimaBupot/indexHd.php'; ?>
                    </div>

                    <!-- TAB 2: Accrued -->
                    <div class="tab-pane fade <?php echo ($TabWindow == 2 ? 'show active' : ''); ?>" id="Tab_2" role="tabpanel">
                        <?php include 'UnpaidTransaction/indexHd.php'; ?>
                    </div>

                    <!-- TAB 3: Paid Data -->
                    <div class="tab-pane fade <?php echo ($TabWindow == 3 ? 'show active' : ''); ?>" id="Tab_3" role="tabpanel">
                        <?php include 'PaidTransaction/indexHd.php'; ?>
                    </div>

                    <!-- TAB 4: Transaction -->
                    <div class="tab-pane fade <?php echo ($TabWindow == 4 ? 'show active' : ''); ?>" id="Tab_4" role="tabpanel">
                        <?php include 'Transaksi/indexHd.php'; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>