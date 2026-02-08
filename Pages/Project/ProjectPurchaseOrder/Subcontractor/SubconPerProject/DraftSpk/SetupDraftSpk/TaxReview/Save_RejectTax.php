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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormTaxReview'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormTaxReview'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormTaxReview'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormTaxReview'])); 

   


    //deteil
    $AlasanPenolakan_TaxReview = mysqli_real_escape_string($koneksi, trim($_POST['AlasanPenolakan_TaxReview'])); 


    //DEBY
    $DivTujuanDeby = 7; //lapangan proyek
    $IdJabatanTujuanDeby = 4; //Staff //userlevel
    $TypeTransaksi = 'SPS';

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
    

    if($IdTaskHd != 0){
        if($AlasanPenolakan_TaxReview != ''){
            $AlasanPenolakanPm_Kata = '[REJECT] '.$AlasanPenolakan_TaxReview;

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

                if($StatusSubkonHd == 'u'){
                    //MENGECEK APA TASK MASIH ADA
                        $q00 = mysqli_query($koneksi,"SELECT
                                                        StatusTaskHd
                                                    FROM
                                                        tr_task_hd
                                                    WHERE
                                                        IdTaskHd = '".$IdTaskHd."'
                                                    ");
                        $data_q00 = mysqli_fetch_assoc($q00);
                        $StatusTaskHd = $data_q00['StatusTaskHd'];

                        if($StatusTaskHd == 'a'){
                            //MENUTUP TASK LAMA 
                                $q1 = mysqli_query($koneksi,"UPDATE
                                                                tr_task_hd
                                                            SET
                                                                StatusTaskHd = 'c',
                                                                DoneBy = '".$UserId."',
                                                                DoneDate = now()
                                                            WHERE
                                                                StatusTaskHd = 'a' AND
                                                                IdTaskHd = '".$IdTaskHd."'
                                                        ");
                                if($q1){
                                    //MEMBERI KETERANGAN PADA TASK LAMA
                                        $q2 = mysqli_query($koneksi,"INSERT INTO
                                                                            tr_task_dt
                                                                                (IdTaskHd, KetTaskDt)
                                                                                VALUES
                                                                                ('".$IdTaskHd."', '".$AlasanPenolakanPm_Kata."')
                                                                    ");
                                        if($q2){
                                            //MENGIRIM TASK BARU KE qs tax --> LapHo
                                                $q21 = mysqli_query($koneksi,"INSERT INTO
                                                                                tr_task_hd
                                                                                    (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                                                    VALUES
                                                                                    ('".$MyIdDivision."', '".$DivTujuanDeby."', '".$IdProjectDefault."', '".$TypeTransaksi."', '".$IdDraftHd."', 'Penolakan dari Tax Div', 'a', '".$MyIdJabatan."', '".$IdJabatanTujuanDeby."', '".$UserId."', now())
                                                                            ");
                                                
                                                if($q21){
                                                    //MERUBAH STATUS tr_spk_subkon_hd u --> s
                                                    $q3 = mysqli_query($koneksi,"UPDATE
                                                                                    tr_spk_subkon_hd
                                                                                SET
                                                                                    StatusSubkonHd = 's',
                                                                                    LastUpdateBy = '".$UserId."',
                                                                                    LastUpdateDate = now()
                                                                                WHERE
                                                                                    StatusSubkonHd = 'u' AND
                                                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                                    KdMsCoaProjectHd = '3'
                                                                                ");
                                                    //mengubah tr_subkon_komp_dt
                                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                                    tr_subkon_komp_dt
                                                                                SET
                                                                                    IdPpn = null,
                                                                                    IdPph = null,
                                                                                    TaxBy = null,
                                                                                    TaxDate = null
                                                                                WHERE
                                                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                    StatusSubkonKompDt = 'a'
                                                                                ");
                                                                                
                                                    $q5 = mysqli_query($koneksi,"UPDATE
                                                                                    tr_subkon_komp_hd
                                                                                SET
                                                                                    StatusSubkonKompHd = 'a',
                                                                                    LatUpdateBy = '".$UserId."',
                                                                                    LastUpdateDate = now()
                                                                                WHERE
                                                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                    StatusSubkonKompHd = 'b'
                                                                                ");
                                                                                
                                                                                

                                                    

                                                    if($q3 AND $q4 AND $q5){
                                                        //FINAL STEPS
                                                            if($TelegramNotif == 'y'){
                                                                $Pesan = '🤖 Request tax review atas Draft SPK Subkon no ['.$IdDraftHd.'] telah di tolak olah ['.$UserName.']. Saat ini Draft ini sudah kembali ke staff commercial HO. ';

                                                                $data = [
                                                                'chat_id' => $ChatId,
                                                                'text' => $Pesan,
                                                                ];
                                                                $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                                                            }

                                                            ob_start();
                                                            include "../View_SetupPekerjaan_0.php";
                                                            $html = ob_get_contents();
                                                            ob_end_clean();
                                                    
                                                            $response = array(
                                                                'status' => 'sukses',
                                                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                                            Anda telah berhasil menolak draft ini. Saat ini transaksi ini sudah kembali ke commercial HO dan Notifikasi telah dikirim via telegram.',
                                                                'html' => $html
                                                            );

                                                    }
                                                    else {
                                                        $gagal_q1 = mysqli_query($koneksi,"UPDATE
                                                                                        tr_task_hd
                                                                                    SET
                                                                                        StatusTaskHd = 'a',
                                                                                        DoneBy = null,
                                                                                        DoneDate = null
                                                                                    WHERE
                                                                                        StatusTaskHd = 'c' AND
                                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                                ");

                                                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                                                    tr_task_dt
                                                                                                WHERE
                                                                                                    IdTaskHd = '".$IdTaskHd."' AND
                                                                                                    KetTaskDt = '".$AlasanPenolakanPm_Kata."'
                                                                                            ");

                                                        $gagal_q21 = mysqli_query($koneksi,"DELETE FROM
                                                                                                tr_task_hd
                                                                                            WHERE
                                                                                                IdDiv_Asal = '".$MyIdDivision."' AND
                                                                                                IdDiv_Tujuan = '".$DivTujuanDeby."' AND
                                                                                                IdProject = '".$IdProjectDefault."' AND
                                                                                                TypeTransaksi = '".$TypeTransaksi."' AND
                                                                                                NoTransaksi = '".$IdDraftHd."' AND
                                                                                                KetTaskHd = 'Penolakan dari Tax Div' AND
                                                                                                StatusTaskHd = 'a' AND
                                                                                                IdJabatan_Asal = '".$MyIdJabatan."' AND
                                                                                                IdJabatan_Tujuan = '".$IdJabatanTujuanDeby."' AND
                                                                                                InputBy = '".$UserId."'
                                                                                    ");

                                                        $response = array(
                                                            'status' => 'gagal',
                                                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q3) 1!',
                                                        );
                                                    }
                                                }
                                                else {
                                                    $gagal_q1 = mysqli_query($koneksi,"UPDATE
                                                                                        tr_task_hd
                                                                                    SET
                                                                                        StatusTaskHd = 'a',
                                                                                        DoneBy = null,
                                                                                        DoneDate = null
                                                                                    WHERE
                                                                                        StatusTaskHd = 'c' AND
                                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                                ");

                                                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                                                tr_task_dt
                                                                                            WHERE
                                                                                                IdTaskHd = '".$IdTaskHd."' AND
                                                                                                KetTaskDt = '".$AlasanPenolakanPm_Kata."'
                                                                                        ");

                                                    $response = array(
                                                        'status' => 'gagal',
                                                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q3) 2!',
                                                    );
                                                }
                                        }
                                        else {
                                            $gagal_q1 = mysqli_query($koneksi,"UPDATE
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
                                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q2) !',
                                            );
                                        }
                                }
                                else {
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q1) !',
                                    );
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
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Respon untuk task ini gagal karena status transaksi sudah berubah. Silahkan refesh browser anda !',
                    );
                }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Alasan penolakan harus diisi !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
        );
    }

    echo json_encode($response);

?>