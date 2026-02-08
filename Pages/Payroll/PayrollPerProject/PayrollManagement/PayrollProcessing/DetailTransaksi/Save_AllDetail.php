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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/DateTigaDigit.php');
include('../../../../../../Function/TglFinger.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/TglBulanTahun.php');
include('../../../../../../Function/hitungPeriodeGaji.php');

/*catatam
AllAdjustment dan  GeneralAdjustment  dari tr_payroll_result isinya sama yaitu dari total table tr_payroll_result
*/

// Get POST data
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultDetail_view']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindow_view']));
$LastIdPay = mysqli_real_escape_string($koneksi, trim($_POST['LastIdPay_view']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefaultDetail_view']));

$a = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow . '&detail_3=' . $LastIdPay);
$b = ('detail_1=' . $IdProjectDefault . '&detail_2=4');

//content
$JumlahDataKirim = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataKirim']));

//status
$q00 = mysqli_query($koneksi, "SELECT
                                    tr_payroll_hd.StatusHd,
                                    tr_payroll_hd.Periode AS PeriodeHd
                                FROM
                                    tr_payroll_hd
                                WHERE
                                    tr_payroll_hd.IdPayroll = '$LastIdPay'
                            ");
$data_q00 = mysqli_fetch_assoc($q00);
$StatusHd = $data_q00['StatusHd'];
$PeriodeHd = $data_q00['PeriodeHd'];

$TglAwal = mysqli_real_escape_string($koneksi, trim($_POST['TglAwal_view']));
$TglAkhir = mysqli_real_escape_string($koneksi, trim($_POST['TglAkhir_view']));

//acc date
$AccDateDraft = new DateTime($PeriodeHd);
$AccDateDraft->modify('last day of this month');
$AccDate =  $AccDateDraft->format('Y-m-d');

//setting
$qs7 = mysqli_query($koneksi, "SELECT
                                    * 
                                FROM
                                    ms_payroll_coa
                                WHERE 
                                    IdProject = '$IdProjectDefault' AND
                                    StatusPayrollCoa = 'L'
                            ");

$ada_qs7 = mysqli_num_rows($qs7);
if ($ada_qs7 > 0) {
    $data_qs7 = mysqli_fetch_assoc($qs7);
    $CoaBiayaGaji = $data_qs7['CoaBiayaGaji'];
    $CoaAdjustment = $data_qs7['CoaAdjustment'];
    $CoaTunjUm = $data_qs7['CoaTunjUm'];
    $CoaBiayaLembur = $data_qs7['CoaBiayaLembur'];
    $CoaThr = $data_qs7['CoaThr'];
    $CoaTunjTax = $data_qs7['CoaTunjTax'];
    $CoaHutangBpjs = $data_qs7['CoaHutangBpjs']; //all jaminan
    $CoaHutangPajak = $data_qs7['CoaHutangPajak'];
    $CoaHutangGaji = $data_qs7['CoaHutangGaji'];
    $IdSupplierHutangHaji = $data_qs7['IdBills'];
    $IdTaxPph21 = $data_qs7['IdTax'];
}

//$KdCoa_HutangJamsostek = '20003002';

//echo 'PeriodeHd = ' . $PeriodeHd . '<br>';
//echo 'AccDate = ' . $AccDate . '<br>';

//=====> SUBMIT DATA
if (isset($_POST['BttnSave_Proses'])) {
    if ($StatusHd == 'a') {
        if ($LastIdPay and $JumlahDataKirim > 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $success = true;
                for ($i = 0; $i < $JumlahDataKirim; $i++) {
                    $IdEmpKirim = mysqli_real_escape_string($koneksi, trim($_POST['IdEmpKirim-' . $i]));

                    $BasicSalaryKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['BasicSalaryKirim-' . $i]));
                    $BasicSalaryKirim = round((float)$BasicSalaryKirim_0, 2);

                    $MealAloKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['MealAloKirim-' . $i]));
                    $MealAloKirim = round((float)$MealAloKirim_0, 2);

                    $OvertimePayKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['OvertimePayKirim-' . $i]));
                    $OvertimePayKirim = round((float)$OvertimePayKirim_0, 2);

                    $ThrKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['ThrKirim-' . $i]));
                    $ThrKirim = round((float)$ThrKirim_0, 2);

                    $LatePinaltyKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['LatePinaltyKirim-' . $i]));
                    $LatePinaltyKirim = round((float)$LatePinaltyKirim_0, 2);

                    $TunjAbsenKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['TunjAbsenKirim-' . $i]));
                    $TunjAbsenKirim = round((float)$TunjAbsenKirim_0, 2);

                    $AllAdjustmentKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['AllAdjustmentKirim-' . $i]));
                    $AllAdjustmentKirim = round((float)$AllAdjustmentKirim_0, 2);

                    $TaxAloKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['TaxAloKirim-' . $i]));
                    $TaxAloKirim = round((float)$TaxAloKirim_0, 2);

                    $TaxBaseKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['TaxBaseKirim-' . $i]));
                    $TaxBaseKirim = round((float)$TaxBaseKirim_0, 2);

                    $TaxAmountKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['TaxAmountKirim-' . $i]));
                    $TaxAmountKirim = round((float)$TaxAmountKirim_0, 2);

                    $TakeHomePayKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['TakeHomePayKirim-' . $i]));
                    $TakeHomePayKirim = round((float)$TakeHomePayKirim_0, 2);

                    $IdTerDtKirim = mysqli_real_escape_string($koneksi, trim($_POST['IdTerDtKirim-' . $i]));

                    $TotalPremiDitanggungPerusahaanKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['TotalPremiDitanggungPerusahaanKirim-' . $i]));
                    $TotalPremiDitanggungPerusahaanKirim = round((float)$TotalPremiDitanggungPerusahaanKirim_0, 2);

                    $TotalPremiDitanggungPegawaiKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['TotalPremiDitanggungPegawaiKirim-' . $i]));
                    $TotalPremiDitanggungPegawaiKirim = round((float)$TotalPremiDitanggungPegawaiKirim_0, 2);

                    $BpjsBrutoKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['Gt_MasukPenghasilanBrutoKirim-' . $i]));
                    $BpjsBrutoKirim = round((float)$BpjsBrutoKirim_0, 2);


                    $StatusSplitKirim = mysqli_real_escape_string($koneksi, trim($_POST['StatusSplitKirim-' . $i]));
                    $IdMsEmpDtKirim = mysqli_real_escape_string($koneksi, trim($_POST['IdMsEmpDtKirim-' . $i]));
                    $SplitKirim = mysqli_real_escape_string($koneksi, trim($_POST['SplitKirim-' . $i]));

                    $LocalAdjKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['LocalAdjKirim-' . $i]));
                    $LocalAdjKirim = round((float)$LocalAdjKirim_0, 2);

                    //kasbon
                    $PotonganKabonKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['PotonganKabonKirim-' . $i]));
                    $PotonganKabonKirim = round((float)$PotonganKabonKirim_0, 2);

                    $NetTransferKirim_0 = mysqli_real_escape_string($koneksi, trim($_POST['NetTransferKirim-' . $i]));
                    $NetTransferKirim = round((float)$NetTransferKirim_0, 2);


                    $q1 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_payroll_result
                                                        (IdPayroll, IdEmployee, BasicSalary, MealAlo, OvertimePay, Thr, LatePinalty, TunjAbsen, AllAdjustment, TaxAlo, TaxBase, TaxAmount, TakeHomePay, IdTerDt, BpjsDitangungPt, BpjsDitangungPegawai, BpjsBruto, Split, StatusSplit, IdMsEmpDt, LocalAdjustment, GeneralAdjustment, PotonganKasbon, JumlahTransfer)
                                                        VALUES
                                                        ('$LastIdPay','$IdEmpKirim','$BasicSalaryKirim','$MealAloKirim','$OvertimePayKirim','$ThrKirim','$LatePinaltyKirim','$TunjAbsenKirim','$AllAdjustmentKirim','$TaxAloKirim','$TaxBaseKirim','$TaxAmountKirim','$TakeHomePayKirim','$IdTerDtKirim','$TotalPremiDitanggungPerusahaanKirim','$TotalPremiDitanggungPegawaiKirim', '$BpjsBrutoKirim', '$SplitKirim', '$StatusSplitKirim', '$IdMsEmpDtKirim', '$LocalAdjKirim' , '$AllAdjustmentKirim', '$PotonganKabonKirim', '$NetTransferKirim')
                                                    ");
                    if (!$q1) {
                        $success = false;
                        break;
                    }


                    //data jaminan 
                    $JaminanKirim = mysqli_real_escape_string($koneksi, trim($_POST['ada_jaminanKirim-' . $i]));
                    $BerhasilJam = true;
                    for ($j = 1; $j <= $JaminanKirim; $j++) {
                        $IdJaminan_send = mysqli_real_escape_string($koneksi, trim($_POST['IdJaminan_send-' . $i . '-' . $j]));
                        $JamPt_send = mysqli_real_escape_string($koneksi, trim($_POST['JamPt_send-' . $i . '-' . $j]));
                        $JamKary_send = mysqli_real_escape_string($koneksi, trim($_POST['JamKary_send-' . $i . '-' . $j]));

                        /*
                        echo 'IdEmpKirim = ' . $IdEmpKirim . '<br>';
                        echo 'IdJaminan_send = ' . $IdJaminan_send . '<br>';
                        echo 'JamKary_send = ' . $JamKary_send . '<br>';
                        echo  '<br>';
                        */
                        if ($IdJaminan_send > 0) {
                            $q5 = mysqli_query($koneksi, "INSERT INTO 
                                                            tr_payroll_result_jaminan
                                                            (IdPayroll, IdEmployee, IdJaminan, StatusResultJaminan, TotalPt, TotalKary)
                                                            VALUES
                                                            ('$LastIdPay', '$IdEmpKirim', '$IdJaminan_send', 'a', '$JamPt_send', '$JamKary_send')
                                                    ");
                            if (!$q5) {
                                $BerhasilJam = false;
                            }
                        }
                    }
                }

                $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_payroll_hd
                                            SET
                                                StatusHd = 'b',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdPayroll = '$LastIdPay' AND
                                                StatusHd = 'a'
                                        ");

                $q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_payroll_specday
                                                    SET
                                                        StatusPaySpeDay = 'b'
                                                    WHERE
                                                        StatusPaySpeDay = 'a' AND
                                                        Periode = '$PeriodeHd'
                                                ");

                $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_payroll_adjustment
                                                SET
                                                    StatuslPayrollAdj = 'd'
                                                WHERE
                                                    StatuslPayrollAdj = 'c' AND
                                                    TglPayrollAdj BETWEEN '$TglAwal' and '$TglAkhir'
                                            ");


                //all done
                if ($success && $q2 && $q3 && $q4 && $BerhasilJam) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('Transaction has been saved successfully.\\n 交易已成功保存。'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('No valid employee recorded'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
    }
}


//=====> DELETE ALL DATA
if (isset($_POST['BttnSave_DelAll'])) {
    if ($StatusHd == 'a') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);
        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_payroll_specday
                                            WHERE
                                                IdProject = '$IdProjectDefault' AND
                                                Periode = '$PeriodeHd'
                                        ");

            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_payroll_dt
                                            WHERE
                                                IdPayroll = '$LastIdPay'
                                        ");

            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                tr_payroll_hd
                                            WHERE
                                                IdPayroll = '$LastIdPay' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatusHd = 'a'
                                        ");

            $q4 =  mysqli_query($koneksi, "DELETE FROM
                                                tr_payroll_result_jaminan
                                            WHERE
                                                IdPayroll = '$LastIdPay' AND
                                                StatusResultJaminan = 'a'
                                        ");

            if ($q1 && $q2 && $q3 && $q4) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction was successfully deleted'); document.location.href='../../../../../../media?page=a400&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
    }
}


//=====> RESET PROSES
if (isset($_POST['BttnSave_ResetResult'])) {
    if ($StatusHd == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);
        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                            tr_payroll_result
                                        WHERE
                                            IdPayroll = '$LastIdPay'
                                    ");

            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_payroll_hd
                                        SET
                                            StatusHd = 'a',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdPayroll = '$LastIdPay' AND
                                            StatusHd = 'b'
                                    ");

            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_payroll_specday
                                            SET
                                                StatusPaySpeDay = 'a'
                                            WHERE
                                                StatusPaySpeDay = 'b' AND
                                                Periode = '$PeriodeHd'
                                        ");

            $q4 = mysqli_query($koneksi, "UPDATE
                                                tr_payroll_adjustment
                                            SET
                                                StatuslPayrollAdj = 'c'
                                            WHERE
                                                StatuslPayrollAdj = 'd' AND
                                                TglPayrollAdj BETWEEN '$TglAwal' and '$TglAkhir'
                                        ");

            $q5 =  mysqli_query($koneksi, "DELETE FROM
                                                tr_payroll_result_jaminan
                                            WHERE
                                                IdPayroll = '$LastIdPay' AND
                                                StatusResultJaminan = 'a'
                                        ");



            if ($q1 && $q2 && $q3 && $q4 && $q5) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction has been saved successfully.\\n 交易已成功保存。'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
    }
}


//=====> POSTING PROSES
if (isset($_POST['BttnPost_ResetResult'])) {
    if ($StatusHd == 'b') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_payroll_hd
                                        SET
                                            StatusHd = 'c',
                                            PostBy = '$UserId',
                                            PostDate = now()
                                        WHERE
                                            IdPayroll = '$LastIdPay' AND
                                            StatusHd = 'b'
                                    ");
            if ($q2) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction has been saved successfully.\\n 交易已成功保存。'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again 1 '); document.location.href='../../../../../../media?page=a440&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again 2'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
    }
}


//=====> UNPOST PROSES
if (isset($_POST['BttnSave_Unpost'])) {
    if ($StatusHd == 'c') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_payroll_hd
                                        SET
                                            StatusHd = 'b',
                                            PostBy = '$UserId',
                                            PostDate = now()
                                        WHERE
                                            IdPayroll = '$LastIdPay' AND
                                            StatusHd = 'c'
                                    ");
            if ($q2) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction has been saved successfully.\\n 交易已成功保存。'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
    }
}


//====> APPROVE PROSES
if (isset($_POST['BttnSave_Approve'])) {
    if ($ada_qs7 > 0) {
        if ($StatusHd == 'c') {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            //ambil data detai tr_payroll_result
            $q5 = mysqli_query($koneksi, "SELECT
                                            TotalBpjsDitanggungPt AS Jaminan_Total_Pt,
                                            TotalBasicSalary,
                                            TotalMealAlo,
                                            TotalOvertimePay,
                                            TotalThr,
                                            TotalLatePinalty,
                                            TotalTunjAbsen,
                                            TotalAllAdjustment,
                                            TotalTaxAlo,
                                            TotalTaxBase,
                                            TotalTaxAmount,
                                            TotalBpjsDitanggungPegawai AS Jaminan_Total_Karyawan,
                                            TotalBpjsBruto,
                                            TotalLocalAdjustment,
                                            TotalGeneralAdjustment,
                                            TotalPotonganKasbon,
                                            TotalTakeHomePay,
                                            TotalJumlahTransfer
                                        FROM
                                            view_summary_payroll
                                        WHERE
                                            IdPayroll = '$LastIdPay'
                                        ");
            $data_q5 = mysqli_fetch_assoc($q5);
            $TotalBasicSalary = $data_q5['TotalBasicSalary'];

            //group adjustment
            $TotalAllAdjustment = $data_q5['TotalAllAdjustment'];
            $TotalLocalAdjustment = $data_q5['TotalLocalAdjustment'];
            $TotalLatePinalty = $data_q5['TotalLatePinalty'];
            $TotalTunjAbsen = $data_q5['TotalTunjAbsen'];
            //$TotalGeneralAdjustment = $data_q5['TotalGeneralAdjustment']; jasil sama $TotalAllAdjustment
            $GtAdj = $TotalAllAdjustment + $TotalLocalAdjustment + $TotalLatePinalty + $TotalTunjAbsen;

            $TotalMealAlo = $data_q5['TotalMealAlo'];
            $TotalOvertimePay = $data_q5['TotalOvertimePay'];
            $TotalThr = $data_q5['TotalThr'];

            $TotalTaxAlo = $data_q5['TotalTaxAlo'];
            $TotalTaxBase = $data_q5['TotalTaxBase'];
            $TotalTaxAmount = $data_q5['TotalTaxAmount'];

            $Jaminan_Total_Pt = $data_q5['Jaminan_Total_Pt'];
            $Jaminan_Total_Karyawan = $data_q5['Jaminan_Total_Karyawan'];
            $Gt_Jaminan =  $Jaminan_Total_Pt + $Jaminan_Total_Karyawan;

            $TotalPotonganKasbon = $data_q5['TotalPotonganKasbon'];
            $TotalTakeHomePay = $data_q5['TotalTakeHomePay'];
            $TotalJumlahTransfer = $data_q5['TotalJumlahTransfer'];



            try {
                //Generte IdPayrollHd
                $SetNoDoc1 = 'PAY';
                $tgl = date('y/m');
                $query = mysqli_query($koneksi, "SELECT MAX(IdPayrollHd) as maxid FROM tr_payroll_hd WHERE IdPayrollHd LIKE 'VUK/$SetNoDoc1/$tgl/%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -4);
                if ($no_urut == "") {
                    $new_urut = 1;
                } else {
                    $new_urut = $no_urut + 1;
                }
                $IdPayrollHd = "VUK/$SetNoDoc1/" . $tgl . "/" . sprintf("%04s", $new_urut);
                //echo 'IdPayrollHd = ' . $IdPayrollHd . '<br>';


                //=========================================================================================================================> JURNAL 1. PENGAKUAN BIAYA JAMSOSTEK YANG DITANGGUNG PT
                //header 1
                $KetGlHd_1 = 'pengakuan biaya jamsostek yang ditanggung perusaaan ';

                $SetNoDoc = 'TGL';
                $tgl = date('y/m');
                $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -4);
                if ($no_urut == "") {
                    $new_urut = 1;
                } else {
                    $new_urut = $no_urut + 1;
                }
                $IdGlHd_1 = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


                $q_1_1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_hd
                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_1', '$AccDate', '$IdPayrollHd', 'y', '$KetGlHd_1', 'c', '$UserId', now(), '$UserId', now(), 0)
                                                ");

                //ambil data jaminan 
                $Sukses_q_1_2 = true;
                $q1 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_payroll_result_jaminan.TotalPt) AS Jaminan_Pt,
                                                    SUM(tr_payroll_result_jaminan.TotalKary) AS Jaminan_Kary,
                                                    ms_payroll_jaminan.KdCoaDetail As KdCoa_Jaminan,
                                                    ms_payroll_jaminan.IdSupplier AS IdSupplier_Jaminan
                                                FROM
                                                    tr_payroll_result_jaminan
                                                    JOIN ms_payroll_jaminan ON tr_payroll_result_jaminan.IdJaminan = ms_payroll_jaminan.IdJaminan
                                                WHERE
                                                    tr_payroll_result_jaminan.IdPayroll = '$LastIdPay'
                                                GROUP BY
                                                    tr_payroll_result_jaminan.IdJaminan
                                                ");

                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $Jaminan_Pt = $data_q1['Jaminan_Pt'];
                    $Jaminan_Kary = $data_q1['Jaminan_Kary'];
                    $KdCoa_Jaminan = $data_q1['KdCoa_Jaminan'];
                    $IdSupplier_Jaminan = $data_q1['IdSupplier_Jaminan'];

                    $Gt_Jaminan_Persection = $Jaminan_Pt + $Jaminan_Kary;

                    $q_1_2 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd_1', '$KdCoa_Jaminan', '$IdProjectDefault', 'D', '$Jaminan_Pt', '$IdPayrollHd', '$KetGlHd_1', 0)
                                                    ");

                    if (!$q_1_2) {
                        $Sukses_q_1_2 = false;
                        break;
                    }

                    $q_1_4 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_finance_invtagihan
                                                        (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                        VALUES
                                                        ('$IdPayrollHd', 'BPJS/$IdPayrollHd', '$AccDate', '$AccDate', '$AccDate', '$Gt_Jaminan_Persection', 'b', '$UserId', now(), 0, '$IdSupplier_Jaminan', '$IdProjectDefault', 'PAY')
                                                ");
                }

                $q_1_3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd_1', '$CoaHutangBpjs', '$IdProjectDefault', 'C', '$Jaminan_Total_Pt', '$IdPayrollHd', '$KetGlHd_1', 0)
                                            ");


                //=========================================================================================================================> JURNAL 2. PENGAKUAN BEBAN GAJI
                //header 2
                $KetGlHd_2 = 'Pengakuan Biaya gaji ';

                $SetNoDoc = 'TGL';
                $tgl = date('y/m');
                $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -4);
                if ($no_urut == "") {
                    $new_urut = 1;
                } else {
                    $new_urut = $no_urut + 1;
                }
                $IdGlHd_2 = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                $q_2_1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd_2', '$AccDate', '$IdPayrollHd', 'y', '$KetGlHd_2', 'c', '$UserId', now(), '$UserId', now(), 0)
                                        ");

                $q_2_2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd_2', '$CoaBiayaGaji', '$IdProjectDefault', 'D', '$TotalBasicSalary', '$IdPayrollHd', '$KetGlHd_2', 0)
                                            ");

                $q_2_3 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_2', '$CoaAdjustment', '$IdProjectDefault', 'D', '$GtAdj', '$IdPayrollHd', '$KetGlHd_2', 0)
                                                ");

                $q_2_4 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_2', '$CoaTunjUm', '$IdProjectDefault', 'D', '$TotalMealAlo', '$IdPayrollHd', '$KetGlHd_2', 0)
                                                ");

                $q_2_5 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_2', '$CoaBiayaLembur', '$IdProjectDefault', 'D', '$TotalOvertimePay', '$IdPayrollHd', '$KetGlHd_2', 0)
                                                ");

                $q_2_6 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_2', '$CoaThr', '$IdProjectDefault', 'D', '$TotalThr', '$IdPayrollHd', '$KetGlHd_2', 0)
                                                ");

                $q_2_7 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_2', '$CoaTunjTax', '$IdProjectDefault', 'D', '$TotalTaxAlo', '$IdPayrollHd', '$KetGlHd_2', 0)
                                                ");

                $q_2_8 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_2', '$CoaHutangBpjs', '$IdProjectDefault', 'C', '$Jaminan_Total_Karyawan', '$IdPayrollHd', '$KetGlHd_2', 0)
                                                ");

                $q_2_9 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_2', '$CoaHutangPajak', '$IdProjectDefault', 'C', '$TotalTaxAmount', '$IdPayrollHd', '$KetGlHd_2', 0)
                                                ");

                $q_2_10 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_2', '$CoaHutangGaji', '$IdProjectDefault', 'C', '$TotalTakeHomePay', '$IdPayrollHd', '$KetGlHd_2', 0)
                                                ");


                //=========================================================================================================================> JURNAL 3. PEMOTONGAN KASBON
                //header 3
                $KetGlHd_3 = 'Pemotongan hutang';

                $SetNoDoc = 'TGL';
                $tgl = date('y/m');
                $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -4);
                if ($no_urut == "") {
                    $new_urut = 1;
                } else {
                    $new_urut = $no_urut + 1;
                }
                $IdGlHd_3 = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                $q_3_1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd_3', '$AccDate', '$IdPayrollHd', 'y', '$KetGlHd_3', 'c', '$UserId', now(), '$UserId', now(), 0)
                                        ");

                $q_3_2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd_3', '$CoaHutangGaji', '$IdProjectDefault', 'D', '" . (0 - $TotalPotonganKasbon) . "', '$IdPayrollHd', '$KetGlHd_3', 0)
                                            ");

                //KASBON
                $Berhasi_q_3_3 = true;
                $q6 = mysqli_query($koneksi, "SELECT
                                                    SUM(rpt_emploan.Jumlah) AS JumlahKasbon,
                                                    ms_country.KdCoaKasbon
                                                FROM
                                                    rpt_emploan
                                                    JOIN payroll_ms_employee ON rpt_emploan.IdEmployee = payroll_ms_employee.IdEmployee
                                                    JOIN ms_country ON payroll_ms_employee.IdCountry = ms_country.IdCountry
                                                WHERE
                                                    rpt_emploan.IdPayroll = '$LastIdPay' AND
                                                    rpt_emploan.KeluarMasuk = 'B' 
                                                GROUP BY
                                                    ms_country.KdCoaKasbon
                                            ");



                while ($data_q6 = mysqli_fetch_assoc($q6)) {
                    $JumlahKasbon = $data_q6['JumlahKasbon'];
                    $KdCoaKasbon = $data_q6['KdCoaKasbon'];

                    $q_3_3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd_3', '$KdCoaKasbon', '$IdProjectDefault', 'C', '$JumlahKasbon', '$IdPayrollHd', '$KetGlHd_3', 0)
                                                    ");
                    if (!$q_3_3) {
                        $Berhasi_q_3_3 = false;
                        break;
                    }
                }


                //=========================================================================================================================>4. tr_payroll_hd status c --> d
                $q_4_1 = mysqli_query($koneksi, "UPDATE
                                                    tr_payroll_hd
                                                SET
                                                    StatusHd = 'd',
                                                    ApproveBy = '$UserId',
                                                    ApproveDate = now(),
                                                    IdPayrollHd = '$IdPayrollHd'
                                                WHERE
                                                    StatusHd = 'c' AND
                                                    IdPayroll = '$LastIdPay' AND
                                                    IdProject = '$IdProjectDefault'
                                                ");

                //=========================================================================================================================>5. Hutang gaji
                $q_5_1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_finance_invtagihan
                                                        (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                        VALUES
                                                        ('$IdPayrollHd', 'PYCL/$IdPayrollHd', '$AccDate', '$AccDate', '$AccDate', '$TotalJumlahTransfer', 'b', '$UserId', now(), 0, '$IdSupplierHutangHaji', '$IdProjectDefault', 'PCL')
                                                ");

                //=========================================================================================================================>6. Pajak tr_tax_hd
                $q_6_1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_tax_hd
                                                    (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                    VALUES
                                                    ('0','$AccDate','$IdTaxPph21','i','PYCL/$IdPayrollHd','$TotalTaxAmount','0','$IdPayrollHd','a','$UserId', now(), '$TotalTaxBase', '$TotalTaxBase')
                                                ");

                //=========================================================================================================================> ALL COMPLETED
                if ($q_1_1 && $Sukses_q_1_2  && $q_1_3 && $q_1_4 && $q_2_1 && $q_2_2 && $q_2_3 && $q_2_4 && $q_2_5 && $q_2_6 && $q_2_7 && $q_2_8 && $q_2_9 && $q_2_10 && $q_3_1 && $q_3_2 && $Berhasi_q_3_3 && $q_4_1 && $q_5_1 && $q_6_1) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('Transaction has been approved successfully. '); document.location.href='../../../../../../media?page=a440&$a'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('The transaction could not be completed as the request status has been updated'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Approval is not permitted as the project lacks a configured default accounting account'); document.location.href='../../../../../../media?page=a440&$a'; </script>";
    }
}
