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


include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');
include('../../../../../../../../Function/MixFuncAll.php');
include('../../../../../../../../Function/DateTigaDigit.php');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormCancelPo']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormCancelPo']));

/*
ob_start();
include "../View_MonitoringBeli.php";
$html = ob_get_contents();
ob_end_clean();

$response = array(
    'status' => 'sukses',
    'pesan' => 'PO successfully canceled <br> 采购订单已成功取消',
    'html' => $html
);
*/


if ($IdProjectDefault != '' and $IdSpkAlatbeliHd != '') {
    if ($_POST['CheckDulu_FormCancelPo']) {

        //cek status spk
        $q4 = mysqli_query($koneksi, "SELECT
                                        StatusSpkAlatbeliHd,
                                        IdSupplier
                                    FROM
                                        tr_spk_alatbeli_hd
                                    WHERE
                                        IdSpkAlatbeliHd  = '" . $IdSpkAlatbeliHd . "' AND
                                        IdProject = '" . $IdProjectDefault . "'
                                    ");

        $data_q4 = mysqli_fetch_assoc($q4);
        $StatusPoHd = $data_q4['StatusSpkAlatbeliHd'];
        $IdSupplier = $data_q4['IdSupplier'];

        if ($StatusPoHd == 'c') {
            //cek apa spk ini sudah pernah dibayar
            $q1 = mysqli_query($koneksi, "SELECT
                                                tr_sewaalat_payment.IdSewaPayment,
                                                tr_sewaalat_payment.DppTagihan,
                                                tr_sewaalat_payment.TotalTagihan
                                            FROM
                                                tr_sewaalat_payment
                                            WHERE
                                                tr_sewaalat_payment.IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                                tr_sewaalat_payment.StatusSewaPay = 'd' 
                                            ");

            $ada_Pembayaran = mysqli_num_rows($q1);

            if ($ada_Pembayaran > 0) {
                //cek sudah ada penerimaan alat
                $q2 = mysqli_query($koneksi, "SELECT
                                                    IdGrAlatHd
                                                FROM
                                                    tr_gr_alat_hd
                                                WHERE
                                                    tr_gr_alat_hd.IdPoHd = '" . $IdSpkAlatbeliHd . "' AND
                                                    tr_gr_alat_hd.StatusGrAlatHd !='v'
                                                ");

                $ada_PenerimaanBarang = mysqli_num_rows($q2);

                if ($ada_PenerimaanBarang == 0) {
                    $q55 = mysqli_query($koneksi, "SELECT
                                                        IdTaskHd
                                                    FROM
                                                        tr_task_hd
                                                    WHERE
                                                        NoTransaksi = '" . $IdSpkAlatbeliHd . "' AND
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        StatusTaskHd != 'c'
                                                    ");
                    $JumlahTaskOpen = mysqli_num_rows($q55);

                    if ($JumlahTaskOpen <= 0) {
                        //add tr_material_payment status = r
                        $data_q1 = mysqli_fetch_assoc($q1);
                        $TotalDpp = $data_q1['DppTagihan'];
                        $TotalTagihan  = $data_q1['TotalTagihan'];

                        $q3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_sewaalat_payment
                                                        (IdSpkSewaHd, TglSewaPay, DppTagihan, PpnTagihan, PphTagihan, TotalTagihan, StatusSewaPay, KetSewaPay, SisaTagihan, IdTaskHd, InputBy, InputDate, TipePembayaran)
                                                        VALUES
                                                        ('$IdSpkAlatbeliHd','" . date('Y-m-d') . "','$TotalDpp','0','0','$TotalTagihan','c','Refund','$TotalTagihan','0','$UserId',now(),'5')
                                                    ");

                        if ($q3) {
                            //add tr_invoice_inflow status a
                            $q6 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_invoice_inflow
                                                                (NoTransaksi, Amount, StatusInvInf, IdProject, IdCustomer, LastUpdateBy, LastUpdateDate, InvNo, InvDate, InvDueDate, TypeTransaksi)
                                                                VALUES
                                                                ('$IdSpkAlatbeliHd', '$TotalTagihan', 'a', '$IdProjectDefault', '$IdSupplier', '$UserId', now(), '$IdSpkAlatbeliHd', '" . date('Y-m-d') . "', '" . date('Y-m-d') . "', 'SBA')
                                                        ");

                            if ($q6) {
                                //tr_spk_alatbeli_dt b --> r
                                $q7 = mysqli_query($koneksi, "UPDATE
                                                                    tr_spk_alatbeli_dt
                                                                SET
                                                                    StatusAlatBeliDt = 'r'
                                                                WHERE
                                                                    StatusAlatBeliDt = 'b' AND
                                                                    IdSpkAlatbeliHd = '$IdSpkAlatbeliHd'
                                                                ");

                                if ($q7) {
                                    // tr_spk_alatbeli_hd   c --> r
                                    $q8 = mysqli_query($koneksi, "UPDATE
                                                                        tr_spk_alatbeli_hd
                                                                    SET
                                                                        StatusSpkAlatbeliHd = 'r'
                                                                    WHERE
                                                                        StatusSpkAlatbeliHd = 'c' AND
                                                                        IdSpkAlatbeliHd   = '$IdSpkAlatbeliHd' AND
                                                                        IdProject = '$IdProjectDefault' AND
                                                                        IdSupplier = '$IdSupplier'
                                                                    ");

                                    if ($q8) {
                                        ob_start();
                                        include "../View_MonitoringBeli.php";
                                        $html = ob_get_contents();
                                        ob_end_clean();

                                        $response = array(
                                            'status' => 'sukses',
                                            'pesan' => 'PO successfully canceled <br> 采购订单已成功取消',
                                            'html' => $html
                                        );
                                    } else {
                                        $ggal_q8 = mysqli_query($koneksi, "UPDATE
                                                                                tr_spk_alatbeli_hd
                                                                            SET
                                                                                StatusSpkAlatbeliHd = 'r'
                                                                            WHERE
                                                                                StatusSpkAlatbeliHd = 'c' AND
                                                                                IdSpkAlatbeliHd   = '$IdSpkAlatbeliHd' AND
                                                                                IdProject = '$IdProjectDefault' AND
                                                                                IdSupplier = '$IdSupplier'
                                                                            ");
                                        $gagal_q7 = mysqli_query($koneksi, "UPDATE
                                                                                tr_spk_alatbeli_dt
                                                                            SET
                                                                                StatusAlatBeliDt = 'b'
                                                                            WHERE
                                                                                StatusAlatBeliDt = 'r' AND
                                                                                IdSpkAlatbeliHd = '$IdSpkAlatbeliHd'
                                                                            ");
                                        $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                                tr_invoice_inflow
                                                                            WHERE
                                                                                NoTransaksi = '$IdSpkAlatbeliHd' AND
                                                                                Amount = '$TotalTagihan' AND
                                                                                StatusInvInf = 'a' AND
                                                                                IdProject = '$IdProjectDefault' AND
                                                                                IdCustomer = '$IdSupplier' AND
                                                                                InvNo = '$IdSpkAlatbeliHd' AND
                                                                                TypeTransaksi = 'SBA' 
                                                                        ");

                                        $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                                tr_sewaalat_payment
                                                                            WHERE
                                                                                IdSpkSewaHd = '$IdSpkAlatbeliHd' AND
                                                                                DppTagihan  = '$TotalDpp' AND
                                                                                PpnTagihan  = '0' AND
                                                                                PphTagihan  = '0' AND
                                                                                TotalTagihan  = '$TotalTagihan' AND
                                                                                StatusSewaPay  = 'c' AND
                                                                                KetSewaPay  = 'Refund' AND
                                                                                IdTaskHd  = '0' AND
                                                                                TipePembayaran = '5'
                                                                            ");

                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (Q6) !',
                                        );

                                        //
                                    }
                                } else {
                                    $gagal_q7 = mysqli_query($koneksi, "UPDATE
                                                                            tr_spk_alatbeli_dt
                                                                        SET
                                                                            StatusAlatBeliDt = 'b'
                                                                        WHERE
                                                                            StatusAlatBeliDt = 'r' AND
                                                                            IdSpkAlatbeliHd = '$IdSpkAlatbeliHd'
                                                                        ");
                                    $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_invoice_inflow
                                                                        WHERE
                                                                            NoTransaksi = '$IdSpkAlatbeliHd' AND
                                                                            Amount = '$TotalTagihan' AND
                                                                            StatusInvInf = 'a' AND
                                                                            IdProject = '$IdProjectDefault' AND
                                                                            IdCustomer = '$IdSupplier' AND
                                                                            InvNo = '$IdSpkAlatbeliHd' AND
                                                                            TypeTransaksi = 'SBA' 
                                                                    ");

                                    $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_sewaalat_payment
                                                                    WHERE
                                                                        IdSpkSewaHd = '$IdSpkAlatbeliHd' AND
                                                                        DppTagihan  = '$TotalDpp' AND
                                                                        PpnTagihan  = '0' AND
                                                                        PphTagihan  = '0' AND
                                                                        TotalTagihan  = '$TotalTagihan' AND
                                                                        StatusSewaPay  = 'c' AND
                                                                        KetSewaPay  = 'Refund' AND
                                                                        IdTaskHd  = '0' AND
                                                                        TipePembayaran = '5'
                                                                    ");

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (Q6) !',
                                    );
                                }
                            } else {
                                $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_invoice_inflow
                                                                        WHERE
                                                                            NoTransaksi = '$IdSpkAlatbeliHd' AND
                                                                            Amount = '$TotalTagihan' AND
                                                                            StatusInvInf = 'a' AND
                                                                            IdProject = '$IdProjectDefault' AND
                                                                            IdCustomer = '$IdSupplier' AND
                                                                            InvNo = '$IdSpkAlatbeliHd' AND
                                                                            TypeTransaksi = 'SBA' 
                                                                    ");

                                $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_sewaalat_payment
                                                                    WHERE
                                                                        IdSpkSewaHd = '$IdSpkAlatbeliHd' AND
                                                                        DppTagihan  = '$TotalDpp' AND
                                                                        PpnTagihan  = '0' AND
                                                                        PphTagihan  = '0' AND
                                                                        TotalTagihan  = '$TotalTagihan' AND
                                                                        StatusSewaPay  = 'c' AND
                                                                        KetSewaPay  = 'Refund' AND
                                                                        IdTaskHd  = '0' AND
                                                                        TipePembayaran = '5'
                                                                    ");

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (Q6) !',
                                );
                            }
                        } else {
                            $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_sewaalat_payment
                                                                WHERE
                                                                    IdSpkSewaHd = '$IdSpkAlatbeliHd' AND
                                                                    DppTagihan  = '$TotalDpp' AND
                                                                    PpnTagihan  = '0' AND
                                                                    PphTagihan  = '0' AND
                                                                    TotalTagihan  = '$TotalTagihan' AND
                                                                    StatusSewaPay  = 'c' AND
                                                                    KetSewaPay  = 'Refund' AND
                                                                    IdTaskHd  = '0' AND
                                                                    TipePembayaran = '5'
                                                                ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (Q3) !',
                            );
                        }
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Masih ada task yang terbuka, silahkan tutup dulu !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO ini sudah ada penerimaan barang, silahkan gunakan option retur yang sesuai 1!',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO ini belum pernah dibayar, silahkan gunakan option retur yang sesuai ketentuan !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataaan dulu !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
