<?php
//setting
$KdCoa_BiayaBank = '60004000';
$KdCoa_SelisihKurs_Gain = '70001004';
$KdCoa_SelisihKurs_Loss = '60004002';
$KdCoa_Pembulatan = '60004005';

//CREATE AUTO JURNAL NUMBER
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


//INSERT  tr_gl_hd == c
$q50 = mysqli_query($koneksi, "INSERT INTO 
                                    tr_gl_hd
                                    VALUES
                                    ('$IdGlHd', '$TglBayar', '$IdMsVoucher', 'y', '$IdNcbHd', 'c', '$UserId', now(), '$UserId', now(), '$IdNcbPayment')
                            ");

if ($q50 == true) {
    //SUMBER DANA
    $q51 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_gl_dt
                                    VALUES
                                        (NULL, '$IdGlHd', '$KdCoaSumberDana', '0', 'C', '" . ($TotalBayar - $BiayaBank) . "', '$IdMsVoucher', '$IdNcbHd', '0')
                                ");

    //BIAYA BANK
    if ($BiayaBank > 0) {
        $q52 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_gl_dt
                                        VALUES
                                        (NULL, '$IdGlHd', '$KdCoa_BiayaBank', '0', 'D', '$BiayaBank', '$IdMsVoucher', '$IdNcbHd', '0')
                                ");

        $q52 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_gl_dt
                                        VALUES
                                        (NULL, '$IdGlHd', '$KdCoaSumberDana', '0', 'C', '$BiayaBank', '$IdMsVoucher', '$IdNcbHd', '0')
                                ");
    } else {
        $q52 = true;
    }

    //SELISIH KURS
    if ($NilaiSelisihKurs > 0) {
        //gain
        $q54 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_gl_dt
                                        VALUES
                                        (NULL, '$IdGlHd', '$KdCoa_SelisihKurs_Gain', '0', 'D', '$NilaiSelisihKurs', '$IdMsVoucher', '$IdNcbHd', '0')
                                    ");
    } else if ($NilaiSelisihKurs < 0) {
        //loss
        $q54 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_gl_dt
                                        VALUES
                                        (NULL, '$IdGlHd', '$KdCoa_SelisihKurs_Loss', '0', 'C', '" . (0 - $NilaiSelisihKurs) . "', '$IdMsVoucher', '$IdNcbHd', '0')
                                    ");
    } else {
        //no selisih
        $q54 = true;
    }

    //PEMBULATAN
    if ($NilaiPembulatan > 0) {
        //biaya pembulatan debet
        $q56 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_gl_dt
                                        VALUES
                                        (NULL, '$IdGlHd', '$KdCoa_Pembulatan', '0', 'D', '$NilaiPembulatan', '$IdMsVoucher', '$IdNcbHd', '0')
                                    ");
    } else  if ($NilaiPembulatan < 0) {
        //biaya pembulatan credit
        $q56 = mysqli_query($koneksi, "INSERT INTO 
                                            tr_gl_dt
                                            VALUES
                                            (NULL, '$IdGlHd', '$KdCoa_Pembulatan', '0', 'C', '" . (0 - $NilaiPembulatan) . "', '$IdMsVoucher', '$IdNcbHd', '0')
                                        ");
    } else {
        //no pe,bi;latan
        $q56 = true;
    }



    //DETAIL DEBT
    $q53 = mysqli_query($koneksi, "SELECT
                                        KdCoaDetail AS KdCoaDetail_Satuan,
                                        TipeTrans,
                                        e_amount AS FullAmount,
                                        NoDetailTrans,
                                        e_IdProject
                                    FROM
                                        tr_ncb_dt
                                    where
                                        IdNcbHd = '$IdNcbHd'
                                ");
    while ($data_q53 = mysqli_fetch_assoc($q53)) {
        $KdCoaDetail_Satuan = $data_q53['KdCoaDetail_Satuan'];
        $TipeTrans = $data_q53['TipeTrans'];
        $NoDetailTrans = $data_q53['NoDetailTrans'];
        $FullAmount = $data_q53['FullAmount'];
        $IdProject_tagihan = $data_q53['e_IdProject'];



        if ($FullAmount > 0) {
            $q55 = mysqli_query($koneksi, "INSERT INTO 
                                                tr_gl_dt
                                                VALUES
                                                (NULL, '$IdGlHd', '$KdCoaDetail_Satuan', '$IdProject_tagihan', 'D', '$FullAmount', '$IdMsVoucher', '$IdNcbHd', '0')
                                        ");
        } else if ($FullAmount < 0) {
            $q55 = mysqli_query($koneksi, "INSERT INTO 
                                                tr_gl_dt
                                                VALUES
                                                (NULL, '$IdGlHd', '$KdCoaDetail_Satuan', '$IdProject_tagihan', 'C', '" . (0 - $FullAmount) . "', '$IdMsVoucher', '$IdNcbHd', '0')
                                        ");
        }
    }

    /*
    echo '$IdGlHd = '.$IdGlHd.'<br>';
    echo '$KdCoaDetail_Satuan = '.$KdCoaDetail_Satuan.'<br>';
    echo '$IdProject_tagihan = '.$IdProject_tagihan.'<br>';
    echo '$FullAmount = '.$FullAmount.'<br>';
    echo '$IdMsVoucher = '.$IdMsVoucher.'<br>';
    echo '$IdNcbHd = '.$IdNcbHd.'<br>';
    echo '$q51 = '.$q51.'<br>';
    echo '$q52 = '.$q52.'<br>';
    echo '$q55 = '.$q55.'<br>';
    */

    if ($q51 and $q52 and $q55 and $q54 and $q56) {
        //MENUTUP TRANSAKSI SATUAN
        include 'SavePostPayment_Pecah.php';
    } else {
        $q5154 = mysqli_query($koneksi, "DELETE FROM
                                            tr_gl_dt
                                        WHERE
                                            IdGlHd = '$IdGlHd' AND
                                            NoRefDt = '$IdMsVoucher' AND
                                            KetGlDt = '$IdNcbHd' AND
                                            IdTaskHd = '0'
                                        ");


        $gagal_q50 = mysqli_query($koneksi, "DELETE FROM
                                            tr_gl_hd
                                        WHERE
                                            IdGlHd = '$IdGlHd' AND
                                            TglGlHd = '$TglBayar' AND
                                            NoRef = '$IdMsVoucher' AND
                                            AutoJurnal = 'y' AND
                                            KetGlHd = '$IdNcbHd' AND
                                            StatusGlHd = 'c' AND
                                            LastUpdateBy = '$UserId' AND
                                            PostBy = '$UserId' AND
                                            IdTaskHd = '0' 
                                        ");


        $gagal_q40 = mysqli_query($koneksi, "UPDATE
                                            tr_ncb_payment
                                        SET
                                            StatusNcbPayment = 'a',
                                            PostBy = null,
                                            PostDate = null
                                        WHERE
                                            StatusNcbPayment = 'b' AND
                                            IdNcbPayment = '$IdNcbPayment'
                                        ");

        if ($StatusNcbHd_Baru == 'e') {
            $gagal_q30 = mysqli_query($koneksi, "UPDATE
                                                tr_ncb_hd
                                            SET
                                                StatusNcbHd = 'd'
                                            WHERE
                                                IdNcbHd = '$IdNcbHd' AND
                                                StatusNcbHd = 'e'
                                        ");
        }

        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q51-55) ',
        );
    }
} else {
    $gagal_q50 = mysqli_query($koneksi, "DELETE FROM
                                            tr_gl_hd
                                        WHERE
                                            IdGlHd = '$IdGlHd' AND
                                            TglGlHd = '$TglBayar' AND
                                            NoRef = '$IdMsVoucher' AND
                                            AutoJurnal = 'y' AND
                                            KetGlHd = '$IdNcbHd' AND
                                            StatusGlHd = 'c' AND
                                            LastUpdateBy = '$UserId' AND
                                            PostBy = '$UserId' AND
                                            IdTaskHd = '0' 
                                        ");


    $gagal_q40 = mysqli_query($koneksi, "UPDATE
                                            tr_ncb_payment
                                        SET
                                            StatusNcbPayment = 'a',
                                            PostBy = null,
                                            PostDate = null
                                        WHERE
                                            StatusNcbPayment = 'b' AND
                                            IdNcbPayment = '$IdNcbPayment'
                                        ");

    if ($StatusNcbHd_Baru == 'e') {
        $gagal_q30 = mysqli_query($koneksi, "UPDATE
                                                tr_ncb_hd
                                            SET
                                                StatusNcbHd = 'd'
                                            WHERE
                                                IdNcbHd = '$IdNcbHd' AND
                                                StatusNcbHd = 'e'
                                        ");
    }

    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q50) ',
    );
}
