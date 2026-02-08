<!-- TASK INFO -->
<?php
if ($IdTaskHd != 0 and $data_q20 != 0) {
?>
    <div class="row text-center">
        <div class="col-sm">
            <i class="fa-solid fa-bell fa-beat text-warning"></i> &nbsp; &nbsp; <span class="badge badge-warning text-sm"> YOU ARE IN TASK NO #<?php echo $IdTaskHd; ?> | <?php echo ucwords($KetTaskAwal); ?> </span>
        </div>
    </div>
    <br>
<?php
} else if ($IdTaskHd != 0 and $data_q20 == 0) {
?>
    <div class="row text-center">
        <div class="col-sm">
            <i class="fa-solid fa-bell fa-beat text-danger"></i> &nbsp; &nbsp; <span class="badge badge-danger text-sm"> YOU ARE IN TASK NO #<?php echo $IdTaskHd; ?> | Task Closed</span>
        </div>
    </div>
    <br>
<?php
}
?>

<!-- OPNAME LIST -->
<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title text-sm">Subkontraktor Opname List</h3>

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
                <div class="row">
                    <div class="col-sm">
                        <table id="TableOpmmeList-Id" class="table table-bordered table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Ke</th>
                                    <th>Opname Doc</th>
                                    <th>Periode Pekerjaan</th>
                                    <th class="text-right">Total Opname</th>
                                    <th style="width: 20%;">Catatan</th>
                                    <th style="width: 20%;">Lampiran</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $q1 = mysqli_query($koneksi, "SELECT
                                                                        IdOpnameSubkonHd,
                                                                        TglDoc,
                                                                        TglMulaiOpname,
                                                                        TglSelesaiOpname,
                                                                        StatusOpnameSubkonHd,
                                                                        CatatanHd,
                                                                        TotalInstall,
                                                                        TotalSupply,
                                                                        TotalOpname,
                                                                        TotalPotongCn
                                                                    FROM
                                                                        tr_opname_subkon_hd
                                                                    WHERE
                                                                        IdSpkSubkonHd = '" . $IdSpkSubkonHd . "'
                                                                    ORDER BY
                                                                        IdOpnameSubkonHd
                                                                    ");

                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                    $IdOpnameSubkonHd = $data_q1['IdOpnameSubkonHd'];
                                    $TglDoc = $data_q1['TglDoc'];
                                    $TglMulaiOpname = $data_q1['TglMulaiOpname'];
                                    $TglSelesaiOpname = $data_q1['TglSelesaiOpname'];
                                    $StatusOpnameSubkonHd  = $data_q1['StatusOpnameSubkonHd'];
                                    $CatatanHd  = $data_q1['CatatanHd'];
                                    $TotalOpname = $data_q1['TotalOpname'];
                                    $TotalPotongCn = $data_q1['TotalPotongCn'];

                                    $TotalInstall = $data_q1['TotalInstall'];
                                    $TotalSupply = $data_q1['TotalSupply'];



                                    if ($StatusOpnameSubkonHd == 'a') {
                                        $StatusOpnameSubkonHd_table = '<i class="fa-solid fa-lock-open text-success"></i> Wait for Submit';
                                    } else if ($StatusOpnameSubkonHd == 'd') {
                                        $StatusOpnameSubkonHd_table = '<i class="fa-solid fa-lock-open text-success"></i> Wait for PM Approval';
                                    } else if ($StatusOpnameSubkonHd == 'b') {
                                        $StatusOpnameSubkonHd_table = '<i class="fa-solid fa-lock-open text-success"></i> Wait for HO Approval';
                                    } else if ($StatusOpnameSubkonHd == 'c') {
                                        $StatusOpnameSubkonHd_table = '<i class="fa-solid fa-lock text-danger"></i> Approved';
                                    }


                                ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td>
                                            <?php echo $IdOpnameSubkonHd; ?><br>
                                            <quote class="text-muted"><?php echo datetoindo($TglDoc); ?></quote>
                                        </td>
                                        <td><?php echo datetoindo($TglMulaiOpname); ?> s/d <?php echo datetoindo($TglSelesaiOpname); ?></td>
                                        <td class="text-right">
                                            <?php echo number_format($TotalOpname, 2, ',', '.'); ?><br>
                                            <quote class="text-danger">( <?php echo number_format($TotalPotongCn, 2, ',', '.'); ?> )</quote>
                                        </td>
                                        <td><?php echo $CatatanHd; ?></td>

                                        <td>
                                            <?php
                                            //mengambil lampuriran
                                            $q2 = mysqli_query($koneksi, "SELECT
                                                                                            ms_project_documentations.NmMsDoc,
                                                                                            tr_transaksi_upload.FileLokasi,
                                                                                            tr_transaksi_upload.NmFile,
                                                                                            tr_transaksi_upload.IdTrUpload,
                                                                                            tr_transaksi_upload.IdMsDoc,
                                                                                            tr_transaksi_upload.StatusTrUpload
                                                                                        FROM
                                                                                            tr_transaksi_upload,
                                                                                            ms_project_documentations
                                                                                        WHERE
                                                                                            tr_transaksi_upload.IdMsDoc = ms_project_documentations.IdMsDoc AND 
                                                                                            tr_transaksi_upload.DocNumber = '" . $IdOpnameSubkonHd . "' AND
                                                                                            tr_transaksi_upload.TypeTransaksi = 'SPS'
                                                                                    ");
                                            while ($data_q2 = mysqli_fetch_array($q2)) {
                                                $FileLokasi = $data_q2['FileLokasi'];
                                                $NmFile = $data_q2['NmFile'];
                                                $IdTrUpload = $data_q2['IdTrUpload'];
                                                $IdMsDoc = $data_q2['IdMsDoc'];


                                            ?>

                                                <div class="row">
                                                    <div class="col-sm">
                                                        <li>
                                                            <a href="<?php echo $FileLokasi . '/' . $NmFile; ?>" target="_blank">
                                                                <quote class="text-sm"><?php echo $NmFile; ?></quote>
                                                            </a>
                                                    </div>
                                                    <?php
                                                    if ($StatusOpnameSubkonHd != 'c') {
                                                        echo '
                                                            <div class="col-sm-3 text-right">
                                                                <a data-toggle="modal" data-target="#Form_DelDoc" onclick="DelDoc("' . $IdTrUpload . '")" class="text-xs text-danger">Del </a>
                                                                </li>
                                                            </div>
                                                        ';
                                                    }
                                                    ?>

                                                </div>

                                                <input type="number" id="IdTrUploadView-<?php echo $IdTrUpload; ?>" value="<?php echo $IdTrUpload; ?>" readonly hidden>
                                                <input type="text" id="FileLokasiView-<?php echo $IdTrUpload; ?>" value="<?php echo $FileLokasi; ?>" readonly hidden>
                                                <input type="text" id="NmFileView-<?php echo $IdTrUpload; ?>" value="<?php echo $NmFile; ?>" readonly hidden>
                                                <input type="number" id="IdMsDocView-<?php echo $IdTrUpload; ?>" value="<?php echo $IdMsDoc; ?>" readonly hidden>
                                                <input type="text" id="IdOpnameUpahHdDetailView-<?php echo $IdTrUpload; ?>" value="<?php echo $IdOpnameSubkonHd; ?>" readonly hidden>
                                            <?php
                                            }
                                            ?>
                                        </td>


                                        <td class="text-center"><?php echo $StatusOpnameSubkonHd_table; ?></td>
                                        <td class="text-center">
                                            <?php
                                            if ($StatusSubkonHd != 'z') {
                                            ?>
                                                <div class="row">
                                                    <a data-toggle="modal" data-target="#Form_AddDoc" onclick="AddDoc(<?php echo $no; ?>);" class="btn btn-info btn-xs col-sm">Lampiran</a>
                                                </div>
                                                <br>
                                            <?php
                                            }
                                            ?>



                                            <?php
                                            if ($StatusOpnameSubkonHd == 'a') {
                                                if (in_array('87_y', $ValidasiPost)) {
                                            ?>
                                                    <div class="row">
                                                        <a data-toggle="modal" data-target="#Form_EditOpname" onclick="EditOpname(<?php echo $no; ?>);" class="btn btn-warning btn-xs col-sm">Edit</a>
                                                        <a data-toggle="modal" data-target="#Form_DelOpname" onclick="DelOpname(<?php echo $no; ?>);" class="btn btn-danger btn-xs col-sm">Del</a>
                                                        <a data-toggle="modal" data-target="#Form_PostOpname" onclick="PostOpname(<?php echo $no; ?>);" class="btn btn-primary btn-xs col-sm">Submit</a>
                                                    </div>
                                                <?php
                                                }
                                            }
                                            if ($StatusOpnameSubkonHd == 'd') {
                                                if (in_array('87_y', $ValidasiApprove)) {
                                                ?>
                                                    <div class="row">
                                                        <a data-toggle="modal" data-target="#Form_ResponPm" onclick="ResponPm(<?php echo $no; ?>);" class="btn bg-fuchsia btn-xs col-sm">PM Approval</a>
                                                    </div>
                                                <?php
                                                }
                                            }
                                            if ($StatusOpnameSubkonHd == 'b') {
                                                if (in_array('89_y', $ValidasiInput)) {
                                                ?>
                                                    <div class="row">
                                                        <a data-toggle="modal" data-target="#Form_ResponOd" onclick="ResponOd(<?php echo $no; ?>);" class="btn btn-success btn-xs col-sm">OD Approval</a>
                                                    </div>
                                                <?php
                                                }
                                            }
                                            if ($StatusOpnameSubkonHd == 'c') {
                                                if (in_array('87_y', $ValidasiAccess)) {
                                                ?>
                                                    <div class="row form-group">
                                                        <a data-toggle="modal" data-target="#Form_RevokeOp" onclick="RevokeOp(<?php echo $no; ?>);" class="btn btn-danger btn-xs col-sm">Revoke</a>
                                                    </div>

                                                    <div class="row form-group">
                                                        <a class='btn btn-secondary btn-xs col-sm' href="media?page=c279&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkSubkonHd . '&detail_3=' . $IdOpnameSubkonHd . '&detail_4=3&detail_5=ps'); ?>" target="_blank">Report</a>
                                                    </div>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </td>
                                    </tr>

                                    <input type="text" id="IdOpnameSubkonHd_View-<?php echo $no; ?>" value="<?php echo $IdOpnameSubkonHd; ?>" hidden>
                                    <input type="text" id="TglMulaiOpname_View-<?php echo $no; ?>" value="<?php echo DatePendek($TglMulaiOpname); ?>" hidden>
                                    <input type="text" id="TglSelesaiOpname_View-<?php echo $no; ?>" value="<?php echo DatePendek($TglSelesaiOpname); ?>" hidden>
                                    <input type="text" id="CatatanHd_View-<?php echo $no; ?>" value="<?php echo $CatatanHd; ?>" hidden>

                                <?php
                                    $no++;
                                }
                                ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CREDIT NOTE / HUTANG LIST  -->
<div class="row">
    <div class="col-sm">
        <div class="card card-success card-outline collapsed-card">
            <div class="card-header">
                <h3 class="card-title text-xs">Credit Note</h3>

                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <table id="TableCreditNote-Id" class="table table-bordered table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID CN</th>
                                    <th>Tangal</th>
                                    <th style="width: 40%;">Keterangan</th>
                                    <th class="text-right">Total</th>
                                    <th>Bukti</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoCn = 1;
                                $q1 = mysqli_query($koneksi, "SELECT
                                                                        IdSubkonCnDt,
                                                                        TglSubkonCnDt,
                                                                        KetSubkonCnDt,
                                                                        TotalSubkonCnDt,
                                                                        FotoBuktiSubkonCnDt,
                                                                        StatusSubkonCnDt,
                                                                        InputBy,
                                                                        InputDate
                                                                    FROM
                                                                        tr_subkon_cn_dt
                                                                    WHERE
                                                                        IdSpkSubkonHd = '" . $IdSpkSubkonHd . "'
                                                                    ");

                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                    $IdSubkonCnDt = $data_q1['IdSubkonCnDt'];
                                    $TglSubkonCnDt  = $data_q1['TglSubkonCnDt'];
                                    $KetSubkonCnDt = $data_q1['KetSubkonCnDt'];
                                    $TotalSubkonCnDt = $data_q1['TotalSubkonCnDt'];
                                    $FotoBuktiSubkonCnDt = $data_q1['FotoBuktiSubkonCnDt'];
                                    $StatusSubkonCnDt = $data_q1['StatusSubkonCnDt'];

                                    if ($StatusSubkonCnDt == 'a') {
                                        $StatusSubkonCnDt_table = '<i class="fa-solid fa-lock-open text-success"></i> Waiting for PM Approval';
                                    } else if ($StatusSubkonCnDt == 'd') {
                                        $StatusSubkonCnDt_table = '<i class="fa-solid fa-lock-open text-success"></i> Waiting for OD Approval';
                                    } else if ($StatusSubkonCnDt == 'b') {
                                        $StatusSubkonCnDt_table = '<i class="fa-solid fa-lock text-danger"></i> Approved';
                                    } else if ($StatusSubkonCnDt == 'c') {
                                        $StatusSubkonCnDt_table = '<i class="fa-solid fa-lock text-danger"></i> Processing';
                                    }

                                ?>
                                    <tr>
                                        <td><?php echo $NoCn; ?></td>
                                        <td><?php echo $IdSubkonCnDt; ?></td>
                                        <td><?php echo datetoindo($TglSubkonCnDt); ?></td>
                                        <td><?php echo $KetSubkonCnDt; ?></td>
                                        <td class="text-right"><?php echo number_format($TotalSubkonCnDt, 0, ',', '.'); ?></td>
                                        <td>
                                            <a class="text-info" href="UploadFile/Project/Subcontractor/CreditNote/<?php echo $IdProjectDefault; ?>/<?php echo $FotoBuktiSubkonCnDt; ?>" target="_blank">Click Here</a>
                                        </td>
                                        <td><?php echo $StatusSubkonCnDt_table; ?></td>
                                        <td class="text-center">
                                            <?php
                                            if ($StatusSubkonCnDt == 'a') {
                                                if (in_array('87_y', $ValidasiPost)) {
                                            ?>
                                                    <a data-toggle="modal" data-target="#Form_EditCreditNote" onclick="EditCreditNote(<?php echo $NoCn; ?>);" class="btn btn-warning btn-xs">Edit</a>
                                                    <a data-toggle="modal" data-target="#Form_DelCreditNote" onclick="DelCreditNote(<?php echo $NoCn; ?>);" class="btn btn-danger btn-xs">Del</a>
                                                <?php
                                                }
                                                if (in_array('87_y', $ValidasiApprove)) {
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_PostCreditNote" onclick="PostCreditNote(<?php echo $NoCn; ?>);" class="btn bg-fuchsia btn-xs">PM Approval</a>
                                                <?php
                                                }
                                            } else if ($StatusSubkonCnDt == 'd') {
                                                if (in_array('89_y', $ValidasiInput)) {
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_OdApprovalCn" onclick="OdApprovalCn(<?php echo $NoCn; ?>);" class="btn btn-success btn-xs">OD Approval</a>
                                            <?php
                                                }
                                            }
                                            ?>

                                        </td>
                                    </tr>

                                    <input type="number" id="IdSubkonCnDt_View-<?php echo $NoCn; ?>" value="<?php echo $IdSubkonCnDt; ?>" readonly hidden>
                                    <input type="text" id="KetSubkonCnDt_View-<?php echo $NoCn; ?>" value="<?php echo $KetSubkonCnDt; ?>" readonly hidden>
                                    <input type="text" id="TotalSubkonCnDt_View-<?php echo $NoCn; ?>" value="Rp. <?php echo number_format($TotalSubkonCnDt, 0, ',', '.'); ?>" readonly hidden>
                                    <input type="text" id="TglSubkonCnDt_View-<?php echo $NoCn; ?>" value="<?php echo DatePendek($TglSubkonCnDt); ?>" readonly hidden>
                                    <input type="text" id="FotoBuktiSubkonCnDt_View-<?php echo $NoCn; ?>" value="<?php echo $FotoBuktiSubkonCnDt; ?>" readonly hidden>

                                <?php
                                    $NoCn++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<input type="text" id="IdSpkSubkonHd_DefaultView" value="<?php echo $IdSpkSubkonHd; ?>" hidden>
<input type="text" id="IdProjectDefault_View" value="<?php echo $IdProjectDefault; ?>" hidden>


<!-- table opname properties -->
<script>
    $(function() {
        $('#TableOpmmeList-Id').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    });
</script>

<!-- table credit note properties -->
<script>
    $(function() {
        $('#TableCreditNote-Id').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    });
</script>

<!-- post opname -> submit -->
<script>
    function PostOpname(no) {
        $("#PesanError_PostOpname, #BtnReset_PostOpname, #Loading_PostOpname, #LihatFotoPost-Div, #DetailPekerjaanPost-Id, #DetailCreditNoteDelDiv").hide();
        $("#ModalTitle_PostOpname").html("Submit Opname");
        $('#Form_PostOpname').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkUpahHd_DefaultFormPost").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_DefaultFormPost").val(IdProjectDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormPost").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHdDefault_FormPost").val(IdTaskHd_view).attr("readonly", "readonly");


        //kontent
        var IdOpnameSubkonHd_View = $("#IdOpnameSubkonHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormPost").val(IdOpnameSubkonHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormPost").val(TglMulaiOpname_View).attr("readonly", "readonly");

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormPost").val(TglSelesaiOpname_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormPost").val(CatatanHd_View).attr("readonly", "readonly");


    }
</script>

<!-- post Response PM -->
<script>
    function ResponPm(no) {
        $("#PesanError_ResponPm, #BtnReset_ResponPm, #Loading_ResponPm, #LihatFotoPost-Div, #DetailPekerjaanPost-Id, #DetailCreditNoteDelDiv").hide();
        $("#ModalTitle_ResponPm").html("PM Response");
        $('#Form_ResponPm').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkUpahHd_DefaultFormResponPm").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_DefaultFormResponPm").val(IdProjectDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormResponPm").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHdDefault_FormResponPm").val(IdTaskHd_view).attr("readonly", "readonly");


        //kontent
        var IdOpnameSubkonHd_View = $("#IdOpnameSubkonHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormResponPm").val(IdOpnameSubkonHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormResponPm").val(TglMulaiOpname_View).attr("readonly", "readonly");

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormResponPm").val(TglSelesaiOpname_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormResponPm").val(CatatanHd_View).attr("readonly", "readonly");


    }
</script>

<!-- edit opname -->
<script>
    function EditOpname(no) {
        $("#PesanError_EditOpname, #BtnReset_EditOpname, #Loading_EditOpname, #LihatFoto-Div, #DetailPekerjaan-Id, #DetailCreditNote_div").hide();
        $("#ModalTitle_EditOpname").html("Edit Opname List");
        $('#Form_EditOpname').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkUpahHd_DefaultFormEdit").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_DefaultFormEdit").val(IdProjectDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormEdit").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHdDefault_DefaultFormEdit").val(IdTaskHd_view).attr("readonly", "readonly");




        var IdOpnameSubkonHd_View = $("#IdOpnameSubkonHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormEdit").val(IdOpnameSubkonHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormEdit").val(TglMulaiOpname_View);

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormEdit").val(TglSelesaiOpname_View);

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormEdit").val(CatatanHd_View);

    }
</script>

<!-- delete opname -->
<script>
    function DelOpname(no) {
        $("#PesanError_DelOpname, #BtnReset_DelOpname, #Loading_DelOpname, #LihatFotoDel-Div, #DetailPekerjaanDel-Id, #DetailCreditNoteDelDiv").hide();
        $("#ModalTitle_DelOpname").html("Delete Opname List");

        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormDel").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_DefaultFormDel").val(IdProjectDefault_View).attr("readonly", "readonly");


        var IdOpnameSubkonHd_View = $("#IdOpnameSubkonHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormDel").val(IdOpnameSubkonHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormDel").val(TglMulaiOpname_View).attr("readonly", "readonly");

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormDel").val(TglSelesaiOpname_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormDel").val(CatatanHd_View).attr("readonly", "readonly");


    }
</script>

<!-- post Response OD -->
<script>
    function ResponOd(no) {
        $("#PesanError_ResponOd, #BtnReset_ResponOd, #Loading_ResponOd, #LihatFotoPost-Div, #DetailPekerjaanPost-Id, #DetailCreditNoteDelDiv").hide();
        $("#ModalTitle_ResponOd").html("Director Response");
        $('#Form_ResponOd').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkUpahHd_DefaultFormResponOd").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_DefaultFormResponOd").val(IdProjectDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormResponOd").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHdDefault_FormResponOd").val(IdTaskHd_view).attr("readonly", "readonly");


        //kontent
        var IdOpnameSubkonHd_View = $("#IdOpnameSubkonHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormResponOd").val(IdOpnameSubkonHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormResponOd").val(TglMulaiOpname_View).attr("readonly", "readonly");

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormResponOd").val(TglSelesaiOpname_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormResponOd").val(CatatanHd_View).attr("readonly", "readonly");


    }
</script>


<!-- Post credit note -->
<script>
    function PostCreditNote(NoCn) {
        $("#PesanError_PostCreditNote, #BtnReset_PostCreditNote, #Loading_PostCreditNote, #LihatBuktiDiv").hide();
        $("#ModalTitle_PostCreditNote").html("Approval Credit Note");
        $('#Form_PostCreditNote').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkSubkonHd_DefaultFormPostCreditNote").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormPostCreditNote").val(IdProjectDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormPostCreditNote").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormPostCreditNote").val(IdTaskHd_view).attr("readonly", "readonly");



        //content
        var IdSupplierDefault_view = $("#IdSupplierDefault_view").val();
        $("#IdSupplierCreditNote_FormPostCreditNote").val(IdSupplierDefault_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplierCreditNote_FormPostCreditNote").val(NmSupplier_view).attr("readonly", "readonly");


        var IdSubkonCnDt_View = $("#IdSubkonCnDt_View-" + NoCn).val();
        $("#IdSubkonCnDt_FormPostCreditNote").val(IdSubkonCnDt_View).attr("readonly", "readonly");

        var KetSubkonCnDt_View = $("#KetSubkonCnDt_View-" + NoCn).val();
        $("#KetSubkonCnDt_FormPostCreditNote").val(KetSubkonCnDt_View).attr("readonly", "readonly");

        var TotalSubkonCnDt_View = $("#TotalSubkonCnDt_View-" + NoCn).val();
        $("#TotalSubkonCnDt_FormPostCreditNote").val(TotalSubkonCnDt_View).attr("readonly", "readonly");

        var TglSubkonCnDt_View = $("#TglSubkonCnDt_View-" + NoCn).val();
        $("#TglSubkonCnDt_FormPostCreditNote").val(TglSubkonCnDt_View).attr("readonly", "readonly");

        var FotoBuktiSubkonCnDt_View = $("#FotoBuktiSubkonCnDt_View-" + NoCn).val();
        $("#FotoBuktiSubkonCnDt_FormPostCreditNote").val(FotoBuktiSubkonCnDt_View).attr("readonly", "readonly");;


    }
</script>

<!-- edit credit note -->
<script>
    function EditCreditNote(NoCn) {
        $("#PesanError_EditCreditNote, #BtnReset_EditCreditNote, #Loading_EditCreditNote").hide();
        $("#ModalTitle_EditCreditNote").html("Edit Credit Note");
        $('#Form_EditCreditNote').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkUpahHd_DefaultFormEditCreditNote").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_DefaultFormEditCreditNote").val(IdProjectDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormEditCreditNote").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormEditCreditNote").val(IdTaskHd_view).attr("readonly", "readonly");


        //content
        var IdSupplierDefault_view = $("#IdSupplierDefault_view").val();
        $("#IdMandorCreditNote_FormEditCreditNote").val(IdSupplierDefault_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmMandorCreditNote_FormEditCreditNote").val(NmSupplier_view).attr("readonly", "readonly");


        var IdSubkonCnDt_View = $("#IdSubkonCnDt_View-" + NoCn).val();
        $("#IdUpahCnDt_FormEditCreditNote").val(IdSubkonCnDt_View).attr("readonly", "readonly");

        var KetSubkonCnDt_View = $("#KetSubkonCnDt_View-" + NoCn).val();
        $("#KetUpahCnDt_FormEditCreditNote").val(KetSubkonCnDt_View);

        var TotalSubkonCnDt_View = $("#TotalSubkonCnDt_View-" + NoCn).val();
        $("#TotalUpahCnDt_FormEditCreditNote").val(TotalSubkonCnDt_View);

        var TglSubkonCnDt_View = $("#TglSubkonCnDt_View-" + NoCn).val();
        $("#TglUpahCnDt_FormEditCreditNote").val(TglSubkonCnDt_View);

        var FotoBuktiSubkonCnDt_View = $("#FotoBuktiSubkonCnDt_View-" + NoCn).val();
        $("#FotoBuktiLama").val(FotoBuktiSubkonCnDt_View).attr("readonly", "readonly");
    }
</script>

<!-- Del credit note -->
<script>
    function DelCreditNote(NoCn) {
        $("#PesanError_DelCreditNote, #BtnReset_DelCreditNote, #Loading_DelCreditNote").hide();
        $("#ModalTitle_DelCreditNote").html("Delete Credit Note");
        $('#Form_DelCreditNote').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkUpahHd_DefaultFormDelCreditNote").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormDelCreditNote").val(IdProjectDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormDelCreditNote").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormDelCreditNote").val(IdTaskHd_view).attr("readonly", "readonly");

        //kontent
        var IdSupplierDefault_view = $("#IdSupplierDefault_view").val();
        $("#IdMandorCreditNote_FormDelCreditNote").val(IdSupplierDefault_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmMandorCreditNote_FormDelCreditNote").val(NmSupplier_view).attr("readonly", "readonly");


        var IdSubkonCnDt_View = $("#IdSubkonCnDt_View-" + NoCn).val();
        $("#IdUpahCnDt_FormDelCreditNote").val(IdSubkonCnDt_View).attr("readonly", "readonly");

        var KetSubkonCnDt_View = $("#KetSubkonCnDt_View-" + NoCn).val();
        $("#KetUpahCnDt_FormDelCreditNote").val(KetSubkonCnDt_View).attr("readonly", "readonly");

        var TotalSubkonCnDt_View = $("#TotalSubkonCnDt_View-" + NoCn).val();
        $("#TotalUpahCnDt_FormDelCreditNote").val(TotalSubkonCnDt_View).attr("readonly", "readonly");

        var TglSubkonCnDt_View = $("#TglSubkonCnDt_View-" + NoCn).val();
        $("#TglUpahCnDt_FormDelCreditNote").val(TglSubkonCnDt_View).attr("readonly", "readonly");

        var FotoBuktiSubkonCnDt_View = $("#FotoBuktiSubkonCnDt_View-" + NoCn).val();
        $("#FotoBuktiUpahCnDt_FormDelCreditNote").val(FotoBuktiSubkonCnDt_View).attr("readonly", "readonly");;


    }
</script>

<!-- OD Approval credit note -->
<script>
    function OdApprovalCn(NoCn) {
        $("#PesanError_OdApprovalCn, #BtnReset_OdApprovalCn, #Loading_OdApprovalCn, #LihatBuktiDiv").hide();
        $("#ModalTitle_OdApprovalCn").html("Approval Credit Note");
        $('#Form_OdApprovalCn').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkSubkonHd_FormOdApprovalCn").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormOdApprovalCn").val(IdProjectDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormOdApprovalCn").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormOdApprovalCn").val(IdTaskHd_view).attr("readonly", "readonly");



        //content
        var IdSupplierDefault_view = $("#IdSupplierDefault_view").val();
        $("#IdSupplierCreditNote_FormOdApprovalCn").val(IdSupplierDefault_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplierCreditNote_FormOdApprovalCn").val(NmSupplier_view).attr("readonly", "readonly");


        var IdSubkonCnDt_View = $("#IdSubkonCnDt_View-" + NoCn).val();
        $("#IdSubkonCnDt_FormOdApprovalCn").val(IdSubkonCnDt_View).attr("readonly", "readonly");

        var KetSubkonCnDt_View = $("#KetSubkonCnDt_View-" + NoCn).val();
        $("#KetSubkonCnDt_FormOdApprovalCn").val(KetSubkonCnDt_View).attr("readonly", "readonly");

        var TotalSubkonCnDt_View = $("#TotalSubkonCnDt_View-" + NoCn).val();
        $("#TotalSubkonCnDt_FormOdApprovalCn").val(TotalSubkonCnDt_View).attr("readonly", "readonly");

        var TglSubkonCnDt_View = $("#TglSubkonCnDt_View-" + NoCn).val();
        $("#TglSubkonCnDt_FormOdApprovalCn").val(TglSubkonCnDt_View).attr("readonly", "readonly");

        var FotoBuktiSubkonCnDt_View = $("#FotoBuktiSubkonCnDt_View-" + NoCn).val();
        $("#FotoBuktiSubkonCnDt_FormOdApprovalCn").val(FotoBuktiSubkonCnDt_View).attr("readonly", "readonly");;


    }
</script>





<!-- add new doc opname -->
<script>
    function AddDoc(id) {
        $("#PesanError_AddDoc, #BtnReset_AddDoc, #Loading_AddDoc").hide();
        $("#ModalTitle_AddDoc").html("Add Document");
        $('#Form_AddDoc').modal({
            backdrop: 'static',
            keyboard: false
        })

        //defauilt
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkUpahHd_FormAddDoc").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormAddDoc").val(IdProjectDefault_View).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormAddDoc").val(IdTaskHd_view).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormAddDoc").val(TabWindowDefault_view).attr("readonly", "readonly");


        //conten
        var IdOpnameSubkonHd_View = $("#IdOpnameSubkonHd_View-" + id).val();
        $("#IdOpnameUpahHd_FormAddDoc").val(IdOpnameSubkonHd_View).attr("readonly", "readonly");

    }
</script>

<!-- delete new doc -->
<script>
    function DelDoc(id) {
        $("#PesanError_DelDoc, #BtnReset_DelDoc, #Loading_DelDoc").hide();
        $("#ModalTitle_DelDoc").html("Delete Document");
        $('#Form_DelDoc').modal({
            backdrop: 'static',
            keyboard: false
        })

        //DEFAULT
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkUpahHd_FormDelDoc").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormDelDoc").val(IdProjectDefault_View).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormDelDoc").val(IdTaskHd_view).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormDelDoc").val(TabWindowDefault_view).attr("readonly", "readonly");



        //KONTENT
        var IdOpnameUpahHdDetailView = $("#IdOpnameUpahHdDetailView-" + id).val();
        $("#IdOpnameUpahHd_FormDelDoc").val(IdOpnameUpahHdDetailView).attr("readonly", "readonly");

        var IdTrUploadView = $("#IdTrUploadView-" + id).val();
        $("#IdTrUpload_FormDelDoc").val(IdTrUploadView).attr("readonly", "readonly");

        var IdMsDocView = $("#IdMsDocView-" + id).val();
        $("#IdMsDoc_FormDelDoc").val(IdMsDocView).attr("readonly", "readonly");

        var FileLokasiView = $("#FileLokasiView-" + id).val();
        $("#FileLokasi_FormDelDoc").val(FileLokasiView).attr("readonly", "readonly");

        var NmFileView = $("#NmFileView-" + id).val();
        $("#NmFile_FormDelDoc").val(NmFileView).attr("readonly", "readonly");


    }
</script>


<!-- revoke Opname -->
<script>
    function RevokeOp(no) {
        $("#PesanError_RevokeOp, #BtnReset_RevokeOp, #Loading_RevokeOp").hide();
        $("#ModalTitle_RevokeOp").html("Revoke Opname");
        $('#Form_RevokeOp').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdSpkSubkonHd_DefaultView = $("#IdSpkSubkonHd_DefaultView").val();
        $("#IdSpkUpahHd_DefaultFormRevokeOp").val(IdSpkSubkonHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_DefaultFormRevokeOp").val(IdProjectDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormRevokeOp").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHdDefault_FormRevokeOp").val(IdTaskHd_view).attr("readonly", "readonly");


        //kontent
        var IdOpnameSubkonHd_View = $("#IdOpnameSubkonHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormRevokeOp").val(IdOpnameSubkonHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormRevokeOp").val(TglMulaiOpname_View).attr("readonly", "readonly");

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormRevokeOp").val(TglSelesaiOpname_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormRevokeOp").val(CatatanHd_View).attr("readonly", "readonly");

    }
</script>