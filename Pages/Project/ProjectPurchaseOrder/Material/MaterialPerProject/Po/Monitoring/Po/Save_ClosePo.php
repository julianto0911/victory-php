<?php
session_start();
//mengambil session login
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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['CheckDulu_ClosePo'])) {
    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_ClosePo']));
    $IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_ClosePo']));
    $AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_ClosePo']));
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_ClosePo']));

    $IdSupplier_ClosePo = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_ClosePo']));

    //cek status tr_po_hd == e
    $q2 = mysqli_query($koneksi, "SELECT
                                        IdPoHd,
                                        Ppn AS IdPpn,
                                        PphId AS IdPph,
                                        TotalCost AS TotalCostOld
                                    FROM
                                        tr_po_hd
                                    WHERE
                                        IdPoHd = '" . $IdPoHd . "' AND
                                        IdProject = '" . $IdProjectDefault . "' AND
                                        IdSupplier = '" . $IdSupplier_ClosePo . "' AND
                                        StatusPoHd = 'e'
                                    ");
    $adaData_q2 = mysqli_num_rows($q2);

    $data_q200 = mysqli_fetch_array($q2);
    $IdPpn = $data_q200['IdPpn'];
    $q201 = mysqli_query($koneksi, "SELECT
                                            NilaiTax AS PersenPpn
                                        FROM
                                            ms_tax
                                        WHERE
                                            IdTax = '" . $IdPpn . "'
                                    ");
    $data_q201 = mysqli_fetch_array($q201);
    $PersenPpn = $data_q201['PersenPpn'];




    $IdPph = $data_q200['IdPph'];
    $q202 = mysqli_query($koneksi, "SELECT
                                            NilaiTax AS PersenPph
                                        FROM
                                            ms_tax
                                        WHERE
                                            IdTax = '" . $IdPph . "'
                                    ");
    $data_q202 = mysqli_fetch_array($q202);
    $PersenPph = $data_q202['PersenPph'];

    $TotalCostOld = $data_q200['TotalCostOld'];




    if ($adaData_q2 == 1) {
        //memindahkan data tr_po_hd ----> tr_po_hd_old status di old == f
        $q8 = mysqli_query($koneksi, "INSERT INTO 
                                            tr_po_hd_old 
                                                SELECT * from tr_po_hd 
                                                    WHERE 
                                                    IdPoHd = '" . $IdPoHd . "' AND
                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                    IdSupplier = '" . $IdSupplier_ClosePo . "' and
                                                    StatusPoHd = 'e'
                                                ");

        if ($q8) {
            $q9 = mysqli_query($koneksi, "INSERT INTO 
                                                tr_po_dt_old 
                                                    SELECT * from tr_po_dt 
                                                WHERE 
                                                    IdPoHd = '" . $IdPoHd . "' 
                                            ");
            if ($q9) {
                //AMBIL DATA DARI tr_po_request_dt
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_po_dt.IdPoReqDt,
                                                    tr_po_dt.IdBarang,
                                                    tr_po_dt.QtyOrder,
                                                    tr_po_dt.HargaSatuan,
                                                    tr_po_dt.IdPoDt,
                                                    tr_po_request_dt.QtySupply
                                                FROM
                                                    tr_po_request_dt,
                                                    tr_po_dt
                                                WHERE
                                                    tr_po_request_dt.IdPoHd = '" . $IdPoHd . "' and
                                                    tr_po_request_dt.IdProject = '" . $IdProjectDefault . "' AND
                                                    tr_po_request_dt.StatusPoReq in ('f','c') AND
                                                    tr_po_dt.IdPoReqDt = tr_po_request_dt.IdPoReqDt AND
                                                    tr_po_dt.IdBarang = tr_po_request_dt.IdBarang AND
                                                    tr_po_dt.StatusPoDt in ('a','b')
                                            ");
                $JumlahYangDirubah = mysqli_num_rows($q1);
                $JumlahBerhasil_PoDt = 0;
                $JumlahBerhasil_Req = 0;

                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $IdPoDt  = $data_q1['IdPoDt'];
                    $IdPoReqDt = $data_q1['IdPoReqDt'];
                    $IdBarang = $data_q1['IdBarang'];
                    $QtyOrder = $data_q1['QtyOrder'];
                    $HargaSatuan = $data_q1['HargaSatuan'];


                    $QtySupply = $data_q1['QtySupply'];
                    $Subtotal = $QtySupply * $HargaSatuan;
                    $Subtotal_awal = $QtyOrder * $HargaSatuan;


                    //mengubah tr_po_dt //oke
                    $q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_po_dt
                                                        SET
                                                            QtyOrder = '" . $QtySupply . "',
                                                            Subtotal = '" . $Subtotal . "',
                                                            StatusPoDt = 'c',
                                                            LastUpdateBy = '" . $UserId . "',
                                                            LastUpdateDate = now()
                                                        WHERE
                                                            IdPoHd = '" . $IdPoHd . "' AND
                                                            IdPoDt =  '" . $IdPoDt . "' AND
                                                            IdPoReqDt =  '" . $IdPoReqDt . "' AND
                                                            IdBarang = '" . $IdBarang . "' AND
                                                            StatusPoDt in ('a','b')
                                                    ");
                    if ($q3) {
                        $JumlahBerhasil_PoDt++;
                    } else {
                        $JumlahBerhasil_PoDt--;
                    }

                    $q4 = mysqli_query($koneksi, "UPDATE
                                                        tr_po_request_dt
                                                    SET
                                                        StatusPoReq = 'd'
                                                    WHERE
                                                        IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                        IdBarang = '" . $IdBarang . "' AND
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        StatusPoReq in ('f','c') AND
                                                        IdPoHd = '" . $IdPoHd . "'
                                                ");

                    if ($q4) {
                        $JumlahBerhasil_Req++;
                    } else {
                        $JumlahBerhasil_Req--;
                    }

                    if ($JumlahBerhasil_PoDt == $JumlahYangDirubah and $JumlahYangDirubah == $JumlahBerhasil_Req) {
                        $q6 = mysqli_query($koneksi, "SELECT
                                                            SUM(Subtotal) AS GrandTotal_po
                                                        FROM
                                                            tr_po_dt
                                                        WHERE
                                                            IdPoHd = '" . $IdPoHd . "' AND
                                                            StatusPoDt = 'c'
                                                    ");
                        $data_q6 = mysqli_fetch_array($q6);
                        $TotalDpp =  $data_q6['GrandTotal_po'];

                        //mengambil pajak2
                        $NilaiPpn = (($TotalDpp * $PersenPpn) / 100);
                        $NilaiPph = (($TotalDpp * $PersenPph) / 100);

                        $GrandTotal_po = $TotalDpp + $NilaiPpn - $NilaiPph + $TotalCostOld;

                        $q5 = mysqli_query($koneksi, "UPDATE 
                                                            tr_po_hd
                                                        SET
                                                            StatusPoHd = 'd',
                                                            TotalDpp= '" . $TotalDpp . "',
                                                            NilaiPpn= '" . $NilaiPpn . "',
                                                            NilaiPph= '" . $NilaiPph . "',
                                                            GrandTotalPoHd = '" . $GrandTotal_po . "',
                                                            LastUpdateBy = '" . $UserId . "',
                                                            LastUpdateDate = now()
                                                        WHERE
                                                            IdPoHd = '" . $IdPoHd . "' AND
                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                            IdSupplier = '" . $IdSupplier_ClosePo . "' AND 
                                                            StatusPoHd = 'e'
                                                        ");

                        if ($q5) {
                            ob_start();
                            include "../View_MonitoringMaterial.php";
                            $html = ob_get_contents();
                            ob_end_clean();

                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                PO Material No # ' . $IdPoHd . ' berhasil ditutup',
                                'html' => $html
                            );
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 5',
                            );
                        }
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 3+4',
                        );
                    }
                }
            } else {
                //gagal q9
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 9',
                );
            }
        } else {
            //gagal q8
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 8',
            );
        }
    } else {
        //status telah beryubah
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status transaksi sudah berubah. Silahkan refresh browser dan ulangi kembali',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu',
    );
}

echo json_encode($response);
