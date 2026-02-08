<div class="row">
    <div class="col-12 col-sm">
        <div class="card card-primary card-tabs">
            <?php
            $tabs = [
                1 => ['id' => 'Tab_1', 'icon' => 'fa-square-plus text-success', 'label' => 'Penerimaan PO', 'file' => 'PenerimaanMaterial/index.php'],
                2 => ['id' => 'Tab_2', 'icon' => 'fa-square-minus text-danger', 'label' => 'Pengeluaran Pemakaian', 'file' => 'PengeluaranMaterial/index.php'],
                3 => ['id' => 'Tab_3', 'icon' => 'fa-square-minus text-danger', 'label' => 'Retur Pemakaian', 'file' => 'ReturPemakaian/index.php'],
                4 => ['id' => 'Tab_4', 'icon' => 'fa-right-left text-warning', 'label' => 'Transfer', 'file' => 'TransferMaterial/index.php'],
                5 => ['id' => 'Tab_5', 'icon' => 'fa-cart-plus text-warning', 'label' => 'Transaksi Persediaan', 'file' => 'TransaksiPersediaan/index.php'],
                6 => ['id' => 'Tab_6', 'icon' => 'fa-square-plus text-success', 'label' => 'Alat & Maintenance', 'file' => 'PenerimaanAlat/index.php'],
            ];
            ?>

            <!-- Tab Header -->
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <?php foreach ($tabs as $key => $tab): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $TabWindow == $key ? 'active' : '' ?>"
                                id="tab-<?= $key ?>-tab"
                                data-toggle="pill"
                                href="#<?= $tab['id'] ?>"
                                role="tab"
                                aria-selected="<?= $TabWindow == $key ? 'true' : 'false' ?>">
                                <i class="fa-solid <?= $tab['icon'] ?>"></i> <?= $tab['label'] ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Tab Content -->
            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <?php foreach ($tabs as $key => $tab): ?>
                        <div class="tab-pane fade <?= $TabWindow == $key ? 'show active' : '' ?>"
                            id="<?= $tab['id'] ?>"
                            role="tabpanel"
                            aria-labelledby="tab-<?= $key ?>-tab">
                            <?php include $tab['file']; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</div>