<?php
//===========> HEADER INFO
$q1 = mysqli_query($koneksi, "SELECT
                                    tr_rekon_hd.Periode AS Periode_Dba,
                                    tr_rekon_hd.IdMsBank AS IdMsBank_Dba,
                                    StatusRekonHd AS StatusRekonHd_Dba,
                                    ms_bank.NmMsBank AS NmMsBank_Dba,
                                    ms_bank.NoRekening AS NoRekening_Dba,
                                    ms_bank.KetMsBank AS KetMsBank_Dba,
                                    ms_bank.KdCoaDetail AS KdCoaDetail_Dba,
                                    mscoa4_detail.NmCoaDetail  AS NmCoaDetail_Dba
                                FROM
                                    tr_rekon_hd,
                                    ms_bank,
                                    mscoa4_detail
                                WHERE
                                    tr_rekon_hd.IdTrRekonHd = '$IdTrRekonHd' AND
                                    tr_rekon_hd.IdMsBank = ms_bank.IdMsBank  AND
                                    mscoa4_detail.KdCoaDetail = ms_bank.KdCoaDetail
                                ");

$data_q1 = mysqli_fetch_assoc($q1);
$Periode_Dba = $data_q1['Periode_Dba'];
$IdMsBank_Dba = $data_q1['IdMsBank_Dba'];
$StatusRekonHd_Dba = $data_q1['StatusRekonHd_Dba'];
$NmMsBank_Dba  = $data_q1['NmMsBank_Dba'];
$NoRekening_Dba  = $data_q1['NoRekening_Dba'];
$KetMsBank_Dba = $data_q1['KetMsBank_Dba'];
$KdCoaDetail_Dba = $data_q1['KdCoaDetail_Dba'];
$NmCoaDetail_Dba  = $data_q1['NmCoaDetail_Dba'];



if ($StatusRekonHd_Dba == 'a') {
    $StatusKata_Dba = '<i class="fa-solid fa-lock-open text-success"></i> Open';
} else if ($StatusRekonHd_Dba == 'b') {
    $StatusKata_Dba = '<i class="fa-solid fa-lock-open text-warning"></i> Matching Processing';
} else if ($StatusRekonHd_Dba == 'c') {
    $StatusKata_Dba = '<i class="fa-solid fa-lock text-danger"></i> Completed';
}

$PecahPeriode = explode("-", $Periode_Dba);
$PeriodeFilter = $PecahPeriode[1] . '-' . $PecahPeriode[0];

$TglAwal = $PeriodeFilter . '-01';
$TglAkhir = date('Y-m-t', strtotime("$PeriodeFilter-01"));


echo '<input id="TglAwal_parse" value="' . $TglAwal . '" hidden>';
echo '<input id="TglAkhir_parse" value="' . $TglAkhir . '" hidden>';
echo '<input id="KdCoaDetail_parse" value="' . $KdCoaDetail_Dba . '" hidden>';


//Saldo awal
/*
$dateTest = DateTime::createFromFormat('m-Y', $Periode_Dba);

$dateTest->modify('-1 month');

$periodeSebelumnya = $dateTest->format('m-Y');
*/


// coba dulu pakai format m-Y
$dateTest = DateTime::createFromFormat('d-m-Y', '01-' . $Periode_Dba);

if ($dateTest) {
    $dateTest->modify('-1 month');
    $periodeSebelumnya = $dateTest->format('m-Y');
    //echo "Periode sebelumnya: " . $periodeSebelumnya; // 02-2025
} else {
    echo "Format periode tidak valid!";
}


$q6 = mysqli_query($koneksi, "SELECT
                                    SaldoAkhir AS SaldoAwal
                                FROM
                                    tr_rekon_sa
                                WHERE
                                    Periode = '$periodeSebelumnya' AND
                                    IdMsBank = '$IdMsBank_Dba' AND
                                    StatusRekonSa = 'b'
                            ");
$data_q6 = mysqli_fetch_assoc($q6);
$SaldoAwal = $data_q6['SaldoAwal'];


//saldo alhir
$q7 = mysqli_query($koneksi, "SELECT
                                    SaldoAkhir AS SaldoAkhir
                                FROM
                                    tr_rekon_sa
                                WHERE
                                    Periode = '$Periode_Dba' AND
                                    IdMsBank = '$IdMsBank_Dba' AND
                                    StatusRekonSa = 'a'
                            ");
$data_q7 = mysqli_fetch_assoc($q7);
$SaldoAkhir = $data_q7['SaldoAkhir'];

?>


<!-- BUTTON CENTER --->
<div class="row">
    <div class="col-sm-1">
        <a href="media?page=d253" class="btn btn-xs btn-secondary col-sm"> <i class="fa-solid fa-backward"></i> Back</a>
    </div>

    <?php
    if ($StatusRekonHd_Dba == 'a' or $StatusRekonHd_Dba == 'b') {
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_DeleteAll" value="Del All" class="btn btn-danger btn-xs col-sm text-white" onclick="return confirm(`Seluruh data pada rekon ini akan dihapus. Data yang sudah dihapus tidak dapat dikembalikan lagi. Setelah berhasil anda akan diarahkan ke halaman utama. Apakah anda yakin akan melajutkan ?`)" />';
        echo '</div>';
    }

    if ($SaldoAwal > 0) {
        //cek apa sudah ada statement yang diupload
        $q8 = mysqli_query($koneksi, "SELECT
                                            IdRekonRekorDt
                                        FROM
                                            tr_rekon_rekor
                                        WHERE
                                            IdTrRekonHd = '$IdTrRekonHd'
                                    ");
        $ada_q8 = mysqli_num_rows($q8);
        if ($ada_q8 == 0) {
            echo '<div class="col-sm-2">';
            echo '<a data-toggle="modal" data-target="#Form_UploadRekor" onclick="UploadRekor();" class="btn btn-outline-info btn-xs col-sm">Upload Statement</a>';
            echo '</div>';
        } else {
            if ($StatusRekonHd_Dba != 'c') {
                echo '<div class="col-sm-2">';
                echo '<a  class="btn btn-outline-info btn-xs col-sm disabled">Upload Statement</a>';
                echo '</div>';
            }
        }

        if ($StatusRekonHd_Dba == 'a') {
            echo '<div class="col-sm-2">';
            echo '<a data-toggle="modal" data-target="#Form_ResetRekor" onclick="ResetRekor();" class="btn btn-outline-danger btn-xs col-sm">Reset Statement</a>';
            echo '</div>';
        }

        if ($StatusRekonHd_Dba == 'a') {
            echo '<div class="col-sm-2">';
            echo '<input type="submit" name="Save_ArrangeRekor" value="Matching" class="btn btn-outline-warning btn-xs col-sm" onclick="return confirm(`Apakah anda yakin akan merapihkan data ini ?`)" />';
            echo '</div>';
        }

        if ($StatusRekonHd_Dba == 'b') {
            echo '<div class="col-sm-2">';
            echo '<input type="submit" name="Save_ArrangeRekor" value="Re-Matching" class="btn btn-outline-warning btn-xs col-sm" onclick="return confirm(`Apakah anda yakin akan merapihkan data ini ?`)" />';
            echo '</div>';
        }

        /*
        if ($StatusRekonHd_Dba == 'b') {
            echo '<div class="col-sm-2">';
            echo '<a data-toggle="modal" data-target="#Form_FinalRekor" onclick="FinalRekor();" class="btn btn-outline-success btn-xs col-sm">Finalize</a>';
            echo '</div>';
        }
        */
    } else {
        echo '<div class="col text-right mr-2">';
        echo 'Periode ' . $periodeSebelumnya . ' belum direkon. silahkan rekon periode ' . $periodeSebelumnya . ' dulu sebelum menjalankan rekon di periode ini';
        echo '</div>';
    }

    if ($StatusRekonHd_Dba == 'c') {
        echo '<div class="col-1">';
        echo '<a data-toggle="modal" data-target="#Form_VoidRekon" onclick="VoidRekon();" class="btn btn-outline-danger btn-xs col-sm">Reopen</a>';
        echo '</div>';
    }


    ?>
</div>


<br>


<!-- HEADER INFORMATION --->
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-sm-6">
                <div class="row">
                    <div class="col-sm">
                        Transaction No
                    </div>
                    <div class="col-sm">
                        : <?php echo $IdTrRekonHd; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm">
                        Bank Detail
                    </div>
                    <div class="col-sm">
                        : <?php echo $KetMsBank_Dba . ' # ' . $NoRekening_Dba; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm">
                        COA Account
                    </div>
                    <div class="col-sm">
                        : <?php echo $KdCoaDetail_Dba . ' - ' . $NmCoaDetail_Dba; ?>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="row">
                    <div class="col-sm">
                        Periode
                    </div>
                    <div class="col-sm">
                        : <?php echo $Periode_Dba; ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        Status
                    </div>
                    <div class="col-sm">
                        : <?php echo $StatusKata_Dba; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- RECONCILE PROCESSING --->
<?php
//echo 'StatusRekonHd_Dba = ' . $StatusRekonHd_Dba . '<br>';

if ($StatusRekonHd_Dba == 'a') {
?>
    <div class="card">
        <div class="card-body">
            <div class="row">

                <!-- BANK STATEMENT -->
                <div class="col-sm">
                    <?php
                    echo '<div class="card">';
                    echo '<div class="card-body text-center text-lg">';
                    echo 'BANK STATEMENT';
                    echo '</div>';
                    echo '</div>';

                    //ambil saldo akir bulan lalu
                    echo '
                        <div class="callout callout-success"">
                            <div class="row">
                                <div class="col-sm">' . DateTigaDigit($TglAwal) . '</div>
                                <div class="col-sm-5">Opening Balace</div>
                                <div class="col-sm-1 text-center"><span class="badge badge-success text-sm col-sm">IN</span></div>
                                <div class="col-sm text-right">' . number_format($SaldoAwal, 2, ',', '.') . '</div>
                            </div>
                        </div>
                    ';


                    $UrutStatement = 1;
                    $q5 = mysqli_query($koneksi, "SELECT
                                                        TglRekor AS TglRekor_Right,
                                                        KetRekor AS KetRekor_Right,
                                                        PosisiRekor AS PosisiRekor_Right,
                                                        JumlahRekor AS JumlahRekor_Right,
                                                        IdRekonRekorDt AS IdRekonRekorDt_Right
                                                    FROM
                                                        tr_rekon_rekor
                                                    WHERE
                                                        tr_rekon_rekor.IdTrRekonHd = '$IdTrRekonHd'
                                                    ");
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


                        echo '<div class="callout callout-warning"  style="height: 150px;">';
                        echo '<div class="row">';
                        echo '<div class="col-sm">' . DateTigaDigit($TglRekor_Right) . '</div>';
                        echo '<div class="col-sm-5">' . $KetRekor_Right . '</div>';
                        echo '<div class="col-sm-1 text-center">' . $PosisiRightKata . '</div>';
                        echo '<div class="col-sm text-right">' . number_format($JumlahRekor_Right, 2, ',', '.') . '</div>';
                        echo '</div>';
                        echo '</div>';


                        echo '<input name="IdRekonRekorDt_Right_Form-' . $UrutStatement . '" value="' . $IdRekonRekorDt_Right . '" hidden>';
                        echo '<input name="TglRekor_Right_Form-' . $UrutStatement . '" value="' . $TglRekor_Right . '" hidden>';
                        echo '<input name="KetRekor_Right_Form-' . $UrutStatement . '" value="' . $KetRekor_Right . '" hidden>';
                        echo '<input name="Posisi_Right_Form-' . $UrutStatement . '" value="' . $Posisi_Right . '" hidden>';
                        echo '<input name="JumlahRekor_Right_Form-' . $UrutStatement . '" value="' . $JumlahRekor_Right . '" hidden>';


                        $UrutStatement++;
                    }
                    ?>

                    <?php


                    if ($SaldoAkhir) {
                        echo '
                            <div class="callout callout-danger">
                                <div class="row">
                                    <div class="col-sm">' . DateTigaDigit($TglAkhir) . '</div>
                                    <div class="col-sm-5">Closing Balace</div>
                                    <div class="col-sm-1 text-center"><span class="badge badge-success text-sm col-sm">IN</span></div>
                                    <div class="col-sm text-right">' . number_format($SaldoAkhir, 2, ',', '.') . '</div>
                                </div>
                            </div>
                        ';
                    }
                    ?>



                    <input type="number" id="JumlahDataStatment" value="<?php echo ($UrutStatement - 1); ?>" name="JumlahDataStatment" hidden>

                </div>


                <!-- GENERAL LEGER-->
                <div class="col-sm">
                    <?php
                    echo '<div class="card">';
                    echo '<div class="card-body text-center text-lg">';
                    echo 'GENERAL LEDGER';
                    echo '</div>';
                    echo '</div>';

                    //===> MENGAMBIL SALDO AWAL DEBET
                    $q3 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_gl_dt.NilaiDt) AS SA_Debit
                                                    FROM
                                                        tr_gl_hd,
                                                        tr_gl_dt,
                                                        mscoa4_detail
                                                    WHERE
                                                        tr_gl_hd.TglGlHd < '$TglAwal' AND
                                                        tr_gl_hd.IdGLHd = tr_gl_dt.IdGlHd AND
                                                        tr_gl_dt.KdCoaDetail = '$KdCoaDetail_Dba' AND
                                                        mscoa4_detail.KdCoaDetail = tr_gl_dt.KdCoaDetail AND
                                                        tr_gl_dt.Posisi = 'D' AND
                                                        tr_gl_hd.StatusGlHd = 'c'
                                                    ");

                    $data_q3 = mysqli_fetch_assoc($q3);
                    $SA_Debit_Cek = $data_q3['SA_Debit'];

                    if ($SA_Debit_Cek == '') {
                        $SA_Debit = 0;
                    } else {
                        $SA_Debit =  $SA_Debit_Cek;
                    }


                    //===> MENGAMBIL SALDO AWAL CREDIT
                    $q4 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_gl_dt.NilaiDt) AS SA_Credit
                                                FROM
                                                    tr_gl_hd,
                                                    tr_gl_dt,
                                                    mscoa4_detail
                                                WHERE
                                                    tr_gl_hd.TglGlHd < '$TglAwal' AND
                                                    tr_gl_hd.IdGLHd = tr_gl_dt.IdGlHd AND
                                                    tr_gl_dt.KdCoaDetail = '$KdCoaDetail_Dba' AND
                                                    mscoa4_detail.KdCoaDetail = tr_gl_dt.KdCoaDetail AND
                                                    tr_gl_dt.Posisi = 'C' AND
                                                    tr_gl_hd.StatusGlHd = 'c'
                                                ");
                    $data_q4 = mysqli_fetch_assoc($q4);
                    $SA_Credit_Cek = $data_q4['SA_Credit'];

                    if ($SA_Credit_Cek == '') {
                        $SA_Credit = 0;
                    } else {
                        $SA_Credit =  $SA_Credit_Cek;
                    }


                    $TotalSaldoAwalCek = $SA_Debit - $SA_Credit; //nilai sebenearnya
                    if ($TotalSaldoAwalCek >= 0) {
                        $TotalSaldoAwalCekPositive = $TotalSaldoAwalCek;
                        $GtSa_d = $TotalSaldoAwalCekPositive;
                        $GtSa_c = 0;
                        $PosisiKata = '<span class="badge badge-success text-sm col-sm">IN</span>';
                        $PosisiSaldoAwal = 'D';
                    } else {
                        $TotalSaldoAwalCekPositive = 0 - $TotalSaldoAwalCek;
                        $GtSa_d = 0;
                        $GtSa_c = $TotalSaldoAwalCekPositive;
                        $PosisiKata = '<span class="badge badge-danger text-sm col-sm">OUT</span>';
                        $PosisiSaldoAwal = 'C';
                    }


                    ?>



                    <div class="callout callout-success">
                        <div class="row">
                            <div class="col-sm"><?php echo DateTigaDigit($TglAwal); ?></div>
                            <div class="col-sm-5"><?php echo 'Opening Balance' ?></div>
                            <div class="col-sm-1 text-center"><?php echo $PosisiKata ?></div>
                            <div class="col-sm text-right"><?php echo number_format($TotalSaldoAwalCekPositive, 2, ',', '.'); ?></div>
                        </div>
                    </div>

                    <input type="text" id="IdGlDt_view_SAwal" value="<?php echo 'START-' . $Periode_Dba ?>" name="IdGlDt_view_SAwal" hidden>
                    <input type="text" id="TglGlHd_Left_view-SAwal" value="<?php echo $TglAwal; ?>" hidden>
                    <input type="text" id="NilaiDt_SAwal_view" value="<?php echo $TotalSaldoAwalCekPositive; ?>" name="NilaiDt_SAwal_view" hidden>
                    <input type="text" id="Posisi_Left_view-SAwal" value="<?php echo $PosisiSaldoAwal; ?>" hidden>
                    <input type="text" id="KetGL_view_SAwal" value="Opening Balance" name="KetGL_view_SAwal" hidden>


                    <?php
                    //======> Mengambil detail transaksi
                    $UrutLeft = 1;
                    $Gt_Debit = 0;
                    $Gt_Credit = 0;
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
                                                    tr_gl_dt,
                                                    mscoa4_detail
                                                WHERE
                                                    tr_gl_hd.TglGlHd >= '$TglAwal' AND
                                                    tr_gl_hd.TglGlHd <= '$TglAkhir' AND
                                                    tr_gl_hd.IdGLHd = tr_gl_dt.IdGlHd AND
                                                    tr_gl_dt.KdCoaDetail = '$KdCoaDetail_Dba' AND
                                                    mscoa4_detail.KdCoaDetail = tr_gl_dt.KdCoaDetail and
                                                    tr_gl_hd.StatusGlHd = 'c'
                                                ORDER BY
                                                    tr_gl_hd.TglGlHd
                                            ");

                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                        $IdGlDt_Left = $data_q2['IdGlDt_Left'];
                        $NilaiDt_Left = $data_q2['NilaiDt_Left'];
                        $TglGlHd_Left = $data_q2['TglGlHd_Left'];
                        $Posisi_Left = $data_q2['Posisi_Left'];
                        $IdGlHd_Left = $data_q2['IdGlHd_Left'];
                        $KetGlHd_Left = $data_q2['KetGlHd_Left'];

                        //echo 'IdGlHd_Left = ' . $IdGlHd_Left;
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
                                                            tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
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

                        //cek apa ada keywords
                        $q30 = mysqli_query($koneksi, "SELECT
                                                            KeywordsRekon
                                                        FROM
                                                            ms_vendor_rekon
                                                        WHERE
                                                            IdMsVendor = '$IdSupplier_Left' AND
                                                            StatusVendorRekon = 'y'
                                                    ");

                        $data_q30 = mysqli_fetch_assoc($q30);
                        if ($TipeTrans_Left != 'NCI') {
                            if ($data_q30 && isset($data_q30['KeywordsRekon'])) {
                                $KeywordsRekon = 'BMRIIDJA 99102 ' . $data_q30['KeywordsRekon'];
                            } else {
                                $KeywordsRekon = 'BMRIIDJA 99102';
                            }
                        } else {
                            $KeywordsRekon = 'VICTORY UTAMA KARYA Clearing Fee 99102 BMRIIDJA';
                        }



                        if ($q101 == true) {
                            if ($TipeTrans_Left == 'NCI') {
                                $NmSupplier_Left = $NmBank_Left;
                            } else {
                                $data_q101 = mysqli_fetch_assoc($q101);
                                $NmSupplier_Left = $data_q101['NmSupplier_Left'];
                            }
                        } else {
                            if ($TipeTrans_Left == 'VCR') {
                                $NmSupplier_Left = 'Pengisian Petty Cash';
                            }
                        }

                        $KetGL = $Ket_Left . '<br>' . $IdSupplier_Left . ' - ' . $NmSupplier_Left . ' <br>' . $InvNo_Left . ' <br>' . $IdTransaksi_Left . '<br>' . $KeywordsRekon . '<br>' . $NoReff_Left;
                        $KetGLTampil = $Ket_Left . '<br>' . $IdSupplier_Left . ' - ' . $NmSupplier_Left . ' <br>' . $InvNo_Left . ' <br>' . $IdTransaksi_Left . ' <br>' . $IdGlHd_Left . '<br>' . $NoReff_Left;


                        echo '<div class="callout callout-warning"  style="height: 150px;">';
                        echo '<div class="row">';
                        echo '<div class="col-sm">' . DateTigaDigit($TglGlHd_Left) . '</div>';
                        echo '<div class="col-sm-5">' . $KetGLTampil . '</div>';
                        echo '<div class="col-sm-1 text-center">' . $PosisiKata . '</div>';
                        echo '<div class="col-sm text-right">' . number_format($NilaiDt_Left, 2, ',', '.') . '</div>';
                        echo '</div>';
                        echo '</div>';

                    ?>
                        <input type="text" id="IdGlDt_Left_view-<?php echo $UrutLeft; ?>" value="<?php echo $IdGlDt_Left; ?>" hidden name="IdGlDt_Left_view-<?php echo $UrutLeft; ?>">
                        <input type="text" id="TglGlHd_Left_view-<?php echo $UrutLeft; ?>" value="<?php echo $TglGlHd_Left; ?>" hidden name="TglGlHd_Left_view-<?php echo $UrutLeft; ?>">
                        <input type="text" id="NilaiDt_Left_view-<?php echo $UrutLeft; ?>" value="<?php echo $NilaiDt_Left; ?>" hidden name="NilaiDt_Left_view-<?php echo $UrutLeft; ?>">
                        <input type="text" id="Posisi_Left_view-<?php echo $UrutLeft; ?>" value="<?php echo $Posisi_Left; ?>" hidden name="Posisi_Left_view-<?php echo $UrutLeft; ?>">
                        <input type="text" id="KetGL_view-<?php echo $UrutLeft; ?>" value="<?php echo $KetGL; ?>" hidden name="KetGL_view-<?php echo $UrutLeft; ?>">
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

                    <div class="callout callout-danger">
                        <div class="row">
                            <div class="col-sm"><?php echo DateTigaDigit($TglAkhir); ?></div>
                            <div class="col-sm-5"><?php echo 'Closing Balance' ?></div>
                            <div class="col-sm-1 text-center"><?php echo $PosisiSaldoAwalKata_Left ?></div>
                            <div class="col-sm text-right"><?php echo number_format($GrandTotalSaldoAkhir, 2, ',', '.'); ?></div>
                        </div>
                    </div>


                    <input type="text" id="IdGlDt_view_SAkhir" value="<?php echo 'END-' . $Periode_Dba ?>" name="IdGlDt_view_SAkhir" hidden>
                    <input type="text" id="NilaiDt_SAkhir_view" value="<?php echo $GrandTotalSaldoAkhir; ?>" name="NilaiDt_SAkhir_view" hidden>
                    <input type="text" id="Posisi_SAkhir_view" value="<?php echo $PosisiSaldoAkhir_Left; ?>" hidden>
                    <input type="text" id="KetGL_view_SAkhir" value="Closing Balance" name="KetGL_view_SAkhir" hidden>


                    <input type="text" id="JumlahDataGl" value="<?php echo $UrutLeft - 1; ?>" name="JumlahDataGl" hidden>

                </div>
            </div>
        </div>
    </div>
<?php
}

//STATUS B
else if ($StatusRekonHd_Dba == 'b' or $StatusRekonHd_Dba == 'c') {
    include 'ArrangeIndex.php';
}
?>

<input type="text" id="IdMsBank_view" value="<?php echo $IdMsBank_Dba; ?>" hidden>
<input type="text" id="Periode_view" value="<?php echo $Periode_Dba; ?>" name="Periode_viewA" hidden>


<!-- upload statement --->
<script>
    function UploadRekor() {
        $("#PesanError_UploadRekor, #BtnReset_UploadRekor, #Loading_UploadRekor").hide();
        $("#ModalTitle_UploadRekor").html("Upload Statement (CSV)");
        $('#Form_UploadRekor').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdTrRekonHd = $("#IdTrRekonHd").val();
        $("#IdTrRekonHd_FormUpload").val(IdTrRekonHd).attr("readonly", "readonly");

        //cpntent
        var IdMsBank_view = $("#IdMsBank_view").val();
        $("#IdMsBank_FormUpload").val(IdMsBank_view).attr("readonly", "readonly");

        var Periode_view = $("#Periode_view").val();
        $("#Periode_FormUpload").val(Periode_view).attr("readonly", "readonly");

    }
</script>

<!-- reset statement -->
<script>
    function ResetRekor() {
        $("#PesanError_ResetRekor, #BtnReset_ResetRekor, #Loading_ResetRekor").hide();
        $("#ModalTitle_ResetRekor").html("Reset Statement");
        $('#Form_ResetRekor').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdTrRekonHd = $("#IdTrRekonHd").val();
        $("#IdTrRekonHd_FormResetRekor").val(IdTrRekonHd).attr("readonly", "readonly");

        //cpntent
        var IdMsBank_view = $("#IdMsBank_view").val();
        $("#IdMsBank_FormResetRekor").val(IdMsBank_view).attr("readonly", "readonly");

        var Periode_view = $("#Periode_view").val();
        $("#Periode_FormResetRekor").val(Periode_view).attr("readonly", "readonly");

    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("formTransaksi1");
        const overlay = document.getElementById("loadingOverlay1");

        form.addEventListener("submit", function() {
            overlay.style.display = "block";
        });
    });
</script>


<!-- reopen -->
<script>
    function VoidRekon() {
        $("#PesanError_VoidRekon, #BtnReset_VoidRekon, #Loading_VoidRekon").hide();
        $("#ModalTitle_VoidRekon").html("Reopen Recon");
        $('#Form_VoidRekon').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdTrRekonHd = $("#IdTrRekonHd").val();
        $("#IdTrRekonHd_FormVoidRekon").val(IdTrRekonHd).attr("readonly", "readonly");

    }
</script>