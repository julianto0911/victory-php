<div class="card card-primary">
    <div class="card-header border-0">
        <div class="d-flex justify-content-between">
            <h3 class="card-title text-sm">Opname Upah</h3>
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
    </div>
    <div class="card-body">
        <?php
        if (in_array('82_y', $ValidasiAccess)) {
            //MENGAMBIL DATA DARI tr_opname_upah_hd
            $q100 = mysqli_query($koneksi, "SELECT
                                                    IdOpnameUpahHd
                                                FROM
                                                    tr_opname_upah_hd
                                                WHERE
                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                ");

            $ada_q100 = mysqli_num_rows($q100);

            if ($ada_q100 == 0) {
        ?>
                <div class="row">
                    <div class="col-sm">
                        <i class="fa-solid fa-circle-info"></i> Belum ada data opname yang tersedia untuk SPK ini.
                    </div>
                </div>
            <?php
            } else {
            ?>
                <div class='row'>
                    <div class="col-sm">
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Document</th>
                                    <th>Opname Date</th>
                                    <th>Periode</th>
                                    <th class="text-right">Progress</th>
                                    <th class="text-right">DPP Opname</th>
                                    <th class="text-center">COP</th>
                                    <th class="text-right">Credit Note</th>
                                    <th class="text-center">Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $Gt_DppTotalOpname = 0;
                                $Gt_TotalPotongCn = 0;

                                $NoOpname = 1;
                                $q1 = mysqli_query($koneksi, "SELECT
                                                                            tr_opname_upah_hd.IdOpnameUpahHd,
                                                                            tr_opname_upah_hd.TglDoc,
                                                                            tr_opname_upah_hd.TglMulaiOpname,
                                                                            tr_opname_upah_hd.TglSelesaiOpname,
                                                                            tr_opname_upah_hd.TotalOpname AS DppTotalOpname,
                                                                            tr_opname_upah_hd.TotalPotongCn,
                                                                            tr_opname_upah_hd.StatusOpnameUpahHd,
                                                                            tr_opname_upah_hd.CatatanHd,
                                                                            tr_opname_upah_hd.JumlahTukang
                                                                        FROM
                                                                            tr_opname_upah_hd
                                                                        WHERE
                                                                            tr_opname_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                            tr_opname_upah_hd.StatusOpnameUpahHd in('b','c','z')


                                            
                                            
                                            
                                                                        ");
                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                    $IdOpnameUpahHd = $data_q1['IdOpnameUpahHd'];
                                    $TglDoc = $data_q1['TglDoc'];
                                    $TglMulaiOpname = $data_q1['TglMulaiOpname'];
                                    $TglSelesaiOpname = $data_q1['TglSelesaiOpname'];
                                    $TotalPotongCn  = $data_q1['TotalPotongCn'];
                                    $CatatanHd  = $data_q1['CatatanHd'];
                                    $JumlahTukang = $data_q1['JumlahTukang'];

                                    $DppTotalOpname = $data_q1['DppTotalOpname'];

                                    if ($CatatanHd == 'retensi') {
                                        $ProgressOpname = 0;
                                        $DppRetensi = $DppTotalOpname;
                                    } else {
                                        $ProgressOpname = ($DppTotalOpname / $DppSpk) * 100;
                                        $DppRetensi = 0;
                                    }





                                    $StatusOpnameUpahHd = $data_q1['StatusOpnameUpahHd'];
                                    if ($StatusOpnameUpahHd == 'b') {
                                        $StatusOpnameUpahHd_Kata = '<i class="fa-solid fa-lock-open text-warning"></i> Wait For Approval';
                                    } else if ($StatusOpnameUpahHd == 'c') {
                                        $StatusOpnameUpahHd_Kata = '<i class="fa-solid fa-lock text-danger"></i> Approved';
                                    } else if ($StatusOpnameUpahHd == 'z') {
                                        $StatusOpnameUpahHd_Kata = '<i class="fa-solid fa-lock text-purple"></i> Closed';
                                    }


                                    $Gt_DppTotalOpname = $Gt_DppTotalOpname + $DppTotalOpname - $DppRetensi;
                                    $Gt_TotalPotongCn = $Gt_TotalPotongCn + $TotalPotongCn;


                                    $q22 = mysqli_query($koneksi, "SELECT
                                                                        IdOpnameUpahHd
                                                                    from
                                                                        tr_upah_cop
                                                                    where
                                                                        IdOpnameUpahHd = '$IdOpnameUpahHd' and
                                                                        IdSpkUpahHd = '$IdSpkUpahHd' 
                                                                ");
                                    $AdaCop = mysqli_num_rows($q22);


                                ?>
                                    <tr>
                                        <td><?php echo $NoOpname; ?></td>
                                        <td>
                                            <?php

                                            echo $IdOpnameUpahHd;
                                            ?>
                                            <br>
                                            <?php
                                            //mengambil doc dari tr_transaksi_upload
                                            $q2 = mysqli_query($koneksi, "SELECT
                                                                            NmFile,
                                                                            FileLokasi
                                                                        FROM
                                                                            tr_transaksi_upload
                                                                        WHERE
                                                                            DocNumber = '" . $IdOpnameUpahHd . "' AND
                                                                            TypeTransaksi = 'SPU'
                                                                        ");

                                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                                $FileName = $data_q2['NmFile'];
                                                $FileLokasi = $data_q2['FileLokasi'];

                                                //echo '$FileName = '.$FileName;

                                            ?>
                                                <a href="<?php echo $FileLokasi . '/' . $FileName; ?>" target="_blank"><i class="fa-solid fa-download"></i></a>
                                            <?php

                                            }
                                            ?>

                                        </td>
                                        <td>
                                            <?php
                                            if ($CatatanHd == 'retensi') {
                                                echo '<i class="text-warning">RETENSI</i><br>';
                                            }
                                            echo datetoindo($TglDoc); ?>
                                        </td>
                                        <td><?php echo datetoindo($TglMulaiOpname) . ' - ' . datetoindo($TglSelesaiOpname); ?></td>
                                        <td class="text-right"><?php echo number_format($ProgressOpname, 2, ',', '.'); ?> %</td>
                                        <td class="text-right"><?php echo number_format($DppTotalOpname, 2, ',', '.'); ?></td>
                                        <td class="text-center">
                                            <?php
                                            if ($CatatanHd == 'retensi') {
                                                echo '<i class="fa-regular fa-square-check text-success"></i>';
                                            }
                                            else {
                                                if ($AdaCop == 1) {
                                                    echo '<i class="fa-regular fa-square-check text-success"></i>';
                                                } else {
                                                    echo '<i class="fa-regular fa-rectangle-xmark text-danger"></i>';
                                                }
                                            }
                                            ?>
                                        </td>

                                        <td class="text-right"><?php echo number_format($TotalPotongCn, 2, ',', '.'); ?></td>
                                        <td class="text-center"><?php echo $StatusOpnameUpahHd_Kata; ?></td>
                                        <td>
                                            <?php
                                            if ($CatatanHd == 'retensi') {
                                                $TipeReport = 'retensi';
                                            } else {
                                                $TipeReport = 'progress';
                                            }
                                            ?>
                                            <a class='btn btn-secondary btn-xs' href="media?page=c266&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=' . $IdOpnameUpahHd . '&detail_4=2&detail_5=ho&detail_6=' . $TipeReport); ?>" target="_blank">Report</a>
                                        </td>
                                    </tr>

                                    <input type="text" id="IdOpnameUpahHd_View-<?php echo $NoOpname; ?>" value="<?php echo $IdOpnameUpahHd; ?>" readonly hidden>
                                    <input type="text" id="TglMulaiOpname_View-<?php echo $NoOpname; ?>" value="<?php echo DatePendek($TglMulaiOpname); ?>" readonly hidden>
                                    <input type="text" id="TglSelesaiOpname_View-<?php echo $NoOpname; ?>" value="<?php echo DatePendek($TglSelesaiOpname); ?>" readonly hidden>
                                    <input type="text" id="CatatanHd_View-<?php echo $NoOpname; ?>" value="<?php echo $CatatanHd; ?>" readonly hidden>
                                    <input type="text" id="JumlahTukang_View-<?php echo $NoOpname; ?>" value="<?php echo $JumlahTukang; ?>" readonly hidden>

                                <?php
                                    $NoOpname++;
                                }

                                $Gt_ProgressOpname = ((($Gt_DppTotalOpname / $DppSpk) * 100));


                                ?>
                                <input type="text" id="IdProjectDefault_View" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                                <input type="text" id="IdSpkUpahHd_DefaultView" value="<?php echo $IdSpkUpahHd; ?>" readonly hidden>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4">
                                        RESUME OPNAME
                                    </th>
                                    <th class="text-right"><?php echo number_format($Gt_ProgressOpname, 2, ',', '.'); ?> %</th>
                                    <th class="text-right"><?php echo number_format($Gt_DppTotalOpname, 2, ',', '.'); ?></th>
                                    <th></th>
                                    <th class="text-right"><?php echo number_format($Gt_TotalPotongCn, 2, ',', '.'); ?></th>
                                    <th colspan="2"></th>
                                </tr>
                            </tfoot>

                        </table>

                    </div>
                </div>
        <?php
            }
        } else {
            echo 'Sorry, You do not have access to view this menu';
        }
        ?>
    </div>
</div>

<!-- approve opname -->
<script>
    function ApproveOpname(NoOpname) {
        $("#PesanError_ApproveOpname, #BtnReset_ApproveOpname, #Loading_ApproveOpname, #DetailCreditNoteApprovalDiv, #LihatFotoPost-Div, #DetailPekerjaanPost-Id").hide();
        $("#ModalTitle_ApproveOpname").html("Approval Opname");

        var IdSpkUpahHd_DefaultView = $("#IdSpkUpahHd_DefaultView").val(); //default
        $("#IdSpkUpahHd_DefaultFormApprove").val(IdSpkUpahHd_DefaultView).attr("readonly", "readonly");

        var IdProjectDefault_View = $("#IdProjectDefault_View").val(); //default
        $("#IdProjectDefault_DefaultFormApprove").val(IdProjectDefault_View).attr("readonly", "readonly");


        var IdOpnameUpahHd_View = $("#IdOpnameUpahHd_View-" + NoOpname).val();
        $("#IdOpnameUpahHd_FormApprove").val(IdOpnameUpahHd_View).attr("readonly", "readonly");

        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + NoOpname).val();
        $("#TglMulaiOpname_FormApprove").val(TglMulaiOpname_View).attr("readonly", "readonly");

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + NoOpname).val();
        $("#TglSelesaiOpname_FormApprove").val(TglSelesaiOpname_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + NoOpname).val();
        $("#CatatanHd_FormApprove").val(CatatanHd_View).attr("readonly", "readonly");

        var JumlahTukang_View = $("#JumlahTukang_View-" + NoOpname).val();
        $("#JumlahTukang_FormApprove").val(JumlahTukang_View).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormApprove").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormApprove").val(IdTaskHd_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormApprove").val(NmProject_view).attr("readonly", "readonly");

        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormApprove").val(TelegramNotif_view).attr("readonly", "readonly");



    }
</script>