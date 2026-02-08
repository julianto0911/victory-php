<div class="row">
    <?php
    ini_set('session.cookie_lifetime', 0);
    session_start();

    date_default_timezone_set('Asia/Jakarta');
    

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


    // default
    if (!isset($_POST['IdTrRekonHd']) || $_POST['IdTrRekonHd'] == '') {
        $IdTrRekonHd = $IdTrRekonHd; // atau nilai default sesuai kebutuhan
        $TglAwal = $TglAwal;
        $TglAkhir = $TglAkhir;
        $IdMsBank_view = $IdMsBank_Dba;
        $KdCoaDetail_Dba = $KdCoaDetail_Dba;
    } else {
        include('../../../../Connection/DbaConnection.php');
        include('../../../../Library/inc.session.php');
        include('../../../../Function/DateToIndo.php');
        include('../../../../Function/TglMysql_Vuk.php');
        include('../../../../Function/Enkripsi/function.php');
        include('../../../../Function/DatePendek.php');
        include('../../../../Function/DateTigaDigit.php');

        $IdTrRekonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRekonHd']));
        $TglAwal = mysqli_real_escape_string($koneksi, trim($_POST['TglAwal_parse']));
        $TglAkhir = mysqli_real_escape_string($koneksi, trim($_POST['TglAkhir_parse']));
        $IdMsBank_view = mysqli_real_escape_string($koneksi, trim($_POST['IdMsBank_view']));
        $KdCoaDetail_Dba = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetail_parse']));
    }

    /*
    echo 'IdTrRekonHd = ' . $IdTrRekonHd . '<br>';
    echo 'TglAwal = ' . $TglAwal . '<br>';
    echo 'TglAkhir = ' . $TglAkhir . '<br>';
    echo 'IdMsBank_view = ' . $IdMsBank_view . '<br>';
    */

    //BANK STATEMENT
    use Sabberworm\CSS\Property\Selector;

    //REKOR
    $q5 = mysqli_query($koneksi, "SELECT
                                        tr_rekon_rekor.TglRekor AS TglRekor_Right,
                                        tr_rekon_rekor.KetRekor AS KetRekor_Right,
                                        tr_rekon_rekor.PosisiRekor AS PosisiRekor_Right,
                                        tr_rekon_rekor.JumlahRekor AS JumlahRekor_Right,
                                        tr_rekon_rekor.IdRekonRekorDt AS IdRekonRekorDt_Right
                                    FROM
                                        tr_rekon_rekor
                                    WHERE
                                        tr_rekon_rekor.IdTrRekonHd = '$IdTrRekonHd' AND
                                        tr_rekon_rekor.IdRekonRekorDt not in (SELECT IdRekonRekorDt from tr_rekon_gldt) AND
                                        tr_rekon_rekor.IdRekonRekorDt not in (SELECT IdGlDt from tr_rekon_exception where TipeTransaksi = '1')
                                    ");

    $ada_q5 = mysqli_num_rows($q5);
    if ($ada_q5 > 0) {
        $JumlahNyangkut_GL = $ada_q5;
    } else {
        $JumlahNyangkut_GL = 0;
    }

    //GENERAL LEDGER
    $q2 = mysqli_query($koneksi, "SELECT
                                        tr_gl_hd.IdGlHd AS IdGlHd_Left,
                                        tr_gl_dt.IdGlDt AS IdGlDt_Left,
                                        tr_gl_dt.Posisi AS Posisi_Left,
                                        tr_gl_dt.NilaiDt AS NilaiDt_Left,
                                        tr_gl_hd.TglGlHd AS TglGlHd_Left,
                                        tr_gl_hd.NoRef AS NoRef_Left,
                                        tr_gl_hd.KetGlHd AS KetGlHd_Left
                                    FROM
                                        tr_gl_hd,
                                        tr_gl_dt
                                    WHERE
                                        tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                        tr_gl_hd.TglGlHd BETWEEN '$TglAwal' AND '$TglAkhir' AND
                                        tr_gl_dt.KdCoaDetail = '$KdCoaDetail_Dba' AND
                                        tr_gl_hd.StatusGlHd = 'c' AND
                                        tr_gl_dt.IdGlDt not in(SELECT IdGlDt from tr_rekon_gldt) AND
                                        tr_gl_dt.IdGlDt not in(SELECT IdGlDt from tr_rekon_exception where TipeTransaksi = '2')
                                    ORDER BY
                                        tr_gl_hd.TglGlHd;
                                "); //ada tambahkan yang ga ada di void

    $ada_q2 = mysqli_num_rows($q2);
    if ($ada_q2 > 0) {
        $JumlahNyangkut_Stat = $ada_q2;
    } else {
        $JumlahNyangkut_Stat = 0;
    }


    if ($ada_q2 == 0 and $ada_q5 == 0) {
        //mengambil saldo awal dari 
        /*
        $q200 = mysqli_query($koneksi, "SELECT
                                                    JumlahRekor AS SaldoAwal_Final
                                                FROM
                                                    tr_rekon_rekor
                                                WHERE
                                                    IdTrRekonHd = '$IdTrRekonHd' AND
                                                    KetRekor = 'Opening Balance'
                                                ");
        $data_q200 = mysqli_fetch_assoc($q200);
        $SaldoAwal_Final = $data_q200['SaldoAwal_Final'];

        $q201 = mysqli_query($koneksi, "SELECT
                                                    JumlahRekor AS SaldoAkhir_Final
                                                FROM
                                                    tr_rekon_rekor
                                                WHERE
                                                    IdTrRekonHd = '$IdTrRekonHd' AND
                                                    KetRekor = 'Closing Balance'
                                                ");
        $data_q201 = mysqli_fetch_assoc($q201);
        $SaldoAkhir_Final = $data_q201['SaldoAkhir_Final'];
        */

        $SaldoMove_Final =  $SaldoAwal - $SaldoAkhir;


        echo 'No Mismatch Data.';


        if ($StatusRekonHd_Dba == 'b') {
            echo '  <div class="col d-flex justify-content-center">';
            echo '    <a data-toggle="modal" data-target="#Form_FinalRekor" onclick="FinalRekor();" class="btn btn-outline-success btn-lg col-3">Finalize</a>';
            echo '  </div>';
        }




        echo '<input type = "number" id="JumlahNyangkut_GL" value="' . $JumlahNyangkut_GL . '" hidden>';
        echo '<input type = "number" id="JumlahNyangkut_Stat" value="' . $JumlahNyangkut_Stat . '" hidden>';

        echo '<input type = "text" id="SaldoAwal_Final" value="' . number_format($SaldoAwal, 2, ',', '.') . '" hidden>';
        echo '<input type = "text" id="SaldoAkhir_Final" value="' . number_format($SaldoAkhir, 2, ',', '.') . '" hidden>';
        echo '<input type = "text" id="SaldoMove_Final" value="' . number_format($SaldoMove_Final, 2, ',', '.') . '" hidden>';
    } else {
    ?>

        <!-- BANK STATEMENT -->
        <div class="col-sm">
            <?php
            echo '<div class="card">';
            echo '<div class="card-body text-center text-lg">';
            echo 'BANK STATEMENT';
            echo '</div>';
            echo '</div>';

            $UrutStatement = 1;
            while ($data_q5 = mysqli_fetch_assoc($q5)) {
                $Posisi_Right = $data_q5['PosisiRekor_Right'];
                $TglRekor_Right = $data_q5['TglRekor_Right'];
                $JumlahRekor_Right = $data_q5['JumlahRekor_Right'];
                $KetRekor_Right = $data_q5['KetRekor_Right'];
                $IdRekonRekorDt_Right = $data_q5['IdRekonRekorDt_Right'];

                if ($Posisi_Right == 'D') {
                    $PosisiRightKata = '<span class="badge badge-success text-sm col-sm">IN</span>';
                } else {
                    $PosisiRightKata = '<span class="badge badge-danger text-sm col-sm">OUT</span>';
                }

                if ($KetRekor_Right == 'Opening Balance') {
                    echo '<div class="callout callout-success">';
                } else if ($KetRekor_Right == 'Closing Balance') {
                    echo '<div class="callout callout-danger">';
                } else {
                    echo '<div class="callout callout-warning"  style="height: 200px;">';
                }

                echo '<div class="row">';
                echo '<div class="col-sm">ID : ' . $IdRekonRekorDt_Right . '<br>' . DateTigaDigit($TglRekor_Right) . '</div>';
                echo '<div class="col-sm-5">' . $KetRekor_Right . '</div>';
                echo '<div class="col-sm-1 text-center">' . $PosisiRightKata . '</div>';

                echo '
                    <div class="col-sm text-right">' . number_format($JumlahRekor_Right, 2, ',', '.') . '<br><br>   
                        <a data-toggle="modal" data-target="#Form_ManualRekon" onclick="ManualRekon(' . $UrutStatement . ')" class="btn btn-warning btn-xs" title="Statement to Ledger"><i class="fa-solid fa-angles-right"></i></a> 
                        <a data-toggle="modal" data-target="#Form_MasukVoidStat" onclick="MasukVoidStat(' . $UrutStatement . ')" class="btn btn-danger btn-xs" title="Send to void"><i class="fa-brands fa-font-awesome"></i></a>
                    </div>
                ';
                echo '</div>';

                echo '</div>';

                echo '<input name="IdRekonRekorDt_Right_Form-' . $UrutStatement . '" value="' . $IdRekonRekorDt_Right . '" id="IdRekonRekorDt_Right_Form-' . $UrutStatement . '" hidden readonly>';
                echo '<input name="TglRekor_Right_Form-' . $UrutStatement . '" value="' . $TglRekor_Right . '" id="TglRekor_Right_Form-' . $UrutStatement . '" hidden readonly>';
                echo '<input name="KetRekor_Right_Form-' . $UrutStatement . '" value="' . $KetRekor_Right . '" id="KetRekor_Right_Form-' . $UrutStatement . '" hidden readonly>';
                echo '<input name="Posisi_Right_Form-' . $UrutStatement . '" value="' . $Posisi_Right . '" id="Posisi_Right_Form-' . $UrutStatement . '" hidden readonly>';
                echo '<input name="JumlahRekor_Right_Form-' . $UrutStatement . '" value="' . $JumlahRekor_Right . '" id="JumlahRekor_Right_Form-' . $UrutStatement . '" hidden readonly>';


                echo '<input name="JumlahRekorKata_Right_Form-' . $UrutStatement . '" value="' . number_format($JumlahRekor_Right, 2, ',', '.') . '" id="JumlahRekorKata_Right_Form-' . $UrutStatement . '" hidden readonly>';
                echo '<input name="TglRekorKata_Right_Form-' . $UrutStatement . '" value="' . DateToIndo($TglRekor_Right) . '" id="TglRekorKata_Right_Form-' . $UrutStatement . '" hidden readonly>';


                $UrutStatement++;
            }
            ?>

            <input type="number" id="JumlahDataStatment" value="<?php echo $UrutStatement - 1; ?>" name="JumlahDataStatment" hidden readonly>

        </div>


        <!-- GENERAL LEGER-->
        <div class="col-sm">
            <?php
            echo '<div class="card">';
            echo '<div class="card-body text-center text-lg">';
            echo 'GENERAL LEDGER';
            echo '</div>';
            echo '</div>';

            ?>


            <?php
            //======> Mengambil detail transaksi
            $UrutLeft = 1;
            $Gt_Debit = 0;
            $Gt_Credit = 0;


            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                $IdGlDt_Left = $data_q2['IdGlDt_Left'];
                $NilaiDt_Left = $data_q2['NilaiDt_Left'];
                $TglGlHd_Left = $data_q2['TglGlHd_Left'];
                $Posisi_Left = $data_q2['Posisi_Left'];
                $KetGlHd_Left = $data_q2['KetGlHd_Left'];
                $IdGlHd_Left = $data_q2['IdGlHd_Left'];


                if ($Posisi_Left == 'D') {
                    $PosisiKata = '<span class="badge badge-success text-sm col-sm">IN</span>';
                    $Gt_Debit = $Gt_Debit + $NilaiDt_Left;
                } else {
                    $PosisiKata = '<span class="badge badge-danger text-sm col-sm">OUT</span>';
                    $Gt_Credit = $Gt_Credit + $NilaiDt_Left;
                }


                //=====> MENGAMBIL DETAIL TRANSAKSI
                $NoRef_Left = $data_q2['NoRef_Left'];
                $TipeTrans_Left = substr($NoRef_Left, 4, 3);

                //echo 'NoRef_Left = ' . $NoRef_Left . '<br>';
                //echo 'TipeTrans_Left = ' . $TipeTrans_Left . '<br>';



                //MANUAL BILLS
                if ($TipeTrans_Left == 'MVB') {
                    $Ket_Left = 'Pembayaran ';
                    $q100 = mysqli_query($koneksi, "SELECT
                                                        tr_finance_invtagihan.IdTransaksi AS IdTransaksi_Left,
                                                        tr_ncb_hd.IdSupplier AS IdSupplier_Left,
                                                        tr_finance_invtagihan.InvNo AS InvNo_Left
                                                    FROM
                                                        tr_manualbill,
                                                        tr_ncb_hd,
                                                        tr_finance_invtagihan
                                                    WHERE
                                                        tr_manualbill.IdMvb = '$NoRef_Left' AND
                                                        tr_manualbill.NoReffBayar = tr_ncb_hd.IdNcbHd AND
                                                        tr_finance_invtagihan.IdTransaksi = tr_manualbill.IdMvb
                                                    ");

                    $data_q100 = mysqli_fetch_assoc($q100);
                    $IdTransaksi_Left = $data_q100['IdTransaksi_Left'];
                    $IdSupplier_Left = $data_q100['IdSupplier_Left'];
                    $InvNo_Left = $data_q100['InvNo_Left'];
                    $NoReff_Left = '';
                }

                //VOUCHER OUT
                else if ($TipeTrans_Left == 'VCR') {
                    $Ket_Left = 'Pembayaran ';
                    $q100 = mysqli_query($koneksi, "SELECT
                                                        tr_ncb_hd.IdSupplier AS IdSupplier_Left,
                                                        tr_ncb_dt.TipeTrans AS TipeDt_Left,
                                                        tr_ncb_dt.NoDetailTrans AS NoDetailTrans_Left,
                                                        tr_ncb_payment.NoReff AS NoReff_Left
                                                    FROM
                                                        tr_ncb_hd,
                                                        tr_ncb_dt,
                                                        tr_ncb_payment
                                                    WHERE
                                                        tr_ncb_hd.IdMsVoucher = '$NoRef_Left' AND
                                                        tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd  and
                                                        tr_ncb_payment.IdNcbHd = tr_ncb_hd.IdNcbHd
                                                    ");


                    $data_q100 = mysqli_fetch_assoc($q100);
                    $TipeDt_Left = $data_q100['TipeDt_Left'];
                    $NoDetailTrans_Left = $data_q100['NoDetailTrans_Left'];
                    $IdSupplier_Left = $data_q100['IdSupplier_Left'];
                    $NoReff_Left = $data_q100['NoReff_Left'];

                    if ($TipeDt_Left == 'E') {
                        $IdTransaksi_Left = $NoDetailTrans_Left;
                        $InvNo_Left = '';
                    } else {
                        $q103 = mysqli_query($koneksi, "SELECT
                                                                        tr_finance_invtagihan.IdTransaksi AS IdTransaksi_Left,
                                                                        tr_finance_invtagihan.InvNo AS InvNo_Left
                                                                    FROM
                                                                        tr_finance_invtagihan
                                                                    WHERE
                                                                        tr_finance_invtagihan.IdFinInvTag = '$NoDetailTrans_Left'
                                                                    ");

                        $data_q103 = mysqli_fetch_assoc($q103);

                        $IdTransaksi_Left = $data_q103['IdTransaksi_Left'];
                        $InvNo_Left = $data_q103['InvNo_Left'];
                    }
                }

                //CASH IN TRANSIT
                else if ($TipeTrans_Left == 'NCI') {
                    $Ket_Left = 'Pindah Buku ';

                    $q100 = mysqli_query($koneksi, "SELECT
                                                            CashBankTujuan,
                                                            CashBankTujuanDetail,
                                                            BankRefAsal AS NoReff_Left
                                                        FROM
                                                            tr_internaltransfer
                                                        WHERE
                                                            tr_internaltransfer.IdIntTrans = '$NoRef_Left' 
                                                        ");

                    $data_q100 = mysqli_fetch_assoc($q100);
                    $CashBankTujuan = $data_q100['CashBankTujuan'];
                    $CashBankTujuanDetail = $data_q100['CashBankTujuanDetail'];
                    $NoReff_Left = $data_q100['NoReff_Left'];

                    //echo 'CashBankTujuan = ' . $CashBankTujuan;
                    //echo 'CashBankTujuanDetail = ' . $CashBankTujuanDetail;

                    if ($CashBankTujuan == 'bank') {
                        $q102 = mysqli_query($koneksi, "SELECT
                                                            NoRekening,
                                                            KetMsBank
                                                        FROM
                                                            ms_bank
                                                        WHERE
                                                            IdMsBank = '$CashBankTujuanDetail'
                                                    ");
                        $data_q102 = mysqli_fetch_assoc($q102);
                        $NoRekening = $data_q102['NoRekening'];
                        $KetMsBank = $data_q102['KetMsBank'];

                        $NmBank_Left = $KetMsBank . ' - ' . $NoRekening;
                    }

                    $IdTransaksi_Left  = $NoRef_Left;
                    $InvNo_Left = '';
                }

                //FROM INFLOW VOUCHER VIN
                else if ($TipeTrans_Left == 'VIN') {
                    $Ket_Left = 'Penerimaan ';

                    /*
                    $q100 = mysqli_query($koneksi, "SELECT
                                                        tr_ncb_hd.IdSupplier AS IdSupplier_Left,
                                                        tr_ncb_dt.TipeTrans AS TipeDt_Left,
                                                        tr_ncb_dt.NoDetailTrans AS NoDetailTrans_Left,
                                                        tr_invoice_inflow.NoTransaksi AS IdTransaksi_Left,
                                                        tr_invoice_inflow.InvNo AS InvNo_Left
                                                    FROM
                                                        tr_ncb_hd,
                                                        tr_ncb_dt,
                                                        tr_invoice_inflow
                                                    WHERE
                                                        tr_ncb_hd.IdMsVoucher = '$NoRef_Left' AND
                                                        tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                        tr_ncb_dt.NoDetailTrans = tr_invoice_inflow.IdInvInf
                                                    ");
                    */
                    $q100 = mysqli_query($koneksi, "SELECT
                                                        tr_ncb_hd.IdSupplier AS IdSupplier_Left,
                                                        tr_ncb_dt.TipeTrans AS TipeDt_Left,
                                                        tr_ncb_dt.NoDetailTrans AS NoDetailTrans_Left
                                                    FROM
                                                        tr_ncb_hd,
                                                        tr_ncb_dt
                                                    WHERE
                                                        tr_ncb_hd.IdMsVoucher = '$NoRef_Left' AND
                                                        tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd 
                                                    ");

                    $data_q100 = mysqli_fetch_assoc($q100);
                    $TipeDt_Left = $data_q100['TipeDt_Left'];
                    $NoDetailTrans_Left = $data_q100['NoDetailTrans_Left'];
                    $IdSupplier_Left = $data_q100['IdSupplier_Left'];

                    $IdTransaksi_Left = $NoRef_Left;
                    $InvNo_Left = $NoRef_Left;
                    $NoReff_Left = '';
                }

                //JURNAL MANUAL
                else {
                    $Ket_Left = 'Manual Journal ';
                    $IdSupplier_Left = '';
                    $InvNo_Left = ucwords($KetGlHd_Left);
                    $IdTransaksi_Left = $IdGlHd_Left;
                    $NoReff_Left = '';
                }

                //echo 'IdSupplier_Left = ' . $IdSupplier_Left . '<br>';

                //supplier
                if (is_numeric($IdSupplier_Left)) {
                    $q101 = mysqli_query($koneksi, "SELECT
                                                            NmSupplier AS NmSupplier_Left
                                                        FROM
                                                            ms_supplier
                                                        WHERE
                                                            IdSupplier = '$IdSupplier_Left'
                                                    ");
                } else {
                    if ($TipeTrans_Left == 'VIN') {
                        $q101 = mysqli_query($koneksi, "SELECT
                                                                NmCustomer AS NmSupplier_Left
                                                            FROM
                                                                ms_customer
                                                            WHERE
                                                                IdCustomer = '$IdSupplier_Left'
                                                        ");
                    } else {
                        if (strpos($IdSupplier_Left, ',') !== false) {
                            $q101 = false;
                        } else {
                            $q101 = mysqli_query($koneksi, "SELECT
                                                                    NmMandor AS NmSupplier_Left
                                                                FROM
                                                                    ms_mandor
                                                                WHERE
                                                                    IdMandor = '$IdSupplier_Left'
                                                            ");
                        }
                    }
                }
                
                //echo $TipeTrans_Left . ' - ' . $TipeTrans_Left . '<br>';
                
                 if ($q101 == true) {
                    if ($TipeTrans_Left == 'NCI') {
                        $NmSupplier_Left = $NmBank_Left;
                    } else if ($TipeTrans_Left == '') {
                        $NmSupplier_Left = '';
                    } else {
                        $data_q101 = mysqli_fetch_assoc($q101);
                        $NmSupplier_Left = $data_q101['NmSupplier_Left'];
                    }
                } else {
                    if ($TipeTrans_Left == 'VCR') {
                        $NmSupplier_Left = 'Pengisian Petty Cash';
                    }
                }

                
                //echo $IdSupplier_Left . ' - ' . $NmSupplier_Left . '<br>';

                //cek apa ada keywords
                $q3 = mysqli_query($koneksi, "SELECT
                                                    KeywordsRekon
                                                FROM
                                                    ms_vendor_rekon
                                                WHERE
                                                    IdMsVendor = '$IdSupplier_Left' AND
                                                    StatusVendorRekon = 'y'
                                            ");
                $data_q3 = mysqli_fetch_assoc($q3);
                
                if($TipeTrans_Left !='NCI'){
                    if ($data_q3 && isset($data_q3['KeywordsRekon'])) {
                        $KeywordsRekon = 'BMRIIDJA 99102 '.$data_q3['KeywordsRekon'];
                    } else {
                        $KeywordsRekon = 'BMRIIDJA 99102';
                    }
                }
                else {
                    $KeywordsRekon = 'VICTORY UTAMA KARYA Clearing Fee 99102 BMRIIDJA';
                }

               

                
                //echo 'KeywordsRekon = ' . $KeywordsRekon . '<br>';

                //echo 'IdSupplier_Left = ' . $IdSupplier_Left . '<br>';
                $KetGL = $Ket_Left . '<br>' . $IdSupplier_Left . ' - ' . $NmSupplier_Left . ' <br>' . $InvNo_Left . ' <br>' . $IdTransaksi_Left . ' <br>' . $IdGlHd_Left . '<br>' . $KeywordsRekon  . '<br>' . $NoReff_Left;
                $KetGLTampil = $Ket_Left . '<br>' . $IdSupplier_Left . ' - ' . $NmSupplier_Left . ' <br>' . $InvNo_Left . ' <br>' . $IdTransaksi_Left . ' <br>' . $IdGlHd_Left . '<br>' . $NoReff_Left;

                echo '<div class="callout callout-info"  style="height: 200px;">';
                echo '<div class="row">';
            ?>


                <div class="col-sm">
                    <div class="row form-group">
                        <div class="col-sm">
                            <?php echo 'ID : ' . $IdGlDt_Left; ?>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-sm">
                            <div class="input-group date" id="TglGlHdEditWrapper" data-target-input="nearest">
                                <input type="text" class="form-control datepicker-input form-control-sm col-sm-9" data-target="#TglGlHdEditWrapper" id="TglGlHd_Left_view-<?php echo $UrutLeft; ?>" name="TglGlHd_Left_view-<?php echo $UrutLeft; ?>" placeholder="Gl Date" value="<?php echo $TglGlHd_Left; ?>" />
                                <div class="input-group-append" data-target="#TglGlHdEditWrapper" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row form-group">
                        <div class="col-sm">
                            <a data-toggle="modal" data-target="#Form_ManualManyStateToOneGl" onclick="ManualManyStateToOneGl(<?php echo $UrutLeft; ?>)" class="btn btn-info btn-xs" title="Ledger to statement"><i class="fa-solid fa-angles-left"></i></a>
                            <a data-toggle="modal" data-target="#Form_MasukVoid" onclick="MasukVoid(<?php echo $UrutLeft; ?>)" class="btn btn-danger btn-xs" title="Send to void"><i class="fa-brands fa-font-awesome"></i></a>
                        </div>
                    </div>


                    <div class="row form-group">
                        <div class="col-sm">
                            <span id="DetailTglGlHdEdit-<?php echo $UrutLeft; ?>"></span>
                            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTglGlHdEdit-<?php echo $UrutLeft; ?>" style="display:none" />
                        </div>
                    </div>
                </div>


                <?php

                echo '<div class="col-sm-5">' . $KetGLTampil . '</div>';
                echo '<div class="col-sm-1 text-center">' . $PosisiKata . '</div>';
                echo '<div class="col-sm text-right">' . number_format($NilaiDt_Left, 2, ',', '.') . '</div>';
                echo '</div>';
                echo '</div>';

                ?>
                <input type="text" id="IdGlDt_Left_view-<?php echo $UrutLeft; ?>" value="<?php echo $IdGlDt_Left; ?>" name="IdGlDt_Left_view-<?php echo $UrutLeft; ?>" hidden readonly>
                <input type="text" id="NilaiDt_Left_view-<?php echo $UrutLeft; ?>" value="<?php echo $NilaiDt_Left; ?>" name="NilaiDt_Left_view-<?php echo $UrutLeft; ?>" hidden readonly>
                <input type="text" id="Posisi_Left_view-<?php echo $UrutLeft; ?>" value="<?php echo $Posisi_Left; ?>" name="Posisi_Left_view-<?php echo $UrutLeft; ?>" hidden readonly>
                <input type="text" id="KetGL_view-<?php echo $UrutLeft; ?>" value="<?php echo $KetGL; ?>" name="KetGL_view-<?php echo $UrutLeft; ?>" readonly hidden>
                <input type="text" id="IdGlHd_View-<?php echo $UrutLeft; ?>" value="<?php echo $IdGlHd_Left; ?>" name="IdGlHd_View-<?php echo $UrutLeft; ?>" hidden readonly>

                <input type="text" id="NilaiDt_LeftKata_view-<?php echo $UrutLeft; ?>" value="<?php echo number_format($NilaiDt_Left, 2); ?>" name="NilaiDt_LeftKata_view-<?php echo $UrutLeft; ?>" hidden readonly>


                <!-- date picker -->
                <script>
                    $(document).ready(function() {
                        const datetimepicker = new tempusDominus.TempusDominus(document.getElementById('TglGlHd_Left_view-<?php echo $UrutLeft; ?>'), {
                            localization: {
                                dateFormats: {
                                    L: 'yyyy-MM-dd'
                                },
                                ordinal: (n) => n,
                                format: 'L'
                            },
                            display: {
                                viewMode: 'calendar', // Tampilkan hanya kalender
                                buttons: {
                                    today: true,
                                },
                                components: {
                                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                                    year: true,
                                    month: true,
                                    date: true,
                                    clock: false // Nonaktifkan jam
                                }
                            }
                        });

                        // Event listener untuk menangkap perubahan tanggal
                        document.getElementById('TglGlHd_Left_view-<?php echo $UrutLeft; ?>').addEventListener('change', function(event) {
                            const selectedDate = event.target.value; // Ambil tanggal dari value input

                            var TglNew = selectedDate;

                            var IdGlDt_Left_view = $('#IdGlDt_Left_view-<?php echo $UrutLeft; ?>').val();
                            var IdGlHd_View = $('#IdGlHd_View-<?php echo $UrutLeft; ?>').val();
                            var IdTrRekonHd_Final_view = $('#IdTrRekonHd_Final_view').val();


                            $("#loaderIcon-DetailTglGlHdEdit-<?php echo $UrutLeft; ?>").show();

                            $.ajax({
                                cache: false,
                                type: 'POST',
                                url: 'Pages/Finance/BankRekon/NewRecon/DetailTglGlHdEdit.php',
                                data: {
                                    c_TglNew: TglNew,
                                    c_IdGlDt: IdGlDt_Left_view,
                                    c_IdGlHd: IdGlHd_View,
                                    c_IdTrRekonHd: IdTrRekonHd_Final_view
                                }, // Mengirimkan data tanggal
                                success: function(data) {
                                    // Mengupdate konten dengan data yang diterima
                                    $("#DetailTglGlHdEdit-<?php echo $UrutLeft; ?>").html(data);
                                    // Menyembunyikan loader icon setelah sukses
                                    $("#loaderIcon-DetailTglGlHdEdit-<?php echo $UrutLeft; ?>").hide();
                                }
                            });
                        });
                    });
                </script>
            <?php
                $UrutLeft++;
            }


            //GRAND TOTAL
            $GrandTotalDebit = $Gt_Debit + $GtSa_d;
            $GrandTotalCredit =  $Gt_Credit + $GtSa_c;
            $GrandTotalSaldoAkhirCek = $GrandTotalDebit - $GrandTotalCredit;

            if ($GrandTotalSaldoAkhirCek >= 0) {
                $PosisiSaldoAkhir_Left = 'D';
                $GrandTotalSaldoAkhir = $GrandTotalSaldoAkhirCek;
                $PosisiSaldoAwalKata_Left = '<span class="badge badge-success text-sm col-sm">IN</span>';
            } else {
                $PosisiSaldoAkhir_Left = 'C';
                $GrandTotalSaldoAkhir = 0 - $GrandTotalSaldoAkhirCek;
                $PosisiSaldoAwalKata_Left = '<span class="badge badge-danger text-sm col-sm">OUT</span>';
            }

            ?>
            <input type="text" id="JumlahDataGl" value="<?php echo $UrutLeft - 1; ?>" name="JumlahDataGl" hidden>

        </div>
    <?php
    }
    ?>
</div>

<!--
<input type="text" id="IdMsBank_view" value="<?php //echo $IdMsBank_Dba; 
                                                ?>" hidden readonly>
<input type="text" id="Periode_view" value="<?php //echo $Periode_Dba; 
                                            ?>" hidden readonly>
-->

<input type="text" id="IdTrRekonHd_Final_view" value="<?php echo $IdTrRekonHd; ?>" readonly hidden>
<input type="text" id="KdCoaDetail_Manual" value="<?php echo $KdCoaDetail_Dba; ?>" hidden readonly>
<input type="text" id="TglAwal_Manual" value="<?php echo $TglAwal; ?>" hidden readonly>
<input type="text" id="TglAkhir_Manual" value="<?php echo $TglAkhir; ?>" hidden readonly>

<!-- Finalize -->
<script>
    function FinalRekor() {
        $("#PesanError_FinalRekor, #BtnReset_FinalRekor, #Loading_FinalRekor").hide();
        $("#ModalTitle_FinalRekor").html("Finalize Reconcile");
        $('#Form_FinalRekor').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdTrRekonHd_Final_view = $("#IdTrRekonHd_Final_view").val();
        $("#IdTrRekonHdFinal_FinalRekor").val(IdTrRekonHd_Final_view).attr("readonly", "readonly");

        //kontant
        var JumlahNyangkut_GL = $("#JumlahNyangkut_GL").val();
        $("#JumlahNyangkut_GL_FinalRekor").val(JumlahNyangkut_GL).attr("readonly", "readonly");

        var JumlahNyangkut_Stat = $("#JumlahNyangkut_Stat").val();
        $("#JumlahNyangkut_Stat_FinalRekor").val(JumlahNyangkut_Stat).attr("readonly", "readonly");

        var SaldoAwal_Final = $("#SaldoAwal_Final").val();
        $("#SaldoAwal_Final_FinalRekor").val(SaldoAwal_Final).attr("readonly", "readonly");

        var SaldoAkhir_Final = $("#SaldoAkhir_Final").val();
        $("#SaldoAkhir_Final_FinalRekor").val(SaldoAkhir_Final).attr("readonly", "readonly");

        var SaldoMove_Final = $("#SaldoMove_Final").val();
        $("#SaldoMove_Final_FinalRekor").val(SaldoMove_Final).attr("readonly", "readonly");

    }
</script>

<!-- Manual Match 1 statement to many GL-->
<script>
    function ManualRekon(Id) {
        $("#PesanError_ManualRekon, #BtnReset_ManualRekon, #Loading_ManualRekon, #ManyGlToStateDiv").hide();
        $("#ModalTitle_ManualRekon").html("Manual Reconcile");
        $('#Form_ManualRekon').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdRekonRekorDt_Right_Form = $("#IdRekonRekorDt_Right_Form-" + Id).val();
        $("#IdRekonRekorDt_Statement").val(IdRekonRekorDt_Right_Form).attr("readonly", "readonly");

        var TglRekor_Right_Form = $("#TglRekor_Right_Form-" + Id).val();
        $("#TglRekor_Statement").val(TglRekor_Right_Form).attr("readonly", "readonly");

        var TglRekorKata_Right_Form = $("#TglRekorKata_Right_Form-" + Id).val();
        $("#TglRekorKata_Statement").val(TglRekorKata_Right_Form).attr("readonly", "readonly");

        var JumlahRekorKata_Right_Form = $("#JumlahRekorKata_Right_Form-" + Id).val();
        $("#JumlahRekorKata_Statement").val(JumlahRekorKata_Right_Form).attr("readonly", "readonly");

        var Posisi_Right_Form = $("#Posisi_Right_Form-" + Id).val();
        $("#Posisi_Statement").val(Posisi_Right_Form).attr("readonly", "readonly");

        var KetRekor_Right_Form = $("#KetRekor_Right_Form-" + Id).val();
        $("#KetRekor_Statement").val(KetRekor_Right_Form).attr("readonly", "readonly");


        var KdCoaDetail_Manual = $("#KdCoaDetail_Manual").val();
        $("#KdCoaDetailManualForm").val(KdCoaDetail_Manual).attr("readonly", "readonly");

        var TglAwal_Manual = $("#TglAwal_Manual").val();
        $("#TglAwalManualForm").val(TglAwal_Manual).attr("readonly", "readonly");

        var TglAkhir_Manual = $("#TglAkhir_Manual").val();
        $("#TglAkhirManualForm").val(TglAkhir_Manual).attr("readonly", "readonly");


        var JumlahRekor_Right_Form = $("#JumlahRekor_Right_Form-" + Id).val();
        $("#JumlahRekorRight_ManualForm").val(JumlahRekor_Right_Form).attr("readonly", "readonly");


        var IdTrRekonHd_Final_view = $("#IdTrRekonHd_Final_view").val();
        $("#IdTrRekonHd_ManualForm").val(IdTrRekonHd_Final_view).attr("readonly", "readonly");

    }
</script>

<!-- Manual match many statement to 1 GL -->
<script>
    function ManualManyStateToOneGl(UrutLeft) {
        $("#PesanError_ManualManyStateToOneGl, #BtnReset_ManualManyStateToOneGl, #Loading_ManualManyStateToOneGl, #ManyStateToGlDiv").hide();
        $("#ModalTitle_ManualManyStateToOneGl").html("One GL to Many Statement record");
        $('#Form_ManualManyStateToOneGl').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdTrRekonHd_Final_view = $("#IdTrRekonHd_Final_view").val();
        $("#IdTrRekonHd_Gl").val(IdTrRekonHd_Final_view).attr("readonly", "readonly");


        //content
        var IdGlDt_Left_view = $("#IdGlDt_Left_view-" + UrutLeft).val();
        $("#IdGlD_Gl").val(IdGlDt_Left_view).attr("readonly", "readonly");

        var TglGlHd_Left_view = $("#TglGlHd_Left_view-" + UrutLeft).val();
        $("#TglGlHd_Gl").val(TglGlHd_Left_view).attr("readonly", "readonly");

        var NilaiDt_Left_view = $("#NilaiDt_Left_view-" + UrutLeft).val();
        $("#NilaiDt_Gl").val(NilaiDt_Left_view).attr("readonly", "readonly");

        var KetGL_view = $("#KetGL_view-" + UrutLeft).val();
        $("#KetGL_Gl").val(KetGL_view).attr("readonly", "readonly");

        var Posisi_Left_view = $("#Posisi_Left_view-" + UrutLeft).val();
        $("#Posisi_Gl").val(Posisi_Left_view).attr("readonly", "readonly");

        var NilaiDt_LeftKata_view = $("#NilaiDt_LeftKata_view-" + UrutLeft).val();
        $("#NilaiDtKata_Gl").val(NilaiDt_LeftKata_view).attr("readonly", "readonly");


        //other
        var KdCoaDetail_Manual = $("#KdCoaDetail_Manual").val();
        $("#KdCoaDetail_Gl").val(KdCoaDetail_Manual).attr("readonly", "readonly");

        var TglAwal_Manual = $("#TglAwal_Manual").val();
        $("#TglAwal_Gl").val(TglAwal_Manual).attr("readonly", "readonly");

        var TglAkhir_Manual = $("#TglAkhir_Manual").val();
        $("#TglAkhir_Gl").val(TglAkhir_Manual).attr("readonly", "readonly");

        var JumlahDataGl = $("#JumlahDataGl").val();
        $("#JumlahDataGl_Gl").val(JumlahDataGl).attr("readonly", "readonly");

        var IdMsBank_view = $("#IdMsBank_view").val();
        $("#IdMsBank_Gl").val(IdMsBank_view).attr("readonly", "readonly");

        var IdGlHd_View = $("#IdGlHd_View-" + UrutLeft).val();
        $("#IdGlHd_Gl").val(IdGlHd_View).attr("readonly", "readonly");



    }
</script>

<!-- void GL-->
<script>
    function MasukVoid(Id) {
        $("#PesanError_MasukVoid, #BtnReset_MasukVoid, #Loading_MasukVoid").hide();
        $("#ModalTitle_MasukVoid").html("Add to exception list");
        $('#Form_MasukVoid').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdTrRekonHd_Final_view = $("#IdTrRekonHd_Final_view").val();
        $("#IdTrRekonHdFinal_FormMasukVoid").val(IdTrRekonHd_Final_view).attr("readonly", "readonly");

        //contetn
        var IdGlDt_Left_view = $("#IdGlDt_Left_view-" + Id).val();
        $("#IdGlD_Gl_FormMasukVoid").val(IdGlDt_Left_view).attr("readonly", "readonly");

        var TglGlHd_Left_view = $("#TglGlHd_Left_view-" + Id).val();
        $("#TglGlHd_Gl_FormMasukVoid").val(TglGlHd_Left_view).attr("readonly", "readonly");

        var NilaiDt_Left_view = $("#NilaiDt_Left_view-" + Id).val();
        $("#NilaiDt_Gl_FormMasukVoid").val(NilaiDt_Left_view).attr("readonly", "readonly");

        var KetGL_view = $("#KetGL_view-" + Id).val();
        $("#KetGL_Gl_FormMasukVoid").val(KetGL_view).attr("readonly", "readonly");

        var Posisi_Left_view = $("#Posisi_Left_view-" + Id).val();
        $("#Posisi_Gl_FormMasukVoid").val(Posisi_Left_view).attr("readonly", "readonly");

        var NilaiDt_LeftKata_view = $("#NilaiDt_LeftKata_view-" + Id).val();
        $("#NilaiDtKata_Gl_FormMasukVoid").val(NilaiDt_LeftKata_view).attr("readonly", "readonly");

        var NilaiDt_Left_view = $("#NilaiDt_Left_view-" + Id).val();
        $("#NilaiDt_FormMasukVoid").val(NilaiDt_Left_view).attr("readonly", "readonly");



    }
</script>

<!-- void Stat-->
<script>
    function MasukVoidStat(Id) {
        $("#PesanError_MasukVoidStat, #BtnReset_MasukVoidStat, #Loading_MasukVoidStat").hide();
        $("#ModalTitle_MasukVoidStat").html("Add to Statement exception list");
        $('#Form_MasukVoidStat').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdTrRekonHd_Final_view = $("#IdTrRekonHd_Final_view").val();
        $("#IdTrRekonHdFinal_FormMasukVoidStat").val(IdTrRekonHd_Final_view).attr("readonly", "readonly");

        //contetn
        var IdRekonRekorDt_Right_Form = $("#IdRekonRekorDt_Right_Form-" + Id).val();
        $("#IdGlD_Gl_FormMasukVoidStat").val(IdRekonRekorDt_Right_Form).attr("readonly", "readonly");

        var TglRekor_Right_Form = $("#TglRekor_Right_Form-" + Id).val();
        $("#TglGlHd_Gl_FormMasukVoidStat").val(TglRekor_Right_Form).attr("readonly", "readonly");


        var KetRekor_Right_Form = $("#KetRekor_Right_Form-" + Id).val();
        $("#KetGL_Gl_FormMasukVoidStat").val(KetRekor_Right_Form).attr("readonly", "readonly");

        var Posisi_Right_Form = $("#Posisi_Right_Form-" + Id).val();
        $("#Posisi_Gl_FormMasukVoidStat").val(Posisi_Right_Form).attr("readonly", "readonly");

        var JumlahRekorKata_Right_Form = $("#JumlahRekorKata_Right_Form-" + Id).val();
        $("#NilaiDtKata_Gl_FormMasukVoidStat").val(JumlahRekorKata_Right_Form).attr("readonly", "readonly");

        var JumlahRekor_Right_Form = $("#JumlahRekor_Right_Form-" + Id).val();
        $("#NilaiDt_FormMasukVoidStat").val(JumlahRekor_Right_Form).attr("readonly", "readonly");

    }
</script>