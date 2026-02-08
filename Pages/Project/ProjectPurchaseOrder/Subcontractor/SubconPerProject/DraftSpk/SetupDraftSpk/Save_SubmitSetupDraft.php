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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_SetupDraftView'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_SetupDraftView'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_SetupDraftView'])); 
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_SetupDraftView'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_SetupDraftView'])); 

    //from header
    $NmPekerjaanDraftHd_SetupHeader = mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaanDraftHd_SetupHeader'])); 
    $TglMulaiDraftHd_SetupHeader = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMulaiDraftHd_SetupHeader']))); 
    $TglSelesaiDraftHd_SetupHeader = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSelesaiDraftHd_SetupHeader']))); 
    $KetDraftHd_SetupHeader = mysqli_real_escape_string($koneksi, trim($_POST['KetDraftHd_SetupHeader'])); 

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

    
    //cek status tr_spk_subkon_hd == m
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusSubkonHd
                                        FROM
                                            tr_spk_subkon_hd
                                        WHERE
                                            IdSpkSubkonHd = '".$IdDraftHd."' AND
                                            IdProject = '".$IdProjectDefault."'   
                                        ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $StatusSubkonHd = $data_q1['StatusSubkonHd'];


    //submit draft (1)
        if(isset($_POST['BtnSubmitDraft'])){            
            if($StatusSubkonHd == 'm'){
                //cek detail pekerjaan tr_spk_subkon_dt sudah ada atau belum
                $q5 = mysqli_query($koneksi,"SELECT
                                                IdSpkSubkonDt
                                            FROM
                                                tr_spk_subkon_dt
                                            WHERE
                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                StatusSubkonDt = 'm'
                                            ");
                $ada_q5 = mysqli_num_rows($q5);

                if($ada_q5 >0){
                    $q2 = mysqli_query($koneksi,"UPDATE
                                                    tr_spk_subkon_hd
                                                SET
                                                    StatusSubkonHd = 'n',
                                                    LastUpdateBy = '".$UserId."',
                                                    LastUpdateDate = now(),
                                                    NmPekerjaanSubkonHd = '".$NmPekerjaanDraftHd_SetupHeader."',
                                                    TglMulaiSubkonHd = '".$TglMulaiDraftHd_SetupHeader."',
                                                    TglSelesaiSubkonHd = '".$TglSelesaiDraftHd_SetupHeader."',
                                                    KetSubkonHd = '".$KetDraftHd_SetupHeader."'
                                                WHERE
                                                    StatusSubkonHd = 'm' AND
                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                    IdProject = '".$IdProjectDefault."' AND
                                                    KdMsCoaProjectHd = '3' AND
                                                    IdTrRapHd = '".$IdTrRapHd."'
                                                ");
                    if($q2){
                        echo"<script>window.alert ('Draft SPK berhasil di submit'); window.history.go(-1); </script>";
                    }
                    else {
                        echo "<script>window.alert ('Submit data gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                    }
                }
                else {
                    echo "<script>window.alert ('Submit data gagal karena detail pekerjaan belum ada !'); window.history.go(-1)</script>";
                }
            }
            else {
                echo "<script>window.alert ('Submit data gagal karena status sudah berubah !'); window.history.go(-1)</script>";
            }
        }

    //Reopen draft (2)
        if(isset($_POST['BtnUnsubmitDraft'])){            
            if($StatusSubkonHd == 'n'){
                $q3 = mysqli_query($koneksi,"UPDATE
                                                tr_spk_subkon_hd
                                            SET
                                                StatusSubkonHd = 'm',
                                                LastUpdateBy = '".$UserId."',
                                                LastUpdateDate = now()
                                            WHERE
                                                StatusSubkonHd = 'n' AND
                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                KdMsCoaProjectHd = '3' AND
                                                IdTrRapHd = '".$IdTrRapHd."'
                                            ");
                if($q3){
                    echo"<script>window.alert ('Draft SPK berhasil di dibuka kembali'); window.history.go(-1); </script>";
                }
                else {
                    echo "<script>window.alert ('Submit data gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                }
            }
            else {
                echo "<script>window.alert ('Submit data gagal karena status sudah berubah !'); window.history.go(-1)</script>";
            }
        }

    //request hitung draft ke project (3)
        if(isset($_POST['BtnReqVolDraft'])){            
            if($StatusSubkonHd == 'n'){
                //to QS project
                    $DivTujuanQs = 6; //lapangan proyek
                    $IdJabatanQs = 4; //staff qs //userlevel
                    $TypeTransaksi = 'SPS';

                //DELETE dulu apa ada task yang sama 
                    $DelTaskDouble = mysqli_query($koneksi,"DELETE FROM tr_task_hd
                                                            WHERE
                                                                IdDiv_Asal = '".$MyIdDivision."' AND
                                                                IdJabatan_Asal = '".$MyIdJabatan."' AND
                                                                IdDiv_Tujuan  = '".$DivTujuanQs."' AND
                                                                IdJabatan_Tujuan  = '".$IdJabatanQs."' AND
                                                                StatusTaskHd = 'a' AND
                                                                IdProject  = '".$IdProjectDefault."' AND
                                                                TypeTransaksi  = '".$TypeTransaksi."' AND
                                                                NoTransaksi = '".$IdDraftHd."'
                                                    ");
                
                //add new task
                    $AddTask = mysqli_query($koneksi,"INSERT INTO
                                        tr_task_hd
                                            (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                            VALUES
                                            ('".$MyIdDivision."', '".$DivTujuanQs."', '".$IdProjectDefault."', '".$TypeTransaksi."', '".$IdDraftHd."', 'Mohon hitung volume real lapangan', 'a', '".$MyIdJabatan."', '".$IdJabatanQs."', '".$UserId."', now())
                                    ");

                if($AddTask){
                    //merubah status tr_spk_subkon_hd n --> p
                    $q4 = mysqli_query($koneksi,"UPDATE
                                                    tr_spk_subkon_hd
                                                SET
                                                    StatusSubkonHd = 'p',
                                                    LastUpdateBy = '".$UserId."',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    StatusSubkonHd = 'n' AND
                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                    IdProject = '".$IdProjectDefault."' AND
                                                    KdMsCoaProjectHd = '3' AND
                                                    IdTrRapHd = '".$IdTrRapHd."'
                                                ");

                    if($q4){
                        //telegram
                        if($TelegramNotif == 'y'){
                            $Pesan = '🤖 Ada Permintaan perhitungan volume lapangan atas Draft SPK Subkon No ['.$IdDraftHd.'] yang dikirimkan oleh ['.$UserName.'] kepada QS Lapangan. ';
                
                            $data = [
                            'chat_id' => $ChatId,
                            'text' => $Pesan,
                            ];
                            $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                        }

                      echo"<script>window.alert ('Task atas Draft SPK ini berhasil dikirim ke lapangan untuk dihitung volume.'); window.history.go(-1); </script>";

                    }
                    else {
                        $GagalAddTask = mysqli_query($koneksi,"DELETE FROM
                                                                    tr_task_hd
                                                                WHERE
                                                                    IdDiv_Asal = '".$MyIdDivision."' AND
                                                                    IdDiv_Tujuan = '".$DivTujuanQs."' AND
                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                    TypeTransaksi = '".$TypeTransaksi."' AND
                                                                    NoTransaksi = '".$IdDraftHd."' AND
                                                                    KetTaskHd = 'Mohon hitung volume real lapangan' AND
                                                                    StatusTaskHd = 'a' AND
                                                                    IdJabatan_Asal = '".$MyIdJabatan."' AND
                                                                    IdJabatan_Tujuan = '".$IdJabatanQs."' AND
                                                                    InputBy = '".$UserId."'
                                                            ");

                        echo "<script>window.alert ('Request hitung lapangan gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                    }
                }
                else {
                    $GagalAddTask = mysqli_query($koneksi,"DELETE FROM
                                                                tr_task_hd
                                                            WHERE
                                                                IdDiv_Asal = '".$MyIdDivision."' AND
                                                                IdDiv_Tujuan = '".$DivTujuanQs."' AND
                                                                IdProject = '".$IdProjectDefault."' AND
                                                                TypeTransaksi = '".$TypeTransaksi."' AND
                                                                NoTransaksi = '".$IdDraftHd."' AND
                                                                KetTaskHd = 'Mohon hitung volume real lapangan' AND
                                                                StatusTaskHd = 'a' AND
                                                                IdJabatan_Asal = '".$MyIdJabatan."' AND
                                                                IdJabatan_Tujuan = '".$IdJabatanQs."' AND
                                                                InputBy = '".$UserId."'
                                                        ");
                    echo "<script>window.alert ('Task gagal terbentuk, Silahkan ulangi kembali !'); window.history.go(-1)</script>";
                }
            }
            else {
                echo "<script>window.alert ('Submit data gagal karena status sudah berubah !'); window.history.go(-1)</script>";
            }
        }

    


    

    



?>