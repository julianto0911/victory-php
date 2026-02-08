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

date_default_timezone_set('Asia/Jakarta');


$NilaiValidasi_FormAddCost_cek = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormAddCost']));
$PakaiRap_FormAddCost  = mysqli_real_escape_string($koneksi, trim($_POST['PakaiRap_FormAddCost']));

//default
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_Default_FormAddCost']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Default_FormAddCost']));
$Ppn_dba  = mysqli_real_escape_string($koneksi, trim($_POST['Ppn_Default_FormAddCost']));  //default
$PphId  = mysqli_real_escape_string($koneksi, trim($_POST['PphId_FormAddCost']));  //default
$KoefDpp  = mysqli_real_escape_string($koneksi, trim($_POST['KoefDpp_FormAddCost']));






if ($PakaiRap_FormAddCost == 'n') {
    $NilaiValidasi_FormAddCost = '1';

    $q100 = mysqli_query($koneksi, "SELECT
                                                ms_inventory_barang.KdMsCoaProjectDt
                                            FROM
                                                tr_po_dt,
                                                ms_inventory_barang
                                            WHERE
                                                tr_po_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                tr_po_dt.IdBarang = ms_inventory_barang.IdBarang 
                                            ");

    $data_q100 = mysqli_fetch_array($q100);
    $KdMsCoaProjectDt_FormAddCost = $data_q100['KdMsCoaProjectDt'];
} else {
    $NilaiValidasi_FormAddCost = $NilaiValidasi_FormAddCost_cek;
    $KdMsCoaProjectDt_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormAddCost']));
}


//pakai rap
if ($NilaiValidasi_FormAddCost != 'undefined' or $NilaiValidasi_FormAddCost != 0) {

    //content
    $IdGeneralCost_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['IdGeneralCost_FormAddCost']));

    $PakaiRap_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['PakaiRap_FormAddCost']));
    $NilaiValidasi_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormAddCost']));
    $TotalSummary_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['TotalSummary_FormAddCost']));
    $TotalThisOrder_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['TotalThisOrder_FormAddCost']));
    $Ket_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['Ket_FormAddCost']));

    $JumlahBiayaKotor_FormAddCostKotor = mysqli_real_escape_string($koneksi, trim($_POST['JumlahBiayaKotor_FormAddCost']));
    $JumlahBiayaKotor_FormAddCostKotor1 = trim(preg_replace("/[^0-9,]/", "", $JumlahBiayaKotor_FormAddCostKotor), ".,");
    $JumlahBiayaKotor_FormAddCost = trim(preg_replace("/[,]/", ".", $JumlahBiayaKotor_FormAddCostKotor1), ".,"); //harga koma

    $IdTax_Campur = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn_FormAddCost'])); //ppn
    $PecahPpn = explode(",", $IdTax_Campur);
    $IdPpn = $PecahPpn[0];
    $PersenPpn = $PecahPpn[1];

    $IdPph_Campur  = mysqli_real_escape_string($koneksi, trim($_POST['IdPph_FormAddCost']));
    $PecahPph = explode(",", $IdPph_Campur);
    $IdPph = $PecahPph[0];
    $PersenPph = $PecahPph[1];

    //echo 'IdPph = ' . $IdPph . '<br>';
    //echo 'PersenPph = ' . $PersenPph . '<br>';

    //cek sisa limit
    if ($TotalSummary_FormAddCost >= 0) {
        //budget lewat
        if ($IdGeneralCost_FormAddCost != 'null' and $JumlahBiayaKotor_FormAddCost != '' and $IdTax_Campur != 'null' and $IdPph_Campur != 'null') {

            //cek mappin biaya yang sama
            $q2 = mysqli_query($koneksi, "SELECT
                                                    IdPoCostDt
                                                FROM
                                                    tr_po_cost_dt
                                                WHERE
                                                    IdPoHd = '" . $IdPoHd . "' AND
                                                    IdGeneralCost = '" . $IdGeneralCost_FormAddCost . "' 
                                                ");

            $ada_q2 = mysqli_num_rows($q2);

            if ($ada_q2 == 0) {
                //cek harus kode pajakl yang sama
                $q21 = mysqli_query($koneksi, "SELECT
                                                    tr_po_cost_dt.IdTax AS IdPpnCekCost
                                                FROM
                                                    tr_po_cost_dt
                                                WHERE
                                                    tr_po_cost_dt.IdPoHd = '$IdPoHd' 
                                            ");

                $data_q21 = mysqli_fetch_assoc($q21);
                $IdPpnCekCost = $data_q21['IdPpnCekCost'];

                //echo 'IdPpn = ' . $IdPpn . '<br>';
                //echo 'IdPpnCekCost = ' . $IdPpnCekCost . '<br>';
                //echo 'Ppn_dba = ' . $Ppn_dba . '<br>';

                if ($IdPpn == $Ppn_dba) {

                    //mengambil besar tax
                    $NilaiPpn = ($PersenPpn * $JumlahBiayaKotor_FormAddCost) / 100;
                    $NilaiPph = 0 - (($PersenPph * $JumlahBiayaKotor_FormAddCost) / 100);
                    $JumlahBersih = $JumlahBiayaKotor_FormAddCost + $NilaiPpn + $NilaiPph;


                    $q1 = mysqli_query($koneksi, "INSERT INTO 
                                                        tr_po_cost_dt
                                                        (IdPoHd, IdGeneralCost, JumlahKotor, IdTax, JumlahTax, IdPph, JumlahPph, JumlahBersih, StatusCostDt, KetCostDt, KdMsCoaProjectDt)
                                                        VALUES
                                                        ('" . $IdPoHd . "','" . $IdGeneralCost_FormAddCost . "','" . $JumlahBiayaKotor_FormAddCost . "','" . $IdPpn . "','" . $NilaiPpn . "','" . $IdPph . "','" . $NilaiPph . "','" . $JumlahBersih . "','a','" . $Ket_FormAddCost . "','" . $KdMsCoaProjectDt_FormAddCost . "')
                                                    ");

                    if ($q1) {
                        ob_start();
                        include "View_PoMaterial.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : 
                                    Other Cost  berhasil ditambahkan',
                            'html' => $html
                        );
                    } else {
                        $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_po_cost_dt
                                                                WHERE
                                                                    IdPoHd = '" . $IdPoHd . "' AND
                                                                    IdGeneralCost  = '" . $IdGeneralCost_FormAddCost . "' AND
                                                                    JumlahKotor  = '" . $JumlahBiayaKotor_FormAddCost . "' AND
                                                                    IdTax = '" . $IdPpn . "' AND
                                                                    JumlahTax = '" . $NilaiPpn . "' AND
                                                                    JumlahBersih = '" . $JumlahBersih . "' AND
                                                                    StatusCostDt = 'a' AND
                                                                    KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_FormAddCost . "' 
                                                            ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Komponen pajak other cost harus sama !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Biaya yang sama sudah ada di PO ini !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi semua data yang diperlukan !',
            );
        }
    } else {
        //budget 
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Validation Failed. Tidak ada budget !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lakukan validasi dulu !',
    );
}



echo json_encode($response);
