<?php

use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Round;

if (!in_array('74_y', $ValidasiAccess)) {
    session_destroy();
    echo ("<script>window.location = 'logout';</script>");
    exit();
} else {
    //
    include('Function/Terbilang.php');

    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    //echo 'var4 = '.$var4.'<br>';

    //memotong REQUEST_URI belakang
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    //echo 'var2 = '.$var2.'<br>';

    //menggabungkan url
    $var5 = $var4 . $var2;
    //echo 'var5 = '.$var5.'<br>';	

    //untuk mendecode url yang di enrypsi
    $IdProjectDefault = $_GET['detail_1'];
    $IdSpkUpahHd = $_GET['detail_2'];
    $IdOpnameUpahHd = $_GET['detail_3'];
    $TabWindow = $var6['detail_4'];
    $AsalBack = $var6['detail_5'];
    $TipeReport = $var6['detail_6'];

    //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    //echo 'IdSpkUpahHd = '.$IdSpkUpahHd.'<br>';
    //echo 'IdOpnameUpahHd = '.$IdOpnameUpahHd.'<br>';
    //echo 'TabWindow = '.$TabWindow.'<br>';
    //echo 'TipeReport = ' . $TipeReport . '<br>';

    $q1 = mysqli_query($koneksi, "SELECT NmProject FROM tr_project WHERE IdProject = '" . $IdProjectDefault . "'");
    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];

    //mengambil data header
    $q2 = mysqli_query($koneksi, "SELECT
                                        tr_opname_upah_hd.TglMulaiOpname,
                                        tr_opname_upah_hd.TglSelesaiOpname,
                                        ms_mandor.NmMandor,
                                        tr_spk_upah_hd.NmPekerjaan,
                                        tr_project.NmProject,
                                        tr_opname_upah_hd.InputBy,
                                        tr_opname_upah_hd.PostBy,
                                        tr_opname_upah_hd.ApproveBy,
                                        tr_opname_upah_hd.ApproveDate,
                                        tr_opname_upah_hd.TglDoc,
                                        tr_spk_upah_hd.TglMulai AS TglMulai_Project,
                                        tr_spk_upah_hd.TglSelesai AS TglSelesai_Project,
                                        ms_mandor.NoHpMandor,
                                        tr_spk_upah_hd.IdMandor,
                                        tr_project.AlmtProject,
                                        tr_opname_upah_hd.TotalOpname AS TotalDppSpkUpah,
                                        tr_spk_upah_hd.TotalSpk,
                                        tr_spk_upah_hd.DppSpk,
                                        ms_mandor.NoIdPengenal,
                                        ms_mandor.FotoIdMandor,
                                        tr_spk_upah_hd.IdPph,
                                        tr_spk_upah_hd.IdPpn,
                                        tr_opname_upah_hd.TotalPotongCn
                                    from
                                        tr_opname_upah_hd,
                                        tr_spk_upah_hd,
                                        ms_mandor,
                                        tr_project
                                    WHERE
                                        tr_opname_upah_hd.IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' AND
                                        tr_opname_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                        tr_opname_upah_hd.StatusOpnameUpahHd = 'c' AND
                                        tr_opname_upah_hd.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                        tr_spk_upah_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_upah_hd.KdMsCoaProjectHd = 4 AND
                                        tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                        tr_spk_upah_hd.IdProject = tr_project.IdProject 
                                    ");

    $data_q2 = mysqli_fetch_array($q2);
    $TglMulaiOpname = $data_q2['TglMulaiOpname'];
    $TglSelesaiOpname = $data_q2['TglSelesaiOpname'];
    $NmMandor = $data_q2['NmMandor'];
    $NmPekerjaan = $data_q2['NmPekerjaan'];
    $NmProject = $data_q2['NmProject'];
    $TglDoc = $data_q2['TglDoc'];

    $InputBy = $data_q2['InputBy'];
    $PostBy = $data_q2['PostBy'];
    $ApproveBy = $data_q2['ApproveBy'];
    $ApproveDate = $data_q2['ApproveDate'];

    $TglMulai_Project = $data_q2['TglMulai_Project'];
    $TglSelesai_Project = $data_q2['TglSelesai_Project'];

    $NoHpMandor = $data_q2['NoHpMandor'];
    $IdMandor = $data_q2['IdMandor'];

    $TotalSpk = $data_q2['TotalSpk'];

    $AlmtProject = $data_q2['AlmtProject'];

    $DppSpk = $data_q2['DppSpk'];
    $NoIdPengenal  = $data_q2['NoIdPengenal'];
    $FotoIdMandor = $data_q2['FotoIdMandor'];

    $TotalPotongCn = $data_q2['TotalPotongCn'];
    $TotalCreditNote = $TotalPotongCn;


    //echo 'DppSpk = '.$DppSpk;

    //mengambil NamaYangInput
    $q5 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangInput
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $InputBy . "' 
                                    ");
    $data_q5 = mysqli_fetch_array($q5);
    $NamaYangInput = $data_q5['NamaYangInput'];

    //mengambil NamaYangPosting
    $q6 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangPosting
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $PostBy . "' 
                                    ");
    $data_q6 = mysqli_fetch_array($q6);
    $NamaYangPosting = $data_q6['NamaYangPosting'];

    //mengambil NamaYangApprove
    $q7 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangApprove
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $ApproveBy . "' 
                                    ");
    $data_q7 = mysqli_fetch_array($q7);
    $NamaYangApprove = $data_q7['NamaYangApprove'];


    //for cop
    //MENGAMBIL dpp tr_subkon_payment
    $q11 = mysqli_query($koneksi, "SELECT
                                            DppTagihan AS DppTagihanPaymentAtas
                                        FROM
                                            tr_upah_payment
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                            StatusUpahPay = 'd' AND
                                            TipePembayaran = 1
                                    ");

    $data_q11 = mysqli_fetch_array($q11);
    $DppUangMuka = $data_q11['DppTagihanPaymentAtas'];


    //MENGEAMBIL DATA JUMLAH URUTAN PAYMENT NUMBER
    $q14 = mysqli_query($koneksi, "SELECT
                                                IdUpahPayment
                                            FROM
                                                tr_upah_payment
                                            WHERE
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                StatusUpahPay = 'd' AND
                                                IdOpnameUpahHd < '" . $IdOpnameUpahHd . "'
                                        ");
    $JumlahDataPembayaran = mysqli_num_rows($q14);




    //meengambil opname ke berapa dari spk
    $q13 = mysqli_query($koneksi, "SELECT
                                        IdOpnameUpahHd
                                    FROM
                                                tr_opname_upah_hd
                                            where
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                IdOpnameUpahHd <= '" . $IdOpnameUpahHd . "'
                                        ");
    $JumlahDataOpname = mysqli_num_rows($q13);


    $TotalDppSpkUpah = $data_q2['TotalDppSpkUpah'];


    //tax
    $IdPphNew =  $data_q2['IdPph'];
    $qPph = mysqli_query($koneksi, "SELECT
                                                KetTax AS KetPph,
                                                NilaiTax AS PersenPph
                                            FROM
                                                ms_tax
                                            WHERE
                                                ms_tax.IdTax = '" . $IdPphNew . "'
                                            ");
    $data_qPph = mysqli_fetch_array($qPph);
    $KetPph = $data_qPph['KetPph'];
    $PersenPphNew = $data_qPph['PersenPph'];


    //tax
    $IdPpnNew =  $data_q2['IdPpn'];
    $qPpn = mysqli_query($koneksi, "SELECT
                                                KetTax AS KetPpn,
                                                NilaiTax AS PersenPpn
                                            FROM
                                                ms_tax
                                            WHERE
                                                ms_tax.IdTax = '" . $IdPpnNew . "'
                                            ");
    $data_qPpn = mysqli_fetch_array($qPpn);
    $KetPpn = $data_qPpn['KetPpn'];
    $PersenPpnNew = $data_qPpn['PersenPpn'];



    //mengmabvil detailvalidasi tr_upah_cop
    //mengmabvil detailvalidasi tr_upah_cop
    $q16 = mysqli_query($koneksi, "SELECT
                                        StatusUpahCop,
                                        ValidateBy,
                                        ValidateDate
                                    FROM
                                        tr_upah_cop
                                    WHERE
                                        IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' AND
                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                    ");
    $adaValidasiCop = mysqli_num_rows($q16);
    $data_q16 = mysqli_fetch_assoc($q16);
    $StatusUpahCop = $data_q16['StatusUpahCop'];

    $ValidateBy  = $data_q16['ValidateBy'];
    $ValidateDate  = $data_q16['ValidateDate'];

    if ($adaValidasiCop == 1) {
        $ValidasiKata = '<quote class="text-success"> COP was validated </quote>';
    } else {
        $ValidasiKata = '<quote class="text-danger"> Waiting for COP Validation </quote>';
    }



?>
    <html>

    <head>
        <title>COP <?php echo $IdOpnameUpahHd; ?></title>
    </head>

    <body>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm">
                        <button type="button" onclick="self.close()" class="btn btn-outline-danger btn-solid btn-xs col-sm-2">Close Window </button>
                    </div>
                </div>
            </div>
        </section>

        <br>


        <!-- Header -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm">
                        <div class="card">
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-sm">
                                        <h3>4000 - MANDOR BORONG OPNAME REPORT</h3>
                                    </div>
                                </div>
                                <div class="row text-center">
                                    <div class="col-sm"><?php echo $ValidasiKata; ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">Vendor Name : </div>
                                    <div class="col-sm text-right"><?php echo $IdMandor . ' - ' . $NmMandor; ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">SPK No : </div>
                                    <div class="col-sm text-right"><?php echo $IdSpkUpahHd; ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">OPNAME No : </div>
                                    <div class="col-sm text-right"><?php echo $IdOpnameUpahHd; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <br>

        <?php
        if ($TipeReport == 'progress') {
        ?>

            <!-- OPNAME DETAIL -->
            <section class="content">
                <div class="container-fluid">
                    <div class="card collapsed-card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Opname Report</h3>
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
                            <div class="invoice p-3 mb-3">
                                <div class="row">
                                    <div class="col-4">
                                        <img src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="50%">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <h3 class="text-bold">OPNAME REPORT</h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Project :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $NmProject; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Opname Doc No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdOpnameUpahHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                SPK Doc No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdSpkUpahHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Tanggal Opname :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($TglDoc); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Periode Pekerjaan :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($TglMulaiOpname) . ' - ' . datetoindo($TglSelesaiOpname); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Mandor :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $NmMandor; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Pekerjaan :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $NmPekerjaan; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table class="table table-striped table-hover text-sm" style="width: 100%;">
                                            <thead>
                                                <tr style="background-color: #08204d;">
                                                    <th class="align-middle">No</th>
                                                    <th class="align-middle">Pekerjaan</th>
                                                    <th colspan="2" class="text-center align-middle">Unit</th>
                                                    <th class="text-right">
                                                        Surat <br>
                                                        Perintah <br>
                                                        Kerja
                                                    </th>
                                                    <th class="text-right">
                                                        Sampai <br>
                                                        Periode <br>
                                                        Lalu
                                                    </th>
                                                    <th class="text-right">
                                                        Opname <br>
                                                        Saat <br>
                                                        Ini
                                                    </th>
                                                    <th class="text-right">
                                                        Sampai <br>
                                                        Hari <br>
                                                        Ini
                                                    </th>
                                                    <th class="text-right align-middle">Sisa</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                //mengambil data
                                                //Grandtotal
                                                $gt_spk = 0;
                                                $gt_last = 0;
                                                $gt_opname = 0;
                                                $gt_current = 0;
                                                $gt_sisa = 0;

                                                $no = 1;
                                                $q1 = mysqli_query($koneksi, "SELECT
                                                                                            tr_opname_upah_dt.IdOpnameUpahDt,
                                                                                            tr_spk_upah_dt.KdPekerjaan,
                                                                                            tr_spk_upah_dt.NmPekerjaan,
                                                                                            ms_item_satuan.NmMsItemSat,
                                                                                            tr_spk_upah_dt.Volume,
                                                                                            tr_spk_upah_dt.HargaSatuan,
                                                                                            tr_spk_upah_dt.IdSpkUpahDt,
                                                                                            tr_opname_upah_dt.OpnameVolume,
                                                                                            tr_spk_upah_hd.Retensi,
                                                                                            tr_spk_upah_dt.KdMsCoaProjectDt,
                                                                                            ms_coa_project_dt.NmMsCoaProjectDt,
                                                                                            tr_spk_upah_hd.TotalSpk,
                                                                                            tr_spk_upah_group_dt.NmGroup
                                                                                        FROM
                                                                                            tr_opname_upah_dt,
                                                                                            tr_spk_upah_dt,
                                                                                            ms_item_satuan,
                                                                                            tr_spk_upah_hd,
                                                                                            ms_coa_project_dt,
                                                                                            tr_spk_upah_group_dt
                                                                                        WHERE
                                                                                            tr_opname_upah_dt.IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' AND
                                                                                            tr_spk_upah_dt.IdSpkUpahDt = tr_opname_upah_dt.IdSpkUpahDt AND
                                                                                            tr_spk_upah_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat  AND
                                                                                            tr_spk_upah_dt.StatusSpkUpahDt = 'b' AND
                                                                                            tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                                                            tr_spk_upah_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                                            tr_spk_upah_group_dt.KdPekerjaan = tr_spk_upah_dt.KdPekerjaan
                                                                                        ORDER BY
                                                                                            tr_opname_upah_dt.IdOpnameUpahDt
                                                                                        ");

                                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                                    $IdOpnameUpahDt = $data_q1['IdOpnameUpahDt'];
                                                    $KdPekerjaan = $data_q1['KdPekerjaan'];
                                                    $NmPekerjaan = $data_q1['NmPekerjaan'];
                                                    $NmMsItemSat = $data_q1['NmMsItemSat'];
                                                    $VolSpk = $data_q1['Volume'];
                                                    $IdSpkUpahDt = $data_q1['IdSpkUpahDt'];
                                                    $VolOpname =  $data_q1['OpnameVolume'];
                                                    $HargaSatuan =  $data_q1['HargaSatuan'];
                                                    $KdMsCoaProjectDt  =  $data_q1['KdMsCoaProjectDt'];
                                                    $NmMsCoaProjectDt =  $data_q1['NmMsCoaProjectDt'];
                                                    $TotalSpk =  $data_q1['TotalSpk'];
                                                    $NmGroup = $data_q1['NmGroup'];

                                                    //mengambil last vol
                                                    $q2 =  mysqli_query($koneksi, "SELECT
                                                                                            SUM(tr_opname_upah_dt.OpnameVolume) AS LastVol
                                                                                        FROM
                                                                                            tr_opname_upah_dt,
                                                                                            tr_spk_upah_dt
                                                                                        WHERE
                                                                                            tr_opname_upah_dt.IdSpkUpahDt = '" . $IdSpkUpahDt . "' AND
                                                                                            tr_opname_upah_dt.IdSpkUpahDt =  tr_spk_upah_dt.IdSpkUpahDt AND
                                                                                            tr_spk_upah_dt.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                            tr_opname_upah_dt.IdOpnameUpahHd < '" . $IdOpnameUpahHd . "' 

                                                                                    ");

                                                    $data_q2 = mysqli_fetch_array($q2);
                                                    $LastVol_cek = $data_q2['LastVol'];

                                                    if ($LastVol_cek) {
                                                        $LastVol = $LastVol_cek;
                                                    } else {
                                                        $LastVol = 0;
                                                    }

                                                    $MaxVol = $VolSpk - $LastVol;


                                                    $VolSisa = $VolSpk - $LastVol - $VolOpname;

                                                    $SubtotalSpk = ($VolSpk * $HargaSatuan);
                                                    $SubtotalLast = ($LastVol * $HargaSatuan);
                                                    $SubtotalOpname = ($VolOpname * $HargaSatuan);

                                                    //CURRENT
                                                    $CurrentVol = $LastVol + $VolOpname;
                                                    $CurrentSubtotal = $SubtotalLast + $SubtotalOpname;

                                                    $SubtotalSisa = $SubtotalSpk - $CurrentSubtotal;

                                                    //PROGFRESS
                                                    $ProgLast = ($LastVol / $VolSpk) * 100;
                                                    $ProgOpname = ($VolOpname / $VolSpk) * 100;
                                                    $ProgCurrent = ($CurrentVol / $VolSpk) * 100;
                                                    $ProgSisa = 100 - $ProgCurrent;



                                                    //HEADER
                                                    $Retensi = $data_q1['Retensi'];
                                                    $gt_spk = $TotalSpk;
                                                    $gt_last = $gt_last + $SubtotalLast;
                                                    $gt_opname = round($TotalDppSpkUpah);
                                                    $gt_current = $gt_last + $gt_opname;
                                                    $gt_sisa = $DppSpk - $gt_current;






                                                ?>
                                                    <tr>
                                                        <td><?php echo $no; ?></td>
                                                        <td>
                                                            <quote class="text-warning"><?php echo strtoupper($NmGroup); ?></quote><br>
                                                            <?php echo $NmPekerjaan; ?><br>
                                                            <quote class="text-muted"><i class="fa-solid fa-lock"></i> <?php echo $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt; ?>
                                                        </td>
                                                        <td class="text-right">
                                                            <?php echo $NmMsItemSat; ?><br>
                                                            <?php echo number_format($HargaSatuan, 2, ',', '.'); ?><br>

                                                        </td>
                                                        <td>
                                                            Volume<br>
                                                            Subtotal<br>
                                                            Progress %
                                                        </td>
                                                        <td class="text-right">
                                                            <?php echo number_format($VolSpk, 2, ',', '.'); ?><br>
                                                            <?php echo number_format($SubtotalSpk, 2, ',', '.'); ?><br>
                                                            <quote>100
                                                        </td>
                                                        <td class="text-right">
                                                            <?php echo number_format($LastVol, 2, ',', '.'); ?><br>
                                                            <?php echo number_format($SubtotalLast, 2, ',', '.'); ?><br>
                                                            <?php echo number_format($ProgLast, 2, ',', '.'); ?>
                                                        </td>
                                                        <td class="text-right">
                                                            <?php echo number_format($VolOpname, 2, ',', '.'); ?><br>
                                                            <?php echo number_format($SubtotalOpname, 2, ',', '.'); ?><br>
                                                            <?php echo number_format($ProgOpname, 2, ',', '.'); ?>
                                                        </td>
                                                        <td class="text-right">
                                                            <?php echo number_format($CurrentVol, 2, ',', '.'); ?><br>
                                                            <?php echo number_format($CurrentSubtotal, 2, ',', '.'); ?><br>
                                                            <?php echo number_format($ProgCurrent, 2, ',', '.'); ?>
                                                        </td>
                                                        <td class="text-right">
                                                            <?php echo number_format($VolSisa, 2, ',', '.'); ?><br>
                                                            <?php echo number_format($SubtotalSisa, 2, ',', '.'); ?><br>
                                                            <?php echo number_format($ProgSisa, 2, ',', '.'); ?>
                                                        </td>
                                                    </tr>
                                                <?php
                                                    $no++;
                                                }

                                                $gt_retensi_spk = ($Retensi * $DppSpk) / 100;
                                                $gt_TotalBesar_spk = $DppSpk - $gt_retensi_spk;

                                                $gt_retensi_last = ($Retensi * $gt_last) / 100;
                                                $gt_TotalBesar_last = $gt_last - $gt_retensi_last;

                                                $gt_retensi_opname = (($Retensi * $gt_opname) / 100);
                                                $gt_TotalBesar_opname = $gt_opname - $gt_retensi_opname;

                                                $gt_retensi_current = (($Retensi * $gt_current) / 100);
                                                $gt_TotalBesar_current = $gt_current - $gt_retensi_current;

                                                $gt_retensi_sisa = $gt_retensi_spk - $gt_retensi_current;
                                                $gt_TotalBesar_sisa = $gt_sisa - $gt_retensi_sisa;


                                                $ProgressYangDiakui = ($gt_opname / $DppSpk) * 100;

                                                //echo 'gt_opname = '.$gt_opname.'<br>';
                                                //echo '$gt_spk = '.$gt_spk.'<br>';
                                                //echo '$ProgressYangDiakui = '.$ProgressYangDiakui.'<br>';

                                                ?>

                                            </tbody>
                                            <foot>
                                                <tr class="text-bold">
                                                    <td colspan="4" class="text-right">
                                                        Total DPP<br>
                                                        <?php echo $Retensi; ?> % Retensi<br>
                                                        TOTAL BESAR
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo number_format($DppSpk, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($gt_retensi_spk, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($gt_TotalBesar_spk, 2, ',', '.'); ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo number_format($gt_last, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($gt_retensi_last, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($gt_TotalBesar_last, 2, ',', '.'); ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo number_format($gt_opname, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($gt_retensi_opname, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($gt_TotalBesar_opname, 2, ',', '.'); ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo number_format($gt_current, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($gt_retensi_current, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($gt_TotalBesar_current, 2, ',', '.'); ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo number_format($gt_sisa, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($gt_retensi_sisa, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($gt_TotalBesar_sisa, 2, ',', '.'); ?>
                                                    </td>
                                                <tr>
                                                    </tfoot>
                                        </table>

                                    </div>
                                </div>

                                <br><br><br><br>

                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/ReportOpname/PrintOut?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=' . $IdOpnameUpahHd . '&detail_4=2'); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print Opname</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CREDIT NOTE -->
            <section class="content">
                <div class="container-fluid">
                    <div class="card collapsed-card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Credit Note</h3>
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
                            <div class="invoice p-3 mb-3">
                                <div class="row">
                                    <div class="col-4">
                                        <img src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="50%">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <h3 class="text-bold">CREDIT NOTE MANDOR</h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Project :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $NmProject; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Opname Doc No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdOpnameUpahHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                SPK Doc No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdSpkUpahHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Tanggal Opname :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($TglDoc); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Periode Pekerjaan :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($TglMulaiOpname) . ' - ' . datetoindo($TglSelesaiOpname); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Mandor :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $NmMandor; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Pekerjaan :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $NmPekerjaan; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-12 table-responsive">

                                        <table class="table table-sm table-hover" style="width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>SPK</th>
                                                    <th class="text-right">Jumlah Bayar</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $NoUrutBayar = 1;
                                                $q214 = mysqli_query($koneksi, "SELECT
                                                                            tr_upah_cn_pay.IdSpkUpahHd as IdSpkUpahHd_Cn,
                                                                            tr_upah_cn_pay.JumlahBayar AS JumlahBayar_Cn
                                                                        FROM
                                                                            tr_upah_cn_pay
                                                                        WHERE
                                                                            tr_upah_cn_pay.NoTransaksi = '$IdOpnameUpahHd'
                                                                        ");

                                                while ($data_q214 = mysqli_fetch_assoc($q214)) {
                                                    $IdSpkUpahHd_Cn = $data_q214['IdSpkUpahHd_Cn'];
                                                    $JumlahBayar_Cn = $data_q214['JumlahBayar_Cn'];


                                                    echo "
                                                        <tr>
                                                            <td>$NoUrutBayar</td>
                                                            <td>$IdSpkUpahHd_Cn</td>
                                                            <td class='text-right'>" . number_format($JumlahBayar_Cn, 2) . "</td>
                                                        </tr>
                                                        ";
                                                    $NoUrutBayar++;
                                                }
                                                ?>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="2"></th>
                                                    <th class='text-right'><?php echo number_format($TotalPotongCn, 2); ?></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <br><br><br><br>

                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/ReportOpname/PrintOutCN?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=' . $IdOpnameUpahHd . '&detail_4=2'); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print CN</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <!-- COP -->
            <section class="content">
                <div class="container-fluid">
                    <div class="card collapsed-card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Progress Payment Certificate</h3>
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
                            <div class="invoice p-3 mb-3">
                                <div class="row">
                                    <div class="col-4">
                                        <img src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="50%">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <h3 class="text-bold">PROGRESS PAYMENT CERTIFICATE</h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Payment Number :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $JumlahDataPembayaran + 1; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Work Description :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $NmPekerjaan; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Work Order No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdSpkUpahHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Work Periode :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($TglMulai_Project) . ' to ' . datetoindo($TglSelesai_Project); ?>
                                            </div>
                                        </div>

                                        <br>

                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Opname Progress No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $JumlahDataOpname; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Opname Progress Doc :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdOpnameUpahHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Opname Periode :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($TglMulaiOpname) . ' to ' . datetoindo($TglSelesaiOpname); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Opname Approve date:
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($ApproveDate); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br><br>

                                <div class="row invoice-info">
                                    <div class="col-sm-4 invoice-col">
                                        Main Contractor :
                                        <address>
                                            <strong>PT VICTORY UTAMA KARYA</strong><br>
                                            Jl Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. Jakarta Barat, 11320<br>
                                            Phone: (021) 296-18073<br>
                                            Email: office@victoryutamakarya.com
                                        </address>
                                    </div>

                                    <div class="col-sm-4 invoice-col">
                                        Mandor :
                                        <address>
                                            <strong><?php echo $IdMandor; ?></strong><br>
                                            <?php echo $NmMandor; ?><br>
                                            Phone: <?php echo $NoHpMandor; ?><br>
                                        </address>
                                    </div>

                                    <div class="col-sm-4 invoice-col">
                                        Project :
                                        <address>
                                            <strong><?php echo $NmProject; ?></strong><br>
                                            <?php echo $AlmtProject; ?><br>
                                        </address>
                                    </div>
                                </div>

                                <br>

                                <div class="row">

                                    <div class="col-sm-4">
                                        <!-- SPK History -->
                                        <?php
                                        $q40 = mysqli_query($koneksi, "SELECT
                                                                            Max(RevisiKe) As MaxRev
                                                                        FROM
                                                                            tr_spk_upah_hd
                                                                        WHERE
                                                                            IdSpkUpahHd  = '" . $IdSpkUpahHd . "' AND
                                                                            StatusSpkUpahHd = 'd'
                                                                    ");
                                        $data_q40 = mysqli_fetch_assoc($q40);
                                        $MaxRev = $data_q40['MaxRev'];
                                        ?>


                                        <div class="col-sm table-responsive">
                                            <table class="table table-striped" id="example1">
                                                <thead>
                                                    <tr style="background-color: #08204d;" class="text-white text-center">
                                                        <th colspan="5">Spk History</th>
                                                    </tr>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Description</th>
                                                        <th class='text-right'>Amount(DPP)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    for ($i = 0; $i < $MaxRev; $i++) {
                                                        //mengambil data 
                                                        $q110 = mysqli_query($koneksi, "SELECT
                                                                                            DppSpk AS TotalDpp_Rev,
                                                                                            NilaiPpn AS TotalPpn_Rev,
                                                                                            NilaiPph AS TotalPph_Rev,
                                                                                            TotalSpk AS TotalSubkonHd_Rev
                                                                                        FROM
                                                                                            tr_spk_upah_rev_hd
                                                                                        WHERE
                                                                                            RevKe = '" . $i . "' AND
                                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                                                            StatusSpkUpahHd = 'b'
                                                                                    ");
                                                        $data_q110 = mysqli_fetch_assoc($q110);
                                                        $TotalDpp_Rev = $data_q110['TotalDpp_Rev'];
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $i + 1; ?></td>
                                                            <td>
                                                                <?php if ($i == 0) {
                                                                    echo 'SPK Induk';
                                                                } else {
                                                                    echo 'Addendum ke ' . $i;
                                                                }
                                                                ?>
                                                            </td>
                                                            <td class="text-right"><?php echo number_format($TotalDpp_Rev, 2, ',', '.'); ?></td>
                                                        </tr>
                                                    <?php
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $MaxRev + 1; ?></td>
                                                        <td>SPK Akhir</td>
                                                        <td class="text-right">
                                                            <?php echo number_format($DppSpk, 2, ',', '.'); ?>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Previous Payments -->
                                        <div class="col-sm table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr style="background-color: #08204d;" class="text-white text-center">
                                                        <th colspan="5">Previous Payments</th>
                                                    </tr>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Payment date</th>
                                                        <th>Description</th>
                                                        <th class='text-right'>Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php

                                                    //jumlahb pemayaran
                                                    $NoPrevPay = 1;
                                                    $Gt_DppTagihan = 0;
                                                    $q12 = mysqli_query($koneksi, "SELECT 
                                                                                                TglUpahPay,
                                                                                                DppTagihan,
                                                                                                TotalTagihan AS TotalTagihan_Prev,
                                                                                                TipePembayaran AS TipePembayaran_Prev,
                                                                                                NoReffBayar AS NoReffBayar_Prev
                                                                                            FROM
                                                                                                tr_upah_payment
                                                                                            WHERE
                                                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                                StatusUpahPay = 'd' AND
                                                                                                TipePembayaran != 1 AND
                                                                                                TipePembayaran != 3 AND
                                                                                                IdOpnameUpahHd < '" . $IdOpnameUpahHd . "' 
                                                                                                OR
                                                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                                StatusUpahPay = 'd' AND
                                                                                                TipePembayaran = 1 AND
                                                                                                TipePembayaran != 3 AND
                                                                                                IdOpnameUpahHd =''
                                                                                        ");


                                                    while ($data_q12 = mysqli_fetch_array($q12)) {
                                                        $TglUpahPay = $data_q12['TglUpahPay'];
                                                        $DppTagihan = round($data_q12['DppTagihan']);
                                                        $TotalTagihan_Prev = $data_q12['TotalTagihan_Prev'];
                                                        $NoReffBayar_Prev = $data_q12['NoReffBayar_Prev'];

                                                        $Gt_DppTagihan = $Gt_DppTagihan + $DppTagihan;

                                                        //mengambil Tanggal Pembayaran
                                                        //mengambil Tanggal Pembayaran
                                                        $q15 = mysqli_query($koneksi, "SELECT
                                                                                            TglBayar
                                                                                        FROM
                                                                                            tr_ncb_payment
                                                                                        WHERE
                                                                                            IdNcbHd = '$NoReffBayar_Prev' AND
                                                                                            StatusNcbPayment  = 'b'
                                                                                        ");
                                                        $data_q15 = mysqli_fetch_array($q15);
                                                        $TglCashBank = $data_q15['TglBayar'];

                                                        /*
                                                        $q15 = mysqli_query($koneksi, "SELECT
                                                                                                    TglCashBank
                                                                                                FROM
                                                                                                    tr_cashbank_hd
                                                                                                WHERE
                                                                                                    IdReferensi = '" . $IdSpkUpahHd . "' AND
                                                                                                    TotalCashBank = '" . $TotalTagihan_Prev . "'
                                                                                            ");
                                                        $data_q15 = mysqli_fetch_array($q15);
                                                        $TglCashBank = $data_q15['TglCashBank'];
                                                        */

                                                        $TipePembayaran_Prev = $data_q12['TipePembayaran_Prev'];
                                                        if ($TipePembayaran_Prev == 1) {
                                                            $TipePembayaran_PrevKata = 'Down Payment';
                                                        } else if ($TipePembayaran_Prev == 2) {
                                                            $TipePembayaran_PrevKata = 'Progress Payment';
                                                        }




                                                    ?>

                                                        <tr>
                                                            <td><?php echo $NoPrevPay; ?></td>
                                                            <td><?php echo datetoindo($TglCashBank); ?></td>
                                                            <td><?php echo $TipePembayaran_PrevKata; ?></td>
                                                            <td class="text-right"><?php echo number_format($DppTagihan, 2, ',', '.'); ?></td>
                                                        </tr>
                                                    <?php
                                                        $NoPrevPay++;
                                                    }

                                                    //echo 'DppUangMuka = '.$DppUangMuka.'<br>';
                                                    //echo 'Gt_DppTagihan = '.$Gt_DppTagihan.'<br>';


                                                    $PersenUangMuka = ($DppUangMuka / $TotalSpk) * 100;

                                                    $SisaTagihanKontrak = $TotalDppSpkUpah - $DppUangMuka;

                                                    $PengembalianUangMuka = Round(($DppUangMuka * $ProgressYangDiakui) / 100);

                                                    $NilaiRetensiCop = Round(($Retensi * $gt_opname) / 100);

                                                    $TotalDeduction = $PengembalianUangMuka + $NilaiRetensiCop;

                                                    $PembayaranKotorSaatIni = $gt_opname - $TotalDeduction;
                                                    $Ppn_PembayaranSaatIni = 0;

                                                    //persen ppn
                                                    $PersenPpn = ($PersenPpnNew / 100);
                                                    $Ppn_PembayaranSaatIni = Round($PersenPpn * $PembayaranKotorSaatIni);


                                                    //persen pph
                                                    $PersenPph = ($PersenPphNew / 100);
                                                    $Pph_PembayaranSaatIni = Round($PersenPph * $PembayaranKotorSaatIni);


                                                    $TotalYangDitrensfer = $PembayaranKotorSaatIni + $Ppn_PembayaranSaatIni - $Pph_PembayaranSaatIni - $TotalCreditNote;


                                                    //pembulatan
                                                    $TotalYangDitrensfer_Bulat = ceil($TotalYangDitrensfer);
                                                    $BiayaLainLain = $TotalYangDitrensfer_Bulat - $TotalYangDitrensfer;

                                                    //echo '<br>';
                                                    //echo 'TotalYangDitrensfer_Bulat '.$TotalYangDitrensfer_Bulat.'<br>';
                                                    //echo 'BiayaLainLain '.$BiayaLainLain.'<br>';

                                                    $NilaiKuitansi = $PembayaranKotorSaatIni + $Ppn_PembayaranSaatIni;



                                                    ?>

                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="3">TOTAL(exclude taxes)</th>
                                                        <th class="text-right"><?php echo number_format($Gt_DppTagihan, 2, ',', '.'); ?></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="col-sm">
                                        <!-- current payment -->
                                        <div class="col-sm table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr style="background-color: #08204d;" class="text-white text-center">
                                                        <th colspan="5">Current Payments</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Description</th>
                                                        <th class="text-right">Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-sm text-bold">CONTRACT</div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">Contract Value</div>
                                                                <div class="col-sm text-right">100,00 %</div>
                                                                <div class="col-sm text-right"><?php echo number_format($DppSpk, 2, ',', '.'); ?></div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">Down Payment</div>
                                                                <div class="col-sm text-right"><?php echo number_format($PersenUangMuka, 2, ',', '.'); ?> %</div>
                                                                <div class="col-sm text-right"><?php echo number_format($DppUangMuka, 2, ',', '.'); ?></div>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-sm text-bold">PROGRESS</div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">Opname Progress</div>
                                                                <div class="col-sm text-right">
                                                                    <?php
                                                                    //number pembulatan
                                                                    /*
                                                                    if (strpos($ProgressYangDiakui, ".") !== false) {
                                                                        // Is float
                                                                        $decimals = strlen($ProgressYangDiakui) - (strpos($ProgressYangDiakui, ".") + 1);
                                                                    } else {
                                                                        // Is integer == no decimals
                                                                        $decimals = 0;
                                                                    }
                                                                    echo number_format($ProgressYangDiakui, $decimals, ',', '.') . ' %';
                                                                    */
                                                                    
                                                                    echo number_format($ProgressYangDiakui,2) . ' %';
                                                                    ?>
                                                                </div>
                                                                <div class="col-sm text-right"><?php echo number_format($gt_opname, 2, ',', '.'); ?></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right align-bottom"><?php echo number_format($gt_opname, 2, ',', '.'); ?></td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-sm text-bold">DEDUCTIONS</div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">Advance Repayment</div>
                                                                <div class="col-sm text-right"></div>
                                                                <div class="col-sm text-right"><?php echo number_format($PengembalianUangMuka, 2, ',', '.'); ?></div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">Retension</div>
                                                                <div class="col-sm text-right"><?php echo number_format($Retensi, 2, ',', '.'); ?> %</div>
                                                                <div class="col-sm text-right"><?php echo number_format($NilaiRetensiCop, 2, ',', '.'); ?></div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm"><i>Total Deductions</i></div>
                                                            </div>
                                                        </td>

                                                        <td class="text-right align-bottom"><?php echo number_format(0 - $TotalDeduction, 2, ',', '.'); ?></td>
                                                    </tr>

                                                    <tr>
                                                        <td colspan="2">
                                                            <div class="row">
                                                                <div class="col-sm text-bold">PAYMENT</div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">Net sum due to subcontractor (exclude taxes)</div>
                                                                <div class="col-sm text-right"></div>
                                                                <div class="col-sm text-right"><?php echo number_format($PembayaranKotorSaatIni, 2, ',', '.'); ?></div>
                                                            </div>


                                                            <div class="row">
                                                                <div class="col-sm"><?php echo 'PPN ' . ($PersenPpn * 100) . ' %'; ?></div>
                                                                <div class="col-sm text-right"></div>
                                                                <div class="col-sm text-right"><?php echo number_format($Ppn_PembayaranSaatIni, 2, ',', '.'); ?></div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-sm"><?php echo 'PPH ' . ($PersenPph * 100) . ' %'; ?></div>
                                                                <div class="col-sm text-right"></div>
                                                                <div class="col-sm text-right"><?php echo number_format(0 - $Pph_PembayaranSaatIni, 2, ',', '.'); ?></div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-sm">Other Deductions</div>
                                                                <div class="col-sm text-right"></div>
                                                                <div class="col-sm text-right"><?php echo number_format(0 - $TotalCreditNote, 2, ',', '.'); ?></div>
                                                            </div>


                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2">
                                                            <div class="row">
                                                                <div class="col-sm">Sum Including Taxes</div>
                                                                <div class="col-sm text-right"></div>
                                                                <div class="col-sm text-right"><?php echo number_format($TotalYangDitrensfer, 2, ',', '.'); ?></div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">Miscellaneous expense</div>
                                                                <div class="col-sm text-right"></div>
                                                                <div class="col-sm text-right"><?php echo number_format($BiayaLainLain, 2, ',', '.'); ?></div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm text-bold text-lg">Net Sum Including Taxes</div>
                                                                <div class="col-sm text-right"></div>
                                                                <div class="col-sm text-right text-lg text-bold">Rp. <?php echo number_format($TotalYangDitrensfer_Bulat, 2, ',', '.'); ?></div>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>






                                </div>

                                <!-- Validate COP -->
                                <?php


                                //echo 'adaValidasiCop = '.$adaValidasiCop.'<br>';
                                //echo 'ValidateDate = '.$ValidateDate.'<br>';


                                if (in_array('82_y', $ValidasiApprove)) {
                                    if ($adaValidasiCop == 1) {
                                        //sudah di validasi
                                        if ($StatusUpahCop == 'a') {
                                ?>
                                            <div class="row text-right">
                                                <div class="col-sm">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                            <input type="checkbox" class="custom-control-input" id="ValidasiCopUpah" checked>
                                                            <label class="custom-control-label" for="ValidasiCopUpah">Validate This COP</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        <?php
                                        } else {
                                        ?>
                                            <div class="row text-right">
                                                <div class="col-sm">
                                                    <i class="fa-solid fa-user-check fa-fade text-success"></i> <?php echo 'Validate By ' . $ValidateBy . ' @ ' . $ValidateDate; ?>
                                                </div>
                                            </div>
                                        <?php
                                        }
                                    } else {
                                        //belum di validasi
                                        ?>
                                        <div class="row text-right">
                                            <div class="col-sm">
                                                <div class="form-group">
                                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                        <input type="checkbox" class="custom-control-input" id="ValidasiCopUpah">
                                                        <label class="custom-control-label" for="ValidasiCopUpah">Validate This COP</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                <?php

                                    }
                                }
                                ?>

                                <span id="DetailValidasiCopUpah"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailValidasiCopUpah" style="display:none" />


                                <input type="text" value="<?php echo $IdOpnameUpahHd; ?>" id="IdOpnameUpahHd" readonly hidden>
                                <input type="text" value="<?php echo $IdSpkUpahHd; ?>" id="IdSpkUpahHd" readonly hidden>
                                <input type="text" value="<?php echo $gt_opname; ?>" id="DppTagihan" readonly hidden>
                                <input type="text" value="<?php echo 0 - $PengembalianUangMuka; ?>" id="DppAdv" readonly hidden>
                                <input type="text" value="<?php echo 0 - $NilaiRetensiCop; ?>" id="DppRetensi" readonly hidden>
                                <input type="text" value="<?php echo 0 - $TotalCreditNote; ?>" id="DppCn" readonly hidden>
                                <input type="text" value="<?php echo $Ppn_PembayaranSaatIni; ?>" id="TotalPpn" readonly hidden>
                                <input type="text" value="<?php echo 0 - $Pph_PembayaranSaatIni; ?>" id="TotalPph" readonly hidden>
                                <input type="text" value="<?php echo $BiayaLainLain; ?>" id="BiayaLain" readonly hidden>
                                <input type="text" value="<?php echo $TotalYangDitrensfer_Bulat; ?>" id="TotalUpahCop" readonly hidden>

                                <br><br><br><br>

                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/ReportOpname/PrintCop?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=' . $IdOpnameUpahHd . '&detail_4=2'); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print COP</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Kwitansi -->
            <section class="content">
                <div class="container-fluid">
                    <div class="card collapsed-card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Kwitansi / Receipt</h3>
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
                            <div class="invoice p-3 mb-3">
                                <div class="row">
                                    <div class="col-3 text-center align-midle">
                                        <!--<img src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="50%">-->
                                    </div>
                                    <div class="col-5">
                                        <!--
                                                <h3 class="text-bold">PT VICTORY UTAMA KARYA</h3>
                                                Jl. Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. Jakarta Barat, 11320 <br>
                                                Phone: (021) 296-18073 <br>
                                                office@victoryutamakarya.com
                                                -->
                                    </div>
                                    <div class="col-4">
                                        <div class="col-12 text-right">
                                            <h4 class="text-bold">
                                                <u>KWITANSI</u><br>
                                                <i>RECEIPT</i>
                                            </h4>

                                            <h5>RCP-<?php echo $IdOpnameUpahHd; ?></h5>
                                        </div>
                                    </div>
                                </div>

                                <br>
                                <br>

                                <div class="row">
                                    <div class="col-sm-4">
                                        Telah terima dari<br>
                                        <i>Received from</i>
                                        <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                    </div>
                                    <div class="col-sm">
                                        <br>
                                        PT Victory Utama Karya<br>
                                        <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                    </div>
                                </div>



                                <div class="row">
                                    <div class="col-sm-4">
                                        Sejumlah uang<br>
                                        <i>Amount received</i>
                                        <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                    </div>
                                    <div class="col-sm">
                                        <br>
                                        # <?php echo ucwords(terbilang($NilaiKuitansi)); ?> Rupiah
                                        <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-sm-4">
                                        Untuk Pembayaran<br>
                                        <i>In Payment Of</i>
                                        <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                    </div>
                                    <div class="col-sm">
                                        Progres Proyek <?php echo $NmProject; ?> Untuk Pekerjaan <?php echo $NmPekerjaan; ?>. <br>
                                        Nomor SPK <?php echo $IdSpkUpahHd; ?> & Nomor Opname <?php echo $IdOpnameUpahHd; ?>.

                                        <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-sm">

                                    </div>
                                    <div class="col-sm-3 text-right">
                                        <br>
                                        , &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                        <hr style="width:100%;text-align:left;margin-right:0;color:gray;background-color:gray; margin-top:0">
                                    </div>
                                </div>

                                <br><br>

                                <div class="row">
                                    <div class="col-sm-4 text-center align-bottom">
                                        <div class="card">
                                            <div class="card-body border border-info text-bold text-lg">
                                                <?php echo 'Rp. ' . number_format($NilaiKuitansi, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm">

                                    </div>
                                    <div class="col-sm-3 text-center">
                                        materai <br>
                                        10.000

                                    </div>
                                </div>

                                <div class="row">

                                    <div class="col-sm">

                                    </div>
                                    <div class="col-sm-3 text-center">
                                        <?php echo ucwords($NmMandor); ?>
                                        <hr style="width:100%;text-align:left;margin-right:0;color:gray;background-color:gray; margin-top:0; margin-bottom:0">
                                        NIK : <?php echo $NoIdPengenal; ?>
                                    </div>
                                </div>

                                <br> <br><br>

                                <div class="row">
                                    <div class="col-sm-12 text-center">
                                        <?php
                                        if ($FotoIdMandor == '') {
                                            echo 'No Id Card Detected';
                                        } else {
                                            echo '<img src="UploadFile/MasterData/Upah/MasterTukang/IdPengenal/' . $FotoIdMandor . '" width="40%" />';
                                        }
                                        ?>

                                    </div>
                                </div>

                                <br><br><br><br>

                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/ReportOpname/PrintKwitansi?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=' . $IdOpnameUpahHd . '&detail_4=2&detail_5=' . $NilaiKuitansi . '&detail_6=' . $NmProject . '&detail_7=' . $NmPekerjaan . '&detail_8=' . $NmMandor . '&detail_9=' . $NoIdPengenal . '&detail_10=' . $FotoIdMandor); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print Kwitasi</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

        <?php
        } else {
            //RETENSI REPORT
            include 'CopRetensi.php';
        }
        ?>


    </body>

    </html>


<?php

}
?>


<script type="text/javascript">
    $(document).ready(function() {
        $("#ValidasiCopUpah").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdOpnameUpahHd = $('#IdOpnameUpahHd').val();
                var IdSpkUpahHd = $('#IdSpkUpahHd').val();
                var DppTagihan = $('#DppTagihan').val();
                var DppAdv = $('#DppAdv').val();
                var DppRetensi = $('#DppRetensi').val();
                var DppCn = $('#DppCn').val();
                var TotalPpn = $('#TotalPpn').val();
                var TotalPph = $('#TotalPph').val();
                var TotalUpahCop = $('#TotalUpahCop').val();
                var BiayaLain = $('#BiayaLain').val();
            } else {
                var NilaiValidasi = 0;
                var IdOpnameUpahHd = $('#IdOpnameUpahHd').val();
            }

            $("#loaderIcon-DetailValidasiCopUpah").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/ReportOpname/ValidateCopUpah.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdOpnameUpahHd=' + IdOpnameUpahHd + '&IdSpkUpahHd=' + IdSpkUpahHd + '&DppTagihan=' + DppTagihan + '&DppAdv=' + DppAdv + '&DppRetensi=' + DppRetensi + '&DppCn=' + DppCn + '&TotalPpn=' + TotalPpn + '&TotalPph=' + TotalPph + '&TotalUpahCop=' + TotalUpahCop + '&BiayaLain=' + BiayaLain,
                success: function(data) {

                    $("#DetailValidasiCopUpah").html(data);
                    $("#loaderIcon-DetailValidasiCopUpah").hide();
                }
            });
        });
    });
</script>