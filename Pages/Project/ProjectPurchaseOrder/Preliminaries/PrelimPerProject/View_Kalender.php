<div class="card card-info card-outline">
    <div class="card-header">
        <h3 class="card-title">
            DAILY TRANSACTION LIST 每日交易清单
        </h3>

        <div class="card-tools">
            <?php
            $q1Cek = mysqli_query($koneksi, "SELECT
                                                    IdPrelimTgl,
                                                    TglDoc,
                                                    StatusTrPrelim,
                                                    TotalRupiahPengajuan,
                                                    IdTaskHd AS IdTaskHdDetailKalender
                                                FROM
                                                    tr_prelim
                                                WHERE
                                                    IdProject = '" . $IdProject . "'  AND
                                                    StatusTrPrelim not in ('h','w') 
                                            ");

            $AdaQ1Cek = mysqli_num_rows($q1Cek);
            if ($AdaQ1Cek > 0) {
                echo ' <span class="badge badge-info text-sm">' . $AdaQ1Cek . '</span> ';
            }
            ?>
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
        if (!in_array('96_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-slash"></i> You dont have access to view this data !';
        } else {
            /*
            3 bulan
            $q1 = mysqli_query($koneksi, "SELECT
                                                IdPrelimTgl,
                                                TglDoc,
                                                StatusTrPrelim,
                                                TotalRupiahPengajuan,
                                                IdTaskHd AS IdTaskHdDetailKalender
                                            FROM
                                                tr_prelim
                                            WHERE
                                                IdProject = '" . $IdProject . "' AND
                                                StatusTrPrelim not in ('w') AND
                                                TglDoc >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
                                        ");
            */
           $q1 = mysqli_query($koneksi, "
                                            SELECT
                                                IdPrelimTgl,
                                                TglDoc,
                                                StatusTrPrelim,
                                                TotalRupiahPengajuan,
                                                IdTaskHd AS IdTaskHdDetailKalender
                                            FROM
                                                tr_prelim
                                            WHERE
                                                IdProject = '" . $IdProject . "'
                                                AND (
                                                    StatusTrPrelim NOT IN ('w', 'h')
                                                    OR (
                                                        StatusTrPrelim IN ('w', 'h')
                                                        AND TglDoc >= DATE_SUB(CURDATE(), INTERVAL 2 MONTH)
                                                    )
                                                )
                                        ");

                                        
            $ada_q1 = mysqli_num_rows($q1);
           

            if ($ada_q1 == 0) {
        ?>
                <div class="row">
                    <div class="col-sm">
                        <i class="fa-solid fa-circle-info"></i> No Data Recorded
                    </div>
                </div>
            <?php
            } else {
            ?>
                <div class="row">
                    <div class="col-sm">
                        <table id='DailyListTable' class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">ID</th>
                                    <th style="width: 5%;">Task</th>
                                    <th style="width: 10%;">Date</th>
                                    <th class="text-right" style="width: 15%;">Total Transaction </th>
                                    <th class="text-right" style="width: 15%;">Total On Submit </th>
                                    <th class="text-right">Total Need Revision </th>
                                    <th style="width: 20%;">Status</th>
                                    <th class="text-center" style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoKalender = 1;
                                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                    $TglDoc = $data_q1['TglDoc'];
                                    $StatusTrPrelim = $data_q1['StatusTrPrelim'];
                                    $IdPrelimTgl = $data_q1['IdPrelimTgl'];

                                    $TotalRupiahPengajuan = $data_q1['TotalRupiahPengajuan'];
                                    $IdTaskHdDetailKalender = $data_q1['IdTaskHdDetailKalender'];

                                    //echo '<br>';
                                    //echo 'TotalRupiahPengajuan= ' . $TotalRupiahPengajuan . '<br>';
                                    //echo '<br>';

                                    //=== MENGAMBIL JUMLAH KELUAR
                                    $q101 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_prelim_request_dt.JumlahKeluar) AS JumlahKasOnHold_Kalender
                                                                    FROM
                                                                        tr_prelim_request_dt,
                                                                        tr_prelim,
                                                                        tr_prelim_1
                                                                    WHERE
                                                                        tr_prelim_request_dt.Idproject = '" . $IdProject . "' AND
                                                                        tr_prelim_request_dt.KdMsCoaProjectHd = 1 AND
                                                                        tr_prelim_request_dt.SumberDana = 'kas' AND
                                                                        tr_prelim_request_dt.StatusPrelimReq in ('a') AND
                                                                        tr_prelim.IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                        tr_prelim.IdPrelimTgl = tr_prelim_1.IdPrelimTgl AND
                                                                        tr_prelim_1.IdPrelim1 = tr_prelim_request_dt.IdPrelim1

                                                                    ");
                                    $data_q101 = mysqli_fetch_array($q101);
                                    $JumlahKasOnHold_Kalender = $data_q101['JumlahKasOnHold_Kalender'];

                                    //echo 'JumlahKasOnHold_Kalender= ' . $JumlahKasOnHold_Kalender . '<br>';
                                    //echo '<br>';

                                    //mengambil jumbah yang direvisi
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                    SUM(tr_prelim_request_dt.JumlahKeluar) AS JumlahKasOnRevision_Kalender
                                                                    FROM
                                                                    tr_prelim_request_dt,
                                                                    tr_prelim_1,
                                                                    tr_prelim
                                                                    WHERE
                                                                    tr_prelim_request_dt.Idproject = '" . $IdProject . "' AND
                                                                    tr_prelim_request_dt.KdMsCoaProjectHd = 1 AND
                                                                    tr_prelim_request_dt.SumberDana = 'kas' AND
                                                                    tr_prelim_request_dt.StatusPrelimReq in ('a') AND
                                                                    tr_prelim_1.IdPrelim1 = tr_prelim_request_dt.IdPrelim1 AND
                                                                    tr_prelim_1.StatusPrelim1 = 'x'  AND
                                                                    tr_prelim.IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                    tr_prelim.IdPrelimTgl = tr_prelim_1.IdPrelimTgl AND
                                                                    tr_prelim_1.IdPrelim1 = tr_prelim_request_dt.IdPrelim1
                                                                ");

                                    $data_q2 = mysqli_fetch_array($q2);
                                    $JumlahKasOnRevision_Kalender = $data_q2['JumlahKasOnRevision_Kalender'];

                                    //echo 'TglTerakhir = ' . $TglTerakhir . '<br>';
                                    //echo 'TglDoc = ' . $TglDoc . '<br>';

                                    if ($TglDoc <= $TglTerakhir) {
                                        //EXPIRED
                                        if ($StatusTrPrelim == 'f') {
                                            $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-success"></i>      Menunggu Reimburse';
                                        } else if ($StatusTrPrelim == 'g') {
                                            $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-warning"></i>       Dalam proses reimburse';
                                        } else {
                                            $StatusTrPrelim_Kata = '<i class="fa-solid fa-ban text-danger"></i> Expired';
                                        }
                                    } else {


                                        if ($StatusTrPrelim == 'a') {
                                            $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                        } else if ($StatusTrPrelim == 'b') {
                                            $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-success"></i> Menunggu Approval PM';
                                        } else if ($StatusTrPrelim == 'c') {
                                            $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock-open text-success"></i>  Menunggu Approval OD';
                                        } else if ($StatusTrPrelim == 'd') {
                                            if ($JumlahKasOnRevision_Kalender == 0) {
                                                $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock-open text-warning"></i>   Menunggu Validasi Finance';
                                            } else {
                                                $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock-open text-warning"></i>    Menunggu Revisi Bukti';
                                            }
                                        } else if ($StatusTrPrelim == 'e') {
                                            $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-warning"></i>     Menunggu Posting Finance Mgr';
                                        } else if ($StatusTrPrelim == 'f') {
                                            $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-success"></i>      Menunggu Reimburse';
                                        } else if ($StatusTrPrelim == 'g') {
                                            $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-warning"></i>       Dalam proses reimburse';
                                        }
                                        else if ($StatusTrPrelim == 'v') {
                                            $StatusTrPrelim_Kata = '<i class="fa-solid fa-ban text-danger"></i>        Void';
                                        }
                                    }

                                    if ($StatusTrPrelim == 'h') {
                                        $StatusTrPrelim_Kata = '<i class="fa-solid fa-lock text-danger"></i>        Completed';
                                    }

                                    //echo 'TglDoc = ' . $TglDoc . '<br>';
                                    //echo 'TglTerakhir = ' . $TglTerakhir . '<br>';

                                ?>
                                    <tr>
                                        <td>
                                            <?php echo $IdPrelimTgl; ?>
                                        </td>
                                        <td>

                                            <?php
                                            echo $IdTaskHdDetailKalender;

                                            if ($IdTaskHd == $IdTaskHdDetailKalender and $IdTaskHd != 0) {
                                                echo ' <i class="fa-solid fa-bell text-warning fa-beat"></i> ';
                                            }

                                            ?>
                                        </td>
                                        <td>
                                            <quote hidden><?php echo $TglDoc; ?></quote>
                                            <?php echo datetoindo($TglDoc); ?>
                                        </td>
                                        <td class="text-right"><?php echo number_format($JumlahKasOnHold_Kalender, 2, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($TotalRupiahPengajuan, 2, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($JumlahKasOnRevision_Kalender, 2, ',', '.'); ?></td>
                                        <td class=""><?php echo $StatusTrPrelim_Kata; ?></td>
                                        <td class="text-center">
                                            <div class="row">

                                                <a href="media?page=c234&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $TglDoc . '&detail_3=' . $IdPrelimTgl . '&detail_4=' . $IdTaskHd . '&detail_5=' . $IdTaskHdDetailKalender); ?>" class="btn btn-info btn-xs col-sm" target="_new">Detail</a>
                                                <?php

                                                if ($StatusTrPrelim == 'a') {
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_DelKalender" onclick="DelKalender(<?php echo $NoKalender; ?>);" class="btn btn-danger btn-xs col-sm">Del</a>
                                                    <?php
                                                    if (in_array('96_y', $ValidasiInput) and $JumlahKasOnHold_Kalender > 0 and $TglDoc > $TglTerakhir) {
                                                    ?>
                                                        <a data-toggle="modal" data-target="#Form_SubmitKalender" onclick="SubmitKalender(<?php echo $NoKalender; ?>);" class="btn btn-success btn-xs col-sm">Submit</a>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <button class="btn btn-success btn-xs col-sm disabled">Submit</button>
                                                    <?php
                                                    }
                                                } else if ($StatusTrPrelim == 'b' or $StatusTrPrelim == 'c') {
                                                    if ((in_array('96_y', $ValidasiPost) and $TglDoc > $TglTerakhir) or (in_array('96_y', $ValidasiApprove) and $TglDoc > $TglTerakhir)) {
                                                    ?>
                                                        <a href="media?page=c234&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $TglDoc . '&detail_3=' . $IdPrelimTgl . '&detail_4=' . $IdTaskHd . '&detail_5=' . $IdTaskHdDetailKalender); ?>" class="btn btn-success btn-xs col-sm" target="_new">Response</a>
                                                    <?php
                                                    }
                                                } else if ($StatusTrPrelim == 'd') {
                                                    if (in_array('98_y', $ValidasiInput) and $TglDoc > $TglTerakhir) {
                                                    ?>
                                                        <a href="media?page=c234&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $TglDoc . '&detail_3=' . $IdPrelimTgl . '&detail_4=' . $IdTaskHd . '&detail_5=' . $IdTaskHdDetailKalender); ?>" class="btn btn-warning btn-xs col-sm" target="_new"> Validate</a>
                                                    <?php
                                                    }
                                                } else if ($StatusTrPrelim == 'e' and in_array('98_y', $ValidasiPost) and $TglDoc > $TglTerakhir) {
                                                    ?>
                                                    <a href="media?page=c234&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $TglDoc . '&detail_3=' . $IdPrelimTgl . '&detail_4=' . $IdTaskHd . '&detail_5=' . $IdTaskHdDetailKalender); ?>" class="btn btn-warning btn-xs col-sm" target="_new"> Post Validate</a>
                                                <?php
                                                }
                                                ?>

                                                <?php
                                                //voucher 
                                                if ($StatusTrPrelim == 'f' or $StatusTrPrelim == 'g' or $StatusTrPrelim == 'h') {
                                                    //
                                                    $q23 = mysqli_query($koneksi, "SELECT
                                                                                        IdVoucherHd
                                                                                    FROM
                                                                                        tr_finance_invtagihan
                                                                                    WHERE
                                                                                        IdTransaksi  = 'IdPrelimTgl/" . $IdPrelimTgl . "' AND
                                                                                        StatusFinInvTag != 'v'
                                                                                ");
                                                    $data_q23 = mysqli_fetch_assoc($q23);
                                                    $IdVoucherHd = $data_q23['IdVoucherHd'];

                                                    //echo 'IdVoucherHd = ' . $IdVoucherHd;
                                                    //echo 'IdPrelimTgl = ' . $IdPrelimTgl;


                                                    $a1 = ('detail_1=' . $IdVoucherHd . '&detail_2=3');
                                                ?>
                                                    <a class='btn btn-secondary btn-xs col-sm' href="Pages/Finance/Report/PrintVoucher.php?<?php echo $a1; ?>" target="_new">Voucher</a>
                                                <?php
                                                }

                                                ?>

                                            </div>
                                        </td>
                                    </tr>

                                    <input type="text" value="<?php echo $TglDoc; ?>" id="TglDoc_ViewKalender-<?php echo $NoKalender; ?>" hidden readonly>
                                    <input type="text" value="<?php echo datetoindo($TglDoc); ?>" id="TglDocTampil_ViewKalender-<?php echo $NoKalender; ?>" hidden readonly>
                                    <input type="number" value="<?php echo $IdPrelimTgl; ?>" id="IdPrelimTgl_ViewKalender-<?php echo $NoKalender; ?>" hidden readonly>



                                <?php
                                    $NoKalender++;
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>
                </div>
        <?php
            }
        }
        ?>
    </div>
</div>

<!-- table dailtlist properties -->
<script>
    $(function() {
        $('#DailyListTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
            "order": [
                [6, "desc"]
            ],
        });
    });
</script>

<!-- submit harian -->
<script>
    function SubmitKalender(id) {
        $("#PesanError_SubmitKalender, #BtnReset_SubmitKalender, #Loading_SubmitKalender").hide();
        $("#ModalTitle_SubmitKalender").html("Submit data");
        $('#Form_SubmitKalender').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProject_FormSubmitKalender").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormSubmitKalender").val(IdTaskHdInduk_view).attr("readonly", "readonly");

        //content
        var IdPrelimTgl_ViewKalender = $("#IdPrelimTgl_ViewKalender-" + id).val();
        $("#IdPrelimTgl_FormSubmitKalender").val(IdPrelimTgl_ViewKalender).attr("readonly", "readonly");

        var TglDoc_ViewKalender = $("#TglDoc_ViewKalender-" + id).val();
        $("#TglDoc_FormSubmitKalender").val(TglDoc_ViewKalender).attr("readonly", "readonly");

        var TglDocTampil_ViewKalender = $("#TglDocTampil_ViewKalender-" + id).val();
        $("#TglDocTampil_FormSubmitKalender").val(TglDocTampil_ViewKalender).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormSubmitKalender").val(NmProject_view).attr("readonly", "readonly");

    }
</script>

<!-- del harian calender -->
<script>
    function DelKalender(id) {
        $("#PesanError_DelKalender, #BtnReset_DelKalender, #Loading_DelKalender").hide();
        $("#ModalTitle_DelKalender").html("Delete All Daily Data");
        $('#Form_DelKalender').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProject_FormDelKalender").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormDelKalender").val(IdTaskHdInduk_view).attr("readonly", "readonly");

        //content
        var IdPrelimTgl_ViewKalender = $("#IdPrelimTgl_ViewKalender-" + id).val();
        $("#IdPrelimTgl_FormDelKalender").val(IdPrelimTgl_ViewKalender).attr("readonly", "readonly");

        var TglDoc_ViewKalender = $("#TglDoc_ViewKalender-" + id).val();
        $("#TglDoc_FormDelKalender").val(TglDoc_ViewKalender).attr("readonly", "readonly");

        var TglDocTampil_ViewKalender = $("#TglDocTampil_ViewKalender-" + id).val();
        $("#TglDocTampil_FormDelKalender").val(TglDocTampil_ViewKalender).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormDelKalender").val(NmProject_view).attr("readonly", "readonly");

    }
</script>