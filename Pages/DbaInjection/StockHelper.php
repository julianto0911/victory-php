<?php
include('../../Connection__/DbaConnection.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
mysqli_begin_transaction($koneksi);
try {
    $Berhasil_q2 = true;
    $q1 = mysqli_query($koneksi, "SELECT
                                    IdStockcard,
                                    IdProject
                                FROM
                                    rpt_stockcard
                            ");

    while ($data_q1 = mysqli_fetch_assoc($q1)) {
        $IdStockcard = $data_q1['IdStockcard'];
        $IdProject = $data_q1['IdProject'];

        $q2 = mysqli_query($koneksi, "UPDATE
                                            rpt_stockcard
                                        SET
                                            IdOwner = '$IdProject' 
                                        WHERE
                                            IdStockcard  = '$IdStockcard' AND
                                            IdProject = '$IdProject'
                                    ");

        if (!$q2) {
            $Berhasil_q2 = false;
            break;
        }

        if ($Berhasil_q2) {
            mysqli_commit($koneksi);
            echo 'IdStockcard = ' . $IdStockcard . '  ';
            echo 'IdProject = ' . $IdProject . 'Berhasl <br>';
        } else {
            mysqli_rollback($koneksi);
            echo 'GAGAL !!';
        }
    }
} catch (Exception $e) {
    mysqli_rollback($koneksi);
}
