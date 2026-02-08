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
    
    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../Function/NotifTelegramTest.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDocToPay'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormDocToPay'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormDocToPay'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormDocToPay'])); 

    //others
    $NmSupplierChoose_FormGUPpn = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplierChoose_FormDocToPay'])); 
    $IdSupplierChoose_FormGUPpn = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplierChoose_FormDocToPay'])); 
    $IdSubkonKompHd_FormGUPpn = mysqli_real_escape_string($koneksi, trim($_POST['IdSubkonKompHd_FormDocToPay'])); 

    //persen
    $PersenGUPph_FormGUPpn = mysqli_real_escape_string($koneksi, trim($_POST['DocToPay_FormDocToPay']));
    
    
    if($PersenGUPph_FormGUPpn != ''){
        //cek status tr_spk_subkon_hd == s
        $q0 = mysqli_query($koneksi,"SELECT
                                        StatusSubkonHd
                                    FROM
                                        tr_spk_subkon_hd
                                    WHERE
                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                        IdProject = '".$IdProjectDefault."' AND
                                        KdMsCoaProjectHd = '3'
                                    ");
        $data_q0 = mysqli_fetch_assoc($q0);
        $StatusSubkonHd = $data_q0['StatusSubkonHd'];

        if($StatusSubkonHd == 's'){
            $q1 = mysqli_query($koneksi,"UPDATE
                                                tr_subkon_komp_hd
                                            SET
                                                DocToPay = '".$PersenGUPph_FormGUPpn."'
                                            WHERE
                                                IdSubkonKompHd = '".$IdSubkonKompHd_FormGUPpn."' AND
                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                IdSupplier = '".$IdSupplierChoose_FormGUPpn."' AND
                                                StatusSubkonKompHd = 'a'
                                        ");
            if($q1){
                ob_start();
                include "index.php";
                $html = ob_get_contents();
                ob_end_clean();
                
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                Update Document to payment berhasil ',
                    'html' => $html
                );
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Add data gagal, Silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Add data gagal karena status sudah berubah, Silahkan refresh browser !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan isi data yang diperlukan !',
        );
    }

    echo json_encode($response);
    
?>




