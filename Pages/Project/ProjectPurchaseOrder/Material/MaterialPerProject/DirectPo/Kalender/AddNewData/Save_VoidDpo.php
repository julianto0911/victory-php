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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TglDoc = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDoc']));
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimTgl'])); //IdDpo1
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));

//content
$KpiScore = mysqli_real_escape_string($koneksi, trim($_POST['a_KpiScore']));
$AlasanVoid = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanVoid']));

$NoRef_GlHd = 'VUK/DPO/' . $IdProject . '/' . $IdPrelimTgl; //untuk jurnal

if ($AlasanVoid) {
    //cek status dpo
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_dpo_1.StatusDpo1
                                    FROM
                                        tr_dpo_1
                                    WHERE
                                        tr_dpo_1.IdDpo1 = '$IdPrelimTgl'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusDpo1 = $data_q1['StatusDpo1'];

    if ($StatusDpo1 == 'd') {
        $Berhasil_q3 = true;
        //cek barang yang mau dicancel masih ada ga di lokasi
        $q2 = mysqli_query($koneksi, "SELECT
                                            tr_dpo_3.IdBarang AS IdBarang_Dpo,
                                            tr_dpo_3.IdProject AS IdProject_Dpo,
                                            tr_dpo_3.Qty AS Qty_Dpo,
                                            tr_dpo_3.IdDpo3
                                        FROM
                                            tr_dpo_2
                                            JOIN tr_dpo_3 ON tr_dpo_2.IdDpo2 = tr_dpo_3.IdDpo2
                                        WHERE
                                            tr_dpo_2.IdDpo1 = '$IdPrelimTgl'
                                    ");

        while ($data_q2 = mysqli_fetch_assoc($q2)) {
            $IdBarang_Dpo = $data_q2['IdBarang_Dpo'];
            $IdProject_Dpo = $data_q2['IdProject_Dpo'];
            $Qty_Dpo = $data_q2['Qty_Dpo'];

            $q3 = mysqli_query($koneksi, "SELECT
                                                SUM(rpt_stockcard.Qty) AS Qoh
                                            FROM
                                                rpt_stockcard
                                            WHERE
                                                rpt_stockcard.IdBarang = '$IdBarang_Dpo' AND
                                                rpt_stockcard.IdProject = '$IdProject_Dpo'
                                        ");
            $data_q3 = mysqli_fetch_assoc($q3);
            $Qoh = $data_q3['Qoh'];

            if ($Qty_Dpo > $Qoh) {
                $Berhasil_q3 = false;

                // simpan informasi barang yang gagal
                $BarangKurang = [
                    'IdBarang' => $IdBarang_Dpo,
                    'QtyDpo'   => $Qty_Dpo,
                    'Qoh'      => $Qoh
                ];

                break;
            }
        }

        if ($Berhasil_q3) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            //echo 'IdPrelimTgl = ' . $IdPrelimTgl . '<br>';

            try {
                $Berhasil_q6 = true;
                //========================> STOCKCARD
                $q4 = mysqli_query($koneksi, "SELECT
                                            tr_dpo_3.IdDpo3
                                        FROM
                                            tr_dpo_2
                                            JOIN tr_dpo_3 ON tr_dpo_2.IdDpo2 = tr_dpo_3.IdDpo2
                                        WHERE
                                            tr_dpo_2.IdDpo1 = '$IdPrelimTgl'
                                    ");
                while ($data_q4 = mysqli_fetch_assoc($q4)) {
                    $IdDpo3 = $data_q4['IdDpo3'];
                    $NoRef = 'VUK/DPO/' . $IdProject . '/' . $IdDpo3; //untuk stockcard

                    //echo 'IdDpo3 = ' . $IdDpo3 . '<br>';
                    //echo 'NoRef = ' . $NoRef . '<br>';


                    $q5 = mysqli_query($koneksi, "SELECT
                                                    *
                                                FROM
                                                    rpt_stockcard
                                                WHERE
                                                    DocNo = '$NoRef'
                                            ");

                    $data_q5 = mysqli_fetch_assoc($q5);
                    $IdBarang_Sc = $data_q5['IdBarang'];
                    $TglRecord_Sc = $data_q5['TglRecord'];
                    $IdProject_Sc = $data_q5['IdProject'];
                    $Qty_Sc = $data_q5['Qty'];
                    $StatusFifo_Sc = $data_q5['StatusFifo'];
                    $DocNo_Sc = $data_q5['DocNo'];
                    $SisaQty_Sc = $data_q5['SisaQty'];
                    $Hpp_Sc = $data_q5['Hpp'];

                    $q6 = mysqli_query($koneksi, "INSERT INTO
                                                    rpt_stockcard
                                                    (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty, LastUpdateBy, LastUpdateDate, Adjustment)
                                                VALUES
                                                    ('$TglRecord_Sc','$IdBarang_Sc','$IdProject_Sc','o'," . (0 - $Qty_Sc) . ",'$Hpp_Sc','y','V/$DocNo_Sc','0','$UserId', NOW(), 'y')
                                        ");

                    if (!$q6) {
                        $Berhasil_q6 = false;
                        break;
                    }
                }



                //========================> JOURNAL
                //tgl jurnal asal untuk jurnal void
                $q000 = mysqli_query($koneksi, "SELECT
                                                    tr_gl_hd.TglGlHd as TglGlHd_Asal
                                                FROM
                                                    tr_gl_hd
                                                WHERE
                                                    tr_gl_hd.NoRef = '$NoRef_GlHd' AND
                                                    tr_gl_hd.KetGlHd like 'Good Receiving' AND
                                                    tr_gl_hd.StatusGlHd = 'c'
                                                ");
                $data_q000 = mysqli_fetch_assoc($q000);
                $TglGlHd_Asal = $data_q000['TglGlHd_Asal'];

                //Auto number junral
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
                $IdGlHd_New = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


                //add header jurnal
                $q7 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_hd
                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_New', '$TglGlHd_Asal', '$NoRef_GlHd', 'y', 'Void Good Receiving', 'c', '$UserId', now(), '$UserId', now(), 0)
                                                ");



                $Berhasil_q9 = true;
                $q8 = mysqli_query($koneksi, "SELECT
                                                    tr_gl_dt.KdCoaDetail AS KdCoa_Asal,
                                                    tr_gl_dt.IdProject AS IdProject_Asal,
                                                    tr_gl_dt.Posisi AS Posisi_Asal,
                                                    tr_gl_dt.NilaiDt AS NilaiDt_Asal
                                                FROM
                                                    tr_gl_hd
                                                    JOIN tr_gl_dt ON tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd
                                                WHERE
                                                    tr_gl_hd.NoRef = '$NoRef_GlHd' AND
                                                    tr_gl_hd.KetGlHd like 'Good Receiving' AND
                                                    tr_gl_hd.StatusGlHd = 'c'
                                            ");

                while ($data_q8 = mysqli_fetch_assoc($q8)) {
                    $KdCoa_Asal = $data_q8['KdCoa_Asal'];
                    $IdProject_Asal = $data_q8['IdProject_Asal'];
                    $NilaiDt_Asal = $data_q8['NilaiDt_Asal'];

                    $Posisi_Asal = $data_q8['Posisi_Asal'];
                    if ($Posisi_Asal == 'D') {
                        $Posisi_New = 'C';
                    } else {
                        $Posisi_New = 'D';
                    }

                    $q9 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd_New', '$KdCoa_Asal', '$IdProject_Asal', '$Posisi_New', '$NilaiDt_Asal', '$NoRef_GlHd', 'Void Good Receiving', 0)
                                                    ");

                    if (!$q9) {
                        $Berhasil_q9 = false;
                        break;
                    }
                }



                $q10 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_void
                                                    (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi, EffectOfDatabase)
                                                    VALUES
                                                    ('$UserId', '" . date('Y-m-d') . "','$AlasanVoid','DPO','$NoRef_GlHd','" . (0 - $KpiScore) . "')
                                            ");


                $q11 = mysqli_query($koneksi, "UPDATE
                                                    tr_dpo_1
                                                SET
                                                    StatusDpo1 = 'v',
                                                    ApproveBy = '$UserId',
                                                    ApproveDate = now()
                                                WHERE
                                                    IdDpo1 = '$IdPrelimTgl' AND
                                                    StatusDpo1 = 'd' AND
                                                    IdProject = '$IdProject'
                                            ");

                if ($Berhasil_q3 && $Berhasil_q6 && $Berhasil_q9 && $q7 && $q10 && $q11) {
                    mysqli_commit($koneksi);
                    ob_start();
                    include "View_AddHarian.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => 'Transaction Successfully Voided <br> 交易已成功作废',
                        'html' => $html
                    );
                } else {
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试',
                    );
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Barang dengan Id = ' .
                    $BarangKurang['IdBarang'] .
                    ' tidak mencukupi. Qty DPO = ' .
                    $BarangKurang['QtyDpo'] .
                    ', Stock tersedia (Qoh) = ' .
                    $BarangKurang['Qoh']
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
