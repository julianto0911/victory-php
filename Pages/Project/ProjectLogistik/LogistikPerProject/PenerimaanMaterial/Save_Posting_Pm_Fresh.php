<?php
//Mengambil isi gr
$Gt_QtyTerima_Gr = 0;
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

$JumlahPph = 0;

while ($data_q2 = mysqli_fetch_array($q2)) {
    $QtyTerima_Gr = $data_q2['QtyTerima'];
    $IdBarang_Gr = $data_q2['IdBarang'];
    $IdPoReqDt_Gr  = $data_q2['IdPoReqDt'];
    $QtyPoReq  = $data_q2['QtyPoReq'];
    $HargaSatuan = $data_q2['HargaSatuan'];
    $TotalBruto = $HargaSatuan * $QtyTerima_Gr;

    $Gt_QtyTerima_Gr = $Gt_QtyTerima_Gr + $QtyTerima_Gr;



    if ((string)$QtyTerima_Gr == (string)$QtyPoReq) { //cek
        //diterima full //barang satuan
        $StatusPoReq = 'd';
        $StatusPoDt = 'c';
        $JumlahMatchQty++;
    } else {
        //diterima partial //barang satuan
        $StatusPoReq = 'f';
        $StatusPoDt = 'b';
        $JumlahMatchQty--;
    }



    //update ke tr_po_request_dt  //1
    $q3 = mysqli_query($koneksi, "UPDATE
                                        tr_po_request_dt
                                    SET
                                        QtySupply = '" . $QtyTerima_Gr . "',
                                        StatusPoReq = '" . $StatusPoReq . "' 
                                    WHERE
                                        IdPoReqDt = '" . $IdPoReqDt_Gr . "' AND
                                        IdBarang = '" . $IdBarang_Gr . "' 
                                    ");

    //update tr_po_dt //1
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
    //mencari hpp
    $Hpp = $HargaSatuan;

    //untuk jurnal
    $TotalHpp = $Hpp * $QtyTerima_Gr;
    $JumlahHpp = $JumlahHpp + $TotalHpp;



    //update stockcard //1
    $q4 = mysqli_query($koneksi, "INSERT INTO
                                        rpt_stockcard
                                        (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty, LastUpdateBy, lastUpdateDate, IdOwner)
                                        VALUES
                                        ('" . date('Y-m-d') . "','" . $IdBarang_Gr . "','" . $IdProject . "','i','" . $QtyTerima_Gr . "','" . $Hpp . "','y','" . $IdGrHd . "','" . $QtyTerima_Gr . "','" . $UserId . "',now(), '$IdOwner')
                                ");


    if ($q3 and $q4 and $q10) { //1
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



if ($JumlahBarang_Gr == $JumlahBerhasil_RubahRequest) { //2
    //mengubah status    tr_gr_hd e ==> b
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
    //$q5 = true;

    if ($q5) {
        //mengubah status PO tr_po_hd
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
            //parsia;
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

        //$q6 = true;
        if ($q6) {
            //berhasil semua ==> go to jurnal

            include 'Autojurnal_Pm.php';
        } else {
            //gagal q6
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

            echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali 5'); document.location.href='../../../../../media?page=c227&$a'; </script>";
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
                                                                IdProject = '" . $IdProject . "' AND
                                                                StatusGrHd = 'b'
                                                            ");

        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ualangi kembali(11.04)',
        );
    }
} else { //gagal //1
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

    echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali 3'); document.location.href='../../../../../media?page=c227&$a'; </script>";
}
