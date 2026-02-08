<?php
//jurnal Setting
/*
    (D) PERSEDIAAN  10007000
    (D) PPN MASUKAN 10009100
    (D) PPN pasal 23 : 10009101
        (C) GR/IR 10007999
*/

$Coa_Persediaan = '10007000';
$Coa_PpnMasukan = '10009100';
$Coa_Pph = '10009101';
$Coa_GrIr = '10007999';


//mebuat nomor otomatis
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
$IdTrJurnalHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

//insert journal hd
$q20 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                            VALUES
                                                ('" . $IdTrJurnalHd . "','" . date('Y-m-d') . "', '" . $IdGrHd . "', 'y', 'Good Receiving', 'c', '" . $UserId . "', now(), 0)
                                    ");

if ($q20) {
    //Persediaan DPP (D)
    $q22_1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('" . $IdTrJurnalHd . "','" . $Coa_Persediaan . "','" . $IdProjectAsliPo . "','D','" . $JumlahHpp . "','" . $IdGrHd . "','Good Receiving',0)
                                    ");


    //GR IR (C)
    $q25_1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('" . $IdTrJurnalHd . "','" . $Coa_GrIr . "','" . $IdProjectAsliPo . "','C','" . $JumlahHpp . "','" . $IdGrHd . "','Good Receiving',0)
                                        ");


    if ($q22_1 and $q25_1) {
        echo "<script>window.alert ('Posting Penerimaan berhasil. Saat ini stock sudah masuk di gudang anda.'); document.location.href='../../../../../media?page=c227&$a'; </script>";
    } else {
        //gagal q22_1 q23_1 q24_1  $q25_1
        $gagal_q22 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gl_dt
                                                where
                                                    IdGlHd = '" . $IdTrJurnalHd . "' AND
                                                    KetGlDt = 'Good Receiving' AND
                                                    IdTaskHd = 0 AND
                                                    NoRefDt = '" . $IdGrHd . "'
                                                ");

        //gagal q20
        $gagal_q20 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_gl_hd
                                                    WHERE
                                                        IdGlHd = '" . $IdTrJurnalHd . "' AND
                                                        StatusGlHd = 'c' AND
                                                        NoRef = '" . $IdGrHd . "' AND
                                                        KetGlHd = 'Good Receiving' 
                                                ");

        $q2_gagal = mysqli_query($koneksi, "SELECT
                                                tr_gr_dt.QtyTerima,
                                                tr_gr_dt.IdBarang,
                                                tr_gr_dt.IdPoReqDt
                                            FROM
                                                tr_gr_dt
                                            WHERE
                                                tr_gr_dt.IdGrHd = '" . $IdGrHd . "' AND
                                                StatusGrDt = 'a'
                                            ");

        while ($data_q2_gagal = mysqli_fetch_array($q2_gagal)) {
            $IdBarang_Gr_gagal = $data_q2_gagal['IdBarang'];
            $IdPoReqDt_Gr_gagal  = $data_q2_gagal['IdPoReqDt'];
            $QtyTerima_Gr_gagal  = $data_q2_gagal['QtyTerima'];

            //gagal q3
            $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                        tr_po_request_dt
                                                                    SET
                                                                        QtySupply = null,
                                                                        StatusPoReq = 'c' 
                                                                    WHERE
                                                                        IdPoReqDt = '" . $IdPoReqDt_Gr_gagal . "' AND
                                                                        IdBarang = '" . $IdBarang_Gr_gagal . "' 
                                                                    ");

            //gagal q10
            $q10 = mysqli_query($koneksi, "UPDATE
                tr_po_dt
            SET
                StatusPoDt = 'a'
            WHERE
                IdPoHd = '" . $IdPoHd . "' AND
                IdPoReqDt = '" . $IdPoReqDt_Gr_gagal . "' AND
                IdBarang = '" . $IdBarang_Gr_gagal . "'  
        ");

            //gagal q4 
            $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                        rpt_stockcard
                                                                    WHERE
                                                                        TglRecord = '" . date('Y-m-d') . "' AND
                                                                        IdBarang = '" . $IdBarang_Gr_gagal . "' AND
                                                                        IdProject = '" . $IdProject . "' AND
                                                                        KeluarMasuk = 'i' AND
                                                                        Qty = '" . $QtyTerima_Gr_gagal . "' AND
                                                                        StatusFifo = 'y' AND
                                                                        DocNo = '" . $IdGrHd . "' AND
                                                                        LastUpdateBy = '" . $UserId . "'
                                                                    ");
        }

        //gagal q5
        $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                                    tr_gr_hd
                                                                SET
                                                                    StatusGrHd = 'e',
                                                                    PostingBy = null,
                                                                    PostingDate = null
                                                                WHERE
                                                                    IdGrHd = '" . $IdGrHd . "' AND
                                                                    IdProject = '" . $IdProject . "'  AND
                                                                    StatusGrHd = 'b'
                                                                ");

        //gagal q6
        $gagal_q6 = mysqli_query($koneksi, "UPDATE
                                                tr_po_hd
                                            SET
                                                StatusPoHd = 'c'
                                            WHERE
                                                IdPoHd = '" . $IdPoHd . "' 
                                            ");

        echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali 1'); document.location.href='../../../../../media?page=c227&$a'; </script>";
    }
} else {
    //gagal q20
    $gagal_q20 = mysqli_query($koneksi, "DELETE FROM
                                            tr_gl_hd
                                        WHERE
                                            IdGlHd = '" . $IdTrJurnalHd . "' AND
                                            TglGlHd = '" .  date('Y-m-d') . "' AND
                                            NoRef = '" . $IdGrHd . "' AND
                                            AutoJurnal = 'y' AND
                                            KetGlHd = 'Good Receiving' AND
                                            StatusGlHd = 'c' AND
                                            LastUpdateBy = '" . $UserId . "' AND
                                            IdTaskHd = 0
                                        ");

    $q2_gagal = mysqli_query($koneksi, "SELECT
                                                tr_gr_dt.QtyTerima,
                                                tr_gr_dt.IdBarang,
                                                tr_gr_dt.IdPoReqDt
                                            FROM
                                                tr_gr_dt
                                            WHERE
                                                tr_gr_dt.IdGrHd = '" . $IdGrHd . "' AND
                                                StatusGrDt = 'a'
                                            ");

    while ($data_q2_gagal = mysqli_fetch_array($q2_gagal)) {
        $IdBarang_Gr_gagal = $data_q2_gagal['IdBarang'];
        $IdPoReqDt_Gr_gagal  = $data_q2_gagal['IdPoReqDt'];
        $QtyTerima_Gr_gagal  = $data_q2_gagal['QtyTerima'];

        //gagal q3
        $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                        tr_po_request_dt
                                                                    SET
                                                                        QtySupply = null,
                                                                        StatusPoReq = 'c' 
                                                                    WHERE
                                                                        IdPoReqDt = '" . $IdPoReqDt_Gr_gagal . "' AND
                                                                        IdBarang = '" . $IdBarang_Gr_gagal . "' 
                                                                    ");

        //gagal q10
        $q10 = mysqli_query($koneksi, "UPDATE
                tr_po_dt
            SET
                StatusPoDt = 'a'
            WHERE
                IdPoHd = '" . $IdPoHd . "' AND
                IdPoReqDt = '" . $IdPoReqDt_Gr_gagal . "' AND
                IdBarang = '" . $IdBarang_Gr_gagal . "'  
        ");

        //gagal q4 
        $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                        rpt_stockcard
                                                                    WHERE
                                                                        TglRecord = '" . date('Y-m-d') . "' AND
                                                                        IdBarang = '" . $IdBarang_Gr_gagal . "' AND
                                                                        IdProject = '" . $IdProject . "' AND
                                                                        KeluarMasuk = 'i' AND
                                                                        Qty = '" . $QtyTerima_Gr_gagal . "' AND
                                                                        StatusFifo = 'y' AND
                                                                        DocNo = '" . $IdGrHd . "' AND
                                                                        LastUpdateBy = '" . $UserId . "'
                                                                    ");
    }

    //gagal q5
    $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                                    tr_gr_hd
                                                                SET
                                                                    StatusGrHd = 'e',
                                                                    PostingBy = null,
                                                                    PostingDate = null
                                                                WHERE
                                                                    IdGrHd = '" . $IdGrHd . "' AND
                                                                    IdProject = '" . $IdProject . "'  AND
                                                                    StatusGrHd = 'b'
                                                                ");

    //gagal q6
    $gagal_q6 = mysqli_query($koneksi, "UPDATE
                                            tr_po_hd
                                        SET
                                            StatusPoHd = 'c'
                                        WHERE
                                            IdPoHd = '" . $IdPoHd . "' 
                                        ");

    echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali 2'); document.location.href='../../../../../media?page=c227&$a'; </script>";
}
