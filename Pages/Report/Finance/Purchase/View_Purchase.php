<style>
    .tab-yellow {
        color: #6c757d !important;
        text-transform: uppercase !important;
        border-bottom: 3px solid transparent !important;
        transition: all 0.3s ease;
    }

    .tab-yellow.active {
        color: #ffc107 !important;
        font-weight: 600;
        border-bottom: 3px solid #ffc107 !important;
    }

    .nav-tabs {
        border-bottom: 1px solid #dee2e6;
    }

    .nav-tabs .nav-item {
        flex: 1 1 auto;
        text-align: center;
    }
</style>
<div class="col-sm">
    <nav class="w-100">
        <div class="nav nav-tabs" id="product-tab" role="tablist">
            <?php
            //['id' => 1, 'label' => '1000 Prelim', 'file' => '1000/index.php'],
            $tabs = [
                ['id' => 1, 'label' => '1000 Prelim', 'file' => '1000/index.php'],
                ['id' => 2, 'label' => '2000 Material', 'file' => '2000/index.php'],
                ['id' => 21, 'label' => 'Direct PO', 'file' => 'DPO/index.php'],
                ['id' => 3, 'label' => '3000 Subcon', 'file' => '3000/index.php'],
                ['id' => 4, 'label' => '4000 Mandoran', 'file' => '4000/index.php'],
                ['id' => 5, 'label' => '5000 Alat', 'file' => '5000/index.php'],
                ['id' => 7, 'label' => 'Manual Bills', 'file' => '7000/index.php'],
                // ... tambahkan tab lainnya
            ];

            foreach ($tabs as $tab) {
                $active = ($TabWindow == $tab['id']) ? 'active' : '';
                echo "<a class='nav-item nav-link tab-yellow text-uppercase $active' id='tab_{$tab['id']}_id' data-toggle='tab' href='#tab_{$tab['id']}' role='tab' aria-controls='tab_{$tab['id']}_aria' aria-selected='" . ($active ? 'true' : 'false') . "'>{$tab['label']}</a>";
            }
            ?>
        </div>
    </nav>

    <div class="tab-content mt-3" id="nav-tabContent">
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