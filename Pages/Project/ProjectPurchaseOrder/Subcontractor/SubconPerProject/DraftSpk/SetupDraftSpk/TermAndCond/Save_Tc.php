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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddTc'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormAddTc'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddTc'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddTc'])); 

    //data
    $JumlahDataTc = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataTc'])); 
    $IdTermCondHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTermCondHd']));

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

            //cek data yang di check
                    //ceek jumlah check
                    $JumlahCheck = 0;
                    for($i=0; $i<$JumlahDataTc; $i++){
                        $IdTermCondDt = $_POST['IdTermCondDt'.$i];

                        if($IdTermCondDt){
                            $JumlahCheck++;
                        }
                    }
                

                    if($JumlahCheck >0){
                        $lanjutTc = true;

                    }
                    else {
                        $lanjutTc = false;
                    }
                

                if($lanjutTc == true){
                    $JumlahBerhasilQ3 = 0;
                    for($j=0; $j<$JumlahDataTc; $j++){
                        $IdTermCondDt = $_POST['IdTermCondDt'.$j];
            
                        if($IdTermCondDt){
                            $q3 = mysqli_query($koneksi,"INSERT INTO tr_spk_subkon_tc
                                                            (IdSpkSubkonHd, IdMsDoc, IdTermCondDt, StatusSubkonTc)
                                                            VALUES
                                                            ('".$IdDraftHd."','".$IdTermCondHd."','".$IdTermCondDt."','a')
                                                        ");
                            if($q3){
                                $JumlahBerhasilQ3++;
                            }
                        }
                    }

                    if($JumlahBerhasilQ3 == $JumlahCheck){
                        ob_start();
                        include "index.php";
                        $html = ob_get_contents();
                        ob_end_clean();
                                                    
                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                        Term & cond berhasil ditambah.',
                            'html' => $html
                        );



                        
                    }
                    else {
                        $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                                tr_spk_subkon_tc
                                                            WHERE
                                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                StatusSubkonTc = 'a'
                                                    ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, Silahkan ulangi kembali !',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Minimal pilih 1 term&Condition !',
                    );
                }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal karena status sudah berubah. Silahkan refresh browser anda !',
            );
        }

        echo json_encode($response);
        
?>








    







