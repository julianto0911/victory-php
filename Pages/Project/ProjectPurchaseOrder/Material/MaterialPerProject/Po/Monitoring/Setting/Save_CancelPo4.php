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
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormCancelPo']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormCancelPo']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormCancelPo']));
$IdDiv_Pengirim = mysqli_real_escape_string($koneksi, trim($_POST['IdDivPengirim_FormCancelPo']));


if ($IdProjectDefault != '' and $IdPoHd != '' and $AsalTransaksi != '' and $IdDiv_Pengirim != '') {
    if ($_POST['CheckDulu_FormCancelPo']) {
        //cek status PO
        $q4 = mysqli_query($koneksi, "SELECT
                                            StatusPoHd,
                                            IdSupplier
                                        FROM
                                            tr_po_hd
                                        WHERE
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            IdProject = '" . $IdProjectDefault . "'
                                        ");
        $data_q4 = mysqli_fetch_assoc($q4);
        $StatusPoHd = $data_q4['StatusPoHd'];
        $IdSupplier = $data_q4['IdSupplier'];

        if ($StatusPoHd == 'c' or $StatusPoHd == 'd' or $StatusPoHd == 'e') {
            //cek apa sudah ada pembayaran untuk spk ini
            $q1 = mysqli_query($koneksi, "SELECT
                                                tr_material_payment.IdMaterialPayment,
                                                tr_material_payment.TotalDpp,
                                                tr_material_payment.TotalTagihan
                                            FROM
                                                tr_material_payment
                                            WHERE
                                                tr_material_payment.IdPoHd = '" . $IdPoHd . "' AND
                                                tr_material_payment.StatusMaterialPay = 'd' AND
                                                tr_material_payment.TypePayment = '2'
                                            ");
            $ada_Pembayaran = mysqli_num_rows($q1);

            if ($ada_Pembayaran > 0) {
                //cek sudah ada penerimaan abrang
                $q2 = mysqli_query($koneksi, "SELECT
                                                        IdGrHd
                                                    FROM
                                                        tr_gr_hd
                                                    WHERE
                                                        tr_gr_hd.IdPoHd = '" . $IdPoHd . "' AND
                                                        StatusGrHd != 'v'
                                                        
                                                ");
                $ada_PenerimaanBarang = mysqli_num_rows($q2);

                if ($ada_PenerimaanBarang == 0) {
                    $q55 = mysqli_query($koneksi, "SELECT
                                                        IdTaskHd
                                                    FROM
                                                        tr_task_hd
                                                    WHERE
                                                        NoTransaksi = '" . $IdPoHd . "' AND
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        StatusTaskHd != 'c'
                                                    ");
                    $JumlahTaskOpen = mysqli_fetch_row($q55);

                    if ($JumlahTaskOpen <= 0) {
                        $data_q1 = mysqli_fetch_assoc($q1);
                        $TotalDpp = $data_q1['TotalDpp'];
                        $TotalTagihan  = $data_q1['TotalTagihan'];


                        //add tr_material_payment status = r
                        $q3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_material_payment
                                                        (IdPoHd, TglMaterialPay,TotalDpp, TotalPpn, TotalPph, TotalTagihan, StatusMaterialPay, KetMaterialPay, SisaTagihan, IdTaskHd, InputBy, InputDate, TypePayment)
                                                        VALUES
                                                        ('$IdPoHd','" . date('Y-m-d') . "','$TotalDpp','0','0','$TotalTagihan','c','Retur Dp To Vendor','$TotalTagihan','0','$UserId',now(),'5')
                                                    ");

                        if ($q3 == true) {
                            //add tr_invoice_inflow status a
                            $q6 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_invoice_inflow
                                                                (NoTransaksi, Amount, StatusInvInf, IdProject, IdCustomer, LastUpdateBy, LastUpdateDate, InvNo, InvDate, InvDueDate, TypeTransaksi)
                                                                VALUES
                                                                ('$IdPoHd', '$TotalTagihan', 'a', '$IdProjectDefault', '$IdSupplier', '$UserId', now(), '$IdPoHd', '" . date('Y-m-d') . "', '" . date('Y-m-d') . "', 'MPO')
                                                        ");

                            if ($q6 == 'true') {
                                //tr_po_dt a --> r
                                $q7 = mysqli_query($koneksi, "UPDATE
                                                                tr_po_dt
                                                            SET
                                                                StatusPoDt = 'r'
                                                            WHERE
                                                                StatusPoDt = 'a' AND
                                                                IdPoHd = '$IdPoHd'
                                                            ");

                                if ($q7 == true) {
                                    //tr_po_hd status c --> r
                                    $q8 = mysqli_query($koneksi, "UPDATE
                                                                        tr_po_hd
                                                                    SET
                                                                        StatusPoHd = 'r'
                                                                    WHERE
                                                                        StatusPoHd in ('c', 'e', 'd') AND
                                                                        IdPoHd  = '$IdPoHd' AND
                                                                        IdProject = '$IdProjectDefault'
                                                                    ");

                                    if ($q8 == true) {
                                        ob_start();
                                        include "../View_MonitoringMaterial.php";
                                        $html = ob_get_contents();
                                        ob_end_clean();

                                        $response = array(
                                            'status' => 'sukses',
                                            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                        ' . $IdPoHd . ' PO ini berhasil diretur.',
                                            'html' => $html
                                        );
                                    } else {
                                        $q8 = mysqli_query($koneksi, "UPDATE
                                                                        tr_po_hd
                                                                    SET
                                                                        StatusPoHd = 'c'
                                                                    WHERE
                                                                        StatusPoHd = 'r' AND
                                                                        IdPoHd  = '$IdPoHd' AND
                                                                        IdProject = '$IdProjectDefault'
                                                                    ");
                                        $gagal_q7 = mysqli_query($koneksi, "UPDATE
                                                                                tr_po_dt
                                                                            SET
                                                                                StatusPoDt = 'a'
                                                                            WHERE
                                                                                StatusPoDt = 'r' AND
                                                                                IdPoHd = '$IdPoHd'
                                                                            ");
                                        $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                                tr_invoice_inflow
                                                                            WHERE
                                                                                NoTransaksi = '$IdPoHd' AND
                                                                                Amount = '$TotalTagihan' AND
                                                                                StatusInvInf = 'a' AND
                                                                                IdProject = '$IdProjectDefault' AND
                                                                                IdCustomer = '$IdSupplier' AND
                                                                                InvNo = '$IdPoHd' AND
                                                                                TypeTransaksi = 'MPO' 
                                                                        ");

                                        $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_material_payment
                                                                        WHERE
                                                                            IdPoHd = '$IdPoHd' AND
                                                                            TotalDpp  = '$TotalDpp' AND
                                                                            TotalPpn  = '0' AND
                                                                            TotalPph  = '0' AND
                                                                            TotalTagihan  = '$TotalTagihan' AND
                                                                            StatusMaterialPay  = 'c' AND
                                                                            SisaTagihan  = '$TotalTagihan' AND
                                                                            KetMaterialPay  = 'Retur Dp To Vendor' AND
                                                                            IdTaskHd  = '0' AND
                                                                            TypePayment = '5'
                                                                        ");

                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (Q8) !',
                                        );
                                    }
                                } else {
                                    $gagal_q7 = mysqli_query($koneksi, "UPDATE
                                                                            tr_po_dt
                                                                        SET
                                                                            StatusPoDt = 'a'
                                                                        WHERE
                                                                            StatusPoDt = 'r' AND
                                                                            IdPoHd = '$IdPoHd'
                                                                        ");
                                    $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_invoice_inflow
                                                                        WHERE
                                                                            NoTransaksi = '$IdPoHd' AND
                                                                            Amount = '$TotalTagihan' AND
                                                                            StatusInvInf = 'a' AND
                                                                            IdProject = '$IdProjectDefault' AND
                                                                            IdCustomer = '$IdSupplier' AND
                                                                            InvNo = '$IdPoHd' AND
                                                                            TypeTransaksi = 'MPO' 
                                                                    ");

                                    $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_material_payment
                                                                    WHERE
                                                                        IdPoHd = '$IdPoHd' AND
                                                                        TotalDpp  = '$TotalDpp' AND
                                                                        TotalPpn  = '0' AND
                                                                        TotalPph  = '0' AND
                                                                        TotalTagihan  = '$TotalTagihan' AND
                                                                        StatusMaterialPay  = 'c' AND
                                                                        SisaTagihan  = '$TotalTagihan' AND
                                                                        KetMaterialPay  = 'Retur Dp To Vendor' AND
                                                                        IdTaskHd  = '0' AND
                                                                        TypePayment = '5'
                                                                    ");

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (Q7) !',
                                    );
                                }
                            } else {
                                $gagal_q6 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_invoice_inflow
                                                                        WHERE
                                                                            NoTransaksi = '$IdPoHd' AND
                                                                            Amount = '$TotalTagihan' AND
                                                                            StatusInvInf = 'a' AND
                                                                            IdProject = '$IdProjectDefault' AND
                                                                            IdCustomer = '$IdSupplier' AND
                                                                            InvNo = '$IdPoHd' AND
                                                                            TypeTransaksi = 'MPO' 
                                                                    ");

                                $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_material_payment
                                                                    WHERE
                                                                        IdPoHd = '$IdPoHd' AND
                                                                        TotalDpp  = '$TotalDpp' AND
                                                                        TotalPpn  = '0' AND
                                                                        TotalPph  = '0' AND
                                                                        TotalTagihan  = '$TotalTagihan' AND
                                                                        StatusMaterialPay  = 'c' AND
                                                                        SisaTagihan  = '$TotalTagihan' AND
                                                                        KetMaterialPay  = 'Retur Dp To Vendor' AND
                                                                        IdTaskHd  = '0' AND
                                                                        TypePayment = '5'
                                                                    ");

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (Q6) !',
                                );
                            }
                        } else {
                            $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_material_payment
                                                                WHERE
                                                                    IdPoHd = '$IdPoHd' AND
                                                                    TotalDpp  = '$TotalDpp' AND
                                                                    TotalPpn  = '0' AND
                                                                    TotalPph  = '0' AND
                                                                    TotalTagihan  = '$TotalTagihan' AND
                                                                    StatusMaterialPay  = 'c' AND
                                                                    SisaTagihan  = '$TotalTagihan' AND
                                                                    KetMaterialPay  = 'Retur Dp To Vendor' AND
                                                                    IdTaskHd  = '0' AND
                                                                    TypePayment = '5'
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
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO ini sudah ada penerimaan barang, silahkan gunakan option retur yang sesuai !',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO tidak dapat dicancel karena status PO sudah berubah 1!',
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
