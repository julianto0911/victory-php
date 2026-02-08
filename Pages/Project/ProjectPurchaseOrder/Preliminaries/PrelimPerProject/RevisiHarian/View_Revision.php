<?php
//==== MENGAMBIL DATA DARI tr_prelim_1
$q1 = mysqli_query($koneksi, "SELECT
                                tr_prelim_1.StatusPrelim1 AS StatusPrelim1_Lama,
                                tr_prelim_1.FotoPrelim1 AS FotoPrelim1_Lama,
                                tr_prelim_1.IdPrelim1_Induk,
                                tr_prelim.TglDoc AS TglDoc_Lama,
                                tr_prelim_1.NmPenerima AS NmPenerima_Lama,
                                tr_prelim_1.AlasanDikembalikan,
                                tr_prelim_1.IdPrelimTgl AS IdPrelimTgl_Lama
                            FROM
                                tr_prelim_1,
                                tr_prelim
                            WHERE
                                tr_prelim_1.IdPrelim1 = '" . $IdPrelim1_Rev . "' AND
                                tr_prelim_1.IdProject = '" . $IdProject . "' AND
                                tr_prelim.IdPrelimTgl = tr_prelim.IdPrelimTgl
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusPrelim1_Lama = $data_q1['StatusPrelim1_Lama'];
$FotoPrelim1_Lama  = $data_q1['FotoPrelim1_Lama'];

$fileType2 = pathinfo($FotoPrelim1_Lama, PATHINFO_EXTENSION);

$IdPrelim1_Induk  = $data_q1['IdPrelim1_Induk'];

$TglDoc_Lama = $data_q1['TglDoc_Lama'];
$NmPenerima_Lama = $data_q1['NmPenerima_Lama'];
$AlasanDikembalikan = $data_q1['AlasanDikembalikan'];
$IdPrelimTgl_Lama = $data_q1['IdPrelimTgl_Lama'];

//mengambil file induk pengganti
$q3  = mysqli_query($koneksi, "SELECT
                                    tr_prelim_1.IdPrelim1 AS IdPrelim1_Pgt,
                                    tr_prelim_1.FotoPrelim1 AS FotoPrelim1_Pgt

                                FROM
                                    tr_prelim_1
                                WHERE
                                    tr_prelim_1.IdPrelim1_Induk = '" . $IdPrelim1_Rev . "' AND
                                    tr_prelim_1.StatusPrelim1 = 'n' AND
                                    IdProject = '" . $IdProject . "'
                                ");
$ada_FotoPgt = mysqli_num_rows($q3);
if ($ada_FotoPgt == 1) {
    $data_q3 = mysqli_fetch_assoc($q3);
    $IdPrelim1_Pgt = $data_q3['IdPrelim1_Pgt'];
    $FotoPrelim1_Pgt = $data_q3['FotoPrelim1_Pgt'];

    $fileType_Pgt = pathinfo($FotoPrelim1_Pgt, PATHINFO_EXTENSION);
}




if ($StatusPrelim1_Lama != 'x') {
    $a = ('detail_1=' . $IdProject);
    echo "<script>window.alert ('Status transaksi sudah berubah, Silahkan cek kembali'); document.location.href='media?page=c233&$a'; </script>";
} else {
    //===== JIKA STATUS MASIH X

?>
    <!-- header -->
    <div class="row">
        <div class="col-sm">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            ID : <?php echo $IdPrelim1_Rev; ?> <br>
                            Date : <?php echo datetoindo($TglDoc_Lama); ?>
                        </div>
                        <div class="col-sm-1">
                        </div>
                        <div class="col-sm">
                            Penerima : <?php echo $NmPenerima_Lama; ?> <br>
                            Alasan Tolak : <?php echo $AlasanDikembalikan; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <!-- OLD -->
        <div class="col-sm">
            <div class="card card-danger card-outline">
                <div class="card-body">

                    <!-- gambar lama -->
                    <div class="card" style="height: 500px;">
                        <div class="card-body">
                            <?php
                            if ($fileType2 == 'pdf' or $fileType2 == 'PDF') {
                            ?>
                                <embed type="application/pdf" src="UploadFile/Project/Preliminaries/NotaProyek/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1_Lama; ?>" class="col-sm" height="450px"></embed>
                            <?php
                            } else {
                            ?>
                                <img src="UploadFile/Project/Preliminaries/NotaProyek/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1_Lama; ?>" class="col-sm" height="450px">
                            <?php
                            }
                            ?>
                        </div>
                    </div>

                    <!-- description lama -->
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm">
                                    <br><br>
                                </div>
                            </div>

                            <table class="table table-sm table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Desc</th>
                                        <th class="text-right">Dpp</th>
                                        <th class="text-right">Ppn</th>
                                        <th class="text-right">Pph</th>
                                        <th class="text-right">Amount</th>
                                        <th class="text-center"><i class="fa-solid fa-forward"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                        tr_prelim_request_dt.IdPrelimReqDt,
                                                                        tr_prelim_request_dt.IdMsPrelim,
                                                                        ms_project_prelim.NmMsPrelim,
                                                                        tr_prelim_request_dt.NilaiDpp,
                                                                        tr_prelim_request_dt.IdPpn,
                                                                        tr_prelim_request_dt.IdPph,
                                                                        tr_prelim_request_dt.NilaiPpn,
                                                                        tr_prelim_request_dt.NilaiPph,
                                                                        tr_prelim_request_dt.JumlahKeluar,
                                                                        tr_prelim_request_dt.KetPrelimReq
                                                                    FROM
                                                                        tr_prelim_request_dt,
                                                                        ms_project_prelim
                                                                    WHERE
                                                                        tr_prelim_request_dt.IdPrelim1 = '" . $IdPrelim1_Rev . "' AND
                                                                        tr_prelim_request_dt.IdProject = '" . $IdProject . "' AND
                                                                        tr_prelim_request_dt.StatusPrelimReq = 'a' AND
                                                                        ms_project_prelim.IdMsPrelim = tr_prelim_request_dt.IdMsPrelim
                                                                    ");
                                    $NoUrutDetail = 1;
                                    $Gt_Dpp = 0;
                                    $Gt_Ppn = 0;
                                    $Gt_Pph = 0;
                                    $Gt_All = 0;

                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $IdPrelimReqDt = $data_q2['IdPrelimReqDt'];
                                        $IdMsPrelim = $data_q2['IdMsPrelim'];
                                        $NmMsPrelim  = $data_q2['NmMsPrelim'];
                                        $NilaiDpp   = $data_q2['NilaiDpp'];
                                        $JumlahKeluar = $data_q2['JumlahKeluar'];
                                        $KetPrelimReq  = $data_q2['KetPrelimReq'];

                                        //PPN
                                        $NilaiPpn = $data_q2['NilaiPpn'];




                                        $IdPpn   = $data_q2['IdPpn'];
                                        $qPpn = mysqli_query($koneksi, "SELECT
                                                                                    KetTax AS KetPpn,
                                                                                    NilaiTax AS PersenPpn
                                                                                FROM
                                                                                    ms_tax
                                                                                WHERE
                                                                                    ms_tax.IdTax = '" . $IdPpn . "'
                                                                                ");
                                        $data_qPpn = mysqli_fetch_array($qPpn);
                                        $KetPpn = $data_qPpn['KetPpn'];
                                        $PersenPpn = $data_qPpn['PersenPpn'];

                                        //PPH
                                        $NilaiPph = $data_q2['NilaiPph'];
                                        $IdPph   = $data_q2['IdPph'];
                                        $qPph = mysqli_query($koneksi, "SELECT
                                                                                        KetTax AS KetPph,
                                                                                        NilaiTax AS PersenPph
                                                                                    FROM
                                                                                        ms_tax
                                                                                    WHERE
                                                                                        ms_tax.IdTax = '" . $IdPph . "'
                                                                                    ");
                                        $data_qPph = mysqli_fetch_array($qPph);
                                        $KetPph = $data_qPph['KetPph'];
                                        $PersenPph = $data_qPph['PersenPph'];

                                        //grandtotal
                                        $Gt_Dpp = $Gt_Dpp  + $NilaiDpp;
                                        $Gt_Ppn = $Gt_Ppn + $NilaiPpn;
                                        $Gt_Pph = $Gt_Pph + $NilaiPph;
                                        $Gt_All = $Gt_All + $JumlahKeluar;


                                        //mengambil desc induk
                                        $q4 = mysqli_query($koneksi, "SELECT
                                                                        IdPrelimReqDt AS IdPrelimReqDt_Pgt
                                                                    FROM
                                                                        tr_prelim_request_dt
                                                                    WHERE
                                                                        IdPrelimReqDt_Induk = '" . $IdPrelimReqDt . "' AND
                                                                        IdProject = '" . $IdProject . "' AND
                                                                        StatusPrelimReq = 'n'
                                                                    ");

                                        $data_q4 = mysqli_fetch_assoc($q4);
                                        $IdPrelimReqDt_Pgt = $data_q4['IdPrelimReqDt_Pgt'];

                                        //echo 'IdPrelimReqDt_Pgt = ' . $IdPrelimReqDt_Pgt . '<br>';


                                    ?>


                                        <tr>
                                            <td><?php echo $IdPrelimReqDt; ?></td>
                                            <td>
                                                <?php echo $NmMsPrelim; ?><br>
                                                <quote class="text-muted"><?php echo $IdMsPrelim; ?></quote><br>
                                                <quote class="text-muted"><i><?php echo $KetPrelimReq; ?></i></quote>
                                            </td>
                                            <td class="text-right"><?php echo number_format($NilaiDpp, 0, ',', '.'); ?></td>
                                            <td class="text-right">
                                                <?php echo number_format($NilaiPpn, 0, ',', '.'); ?><br>
                                                <quote class="text-muted"><?php echo $KetPpn; ?></quote>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($NilaiPph, 0, ',', '.'); ?><br>
                                                <quote class="text-muted"><?php echo $KetPph; ?></quote>
                                            </td>
                                            <td class="text-right"><?php echo number_format($JumlahKeluar, 0, ',', '.'); ?></td>
                                            <td class="text-right">

                                                <div class="form-group">
                                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                        <?php
                                                        if ($IdPrelimReqDt_Pgt != '') {
                                                        ?>
                                                            <input type="checkbox" class="custom-control-input" id="SwitchPakaiDetail-<?php echo $NoUrutDetail; ?>" checked>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <input type="checkbox" class="custom-control-input" id="SwitchPakaiDetail-<?php echo $NoUrutDetail; ?>">
                                                        <?php
                                                        }
                                                        ?>
                                                        <label class="custom-control-label" for="SwitchPakaiDetail-<?php echo $NoUrutDetail; ?>"></label>

                                                    </div>
                                                </div>

                                                <span id="DetailSwitchPakaiDetail-<?php echo $NoUrutDetail; ?>"></span>
                                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='20px' width='40px' id="loaderIcon-DetailSwitchPakaiDetail-<?php echo $NoUrutDetail; ?>" style="display:none" />

                                            </td>
                                        </tr>

                                        <input type="number" id="IdPrelimReqDt_ViewRev-<?php echo $NoUrutDetail; ?>" value="<?php echo $IdPrelimReqDt; ?>" hidden readonly>
                                        <input type="number" id="IdProject_ViewRev-<?php echo $NoUrutDetail; ?>" value="<?php echo $IdProject; ?>" hidden readonly>
                                        <input type="number" id="IdPrelim1Lama_ViewRev-<?php echo $NoUrutDetail; ?>" value="<?php echo $IdPrelim1_Rev; ?>" hidden readonly>
                                        <input type="number" id="IdTaskHdIndukBawah_ViewRev" value="<?php echo $IdTaskHdInduk; ?>" hidden readonly>

                                        <!-- pakai detail -->
                                        <script type="text/javascript">
                                            $(document).ready(function() {
                                                $("#SwitchPakaiDetail-<?php echo $NoUrutDetail; ?>").on('change', function() {
                                                    if ($(this).is(':checked')) {
                                                        var NilaiValidasi = 1;
                                                        var a_IdPrelimReqDt = $('#IdPrelimReqDt_ViewRev-<?php echo $NoUrutDetail; ?>').val();
                                                        var a_IdProjectLama = $('#IdProject_ViewRev-<?php echo $NoUrutDetail; ?>').val();
                                                        var a_IdPrelim1Lama = $('#IdPrelim1Lama_ViewRev-<?php echo $NoUrutDetail; ?>').val();
                                                        var a_IdTaskHdIndukBawah = $('#IdTaskHdIndukBawah_ViewRev').val();

                                                    } else {
                                                        var NilaiValidasi = 0;
                                                        var a_IdPrelimReqDt = $('#IdPrelimReqDt_ViewRev-<?php echo $NoUrutDetail; ?>').val();
                                                        var a_IdProjectLama = $('#IdProject_ViewRev-<?php echo $NoUrutDetail; ?>').val();
                                                        var a_IdPrelim1Lama = $('#IdPrelim1Lama_ViewRev-<?php echo $NoUrutDetail; ?>').val();
                                                        var a_IdTaskHdIndukBawah = $('#IdTaskHdIndukBawah_ViewRev').val();
                                                    }

                                                    $("#loaderIcon-DetailSwitchPakaiDetail-<?php echo $NoUrutDetail; ?>").show();

                                                    $.ajax({
                                                        type: 'POST',
                                                        url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/RevisiHarian/Save_PakaiDetail.php',
                                                        data: 'NilaiValidasi=' + NilaiValidasi + '&a_IdPrelimReqDt=' + a_IdPrelimReqDt + '&a_IdProjectLama=' + a_IdProjectLama + '&a_IdPrelim1Lama=' + a_IdPrelim1Lama + '&a_IdTaskHdIndukBawah=' + a_IdTaskHdIndukBawah,
                                                        success: function(data) {

                                                            $("#DetailSwitchPakaiDetail-<?php echo $NoUrutDetail; ?>").html(data);
                                                            $("#loaderIcon-DetailSwitchPakaiDetail-<?php echo $NoUrutDetail; ?>").hide();
                                                        }
                                                    });
                                                });
                                            });
                                        </script>

                                    <?php
                                        $NoUrutDetail++;
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">GRAND TOTAL SEBELUM REVISI</th>
                                        <th class="text-right"><?php echo number_format($Gt_Dpp, 0, ',', '.'); ?></th>
                                        <th class="text-right"><?php echo number_format($Gt_Ppn, 0, ',', '.'); ?></th>
                                        <th class="text-right"><?php echo number_format($Gt_Pph, 0, ',', '.'); ?></th>
                                        <th class="text-right"><?php echo number_format($Gt_All, 0, ',', '.'); ?></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- TENGAH align-self-center -->
        <div class="col-sm-1">
            <div class="row text-center">
                <div class="col-sm-12 border border-warning bg-dark">
                    <br>
                    <label for="PakaiFotoLama">Pakai Foto Lama ?</label>
                    <br>
                    <div class="form-group">

                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                            <?php
                            if ($ada_FotoPgt == 1) {
                                echo '<input type="checkbox" class="custom-control-input" id="PakaiFotoLama" checked>';
                            } else {
                                echo '<input type="checkbox" class="custom-control-input" id="PakaiFotoLama">';
                            }
                            ?>

                            <label class="custom-control-label" for="PakaiFotoLama"></label>
                        </div>
                    </div>

                    <span id="DetailPakaiFotoLama"></span>
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPakaiFotoLama" style="display:none" />

                </div>
            </div>


        </div>

        <!-- NEW -->
        <div class="col-sm">
            <div class="card card-success card-outline">
                <div class="card-body">

                    <!-- gambar baru -->
                    <?php
                    if ($IdPrelim1_Pgt == '') {
                    ?>
                        <div class="card" style="height: 500px;">
                            <div class="card-body d-flex align-self-center">
                                <div class="row justify-content-center align-self-center">
                                    <a class="btn btn-app bg-success" data-toggle="modal" data-target="#Form_GantiFoto" onclick="GantiFoto();">
                                        <i class="fas fa-camera "></i> New Pic
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="card" style="height: 500px;">
                            <div class="card-body">
                                <?php
                                if ($fileType_Pgt == 'pdf' or $fileType_Pgt == 'PDF') {

                                ?>
                                    <embed type="application/pdf" src="UploadFile/Project/Preliminaries/NotaProyek/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1_Pgt; ?>" class="col-sm" height="450px"></embed>
                                <?php
                                } else {
                                ?>
                                    <img src="UploadFile/Project/Preliminaries/NotaProyek/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1_Pgt; ?>" class="col-sm" height="450px">
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    <?php
                    }
                    ?>

                    <!-- description BARU -->
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm">
                                    <a data-toggle="modal" data-target="#Form_AddNewDetail" onclick="AddNewDetail();" class="btn btn-success btn-xs">Add Detail</a>
                                </div>
                            </div>

                            <table class="table table-sm table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Desc</th>
                                        <th class="text-right">Dpp</th>
                                        <th class="text-right">Ppn</th>
                                        <th class="text-right">Pph</th>
                                        <th class="text-right">Amount</th>
                                        <th class="text-center"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    //mengambil data penggfanti
                                    $Gt_Dpp_Pgt = 0;
                                    $Gt_Ppn_Pgt = 0;
                                    $Gt_Pph_Pgt = 0;
                                    $Gt_All_Pgt = 0;
                                    $NoDetPgt = 1;

                                    $q15 = mysqli_query($koneksi, "SELECT
                                                                        tr_prelim_request_dt.IdPrelimReqDt AS IdPrelimReqDt_Pgt,
                                                                        tr_prelim_request_dt.IdMsPrelim AS IdMsPrelim_Pgt,
                                                                        tr_prelim_request_dt.KetPrelimReq AS KetPrelimReq_Pgt,
                                                                        tr_prelim_request_dt.NilaiDpp AS NilaiDpp_Pgt,
                                                                        ms_project_prelim.NmMsPrelim AS NmMsPrelim_Pgt,
                                                                        tr_prelim_request_dt.NilaiPpn AS NilaiPpn_Pgt,
                                                                        tr_prelim_request_dt.NilaiPph AS NilaiPph_Pgt,
                                                                        tr_prelim_request_dt.JumlahKeluar AS JumlahKeluar_Pgt,
                                                                        tr_prelim_request_dt.IdPpn AS IdPpn_Pgt,
                                                                        tr_prelim_request_dt.IdPph AS IdPph_Pgt
                                                                    FROM
                                                                        tr_prelim_request_dt,
                                                                        ms_project_prelim
                                                                    WHERE
                                                                        tr_prelim_request_dt.IdPrelim1 = '" . $IdPrelim1_Pgt . "' AND
                                                                        IdProject = '" . $IdProject . "' AND
                                                                        StatusPrelimReq = 'n' AND
                                                                        tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim
                                                                    ");
                                    while ($data_q15 = mysqli_fetch_assoc($q15)) {
                                        $IdPrelimReqDt_Pgt = $data_q15['IdPrelimReqDt_Pgt'];
                                        $IdMsPrelim_Pgt = $data_q15['IdMsPrelim_Pgt'];
                                        $NmMsPrelim_Pgt = $data_q15['NmMsPrelim_Pgt'];
                                        $KetPrelimReq_Pgt = $data_q15['KetPrelimReq_Pgt'];

                                        $NilaiDpp_Pgt = $data_q15['NilaiDpp_Pgt'];
                                        $NilaiPpn_Pgt = $data_q15['NilaiPpn_Pgt'];
                                        $NilaiPph_Pgt = $data_q15['NilaiPph_Pgt'];
                                        $JumlahKeluar_Pgt = $data_q15['JumlahKeluar_Pgt'];

                                        //PPN
                                        $IdPpn_Pgt   = $data_q15['IdPpn_Pgt'];
                                        $qPpn_Pgt = mysqli_query($koneksi, "SELECT
                                                                            KetTax AS KetPpn_Pgt,
                                                                            NilaiTax AS PersenPpn_Pgt
                                                                        FROM
                                                                            ms_tax
                                                                        WHERE
                                                                            ms_tax.IdTax = '" . $IdPpn_Pgt . "'
                                                                        ");
                                        $data_qPpn_Pgt = mysqli_fetch_array($qPpn_Pgt);
                                        $KetPpn_Pgt = $data_qPpn_Pgt['KetPpn_Pgt'];
                                        $PersenPpn_Pgt = $data_qPpn_Pgt['PersenPpn_Pgt'];

                                        //PPH
                                        $IdPph_Pgt = $data_q15['IdPph_Pgt'];
                                        $qPph_Pgt = mysqli_query($koneksi, "SELECT
                                                                                KetTax AS KetPph_Pgt,
                                                                                NilaiTax AS PersenPph_Pgt
                                                                            FROM
                                                                                ms_tax
                                                                            WHERE
                                                                                ms_tax.IdTax = '" . $IdPph_Pgt . "'
                                                                            ");
                                        $data_qPph_Pgt = mysqli_fetch_array($qPph_Pgt);
                                        $KetPph_Pgt = $data_qPph_Pgt['KetPph_Pgt'];
                                        $PersenPph_Pgt = $data_qPph_Pgt['PersenPph_Pgt'];

                                        //GT
                                        $Gt_All_Pgt = $Gt_All_Pgt + $JumlahKeluar_Pgt;
                                        $Gt_Dpp_Pgt = $Gt_Dpp_Pgt + $NilaiDpp_Pgt;
                                        $Gt_Ppn_Pgt = $Gt_Ppn_Pgt + $NilaiPpn_Pgt;
                                        $Gt_Pph_Pgt = $Gt_Pph_Pgt + $NilaiPph_Pgt;

                                    ?>
                                        <tr>
                                            <td><?php echo $IdPrelimReqDt_Pgt; ?></td>
                                            <td>
                                                <?php echo $NmMsPrelim_Pgt; ?><br>
                                                <quote class="text-muted"><?php echo $IdMsPrelim_Pgt; ?></quote><br>
                                                <quote class="text-muted"><?php echo $KetPrelimReq_Pgt; ?></quote>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($NilaiDpp_Pgt, 0, ',', '.'); ?>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($NilaiPpn_Pgt, 0, ',', '.'); ?><br>
                                                <quote class="text-muted"><?php echo $KetPpn_Pgt; ?></quote>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($NilaiPph_Pgt, 0, ',', '.'); ?><br>
                                                <quote class="text-muted"><?php echo $KetPph_Pgt; ?></quote>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($JumlahKeluar_Pgt, 0, ',', '.'); ?>
                                            </td>
                                            <td class="text-right">
                                                <a data-toggle="modal" data-target="#Form_DelNewDetail" onclick="DelNewDetail(<?php echo $NoDetPgt; ?>);" class="btn btn-danger btn-xs"><i class="fa-solid fa-trash"></i></a>
                                            </td>
                                        </tr>

                                        <input type="text" id="IdPrelimReqDt_Pgt_view-<?php echo $NoDetPgt; ?>" value="<?php echo $IdPrelimReqDt_Pgt; ?>" hidden readonly>
                                        <input type="text" id="NmMsPrelim_Pgt_view-<?php echo $NoDetPgt; ?>" value="<?php echo $NmMsPrelim_Pgt; ?>" hidden readonly>
                                        <input type="text" id="IdMsPrelim_Pgt_view-<?php echo $NoDetPgt; ?>" value="<?php echo $IdMsPrelim_Pgt; ?>" hidden readonly>
                                        <input type="text" id="IdPrelim1_Pgt1_view-<?php echo $NoDetPgt; ?>" value="<?php echo $IdPrelim1_Pgt; ?>" hidden readonly>

                                    <?php
                                        $NoDetPgt++;
                                    }
                                    ?>
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="2">GRAND TOTAL SETELAH REVISI</th>
                                        <th class="text-right"><?php echo number_format($Gt_Dpp_Pgt, 0, ',', '.'); ?></th>
                                        <th class="text-right"><?php echo number_format($Gt_Ppn_Pgt, 0, ',', '.'); ?></th>
                                        <th class="text-right"><?php echo number_format($Gt_Pph_Pgt, 0, ',', '.'); ?></th>
                                        <th class="text-right"><?php echo number_format($Gt_All_Pgt, 0, ',', '.'); ?></th>
                                        <th class="text-right"></th>
                                    </tr>
                                </tfoot>
                            </table>


                        </div>
                    </div>
                </div>
            </div>

        </div>

        <input type="number" id="IdPrelim1Lama_view" value="<?php echo $IdPrelim1_Rev; ?>" readonly hidden>
        <input type="number" id="IdProjectLama_view" value="<?php echo $IdProject; ?>" readonly hidden>
        <input type="text" id="FotoPrelim1Lama_view" value="<?php echo $FotoPrelim1_Lama; ?>" readonly hidden>
        <input type="number" id="IdTaskHdIndukLama_view" value="<?php echo $IdTaskHdInduk; ?>" readonly hidden>
        <input type="text" id="TglDocLama_view" value="<?php echo $TglDoc_Lama; ?>" readonly hidden>
        <input type="text" id="NmPenerima_view" value="<?php echo $NmPenerima_Lama; ?>" readonly hidden>
        <input type="number" id="IdPrelimTgl_view" value="<?php echo $IdPrelimTgl_Lama; ?>" readonly hidden>
        <input type="number" id="IdPrelim1_Pgt_view" value="<?php echo $IdPrelim1_Pgt; ?>" readonly hidden>
    </div>

    <div class="row">
        <div class="col-sm text-right">
            <?php
            if ($Gt_All == $Gt_All_Pgt) {
            ?>
                <form action="Pages\Project\ProjectPurchaseOrder\Preliminaries\PrelimPerProject\RevisiHarian\SaveSubmitRevisi.php" method="POST">
                    <input type="number" value="<?php echo $Gt_All; ?>" id="Gt_All_Lama" name="Gt_All_Lama" hidden readonly>
                    <input type="number" value="<?php echo $Gt_All_Pgt; ?>" id="Gt_All_Pgt" name="Gt_All_Pgt" hidden readonly>
                    <input type="number" value="<?php echo $IdPrelim1_Rev; ?>" name="IdPrelim1_Lama" hidden readonly>
                    <input type="number" value="<?php echo $IdPrelim1_Pgt; ?>" name="IdPrelim1_Pgt" hidden readonly>
                    <input type="number" value="<?php echo $IdProject; ?>" name="IdProject_submit" hidden readonly>

                    <input type="submit" value="Submit" class="btn btn-success btn-solid col-sm-2">
                </form>
            <?php
            } else {
                echo '<a class= "btn btn-success btn-xs disabled col-2">Sumbit</a>';
            }
            ?>
        </div>
    </div>

<?php

}


?>
<!-- Pakai foto lama -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#PakaiFotoLama").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var a_IdPrelim1Lama = $('#IdPrelim1Lama_view').val();
                var a_IdProjectLama = $('#IdProjectLama_view').val();
                var a_FotoPrelim1Lama = $('#FotoPrelim1Lama_view').val();
                var a_IdTaskHdIndukLama = $('#IdTaskHdIndukLama_view').val();
                var a_TglDocLama = $('#TglDocLama_view').val();
                var a_NmPenerima = $('#NmPenerima_view').val();
                var a_IdPrelimTgl = $('#IdPrelimTgl_view').val();




            } else {
                var NilaiValidasi = 0;
                var a_IdPrelim1Lama = $('#IdPrelim1Lama_view').val();
                var a_IdProjectLama = $('#IdProjectLama_view').val();
                var a_FotoPrelim1Lama = $('#FotoPrelim1Lama_view').val();
                var a_IdTaskHdIndukLama = $('#IdTaskHdIndukLama_view').val();
                var a_TglDocLama = $('#TglDocLama_view').val();
                var a_NmPenerima = $('#NmPenerima_view').val();
                var a_IdPrelimTgl = $('#IdPrelimTgl_view').val();
            }

            $("#loaderIcon-DetailPakaiFotoLama").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/RevisiHarian/Save_PakaiFotoLama.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&a_IdPrelim1Lama=' + a_IdPrelim1Lama + '&a_IdProjectLama=' + a_IdProjectLama + '&a_FotoPrelim1Lama=' + a_FotoPrelim1Lama + '&a_IdTaskHdIndukLama=' + a_IdTaskHdIndukLama + '&a_TglDocLama=' + a_TglDocLama + '&a_NmPenerima=' + a_NmPenerima + '&a_IdPrelimTgl=' + a_IdPrelimTgl,
                success: function(data) {

                    $("#DetailPakaiFotoLama").html(data);
                    $("#loaderIcon-DetailPakaiFotoLama").hide();
                }
            });
        });
    });
</script>

<!-- ganti foto baru -->
<script>
    function GantiFoto(id) {
        $("#PesanError_GantiFoto, #BtnReset_GantiFoto, #Loading_GantiFoto").hide();
        $("#ModalTitle_GantiFoto").html("Ganti Foto Bukti");
        $('#Form_GantiFoto').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectLama_view = $("#IdProjectLama_view").val();
        $("#IdProject_FormSubmitKalender").val(IdProjectLama_view).attr("readonly", "readonly");

        var IdTaskHdIndukLama_view = $("#IdTaskHdIndukLama_view").val();
        $("#IdTaskHdInduk_FormSubmitKalender").val(IdTaskHdIndukLama_view).attr("readonly", "readonly");

        var IdPrelim1Lama_view = $("#IdPrelim1Lama_view").val();
        $("#IdPrelim1Lama_FormSubmitKalender").val(IdPrelim1Lama_view).attr("readonly", "readonly");

        //content
        var IdPrelimTgl_view = $("#IdPrelimTgl_view").val();
        $("#IdPrelimTgl_FormSubmitKalender").val(IdPrelimTgl_view).attr("readonly", "readonly");

        var NmPenerima_view = $("#NmPenerima_view").val();
        $("#NmPenerima_FormSubmitKalender").val(NmPenerima_view).attr("readonly", "readonly");


    }
</script>

<!-- add new detail revision -->
<script>
    function AddNewDetail() {
        $("#PesanError_AddNewDetail, #BtnReset_AddNewDetail, #Loading_AddNewDetail").hide();
        $("#ModalTitle_AddNewDetail").html("Add New Detail For Revision");
        $('#Form_AddNewDetail').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectLama_view = $("#IdProjectLama_view").val();
        $("#IdProject_FormAddNewDetail").val(IdProjectLama_view).attr("readonly", "readonly");

        var IdTaskHdIndukLama_view = $("#IdTaskHdIndukLama_view").val();
        $("#IdTaskHdInduk_FormAddNewDetail").val(IdTaskHdIndukLama_view).attr("readonly", "readonly");

        var IdPrelim1Lama_view = $("#IdPrelim1Lama_view").val();
        $("#IdPrelim1Lama_FormAddNewDetail").val(IdPrelim1Lama_view).attr("readonly", "readonly");

        //contnet
        var NmProjectRev_View = $("#NmProjectRev_View").val();
        $("#NmProjectRev_FormAddNewDetail").val(NmProjectRev_View).attr("readonly", "readonly");

        var IdPrelim1_Pgt_view = $("#IdPrelim1_Pgt_view").val();
        $("#IdPrelim1_Pgt_FormAddNewDetail").val(IdPrelim1_Pgt_view).attr("readonly", "readonly");

    }
</script>

<!-- delete new detail -->
<script>
    function DelNewDetail(id) {
        $("#PesanError_DelNewDetail, #BtnReset_DelNewDetail, #Loading_DelNewDetail").hide();
        $("#ModalTitle_DelNewDetail").html("Delete detail");
        $('#Form_DelNewDetail').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectLama_view = $("#IdProjectLama_view").val();
        $("#IdProject_FormDelNewDetail").val(IdProjectLama_view).attr("readonly", "readonly");

        var IdTaskHdIndukLama_view = $("#IdTaskHdIndukLama_view").val();
        $("#IdTaskHdInduk_FormDelNewDetail").val(IdTaskHdIndukLama_view).attr("readonly", "readonly");

        var IdPrelim1Lama_view = $("#IdPrelim1Lama_view").val();
        $("#IdPrelim1Lama_FormDelNewDetail").val(IdPrelim1Lama_view).attr("readonly", "readonly");

        //content
        var IdPrelimReqDt_Pgt_view = $("#IdPrelimReqDt_Pgt_view-" + id).val();
        $("#IdPrelimReqDtPgt_FormDelNewDetail").val(IdPrelimReqDt_Pgt_view).attr("readonly", "readonly");

        var NmMsPrelim_Pgt_view = $("#NmMsPrelim_Pgt_view-" + id).val();
        $("#NmMsPrelim_Pgt_FormDelNewDetail").val(NmMsPrelim_Pgt_view).attr("readonly", "readonly");

        var IdMsPrelim_Pgt_view = $("#IdMsPrelim_Pgt_view-" + id).val();
        $("#IdMsPrelim_Pgt_FormDelNewDetail").val(IdMsPrelim_Pgt_view).attr("readonly", "readonly");

        var IdPrelim1_Pgt1_view = $("#IdPrelim1_Pgt1_view-" + id).val();
        $("#IdPrelim1_Pgt1_FormDelNewDetail").val(IdPrelim1_Pgt1_view).attr("readonly", "readonly");

    }
</script>