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
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');
include('../../../../Function/DateTigaDigit.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdInvHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdInvHd']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));

//content
$IdInvHdRev = mysqli_real_escape_string($koneksi, trim($_POST['a_IdInvHdRev'])); //numerik
$RevKeBawah = mysqli_real_escape_string($koneksi, trim($_POST['a_RevKeBawah']));
$TabWindow = $RevKeBawah;

//setting
$CoaPpnKeluaran = '20004002';
$CoaPph = '10009101';

$RevKeBawahMinus1 = $RevKeBawah - 1;


if ($IdInvHdRev) {
    if ($RevKeBawah == 1) {
        $q00 = mysqli_query($koneksi, "SELECT
                                        tr_inv_hd.StatusInvHd AS StatusInvHd_Induk,
                                        tr_inv_hd.KdCoaDetailAr AS KdCoaDetailAr_Induk,
                                        tr_inv_hd.IdProject as IdProject_Induk,
                                        tr_inv_hd.TotalInv AS TotalInv_Induk,
                                        tr_inv_hd.IdCustomer AS IdCustomer_Induk,
                                        tr_inv_hd.TransCode AS TransCode_Induk,
                                        tr_inv_hd.NoFaktur AS NoFaktur_Induk,
                                        tr_inv_hd.TotalDpp AS TotalDpp_Induk,
                                        tr_inv_hd.DppNilaiLain AS DppNilaiLain_Induk
                                    FROM
                                        tr_inv_hd
                                    WHERE
                                        tr_inv_hd.IdInvHd  = '$IdInvHd'
                                ");
    } else {
        $q00 = mysqli_query($koneksi, "SELECT
                                        tr_inv_hd_rev.StatusInvHdRev AS StatusInvHd_Induk,
                                        tr_inv_hd.KdCoaDetailAr AS KdCoaDetailAr_Induk,
                                        tr_inv_hd.IdProject as IdProject_Induk,
                                        tr_inv_hd_rev.TotalInv as TotalInv_Induk,
                                        tr_inv_hd.IdCustomer AS IdCustomer_Induk,
                                        tr_inv_hd.TransCode AS TransCode_Induk,
                                        tr_inv_hd.NoFaktur AS NoFaktur_Induk,
                                        tr_inv_hd_rev.TotalDpp AS TotalDpp_Induk,
                                        tr_inv_hd_rev.DppNilaiLain AS DppNilaiLain_Induk
                                    FROM
                                        tr_inv_hd_rev
                                        JOIN tr_inv_hd ON tr_inv_hd_rev.IdInvHd = tr_inv_hd.IdInvHd 
                                    WHERE
                                        tr_inv_hd_rev.IdInvHd  = '$IdInvHd' AND
                                        tr_inv_hd_rev.RevKe = '$RevKeBawahMinus1'
                                ");
    }


    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusInvHd_Induk = $data_q00['StatusInvHd_Induk'];
    $KdCoaDetailAr_Induk  = $data_q00['KdCoaDetailAr_Induk'];
    $IdProject_Induk  = $data_q00['IdProject_Induk'];
    $TotalInv_Induk = $data_q00['TotalInv_Induk'];
    $IdCustomer_Induk = $data_q00['IdCustomer_Induk'];
    $TransCode_Induk  = $data_q00['TransCode_Induk'];
    $NoFaktur_Induk  = $data_q00['NoFaktur_Induk'];
    $TotalDpp_Induk   = $data_q00['TotalDpp_Induk'];
    $DppNilaiLain_Induk = $data_q00['DppNilaiLain_Induk'];

    $q10 = mysqli_query($koneksi, "SELECT
                                        tr_inv_hd_rev.StatusInvHdRev AS StatusInvHdRev_Rev,
                                        tr_inv_hd_rev.PpnTerpakai AS PpnTerpakai_Rev,
                                        tr_inv_hd_rev.TglFpRev as TglFpRev_Rev,
                                        tr_inv_hd_rev.TotalInv as TotalInv_Rev,
                                        tr_inv_hd_rev.TaxAllocate AS TaxAllocate_Rev,
                                        tr_inv_hd_rev.StatusCode AS StatusCode_Rev,
                                        tr_inv_hd_rev.IdPpn AS IdPpn_Rev,
                                        tr_inv_hd_rev.IdPph AS IdPph_Rev,
                                        tr_inv_hd_rev.TotalDpp AS TotalDpp_Rev,
                                        tr_inv_hd_rev.DppNilaiLain AS DppNilaiLain_Rev
                                    FROM
                                        tr_inv_hd_rev
                                    WHERE
                                        tr_inv_hd_rev.IdInvHd  = '$IdInvHd' AND
                                        tr_inv_hd_rev.RevKe = '$RevKeBawah'
                                ");
    $data_q10 = mysqli_fetch_assoc($q10);
    $StatusInvHdRev_Rev = $data_q10['StatusInvHdRev_Rev'];
    $PpnTerpakai_Rev = $data_q10['PpnTerpakai_Rev']; //Y or N
    $TglFpRev_Rev = $data_q10['TglFpRev_Rev'];
    $TotalInv_Rev =  $data_q10['TotalInv_Rev'];
    $TaxAllocate_Rev =  $data_q10['TaxAllocate_Rev'];
    $StatusCode_Rev  =  $data_q10['StatusCode_Rev'];
    $StatusCode_Rev_Fp = str_pad($StatusCode_Rev, 2, '0', STR_PAD_LEFT);

    $IdPpn_Rev  =  $data_q10['IdPpn_Rev'];
    $IdPph_Rev  =  $data_q10['IdPph_Rev'];
    $TotalDpp_Rev =  $data_q10['TotalDpp_Rev'];
    $DppNilaiLain_Rev =  $data_q10['DppNilaiLain_Rev'];

    /*
    echo 'RevKeBawah = ' . $RevKeBawah . '<br>';
    echo 'StatusInvHd_Induk = ' . $StatusInvHd_Induk . '<br>';
    echo 'StatusInvHdRev_Rev = ' . $StatusInvHdRev_Rev . '<br>';
    */


    if (($RevKeBawah == '1'  && $StatusInvHd_Induk == 'd' && $StatusInvHdRev_Rev == 'a') or ($RevKeBawah > '1'  && $StatusInvHd_Induk == 'b' && $StatusInvHdRev_Rev == 'a')) {

        //=====> mencari jurnal LAMA ( JURNAL TERAKHIR )
        $q20 = mysqli_query($koneksi, "SELECT
                                            tr_gl_dt.NilaiDt AS NilaiPpn_Asal,
                                            tr_gl_dt.Posisi AS PosisiPpn_Asal
                                        FROM
                                            tr_gl_dt 
                                            JOIN tr_gl_hd ON tr_gl_dt.IdGlHd = tr_gl_hd.IdGlHd
                                        WHERE
                                            tr_gl_hd.NoRef = '$IdInvHd' AND
                                            tr_gl_dt.KdCoaDetail = '$CoaPpnKeluaran'
                                        ORDER BY
                                            tr_gl_hd.IdGlHd DESC
                                        LIMIT 1
                                        ");
        $data_q20 = mysqli_fetch_assoc($q20);
        $NilaiPpn_Asal = $data_q20['NilaiPpn_Asal'];
        $PosisiPpn_Asal = $data_q20['PosisiPpn_Asal'];

        //echo 'NilaiPpn_Asal = ' . $NilaiPpn_Asal . '<br>';

        $q21 = mysqli_query($koneksi, "SELECT
                                                tr_gl_dt.NilaiDt AS NilaiPph_Asal,
                                                tr_gl_dt.Posisi AS PosisiPph_Asal 
                                            FROM
                                                tr_gl_dt 
                                                JOIN tr_gl_hd ON tr_gl_dt.IdGlHd = tr_gl_hd.IdGlHd
                                            WHERE
                                                tr_gl_hd.NoRef = '$IdInvHd' AND
                                                tr_gl_dt.KdCoaDetail = '$CoaPph'
                                            ORDER BY
                                                tr_gl_hd.IdGlHd DESC
                                            LIMIT 1
                                        ");
        $data_q21 = mysqli_fetch_assoc($q21);
        $NilaiPph_Asal = $data_q21['NilaiPph_Asal'];
        $PosisiPph_Asal  = $data_q21['PosisiPph_Asal'];

        //=======> mengambil nilai ppn terkahir
        $q30 = mysqli_query($koneksi, "SELECT
                                                tr_inv_hd_rev.NilaiPpn AS NilaiPpn_Baru,
                                                tr_inv_hd_rev.NilaiPph AS NilaiPph_Baru
                                            FROM
                                                tr_inv_hd_rev
                                            WHERE
                                                tr_inv_hd_rev.IdInvHdRev = '$IdInvHdRev' AND
                                                tr_inv_hd_rev.IdInvHd = '$IdInvHd'
                                            ");
        $data_q30 = mysqli_fetch_assoc($q30);
        $NilaiPpn_Baru = $data_q30['NilaiPpn_Baru'];
        $NilaiPph_Baru = 0 - $data_q30['NilaiPph_Baru'];


        //======> ambil revenue/sewa
        $q31 = mysqli_query($koneksi, "SELECT
                                                tr_inv_dt_rev.KdCoaInvDt AS CoaRev_Baru
                                            FROM
                                                tr_inv_dt_rev
                                            WHERE
                                                tr_inv_dt_rev.IdInvHdRev = '$IdInvHdRev' 
                                            ");
        $data_q31 = mysqli_fetch_assoc($q31);
        $CoaRev_Baru = $data_q31['CoaRev_Baru'];

        //PPN == oke
        $NoSeriFull = $TransCode_Induk . $StatusCode_Rev_Fp . $NoFaktur_Induk;
        if ($NilaiPpn_Asal > $NilaiPpn_Baru) {
            $TipePpn = 'PpnDikompensasi';
            $PosisiSelisihPpn = 'D';
            $NilaiSelisihPpn = $NilaiPpn_Asal - $NilaiPpn_Baru;
            $NilaiSelisihPpn_Tax = $NilaiPpn_Baru - $NilaiPpn_Asal;
            $TipeRevisiPpn = 'K';
        } else if ($NilaiPpn_Asal < $NilaiPpn_Baru) {
            $TipePpn = 'PpnDitambah';
            $PosisiSelisihPpn = 'C';
            $NilaiSelisihPpn = $NilaiPpn_Baru - $NilaiPpn_Asal;
            $NilaiSelisihPpn_Tax = $NilaiPpn_Baru - $NilaiPpn_Asal;
            $TipeRevisiPpn = 'T';
        } else {
            $TipePpn = 'TidakAdaJurnalPpn';
            $NilaiSelisihPpn = 0;
        }
        
        //echo '$PpnTerpakai_Rev = '.$PpnTerpakai_Rev.'<br>';
        //echo '$TipePpn = '.$TipePpn.'<br>';
        //echo '$CoaPpnBaru = '.$CoaPpnBaru.'<br>';
        /*
        var_dump([
              '$PpnTerpakai_Rev' => $PpnTerpakai_Rev,
              '$TipePpn' => $TipePpn,
              'KdCoaDetailAr_Induk' => $KdCoaDetailAr_Induk,
              '$CoaPpnBaru' => $CoaPpnBaru
            ]);
            die();
        */

        if ($PpnTerpakai_Rev == 'Y') {
            if ($TipePpn == 'PpnDikompensasi') {
                $CoaPpnBaru = '20004002'; //ppn dibayar dimuka //sebelumnya 10009199
            }
        } else {
            if ($TipePpn == 'PpnDikompensasi') {
                $CoaPpnBaru = '20004002'; //ppn PPn keluaran
            }
            else  if ($TipePpn == 'PpnDitambah') {
               $CoaPpnBaru = '20004002'; 
            }
        }

        //PPH == oke
        if ($NilaiPph_Asal > $NilaiPph_Baru) {
            $TipePph = 'PPHDikompensasi';
            $PosisiSelisihPph = 'C';
            $NilaiSelisihPph = $NilaiPph_Asal - $NilaiPph_Baru;
        } else if ($NilaiPph_Asal < $NilaiPph_Baru) {
            $TipePph = 'PPHDitambah';
            $PosisiSelisihPph = 'D';
            $NilaiSelisihPph = $NilaiPph_Baru - $NilaiPph_Asal;
        } else {
            $TipePph = 'TidakAdaJurnalPPH';
            $NilaiSelisihPph = 0;
        }

        //Piutang == oke
        if ($TotalInv_Induk > $TotalInv_Rev) {
            $TipePiutang = 'PiutangDikompensasi';
            $PosisiSelisihPiutang = 'C';
            $SelisihPiutang = $TotalInv_Induk - $TotalInv_Rev;
        } else if ($TotalInv_Induk < $TotalInv_Rev) {
            $TipePiutang = 'PiutangDitambah';
            $PosisiSelisihPiutang = 'D';
            $SelisihPiutang = $TotalInv_Rev - $TotalInv_Induk;
        } else {
            $TipePiutang = 'TidakAdaJurnalPiutang';
            $SelisihPiutang = 0;
        }

        //DPP
        $SelisihDppTax = $TotalDpp_Rev - $TotalDpp_Induk;
        $SelisihDppLainTax = $DppNilaiLain_Rev - $DppNilaiLain_Induk;



        //============> START JOURNAL
        $SetNoDoc = 'TGL';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM  tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdGlHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);
        $KetGlHd = 'Commercial Invoice R-' . $RevKeBawah;



        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);
        
        /*
        var_dump([
          'CoaPpnBaru' => $CoaPpnBaru,
          'CoaRev_Baru' => $CoaRev_Baru,
          'KdCoaDetailAr_Induk' => $KdCoaDetailAr_Induk,
          'CoaPph' => $CoaPph
        ]);
        die();
        */

        try {
            $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$TglFpRev_Rev', '$IdInvHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                            ");


            //Piutang OK
            if ($TipePiutang != 'TidakAdaJurnalPiutang') {
                $qGlPiutang = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$KdCoaDetailAr_Induk', '$IdProject_Induk', '$PosisiSelisihPiutang', '$SelisihPiutang', '$IdInvHd', '$KetGlHd', 0)
                                                    ");
            } else {
                $qGlPiutang = true;
            }

            //PPN 
            if ($TipePpn != 'TidakAdaJurnalPpn') {
                $qGlPpn = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$CoaPpnBaru', '$IdProject_Induk', '$PosisiSelisihPpn', '$NilaiSelisihPpn', '$IdInvHd', '$KetGlHd', 0)
                                                    ");
            } else {
                $qGlPpn = true;
            }

            //WHT OK
            if ($TipePph != 'TidakAdaJurnalPPH') {
                $qGlWht = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$CoaPph', '$IdProject_Induk', '$PosisiSelisihPph', '$NilaiSelisihPph', '$IdInvHd', '$KetGlHd', 0)
                                                    ");
            } else {
                $qGlWht = true;
            }

            $NilaiPpnUtkHitungRevenue = $NilaiPpn_Asal - $NilaiPpn_Baru;
            $NilaiPphUtkHitungRevenue = $NilaiPph_Asal - $NilaiPph_Baru;
            $NilaiPiutangUtkHitungRevenue = $TotalInv_Induk - $TotalInv_Rev;

            $SelisihReveueCek = $NilaiPpnUtkHitungRevenue - $NilaiPphUtkHitungRevenue - $NilaiPiutangUtkHitungRevenue;
            if ($SelisihReveueCek < 0) {
                $TipeRevenue = 'RevenueDikompensasi';
                $PosisiSelisihRev = 'D';
                $SelisihReveue = 0 - $SelisihReveueCek;
            } else if ($SelisihReveueCek > 0) {
                $TipeRevenue = 'RevenueDitambah';
                $PosisiSelisihRev = 'C';
                $SelisihReveue = $SelisihReveueCek;
            } else {
                $TipeRevenue = 'TidakAdaJurnalRevenue';
                $SelisihReveue = 0;
            }


            //Revenue
            if ($TipeRevenue != 'TidakAdaJurnalRevenue') {
                $qGlRevenue = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$CoaRev_Baru', '$IdProject_Induk', '$PosisiSelisihRev', '$SelisihReveue', '$IdInvHd', '$KetGlHd', 0)
                                                    ");
            } else {
                $qGlRevenue = true;
            }

            //======> UPDATE JUMLAH tr_invoice_inflow : OK
            $q40 = mysqli_query($koneksi, "UPDATE
                                                tr_invoice_inflow
                                            SET
                                                Amount = '$TotalInv_Rev',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                NoTransaksi = '$IdInvHd' AND
                                                IdProject = '$IdProject_Induk' AND
                                                IdCustomer = '$IdCustomer_Induk' AND
                                                InvNo = '$IdInvHd'
                                        ");

            //ok
            $q50 = mysqli_query($koneksi, "UPDATE
                                                tr_inv_hd_rev
                                            SET
                                                StatusInvHdRev = 'b',
                                                PostBy = '$UserId',
                                                PostDate = now()
                                            WHERE
                                                StatusInvHdRev = 'a' AND
                                                IdInvHdRev = '$IdInvHdRev' AND
                                                IdInvHd = '$IdInvHd'
                                        ");

            if ($TipePpn = 'TidakAdaJurnalPpn') {

                if ($PpnTerpakai_Rev == 'Y') {
                    //inset selisihnya
                    $q60_void = true;
                    $q60_ppn = mysqli_query($koneksi, "INSERT INTO tr_tax_hd
                                                            (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, PostingBy, PostingDate, Dpp, TaxAllocate, AloBy, AloDate, DppNilaiLain)
                                                            VALUES
                                                            ('$NoSeriFull', '$TglFpRev_Rev', '$IdPpn_Rev', 'o', '$IdInvHd', '$NilaiSelisihPpn_Tax', '0', '$IdInvHd', 'b', '$UserId', now(), '$UserId', now(), '$SelisihDppTax', '$TaxAllocate_Rev', '$UserId', now(), '$SelisihDppLainTax')
                                                        ");

                    $q60_pph = mysqli_query($koneksi, "INSERT INTO tr_tax_hd
                                                            (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, PostingBy, PostingDate, Dpp, TaxAllocate, AloBy, AloDate, DppNilaiLain)
                                                            VALUES
                                                            ('0', '$TglFpRev_Rev', '$IdPph_Rev', 'o', '$IdInvHd', '$NilaiSelisihPph', '0', '$IdInvHd', 'a', '$UserId', now(), '$UserId', now(), '$SelisihDppTax', '$TaxAllocate_Rev', '$UserId', now(), '$SelisihDppLainTax')
                                                        ");
                } else if ($PpnTerpakai_Rev == 'N') {
                    //void yang lama, lalu input uang baru
                    $q60_void = mysqli_query($koneksi, "UPDATE
                                                                tr_tax_hd
                                                            SET
                                                                StatusTaxHd = 'v'
                                                            WHERE
                                                                NoDoc = '$IdInvHd' AND
                                                                NoReferensi = '$IdInvHd'
                                                        ");
                    $q60_ppn = mysqli_query($koneksi, "INSERT INTO tr_tax_hd
                                                            (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, PostingBy, PostingDate, Dpp, TaxAllocate, AloBy, AloDate, DppNilaiLain)
                                                            VALUES
                                                            ('$NoSeriFull', '$TglFpRev_Rev', '$IdPpn_Rev', 'o', '$IdInvHd', '$NilaiPpn_Baru', '0', '$IdInvHd', 'b', '$UserId', now(), '$UserId', now(), '$TotalDpp_Rev', '$TaxAllocate_Rev', '$UserId', now(), '$DppNilaiLain_Rev')
                                                        ");
                    $q60_pph = mysqli_query($koneksi, "INSERT INTO tr_tax_hd
                                                            (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, PostingBy, PostingDate, Dpp, TaxAllocate, AloBy, AloDate, DppNilaiLain)
                                                            VALUES
                                                            ('0', '$TglFpRev_Rev', '$IdPph_Rev', 'o', '$IdInvHd', '$NilaiPph_Baru', '0', '$IdInvHd', 'a', '$UserId', now(), '$UserId', now(), '$TotalDpp_Rev', '$TaxAllocate_Rev', '$UserId', now(), '$DppNilaiLain_Rev')
                                                        ");
                }
            } else {
                $q60_ppn = true;
                $q60_pph = true;
                $q60_void = true;
            }


            if ($qGlHd && $qGlPiutang && $qGlPpn && $qGlWht && $qGlRevenue && $q40 && $q50 && $q60_ppn && $q60_pph && $q60_void) {
                mysqli_commit($koneksi);

                ob_start();
                include "NewInvoice_View.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been posted successfully.',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again1. <br> 交易失败。请重试',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
        
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed: ' . $e->getMessage() . '<br> 交易失败。请重试',
            );
        }

    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated1. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试',
    );
}

echo json_encode($response);
