<?php
//PENERIMAN PARTIAL
//Mengambil isi gr
$q2 = mysqli_query($koneksi, "SELECT
                                    tr_gr_dt.QtyTerima,
                                    tr_gr_dt.IdBarang,
                                    tr_gr_dt.IdPoReqDt,
                                    tr_po_request_dt.QtyPoReq,
                                    tr_po_dt.HargaSatuan
                                FROM
                                    tr_gr_dt,
                                    tr_po_request_dt,
                                    tr_po_dt
                                WHERE
                                    tr_gr_dt.IdGrHd = '" . $IdGrHd . "' AND
                                    tr_gr_dt.StatusGrDt = 'a' AND
                                    tr_gr_dt.IdPoReqDt = tr_po_request_dt.IdPoReqDt AND
                                    tr_gr_dt.IdBarang = tr_po_request_dt.IdBarang AND
                                    tr_gr_dt.IdPoReqDt = tr_po_dt.IdPoReqDt
                                ");



$JumlahBarang_Gr = mysqli_num_rows($q2);
$JumlahBerhasil_RubahRequest = 0;
$JumlahMatchQty = 0;
$JumlahHpp = 0;
$JumlahPpnMasukan = 0;
$JumlahTotalBruto = 0;

//echo 'IdGrHd = ' . $IdGrHd . '<br>';

while ($data_q2 = mysqli_fetch_array($q2)) {
    $QtyTerima_Gr_awal = $data_q2['QtyTerima']; //gr ini
    $IdBarang_Gr = $data_q2['IdBarang'];
    $IdPoReqDt_Gr  = $data_q2['IdPoReqDt'];
    $QtyPoReq  = $data_q2['QtyPoReq'];
    $HargaSatuan = $data_q2['HargaSatuan'];
    $TotalBruto = $HargaSatuan * $QtyTerima_Gr_awal;

    /*
    echo 'IdBarang_Gr = ' . $IdBarang_Gr . '<br>';
    echo 'QtyPoReq = ' . $QtyPoReq . '<br>';
    echo 'QtyTerima_Gr_awal = ' . $QtyTerima_Gr_awal . '<br>';
    */


    //mengambil barang yg sudah diteruma sebeumbya
    $q40 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_gr_dt.QtyTerima) AS QtyTotalSudahTerima
                                        FROM
                                            tr_gr_dt,
                                            tr_gr_hd
                                        WHERE
                                            tr_gr_dt.IdGrHd = tr_gr_hd.IdGrHd AND
                                            tr_gr_hd.IdPoHd = '" . $IdPoHd . "' AND
                                            tr_gr_hd.StatusGrHd in('b','c') AND
                                            tr_gr_dt.Idbarang = '" . $IdBarang_Gr . "' AND
                                            tr_gr_dt.IdPoReqDt = '" . $IdPoReqDt_Gr . "' AND
                                            tr_gr_hd.IdProject = '" . $IdProject . "' AND
                                            tr_gr_hd.IdSupplier = '" . $IdSupplier . "'
                                    ");

    $data_q40 = mysqli_fetch_array($q40);
    $QtyTotalSudahTerima = $data_q40['QtyTotalSudahTerima']; //total sebelum gr ini

    $QtyTerima_Gr = ($QtyTerima_Gr_awal) + ($QtyTotalSudahTerima); //total all

    /*
    echo 'QtyTotalSudahTerima = ' . $QtyTotalSudahTerima . '<br>';
    echo 'QtyTerima_Gr = ' . $QtyTerima_Gr . '<br>';
    echo '<br>';
    */


    if ((string)$QtyTerima_Gr == (string)$QtyPoReq) {
        //diterima full
        //echo 'FULL<br>';
        $StatusPoReq = 'd';
        $StatusPoDt = 'c';
        $JumlahMatchQty++;
    } else {
        //echo 'PARSIAL<br>';
        //diterima partial
        $StatusPoReq = 'f';
        $StatusPoDt = 'b';
        $JumlahMatchQty--;
    }


    //update ke tr_po_request_dt

    $q3 = mysqli_query($koneksi, "UPDATE
                                        tr_po_request_dt
                                    SET
                                        QtySupply = '" . $QtyTerima_Gr . "',
                                        StatusPoReq = '" . $StatusPoReq . "' 
                                    WHERE
                                        IdPoReqDt = '" . $IdPoReqDt_Gr . "' AND
                                        IdBarang = '" . $IdBarang_Gr . "' 
                                    ");

    //update tr_po_dt
    $q10 = mysqli_query($koneksi, "UPDATE
                                            tr_po_dt
                                        SET
                                            StatusPoDt = '" . $StatusPoDt . "' 
                                        WHERE
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            IdPoReqDt = '" . $IdPoReqDt_Gr . "' AND
                                            IdBarang = '" . $IdBarang_Gr . "' 
                                    ");


    //insert stock card
    $Hpp = $HargaSatuan;

    //untuk jurnal
    $TotalHpp = $Hpp * $QtyTerima_Gr_awal;
    $JumlahHpp = $JumlahHpp + $TotalHpp;


    //insert stock card
    $q4 = mysqli_query($koneksi, "INSERT INTO
                                                rpt_stockcard
                                                    (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty, LastUpdateBy, lastUpdateDate, IdOwner)
                                                        VALUES
                                                    ('" . date('Y-m-d') . "','" . $IdBarang_Gr . "','" . $IdProject . "','i','" . $QtyTerima_Gr_awal . "','" . $Hpp . "','y','" . $IdGrHd . "','" . $QtyTerima_Gr_awal . "','" . $UserId . "',now(), '$IdOwner')
                                                ");

    if ($q3 and $q4 and $q10) {
        $JumlahBerhasil_RubahRequest++;
    } else {
        $JumlahBerhasil_RubahRequest--;
    }
}




//pajak PPN
$qPpn = mysqli_query($koneksi, "SELECT
                                    ms_tax.NilaiTax AS PersenPpn
                                    FROM
                                    ms_tax
                                    WHERE
                                    ms_tax.IdTax = '" . $PpnId . "'
                                    ");

$data_qPpn = mysqli_fetch_assoc($qPpn);
$PersenPpn = $data_qPpn['PersenPpn'];
$NilaiPpn = ($PersenPpn * $JumlahHpp) / 100;

//pajak PPH
$qPph = mysqli_query($koneksi, "SELECT
                                    ms_tax.NilaiTax AS PersenPph
                                    FROM
                                    ms_tax
                                    WHERE
                                    ms_tax.IdTax = '" . $PphId . "'
                                    ");
$data_qPph = mysqli_fetch_assoc($qPph);
$PersenPph = $data_qPph['PersenPph'];
$NilaiPph = ($PersenPph * $JumlahHpp) / 100;

//Total this gr
$TotalGrIr = $JumlahHpp + $NilaiPpn + $NilaiPph;


if ($JumlahBarang_Gr == $JumlahBerhasil_RubahRequest) {
    //mengubah status    tr_gr_hd e --> b
    $q5 = mysqli_query($koneksi, "UPDATE
                                        tr_gr_hd
                                    SET
                                        StatusGrHd = 'b',
                                        PostingBy = '" . $UserId . "',
                                        PostingDate = now()
                                    WHERE
                                        IdGrHd = '" . $IdGrHd . "' AND
                                        StatusGrHd = 'e' AND
                                        IdProject = '" . $IdProject . "'
                                    ");

    if ($q5) {
        $q12 = mysqli_query($koneksi, "SELECT
                                                SUM(QtyPoReq) As QtyPesan,
                                                SUM(QtySupply) AS QtyMasuk
                                            FROM
                                                tr_po_request_dt
                                            where
                                                IdPoHd = '" . $IdPoHd . "'
                                            ");

        $data_q12 = mysqli_fetch_assoc($q12);
        $QtyPesan = $data_q12['QtyPesan'];
        $QtyMasuk = $data_q12['QtyMasuk'];

        if ($QtyPesan == $QtyMasuk) {
            //full
            $StatusPoHd = 'd';
        } else {
            $StatusPoHd = 'e';
        }

        //update tr_po_hd
        $q6 = mysqli_query($koneksi, "UPDATE
                                               tr_po_hd
                                            SET
                                                StatusPoHd = '" . $StatusPoHd . "'
                                            WHERE
                                                IdPoHd = '" . $IdPoHd . "' 
                                        ");

        if ($q6) {
            //berhasil semua ==> go to jurnal
            include 'Autojurnal_Pm.php';
        } else {
            //gagal q5
            $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_hd
                                                    SET
                                                        StatusGrHd = 'e',
                                                        PostingBy = null,
                                                        PostingDate = null
                                                    WHERE
                                                        IdGrHd = '" . $IdGrHd . "' AND
                                                        IdProject = '" . $IdProject . "' AND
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

            echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali 8'); document.location.href='../../../../../media?page=c227&$a'; </script>";
        }
    } else {
        //gagal q5
        $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_gr_hd
                                                SET
                                                    StatusGrHd = 'e',
                                                    PostingBy = null,
                                                    PostingDate = null
                                                WHERE
                                                    IdGrHd = '" . $IdGrHd . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                     StatusGrHd = 'b'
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
        echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali 6'); document.location.href='../../../../../media?page=c227&$a'; </script>";
    }
} else {
    //gagal q3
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

    echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali 7'); document.location.href='../../../../../media?page=c227&$a'; </script>";
}
