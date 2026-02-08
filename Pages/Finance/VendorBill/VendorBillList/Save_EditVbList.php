<?php
    ini_set('session.cookie_lifetime', 0);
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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    $IdFinInvTag_FormEditVbList = mysqli_real_escape_string($koneksi, trim($_POST['IdFinInvTag_FormEditVbList'])); 
    $NmSupplier_FormEditVbList = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_FormEditVbList'])); 

    $InvNo_FormEditVbList = strtoupper(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormEditVbList']))));
    $InvDate_FormEditVbList = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDate_FormEditVbList'])));
    $InvDueDate_FormEditVbList = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDueDate_FormEditVbList'])));
    $PaySchDate_FormEditVbList = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['PaySchDate_FormEditVbList'])));


    if($InvNo_FormEditVbList != '' AND  $InvDate_FormEditVbList != '--' AND  $InvDueDate_FormEditVbList != '--' AND  $PaySchDate_FormEditVbList != '--'){
        if($PaySchDate_FormEditVbList >= $InvDate_FormEditVbList){

            //cek status tr_finance_invtagihan == b
            $q1 = mysqli_query($koneksi,"SELECT
                                            StatusFinInvTag
                                        FROM
                                            tr_finance_invtagihan
                                        WHERE
                                            IdFinInvTag = '".$IdFinInvTag_FormEditVbList."'
                                        ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $StatusFinInvTag = $data_q1['StatusFinInvTag'];

            if($StatusFinInvTag == 'b'){    
                //update data
                $q2 = mysqli_query($koneksi,"UPDATE
                                                tr_finance_invtagihan
                                            SET
                                                InvNo = '".$InvNo_FormEditVbList."',
                                                InvDate = '".$InvDate_FormEditVbList."',
                                                InvDueDate = '".$InvDueDate_FormEditVbList."',
                                                PaySchDate = '".$PaySchDate_FormEditVbList."' 
                                            WHERE
                                                IdFinInvTag = '".$IdFinInvTag_FormEditVbList."' AND
                                                StatusFinInvTag = 'b'
                                            ");
                if($q2){
                    ob_start();
                    include "../view_VbList.php";
                    $html = ob_get_contents();
                    ob_end_clean();
                            
                    $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                Vendor bill list untuk payee '.$NmSupplier_FormEditVbList.' berhasil diedit.',
                                    'html' => $html
                        );
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ualngi kembali !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status invoice sudah berubah !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Schedule date harus lebih besar atau sama dengan invoice date !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperluikan !',
        );
    }

    echo json_encode($response);

?>