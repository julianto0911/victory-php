<!-- OPNAME LIST -->
<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header py-2 px-3">
                <h3 class="card-title text-sm"> Opname List</h3>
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
                                    <th>OP ke</th>
                                    <th>Opname Doc</th>
                                    <th>Periode Pekerjaan</th>
                                    <th class="text-right">Total Opname</th>
                                    <th class="text-right">Pekerja</th>
                                    <th>Catatan</th>
                                    <th>Lampiran</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $q1 = mysqli_query($koneksi, "SELECT
                                                                        IdOpnameUpahHd,
                                                                        TglDoc,
                                                                        TglMulaiOpname,
                                                                        TglSelesaiOpname,
                                                                        StatusOpnameUpahHd,
                                                                        CatatanHd,
                                                                        TotalOpname,
                                                                        JumlahTukang AS JumlahPekerja,
                                                                        TotalPotongCn
                                                                    FROM
                                                                        tr_opname_upah_hd
                                                                    WHERE
                                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                                    ORDER BY
                                                                        IdOpnameUpahHd
                                                                    ");
                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                    $IdOpnameUpahHd = $data_q1['IdOpnameUpahHd'];
                                    $TglDoc = $data_q1['TglDoc'];
                                    $TglMulaiOpname = $data_q1['TglMulaiOpname'];
                                    $TglSelesaiOpname = $data_q1['TglSelesaiOpname'];
                                    $StatusOpnameUpahHd  = $data_q1['StatusOpnameUpahHd'];
                                    $CatatanHd  = $data_q1['CatatanHd'];
                                    $TotalOpname = $data_q1['TotalOpname'];
                                    $TotalPotongCn = $data_q1['TotalPotongCn'];

                                    $JumlahPekerja = $data_q1['JumlahPekerja'];

                                    if ($StatusOpnameUpahHd == 'a') {
                                        $StatusOpnameUpahHd_table = '<i class="fa-solid fa-lock-open text-info"></i> Open';
                                    } else if ($StatusOpnameUpahHd == 'f') {
                                        $StatusOpnameUpahHd_table = '<i class="fa-solid fa-lock-open text-info"></i> Saved';
                                    } else if ($StatusOpnameUpahHd == 'd') {
                                        $StatusOpnameUpahHd_table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Approval PM';
                                    } else if ($StatusOpnameUpahHd == 'b') {
                                        $StatusOpnameUpahHd_table = '<i class="fa-solid fa-lock text-warning"></i> Menunggu Approval OD';
                                    } else if ($StatusOpnameUpahHd == 'c') {
                                        $StatusOpnameUpahHd_table = '<i class="fa-solid fa-lock text-danger"></i> Approved';
                                    }

                                ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td>
                                            <?php echo datetoindo($TglDoc); ?><br>
                                            <?php echo $IdOpnameUpahHd; ?>
                                        </td>
                                        <td><?php echo datetoindo($TglMulaiOpname); ?> s/d <?php echo datetoindo($TglSelesaiOpname); ?></td>
                                        <td class="text-right">
                                            <?php echo number_format($TotalOpname, 2, ',', '.'); ?><br>
                                            <quote class="text-danger">( <?php echo number_format($TotalPotongCn, 2, ',', '.'); ?> )</quote>
                                        </td>
                                        <td class="text-right"><?php echo number_format($JumlahPekerja, 0, ',', '.'); ?></td>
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
                                                                                tr_transaksi_upload.DocNumber = '" . $IdOpnameUpahHd . "'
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
                                                    <div class="col-sm-3 text-right">
                                                        <a data-toggle="modal" data-target="#Form_DelDoc" onclick="DelDoc(<?php echo $IdTrUpload; ?>);" class="text-xs text-danger">Del </a>
                                                        </li>
                                                    </div>
                                                </div>

                                                <input type="number" id="IdTrUploadView-<?php echo $IdTrUpload; ?>" value="<?php echo $IdTrUpload; ?>" hidden readonly>
                                                <input type="text" id="FileLokasiView-<?php echo $IdTrUpload; ?>" value="<?php echo $FileLokasi; ?>" hidden readonly>
                                                <input type="text" id="NmFileView-<?php echo $IdTrUpload; ?>" value="<?php echo $NmFile; ?>" hidden readonly>
                                                <input type="number" id="IdMsDocView-<?php echo $IdTrUpload; ?>" value="<?php echo $IdMsDoc; ?>" hidden readonly>
                                                <input type="text" id="IdOpnameUpahHdDetailView-<?php echo $IdTrUpload; ?>" value="<?php echo $IdOpnameUpahHd; ?>" hidden readonly>
                                            <?php
                                            }


                                            ?>
                                        </td>
                                        <td class="text-center"><?php echo $StatusOpnameUpahHd_table; ?></td>
                                        <td class="text-right">
                                            <a href="media?page=c400&<?php echo ('detail_1=' . $IdOpnameUpahHd . '&detail_2=' . $IdProjectDefault . '&detail_3=' . $TabWindow); ?>" class="btn btn-warning btn-xs" target="_blank">Detail</a>
                                            <a data-toggle="modal" data-target="#Form_AddDoc" onclick="AddDoc(<?php echo $no; ?>);" class="btn btn-info btn-xs">Doc</a>

                                            <?php
                                            if ($StatusOpnameUpahHd == 'a' or $StatusOpnameUpahHd == 'f') {
                                                if (in_array('17_y', $ValidasiInput)) {
                                                    echo "<a data-toggle='modal' data-target='#Form_DelOpname' onclick='DelOpname($no)' class='btn btn-danger btn-xs'>Del</a>";

                                                    if ($CatatanHd == 'retensi') {
                                                        echo "<a data-toggle='modal' data-target='#Form_SubmitRetensi' onclick='SubmitRetensi($no)' class='btn btn-primary btn-xs'>Submit</a>";
                                                    }
                                                }
                                            } else if ($StatusOpnameUpahHd == 'd') {
                                                if (in_array('17_y', $ValidasiPost)) {
                                                    if ($CatatanHd == 'retensi') {
                                                        echo "<a data-toggle='modal' data-target='#Form_PostRetensi' onclick='PostRetensi($no)' class='btn bg-fuchsia btn-xs'>PM Approval</a>";
                                                    }
                                                }
                                            } else if ($StatusOpnameUpahHd == 'b') {
                                                if (in_array('17_y', $ValidasiApprove)) {
                                                    if ($CatatanHd == 'retensi') {
                                                        echo "<a data-toggle='modal' data-target='#Form_ApproveRetensi' onclick='ApproveRetensi($no)' class='btn btn-success btn-xs'>OD Approval</a>";
                                                    }
                                                }
                                            } else if ($StatusOpnameUpahHd == 'c') {
                                                if ($CatatanHd == 'retensi') {
                                                    $TipeReport = 'retensi';
                                                } else {
                                                    $TipeReport = 'progress';
                                                }
                                            ?>
                                                <a class='btn btn-secondary btn-xs' href="media?page=c266&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=' . $IdOpnameUpahHd . '&detail_4=2&detail_5=ho&detail_6=' . $TipeReport); ?>" target="_blank">Report</a>
                                            <?php
                                            }
                                            ?>
                                        </td>
                                    </tr>

                                    <input type="text" id="IdOpnameUpahHd_View-<?php echo $no; ?>" value="<?php echo $IdOpnameUpahHd; ?>" hidden readonly>
                                    <input type="text" id="TglMulaiOpname_View-<?php echo $no; ?>" value="<?php echo DatePendek($TglMulaiOpname); ?>" hidden readonly>
                                    <input type="text" id="TglSelesaiOpname_View-<?php echo $no; ?>" value="<?php echo DatePendek($TglSelesaiOpname); ?>" hidden readonly>
                                    <input type="text" id="CatatanHd_View-<?php echo $no; ?>" value="<?php echo $CatatanHd; ?>" hidden readonly>
                                    <input type="text" id="JumlahPekerja_View-<?php echo $no; ?>" value="<?php echo $JumlahPekerja; ?>" hidden readonly>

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


<!-- CREDIT NOTE / HUTANG LIST -->
<div class="row">
    <div class="col-sm">
        <div class="card card-success ">
            <div class="card-header py-2 px-3">
                <h3 class="card-title text-sm"> Credit Note</h3>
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
                        <table id="TableCreditNote-Id" class="table table-bordered table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID CN</th>
                                    <th>Tangal</th>
                                    <th>Keterangan</th>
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
                                                                            IdUpahCnDt,
                                                                            TglUpahCnDt,
                                                                            KetUpahCnDt,
                                                                            TotalUpahCnDt,
                                                                            FotoBuktiUpahCnDt,
                                                                            StatusUpahCnDt,
                                                                            InputBy,
                                                                            InputDate
                                                                        FROM
                                                                            tr_upah_cn_dt
                                                                        where
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                                    ");
                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                    $IdUpahCnDt = $data_q1['IdUpahCnDt'];
                                    $TglUpahCnDt  = $data_q1['TglUpahCnDt'];
                                    $KetUpahCnDt = $data_q1['KetUpahCnDt'];
                                    $TotalUpahCnDt = $data_q1['TotalUpahCnDt'];
                                    $FotoBuktiUpahCnDt = $data_q1['FotoBuktiUpahCnDt'];
                                    $StatusUpahCnDt = $data_q1['StatusUpahCnDt'];

                                    if ($StatusUpahCnDt == 'a') {
                                        $StatusUpahCnDt_table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Persetujuan PM';
                                    } else if ($StatusUpahCnDt == 'b') {
                                        $StatusUpahCnDt_table = '<i class="fa-solid fa-lock text-warning"></i> Approved';
                                    } else if ($StatusUpahCnDt == 'd') {
                                        $StatusUpahCnDt_table = '<i class="fa-solid fa-lock text-warning"></i> Menunggu Persetujuan OD';
                                    } else if ($StatusUpahCnDt == 'c') {
                                        $StatusUpahCnDt_table = '<i class="fa-solid fa-lock text-danger"></i> Sudah dipotong dalam Opname';
                                    }

                                ?>
                                    <tr>
                                        <td><?php echo $NoCn; ?></td>
                                        <td><?php echo $IdUpahCnDt; ?></td>
                                        <td><?php echo datetoindo($TglUpahCnDt); ?></td>
                                        <td><?php echo $KetUpahCnDt; ?></td>
                                        <td class="text-right">
                                            <?php echo number_format($TotalUpahCnDt, 2, ',', '.'); ?>
                                        </td>
                                        <td>
                                            <a href="UploadFile/Project/Upah/<?php echo $IdProjectDefault; ?>/<?php echo $FotoBuktiUpahCnDt; ?>" target="_blank">Click Here</a>
                                        </td>
                                        <td><?php echo $StatusUpahCnDt_table; ?></td>
                                        <td class="text-center">
                                            <?php
                                            if ($StatusUpahCnDt == 'a') {
                                                if (in_array('17_y', $ValidasiInput)) {
                                            ?>
                                                    <a data-toggle="modal" data-target="#Form_DelCreditNote" onclick="DelCreditNote(<?php echo $NoCn; ?>);" class="btn btn-danger btn-xs">Del</a>
                                                <?php
                                                }
                                                if (in_array('17_y', $ValidasiPost)) {
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_PostCreditNote" onclick="PostCreditNote(<?php echo $NoCn; ?>);" class="btn btn-success btn-xs">PM Appoval</a>
                                                <?php
                                                }
                                            } else  if ($StatusUpahCnDt == 'd') {
                                                if (in_array('17_y', $ValidasiApprove)) {
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_ApproveCreditNote" onclick="ApproveCreditNote(<?php echo $NoCn; ?>);" class="btn btn-success btn-xs">OD Approve</a>
                                            <?php
                                                }
                                            }



                                            ?>
                                        </td>
                                    </tr>

                                    <input type="number" id="IdUpahCnDt_View-<?php echo $NoCn; ?>" value="<?php echo $IdUpahCnDt; ?>" hidden>
                                    <input type="text" id="KetUpahCnDt_View-<?php echo $NoCn; ?>" value="<?php echo $KetUpahCnDt; ?>" hidden>
                                    <input type="text" id="TotalUpahCnDt_View-<?php echo $NoCn; ?>" value="Rp. <?php echo number_format($TotalUpahCnDt, 0, ',', '.'); ?>" hidden>
                                    <input type="text" id="TglUpahCnDt_View-<?php echo $NoCn; ?>" value="<?php echo DatePendek($TglUpahCnDt); ?>" hidden>
                                    <input type="text" id="FotoBuktiUpahCnDt_View-<?php echo $NoCn; ?>" value="<?php echo $FotoBuktiUpahCnDt; ?>" hidden>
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


<input type="text" id="IdSpkUpahHd_DefaultView" value="<?php echo $IdSpkUpahHd; ?>" hidden>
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
            "autoWidth": false,
            "responsive": true,
        });
    });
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

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormEdit").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_DefaultFormEdit").val(IdProjectDefault_View).attr("readonly", "readonly");


        var IdOpnameUpahHd_View = $("#IdOpnameUpahHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormEdit").val(IdOpnameUpahHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormEdit").val(TglMulaiOpname_View);

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormEdit").val(TglSelesaiOpname_View);

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormEdit").val(CatatanHd_View);

        var JumlahPekerja_View = $("#JumlahPekerja_View-" + no).val();
        $("#JumlahPekerja_FormEdit").val(JumlahPekerja_View);


    }
</script>

<!-- post // submit opname -->
<script>
    //change to submit
    function PostOpname(no) {
        $("#PesanError_PostOpname, #BtnReset_PostOpname, #Loading_PostOpname, #LihatFotoPost-Div, #DetailPekerjaanPost-Id, #DetailCreditNoteDelDiv").hide();
        $("#ModalTitle_PostOpname").html("Sumbit Opname List");
        $('#Form_PostOpname').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormPost").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_DefaultFormPost").val(IdProjectDefault_View).attr("readonly", "readonly");


        var IdOpnameUpahHd_View = $("#IdOpnameUpahHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormPost").val(IdOpnameUpahHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormPost").val(TglMulaiOpname_View).attr("readonly", "readonly");

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormPost").val(TglSelesaiOpname_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormPost").val(CatatanHd_View).attr("readonly", "readonly");

        var JumlahPekerja_View = $("#JumlahPekerja_View-" + no).val();
        $("#JumlahPekerja_FormPost").val(JumlahPekerja_View).attr("readonly", "readonly");

        //for motif telegram
        var NmProjectDefault_View = $("#NmProjectDefault_View").val();
        $("#NmProjectDefault_FormPost").val(NmProjectDefault_View).attr("readonly", "readonly");

        var TelegramNotif_View = $("#TelegramNotif_View").val();
        $("#TelegramNotif_FormPost").val(TelegramNotif_View).attr("readonly", "readonly");
    }
</script>

<!-- post  opname -->
<script>
    function PostOpname_1(no) {
        $("#PesanError_PostOpname_1, #BtnReset_PostOpname_1, #Loading_PostOpname_1, #LihatFotoPost-Div, #DetailPekerjaanPost-Id, #DetailCreditNoteDelDiv").hide();
        $("#ModalTitle_PostOpname_1").html("PM Approval");
        $('#Form_PostOpname_1').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormPost_1").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_DefaultFormPost_1").val(IdProjectDefault_View).attr("readonly", "readonly");


        var IdOpnameUpahHd_View = $("#IdOpnameUpahHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormPost_1").val(IdOpnameUpahHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormPost_1").val(TglMulaiOpname_View).attr("readonly", "readonly");

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormPost_1").val(TglSelesaiOpname_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormPost_1").val(CatatanHd_View).attr("readonly", "readonly");

        var JumlahPekerja_View = $("#JumlahPekerja_View-" + no).val();
        $("#JumlahPekerja_FormPost_1").val(JumlahPekerja_View).attr("readonly", "readonly");

        //for motif telegram
        var NmProjectDefault_View = $("#NmProjectDefault_View").val();
        $("#NmProjectDefault_FormPost_1").val(NmProjectDefault_View).attr("readonly", "readonly");

        var TelegramNotif_View = $("#TelegramNotif_View").val();
        $("#TelegramNotif_FormPost_1").val(TelegramNotif_View).attr("readonly", "readonly");

        var IdTaskHd_View = $("#IdTaskHd_View").val();
        $("#IdTaskHd_FormPost_1").val(IdTaskHd_View).attr("readonly", "readonly");
    }
</script>

<!-- approve opname -->
<script>
    function ApproveOpname(no) {
        $("#PesanError_ApproveOpname, #BtnReset_ApproveOpname, #Loading_ApproveOpname, #LihatFotoPost-Div, #DetailPekerjaanPost-Id, #DetailCreditNoteDelDiv").hide();
        $("#ModalTitle_ApproveOpname").html("Approval Opname");
        $('#Form_ApproveOpname').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormApprove").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_DefaultFormApprove").val(IdProjectDefault_View).attr("readonly", "readonly");

        var IdOpnameUpahHd_View = $("#IdOpnameUpahHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormApprove").val(IdOpnameUpahHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormApprove").val(TglMulaiOpname_View).attr("readonly", "readonly");

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormApprove").val(TglSelesaiOpname_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormApprove").val(CatatanHd_View).attr("readonly", "readonly");

        var JumlahTukang_View = $("#JumlahPekerja_View-" + no).val();
        $("#JumlahTukang_FormApprove").val(JumlahTukang_View).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_View").val();
        $("#IdTaskHd_FormApprove").val(IdTaskHd_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProjectDefault_View").val();
        $("#NmProject_FormApprove").val(NmProject_view).attr("readonly", "readonly");

        var TelegramNotif_view = $("#TelegramNotif_View").val();
        $("#TelegramNotif_FormApprove").val(TelegramNotif_view).attr("readonly", "readonly");

    }
</script>

<!-- Delete opname -->
<script>
    function DelOpname(no) {
        $("#PesanError_DelOpname, #BtnReset_DelOpname, #Loading_DelOpname, #DetailCreditNoteDelDiv").hide();
        $("#ModalTitle_DelOpname").html("Delete Opname");
        $('#Form_DelOpname').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormDel").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_DefaultFormDel").val(IdProjectDefault_View).attr("readonly", "readonly");


        var IdOpnameUpahHd_View = $("#IdOpnameUpahHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormDel").val(IdOpnameUpahHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormDel").val(TglMulaiOpname_View).attr("readonly", "readonly");;

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormDel").val(TglSelesaiOpname_View).attr("readonly", "readonly");;

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormDel").val(CatatanHd_View).attr("readonly", "readonly");;

        var JumlahPekerja_View = $("#JumlahPekerja_View-" + no).val();
        $("#JumlahPekerja_FormDel").val(JumlahPekerja_View).attr("readonly", "readonly");

    }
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
            "autoWidth": false,
            "responsive": true,
        });
    });
</script>


<!-- Del credit note -->
<script>
    function DelCreditNote(NoCn) {
        $("#PesanError_DelCreditNote, #BtnReset_DelCreditNote, #Loading_DelCreditNote").hide();
        $("#ModalTitle_DelCreditNote").html("Delete Credit Note");
        $('#Form_DelCreditNote').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormDelCreditNote").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_FormDelCreditNote").val(IdProjectDefault_View).attr("readonly", "readonly");


        var IdMandorCreditNote_view = $("#IdMandorCreditNote_view").val();
        $("#IdMandorCreditNote_FormDelCreditNote").val(IdMandorCreditNote_view).attr("readonly", "readonly");

        var NmMandorCreditNote_view = $("#NmMandorCreditNote_view").val();
        $("#NmMandorCreditNote_FormDelCreditNote").val(NmMandorCreditNote_view).attr("readonly", "readonly");


        var IdUpahCnDt_View = $("#IdUpahCnDt_View-" + NoCn).val();
        $("#IdUpahCnDt_FormDelCreditNote").val(IdUpahCnDt_View).attr("readonly", "readonly");

        var KetUpahCnDt_View = $("#KetUpahCnDt_View-" + NoCn).val();
        $("#KetUpahCnDt_FormDelCreditNote").val(KetUpahCnDt_View).attr("readonly", "readonly");

        var TotalUpahCnDt_View = $("#TotalUpahCnDt_View-" + NoCn).val();
        $("#TotalUpahCnDt_FormDelCreditNote").val(TotalUpahCnDt_View).attr("readonly", "readonly");

        var TglUpahCnDt_View = $("#TglUpahCnDt_View-" + NoCn).val();
        $("#TglUpahCnDt_FormDelCreditNote").val(TglUpahCnDt_View).attr("readonly", "readonly");

        var FotoBuktiUpahCnDt_View = $("#FotoBuktiUpahCnDt_View-" + NoCn).val();
        $("#FotoBuktiUpahCnDt_FormDelCreditNote").val(FotoBuktiUpahCnDt_View).attr("readonly", "readonly");;


    }
</script>

<!-- Post credit note -->
<script>
    function PostCreditNote(NoCn) {
        $("#PesanError_PostCreditNote, #BtnReset_PostCreditNote, #Loading_PostCreditNote, #LihatBuktiDiv").hide();
        $("#ModalTitle_PostCreditNote").html("Posting Credit Note");
        $('#Form_PostCreditNote').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormPostCreditNote").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_FormPostCreditNote").val(IdProjectDefault_View).attr("readonly", "readonly");


        //for motif telegram
        var NmProjectDefault_View = $("#NmProjectDefault_View").val();
        $("#NmProjectDefault_FormPostCreditNote").val(NmProjectDefault_View).attr("readonly", "readonly");

        var TelegramNotif_View = $("#TelegramNotif_View").val();
        $("#TelegramNotif_FormPostCreditNote").val(TelegramNotif_View).attr("readonly", "readonly");


        //konten
        var IdMandorCreditNote_view = $("#IdMandorCreditNote_view").val();
        $("#IdMandorCreditNote_FormPostCreditNote").val(IdMandorCreditNote_view).attr("readonly", "readonly");

        var NmMandorCreditNote_view = $("#NmMandorCreditNote_view").val();
        $("#NmMandorCreditNote_FormPostCreditNote").val(NmMandorCreditNote_view).attr("readonly", "readonly");


        var IdUpahCnDt_View = $("#IdUpahCnDt_View-" + NoCn).val();
        $("#IdUpahCnDt_FormPostCreditNote").val(IdUpahCnDt_View).attr("readonly", "readonly");

        var KetUpahCnDt_View = $("#KetUpahCnDt_View-" + NoCn).val();
        $("#KetUpahCnDt_FormPostCreditNote").val(KetUpahCnDt_View).attr("readonly", "readonly");

        var TotalUpahCnDt_View = $("#TotalUpahCnDt_View-" + NoCn).val();
        $("#TotalUpahCnDt_FormPostCreditNote").val(TotalUpahCnDt_View).attr("readonly", "readonly");

        var TglUpahCnDt_View = $("#TglUpahCnDt_View-" + NoCn).val();
        $("#TglUpahCnDt_FormPostCreditNote").val(TglUpahCnDt_View).attr("readonly", "readonly");

        var FotoBuktiUpahCnDt_View = $("#FotoBuktiUpahCnDt_View-" + NoCn).val();
        $("#FotoBuktiUpahCnDt_FormPostCreditNote").val(FotoBuktiUpahCnDt_View).attr("readonly", "readonly");


        //task
        var IdTaskHd_View = $("#IdTaskHd_View").val();
        $("#IdTaskHd_FormPostCreditNote").val(IdTaskHd_View).attr("readonly", "readonly");





    }
</script>

<!-- Approve credit note -->
<script>
    function ApproveCreditNote(NoCn) {
        $("#PesanError_ApproveCreditNote, #BtnReset_ApproveCreditNote, #Loading_ApproveCreditNote, #LihatBuktiDiv").hide();
        $("#ModalTitle_ApproveCreditNote").html("Approve Credit Note");
        $('#Form_ApproveCreditNote').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormApproveCreditNote").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_FormApproveCreditNote").val(IdProjectDefault_View).attr("readonly", "readonly");


        //for motif telegram
        var NmProjectDefault_View = $("#NmProjectDefault_View").val();
        $("#NmProjectDefault_FormApproveCreditNote").val(NmProjectDefault_View).attr("readonly", "readonly");

        var TelegramNotif_View = $("#TelegramNotif_View").val();
        $("#TelegramNotif_FormApproveCreditNote").val(TelegramNotif_View).attr("readonly", "readonly");


        //konten
        var IdMandorCreditNote_view = $("#IdMandorCreditNote_view").val();
        $("#IdMandorCreditNote_FormApproveCreditNote").val(IdMandorCreditNote_view).attr("readonly", "readonly");

        var NmMandorCreditNote_view = $("#NmMandorCreditNote_view").val();
        $("#NmMandorCreditNote_FormApproveCreditNote").val(NmMandorCreditNote_view).attr("readonly", "readonly");


        var IdUpahCnDt_View = $("#IdUpahCnDt_View-" + NoCn).val();
        $("#IdUpahCnDt_FormApproveCreditNote").val(IdUpahCnDt_View).attr("readonly", "readonly");

        var KetUpahCnDt_View = $("#KetUpahCnDt_View-" + NoCn).val();
        $("#KetUpahCnDt_FormApproveCreditNote").val(KetUpahCnDt_View).attr("readonly", "readonly");

        var TotalUpahCnDt_View = $("#TotalUpahCnDt_View-" + NoCn).val();
        $("#TotalUpahCnDt_FormApproveCreditNote").val(TotalUpahCnDt_View).attr("readonly", "readonly");

        var TglUpahCnDt_View = $("#TglUpahCnDt_View-" + NoCn).val();
        $("#TglUpahCnDt_FormApproveCreditNote").val(TglUpahCnDt_View).attr("readonly", "readonly");

        var FotoBuktiUpahCnDt_View = $("#FotoBuktiUpahCnDt_View-" + NoCn).val();
        $("#FotoBuktiUpahCnDt_FormApproveCreditNote").val(FotoBuktiUpahCnDt_View).attr("readonly", "readonly");


        //task
        var IdTaskHd_View = $("#IdTaskHd_View").val();
        $("#IdTaskHd_FormApproveCreditNote").val(IdTaskHd_View).attr("readonly", "readonly");



    }
</script>

<!-- add new doc opname -->
<script>
    function AddDoc(no) {
        $("#PesanError_AddDoc, #BtnReset_AddDoc, #Loading_AddDoc").hide();
        $("#ModalTitle_AddDoc").html("Add Document");
        $('#Form_AddDoc').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val();
        $("#IdSpkUpahHd_FormAddDoc").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormAddDoc").val(IdProjectDefault_View).attr("readonly", "readonly");

        var IdOpnameUpahHd_View = $("#IdOpnameUpahHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormAddDoc").val(IdOpnameUpahHd_View).attr("readonly", "readonly");

        var IdTaskHd_View = $("#IdTaskHd_View").val();
        $("#IdTaskHd_FormAddDoc").val(IdTaskHd_View).attr("readonly", "readonly");
    }
</script>

<!-- delete new task -->
<script>
    function DelDoc(IdTrUpload) {
        $("#PesanError_DelDoc, #BtnReset_DelDoc, #Loading_DelDoc").hide();
        $("#ModalTitle_DelDoc").html("Delete Document");

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val();
        $("#IdSpkUpahHd_FormDelDoc").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormDelDoc").val(IdProjectDefault_View).attr("readonly", "readonly");

        var IdOpnameUpahHdDetailView = $("#IdOpnameUpahHdDetailView-" + IdTrUpload).val();
        $("#IdOpnameUpahHd_FormDelDoc").val(IdOpnameUpahHdDetailView).attr("readonly", "readonly");

        var IdTrUploadView = $("#IdTrUploadView-" + IdTrUpload).val();
        $("#IdTrUpload_FormDelDoc").val(IdTrUploadView).attr("readonly", "readonly");

        var IdMsDocView = $("#IdMsDocView-" + IdTrUpload).val();
        $("#IdMsDoc_FormDelDoc").val(IdMsDocView).attr("readonly", "readonly");

        var FileLokasiView = $("#FileLokasiView-" + IdTrUpload).val();
        $("#FileLokasi_FormDelDoc").val(FileLokasiView).attr("readonly", "readonly");

        var NmFileView = $("#NmFileView-" + IdTrUpload).val();
        $("#NmFile_FormDelDoc").val(NmFileView).attr("readonly", "readonly");

        var IdTaskHd_View = $("#IdTaskHd_View").val();
        $("#IdTaskHd_FormDelDoc").val(IdTaskHd_View).attr("readonly", "readonly");




    }
</script>

<!-- Submit Retensi -->
<script>
    function SubmitRetensi(no) {
        $("#PesanError_SubmitRetensi, #BtnReset_SubmitRetensi, #Loading_SubmitRetensi, #DetailRetensi_div").hide();
        $("#ModalTitle_SubmitRetensi").html("Sumbit Retensi");
        $('#Form_SubmitRetensi').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormSubmitRetensi").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_DefaultFormSubmitRetensi").val(IdProjectDefault_View).attr("readonly", "readonly");


        var IdOpnameUpahHd_View = $("#IdOpnameUpahHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormSubmitRetensi").val(IdOpnameUpahHd_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormSubmitRetensi").val(CatatanHd_View).attr("readonly", "readonly");


        //for motif telegram
        var NmProjectDefault_View = $("#NmProjectDefault_View").val();
        $("#NmProjectDefault_FormSubmitRetensi").val(NmProjectDefault_View).attr("readonly", "readonly");

        var TelegramNotif_View = $("#TelegramNotif_View").val();
        $("#TelegramNotif_FormSubmitRetensi").val(TelegramNotif_View).attr("readonly", "readonly");
    }
</script>

<!-- Posting Retensi -->
<script>
    function PostRetensi(no) {
        $("#PesanError_PostRetensi, #BtnReset_PostRetensi, #Loading_PostRetensi, #DetailRetensi_div").hide();
        $("#ModalTitle_PostRetensi").html("PM Approval Retensi");
        $('#Form_PostRetensi').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormPostRetensi").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_DefaultFormPostRetensi").val(IdProjectDefault_View).attr("readonly", "readonly");


        var IdOpnameUpahHd_View = $("#IdOpnameUpahHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormPostRetensi").val(IdOpnameUpahHd_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormPostRetensi").val(CatatanHd_View).attr("readonly", "readonly");


        //for motif telegram
        var NmProjectDefault_View = $("#NmProjectDefault_View").val();
        $("#NmProjectDefault_FormPostRetensi").val(NmProjectDefault_View).attr("readonly", "readonly");

        var TelegramNotif_View = $("#TelegramNotif_View").val();
        $("#TelegramNotif_FormPostRetensi").val(TelegramNotif_View).attr("readonly", "readonly");

        var IdTaskHd_View = $("#IdTaskHd_View").val();
        $("#IdTaskHd_FormPostRetensi").val(IdTaskHd_View).attr("readonly", "readonly");
    }
</script>

<!-- Approval Retensi -->
<script>
    function ApproveRetensi(no) {
        $("#PesanError_ApproveRetensi, #BtnReset_ApproveRetensi, #Loading_ApproveRetensi").hide();
        $("#ModalTitle_ApproveRetensi").html("Approval Retensi");
        $('#Form_ApproveRetensi').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormApproveRetensi").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_DefaultFormApproveRetensi").val(IdProjectDefault_View).attr("readonly", "readonly");


        var IdOpnameUpahHd_View = $("#IdOpnameUpahHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormApproveRetensi").val(IdOpnameUpahHd_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormApproveRetensi").val(CatatanHd_View).attr("readonly", "readonly");


        //for motif telegram
        var NmProjectDefault_View = $("#NmProjectDefault_View").val();
        $("#NmProjectDefault_FormApproveRetensi").val(NmProjectDefault_View).attr("readonly", "readonly");

        var TelegramNotif_View = $("#TelegramNotif_View").val();
        $("#TelegramNotif_FormApproveRetensi").val(TelegramNotif_View).attr("readonly", "readonly");

        var IdTaskHd_View = $("#IdTaskHd_View").val();
        $("#IdTaskHd_FormApproveRetensi").val(IdTaskHd_View).attr("readonly", "readonly");
    }
</script>