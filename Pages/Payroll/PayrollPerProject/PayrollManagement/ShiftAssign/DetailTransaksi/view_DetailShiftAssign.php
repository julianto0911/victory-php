<?php
$q000 = mysqli_query($koneksi, "SELECT
                                    tr_shiftassign_hd.StartDate AS StartDate_Header,
                                    tr_shiftassign_hd.KetShiftAssign AS KetShift_Header,
                                    tr_shiftassign_hd.IdSlot AS IdSlot_Header,
                                    tr_shiftassign_hd.StatusShiftAssign AS StatusShiftAssign_Header
                                FROM
                                    tr_shiftassign_hd
                                WHERE
                                    tr_shiftassign_hd.IdShiftAssign = '$LastIdShift'
                                ");
$data_q000 = mysqli_fetch_assoc($q000);
$KetShift_Header = $data_q000['KetShift_Header'];
$StartDate_Header  = $data_q000['StartDate_Header'];
$IdSlot_Header = $data_q000['IdSlot_Header'];
$StatusShiftAssign_Header = $data_q000['StatusShiftAssign_Header'];

//echo 'StatusShiftAssign_Header = ' . $StatusShiftAssign_Header . '<br>';

/*catatan
validasi post itu untuk make as done transaksi/complate
*/

?>

<!-- BUTTON -->
<div class="row form-group">
    <div class="col-sm-1">
        <a onclick="location.href='media?page=a400&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=3'); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back</a>
    </div>

    <?php
    if ($StatusShiftAssign_Header == 'a' and (in_array('148_y', $ValidasiInput))) {
        echo '
            <div class="col-sm-1">
                <input type="submit" name="Save_DelAll" value="Delete All" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`This action will permanently delete all data. Are you sure?\n此操作将永久删除所有数据。您确定吗`);" />
            </div>
            <div class="col-sm-1">
                <input type="submit" name="Save_Reset" value="Reset" class="btn btn-outline-danger btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to reset this data?\n您确定要重置这些数据吗？`);" />
            </div>
            <div class="col-sm-1">
                <input type="submit" name="Save_Transkasi" value="Save" class="btn btn-outline-info btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to save this data?\n您确定要保存此数据吗？`);" />
            </div>
            <div class="col-sm-1">
                <input type="submit" name="Save_Submit" value="Submit" class="btn btn-info btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to submit this data?\n您确定要提交这些数据吗？`);" />
            </div>
        ';
    }

    if ($StatusShiftAssign_Header == 'b') {
        if ((in_array('148_y', $ValidasiInput)) or (in_array('148_y', $ValidasiApprove))) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Unsubmit" value="Unsubmit" class="btn btn-outline-info btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to unsubmit this data?\n 您确定要撤回提交这些数据吗？`);" />
                </div>
            ';
        }

        if (in_array('148_y', $ValidasiApprove)) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Approve" value="Approve" class="btn btn-success btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to approve this data?\n 您确定要批准这些数据吗?`);"/>
                </div>
            ';
        }
    }

    if ($StatusShiftAssign_Header == 'c') {
        if ((in_array('148_y', $ValidasiApprove)) or (in_array('148_y', $ValidasiPost))) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Void" value="Void" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to void this transaction ?\n 您确定要作废这笔交易吗？`);"/>
                </div>
            ';
        }

        if ((in_array('148_y', $ValidasiPost))) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Done" value="Make As Complete" class="btn bg-fuchsia btn-xs col-sm form-group" 
                        onclick="return confirm(`This shift will be closed and marked as completed. All employees assigned to this shift will return to their default schedule. Do you want to proceed?\n此班次将被关闭并视为已完成。所有参与此班次的员工将恢复为默认排班。您要继续操作吗？`);
                    "/>
                </div>
            ';
        }
    }


    //report
    if ($StatusShiftAssign_Header == 'b' or $StatusShiftAssign_Header == 'd' or $StatusShiftAssign_Header == 'c') {
        echo '
            <div class="col-sm-1">
                <a href="Pages/Payroll/PayrollPerProject/PayrollManagement/Report/index?' . ('detail_1=' . $LastIdShift) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> Report</a>
            </div>
        ';
    }

    ?>

    <!-- Status -->
    <div class="col-sm-4 ml-auto">
        <?php
        if ($StatusShiftAssign_Header != 'v') {

            //STATUS ARROW
            $statusSteps = [
                'a' => 1, // INPUT
                'b' => 2, // SUBMIT
                'c' => 3, // APPROVED
                'd' => 4  // COMPLETED
            ];

            $activeStep = isset($statusSteps[$StatusShiftAssign_Header]) ? $statusSteps[$StatusShiftAssign_Header] : 0;

            $labels = ['INPUT', 'SUBMIT', 'APPROVED', 'COMPLETED'];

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



<div class="row">

    <!-- EMPLOYEE LIST -->
    <div class="col-sm-5">
        <div class="row">
            <div class="col-sm-12">
                <?php include 'view_Header.php'; ?>
            </div>
            <div class="col-sm-12">
                <?php include 'view_EmpList.php'; ?>
            </div>

        </div>
    </div>


    <!-- HEADER -->
    <div class="col-sm-7">
        <div class="row">

            <div class="col-sm-12">
                <?php include 'view_SelectedWorker.php'; ?>
            </div>
        </div>

    </div>
</div>