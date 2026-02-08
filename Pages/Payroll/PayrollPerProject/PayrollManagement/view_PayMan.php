<?php
//cek sudah ada local setting belum
    $q2000 = mysqli_query($koneksi,"SELECT
                                        IdLocalSetting
                                    FROM
                                        ms_payrollocal_setting
                                    WHERE
                                        IdProject = '$IdProjectDefault' AND
                                        StatusLocalSetting = 'Y'
                                ");
                                
    $ada_q2000 = mysqli_num_rows($q2000);

?>
<div class="row">
    <div class="col-12 col-sm">
        <div class="card card-success card-tabs">
            <div class="card-header p-0 pt-1">
                <div class="nav nav-tabs" id="product-tab" role="tablist">
                    <?php

                    $tabs = [
                        ['id' => 0, 'label' => 'Index', 'file' => 'Main/index.php'],
                        ['id' => 1, 'label' => 'Local Setting', 'file' => 'LocalSetting/index.php'],
                        ['id' => 2, 'label' => 'Schedule Setting', 'file' => 'Jadwal/index.php'],
                        ['id' => 3, 'label' => 'Shift assignment ', 'file' => 'ShiftAssign/index.php'],
                        ['id' => 4, 'label' => 'Payroll Processing ', 'file' => 'PayrollProcessing/index.php'],
                        ['id' => 5, 'label' => 'Payroll Adjustment ', 'file' => 'PayrollAdjustment/index.php'],
                        // ... tambahkan tab lainnya
                    ];

                    foreach ($tabs as $tab) {
                        $active = ($TabWindow == $tab['id']) ? 'active' : '';
                        echo "<a class='nav-item nav-link text-uppercase $active' id='tab_{$tab['id']}_id' data-toggle='tab' href='#tab_{$tab['id']}' role='tab' aria-controls='tab_{$tab['id']}_aria' aria-selected='" . ($active ? 'true' : 'false') . "'>{$tab['label']}</a>";
                    }
                    ?>
                </div>
            </div>

            <div class="card-body">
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