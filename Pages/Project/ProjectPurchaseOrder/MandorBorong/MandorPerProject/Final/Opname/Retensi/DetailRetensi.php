<?php session_start(); ?>
<div id='DetailRetensi_div'>
    <?php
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

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');


    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if ($NilaiValidasi == 1) {
        $IdProjectDefault_FormAddRetensi = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddRetensi']));
        $IdSpkUpahHdDefault_FormAddRetensi = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHdDefault_FormAddRetensi']));
        $TabWindowDefault_FormAddRetensi = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormAddRetensi']));


        //====== SPK
        $q2 = mysqli_query($koneksi, "SELECT
                                        tr_spk_upah_hd.DppSpk AS TotalDppSpk,
                                        tr_spk_upah_hd.NilaiPph AS TotalPphSpk,
                                        tr_spk_upah_hd.TotalSpk,
                                        tr_spk_upah_hd.NilaiPpn AS TotalPpnSpk
                                        FROM
                                        tr_spk_upah_hd
                                        WHERE
                                        tr_spk_upah_hd.IdSpkUpahHd  = '" . $IdSpkUpahHdDefault_FormAddRetensi . "' AND
                                        tr_spk_upah_hd.IdProject = '" . $IdProjectDefault_FormAddRetensi . "' AND
                                        StatusSpkUpahHd = 'd'
                                        ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $TotalDppSpk = $data_q2['TotalDppSpk'];
        $TotalPphSpk  = $data_q2['TotalPphSpk'];
        $TotalSpk  = $data_q2['TotalSpk'];
        $TotalPpnSpk = $data_q2['TotalPpnSpk'];


        //======= KASBON
        $q1 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_upah_payment.TotalTagihan) AS TotalTagihan_Kasbon
                                        FROM
                                            tr_upah_payment
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHdDefault_FormAddRetensi . "' AND
                                            tr_upah_payment.StatusUpahPay = 'd' AND
                                            tr_upah_payment.TipePembayaran = '3'
                                        ");

        $data_q1 = mysqli_fetch_assoc($q1);
        $TotalTagihan_Kasbon = $data_q1['TotalTagihan_Kasbon'];




        //===== PROGRESS
        $q3 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_upah_payment.DppTagihan) AS DppTagihan_Retensi,
                                            SUM(tr_upah_payment.TotalPotonganCn) AS TotalPotonganCn_Retensi,
                                            SUM(tr_upah_payment.TotalTagihan) AS TotalTagihan_Retensi,
                                            SUM(tr_upah_payment.DppRetensi) AS DppRetensi_Retensi
                                        FROM
                                            tr_upah_payment
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHdDefault_FormAddRetensi . "' AND
                                            tr_upah_payment.StatusUpahPay = 'd' AND
                                            tr_upah_payment.TipePembayaran = '2'
                                        ");
        $data_q3 = mysqli_fetch_assoc($q3);


        //mengambil nilai pph progress
        $q5 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_upah_payment.TagihanPpn) AS TagihanPpn_Retensi,
                                            SUM(tr_upah_payment.TagihanPph) AS TagihanPph_Retensi
                                        FROM
                                            tr_upah_payment
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHdDefault_FormAddRetensi . "' AND
                                            tr_upah_payment.StatusUpahPay = 'd' 
                                        ");
        $data_q5 = mysqli_fetch_assoc($q5);
        $TagihanPph_Retensi = $data_q5['TagihanPph_Retensi'];
        $TagihanPpn_Retensi = $data_q5['TagihanPpn_Retensi'];


        $TotalPotonganCn_Retensi = $data_q3['TotalPotonganCn_Retensi'];
        $TotalTagihan_Retensi = $data_q3['TotalTagihan_Retensi'];
        $DppRetensi_Retensi  = $data_q3['DppRetensi_Retensi'];

        $DppTagihan_Retensi_kotor = $data_q3['DppTagihan_Retensi'];
        $DppTagihan_Retensi =  $DppTagihan_Retensi_kotor  - $DppRetensi_Retensi;

        //echo '$DppTagihan_Retensi = ' . $DppTagihan_Retensi . '<br>';

        //==== retensi payout
        $DppRetensi = $TotalDppSpk - $DppTagihan_Retensi;
        $PphRetensi = $TotalPphSpk - $TagihanPph_Retensi;
        $PpnRetensi = $TotalPpnSpk - $TagihanPpn_Retensi;


        $KasbonRetensi = 0 - ($TotalTagihan_Kasbon - $TotalPotonganCn_Retensi);
        $TotalPayOut_ganjil = $DppRetensi + $PphRetensi + $KasbonRetensi + $PpnRetensi;

        //echo 'TotalTagihan_Kasbon = ' . $TotalTagihan_Kasbon . '<br>';
        //echo 'TotalPotonganCn_Retensi = ' . $TotalPotonganCn_Retensi . '<br>';
        //echo '$KasbonRetensi = ' . $KasbonRetensi . '<br>';

        $TotalPayOut = ceil($TotalPayOut_ganjil);
        $BiayaLain =  $TotalPayOut -  $TotalPayOut_ganjil;


        //==== validasi
        $ProgressPayment =  $DppTagihan_Retensi / $TotalDppSpk;

        //=== cek progress opname 100%
        $Selisih1 = $TotalDppSpk -  $DppTagihan_Retensi_kotor;
        //echo 'TotalDppSpk = ' . $TotalDppSpk . '<br>';
        //echo 'DppTagihan_Retensi_kotor = ' . $DppTagihan_Retensi_kotor . '<br>';

        //echo '$ProgressPayment = ' . $ProgressPayment . '<br>';

        //echo '$DppTagihan_Retensi = ' . $DppTagihan_Retensi . '<br>';
        //echo '$TotalDppSpk = ' . $TotalDppSpk . '<br>';

        //echo '$ProgressPayment = ' . $ProgressPayment . '<br>';

        if ($ProgressPayment >= 0.94) {
            if ($Selisih1 > 10 or $Selisih1 < -10) {
                echo '<i class="text-warning">Progress opname anda belum mencapai 100% atau retensi untuk spk ini sudah pernah dibuat</i>';
            } else {
                //progress == 100%
                //mengaambil kasbon tersisa
                $q3 = mysqli_query($koneksi, "SELECT
                                                SUM(tr_upah_cn_dt.TotalUpahCnDt) AS TotalKasbon
                                            FROM
                                                tr_upah_cn_dt
                                            WHERE
                                                tr_upah_cn_dt.IdSpkUpahHd = '" . $IdSpkUpahHdDefault_FormAddRetensi . "' AND
                                                tr_upah_cn_dt.StatusUpahCnDt = 'b'
                                            ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $TotalKasbon = $data_q3['TotalKasbon'];
                $SisaKasbon = $TotalKasbon - $TotalBayarKasbon;

                //echo 'TotalKasbon = ' . $TotalKasbon . '<br>';
                //echo 'TotalBayarKasbon = ' . $TotalBayarKasbon . '<br>';
                //echo 'SisaKasbon = ' . $SisaKasbon . '<br>';

                //mengambil sisa pembayara
                $q4 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_upah_payment.DppTagihan) AS  TotalDppPayment,
                                                    SUM(DppRetensi) AS TotalDppRetensiPayment,
                                                    SUM(TagihanPph) AS TotalPphPayment,
                                                    SUM(TagihanPpn) AS TotalPpnPayment
                                                FROM
                                                    tr_upah_payment
                                                WHERE
                                                    tr_upah_payment.IdSpkUpahHd  = '" . $IdSpkUpahHdDefault_FormAddRetensi . "' AND
                                                    tr_upah_payment.StatusUpahPay = 'd' AND
                                                    tr_upah_payment.TipePembayaran = 2 
                                            ");
                $data_q4 = mysqli_fetch_assoc($q4);
                $TotalDppPayment = $data_q4['TotalDppPayment'];
                $TotalDppRetensiPayment = $data_q4['TotalDppRetensiPayment'];
                $TotalNetDppPayment = $TotalDppSpk - ($TotalDppPayment + $TotalDppRetensiPayment); //net DPP sisa retensi

                //pph
                $TotalPphPayment = $data_q4['TotalPphPayment'];
                $TotalNetPphPayment = $TotalPphSpk - $TotalPphPayment;

                //ppn
                $TotalPpnPayment = $data_q4['TotalPpnPayment'];
                $TotalNetPpnPayment = $TotalPpnSpk - $TotalPpnPayment;

                $TotalBayarBruto = $TotalNetDppPayment + $TotalNetPphPayment;
                $TotalBayarNetto = $TotalBayarBruto - $SisaKasbon;




                $TotalBayarNetto_Bulat = ceil($TotalBayarNetto);
                $Misc = $TotalBayarNetto_Bulat - $TotalBayarNetto;





    ?>
                <div class="row text-bold">
                    <div class="col-sm text-left ">
                        Desc
                    </div>
                    <div class="col-sm text-right ">
                        DPP
                    </div>
                    <div class="col-sm text-right">
                        PPN
                    </div>
                    <div class="col-sm text-right">
                        PPH
                    </div>
                    <div class="col-sm text-right">
                        Kasbon
                    </div>
                    <div class="col-sm text-right">
                        Amount
                    </div>
                </div>

                <!-- SPK -->
                <div class="row">
                    <div class="col-sm text-left ">
                        SPK
                    </div>
                    <div class="col-sm text-right ">
                        <?php echo number_format($TotalDppSpk, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalPpnSpk, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalPphSpk, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        -
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalSpk, 2, ',', '.'); ?>
                    </div>
                </div>

                <!-- KASBON -->
                <div class="row">
                    <div class="col-sm text-left ">
                        Kasbon
                    </div>
                    <div class="col-sm text-right ">
                        -
                    </div>
                    <div class="col-sm text-right ">
                        -
                    </div>
                    <div class="col-sm text-right">
                        -
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalTagihan_Kasbon, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalTagihan_Kasbon, 2, ',', '.'); ?>
                    </div>
                </div>

                <!-- Progress -->
                <div class="row">
                    <div class="col-sm text-left ">
                        Progress + Dp
                    </div>
                    <div class="col-sm text-right ">
                        <?php echo number_format($DppTagihan_Retensi, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalPpnPayment, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TagihanPph_Retensi, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalPotonganCn_Retensi, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalTagihan_Retensi, 2, ',', '.'); ?>
                    </div>
                </div>


                <br>

                <!-- Retensi -->
                <div class="row border border-warning">
                    <div class="col-sm text-left ">
                        Retensi<br>
                        Misc <br>
                        Total PayOut
                    </div>
                    <div class="col-sm text-right ">
                        <?php echo number_format($DppRetensi, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($PpnRetensi, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($PphRetensi, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($KasbonRetensi, 2, ',', '.'); ?>
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalPayOut_ganjil, 2, ',', '.'); ?><br>
                        <?php echo number_format($BiayaLain, 2, ',', '.'); ?><br>
                        <?php echo number_format($TotalPayOut, 2, ',', '.'); ?>
                    </div>
                </div>

                <input type="number" id="TotalNetDppPayment" value="<?php echo $DppRetensi; ?>" readonly hidden>
                <input type="number" id="TotalNetPphPayment" value="<?php echo $PphRetensi; ?>" readonly hidden>
                <input type="number" id="SisaKasbon" value="<?php echo 0 - $KasbonRetensi; ?>" readonly hidden>
                <input type="number" id="TotalBayarNetto" value="<?php echo $TotalPayOut; ?>" readonly hidden>



    <?php
                /*
                echo 'TotalNetPphPayment = ' . $TotalNetPphPayment . '<br>';
                echo 'TotalPphSpk = ' . $TotalPphSpk . '<br>';
                echo 'TotalPphPayment = ' . $TotalPphPayment . '<br>';
                echo 'TotalDppPayment = ' . $TotalDppPayment . '<br>';
                echo 'TotalDppRetensiPayment = ' . $TotalDppRetensiPayment . '<br>';
                echo 'TotalNetDppPayment = ' . $TotalNetDppPayment . '<br>';
                echo 'TotalDppSpk = ' . $TotalDppSpk . '<br>';
                echo 'TotalDppOpname = ' . $TotalDppOpname . '<br>';
                echo 'IdProjectDefault_FormAddRetensi = ' . $IdProjectDefault_FormAddRetensi . '<br>';
                echo 'IdSpkUpahHdDefault_FormAddRetensi = ' . $IdSpkUpahHdDefault_FormAddRetensi . '<br>';
                echo 'TabWindowDefault_FormAddRetensi = ' . $TabWindowDefault_FormAddRetensi . '<br>';
                echo 'TotalBayarKasbon = ' . $TotalBayarKasbon . '<br>';
                echo 'TotalKasbon = ' . $TotalKasbon . '<br>';
                echo 'SisaKasbon = ' . $SisaKasbon . '<br>';
                */
            }
        } else {
            //payment belum 95%
            echo '<i class="text-warning">Payment belum mencapai 95%</i>';
        }
    }
    ?>
</div>