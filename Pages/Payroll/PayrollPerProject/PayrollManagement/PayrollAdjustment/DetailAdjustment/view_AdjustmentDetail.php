<?php
//
$q2 = mysqli_query($koneksi, "SELECT
                                        tr_payroll_adjustment.TglPayrollAdj AS PeriodeAdj,
                                        tr_payroll_adjustment.StatuslPayrollAdj,
                                        tr_payroll_adjustment.TipePayrollAdj
                                    FROM
                                        tr_payroll_adjustment
                                    WHERE
                                        tr_payroll_adjustment.IdHd = '$IdHd'
                                ");
$data_q2 = mysqli_fetch_assoc($q2);
$PeriodeAdj = $data_q2['PeriodeAdj'];
$TipePayrollAdj = $data_q2['TipePayrollAdj'];
if ($TipePayrollAdj == 'A') {
    $TipePayrollAdjKata = 'Hujan';
} else if ($TipePayrollAdj == 'G') {
    $TipePayrollAdjKata = 'Generals';
}

$StatuslPayrollAdj = $data_q2['StatuslPayrollAdj'];
if ($StatuslPayrollAdj == 'a') {
    $StatuslPayrollAdjKata = 'Open';
} else if ($StatuslPayrollAdj == 'b') {
    $StatuslPayrollAdjKata = 'Submitted';
} else if ($StatuslPayrollAdj == 'c') {
    $StatuslPayrollAdjKata = 'Posted';
} else if ($StatuslPayrollAdj == 'd') {
    $StatuslPayrollAdjKata = 'Completed';
}



?>

<input type="text" id="PeriodeAdj_view" value="<?php echo formatBulanTahun($PeriodeAdj); ?>" hidden readonly>

<!-- BUTTON -->
<div class="row form-group">
    <div class="col-sm-3">
        <a onclick="location.href='media?page=a400&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=5'); ?>'" class="btn btn-secondary btn-xs col-sm-4"><i class="fa-solid fa-backward"></i> Back</a>

        <?php
        if ($StatuslPayrollAdj == 'a') {
            if (in_array('150_y', $ValidasiInput)) {
                echo '<a data-toggle="modal" data-target="#Form_DelAdj" onclick="DelAdj();" class="btn btn-danger btn-solid btn-xs col-sm-4">Del All</a>';
            }
        }
        ?>
    </div>

    <div class="col-sm-3">
        <?php
        if ($StatuslPayrollAdj == 'a') {
            if (in_array('150_y', $ValidasiInput)) {
                echo '<a data-toggle="modal" data-target="#Form_AddKategori" onclick="AddKategori();" class="btn btn-primary btn-solid btn-xs col-sm-4 mr-1">Add Category</a>';
                echo '<a data-toggle="modal" data-target="#Form_SubmitAdj" onclick="SubmitAdj();" class="btn btn-success btn-solid btn-xs col-sm-4">Submit</a>';
            }
        } else  if ($StatuslPayrollAdj == 'b') {
            if (in_array('150_y', $ValidasiInput)) {
                echo '<a data-toggle="modal" data-target="#Form_UnsubmitAdj" onclick="UnsubmitAdj();" class="btn btn-outline-success btn-xs col-sm-4 mr-1">Unsubmit</a>';
            }

            if (in_array('150_y', $ValidasiPost)) {
                echo '<a data-toggle="modal" data-target="#Form_PostAdj" onclick="PostAdj();" class="btn bg-fuchsia btn-xs col-sm-4">Posting</a>';
            }
        }
        ?>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">
        <!-- HEADER -->
        <div class="card">
            <div class="card-body">
                <div class="row form-group">
                    <div class="col-sm">
                        ID Adjustment
                    </div>
                    <div class="col-sm">
                        <?php echo $IdHd; ?>
                    </div>
                </div>

                <div class="row form-group">
                    <div class="col-sm">
                        Operating Unit
                    </div>
                    <div class="col-sm">
                        <?php echo '#' . $IdProjectDefault . ' - ' . $NmProject; ?>
                    </div>
                </div>

                <div class="row form-group">
                    <div class="col-sm">
                        Type
                    </div>
                    <div class="col-sm">
                        <?php echo $TipePayrollAdjKata; ?>
                    </div>
                </div>

                <div class="row form-group">
                    <div class="col-sm">
                        Periode
                    </div>
                    <div class="col-sm">
                        <?php echo formatBulanTahun($PeriodeAdj); ?>
                    </div>
                </div>

                <div class="row form-group">
                    <div class="col-sm">
                        Status
                    </div>
                    <div class="col-sm">
                        <?php echo $StatuslPayrollAdjKata; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm">
        <!-- DETAIL -->
        <?php
        $q3 = mysqli_query($koneksi, "SELECT
                                            tr_payroll_adjustment_hd.IdKatHd,
                                            tr_payroll_adjustment_hd.IdMsKatAdj,
                                            ms_kategori_adj.NmKat
                                        FROM
                                            tr_payroll_adjustment_hd
                                            JOIN ms_kategori_adj ON tr_payroll_adjustment_hd.IdMsKatAdj = ms_kategori_adj.IdMsKatAdj
                                        WHERE
                                            tr_payroll_adjustment_hd.IdHd = '$IdHd'
                                        ");

        while ($data_q3 = mysqli_fetch_assoc($q3)) {
            $IdKatHd = $data_q3['IdKatHd'];
            $IdMsKatAdj = $data_q3['IdMsKatAdj'];
            $NmKat  = $data_q3['NmKat'];
        ?>

            <div class="card card-primary card-outline">
                <div class="card-header py-2 px-3">
                    <h3 class="card-title text-sm"><span class="badge badge-success text-sm"><?php echo $IdKatHd; ?></span> &nbsp; &nbsp; <?php echo strtoupper($NmKat); ?></h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times fa-xs"></i>
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <?php
                    if ($StatuslPayrollAdj == 'a') {
                        if (in_array('150_y', $ValidasiInput)) {
                            echo '
                            <div class="row form-group">
                                <div class="col-sm">
                                    <a data-toggle="modal" data-target="#Form_AddDetail" onclick="AddDetail(' . $IdKatHd . ')" class="btn btn-outline-warning btn-xs">ADD</a>
                                    <a data-toggle="modal" data-target="#Form_DelAllDetail" onclick="DelAllDetail(' . $IdKatHd . ')" class="btn btn-outline-danger btn-xs">DEL</a>
                                </div>
                            </div>
                        ';
                        }
                    }
                    ?>

                    <table class="table table-sm table-hover" style="width: 100%">
                        <thead>
                            <tr>
                                <th>Detail ID</th>
                                <th>Employee ID</th>
                                <th>Employee Name</th>
                                <th>Description</th>
                                <th class='text-right'>Adjustment Amount</th>
                                <th class='text-right'></th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $NoUrutDetail = 0;
                            $gt_totalPerSection = 0;
                            $q4 = mysqli_query($koneksi, "SELECT
                                                                tr_payroll_adjustment_dt.IdEmployee,
                                                                payroll_ms_employee.NmEmployee,
                                                                tr_payroll_adjustment_dt.TotalAdjDt,
                                                                tr_payroll_adjustment_dt.KetAdjDt,
                                                                tr_payroll_adjustment_dt.IdKatDt
                                                            FROM
                                                                tr_payroll_adjustment_dt
                                                                JOIN payroll_ms_employee ON tr_payroll_adjustment_dt.IdEmployee = payroll_ms_employee.IdEmployee
                                                            WHERE
                                                                tr_payroll_adjustment_dt.IdKatHd = '$IdKatHd'
                                                            ");

                            while ($data_q4 = mysqli_fetch_assoc($q4)) {
                                $IdKatDt = $data_q4['IdKatDt'];
                                $IdEmployee = $data_q4['IdEmployee'];
                                $NmEmployee = $data_q4['NmEmployee'];
                                $TotalAdjDt = $data_q4['TotalAdjDt'];
                                $KetAdjDt = $data_q4['KetAdjDt'];

                                $gt_totalPerSection = $gt_totalPerSection + $TotalAdjDt;
                            ?>
                                <tr>
                                    <td><?php echo $IdKatDt; ?></td>
                                    <td><?php echo $IdEmployee; ?></td>
                                    <td><?php echo $NmEmployee; ?></td>
                                    <td><?php echo $KetAdjDt; ?></td>
                                    <td class='text-right'><?php echo number_format($TotalAdjDt); ?></td>
                                    <td class='text-right'>
                                        <?php
                                        if ($StatuslPayrollAdj == 'a') {
                                            echo "<a data-toggle='modal' data-target='#Form_DelDetail' onclick='DelDetail($IdKatDt)' class='btn btn-danger btn-xs'>Del</a>";
                                        }
                                        ?>
                                    </td>
                                </tr>

                                <input type="number" id="IdKatDt_view-<?php echo $IdKatDt; ?>" value="<?php echo $IdKatDt; ?>" hidden>
                                <input type="text" id="IdEmployee_view-<?php echo $IdKatDt; ?>" value="<?php echo $IdEmployee; ?>" hidden>
                                <input type="text" id="NmEmployee_view-<?php echo $IdKatDt; ?>" value="<?php echo $NmEmployee; ?>" hidden>
                            <?php
                                $NoUrutDetail++;
                            }
                            ?>

                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4">TOTAL</th>
                                <th class="text-right"><?php echo number_format($gt_totalPerSection); ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <input type="number" id="IdKatHd_view-<?php echo $IdKatHd; ?>" value="<?php echo $IdKatHd; ?>" readonly hidden>
            <input type="text" id="NmKat_view-<?php echo $IdKatHd; ?>" value="<?php echo $NmKat; ?>" hidden readonly>
            <input type="text" id="IdMsKatAdj_view-<?php echo $IdKatHd; ?>" value="<?php echo $IdMsKatAdj; ?>" hidden readonly>

        <?php
        }
        ?>

    </div>
</div>


<script>
    //add kategory
    function AddKategori() {
        $("#PesanError_AddKategori, #BtnReset_AddKategori, #Loading_AddKategori").hide();
        $("#ModalTitle_AddKategori").html("Add New Kategori");

        //last oke
        $('#Form_AddKategori').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_AddKategori').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddKategori").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormAddKategori").val(IdHd_view).attr("readonly", "readonly");

        var AsalBack_view = $("#AsalBack_view").val();
        $("#AsalBack_FormAddKategori").val(AsalBack_view).attr("readonly", "readonly");


        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormAddKategori").val(NmProjectDefault_view).attr("readonly", "readonly");

    }

    //add detail kategori
    function AddDetail(id) {
        $("#PesanError_AddDetail, #BtnReset_AddDetail, #Loading_AddDetail").hide();
        $("#ModalTitle_AddDetail").html("Add New Detail");

        //last oke
        $('#Form_AddDetail').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_AddDetail').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddDetail").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormAddDetail").val(IdHd_view).attr("readonly", "readonly");

        var AsalBack_view = $("#AsalBack_view").val();
        $("#AsalBack_FormAddDetail").val(AsalBack_view).attr("readonly", "readonly");



        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormAddDetail").val(NmProjectDefault_view).attr("readonly", "readonly");

        var IdKatHd_view = $("#IdKatHd_view-" + id).val();
        $("#IdKatHd_FormAddDetail").val(IdKatHd_view).attr("readonly", "readonly");

        var NmKat_view = $("#NmKat_view-" + id).val();
        $("#NmKat_FormAddDetail").val(NmKat_view).attr("readonly", "readonly");

        var IdMsKatAdj_view = $("#IdMsKatAdj_view-" + id).val();
        $("#IdMsKatAdj_FormAddDetail").val(IdMsKatAdj_view).attr("readonly", "readonly");




    }

    //delete detail kategory
    function DelDetail(id) {
        $("#PesanError_DelDetail, #BtnReset_DelDetail, #Loading_DelDetail").hide();
        $("#ModalTitle_DelDetail").html("Delete Detail");

        //last oke
        $('#Form_DelDetail').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_DelDetail').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelDetail").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormDelDetail").val(IdHd_view).attr("readonly", "readonly");

        var AsalBack_view = $("#AsalBack_view").val();
        $("#AsalBack_FormDelDetail").val(AsalBack_view).attr("readonly", "readonly");

        //content
        var IdKatDt_view = $("#IdKatDt_view-" + id).val();
        $("#IdKatDt_FormDelDetail").val(IdKatDt_view).attr("readonly", "readonly");

        var IdEmployee_view = $("#IdEmployee_view-" + id).val();
        $("#IdEmployee_FormDelDetail").val(IdEmployee_view).attr("readonly", "readonly");

        var NmEmployee_view = $("#NmEmployee_view-" + id).val();
        $("#NmEmployee_FormDelDetail").val(NmEmployee_view).attr("readonly", "readonly");




    }

    //submit adjustment
    function SubmitAdj() {
        $("#PesanError_SubmitAdj, #BtnReset_SubmitAdj, #Loading_SubmitAdj").hide();
        $("#ModalTitle_SubmitAdj").html("Submit Adjustment");

        //last oke
        $('#Form_SubmitAdj').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_SubmitAdj').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormSubmitAdj").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormSubmitAdj").val(IdHd_view).attr("readonly", "readonly");

        var AsalBack_view = $("#AsalBack_view").val();
        $("#AsalBack_FormSubmitAdj").val(AsalBack_view).attr("readonly", "readonly");

        var PeriodeAdj_view = $("#PeriodeAdj_view").val();
        $("#PeriodeAdj_FormSubmitAdj").val(PeriodeAdj_view).attr("readonly", "readonly");


        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormSubmitAdj").val(NmProjectDefault_view).attr("readonly", "readonly");

    }

    //Unsubmit adjustment
    function UnsubmitAdj() {
        $("#PesanError_UnsubmitAdj, #BtnReset_UnsubmitAdj, #Loading_UnsubmitAdj").hide();
        $("#ModalTitle_UnsubmitAdj").html("Unsubmit Adjustment");

        //last oke
        $('#Form_UnsubmitAdj').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_UnsubmitAdj').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormUnsubmitAdj").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormUnsubmitAdj").val(IdHd_view).attr("readonly", "readonly");

        var AsalBack_view = $("#AsalBack_view").val();
        $("#AsalBack_FormUnsubmitAdj").val(AsalBack_view).attr("readonly", "readonly");

        var PeriodeAdj_view = $("#PeriodeAdj_view").val();
        $("#PeriodeAdj_FormUnsubmitAdj").val(PeriodeAdj_view).attr("readonly", "readonly");


        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormUnsubmitAdj").val(NmProjectDefault_view).attr("readonly", "readonly");

    }

    //posting adjustment
    function PostAdj() {
        $("#PesanError_PostAdj, #BtnReset_PostAdj, #Loading_PostAdj").hide();
        $("#ModalTitle_PostAdj").html("Posting Adjustment");

        //last oke
        $('#Form_PostAdj').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_PostAdj').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormPostAdj").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormPostAdj").val(IdHd_view).attr("readonly", "readonly");

        var AsalBack_view = $("#AsalBack_view").val();
        $("#AsalBack_FormPostAdj").val(AsalBack_view).attr("readonly", "readonly");

        var PeriodeAdj_view = $("#PeriodeAdj_view").val();
        $("#PeriodeAdj_FormPostAdj").val(PeriodeAdj_view).attr("readonly", "readonly");


        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormPostAdj").val(NmProjectDefault_view).attr("readonly", "readonly");

    }

    //add all detail 
    function DelAllDetail(id) {
        $("#PesanError_DelAllDetail, #BtnReset_DelAllDetail, #Loading_DelAllDetail").hide();
        $("#ModalTitle_DelAllDetail").html("Delete All Kategori");

        //last oke
        $('#Form_DelAllDetail').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_DelAllDetail').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelAllDetail").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormDelAllDetail").val(IdHd_view).attr("readonly", "readonly");

        var AsalBack_view = $("#AsalBack_view").val();
        $("#AsalBack_FormDelAllDetail").val(AsalBack_view).attr("readonly", "readonly");


        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormDelAllDetail").val(NmProjectDefault_view).attr("readonly", "readonly");

        var IdKatHd_view = $("#IdKatHd_view-" + id).val();
        $("#IdKatHd_FormDelAllDetail").val(IdKatHd_view).attr("readonly", "readonly");

        var NmKat_view = $("#NmKat_view-" + id).val();
        $("#NmKat_FormDelAllDetail").val(NmKat_view).attr("readonly", "readonly");

    }

    //delete all adjustmetn header
    function DelAdj() {
        $("#PesanError_DelAdj, #BtnReset_DelAdj, #Loading_DelAdj").hide();
        $("#ModalTitle_DelAdj").html("Delete Adjustment");

        //last oke
        $('#Form_DelAdj').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_DelAdj').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelAdj").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormDelAdj").val(IdHd_view).attr("readonly", "readonly");

        var AsalBack_view = $("#AsalBack_view").val();
        $("#AsalBack_FormDelAdj").val(AsalBack_view).attr("readonly", "readonly");


        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormDelAdj").val(NmProjectDefault_view).attr("readonly", "readonly");

    }
</script>