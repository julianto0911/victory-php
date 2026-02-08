<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateMandiri.php');
include('../../../../Function/DateTigaDigit.php');

// Load file autoload.php
require '../../../../vendor/autoload.php';
// Include librari PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

//default
$IdTrRekonHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrRekonHd']));

//content
$FileDraft = $_FILES['a_FileCsv']['name'];

//mengambil data settoing
$IdMsBank =  mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsBank']));
$Periode =  mysqli_real_escape_string($koneksi, trim($_POST['a_Periode']));
$PecahPeriode = explode("-", $Periode);
$TahunBulan = $PecahPeriode[1] . '-' . $PecahPeriode[0];
$PeriodeTahun = $PecahPeriode[1];

$TglAkhir = date('Y-m-t', strtotime("$TahunBulan-01"));

$q1 = mysqli_query($koneksi, "SELECT
                                    sys_bank_rekon.KolomDate,
                                    sys_bank_rekon.KolomKeterangan,
                                    sys_bank_rekon.KolomDebit,
                                    sys_bank_rekon.KolomCredit,
                                    sys_bank_rekon.KolomMixDC,
                                    sys_bank_rekon.KolomSaldo,
                                    sys_bank_rekon.KolomReferensi,
                                    sys_bank_rekon.StartRow,
                                    ms_bank.NmMsBank AS NmBankSetting,
                                    sys_bank_rekon.PecahChar
                                FROM
                                    sys_bank_rekon,
                                    ms_bank
                                WHERE
                                    sys_bank_rekon.IdSysBankRekon = ms_bank.IdSysBankRekon AND
                                    ms_bank.IdMsBank = '$IdMsBank' AND
                                    sys_bank_rekon.StatusSysBankRekon = 'y'
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$NmBankSetting = $data_q1['NmBankSetting'];
$KolomDate = $data_q1['KolomDate'];
$StartRow = $data_q1['StartRow'];
$KolomKeterangan = $data_q1['KolomKeterangan'];
$KolomSaldo = $data_q1['KolomSaldo'];
$KolomMixDC = $data_q1['KolomMixDC'];
$PecahChar = $data_q1['PecahChar'];
$KolomDebit = $data_q1['KolomDebit'];
$KolomCredit = $data_q1['KolomCredit'];
$KolomReferensi = $data_q1['KolomReferensi'];


//BCA
if (strpos($NmBankSetting, 'BCA') !== false) {
    $BankFilter = 'BCA';
} else if (strpos($NmBankSetting, 'Mandiri') !== false) {
    $BankFilter = 'Mandiri';
} else if (strpos($NmBankSetting, 'BTN') !== false) {
    $BankFilter = 'BTN';
} else if (strpos($NmBankSetting, 'Sinarmas') !== false) {
    $BankFilter = 'Sinarmas';
}

//echo 'BankFilter = ' . $BankFilter . '<br>';


if ($IdTrRekonHd != '' and $FileDraft != 'undefined' and $FileDraft != '') {
    //cek status tr_rekon_hd == a
    $q3 = mysqli_query($koneksi, "SELECT
                                        StatusRekonHd
                                    FROM
                                        tr_rekon_hd
                                    WHERE
                                        IdTrRekonHd = '$IdTrRekonHd'
                                ");
    $data_q3 = mysqli_fetch_assoc($q3);
    $StatusRekonHd = $data_q3['StatusRekonHd'];

    if ($StatusRekonHd == 'a') {
        $ext = pathinfo($_FILES['a_FileCsv']['name'], PATHINFO_EXTENSION);

        if ($ext == 'csv') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();

            $reader->setDelimiter($PecahChar); // Ganti dengan delimiter yang digunakan di file CSV Anda  //cekkkkkk

            $spreadsheet = $reader->load($_FILES['a_FileCsv']['tmp_name']); // Gunakan tmp_name untuk file yang diupload
            $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

            // Mulai proses dari baris ke-7 (indeks ke-6 pada array)
            $sheet = array_slice($sheet, $StartRow - 1);  // Menyaring array mulai dari baris ke-7

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                //MUTASI
                $Berhasil_q4 = true;

                //===========> MUTASI BCA
                if ($BankFilter == 'BCA') {
                    $saldoList = [];

                    foreach ($sheet as $row) {
                        //cek
                        $Tgl_Right_Cek = isset($row[$KolomDate]) ? $row[$KolomDate] : '';
                        $Pecah_1 = explode("/", $Tgl_Right_Cek);
                        $Tgl_Right = $TahunBulan . '-' . $Pecah_1[0];

                        //KETERANGAN RIGHT
                        $Ket_Right = isset($row[$KolomKeterangan]) ? $row[$KolomKeterangan] : '';


                        //JUMLAH MUTASI
                        $Jumlah_Right_cek = isset($row[$KolomMixDC]) ? $row[$KolomMixDC] : '';
                        $result1 = trim($Jumlah_Right_cek, " DB, CR");
                        $Jumlah_Right = str_replace(',', '', $result1);


                        //POSISI
                        if (strpos($Jumlah_Right_cek, 'DB') !== false) {
                            $Posisi_Right = 'C'; // uang keluar
                        } else if (strpos($Jumlah_Right_cek, 'CR') !== false) {
                            $Posisi_Right = 'D'; // uang masuk
                        }

                        //SALDO ROW
                        $Saldo_Right_cek =  isset($row[$KolomSaldo]) ? $row[$KolomSaldo] : '';
                        $Saldo_Right = str_replace(',', '', $Saldo_Right_cek);

                        if ($Jumlah_Right != '') {
                            // Menyimpan saldo ke dalam array
                            $saldoList[] = $Saldo_Right;

                            //INSET KE tr_rekon_rekor
                            $q4 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_rekon_rekor
                                                        (IdTrRekonHd, TglRekor, KetRekor, PosisiRekor, JumlahRekor)
                                                        VALUES
                                                        ('$IdTrRekonHd', '$Tgl_Right', '$Ket_Right', '$Posisi_Right', '$Jumlah_Right')
                                                ");
                            if (!$q4) {
                                $Berhasil_q4 = false;
                                break;
                            }
                        }
                    }

                    $SaldoAkhir_Right = end($saldoList);
                }

                //===========> MUTASI MANDIRI
                else if ($BankFilter == 'Mandiri') {

                    $saldoList = [];
                    foreach ($sheet as $row) {
                        $Tgl_Right_Cek = isset($row[$KolomDate]) ? $row[$KolomDate] : '';
                        $Tgl_Right_Cek2 = DateMandiri($Tgl_Right_Cek);
                        $date1 = DateTime::createFromFormat('d F Y', $Tgl_Right_Cek2);
                        if ($date1) {
                            $Tgl_Right = $date1->format('Y-m-d');
                        }


                        $Ket_Right = isset($row[$KolomKeterangan]) ? $row[$KolomKeterangan] : '';



                        $Jumlah_Credit = isset($row[$KolomCredit]) ? $row[$KolomCredit] : '';
                        $Jumlah_Debit = isset($row[$KolomDebit]) ? $row[$KolomDebit] : '';


                        if ($Jumlah_Debit > 0) {
                            $Posisi_Right = 'C'; //uang keluar
                            $Jumlah_Right = $Jumlah_Debit;
                        } else {
                            $Posisi_Right = 'D'; //uang masuk
                            $Jumlah_Right = $Jumlah_Credit;
                        }

                        $Saldo_Right =  isset($row[$KolomSaldo]) ? $row[$KolomSaldo] : '';


                        if ($Jumlah_Right != '') {
                            // Menyimpan saldo ke dalam array
                            $saldoList[] = $Saldo_Right;

                            //INSET KE tr_rekon_rekor
                            $q4 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_rekon_rekor
                                                        (IdTrRekonHd, TglRekor, KetRekor, PosisiRekor, JumlahRekor)
                                                        VALUES
                                                        ('$IdTrRekonHd', '$Tgl_Right', '$Ket_Right', '$Posisi_Right', '$Jumlah_Right')
                                                ");
                            if (!$q4) {
                                $Berhasil_q4 = false;
                                break;
                            }
                        }
                    }

                    $SaldoAkhir_Right = end($saldoList);
                }

                //===========> MUTASI BTN
                else if ($BankFilter == 'BTN') {
                    $saldoList = [];
                    $jumlahRightArray = [];
                    $posisiArray = [];

                    //echo 'SaldoAwalRekor = ' . $SaldoAwalRekor . '<br>';

                    foreach ($sheet as $row) {
                        $Tgl_Right_Cek = isset($row[$KolomDate]) ? $row[$KolomDate] : '';
                        $PecahTgl1 = explode("/", $Tgl_Right_Cek);
                        $Tgl_Right = $PeriodeTahun . '-' . $PecahTgl1[1] . '-' . $PecahTgl1[0];

                        $Ket_Right = isset($row[$KolomKeterangan]) ? $row[$KolomKeterangan] : '';

                        $Jumlah_Credit = isset($row[$KolomCredit]) ? $row[$KolomCredit] : '';
                        $Jumlah_Debit = isset($row[$KolomDebit]) ? $row[$KolomDebit] : '';

                        if ($Jumlah_Debit > 0) {
                            $Posisi_Right = 'C'; //uang keluar
                            $Jumlah_Right = $Jumlah_Debit;
                        } else {
                            $Posisi_Right = 'D'; //uang masuk
                            $Jumlah_Right = $Jumlah_Credit;
                        }



                        $Saldo_Right =  isset($row[$KolomSaldo]) ? $row[$KolomSaldo] : '';



                        if ($Jumlah_Right != '' and $Ket_Right != '') {

                            // Menyimpan saldo ke dalam array
                            $saldoList[] = $Saldo_Right;
                            $jumlahRightArray[] = $Jumlah_Right;
                            $posisiArray[] = $Posisi_Right;

                            //INSET KE tr_rekon_rekor
                            $q4 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_rekon_rekor
                                                        (IdTrRekonHd, TglRekor, KetRekor, PosisiRekor, JumlahRekor)
                                                        VALUES
                                                        ('$IdTrRekonHd', '$Tgl_Right', '$Ket_Right', '$Posisi_Right', '$Jumlah_Right')
                                                ");
                            if (!$q4) {
                                $Berhasil_q4 = false;
                                break;
                            }

                            //echo 'Posisi_Right = ' . $Posisi_Right . '<br>';
                            //echo 'Jumlah_Right = ' . $Jumlah_Right . '<br>';
                            //echo 'Saldo_Right = ' . $Saldo_Right . '<br>';
                            //echo  '<br>';
                        }
                    }

                    $JumlahRight_Akhir = end($jumlahRightArray);
                    $PosisiArray_Akhir = end($posisiArray);


                    if (!empty($saldoList) && count($saldoList) > 1) {
                        // Ambil elemen satu sebelum terakhir
                        $SaldoAkhir_RightCek = $saldoList[count($saldoList) - 2];
                        $SaldoAkhir_Right_Minus1 = $SaldoAkhir_RightCek;
                    }

                    if ($PosisiArray_Akhir == 'D') {
                        $SaldoAkhir_Right = $SaldoAkhir_Right_Minus1 + $JumlahRight_Akhir;
                    } else {
                        $SaldoAkhir_Right = $SaldoAkhir_Right_Minus1 - $JumlahRight_Akhir;
                    }


                    //echo 'SaldoAkhir_Right = ' . $SaldoAkhir_Right . '<br>';
                }

                //===========> MUTASI SINARMAS
                else if ($BankFilter == 'Sinarmas') {
                    $saldoList = [];
                    foreach ($sheet as $row) {
                        $Tgl_Right_Cek = isset($row[$KolomDate]) ? trim($row[$KolomDate], '"') : '';
                        $Tgl_Right = '';

                        $Ket_Right = isset($row[$KolomKeterangan]) ? $row[$KolomKeterangan] : '';
                        $Referensi_Right = isset($row[$KolomReferensi]) ? $row[$KolomReferensi] : '';
                        $KetTambahan = isset($row[$KolomMixDC]) ? $row[$KolomMixDC] : '';

                        $Jumlah_Debit_cek = isset($row[$KolomDebit]) ? $row[$KolomDebit] : '';
                        $Jumlah_Debit = str_replace(',', '', $Jumlah_Debit_cek);

                        $Jumlah_Credit_cek = isset($row[$KolomCredit]) ? $row[$KolomCredit] : '';
                        $Jumlah_Credit = str_replace(',', '', $Jumlah_Credit_cek);

                        $Saldo_Right_cek =  isset($row[$KolomSaldo]) ? $row[$KolomSaldo] : '';
                        $Saldo_Right = str_replace(',', '', $Saldo_Right_cek);



                        if (!empty($Tgl_Right_Cek)) {
                            // cek apakah string cocok pola tanggal
                            if (preg_match('/^\d{1,2} [A-Za-z]{3} \d{4}$/', $Tgl_Right_Cek)) {
                                // format "14 Aug 2025"
                                $dateObj = DateTime::createFromFormat('d M Y', $Tgl_Right_Cek);
                                $Tgl_Right = $dateObj ? $dateObj->format('Y-m-d') : '';
                            } elseif (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $Tgl_Right_Cek)) {
                                // format "14/08/2025"
                                $dateObj = DateTime::createFromFormat('d/m/Y', $Tgl_Right_Cek);
                                $Tgl_Right = $dateObj ? $dateObj->format('Y-m-d') : '';
                            }
                        }

                        if (!empty($Tgl_Right)) {
                            $saldoList[] = $Saldo_Right;

                            if ($Jumlah_Debit > 0) {
                                $Posisi_Right = 'C'; //uang keluar
                                $Jumlah_Right = $Jumlah_Debit;
                            } else {
                                $Posisi_Right = 'D'; //uang masuk
                                $Jumlah_Right = $Jumlah_Credit;
                            }

                            $Ket_Right = $Ket_Right . ' ' . $Referensi_Right . ' ' . $KetTambahan;


                            $q4 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_rekon_rekor
                                                        (IdTrRekonHd, TglRekor, KetRekor, PosisiRekor, JumlahRekor)
                                                        VALUES
                                                        ('$IdTrRekonHd', '$Tgl_Right', '$Ket_Right', '$Posisi_Right', '$Jumlah_Right')
                                                ");

                            if (!$q4) {
                                $Berhasil_q4 = false;
                                break;
                            }




                            /*
                            echo 'Tgl_Right = ' . $Tgl_Right . '<br>';
                            echo 'Ket_Right = ' . $Ket_Right . '<br>';
                            echo 'Referensi_Right = ' . $Referensi_Right . '<br>';
                            echo 'KetTambahan = ' . $KetTambahan . '<br>';
                            echo 'Ket_Right = ' . $Ket_Right . '<br>';
                            echo 'Jumlah_Debit = ' . $Jumlah_Debit . '<br>';
                            echo 'Jumlah_Credit = ' . $Jumlah_Credit . '<br>';
                            echo 'Saldo_Right = ' . $Saldo_Right . '<br>';
                            echo  '<br>';
                            */
                        }
                    }

                    $SaldoAkhir_Right = end($saldoList);
                }

                // SALDO AKHIR
                $q6 =  mysqli_query($koneksi, "INSERT INTO
                                                    tr_rekon_sa
                                                    (IdMsBank, Periode, SaldoAkhir, StatusRekonSa, IdTrRekonHd)
                                                    VALUES
                                                    ('$IdMsBank', '$Periode', '$SaldoAkhir_Right', 'a', '$IdTrRekonHd')
                                                ");



                if ($q4 && $q6) {
                    mysqli_commit($koneksi);
                    ob_start();
                    include "AddNewRecon_View.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Statement uploaded successfully',
                        'html' => $html
                    );
                } else {
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                    );
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> File harus dalam bentuk csv !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> CSV gagal diupload karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi file dulu !',
    );
}

echo json_encode($response);
