<?php
$q800 = mysqli_query($koneksi, "SELECT
                                        GpProrate,
                                        GajiPokok,
                                        ThrCond,
                                        ThrPeriode,
                                        UangLembur,
                                        UangMakan,
                                        TunjAbsen,
                                        Other,
                                        CatSalary,
                                        ThrAmount,
                                        LemburCond,
                                        Confidential
                                    FROM
                                        payroll_ms_employee_salary
                                    WHERE
                                        IdEmployee = '" . $IdEmployee . "'
                                ");
$adaq800 = mysqli_num_rows($q800);

//echo 'adaq800 = ' . $adaq800;
$data_q800 = mysqli_fetch_assoc($q800);
$Confidential = $data_q800['Confidential'];

if ($Confidential == 'N') {
    $ConfidentialKata = '<quote class="text-success">GENERAL DATA</quote>';
} else if ($Confidential == 'Y') {
    $ConfidentialKata = '<quote class="text-success">CONFIDENTIAL DATA</quote>';
} else {
    $ConfidentialKata = '<quote class="text-danger">NOT SET</quote>';
}

?>
<!-- HEADER -->
<div class="row">
    <div class="col-sm">
        <blockquote class='bg-dark quote-secondary'>
            <dl class="row">
                <dt class="col-sm-4 text-bold"><?php echo $StatusEmployee_GlobalKata; ?></dt>
                <dd class="col-sm-8 text-bold"><?php echo $ConfidentialKata; ?></dd>
                <dt class="col-sm-4 text-muted">ID Employee</dt>
                <dd class="col-sm-8 text-bold"><?php echo $IdEmployee; ?></dd>
                <dt class="col-sm-4 text-muted">Employee Name</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmEmployee_Global; ?></dd>
            </dl>
        </blockquote>
    </div>
</div>


<!-- BASIC -->
<div class="row">
    <div class="col-sm">
        <blockquote class='bg-dark quote-warning'>
            <div class="row">
                <div class="col-sm text-left text-warning"><i>Basic</i></div>
                <div class="col-sm text-right">
                    <?php
                    if ($adaq800 == 0) {
                    ?>
                        <a data-toggle="modal" data-target="#Form_EditSalary" onclick="EditSalary()" class="btn btn-solid btn-xs btn-warning col-1">Add</a>
                        <?php
                    } else {
                        if ($Confidential == 'Y' and in_array('101_y', $ValidasiAccess)) {
                        ?>
                            <a data-toggle="modal" data-target="#Form_EditSalary" onclick="EditSalary()" class="btn btn-solid btn-xs btn-warning col-1">Update</a>
                            <a data-toggle="modal" data-target="#Form_DelSalary" onclick="DelSalary()" class="btn btn-solid btn-xs btn-danger col-1">Delete</a>
                        <?php
                        } else if ($Confidential == 'N' and !in_array('101_y', $ValidasiAccess)) {
                        ?>
                            <a data-toggle="modal" data-target="#Form_EditSalary" onclick="EditSalary()" class="btn btn-solid btn-xs btn-warning col-1">Update</a>
                            <a data-toggle="modal" data-target="#Form_DelSalary" onclick="DelSalary()" class="btn btn-solid btn-xs btn-danger col-1">Delete</a>
                        <?php
                        } else if ($Confidential == 'N' and in_array('101_y', $ValidasiAccess)) {
                        ?>
                            <a data-toggle="modal" data-target="#Form_EditSalary" onclick="EditSalary()" class="btn btn-solid btn-xs btn-warning col-1">Update</a>
                            <a data-toggle="modal" data-target="#Form_DelSalary" onclick="DelSalary()" class="btn btn-solid btn-xs btn-danger col-1">Delete</a>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
            <dl class="row">
                <?php
                if ($adaq800 == 0) {
                    echo '<dd class="col-sm">No Data Recorded</dd>';
                } else {
                    $GpProrate = $data_q800['GpProrate'];
                    $GajiPokok = $data_q800['GajiPokok'];

                    $ThrCond = $data_q800['ThrCond'];
                    $ThrPeriode = $data_q800['ThrPeriode'];

                    $UangLembur = $data_q800['UangLembur'];
                    $UangMakan = $data_q800['UangMakan'];
                    $TunjAbsen = $data_q800['TunjAbsen'];

                    $Other = $data_q800['Other'];
                    $CatSalary = $data_q800['CatSalary'];

                    $ThrAmount = $data_q800['ThrAmount'];
                    $LemburCond  = $data_q800['LemburCond'];


                    if ($GpProrate == 1) {
                        $NmGpProrate = 'Day';
                    } else if ($GpProrate == 2) {
                        $NmGpProrate = 'Hour';
                    } else if ($GpProrate == 3) {
                        $NmGpProrate = 'Month';
                    }

                    if ($ThrCond == 1) {
                        $ThrCondName = 'Base On GP';
                    } else if ($ThrCond == 2) {
                        $ThrCondName = 'Base On UMK';
                    } else if ($ThrCond == 3) {
                        $ThrCondName = 'Custom Amount Rp. ' . number_format($ThrAmount, 0, ',', '.');
                    }

                    if ($ThrPeriode == 1) {
                        $NmThrPeriode = 'Convert to daily (365days)';
                    } else if ($ThrPeriode == 2) {
                        $NmThrPeriode = 'Convert to monthly (12months)';
                    } else if ($ThrPeriode == 3) {
                        $NmThrPeriode = 'Yearly (Will Pay once a year)';
                    } else if ($ThrPeriode == 4) {
                        $NmThrPeriode = 'No THR';
                    }


                    if ($Confidential == 'Y' and !in_array('101_y', $ValidasiAccess)) {
                        echo '<dd class="col-sm"><i class="fa-solid fa-triangle-exclamation text-danger fa-beat"></i> This is Confidential Data. <br> You do not have privilege to access this data</dd>';
                    } else {
                ?>

                        <dt class="col-sm-4 text-muted">Gaji Pokok</dt>
                        <dd class="col-sm-8 text-bold">Rp. <?php echo number_format($GajiPokok, 0, ',', '.'); ?> / <?php echo $NmGpProrate; ?></dd>

                        <dt class="col-sm-4 text-muted">THR</dt>
                        <dd class="col-sm-8 text-bold"><?php echo $ThrCondName; ?> & <?php echo $NmThrPeriode; ?></dd>

                        <dt class="col-sm-4 text-muted">Uang Lembur</dt>
                        <dd class="col-sm-8 text-bold">Rp. <?php echo number_format($UangLembur, 0, ',', '.'); ?> /Hour</dd>

                        <dt class="col-sm-4 text-muted">Uang Makan</dt>
                        <dd class="col-sm-8 text-bold">Rp. <?php echo number_format($UangMakan, 0, ',', '.'); ?> / Day</dd>


                        <dt class="col-sm-4 text-muted">Tunjangan Absen</dt>
                        <dd class="col-sm-8 text-bold">Rp. <?php echo number_format($TunjAbsen, 0, ',', '.'); ?> / 100% Kehadiran </dd>

                        <dt class="col-sm-4 text-muted">Others</dt>
                        <dd class="col-sm-8 text-bold">Rp. <?php echo number_format($Other, 0, ',', '.'); ?> / Month</dd>

                        <dt class="col-sm-4 text-muted">Notes</dt>
                        <dd class="col-sm-8 text-bold"><?php echo $CatSalary; ?></dd>



                    <?php
                    }
                    ?>
                    <input type="text" id="GajiPokok_view" value="<?php echo number_format($GajiPokok, 0, ',', '.'); ?>" hidden readonly>
                    <input type="number" id="GpProrate_view" value="<?php echo $GpProrate; ?>" hidden readonly>
                    <input type="number" id="ThrCond_view" value="<?php echo $ThrCond; ?>" hidden readonly>
                    <input type="number" id="ThrPeriode_view" value="<?php echo $ThrPeriode; ?>" hidden readonly>
                    <input type="text" id="UangLembur_view" value="<?php echo number_format($UangLembur, 0, ',', '.'); ?>" hidden readonly>
                    <input type="text" id="UangMakan_view" value="<?php echo number_format($UangMakan, 0, ',', '.'); ?>" hidden readonly>
                    <input type="text" id="TunjAbsen_view" value="<?php echo number_format($TunjAbsen, 0, ',', '.'); ?>" hidden readonly>
                    <input type="text" id="Other_view" value="<?php echo number_format($Other, 0, ',', '.'); ?>" hidden readonly>
                    <input type="text" id="CatSalary_view" value="<?php echo $CatSalary; ?>" hidden readonly>
                    <input type="text" id="ThrAmount_view" value="<?php echo number_format($ThrAmount, 0, ',', '.'); ?>" hidden readonly>
                    <input type="text" id="LemburCond_view" value="<?php echo number_format($LemburCond, 0, ',', '.'); ?>" hidden readonly>
                    <input type="text" id="Confidential_view" value="<?php echo $Confidential; ?>" hidden readonly>
                <?php
                }
                ?>
            </dl>
        </blockquote>
    </div>
</div>


<!-- ADDITIONAL -->
<div class="row">
    <div class="col-sm">
        <blockquote class='bg-dark quote-info'>
            <div class="row form-group">
                <div class="col-sm text-left text-info"><i>Additional</i></div>
                <div class="col-sm text-right">
                    <a data-toggle="modal" data-target="#Form_AddAdditional" onclick="AddAdditional()" class="btn btn-solid btn-xs btn-info col-2">Add</a>
                </div>
            </div>

            <dl class="row">
                <dd class="col-sm">
                    <table class="table table-sm table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Benefits</th>
                                <th>Option</th>
                                <th class="text-center">Company-covered (%)</th>
                                <th class="text-center">Employer-covered (%)</th>
                                <th>Note</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $NoUrutJaminan = 1;
                            $q810 = mysqli_query($koneksi, "SELECT
                                                        payroll_ms_employee_salary_jaminan.IdEmpJaminan,
                                                        ms_payroll_jaminan.NmJaminan,
                                                        payroll_ms_employee_salary_jaminan.BaseAmountOption,
                                                        payroll_ms_employee_salary_jaminan.KetEmpJaminan,
                                                        payroll_ms_employee_salary_jaminan.StatusEmpJaminan,
                                                        ms_payroll_jaminan.PersenDibayarPerusahaan,
                                                        ms_payroll_jaminan.PersenDibayarEmployee,
                                                        payroll_ms_employee_salary_jaminan.IdJaminan
                                                    FROM
                                                        payroll_ms_employee_salary_jaminan
                                                        JOIN ms_payroll_jaminan ON payroll_ms_employee_salary_jaminan.IdJaminan  = ms_payroll_jaminan.IdJaminan
                                                    WHERE
                                                        payroll_ms_employee_salary_jaminan.IdEmployee = '$IdEmployee'
                                                ");
                            while ($data_q810 = mysqli_fetch_assoc($q810)) {
                                $IdEmpJaminan = $data_q810['IdEmpJaminan'];
                                $NmJaminan = $data_q810['NmJaminan'];
                                $BaseAmountOption = $data_q810['BaseAmountOption'];
                                $KetEmpJaminan  = $data_q810['KetEmpJaminan'];

                                $StatusEmpJaminan = $data_q810['StatusEmpJaminan'];
                                if ($StatusEmpJaminan == 'Y') {
                                    $StatusEmpJaminanKata = '<quote class="text-success">Active</quote>';
                                } else {
                                    $StatusEmpJaminanKata = '<quote class="text-danger">Passive</quote>';
                                }

                                $PersenDibayarPerusahaan  = $data_q810['PersenDibayarPerusahaan'];
                                $PersenDibayarEmployee  = $data_q810['PersenDibayarEmployee'];

                                $IdJaminan  = $data_q810['IdJaminan'];

                                $BaseAmountOption = $data_q810['BaseAmountOption'];
                                if ($BaseAmountOption == 'N') {
                                    $BaseAmountOptionKata = 'Normal Base Tarif';
                                } else {
                                    $BaseAmountOptionKata = 'Dummy Ratio Base Tarif';
                                }

                            ?>
                                <tr>
                                    <td><?php echo $IdEmpJaminan; ?></td>
                                    <td><?php echo $NmJaminan; ?></td>
                                    <td class="text-left"><?php echo $BaseAmountOptionKata; ?></td>
                                    <td class="text-center"><?php echo $PersenDibayarPerusahaan; ?></td>
                                    <td class="text-center"><?php echo $PersenDibayarEmployee; ?></td>
                                    <td><?php echo $KetEmpJaminan; ?></td>
                                    <td><?php echo $StatusEmpJaminanKata; ?></td>
                                    <td class="text-right">
                                        <a data-toggle="modal" data-target="#Form_EditAdditional" onclick="EditAdditional(<?php echo $NoUrutJaminan; ?>)" class="btn btn-outline-info btn-xs">Edit</a>
                                        <a data-toggle="modal" data-target="#Form_DelAdditional" onclick="DelAdditional(<?php echo $NoUrutJaminan; ?>)" class="btn btn-solid btn-xs btn-danger">Del</a>
                                    </td>
                                </tr>

                                <input type="number" id="IdEmpJaminan_view-<?php echo $NoUrutJaminan; ?>" value="<?php echo $IdEmpJaminan; ?>" hidden readonly>
                                <input type="number" id="IdJaminan_view-<?php echo $NoUrutJaminan; ?>" value="<?php echo $IdJaminan; ?>" hidden readonly>

                                <input type="text" id="BaseAmountOption_view-<?php echo $NoUrutJaminan; ?>" value="<?php echo $BaseAmountOption; ?>" hidden readonly>
                                <input type="text" id="KetEmpJaminan_view-<?php echo $NoUrutJaminan; ?>" value="<?php echo $KetEmpJaminan; ?>" hidden readonly>
                                <input type="text" id="StatusEmpJaminan_view-<?php echo $NoUrutJaminan; ?>" value="<?php echo $StatusEmpJaminan; ?>" hidden readonly>


                            <?php
                                $NoUrutJaminan++;
                            }
                            ?>

                            </tr>
                        </tbody>
                    </table>
                </dd>
            </dl>

        </blockquote>
    </div>
</div>


<!-- EditSalary -->
<script>
    function EditSalary() {
        $("#PesanError_EditSalary, #BtnReset_EditSalary, #Loading_EditSalary").hide();
        $("#ModalTitle_EditSalary").html("Edit Salary Data");
        $('#Form_EditSalary').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormSalary").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmployee_FormSalary").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmployee_FormSalary").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");

        //Kontent    
        var GpProrate_view = $("#GpProrate_view").val();
        $("#GpProrate_FormSalary").val(GpProrate_view);

        var GajiPokok_view = $("#GajiPokok_view").val();
        $("#GajiPokok_FormSalary").val(GajiPokok_view);

        var ThrCond_view = $("#ThrCond_view").val();
        $("#ThrCond_FormSalary").val(ThrCond_view);

        var ThrPeriode_view = $("#ThrPeriode_view").val();
        $("#ThrPeriode_FormSalary").val(ThrPeriode_view);

        var UangLembur_view = $("#UangLembur_view").val();
        $("#UangLembur_FormSalary").val(UangLembur_view);

        var UangMakan_view = $("#UangMakan_view").val();
        $("#UangMakan_FormSalary").val(UangMakan_view);

        var TunjAbsen_view = $("#TunjAbsen_view").val();
        $("#TunjAbsen_FormSalary").val(TunjAbsen_view);

        var Other_view = $("#Other_view").val();
        $("#Other_FormSalary").val(Other_view);

        var CatSalary_view = $("#CatSalary_view").val();
        $("#CatSalary_FormSalary").val(CatSalary_view);

        var ThrAmount_view = $("#ThrAmount_view").val();
        $("#BesarThr_FormSalary").val(ThrAmount_view);

        var LemburCond_view = $("#LemburCond_view").val();
        $("#LemburCond_FormSalary").val(LemburCond_view);

        var Confidential_view = $("#Confidential_view").val();
        if (Confidential_view == 'Y') {
            $("#ConfData_FormSalary").attr("checked", true);
        } else {
            $("#ConfData_FormSalary").attr("checked", false);
        }

    }
</script>

<!-- delete salary -->
<script>
    function DelSalary() {
        $("#PesanError_DelSalary, #BtnReset_DelSalary, #Loading_DelSalary").hide();
        $("#ModalTitle_DelSalary").html("Delete Salary Data");
        $('#Form_DelSalary').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormSalaryDel").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmployee_FormSalaryDel").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmployee_FormSalaryDel").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");
    }
</script>


<!-- Add addtional -->
<script>
    function AddAdditional() {
        $("#PesanError_AddAdditional, #BtnReset_AddAdditional, #Loading_AddAdditional").hide();
        $("#ModalTitle_AddAdditional").html("Add Additional");
        $('#Form_AddAdditional').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_AddAdditional').focus();
        });

        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormAddAdditional").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmployee_FormAddAdditional").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmployee_FormAddAdditional").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");
    }
</script>

<!-- Delete additional -->
<script>
    function DelAdditional(Id) {
        $("#PesanError_DelAdditional, #BtnReset_DelAdditional, #Loading_DelAdditional").hide();
        $("#ModalTitle_DelAdditional").html("Delete Additional");
        $('#Form_DelAdditional').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_DelAdditional').focus();
        });

        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormDelAdditional").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmployee_FormDelAdditional").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmployee_FormDelAdditional").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");

        //Kontent
        var IdEmpJaminan_view = $("#IdEmpJaminan_view-" + Id).val();
        $("#IdEmpJaminan_FormDelAdditional").val(IdEmpJaminan_view).attr("readonly", "readonly");

        var IdJaminan_view = $("#IdJaminan_view-" + Id).val();
        $("#IdJaminan_FormDelAdditional").val(IdJaminan_view).attr("readonly", "readonly");

    }
</script>

<!-- Edit additional -->
<script>
    function EditAdditional(Id) {
        $("#PesanError_EditAdditional, #BtnReset_EditAdditional, #Loading_EditAdditional").hide();
        $("#ModalTitle_EditAdditional").html("Update Additional");
        $('#Form_EditAdditional').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_EditAdditional').focus();
        });

        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormEditAdditional").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmployee_FormEditAdditional").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmployee_FormEditAdditional").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");

        //Kontent
        var IdEmpJaminan_view = $("#IdEmpJaminan_view-" + Id).val();
        $("#IdEmpJaminan_FormEditAdditional").val(IdEmpJaminan_view).attr("readonly", "readonly");

        var BaseAmountOption_view = $("#BaseAmountOption_view-" + Id).val();
        $("#BaseAmountOption_FormEditAdditional").val(BaseAmountOption_view);

        var KetEmpJaminan_view = $("#KetEmpJaminan_view-" + Id).val();
        $("#KetEmpJaminan_FormEditAdditional").val(KetEmpJaminan_view);

        var IdJaminan_view = $("#IdJaminan_view-" + Id).val();
        $("#IdJaminan_FormEditAdditional").val(IdJaminan_view);

        var StatusEmpJaminan_view = $("#StatusEmpJaminan_view-" + Id).val();
        $("#StatusEmpJaminan_FormEditAdditional").val(StatusEmpJaminan_view);

    }
</script>