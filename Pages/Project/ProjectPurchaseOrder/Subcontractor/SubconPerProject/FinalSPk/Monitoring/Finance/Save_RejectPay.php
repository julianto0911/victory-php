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
    include('../../../../../../../../Function/CompressImage.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd_FormAddPay'])); 
    $AsalTransaksi = 'Finance';
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay'])); 
    $TabWindow = 2;

    //content
    $AlasanTolak_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['AlasanTolak_FormAddPay']));

    

    //TO OD
    $DivTujuanOd = 7; //lapangan HO
    $IdJabatanTujuanOd = 5; //Director //userlevel
    $TypeTransaksi = 'SOS';

    //tele
    $Tele = mysqli_query($koneksi, "SELECT
                                        TelegramNotif,
                                        ApiToken,
                                        ChatId
                                    FROM
                                        tr_project_setting
                                    WHERE
                                        IdProject = '".$IdProjectDefault."'
                                    ");
    $DataTele = mysqli_fetch_assoc($Tele);
    $TelegramNotif = $DataTele['TelegramNotif'];
    
    $ApiToken = $DataTele['ApiToken'];
    $ChatId = $DataTele['ChatId'];
    

    if($AlasanTolak_FormAddPay != ''){
        $AlasanTolak_Kata = '[REJECT ]'.$AlasanTolak_FormAddPay;

        if($IdTaskHd != 0){
            //cek isi task
            $q01 = mysqli_query($koneksi,"SELECT
                                                KetTaskHd
                                            FROM
                                                tr_task_hd
                                            WHERE
                                                IdTaskHd = '".$IdTaskHd."' AND
                                                StatusTaskHd = 'a'
                                        ");
            $ada_q01 = mysqli_num_rows($q01);

            //task masih aktive
            if($ada_q01 == 1){
                //cek keterangan task
                $data_q01 = mysqli_fetch_assoc($q01);
                $KetTaskHdDba = $data_q01['KetTaskHd'];
                $FilterKetTaskHdDba = substr($KetTaskHdDba,0,25);

               

                //TRANSAKSI KASBON
                if($FilterKetTaskHdDba == 'Setujui atau tolak Kasbon'){

                    $KetTaskHd = preg_replace('/\D/','',$KetTaskHdDba);

                    //cek status == a
                    $q1 = mysqli_query($koneksi, "SELECT
                                                        IdSubkonCnDt
                                                    FROM
                                                        tr_subkon_cn_dt
                                                    WHERE
                                                        TotalSubkonCnDt  = '".$KetTaskHd."' AND
                                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                        StatusSubkonCnDt = 'b' AND
                                                        OpnamePotong is null
                                                ");
                    $data_q1 = mysqli_fetch_assoc($q1);
                    $IdSubkonCnDt = $data_q1['IdSubkonCnDt'];

                    $ada_q1 = mysqli_num_rows($q1);

                    if($ada_q1 == 1){
                        //menutup task
                        $q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_task_hd
                                                    SET
                                                        StatusTaskHd = 'c',
                                                        DoneBy = '".$UserId."',
                                                        DoneDate = now()
                                                    WHERE
                                                        StatusTaskHd = 'a' AND
                                                        IdTaskHd = '".$IdTaskHd."'
                                                ");
                        if($q2){
                            //MEMBERI KETERANGAN PADA TASK LAMA
                            $q3 = mysqli_query($koneksi,"INSERT INTO
                                                            tr_task_dt
                                                            (IdTaskHd, KetTaskDt)
                                                            VALUES
                                                            ('".$IdTaskHd."', '".$AlasanTolak_Kata."')
                                                        ");

                            if($q3){
                                //mengirim task FIN --> OD
                                $q4 = mysqli_query($koneksi,"INSERT INTO
                                                                tr_task_hd
                                                                (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                                VALUES
                                                                ('".$MyIdDivision."', '".$DivTujuanOd."', '".$IdProjectDefault."', '".$TypeTransaksi."', '".$IdDraftHd."', 'Setujui atau tolak Kasbon Subkon ini (rp. ".number_format($KetTaskHd).")', 'a', '".$MyIdJabatan."', '".$IdJabatanTujuanOd."', '".$UserId."', now())
                                                            ");

                                if($q4){
                                    //update tr_subkon_cn_dt d --> b
                                    $q5 = mysqli_query($koneksi,"UPDATE
                                                                    tr_subkon_cn_dt
                                                                SET
                                                                    StatusSubkonCnDt = 'd',
                                                                    ApprovaBy = null,
                                                                    ApproveDate = null
                                                                WHERE
                                                                    IdSubkonCnDt = '".$IdSubkonCnDt."' AND
                                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                    StatusSubkonCnDt = 'b' AND
                                                                    TotalSubkonCnDt = '".$KetTaskHd."'
                                                                ");

                                    if($q5){
                                        if($TelegramNotif == 'y'){
                                            $Pesan = '🤖 Pengajuan kasbon atas SPK Subkon No ['.$IdDraftHd.'] telah ditolak oleh ['.$UserName.']. Saat ini task sudah kembali ke OD.';
        
                                            $data = [
                                            'chat_id' => $ChatId,
                                            'text' => $Pesan,
                                            ];
                                            $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                                        }
        
                                        ob_start();
                                        include "../View_MonitoringSubkon.php";
                                        $html = ob_get_contents();
                                        ob_end_clean();
            
                                        $response = array(
                                            'status' => 'sukses',
                                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                        Pengajuan Credit Note untuk SPK Subkon No '.$IdDraftHd.' Sebesar '.$KetTaskHd.' berhasil ditolak. Saat ini task sudah ada di OD. Notifikasi sudah dikirimkan ke telegram',
                                            'html' => $html
                                        );
                                       
                                    }
                                    else {
                                        $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                        tr_task_hd
                                                                    SET
                                                                        StatusTaskHd = 'a',
                                                                        DoneBy = null,
                                                                        DoneDate = null
                                                                    WHERE
                                                                        StatusTaskHd = 'c' AND
                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                ");

                                        $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                                                tr_task_dt
                                                                            WHERE
                                                                                IdTaskHd = '".$IdTaskHd."' AND
                                                                                KetTaskDt = '".$AlasanTolak_Kata."'
                                                                            ");

                                        $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                                tr_task_hd
                                                                            WHERE
                                                                                IdDiv_Asal = '".$MyIdDivision."' AND
                                                                                IdDiv_Tujuan = '".$DivTujuanOd."' AND
                                                                                IdProject = '".$IdProjectDefault."' AND
                                                                                TypeTransaksi = '".$TypeTransaksi."' AND
                                                                                NoTransaksi = '".$IdDraftHd."' AND
                                                                                KetTaskHd = 'Setujui atau tolak Kasbon Subkon ini (rp. ".number_format($KetTaskHd).")' AND
                                                                                StatusTaskHd = 'a' AND
                                                                                IdJabatan_Asal = '".$MyIdJabatan."' AND
                                                                                IdJabatan_Tujuan = '".$IdJabatanTujuanOd."' AND
                                                                                InputBy = '".$UserId."'
                                                                        ");
        
                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q5) !',                                    
                                        ); 
                                    }
                                    
                                }
                                else {
                                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                        tr_task_hd
                                                                    SET
                                                                        StatusTaskHd = 'a',
                                                                        DoneBy = null,
                                                                        DoneDate = null
                                                                    WHERE
                                                                        StatusTaskHd = 'c' AND
                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                ");

                                    $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                                            tr_task_dt
                                                                        WHERE
                                                                            IdTaskHd = '".$IdTaskHd."' AND
                                                                            KetTaskDt = '".$AlasanTolak_Kata."'
                                                                        ");

        
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q4) !',                                    
                                    ); 
                                }
                            }
                            else {
                                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                        tr_task_hd
                                                                    SET
                                                                        StatusTaskHd = 'a',
                                                                        DoneBy = null,
                                                                        DoneDate = null
                                                                    WHERE
                                                                        StatusTaskHd = 'c' AND
                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                ");
        
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q3) !',                                    
                                ); 
                            }
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Reject gagal karena status CN sudah berubah !',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Reject gagal karena status CN sudah berubah !',
                        );
                    }
                }













            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Respon untuk task ini gagal karena status task sudah close. Silahkan refesh browser anda !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Alasan penolakan harus diisi !',
        );
    }

    echo json_encode($response);

?>