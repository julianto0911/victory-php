<?php
if (!in_array('87_y', $ValidasiAccess)) {
    session_destroy();
    echo ("<script>window.location = 'logout';</script>");
    exit();
} else {
    //
    include('Function/Terbilang.php');

    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    $var5 = $var4 . $var2;

    $IdProjectDefault = $_GET['detail_1'];
    $IdSpkSubkonHd = $_GET['detail_2'];
    $IdOpnameSubkonHd = $_GET['detail_3'];
    $TabWindow = $_GET['detail_4'];
    $AsalBack = $_GET['detail_5'];

    $q1 = mysqli_query($koneksi, "SELECT NmProject FROM tr_project WHERE IdProject = '" . $IdProjectDefault . "'");
    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];

    $q2 = mysqli_query($koneksi, "SELECT
                                        tr_project.NmProject,
                                        tr_opname_subkon_hd.TglDoc,
                                        tr_opname_subkon_hd.TglMulaiOpname,
                                        tr_opname_subkon_hd.TglSelesaiOpname,
                                        ms_supplier.NmSupplier,
                                        tr_spk_subkon_hd.NmPekerjaanSubkonHd,
                                        tr_opname_subkon_hd.InputBy,
                                        tr_opname_subkon_hd.PostBy,
                                        tr_opname_subkon_hd.ApproveBy,
                                        tr_spk_subkon_hd.TglMulaiSubkonHd,
                                        tr_spk_subkon_hd.TglSelesaiSubkonHd,
                                        ms_supplier.AlmtSupplier,
                                        ms_supplier.OfficeTelp,
                                        ms_supplier.Pic,
                                        ms_supplier.PicContact,
                                        tr_project.AlmtProject,
                                        tr_opname_subkon_hd.ApproveDate AS OpnameApproveDate,
                                        tr_spk_subkon_hd.TotalDpp,
                                        tr_spk_subkon_hd.Retensi,
                                        tr_spk_subkon_hd.TotalPpn,
                                        tr_spk_subkon_hd.TotalPph,
                                        tr_opname_subkon_hd.TotalOpname AS TotalDppOpname,
                                        ms_supplier.FotoTaxId,
                                        tr_spk_subkon_hd.IdSupplier
                                    FROM
                                        tr_opname_subkon_hd,
                                        tr_spk_subkon_hd,
                                        tr_project,
                                        ms_supplier
                                    WHERE
                                        tr_opname_subkon_hd.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                        tr_opname_subkon_hd.IdOpnameSubkonHd  = '" . $IdOpnameSubkonHd . "' AND
                                        tr_opname_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd AND
                                        tr_spk_subkon_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_subkon_hd.IdProject = tr_project.IdProject AND
                                        tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier 

                                    ");

    $data_q2 = mysqli_fetch_array($q2);
    $NmProject = $data_q2['NmProject'];
    $AlmtProject  = $data_q2['AlmtProject'];
    $TglDoc = $data_q2['TglDoc'];
    $TglMulaiOpname = $data_q2['TglMulaiOpname'];
    $TglSelesaiOpname = $data_q2['TglSelesaiOpname'];
    $NmPekerjaanSubkonHd  = $data_q2['NmPekerjaanSubkonHd'];

    $NmSupplier = $data_q2['NmSupplier'];
    $AlmtSupplier = $data_q2['AlmtSupplier'];
    $OfficeTelp = $data_q2['OfficeTelp'];
    $Pic = $data_q2['Pic'];
    $PicContact = $data_q2['PicContact'];

    $TglMulaiSubkonHd  = $data_q2['TglMulaiSubkonHd'];
    $TglSelesaiSubkonHd  = $data_q2['TglSelesaiSubkonHd'];

    $InputBy  = $data_q2['InputBy'];
    $PostBy  = $data_q2['PostBy'];
    $ApproveBy  = $data_q2['ApproveBy'];
    $OpnameApproveDate  = $data_q2['OpnameApproveDate'];

    $Retensi = $data_q2['Retensi'];
    $TotalDpp = $data_q2['TotalDpp'];
    $TotalPpn = $data_q2['TotalPpn'];
    $TotalPph = $data_q2['TotalPph'];

    //peralihan
    $TotalDppHd = $TotalDpp;

    $TotalDppOpname = $data_q2['TotalDppOpname'];

    $FotoTaxId = $data_q2['FotoTaxId'];
    $IdSupplier = $data_q2['IdSupplier'];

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
                                            UserName AS NamaYangApprove,
                                            SignFile AS SignFileYangApprove
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $ApproveBy . "' 
                                    ");
    $data_q7 = mysqli_fetch_array($q7);
    $NamaYangApprove = $data_q7['NamaYangApprove'];
    $SignFileYangApprove = $data_q7['SignFileYangApprove'];


    //MENGAMBIL dpp tr_subkon_payment
    $q11 = mysqli_query($koneksi, "SELECT
                                                sum(DppTagihan) AS DppTagihanPaymentAtas
                                            FROM
                                                tr_subkon_payment
                                            WHERE
                                                IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                StatusSubPay = 'd' AND
                                                TipePembayaran = 1
                                        ");

    $data_q11 = mysqli_fetch_array($q11);
    $DppUangMuka = $data_q11['DppTagihanPaymentAtas'];
    $PersenUangMuka = ($DppUangMuka / $TotalDpp) * 100;

    //MENGEAMBIL DATA JUMLAH URUTAN PAYMENT NUMBER
    $q14 = mysqli_query($koneksi, "SELECT
                                                IdSubkonPayment
                                            FROM
                                                tr_subkon_payment
                                            WHERE
                                                IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                StatusSubPay = 'd' AND
                                                IdOpnameSubkonHd < '" . $IdOpnameSubkonHd . "'
                                        ");
    $JumlahDataPembayaran = mysqli_num_rows($q14);

    //echo 'JumlahDataPembayaran = '.$JumlahDataPembayaran.'<br>';



    //meengambil opname ke berapa dari spk
    $q13 = mysqli_query($koneksi, "SELECT
                                        IdOpnameSubkonHd
                                    FROM
                                        tr_opname_subkon_hd
                                    where
                                        IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                        IdOpnameSubkonHd <= '" . $IdOpnameSubkonHd . "'
                                ");
    $JumlahDataOpname = mysqli_num_rows($q13);


    //mengmabvil detailvalidasi tr_upah_cop
    $q16 = mysqli_query($koneksi, "SELECT
                                            StatusSubkonCop,
                                            ValidateBy,
                                            ValidateDate
                                        FROM
                                            tr_subkon_cop
                                        WHERE
                                            IdOpnameSubkonHd = '" . $IdOpnameSubkonHd . "' AND
                                            IdSpkSubkonHd = '" . $IdSpkSubkonHd . "'
                                        ");
    $adaValidasiCop = mysqli_num_rows($q16);
    $data_q16 = mysqli_fetch_assoc($q16);
    $StatusUpahCop = $data_q16['StatusSubkonCop'];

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
        <title>OP <?php echo $IdOpnameSubkonHd; ?></title>
    </head>

    <body>
        <!-- header -->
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
                                        <h3>OPNAME REPORT</h3>
                                    </div>
                                </div>
                                <div class="row text-center">
                                    <div class="col-sm"><?php echo $ValidasiKata; ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">Vendor Name : </div>
                                    <div class="col-sm text-right"><?php echo $NmSupplier; ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">SPK No : </div>
                                    <div class="col-sm text-right"><?php echo $IdSpkSubkonHd; ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">OPNAME No : </div>
                                    <div class="col-sm text-right"><?php echo $IdOpnameSubkonHd; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- OPNAME REPORT -->
        <section class="content">
            <div class="container-fluid">
                <div class="card collapsed-card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title text-sm">Opname Report</h3>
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
                                            <h3 class="text-bold">OPNAME SUBKON REPORT</h3>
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
                                            <?php echo $IdOpnameSubkonHd; ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-3">

                                        </div>
                                        <div class="col-3 text-muted">
                                            SPK Doc No :
                                        </div>
                                        <div class="col-6 text-right">
                                            <?php echo $IdSpkSubkonHd; ?>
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
                                            Sub Kontraktor :
                                        </div>
                                        <div class="col-6 text-right">
                                            <?php echo $NmSupplier; ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-3">

                                        </div>
                                        <div class="col-3 text-muted">
                                            Pekerjaan :
                                        </div>
                                        <div class="col-6 text-right">
                                            <?php echo $NmPekerjaanSubkonHd; ?>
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
                                </div>
                            </div>

                            <br>

                            <div class="row">
                                <div class="col-12 table-responsive">
                                    <table class="table table-striped table-hover text-sm" style="width: 100%;">
                                        <thead>
                                            <tr style="background-color: #08204d;" class="text-white">
                                                <th>No</th>
                                                <th colspan="2">Pekerjaan</th>
                                                <th class="text-right">Surat Perintah Kerja</th>
                                                <th class="text-right">Sampai Periode Lalu</th>
                                                <th class="text-right">Opname saat ini</th>
                                                <th class="text-right">Sampai Periode terakhir</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            //mengambil data
                                            $no = 1;

                                            $Gt_SubtotalDpp_Last = 0;
                                            $Gt_SubtotalDpp_Opname = 0;

                                            //pajak
                                            $Gt_NilaiPpn_Last = 0;
                                            $Gt_NilaiPph_Last = 0;

                                            $Gt_NilaiPpn_Opname = 0;
                                            $Gt_NilaiPph_Opname = 0;

                                            $q1 = mysqli_query($koneksi, "SELECT
                                                                                            tr_opname_subkon_dt.IdOpnameSubkonDt,
                                                                                            tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                                            tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                                            ms_item_satuan.NmMsItemSat,
                                                                                            tr_spk_subkon_dt.VolLap AS VolSubkonDt,
                                                                                            tr_spk_subkon_dt.DppSatuan,
                                                                                            tr_spk_subkon_dt.IdSpkSubkonDt,
                                                                                            tr_opname_subkon_dt.OpnameVolumeInstall,
                                                                                            tr_spk_subkon_dt.UraianSubkonDt,
                                                                                            tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt,
                                                                                            tr_spk_subkon_dt.TypePekerjaan,
                                                                                            tr_spk_subkon_dt.AllTotalSubkonDt,
                                                                                            tr_spk_subkon_dt.NilaiPpn,
                                                                                            tr_spk_subkon_dt.NilaiPph,
                                                                                            tr_spk_subkon_dt.Urutan,
                                                                                            tr_spk_subkon_dt.IdPpn,
                                                                                            tr_spk_subkon_dt.IdPph
                                                                                        FROM
                                                                                            tr_opname_subkon_dt,
                                                                                            tr_spk_subkon_dt,
                                                                                            ms_item_satuan,
                                                                                            tr_spk_subkon_hd
                                                                                        WHERE
                                                                                            tr_opname_subkon_dt.IdOpnameSubkonHd = '" . $IdOpnameSubkonHd . "' AND
                                                                                            tr_spk_subkon_dt.IdSpkSubkonDt = tr_opname_subkon_dt.IdSpkSubkonDt AND
                                                                                            tr_spk_subkon_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat  AND
                                                                                            tr_spk_subkon_dt.StatusSubkonDt = 'b' AND
                                                                                            tr_spk_subkon_dt.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd
                                                                                        ORDER BY
                                                                                            tr_spk_subkon_dt.TypePekerjaan,
                                                                                            tr_spk_subkon_dt.Urutan
                                                                                            
                                                                                        ");

                                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                                $IdOpnameSubkonDt = $data_q1['IdOpnameSubkonDt'];
                                                $KdPekerjaanSubkonDt = $data_q1['KdPekerjaanSubkonDt'];
                                                $NmPekerjaanSubkonDt = $data_q1['NmPekerjaanSubkonDt'];
                                                $NmMsItemSat = $data_q1['NmMsItemSat'];
                                                $IdSpkSubkonDt = $data_q1['IdSpkSubkonDt'];
                                                $UraianSubkonDt  = $data_q1['UraianSubkonDt'];

                                                $TypePekerjaan = $data_q1['TypePekerjaan'];
                                                $KdMsCoaProjectDt  = $data_q1['KdMsCoaProjectDtSubkonDt'];

                                                $Urutan = $data_q1['Urutan'];

                                                //spk
                                                $Vol_Spk = $data_q1['VolSubkonDt'];
                                                $DppSatuan_Spk = $data_q1['DppSatuan'];
                                                $SubtotalDpp_Spk = $data_q1['AllTotalSubkonDt'];
                                                $Progress_Spk = 100;

                                                //pajak SPK
                                                $NilaiPpn_Spk = $data_q1['NilaiPpn'];
                                                $NilaiPph_Spk = $data_q1['NilaiPph'];

                                                //last
                                                $q2 =  mysqli_query($koneksi, "SELECT
                                                                                                    SUM(tr_opname_subkon_dt.OpnameVolumeInstall) AS LastVolInstall
                                                                                                FROM
                                                                                                    tr_opname_subkon_dt,
                                                                                                    tr_spk_subkon_dt
                                                                                                WHERE
                                                                                                    tr_opname_subkon_dt.IdSpkSubkonDt = '" . $IdSpkSubkonDt . "' AND
                                                                                                    tr_opname_subkon_dt.IdSpkSubkonDt =  tr_spk_subkon_dt.IdSpkSubkonDt AND
                                                                                                    tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "'  AND 
                                                                                                    tr_opname_subkon_dt.IdOpnameSubkonHd != '" . $IdOpnameSubkonHd . "'
                                                                                            ");
                                                $data_q2 = mysqli_fetch_array($q2);
                                                $Vol_Last_cek = $data_q2['LastVolInstall'];

                                                if ($Vol_Last_cek) {
                                                    $Vol_Last = $Vol_Last_cek;
                                                    $Progress_Last = ($Vol_Last / $Vol_Spk) * 100;
                                                } else {
                                                    $Vol_Last = 0;
                                                    $Progress_Last = 0;
                                                }

                                                $SubtotalDpp_Last = $Vol_Last * $DppSatuan_Spk;
                                                $Gt_SubtotalDpp_Last = $Gt_SubtotalDpp_Last + $SubtotalDpp_Last;

                                                //pajak Last
                                                $NilaiPpn_Last = ($Progress_Last * $NilaiPpn_Spk) / 100;
                                                $NilaiPph_Last = ($Progress_Last * $NilaiPph_Spk) / 100;
                                                $Gt_NilaiPpn_Last = $Gt_NilaiPpn_Last + $NilaiPpn_Last;
                                                $Gt_NilaiPph_Last = $Gt_NilaiPph_Last + $NilaiPph_Last;



                                                //opname
                                                $Vol_Opname_cek = $data_q1['OpnameVolumeInstall'];
                                                if ($Vol_Opname_cek) {
                                                    $Vol_Opname = $Vol_Opname_cek;
                                                    $Progress_Opname = ($Vol_Opname / $Vol_Spk) * 100;
                                                } else {
                                                    $Vol_Opname = 0;
                                                    $Progress_Opname = 0;
                                                }

                                                $SubtotalDpp_Opname = ($Vol_Opname * $DppSatuan_Spk);
                                                $Gt_SubtotalDpp_Opname = round($Gt_SubtotalDpp_Opname + $SubtotalDpp_Opname);

                                                //pajak Opname
                                                $NilaiPpn_Opname = ($Progress_Opname * $NilaiPpn_Spk) / 100;
                                                $NilaiPph_Opname = ($Progress_Opname * $NilaiPph_Spk) / 100;
                                                $Gt_NilaiPpn_Opname = $Gt_NilaiPpn_Opname + $NilaiPpn_Opname;
                                                $Gt_NilaiPph_Opname = $Gt_NilaiPph_Opname + $NilaiPph_Opname;



                                                //current
                                                $Vol_Current = $Vol_Last + $Vol_Opname;
                                                $SubtotalDpp_Current = $SubtotalDpp_Last + $SubtotalDpp_Opname;
                                                $Progress_Current = $Progress_Last + $Progress_Opname;
                                                $Gt_SubtotalDpp_Current = $Gt_SubtotalDpp_Last + $Gt_SubtotalDpp_Opname;

                                                //pajak Current
                                                $NilaiPpn_Current = $NilaiPpn_Last + $NilaiPpn_Opname;
                                                $NilaiPph_Current = $NilaiPph_Last + $NilaiPph_Opname;

                                                //jenis Pajak
                                                $IdPpn = $data_q1['IdPpn'];
                                                $qPpn = mysqli_query($koneksi, "SELECT
                                                                                    KetTax AS KetPpn,
                                                                                    KoefDpp 
                                                                                FROM
                                                                                    ms_tax
                                                                                WHERE
                                                                                    ms_tax.IdTax = '" . $IdPpn . "'
                                                                                ");
                                                $data_qPpn = mysqli_fetch_array($qPpn);
                                                $KetPpn = $data_qPpn['KetPpn'];
                                                $KoefDpp = $data_qPpn['KoefDpp'];
                                                
                                                

                                                $IdPph = $data_q1['IdPph'];
                                                $qPph = mysqli_query($koneksi, "SELECT
                                                                                    KetTax AS KetPph
                                                                                FROM
                                                                                    ms_tax
                                                                                WHERE
                                                                                    ms_tax.IdTax = '" . $IdPph . "'
                                                                                ");
                                                $data_qPph = mysqli_fetch_array($qPph);
                                                $KetPph = $data_qPph['KetPph'];

                                            ?>
                                                <tr>
                                                    <td><?php echo $Urutan; ?></td>
                                                    <td>
                                                        <b>
                                                            <quote class="text-warning"><?php echo strtoupper($TypePekerjaan); ?></quote>
                                                        </b><br>
                                                        <b><?php echo $KdPekerjaanSubkonDt . ' - ' . $NmPekerjaanSubkonDt; ?></b><br><br>
                                                        <quote class="text-muted small"><?php echo $UraianSubkonDt; ?></quote>
                                                    </td>
                                                    <td class="text-right">
                                                        vol<br>
                                                        <quote class="text-muted">Unit Price</quote><br>
                                                        Subtotal(DPP)<br>
                                                        Progress<br>
                                                        <br>
                                                        <quote class="text-success"><?php echo $KetPpn; ?></quote><br>
                                                        <quote class="text-danger"><?php echo $KetPph; ?></quote>
                                                    </td>


                                                    <!-- spk -->
                                                    <td class="text-right">
                                                        <?php echo $Vol_Spk; ?><br>
                                                        <quote class="text-muted"><?php echo number_format($DppSatuan_Spk, 2, ',', '.'); ?></quote><br>
                                                        <?php echo number_format($SubtotalDpp_Spk, 2, ',', '.'); ?><br>
                                                        <?php echo $Progress_Spk; ?> % <br>
                                                        <br>
                                                        <quote class="text-success"><?php echo number_format($NilaiPpn_Spk, 2, ',', '.'); ?></quote><br>
                                                        <quote class="text-danger"><?php echo number_format($NilaiPph_Spk, 2, ',', '.'); ?></quote>
                                                    </td>


                                                    <!-- Last -->
                                                    <td class="text-right">
                                                        <?php echo $Vol_Last; ?><br>
                                                        <quote class="text-muted"><?php echo number_format($DppSatuan_Spk, 2, ',', '.'); ?></quote><br>
                                                        <?php echo number_format($SubtotalDpp_Last, 2, ',', '.'); ?><br>
                                                        <?php echo $Progress_Last; ?> %<br>
                                                        <br>
                                                        <quote class="text-success"><?php echo number_format($NilaiPpn_Last, 2, ',', '.'); ?></quote><br>
                                                        <quote class="text-danger"><?php echo number_format($NilaiPph_Last, 2, ',', '.'); ?></quote>
                                                    </td>

                                                    <!-- Opname ini -->
                                                    <td class="text-right">
                                                        <?php echo $Vol_Opname; ?><br>
                                                        <quote class="text-muted"><?php echo number_format($DppSatuan_Spk, 2, ',', '.'); ?></quote><br>
                                                        <?php echo number_format($SubtotalDpp_Opname, 2, ',', '.'); ?><br>
                                                        <?php echo $Progress_Opname; ?> %<br>
                                                        <br>
                                                        <quote class="text-success"><?php echo number_format($NilaiPpn_Opname, 2, ',', '.'); ?></quote><br>
                                                        <quote class="text-danger"><?php echo number_format($NilaiPph_Opname, 2, ',', '.'); ?></quote>
                                                    </td>

                                                    <!-- current -->
                                                    <td class="text-right">
                                                        <?php echo $Vol_Current; ?><br>
                                                        <?php echo number_format($DppSatuan_Spk, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($SubtotalDpp_Current, 2, ',', '.'); ?><br>
                                                        <?php echo $Progress_Current; ?> %<br>
                                                        <br>
                                                        <quote class="text-success"><?php echo number_format($NilaiPpn_Current, 2, ',', '.'); ?></quote><br>
                                                        <quote class="text-danger"><?php echo number_format($NilaiPph_Current, 2, ',', '.'); ?></quote>
                                                    </td>

                                                </tr>
                                            <?php
                                                $no++;
                                            }

                                            $gt_Progress_Last =  ($Gt_SubtotalDpp_Last / $TotalDppHd) * 100;
                                            $gt_Progress_Opname =  ($Gt_SubtotalDpp_Opname / $TotalDppHd) * 100;
                                            $gt_Progress_Current = $gt_Progress_Last + $gt_Progress_Opname;

                                            $Gt_SubtotalDpp_Current = $Gt_SubtotalDpp_Last + $Gt_SubtotalDpp_Opname;

                                            //gt Pajak
                                            $Gt_NilaiPpn_Current = $Gt_NilaiPpn_Last + $Gt_NilaiPpn_Opname;
                                            $Gt_NilaiPph_Current = $Gt_NilaiPph_Last + $Gt_NilaiPph_Opname;

                                            ?>
                                        </tbody>

                                        <foot>
                                            <tr>
                                                <th></th>
                                                <th colspan="2" class="text-right">
                                                    TOTAL (DPP)<br>
                                                    PROGRESS <br>
                                                    <br>
                                                    <quote class="text-success">PPN</quote><br>
                                                    <quote class="text-danger">PPh</quote>
                                                </th>

                                                <!-- SPK -->
                                                <th class='text-right'>
                                                    <?php echo number_format($TotalDppHd, 2, ',', '.'); ?><br>
                                                    <?php echo $Progress_Spk; ?> %<br>
                                                    <br>
                                                    <quote class="text-success"><?php echo number_format($TotalPpn, 2, ',', '.'); ?></quote><br>
                                                    <quote class="text-danger"><?php echo number_format($TotalPph, 2, ',', '.'); ?></quote>
                                                </th>

                                                <!-- Last -->
                                                <th class='text-right'>
                                                    <?php echo number_format($Gt_SubtotalDpp_Last, 2, ',', '.'); ?><br>
                                                    <?php echo $gt_Progress_Last; ?> %<br>
                                                    <br>
                                                    <quote class="text-success"><?php echo number_format($Gt_NilaiPpn_Last, 2, ',', '.'); ?></quote><br>
                                                    <quote class="text-danger"><?php echo number_format($Gt_NilaiPph_Last, 2, ',', '.'); ?></quote>
                                                </th>

                                                <!-- Opname -->
                                                <th class='text-right'>
                                                    <?php echo number_format($Gt_SubtotalDpp_Opname, 2, ',', '.'); ?><br>
                                                    <?php echo $gt_Progress_Opname; ?> % <br>
                                                    <br>
                                                    <quote class="text-success"><?php echo number_format($Gt_NilaiPpn_Opname, 2, ',', '.'); ?></quote><br>
                                                    <quote class="text-danger"><?php echo number_format($Gt_NilaiPph_Opname, 2, ',', '.'); ?></quote>
                                                </th>

                                                <!-- Currnct -->
                                                <th class='text-right'>
                                                    <?php echo number_format($Gt_SubtotalDpp_Current, 2, ',', '.'); ?><br>
                                                    <?php echo $gt_Progress_Current; ?> %<br>
                                                    <br>
                                                    <quote class="text-success"><?php echo number_format($Gt_NilaiPpn_Current, 2, ',', '.'); ?></quote><br>
                                                    <quote class="text-danger"><?php echo number_format($Gt_NilaiPph_Current, 2, ',', '.'); ?></quote>
                                                </th>
                                            </tr>


                                        </foot>
                                    </table>

                                </div>
                            </div>

                            <br><br><br><br>

                            <?php
                            if ($adaValidasiCop == 1) {
                            ?>
                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/OpnameSpk/Report/PrintOut.php?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkSubkonHd . '&detail_3=' . $IdOpnameSubkonHd . '&detail_4=' . $TabWindow); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print Opname</a>
                                    </div>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/OpnameSpk/Report/PrintOut.php?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkSubkonHd . '&detail_3=' . $IdOpnameSubkonHd . '&detail_4=' . $TabWindow); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print Opname</a>

                                        <!--<a class="btn btn-danger col-12 float-right"><i class="fas fa-print"></i> Print Opname ( Will available when COP was validated )</a> -->
                                    </div>
                                </div>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
        </section>



        <!-- CTEDIT NOTE -->
        <section class="content">
            <div class="container-fluid">
                <div class="card collapsed-card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title text-sm">Credit Note Report</h3>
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
                                            <h3 class="text-bold">POTONGAN SUBKON REPORT</h3>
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
                                            <?php echo $IdOpnameSubkonHd; ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-3">

                                        </div>
                                        <div class="col-3 text-muted">
                                            SPK Doc No :
                                        </div>
                                        <div class="col-6 text-right">
                                            <?php echo $IdSpkSubkonHd; ?>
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
                                            Sub Kontraktor :
                                        </div>
                                        <div class="col-6 text-right">
                                            <?php echo $NmSupplier; ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-3">

                                        </div>
                                        <div class="col-3 text-muted">
                                            Pekerjaan :
                                        </div>
                                        <div class="col-6 text-right">
                                            <?php echo $NmPekerjaanSubkonHd; ?>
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
                                </div>
                            </div>

                            <br>

                            <div class="row">
                                <div class="col-12 table-responsive">
                                    <table class="table table-striped table-hover text-sm" style="width: 100%;">
                                        <thead>
                                            <tr style="background-color: #08204d;" class="text-white">
                                                <th>No</th>
                                                <th>Tanggal</th>
                                                <th>Keterangan</th>
                                                <th class="text-right">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $NoCn = 1;
                                            $TotalCreditNote = 0;
                                            $q8 = mysqli_query($koneksi, "SELECT
                                                                                                    IdSubkonCnDt,
                                                                                                    TglSubkonCnDt,
                                                                                                    KetSubkonCnDt,
                                                                                                    TotalSubkonCnDt

                                                                                                FROM
                                                                                                    tr_subkon_cn_dt
                                                                                                WHERE
                                                                                                    IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                                                                    StatusSubkonCnDt = 'c' AND
                                                                                                    OpnamePotong = '" . $IdOpnameSubkonHd . "'                                                  
                                                                                            ");
                                            while ($data_q8 = mysqli_fetch_array($q8)) {
                                                $IdUpahCnDt = $data_q8['IdSubkonCnDt'];
                                                $TglUpahCnDt = $data_q8['TglSubkonCnDt'];
                                                $KetUpahCnDt = $data_q8['KetSubkonCnDt'];
                                                $TotalUpahCnDt = $data_q8['TotalSubkonCnDt'];

                                                $TotalCreditNote = $TotalUpahCnDt + $TotalCreditNote;


                                            ?>
                                                <tr>
                                                    <td><?php echo $NoCn; ?></td>
                                                    <td><?php echo datetoindo($TglUpahCnDt); ?></td>
                                                    <td><?php echo $KetUpahCnDt; ?></td>
                                                    <td class="text-right"><?php echo number_format($TotalUpahCnDt, 2, ',', '.'); ?></td>
                                                </tr>
                                            <?php
                                                $NoCn++;
                                            }
                                            ?>

                                        </tbody>
                                        <foot>
                                            <tr class="text-bold">
                                                <td></td>
                                                <td></td>
                                                <td>Total Credit Note</td>
                                                <td class="text-right"><?php echo number_format($TotalCreditNote, 2, ',', '.'); ?></td>
                                            </tr>
                                        </foot>
                                    </table>
                                </div>
                            </div>

                            <br><br>

                            <?php
                            if ($adaValidasiCop == 1) {
                            ?>
                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/RealFinalSpk/Monitoring/OpnameSpk/Report/PrintOutCNSubkon?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkSubkonHd . '&detail_3=' . $IdOpnameSubkonHd . '&detail_4=' . $TabWindow); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print CN</a>
                                    </div>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class="row no-print">
                                    <div class="col-sm">
                                        <!-- <a class="btn btn-danger col-12 float-right"><i class="fas fa-print"></i> Print CN ( Will available when COP was validated )</a> -->
                                        <a href="Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/RealFinalSpk/Monitoring/OpnameSpk/Report/PrintOutCNSubkon?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkSubkonHd . '&detail_3=' . $IdOpnameSubkonHd . '&detail_4=' . $TabWindow); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print CN</a>

                                    </div>
                                </div>
                            <?php
                            }
                            ?>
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
                        <h3 class="card-title text-sm">Progress Payment Certificate</h3>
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
                                            <?php echo $NmPekerjaanSubkonHd; ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-3">

                                        </div>
                                        <div class="col-3 text-muted">
                                            Work Order No :
                                        </div>
                                        <div class="col-6 text-right">
                                            <?php echo $IdSpkSubkonHd; ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-3">

                                        </div>
                                        <div class="col-3 text-muted">
                                            Work Periode :
                                        </div>
                                        <div class="col-6 text-right">
                                            <?php echo datetoindo($TglMulaiSubkonHd) . ' to ' . datetoindo($TglSelesaiSubkonHd); ?>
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
                                            <?php echo $IdOpnameSubkonHd; ?>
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
                                            <?php echo datetoindo($OpnameApproveDate); ?>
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
                                    Subcontractor :
                                    <address>
                                        <strong><?php echo $NmSupplier; ?></strong><br>
                                        <?php echo $AlmtSupplier; ?><br>
                                        Phone: <?php echo $OfficeTelp; ?><br>
                                        Pic: <?php echo $Pic . ' ( ' . $PicContact . ' )'; ?>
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
                                                                    Max(Rev) As MaxRev
                                                                FROM
                                                                    tr_spk_subkon_hd
                                                                WHERE
                                                                    IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                                    StatusSubkonHd = 'c'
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
                                                                                        TotalDpp AS TotalDpp_Rev,
                                                                                        TotalPpn AS TotalPpn_Rev,
                                                                                        TotalPph AS TotalPph_Rev,
                                                                                        TotalSubkonHd AS TotalSubkonHd_Rev
                                                                                    FROM
                                                                                        tr_spk_subkon_rev_hd
                                                                                    WHERE
                                                                                        RevKe = '" . $i . "' AND
                                                                                        IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                                                        StatusSubkonHd = 'b'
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
                                                        <?php echo number_format($TotalDpp, 2, ',', '.'); ?>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>


                                    <!-- Previous Payments -->
                                    <div class="col-sm table-responsive">
                                        <table class="table table-striped" id="example1">
                                            <thead>
                                                <tr style="background-color: #08204d;" class="text-white text-center">
                                                    <th colspan="5">Previous Payments</th>
                                                </tr>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Payment date</th>
                                                    <th>Description</th>
                                                    <th class='text-right'>Amount(DPP)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                //echo 'IdSpkSubkonHd = ' . $IdSpkSubkonHd . '<br>';
                                                //echo 'IdOpnameSubkonHd = ' . $IdOpnameSubkonHd . '<br>';
                                                //echo 'IdSpkSubkonHd = '.$IdSpkSubkonHd.'<br>';

                                                //cek appa payment ini ada dp
                                                $q121 = mysqli_query($koneksi, "SELECT
                                                                                    IdSubkonPayment,
                                                                                    TagihanPpn AS Ppn_Dp,
                                                                                    TagihanPph AS Pph_Dp
                                                                                FROM
                                                                                    tr_subkon_payment
                                                                                WHERE
                                                                                    TipePembayaran = 1 AND
                                                                                    IdSpkSubkonHd = '" . $IdSpkSubkonHd . "'
                                                                                ");
                                                $AdaDp = mysqli_num_rows($q121);

                                                //jumlahb pemayaran
                                                $NoPrevPay = 1;
                                                $Gt_DppTagihan = 0;
                                                $GtPphPayment = 0;
                                                $GtPpnPayment = 0;
                                                $q12 = mysqli_query($koneksi, "SELECT 
                                                                                    TglSubPay,
                                                                                    DppTagihan,
                                                                                    TotalTagihan AS TotalTagihan_Prev,
                                                                                    TipePembayaran AS TipePembayaran_Prev,
                                                                                    TagihanPph AS TotalPphPayment,
                                                                                    NoReffBayar AS NoReffBayar_Prev,
                                                                                    TagihanPpn AS TotalPpnPayment,
                                                                                    TotalPotonganCn AS TotalPotonganCn_Prev,
                                                                                    BiayaLain AS BiayaLain_Prev
                                                                                FROM
                                                                                    tr_subkon_payment
                                                                                WHERE
                                                                                    IdSpkSubkonHd = '$IdSpkSubkonHd' AND
                                                                                    StatusSubPay = 'd' AND
                                                                                    TipePembayaran not in(1,3) AND
                                                                                    IdOpnameSubkonHd < '$IdOpnameSubkonHd' 
                                                                                    OR
                                                                                    IdSpkSubkonHd = '$IdSpkSubkonHd' AND
                                                                                    StatusSubPay = 'd' AND
                                                                                    TipePembayaran = 1 
                                                                                ");


                                                while ($data_q12 = mysqli_fetch_array($q12)) {
                                                    $TglSubPay = $data_q12['TglSubPay'];
                                                    $DppTagihan = $data_q12['DppTagihan'];
                                                    $TotalTagihan_Prev = $data_q12['TotalTagihan_Prev'];

                                                    $TotalPphPayment  = $data_q12['TotalPphPayment'];
                                                    $GtPphPayment = $GtPphPayment + $TotalPphPayment;

                                                    $TotalPpnPayment  = $data_q12['TotalPpnPayment'];
                                                    $GtPpnPayment = $GtPpnPayment + $TotalPpnPayment;

                                                    $NoReffBayar_Prev = $data_q12['NoReffBayar_Prev'];

                                                    $TotalPotonganCn_Prev  = $data_q12['TotalPotonganCn_Prev'];
                                                    $BiayaLain_Prev  = $data_q12['BiayaLain_Prev'];

                                                    //echo 'TotalPpnPayment = '.$TotalPpnPayment.'<br>';
                                                    //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
                                                    //echo 'IdSupplier = '.$IdSupplier.'<br>';

                                                    //echo '$NoReffBayar_Prev = '.$NoReffBayar_Prev.'<br>';
                                                    //echo '$IdSupplier = '.$IdSupplier.'<br>';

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

                                                    //echo 'TglCashBank = '.$TglCashBank.'<br>';

                                                    $TipePembayaran_Prev = $data_q12['TipePembayaran_Prev'];
                                                    if ($TipePembayaran_Prev == 1) {
                                                        $TipePembayaran_PrevKata = 'Down Payment';
                                                    } else if ($TipePembayaran_Prev == 2) {
                                                        $TipePembayaran_PrevKata = 'Progress Payment';
                                                    }


                                                    $DppMunculDiProgress = $TotalTagihan_Prev - $TotalPotonganCn_Prev - $TotalPpnPayment - $TotalPphPayment - $BiayaLain_Prev;
                                                    $Gt_DppTagihan = $Gt_DppTagihan + $DppMunculDiProgress;

                                                ?>

                                                    <tr>
                                                        <td><?php echo $NoPrevPay; ?></td>
                                                        <td><?php echo datetoindo($TglCashBank); ?></td>
                                                        <td><?php echo $TipePembayaran_PrevKata; ?></td>
                                                        <td class="text-right"><?php echo number_format($DppMunculDiProgress, 2, ',', '.'); ?></td>
                                                    </tr>
                                                <?php
                                                    $NoPrevPay++;
                                                }

                                                //echo 'GtPpnPayment = '.$GtPpnPayment.'<br>';

                                                //deductions
                                                $PengembalianUangMuka = round(($DppUangMuka * $gt_Progress_Opname) / 100);
                                                $NilaiRetensiCop = round(($Retensi * $Gt_SubtotalDpp_Opname) / 100);
                                                $TotalDeduction = round($PengembalianUangMuka + $NilaiRetensiCop); //rubah round


                                                //payment
                                                $PembayaranKotorSaatIni = $Gt_SubtotalDpp_Opname - $TotalDeduction;
                                                $DppNilaiLain =  ($PembayaranKotorSaatIni * $KoefDpp);
                                               

                                                //pajak retensi
                                                $PphRetensi = ($Gt_NilaiPph_Opname * $Retensi) / 100;
                                                //echo '$Gt_NilaiPph_Opname = '.$Gt_NilaiPph_Opname.'<br>';
                                                //echo '$PphRetensi = '.$PphRetensi.'<br>';
                                                
                                                $PpnRetensi = ($Gt_NilaiPpn_Opname * $Retensi) / 100;
                                                //echo '$PphRetensi = '.$PphRetensi.'<br>';
                                                //echo '$PpnRetensi = '.$PpnRetensi.'<br>';

                                                //pajak dari prrevv payment
                                                if ($AdaDp == 0) {
                                                    $PpnAdv = 0;
                                                    $PphAdv = 0;
                                                } else {
                                                    $data_q121 = mysqli_fetch_assoc($q121);
                                                    $Ppn_Dp = $data_q121['Ppn_Dp'];
                                                    $Pph_Dp = $data_q121['Pph_Dp'];

                                                    $PpnAdv =  round(($Ppn_Dp * $gt_Progress_Opname) / 100);
                                                    $PphAdv =  round(($Pph_Dp * $gt_Progress_Opname) / 100);
                                                }


                                                $Ppn_PembayaranSaatIni = round($Gt_NilaiPpn_Opname - $PpnRetensi - $PpnAdv);
                                                
                                                
                                                //echo '$Gt_NilaiPph_Opname = '.$Gt_NilaiPph_Opname.'<br>';
                                                //echo '$PphRetensi = '.$PphRetensi.'<br>';
                                                //echo '$PphAdv = '.$PphAdv.'<br>';

                                                $Pph_PembayaranSaatIni = round($Gt_NilaiPph_Opname - $PphRetensi - $PphAdv);
                                                //echo '$Pph_PembayaranSaatIni = '.$Pph_PembayaranSaatIni.'<br>';

                                                //Total yang ditransfer
                                                



                                                
                                                
                                                
                                                
                                                
                                                //mulai edit dsini
                                                
                                                $PersenPpnNew = (filter_var($KetPpn, FILTER_SANITIZE_NUMBER_INT))/100;
                                                //$NilaiPpnNew = round($DppNilaiLain*$PersenPpnNew);
                                                $NilaiPpnNew = round(
                                                    $DppNilaiLain * $PersenPpnNew,
                                                    0,
                                                    PHP_ROUND_HALF_DOWN
                                                );

                                                $SelisihPpnNew = $Ppn_PembayaranSaatIni - $NilaiPpnNew;
                                                $PembulatanDppLain = $SelisihPpnNew/$PersenPpnNew;
                                                $NewDppLain = round($DppNilaiLain + $PembulatanDppLain);
                                                
                                                
                                                $TotalYangDitrensfer = $PembayaranKotorSaatIni - $TotalCreditNote + $NilaiPpnNew + $Pph_PembayaranSaatIni;
                                                $TotalYangDitrensfer_Bulat = ceil($TotalYangDitrensfer);
                                                $BiayaLainLain = $TotalYangDitrensfer_Bulat - $TotalYangDitrensfer;
                                                

                                                /*
                                                echo '$Ppn_PembayaranSaatIni = '.$Ppn_PembayaranSaatIni.'<br>';
                                                echo '$PersenPpnNew = '.$PersenPpnNew.'<br>';
                                                echo '$NilaiPpnNew = '.$NilaiPpnNew.'<br>';
                                                echo '$SelisihPpnNew = '.$SelisihPpnNew.'<br>';
                                                echo '$PembulatanDppLain = '.$PembulatanDppLain.'<br>';
                                                 echo '$NewDppLain = '.$NewDppLain.'<br>';
                                                 */
                                                
                                                //sampai sini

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
                                                            <div class="col-sm text-right"><?php echo number_format($TotalDpp, 2, ',', '.'); ?></div>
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
                                                            <div class="col-sm text-right"><?php echo $gt_Progress_Opname; ?> %</div>
                                                            <div class="col-sm text-right"><?php echo number_format($Gt_SubtotalDpp_Opname, 2, ',', '.'); ?></div>
                                                        </div>
                                                    </td>
                                                    <td class="text-right align-bottom"><?php echo number_format($Gt_SubtotalDpp_Opname, 2, ',', '.'); ?></td>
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
                                                            <div class="col-sm">Dpp Full</div>
                                                            <div class="col-sm text-right"></div>
                                                            <div class="col-sm text-right"><?php echo number_format(($PembayaranKotorSaatIni), 2, ',', '.'); ?></div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm">Dpp Atas PPN</div>
                                                            <div class="col-sm text-right"></div>
                                                            <div class="col-sm text-right"><?php echo number_format(round($DppNilaiLain), 2, ',', '.'); ?></div>
                                                        </div>


                                                        <div class="row">
                                                            <div class="col-sm"><?php echo $KetPpn; ?></div>
                                                            <div class="col-sm text-right"></div>
                                                            <div class="col-sm text-right"><?php echo number_format(($NilaiPpnNew), 2, ',', '.'); ?></div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm">PPh</div>
                                                            <div class="col-sm text-right"></div>
                                                            <div class="col-sm text-right"><?php echo number_format(($Pph_PembayaranSaatIni), 2, ',', '.'); ?></div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm">Other Deductions</div>
                                                            <div class="col-sm text-right"></div>
                                                            <div class="col-sm text-right"><?php echo number_format(0 - ($TotalCreditNote), 2, ',', '.'); ?></div>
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


                            //echo 'IdOpnameSubkonHd = '.$IdOpnameSubkonHd.'<br>';
                            //echo 'IdSpkSubkonHd = '.$IdSpkSubkonHd.'<br>';
                            //echo 'adaValidasiCop = '.$adaValidasiCop.'<br>';
                            //echo 'ValidateDate = '.$ValidateDate.'<br>';


                            if (in_array('89_y', $ValidasiPost)) {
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
                            } else {
                                if ($StatusUpahCop == 'b') {
                                ?>
                                    <div class="row text-right">
                                        <div class="col-sm">
                                            <i class="fa-solid fa-user-check fa-fade text-success"></i> <?php echo 'Validate By ' . $ValidateBy . ' @ ' . $ValidateDate; ?>
                                        </div>
                                    </div>
                                <?php
                                } else {
                                ?>
                                    <div class="row text-right">
                                        <div class="col-sm text-warning">
                                            <i class="fa-solid fa-triangle-exclamation fa-beat text-warning"></i> Waiting for validation.
                                        </div>
                                    </div>
                            <?php
                                }
                            }
                            ?>

                            <span id="DetailValidasiCopUpah"></span>
                            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailValidasiCopUpah" style="display:none" />

                            <input type="text" value="<?php echo $IdOpnameSubkonHd; ?>" id="IdOpnameUpahHd" readonly hidden>
                            <input type="text" value="<?php echo $IdSpkSubkonHd; ?>" id="IdSpkUpahHd" readonly hidden>
                            <input type="text" value="<?php echo $Gt_SubtotalDpp_Opname; ?>" id="DppTagihan" readonly hidden>
                            <input type="text" value="<?php echo 0 - $PengembalianUangMuka; ?>" id="DppAdv" readonly hidden>
                            <input type="text" value="<?php echo 0 - $NilaiRetensiCop; ?>" id="DppRetensi" readonly hidden>
                            <input type="text" value="<?php echo 0 - $TotalCreditNote; ?>" id="DppCn" readonly hidden>
                            <input type="text" value="<?php echo $NilaiPpnNew; ?>" id="TotalPpn" readonly hidden>
                            <input type="text" value="<?php echo $Pph_PembayaranSaatIni; ?>" id="TotalPph" readonly hidden>
                            <input type="text" value="<?php echo $BiayaLainLain; ?>" id="BiayaLain" readonly hidden>
                            <input type="text" value="<?php echo $TotalYangDitrensfer_Bulat; ?>" id="TotalUpahCop" readonly hidden>

                            <br><br><br><br>


                            <?php
                            if ($adaValidasiCop == 1) {
                            ?>
                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/OpnameSpk/Report/PrintCop?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkSubkonHd . '&detail_3=' . $IdOpnameSubkonHd . '&detail_4=2&detail_10=' . $KoefDpp . '&detail_11=' . $KetPpn); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print COP</a>
                                    </div>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/OpnameSpk/Report/PrintCop?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkSubkonHd . '&detail_3=' . $IdOpnameSubkonHd . '&detail_4=2&detail_10=' . $KoefDpp . '&detail_11=' . $KetPpn); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print COP</a>
                                        <!--<a class="btn btn-danger col-12 float-right"><i class="fas fa-print"></i> Print COP ( Will available when COP was validated )</a> -->
                                    </div>
                                </div>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- KUITANSI -->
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

                                </div>
                                <div class="col-5">

                                </div>
                                <div class="col-4">
                                    <div class="col-12 text-right">
                                        <h4 class="text-bold">
                                            <u>KWITANSI</u><br>
                                            <i>RECEIPT</i>
                                        </h4>

                                        <h5>RCP-<?php echo $IdOpnameSubkonHd; ?></h5>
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
                                    # <?php echo ucwords(terbilang($PembayaranKotorSaatIni + $Ppn_PembayaranSaatIni)); ?> Rupiah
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
                                    Progres Proyek <?php echo $NmProject; ?> Untuk Pekerjaan <?php echo $NmPekerjaanSubkonHd; ?>. <br>
                                    Nomor SPK <?php echo $IdSpkSubkonHd; ?> & Nomor Opname <?php echo $IdOpnameSubkonHd; ?>.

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
                                            <?php echo 'Rp. ' . number_format($PembayaranKotorSaatIni + $NilaiPpnNew, 2, ',', '.'); ?>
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
                                    <?php echo ucwords($NmSupplier); ?>
                                    <hr style="width:100%;text-align:left;margin-right:0;color:gray;background-color:gray; margin-top:0; margin-bottom:0">
                                    <?php echo $Pic; ?>
                                </div>
                            </div>

                            <br> <br><br>

                            <div class="row">
                                <div class="col-sm-12 text-center">
                                    <img src="UploadFile/MasterData/MasterSupplier/TaxId/<?php echo $FotoTaxId; ?>" width="40%" />
                                </div>
                            </div>

                            <br><br><br><br>

                            <?php
                            if ($adaValidasiCop == 1) {
                            ?>
                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/OpnameSpk/Report/PrintKwitansi?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkSubkonHd . '&detail_3=' . $IdOpnameSubkonHd . '&detail_4=2&detail_5=' . ($PembayaranKotorSaatIni) . '&detail_6=' . $NmProject . '&detail_7=' . $NmPekerjaanSubkonHd . '&detail_8=' . $NmSupplier . '&detail_9=' . $Pic . '&detail_10=' . $FotoTaxId . '&detail_11=' . $NilaiPpnNew); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print Kwitasi</a>
                                    </div>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class="row no-print">
                                    <div class="col-sm">
                                        <a href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/OpnameSpk/Report/PrintKwitansi?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkSubkonHd . '&detail_3=' . $IdOpnameSubkonHd . '&detail_4=2&detail_5=' . ($PembayaranKotorSaatIni) . '&detail_6=' . $NmProject . '&detail_7=' . $NmPekerjaanSubkonHd . '&detail_8=' . $NmSupplier . '&detail_9=' . $Pic . '&detail_10=' . $FotoTaxId . '&detail_11=' . $NilaiPpnNew); ?>" rel="noopener" target="_blank" class="btn btn-secondary col-12 float-right"><i class="fas fa-print"></i> Print Kwitasi</a>
                                        <!--<a class="btn btn-danger col-12 float-right"><i class="fas fa-print"></i> Print Kwitasi ( Will available when COP was validated )</a>-->
                                    </div>
                                </div>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
        </section>

    <?php
}
    ?>


    <!-- COP -->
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
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/OpnameSpk/Report/ValidateCopSubkon.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdOpnameUpahHd=' + IdOpnameUpahHd + '&IdSpkUpahHd=' + IdSpkUpahHd + '&DppTagihan=' + DppTagihan + '&DppAdv=' + DppAdv + '&DppRetensi=' + DppRetensi + '&DppCn=' + DppCn + '&TotalPpn=' + TotalPpn + '&TotalPph=' + TotalPph + '&TotalUpahCop=' + TotalUpahCop + '&BiayaLain=' + BiayaLain,
                    success: function(data) {

                        $("#DetailValidasiCopUpah").html(data);
                        $("#loaderIcon-DetailValidasiCopUpah").hide();
                    }
                });
            });
        });
    </script>