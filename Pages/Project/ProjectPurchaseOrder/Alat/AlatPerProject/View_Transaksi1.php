<div class="row">
    <div class="col-12 col-sm">
        <div class="card card-primary card-tabs">
            <?php
            $tabs = [
                1 => ['slug' => 'Tab_1', 'title' => 'DROP ORDER',     'file' => 'Request/index.php'],
                2 => ['slug' => 'Tab_2', 'title' => 'COMPARISON',     'file' => 'RequestList/index.php'],
                3 => ['slug' => 'Tab_3', 'title' => 'SPK BELI',       'file' => 'PoBeliAlat/index.php'],
                4 => ['slug' => 'Tab_4', 'title' => 'SPK SEWA',       'file' => 'PoSewaALat/index.php'],
                5 => ['slug' => 'Tab_5', 'title' => 'SPK MAINTENANCE', 'file' => 'Maintain/index.php'],
                6 => ['slug' => 'Tab_6', 'title' => 'SPK RETURN',       'file' => 'SpkReturn/index.php'],
            ];
            ?>
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <?php foreach ($tabs as $idx => $tab): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $TabWindow == $idx ? 'active' : '' ?>"
                                id="<?= $tab['slug'] ?>-tab"
                                data-toggle="pill"
                                href="#<?= $tab['slug'] ?>"
                                role="tab"
                                aria-controls="<?= $tab['slug'] ?>"
                                aria-selected="<?= $TabWindow == $idx ? 'true' : 'false' ?>">
                                <?= $tab['title'] ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <?php foreach ($tabs as $idx => $tab): ?>
                        <div class="tab-pane fade <?= $TabWindow == $idx ? 'show active' : '' ?>"
                            id="<?= $tab['slug'] ?>"
                            role="tabpanel"
                            aria-labelledby="<?= $tab['slug'] ?>-tab">
                            <?php include $tab['file']; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</div>