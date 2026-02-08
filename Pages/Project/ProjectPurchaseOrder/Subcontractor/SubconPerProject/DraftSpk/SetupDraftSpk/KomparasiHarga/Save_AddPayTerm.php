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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormAddPay'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddPay'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay'])); 

    //content
    $TypePay_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TypePay_FormAddPay'])); 
    $NmTerm_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['NmTerm_FormAddPay'])); 
    $PersenPay_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['PersenPay_FormAddPay'])); 

    $IdSubkonKompHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdSubkonKompHd_FormAddPay'])); 
    $NmSupplierChoose_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplierChoose_FormAddPay'])); 
    $IdSupplierChoose_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplierChoose_FormAddPay'])); 

    if($TypePay_FormAddPay != 'null' AND $NmTerm_FormAddPay != '' AND $PersenPay_FormAddPay != ''){
        //MEGECEK STATUS  tr_spk_subkon_hd == s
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
            //progresive
            $q2 = mysqli_query($koneksi,"SELECT MAX(PersenPay) AS PersenTerakhir
                                            FROM
                                                tr_subkon_pay_term
                                            WHERE
                                                IdSubkonKompHd  = '".$IdSubkonKompHd_FormAddPay."' AND
                                                IdSpkSubkonHd  = '".$IdDraftHd."' AND
                                                IdSupplier = '".$IdSupplierChoose_FormAddPay."'            
                                        ");
            $data_q2 = mysqli_fetch_assoc($q2);
            $PersenTerakhir = $data_q2['PersenTerakhir'];

            if($PersenPay_FormAddPay > $PersenTerakhir){
                $q1 = mysqli_query($koneksi,"INSERT INTO
                                                tr_subkon_pay_term
                                                (IdSubkonKompHd, IdSpkSubkonHd, IdSupplier, PersenPay, TypePay, NmTerm, LasUpdateBy, LasUpdateDate)
                                                VALUES
                                                ('".$IdSubkonKompHd_FormAddPay."','".$IdDraftHd."','".$IdSupplierChoose_FormAddPay."','".$PersenPay_FormAddPay."','".$TypePay_FormAddPay."','".$NmTerm_FormAddPay."','".$UserId."', now()) 
                                            ");
                if($q1){
                    ob_start();
                    include "index.php";
                    $html = ob_get_contents();
                    ob_end_clean();
                
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Penambahan term payment untuk supplier '.$NmSupplierChoose_FormAddPay.' berhasil !',
                        'html' => $html
                    );
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal karena status sudah berubah. Silahkan refresh browser anda !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Perhitungan progresive, Persen terakhir adalah '.$PersenTerakhir.' %. Silahkan masukan angka lebih besar dari itu .' ,
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal karena status sudah berubah. Silahkan refresh browser anda !',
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