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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    $IdBarangFormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdBarangFormDel'])); 
    $NmBarangFormDel = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmBarangFormDel'])))); 
    $IdMsItemSatFormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSatFormDel'])); 
    $KdMsCoaProjectDtFormDel = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDtFormDel'])); 
    $KetBarangFormDel = mysqli_real_escape_string($koneksi, trim($_POST['KetBarangFormDel'])); 
    $StatusBarangFormDel = mysqli_real_escape_string($koneksi, trim($_POST['StatusBarangFormDel'])); 

    $BtnSave_DelBarang = mysqli_real_escape_string($koneksi, trim($_POST['BtnSave_DelBarang'])); 

    if($BtnSave_DelBarang == 1){
        //cek apa master barang ini sudah dipakai di tr_po_request_dt dan tr_po_dt
        $q1 = mysqli_query($koneksi,"SELECT
                                        IdPoReqDt
                                    FROM
                                        tr_po_request_dt
                                    WHERE
                                        IdBarang = '".$IdBarangFormDel."'
                                    ");
            $ada_q1 = mysqli_num_rows($q1);


        $q2 = mysqli_query($koneksi,"SELECT
                                        IdPoDt
                                    FROM
                                        tr_po_dt
                                    WHERE
                                        IdBarang = '".$IdBarangFormDel."' 
                                    ");
            $ada_q2 = mysqli_num_rows($q2);
            
        $q4 = mysqli_query($koneksi,"SELECT
                                        IdDpo3
                                    FROM
                                        tr_dpo_3
                                    WHERE
                                        IdBarang = '".$IdBarangFormDel."' 
                                    ");
            $ada_q4 = mysqli_num_rows($q4);

        if($ada_q1 <= 0 and $ada_q2 <= 0 and $ada_q4 <= 0){
            //hapus
            $q3 = mysqli_query($koneksi,"DELETE FROM ms_inventory_barang
                                            WHERE
                                                IdBarang = '".$IdBarangFormDel."'  AND
                                                KdMsCoaProjectDt = '".$KdMsCoaProjectDtFormDel."'  AND
                                                IdMsItemSat = '".$IdMsItemSatFormDel."' 
                                        ");
            if($q3){
                ob_start();
                include "View_Barang.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$IdBarangFormDel.' - '.$NmBarangFormDel.' berhasil dihapus ',
                    'html' => $html
                );
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Hapus barang gagal, Silahkan ulangi kembali !',
                );
            }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data barang ini tidak dapat dihapus karena sudah pernah dipakai !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
        );
    }

    echo json_encode($response);
?>
