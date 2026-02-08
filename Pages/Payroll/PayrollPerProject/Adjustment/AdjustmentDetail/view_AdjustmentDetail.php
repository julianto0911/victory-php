<?php
//ambil data tr_payroll_adjustment
$q00 = mysqli_query($koneksi, "SELECT
                                    TipePayrollAdj,
                                    TglPayrollAdj,
                                    StatuslPayrollAdj AS StatusOvertimeHd_Header,
                                    IdPayrollAdj AS IdPayrollAdj_Header
                                FROM
                                    tr_payroll_adjustment
                                WHERE
                                    IdHd = '$IdHd' AND
                                    IdProject = '$IdProjectDefault'
                                ");

$data_q00 = mysqli_fetch_assoc($q00);
$TipePayrollAdj = $data_q00['TipePayrollAdj'];
$TglPayrollAdj = $data_q00['TglPayrollAdj'];
$StatusOvertimeHd_Header =  $data_q00['StatusOvertimeHd_Header'];
$IdPayrollAdj_Header =  $data_q00['IdPayrollAdj_Header'];

if ($TipePayrollAdj == 'A') {
    $TipePayrollAdjKata = 'Raining  雨 ';
}


echo '
    <input type="text" id="TipePayrollAdj_view" value="' . $TipePayrollAdj . '" readonly hidden>
    <input type="text" id="TipePayrollAdjKata_view" value="' . $TipePayrollAdjKata . '" readonly hidden>
    <input type="text" id="TglPayrollAdj_view" value="' . $TglPayrollAdj . '" readonly hidden>
    <input type="text" id="TglPayrollAdjKata_view" value="' . datetoindo($TglPayrollAdj) . '" readonly  hidden>
    ';


if ($AsalBack == 'Attendance') {
    $LinkBack = "media?page=a500&" . ('detail_1=' . $IdProjectDefault);
} else if ($AsalBack == 'PayrollManagement') {
    $LinkBack = "media?page=a400&" . ('detail_1=' . $IdProjectDefault . '&detail_2=5');
}

?>
<div class="row form-group">
    <div class="col-sm-1">
        <a onclick="location.href='<?php echo $LinkBack; ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back</a>
    </div>

    <?php
    if ($StatusOvertimeHd_Header == 'a') {
        if (in_array('150_y', $ValidasiInput)) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_DelAll" value="Delete All" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`This action will permanently delete all data. Are you sure?\n此操作将永久删除所有数据。您确定吗`);" />
                </div>
            ';

            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Reset" value="Reset" class="btn btn-outline-danger btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to reset the data in Employees affected by force majeure?\n 确定要重置受不可抗力影响员工中的数据吗？`);" />
                </div>
            ';

            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Submit" value="Submit" class="btn btn-info btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to submit this data?\n您确定要提交这些数据吗？`);" />
                </div>
            ';
        }
    }

    if ($StatusOvertimeHd_Header == 'b') {
        if (in_array('150_y', $ValidasiInput)) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Unsubmit" value="Unsubmit" class="btn btn-outline-info btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to unsubmit this data?\n 您确定要撤回提交这些数据吗？`);" />
                </div>
            ';
        }

        if (in_array('150_y', $ValidasiPost)) {
            echo '
            <div class="col-sm-1">
                <input type="submit" name="Save_Post" value="Posting" class="btn bg-fuchsia btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to Posting this data ?`);" />
            </div>
        ';
        }
    }

    if ($StatusOvertimeHd_Header == 'c') {
        if (in_array('150_y', $ValidasiApprove)) {
            echo '
            <div class="col-sm-1">
                <input type="submit" name="Save_Void" value="Void" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to Void this data ?`);" />
            </div>
        ';
        }

        echo '
            <div class="col-sm-2">
                <a href="#?' . ('detail_1=' . $IdHd) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> ' . $IdPayrollAdj_Header . '</a>
            </div>
        ';
    }
    ?>


    <!-- Status -->
    <div class="col-sm-4 ml-auto">
        <?php
        if ($StatusOvertimeHd_Header != 'v') {

            //STATUS ARROW
            $statusSteps = [
                'a' => 1, // INPUT
                'b' => 2, // SUBMIT
                'c' => 3, // POSTING PM
                'd' => 4  // COMPLETED sudah du pakai di perhitungan gaji
            ];

            $activeStep = isset($statusSteps[$StatusOvertimeHd_Header]) ? $statusSteps[$StatusOvertimeHd_Header] : 0;

            $labels = ['INPUT', 'SUBMIT', 'POSTED', 'COMPLETED'];

            echo '<div class="row justify-content-end text-right align-items-center">';
            foreach ($labels as $index => $label) {
                $stepNumber = $index + 1;
                $badgeClass = ($stepNumber <= $activeStep) ? 'badge-warning' : 'badge-secondary';

                echo '
                    <div class="col-auto">
                        <span class="badge ' . $badgeClass . ' text-sm col-sm-12">' . $label . '</span>
                    </div>';

                // Tambahkan panah kecuali di akhir
                if ($stepNumber < count($labels)) {
                    echo '<div class="col-sm-1"><i class="fa-solid fa-angles-right"></i></div>';
                }
            }
            echo '</div>';
        } else {
            echo '<div class="row">';
            echo '  <div class="col text-right">';
            echo '    <span class="badge badge-danger text-sm">VOID</span>';
            echo '  </div>';
            echo '</div>';
        }
        ?>

    </div>
</div>


<?php


//============> Detail transaksi adjustment hujan
if ($TipePayrollAdj) {
    include 'view_AdjustmentDetail_hujan.php';
} else {
    echo 'others';
}
