<?php
session_start();
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];

$IdProjectAccess = $_SESSION['IdProjectAccess'];
$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/CompressImage.php');

if (!in_array('87_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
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
    $IdSpkSubkonHd = $_GET['detail_2'];
    $IdOpnameSubkonHd = $_GET['detail_3'];
    $TabWindow = $_GET['detail_4'];
    $KoefDpp = $var6['detail_10'];
    $KetPpn = $var6['detail_11'];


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
                                            UserName AS NamaYangInput,
                                            SignFile AS SignFileYangInput
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $InputBy . "' 
                                    ");
    $data_q5 = mysqli_fetch_array($q5);
    $NamaYangInput = $data_q5['NamaYangInput'];
    $SignFileYangInput = $data_q5['SignFileYangInput'];

    //mengambil NamaYangPosting
    $q6 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangPosting,
                                            SignFile AS SignFileYangPosting
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $PostBy . "' 
                                    ");
    $data_q6 = mysqli_fetch_array($q6);
    $NamaYangPosting = $data_q6['NamaYangPosting'];
    $SignFileYangPosting = $data_q6['SignFileYangPosting'];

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
        $Gt_SubtotalDpp_Opname = round($Gt_SubtotalDpp_Opname + $SubtotalDpp_Opname); //ini rubah round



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
    }



    $gt_Progress_Last =  ($Gt_SubtotalDpp_Last / $TotalDppHd) * 100;
    $gt_Progress_Opname =  ($Gt_SubtotalDpp_Opname / $TotalDppHd) * 100;
    $gt_Progress_Current = $gt_Progress_Last + $gt_Progress_Opname;

    $Gt_SubtotalDpp_Current = $Gt_SubtotalDpp_Last + $Gt_SubtotalDpp_Opname;


    //gt Pajak
    $Gt_NilaiPpn_Current = $Gt_NilaiPpn_Last + $Gt_NilaiPpn_Opname;
    $Gt_NilaiPph_Current = $Gt_NilaiPph_Last + $Gt_NilaiPph_Opname;





    //CREDIT NOTE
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
    }

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>OP | <?php echo $IdOpnameSubkonHd; ?></title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <link rel="stylesheet" href="../../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <link rel="stylesheet" href="../../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
        <link rel="stylesheet" href="../../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <script src="../../../../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

        <style>
            @media print {
                .table th {
                    background-color: #08204d !important;
                    -webkit-print-color-adjust: exact;
                }
            }
        </style>

        <!-- kertas print -->
        <style media="print">
            @page {
                size: auto;
            }
        </style>
    </head>

    <body>
        <div class="wrapper">
            <section class="invoice">
                <div class="row">
                    <div class="col-4">
                        <img src="../../../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                    </div>
                    <div class="col-8">
                        <div class="row">
                            <div class="col-12 text-right">
                                <h3 class="text-bold">PROGRESS PAYMENT CERTIFICATE</h3>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2">

                            </div>
                            <div class="col-3 text-muted">
                                Payment Number :
                            </div>
                            <div class="col-7 text-right">
                                <?php echo $JumlahDataPembayaran + 1; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2">

                            </div>
                            <div class="col-3 text-muted">
                                Work Description :
                            </div>
                            <div class="col-7 text-right">
                                <?php echo $NmPekerjaanSubkonHd; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2">

                            </div>
                            <div class="col-3 text-muted">
                                Work Order No :
                            </div>
                            <div class="col-7 text-right">
                                <?php echo $IdSpkSubkonHd; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2">

                            </div>
                            <div class="col-3 text-muted">
                                Work Periode :
                            </div>
                            <div class="col-7 text-right">
                                <?php echo datetoindo($TglMulaiSubkonHd) . ' to ' . datetoindo($TglSelesaiSubkonHd); ?>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-2">

                            </div>
                            <div class="col-3 text-muted">
                                Progress No :
                            </div>
                            <div class="col-7 text-right">
                                <?php echo $JumlahDataOpname; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2">

                            </div>
                            <div class="col-3 text-muted">
                                Progress Doc :
                            </div>
                            <div class="col-7 text-right">
                                <?php echo $IdOpnameSubkonHd; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2">

                            </div>
                            <div class="col-3 text-muted">
                                Progress Periode :
                            </div>
                            <div class="col-7 text-right">
                                <?php echo datetoindo($TglMulaiOpname) . ' to ' . datetoindo($TglSelesaiOpname); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2">

                            </div>
                            <div class="col-3 text-muted">
                                Approve date:
                            </div>
                            <div class="col-7 text-right">
                                <?php echo datetoindo($OpnameApproveDate); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <br>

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

                <!-- table pekerjaan -->
                <div class="row">
                    <!-- Previous Payments -->
                    <div class="col-6">
                        <table class="table table-sm">
                            <thead>
                                <tr style="background-color: #08204d;" class="text-white text-center">
                                    <th colspan="5">Previous Payments</th>
                                </tr>
                                <tr class="text-bold">
                                    <td>No</td>
                                    <td>Payment date</td>
                                    <td>Description</td>
                                    <td class='text-right'>Amount</td>
                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                //echo 'IdSpkSubkonHd = '.$IdSpkSubkonHd.'<br>';
                                //echo 'IdOpnameSubkonHd = '.$IdOpnameSubkonHd.'<br>';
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
                                                                IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                                StatusSubPay = 'd' AND
                                                                TipePembayaran not in(1,3) AND
                                                                IdOpnameSubkonHd < '" . $IdOpnameSubkonHd . "' 
                                                                OR
                                                                IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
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
                                        <td class="text-right"><?php echo number_format($DppTagihan, 2, ',', '.'); ?></td>
                                    </tr>
                                <?php
                                    $NoPrevPay++;
                                }

                                //echo 'GtPpnPayment = '.$GtPpnPayment.'<br>';
                                //echo 'gt_Progress_Opname = '.$gt_Progress_Opname.'<br>';

                                //deductions
                                $PengembalianUangMuka = round(($DppUangMuka * $gt_Progress_Opname) / 100);
                                $NilaiRetensiCop = round(($Retensi * $Gt_SubtotalDpp_Opname) / 100);
                                $TotalDeduction = round($PengembalianUangMuka + $NilaiRetensiCop); //rubah round


                                //payment
                                $PembayaranKotorSaatIni = $Gt_SubtotalDpp_Opname - $TotalDeduction;
                                


                                //pajak retensi
                                //echo '$Gt_NilaiPph_Opname = '.$Gt_NilaiPph_Opname.'<br>';
                                $PphRetensi = ($Gt_NilaiPph_Opname * $Retensi) / 100;
                                $PpnRetensi = ($Gt_NilaiPpn_Opname * $Retensi) / 100;
                                //echo '$PphRetensi = '.$PphRetensi.'<br>';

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

                                //Total yang ditransfer //oke
                                //echo '$PembayaranKotorSaatIni = '.$PembayaranKotorSaatIni.'<br>';
                                //echo '$TotalCreditNote = '.$TotalCreditNote.'<br>';
                                //echo '$Gt_NilaiPpn_Opname = ' . $Gt_NilaiPpn_Opname . '<br>';
                                //echo '$Gt_NilaiPph_Opname = '.$Gt_NilaiPph_Opname.'<br>';
                                //echo '$PphRetensi = '.$PphRetensi.'<br>';
                                //echo '$PpnRetensi = '.$PpnRetensi.'<br>';
                                //echo '$PpnAdv = '.$PpnAdv.'<br>';
                                //echo '$PphAdv = '.$PphAdv.'<br>';

                                $Ppn_PembayaranSaatIni = round($Gt_NilaiPpn_Opname - $PpnRetensi - $PpnAdv);

                                $Pph_PembayaranSaatIni = round($Gt_NilaiPph_Opname - $PphRetensi - $PphAdv);

                                //Total yang ditransfer
                                



                               
                                
                                
                                $DppNilaiLain =  round($PembayaranKotorSaatIni * $KoefDpp);
                                
                                $PersenPpnNew = (filter_var($KetPpn, FILTER_SANITIZE_NUMBER_INT))/100;
                                $NilaiPpnNew = round($DppNilaiLain*$PersenPpnNew);
                                $SelisihPpnNew = $Ppn_PembayaranSaatIni - $NilaiPpnNew;
                                $PembulatanDppLain = $SelisihPpnNew/$PersenPpnNew;
                                //$DppNilaiLain = round($DppNilaiLainCek + $PembulatanDppLain);
                                
                                $TotalYangDitrensfer = $PembayaranKotorSaatIni - $TotalCreditNote + $NilaiPpnNew + $Pph_PembayaranSaatIni;
                                 $TotalYangDitrensfer_Bulat = ceil($TotalYangDitrensfer);
                                $BiayaLainLain = $TotalYangDitrensfer_Bulat - $TotalYangDitrensfer;

                                ?>

                            </tbody>
                            <tfoot>
                                <tr class="text-bold">
                                    <td colspan="3">TOTAL(exclude taxes)</td>
                                    <td class="text-right"><?php echo number_format($Gt_DppTagihan, 2, ',', '.'); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="col-6">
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


                        <div class="col-sm">
                            <table class="table table-sm" id="example1">
                                <thead>
                                    <tr style="background-color: #08204d;" class="text-white text-center">
                                        <th colspan="5">Spk History</th>
                                    </tr>
                                    <tr class="text-bold">
                                        <td>No</td>
                                        <td>Description</td>
                                        <td class='text-right'>Amount(DPP)</td>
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





                    </div>


                    <!-- current payment -->
                    <div class="col-12">
                        <table class="table">
                            <thead>
                                <tr style="background-color: #08204d;" class="text-white text-center">
                                    <th colspan="5">Current Payments</th>
                                </tr>
                                <tr class="text-bold">
                                    <td>Description</td>
                                    <td class="text-right">Amount</td>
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
                                    <td></td>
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
                                            <div class="col-sm">PPH</div>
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

                <!-- table tandatangan -->
                <div class="row">
                    <div class="col-sm">
                        <div class="row">
                            <div class="col-sm">
                                Prepared,
                                <br>
                                <br>
                                <img src="../../../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFileYangInput; ?>" width="100px">
                                <br>
                                <b><?php echo $NamaYangInput; ?></b><br><i>Quantity Surveyor</i>
                            </div>

                            <div class="col-sm">
                                Certified,
                                <br>
                                <br>
                                <img src="../../../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFileYangPosting; ?>" width="100px">
                                <br>
                                <b><?php echo $NamaYangPosting ?></b><br><i>Project Manager</i>
                            </div>
                            <div class="col-sm">
                                Authorized,
                                <br>
                                <br>
                                <img src="../../../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFileYangApprove; ?>" width="100px">
                                <br>
                                <b><?php echo $NamaYangApprove; ?></b><br><i>Operational Director</i>
                            </div>
                            <div class="col-sm-2 text-right">
                                <img src="../../../../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdOpnameSubkonHd; ?>"><br>
                                Print @ <?php echo date('l, d-m-Y  H:i:s'); ?>
                            </div>
                        </div>
                    </div>
                </div>






            </section>
        </div>
    </body>






<?php
}
?>