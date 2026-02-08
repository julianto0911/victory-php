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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormReqVendor'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormReqVendor'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormReqVendor'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormReqVendor'])); 

    //tele
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormReqVendor'])); 
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormReqVendor'])); 

    //task to OD
    $DivTujuanOd = 7; //lapangan HO
    $IdJabatanTujuanOd = 5; //Director //userlevel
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
                        //CEK APA TERM COND SUDAH DIISI
                        $q400 = mysqli_query($koneksi,"SELECT
                                                            IdSpksubkonTc
                                                        FROM
                                                            tr_spk_subkon_tc
                                                        WHERE
                                                            IdSpkSubkonHd = '".$IdDraftHd."' 
                                                        ");
                        $Ada_q400 = mysqli_num_rows($q400);

                        if($Ada_q400 > 0){
                            //MENGECEK DULU APA VENDOR SUDAH ADA
                            $q000 = mysqli_query($koneksi,"SELECT
                                                                IdSubkonKompHd
                                                            FROM
                                                                tr_subkon_komp_hd
                                                            WHERE
                                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                StatusSubkonKompHd = 'a'
                                                        ");
                            $AdaVendor = mysqli_num_rows($q000);

                            //CEK tr_subkon_pay_term == last persen == 100
                                $Jumlah100Persen = 0;
                                $q11 = mysqli_query($koneksi,"SELECT
                                                                    MAX(PersenPay) AS TotalPersen
                                                                FROM
                                                                    tr_subkon_pay_term
                                                                WHERE
                                                                    IdSpkSubkonHd = '".$IdDraftHd."' 
                                                                GROUP BY
                                                                    IdSupplier
                                                            ");
                                while($data_q11 = mysqli_fetch_assoc($q11)){
                                    $TotalPersen = $data_q11['TotalPersen'];

                                    if($TotalPersen == 100){
                                        $Jumlah100Persen++;
                                    }
                                }

                                if($Jumlah100Persen > 0){
                                    if($AdaVendor > 0){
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
                                                //MENGIRIM TASK BARU KE qs DEBY --> OD
                                                    $q21 = mysqli_query($koneksi,"INSERT INTO
                                                                                    tr_task_hd
                                                                                        (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                                                        VALUES
                                                                                        ('".$MyIdDivision."', '".$DivTujuanOd."', '".$IdProjectDefault."', '".$TypeTransaksi."', '".$IdDraftHd."', 'Pemilihan vendor dari komparasi harga', 'a', '".$MyIdJabatan."', '".$IdJabatanTujuanOd."', '".$UserId."', now())
                                                                                ");
                                                    if($q21){
                                                        //MERUBAH STATUS tr_spk_subkon_hd s --> p
                                                            $q3 = mysqli_query($koneksi,"UPDATE
                                                                                            tr_spk_subkon_hd
                                                                                        SET
                                                                                            StatusSubkonHd = 't',
                                                                                            LastUpdateBy = '".$UserId."',
                                                                                            LastUpdateDate = now()
                                                                                        WHERE
                                                                                            StatusSubkonHd = 's' AND
                                                                                            IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                                                            IdProject = '".$IdProjectDefault."' AND
                                                                                            KdMsCoaProjectHd = '3'
                                                                                        ");
                                                            if($q3){
                                                                //FINAL STEPS
                                                                if($TelegramNotif == 'y'){
                                                                    $Pesan = '🤖 Ada permintaan pemilihan vendor atas Draft SPK Subkon no ['.$IdDraftHd.'] yang dikirimkan oleh ['.$UserName.']. Saat ini draft sedang menunggu OD .';
                                                        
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
                                                                                Anda telah berhasil mengirimkan request untuk pemilihan vendor. Saat ini transaksi sudah ada di OD dan Notifikasi telah dikirim via telegram.',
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

                                                                $gagal_q21 = mysqli_query($koneksi,"DELETE FROM
                                                                                                        tr_task_hd
                                                                                                    WHERE
                                                                                                        IdDiv_Asal = '".$MyIdDivision."' AND
                                                                                                        IdDiv_Tujuan = '".$DivTujuanOd."' AND
                                                                                                        IdProject = '".$IdProjectDefault."' AND
                                                                                                        TypeTransaksi = '".$TypeTransaksi."' AND
                                                                                                        NoTransaksi = '".$IdDraftHd."' AND
                                                                                                        KetTaskHd = 'Pemilihan vendor dari komparasi harga' AND
                                                                                                        StatusTaskHd = 'a' AND
                                                                                                        IdJabatan_Asal = '".$MyIdJabatan."' AND
                                                                                                        IdJabatan_Tujuan = '".$IdJabatanTujuanOd."' AND
                                                                                                        InputBy = '".$UserId."'
                                                                                                ");

                                                                $response = array(
                                                                    'status' => 'gagal',
                                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q3) !',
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
                                                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q21) !',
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
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Minimal anda memilih 1 vendor untuk komparasi harga !',
                                        );
                                    }
                                }
                                else {
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan lengkapi term pembayaran sampai 100% !',
                                    );
                                }
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan tambahkan term and condition dulu sebelum melanjutkan !',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
        );
    }

    echo json_encode($response);

?>
