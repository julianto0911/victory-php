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
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
//include '../../../../../../../Function/NotifTelegramTest.php';


date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAdd']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHdDefault_FormAdd']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormAdd']));

//header
$TglMulaiOpname = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMulaiOpname'])));
$TglSelesaiOpname = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSelesaiOpname'])));
$CatOpnameHd = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['CatOpnameHd']))));
$JumlahTukang_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['JumlahTukang_FormAdd']));
$UpahMaxPayOff_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['UpahMaxPayOff_FormAdd']));

$JumlahData_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData_FormAdd']));

//hutang ,amdor
$GrandTotalCn_FormAddKotor = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotalCn_FormAdd']));
$GrandTotalCn_FormAddKotor1 = trim(preg_replace("/[^0-9,]/", "", $GrandTotalCn_FormAddKotor), ".,");
$GrandTotalCn_FormAdd = trim(preg_replace("/[,]/", ".", $GrandTotalCn_FormAddKotor1), ".,");



$MaxBayar_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['MaxBayar_FormAdd']));

//tele notif
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormAdd']));
$TelegramNotif_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormAdd']));

if ($IdProjectDefault != '' and $IdSpkUpahHd != '' and $TabWindow != '' and $TglMulaiOpname != '--' and $TglSelesaiOpname != '--'  and $JumlahTukang_FormAdd != '') {
    if ($GrandTotalCn_FormAdd <= $MaxBayar_FormAdd) {
        if ($TglMulaiOpname < $TglSelesaiOpname) {
            //cek tanggal periode
            $q1 = mysqli_query($koneksi, "SELECT 
                                            MAX(TglSelesaiOpname) AS TglTerakhirOpname
                                        FROM
                                            tr_opname_upah_hd
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                        ");
            $data_q1 = mysqli_fetch_array($q1);
            $TglTerakhirOpname = $data_q1['TglTerakhirOpname'];

            if ($TglTerakhirOpname != '') {
                $TglAwalPeriodeBaru = date('Y-m-d', strtotime("1 days", strtotime($TglTerakhirOpname)));
            } else {
                $TglAwalPeriodeBaru = $TglMulaiOpname;
            }

            if ($TglMulaiOpname == $TglAwalPeriodeBaru) {
                $Jumlah_VolOpname_FormAdd_SdTerakhir_YangKosong = 0;
                $Jumlah_VolOpname_FormAdd_SdTerakhir_YangMelebihiSpk = 0;
                $Jumlah_VolOpname_FormAdd_SdTerakhir_YangLebihKecilDariSpk = 0;

                for ($i = 1; $i <= $JumlahData_FormAdd; $i++) {
                    $IdSpkUpahDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahDt_FormAdd' . $i]));
                    $VolOpname_FormAdd_SdTerakhir = mysqli_real_escape_string($koneksi, trim($_POST['VolOpname_FormAdd' . $i]));
                    $VolSpk_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['VolSpk_FormAdd' . $i]));
                    $LastVol_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['LastVol_FormAdd' . $i]));

                    //echo 'IdSpkUpahDt_FormAdd = '.$IdSpkUpahDt_FormAdd.'==========   ';
                    //echo 'VolOpname_FormAdd_SdTerakhir = '.$VolOpname_FormAdd_SdTerakhir.'==========   ';
                    //echo 'LastVol_FormAdd = '.$LastVol_FormAdd.'==========   ';
                    //echo '===================================   ';

                    //ada col sampai hari ini yang berlum terisi
                    if ($VolOpname_FormAdd_SdTerakhir == '') {
                        $Jumlah_VolOpname_FormAdd_SdTerakhir_YangKosong++;
                    }

                    //vol yang diisi melebihi spk
                    if ($VolOpname_FormAdd_SdTerakhir > $VolSpk_FormAdd) {
                        $Jumlah_VolOpname_FormAdd_SdTerakhir_YangMelebihiSpk++;
                    }

                    //vol yang diisi kurang dari sampai periode lalu
                    if ($VolOpname_FormAdd_SdTerakhir < $LastVol_FormAdd) {
                        $Jumlah_VolOpname_FormAdd_SdTerakhir_YangLebihKecilDariSpk++;
                    }
                }

                if ($Jumlah_VolOpname_FormAdd_SdTerakhir_YangKosong == 0) {
                    if ($Jumlah_VolOpname_FormAdd_SdTerakhir_YangMelebihiSpk == 0) {
                        if ($Jumlah_VolOpname_FormAdd_SdTerakhir_YangLebihKecilDariSpk == 0) {
                            //MEMBUAT NOMOR OTOMATIS
                            $SetNoDoc = 'SOU';
                            $tgl = date('y/m');
                            $query = mysqli_query($koneksi, "SELECT MAX(IdOpnameUpahHd) as maxid FROM tr_opname_upah_hd WHERE IdOpnameUpahHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
                            $result = mysqli_fetch_array($query);
                            $maxid = $result['maxid'];
                            $no_urut = substr($maxid, -4);
                            if ($no_urut == "") {
                                $new_urut = 1;
                            } else {
                                $new_urut = $no_urut + 1;
                            }
                            $IdOpnameUpahHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                            /*
                            echo 'IdOpnameUpahHd = ' . $IdOpnameUpahHd . '<br>';
                            echo '$IdSpkUpahHd = ' . $IdSpkUpahHd . '<br>';
                            echo '$TglMulaiOpname = ' . $TglMulaiOpname . '<br>';
                            echo '$TglSelesaiOpname = ' . $TglSelesaiOpname . '<br>';
                            echo '$CatOpnameHd = ' . $CatOpnameHd . '<br>';
                            echo '$JumlahTukang_FormAdd = ' . $JumlahTukang_FormAdd . '<br>';
                            echo '$UserId = ' . $UserId . '<br>';
                            echo '$GrandTotalCn_FormAdd = ' . $GrandTotalCn_FormAdd . '<br>';
                            */

                            //INSERT DATABASE   
                            $q2 = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_opname_upah_hd
                                                                    (IdOpnameUpahHd, TglDoc, IdSpkUpahHd, TglMulaiOpname, TglSelesaiOpname, CatatanHd, JumlahTukang, StatusOpnameUpahHd, InputBy, InputDate, TotalPotongCn)
                                                                    VALUES
                                                                    ('$IdOpnameUpahHd','" . date('Y-m-d') . "','$IdSpkUpahHd','$TglMulaiOpname','$TglSelesaiOpname','$CatOpnameHd','$JumlahTukang_FormAdd', 'a','$UserId',now(),'$GrandTotalCn_FormAdd')
                                                            ");
                            if ($q2) {
                                $JumlahBerhasilQ5 = 0;
                                for ($i = 1; $i <= $JumlahData_FormAdd; $i++) {
                                    $IdSpkUpahDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahDt_FormAdd' . $i]));
                                    $VolSpk_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['VolSpk_FormAdd' . $i]));
                                    $LastVol_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['LastVol_FormAdd' . $i]));

                                    $VolOpname_FormAdd_SdTerakhir = mysqli_real_escape_string($koneksi, trim($_POST['VolOpname_FormAdd' . $i]));
                                    $VolOpname_FormAdd = $VolOpname_FormAdd_SdTerakhir - $LastVol_FormAdd;

                                    $q5 = mysqli_query($koneksi, "INSERT INTO
                                                                            tr_opname_upah_dt
                                                                            (IdOpnameUpahHd, IdSpkUpahDt, OpnameVolume)
                                                                            VALUES
                                                                            ('" . $IdOpnameUpahHd . "','" . $IdSpkUpahDt_FormAdd . "','" . $VolOpname_FormAdd . "')
                                                                    ");
                                    if ($q5) {
                                        $JumlahBerhasilQ5++;
                                    }
                                }

                                if ($JumlahBerhasilQ5 == $JumlahData_FormAdd) {
                                    //menambahkan hutang mandor
                                    if ($GrandTotalCn_FormAdd > 0) {

                                        $q6 = mysqli_query($koneksi, "INSERT INTO
                                                                            tr_upah_cn_pay
                                                                            (IdSpkUpahHd, NoTransaksi, JumlahBayar, StatusUpahCnPay)
                                                                            VALUES
                                                                            ('$IdSpkUpahHd', '$IdOpnameUpahHd', '$GrandTotalCn_FormAdd', 'a')
                                                                        ");

                                        if ($q6) {
                                            $LanjutHutang = true;
                                        } else {
                                            $LanjutHutang = false;
                                        }
                                    } else {
                                        $LanjutHutang = true;
                                    }


                                    if ($LanjutHutang == true) {
                                        ob_start();
                                        include "View_OpnameUpah.php";
                                        $html = ob_get_contents();
                                        ob_end_clean();

                                        $response = array(
                                            'status' => 'sukses',
                                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                        Opname SPK Upah No ' . $IdOpnameUpahHd . ' Untuk SPK No ' . $IdSpkUpahHd . ' berhasil dibuat.',
                                            'html' => $html
                                        );
                                    } else {
                                        //gagal q6
                                        for ($j = 1; $j <= $JumlahDataCreditNote_FormAdd; $j++) {
                                            $IdUpahCnDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdUpahCnDt_FormAdd' . $j]));

                                            $gagal_q6 = mysqli_query($koneksi, "UPDATE
                                                                                                    tr_upah_cn_dt
                                                                                                SET
                                                                                                    StatusUpahCnDt = 'b',
                                                                                                    OpnamePotong = null
                                                                                                where
                                                                                                    IdUpahCnDt  = '" . $IdUpahCnDt_FormAdd . "' AND
                                                                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                                    StatusUpahCnDt = 'c' 
                                                                                                ");
                                        }

                                        //gagal q2
                                        $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                                        tr_opname_upah_hd
                                                                                    WHERE
                                                                                        IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' AND
                                                                                        TglDoc = '" . date('Y-m-d') . "' AND
                                                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                        TglMulaiOpname = '" . $TglMulaiOpname . "' AND
                                                                                        TglSelesaiOpname = '" . $TglSelesaiOpname . "' AND
                                                                                        CatatanHd = '" . $CatOpnameHd . "' AND
                                                                                        StatusOpnameUpahHd = 'a' AND
                                                                                        InputBy = '" . $UserId . "'                                          
                                                                                ");


                                        //gagal q5
                                        $gagal_q5 = mysqli_query($koneksi, "DELETE FROM 
                                                                                            tr_opname_upah_dt
                                                                                        WHERE
                                                                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' 
                                                                                        ");

                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal Silahkan ulangi kembali!',
                                        );
                                    }
                                } else {
                                    //gagal q2
                                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                                tr_opname_upah_hd
                                                                            WHERE
                                                                                IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' AND
                                                                                TglDoc = '" . date('Y-m-d') . "' AND
                                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                TglMulaiOpname = '" . $TglMulaiOpname . "' AND
                                                                                TglSelesaiOpname = '" . $TglSelesaiOpname . "' AND
                                                                                CatatanHd = '" . $CatOpnameHd . "' AND
                                                                                StatusOpnameUpahHd = 'a' AND
                                                                                InputBy = '" . $UserId . "'                                          
                                                                            ");

                                    //gagal q5
                                    $gagal_q5 = mysqli_query($koneksi, "DELETE FROM 
                                                                                tr_opname_upah_dt
                                                                            WHERE
                                                                                IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' 
                                                                            ");



                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal Silahkan ulangi kembali!',
                                    );
                                }
                            } else {
                                //gagal q2
                                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_opname_upah_hd
                                                                        WHERE
                                                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' AND
                                                                            TglDoc = '" . date('Y-m-d') . "' AND
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                            TglMulaiOpname = '" . $TglMulaiOpname . "' AND
                                                                            TglSelesaiOpname = '" . $TglSelesaiOpname . "' AND
                                                                            CatatanHd = '" . $CatOpnameHd . "' AND
                                                                            StatusOpnameUpahHd = 'a' AND
                                                                            InputBy = '" . $UserId . "'
                                                                    ");
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 21!',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada volume sampai hari ini yang diisi lebih kecil dari volume sampai dengan periode lalu !' . $Jumlah_VolOpname_FormAdd_SdTerakhir_YangLebihKecilDariSpk,
                            );
                        }
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada volume sampai hari ini yang diisi melebihi spk !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada volume sampai hari ini yang belum diisi !',
                    );
                }
            } else {
                //periode tidak sesuai
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Periode akhir opname tercatat tanggal ' . datetoindo($TglTerakhirOpname) . '. Silahkan pilih periode mulai untuk opname ini tgl ' . datetoindo($TglAwalPeriodeBaru) . ' !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tanggal selesai opname harus lebih besar dari tanggal mulainya !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maksimal bayar kasbon tidak boleh lebih besar dari Rp. ' . number_format($MaxBayar_FormAdd) . '!',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}



echo json_encode($response);
