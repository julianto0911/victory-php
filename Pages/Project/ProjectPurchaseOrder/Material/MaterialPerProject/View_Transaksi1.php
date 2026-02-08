<div class="card card-primary card-tabs">
    <div class="card-header p-0 pt-1">
        <nav class="w-100">
            <div class="nav nav-tabs text-default" id="product-tab" role="tablist">
                <?php
                $tabs = [
                    ['id' => 1, 'label' => 'DROP ORDER', 'file' => 'Do/indexHd.php'],
                    ['id' => 2, 'label' => 'PRICE COMPARISON', 'file' => 'Komparasi/index.php'],
                    ['id' => 3, 'label' => 'PURCHASE ORDER', 'file' => 'Po/indexHd.php'],
                    ['id' => 4, 'label' => 'PO RETURN', 'file' => 'PoReturn/index.php'],
                    ['id' => 5, 'label' => 'DIRECT PO', 'file' => 'DirectPo/index.php'],
                    ['id' => 6, 'label' => 'SALES', 'file' => 'Sales/index.php'],
                    // ... tambahkan tab lainnya
                ];

                foreach ($tabs as $tab) {
                    $active = ($TabWindow == $tab['id']) ? 'active' : '';
                    echo "<a class='nav-item nav-link tab-yellow text-uppercase $active' id='tab_{$tab['id']}_id' data-toggle='tab' href='#tab_{$tab['id']}' role='tab' aria-controls='tab_{$tab['id']}_aria' aria-selected='" . ($active ? 'true' : 'false') . "'>{$tab['label']}</a>";
                }
                ?>
            </div>
        </nav>
    </div>

    <div class="card-body">
        <div class="tab-content" id="nav-tabContent">
            <?php
            foreach ($tabs as $tab) {
                $show = ($TabWindow == $tab['id']) ? 'show active' : '';
                echo "<div class='tab-pane fade $show' id='tab_{$tab['id']}' role='tabpanel' aria-labelledby='tab_{$tab['id']}_id'>";
                include $tab['file'];
                echo '</div>';
            }
            ?>
        </div>
    </div>
</div>