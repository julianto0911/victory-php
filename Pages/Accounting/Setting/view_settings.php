<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <nav class="w-100">
                    <div class="nav nav-tabs" id="product-tab" role="tablist">
                        <?php
                        $tabs = [
                            ['id' => 1, 'label' => '1000 Prelim', 'file' => ''],
                            ['id' => 2, 'label' => '2000 Material', 'file' => ''],
                            ['id' => 3, 'label' => '3000 Subcon', 'file' => ''],
                            ['id' => 4, 'label' => '4000 Mandor', 'file' => ''],
                            ['id' => 5, 'label' => '5000 Alat', 'file' => ''],
                            ['id' => 6, 'label' => '6000 Payroll', 'file' => 'sPayroll/index.php']
                            // ... tambahkan tab lainnya
                        ];

                        foreach ($tabs as $tab) {
                            $active = ($TabWindow == $tab['id']) ? 'active' : '';
                            echo "<a class='nav-item nav-link tab-yellow text-uppercase $active' id='tab_{$tab['id']}_id' data-toggle='tab' href='#tab_{$tab['id']}' role='tab' aria-controls='tab_{$tab['id']}_aria' aria-selected='" . ($active ? 'true' : 'false') . "'>{$tab['label']}</a>";
                        }
                        ?>
                    </div>
                </nav>

                <div class="tab-content p-3" id="nav-tabContent">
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
    </div>
</div>

<style>
    blockquote.quote-info {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }

    blockquote.quote-success {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }

    blockquote.quote-danger {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }

    blockquote.quote-secondary {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }

    dl.row.hoverable {
        transition: background-color 0.2s ease;
    }

    dl.row.hoverable:hover {
        background-color: rgba(101, 105, 103, 0.48);
        cursor: pointer;
        border-radius: 4px;
    }
</style>