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

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;
    
    //echo 'MyIdDivision = '.$MyIdDivision.'<br>';
    //echo 'IdUserLevel = '.$IdUserLevel;

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    include '../../../../../../../Function/NotifTelegramVuk.php';
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd'])); 
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault']));  
    $TabWindow = 1;   
    
    

    //notif tele
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_view'])); 
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_view'])); 

    //untuk task
    //$IdDivAsal = mysqli_real_escape_string($koneksi, trim($_POST['YourDivindex_view'])); //divisi sesuai login
    $IdDivTujuanFinance = 8; //tax div
    $IdDivTujuanLapangan = 6; //Lapangan
    $IdJabatanTujuanManager = 2; //manager
    $IdJabatanTujuanAll = 100; //ALL Jabatan
    $TypeTransaksi = substr($IdSpkUpahHd,4,3);
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_index_view']));
    $AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_index_view']));

    //link param enkripsi
    $a = ('detail_1='.$IdProjectDefault.'&detail_2='.$IdSpkUpahHd.'&detail_3='.$TabWindow.'&detail_4='.$AsalTransaksi.'&detail_5='.$IdTaskHd);


    //sumbit draft spk
    if(isset($_POST['BtnSubmitSpk'])){
        $IdMandor = mysqli_real_escape_string($koneksi, trim($_POST['IdMandor'])); 
        $Retensi = mysqli_real_escape_string($koneksi, trim($_POST['Retensi'])); 
        $JumlahPekerja = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPekerja'])); 
        $NmPekerjaan = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaan'])))); 
        $IdJenisPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdJenisPekerjaan'])); 
        $TglMulai = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMulai']))); 
        $TglSelesai = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSelesai']))); 
        $KetSpkUpahHd = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['KetSpkUpahHd'])))); 
        $IdKetentuan = mysqli_real_escape_string($koneksi, trim($_POST['IdKetentuan'])); 

        $GrandTotalSpk = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotalSpk'])); 

        //term adn cond
        $JumlahDataTc = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataTc'])); 
        $IdTermCondHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTermCondHd']));

        

        //cek status dulu tr_spk_upah_hd == a
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusSpkUpahHd
                                    FROM
                                        tr_spk_upah_hd
                                    WHERE
                                        IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                        IdProject = '".$IdProjectDefault."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];

        if($StatusSpkUpahHd == 'a'){
            //cek apa file detail sudah ada tr_spk_upah_dt
            $q5 = mysqli_query($koneksi,"SELECT
                                            IdSpkUpahDt
                                        FROM
                                            tr_spk_upah_dt
                                        WHERE
                                            IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                            StatusSpkUpahDt = 'a'
                                        ");
            $ada_q5 = mysqli_num_rows($q5);

            if($ada_q5 > 0){
                //hapus dl term cond
                $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_spk_upah_tc
                                                        where
                                                            IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                            StatusSpkUpahTc = 'a'
                                                    ");

                $JumlahCheck = 0;
                for($i=0; $i<$JumlahDataTc; $i++){
                    $IdTermCondDt = $_POST['IdTermCondDt-'.$i];
        
                    if($IdTermCondDt){
                        $JumlahCheck++;
                    }
                }

                if($IdTermCondHd != 1){
                    //no term and cond
                    if($JumlahCheck >0){
                        $lanjutTc = true;

                    }
                    else {
                        $lanjutTc = false;
                    }

                }
                else {
                    $lanjutTc = true;
                }

                if($lanjutTc == true){
                    $JumlahBerhasilQ3 = 0;
                    for($i=0; $i<$JumlahDataTc; $i++){
                        $IdTermCondDt = $_POST['IdTermCondDt-'.$i];
            
                        if($IdTermCondDt){
                            $q3 = mysqli_query($koneksi,"INSERT INTO tr_spk_upah_tc
                                                            (IdSpkUpahHd,  IdMsDoc, IdTermCondDt, StatusSpkUpahTc)
                                                            VALUES
                                                            ('".$IdSpkUpahHd."','".$IdTermCondHd."','".$IdTermCondDt."','a')
                                                        ");
                            if($q3){
                                $JumlahBerhasilQ3++;
                            }
                        }
                    }

                    if($JumlahBerhasilQ3 == $JumlahDataTc){

                        //update data tr_spk_upah_hd
                            $q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_spk_upah_hd
                                                        SET
                                                            NmPekerjaan = '".$NmPekerjaan."',
                                                            IdMandor = '".$IdMandor."',
                                                            Retensi = '".$Retensi."',
                                                            JumlahPekerja = '".$JumlahPekerja."',
                                                            TglMulai = '".$TglMulai."',
                                                            TglSelesai = '".$TglSelesai."',
                                                            TotalSpk = '".$GrandTotalSpk."',
                                                            KetSpkUpahHd = '".$KetSpkUpahHd."',
                                                            lastUpdateBy = '".$UserId."',
                                                            LastUpdateDate = now(),
                                                            IdJenisPekerjaan = '".$IdJenisPekerjaan."',
                                                            IdKetentuan = '".$IdKetentuan."',
                                                            StatusSpkUpahHd  = 'm'
                                                        WHERE
                                                            IdSpkUpahHd  = '".$IdSpkUpahHd."' AND
                                                            StatusSpkUpahHd  = 'a' AND
                                                            IdProject  = '".$IdProjectDefault."' AND
                                                            KdMsCoaProjectHd  = '4' 
                                                        ");
                        if($q2){
                            echo"<script>window.alert ('SPK No $IdSpkUpahHd berhasil di submit '); document.location.href='../../../../../../../media?page=c252&$a';</script>";

                        }
                        else {
                            echo"<script>window.alert ('transaksi gagal. Silahkan refresh dan ulangi kembali');</script>";
                        }

                    }
                    else {
                        $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                                tr_spk_upah_tc
                                                            where
                                                                IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                StatusSpkUpahTc = 'a'
                                                        ");
    
                        echo"<script>window.alert ('submit gagal, Silahkan ulangi kembali'); window.history.go(-1)</script>";
                    }
                }
                else{
                    echo"<script>window.alert ('Minimal pilih 1 term&Condition !'); window.history.go(-1)</script>";
                }
            }
            else{
                echo"<script>window.alert ('Spk ini belum dapat di submit karena belum ada detail pekerjaan !'); window.history.go(-1)</script>";
            }
        }
        else {
            echo"<script>window.alert ('Status SPK sudah berubah, anda akan diarahkan ke halaman SPK upah list'); document.location.href='../../../../../../../../media?page=c200&TabWindow=4';</script>";
        }



    }

    //unsubmit
    else if(isset($_POST['BtnUnSubmitSpk'])){
        //upadte tr_spk_upah_hd m --> a
        $q6 = mysqli_query($koneksi,"UPDATE 
                                            tr_spk_upah_hd
                                        SET
                                            StatusSpkUpahHd = 'a',
                                            lastUpdateBy = '".$UserId."',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                            IdProject = '".$IdProjectDefault."' AND
                                            StatusSpkUpahHd = 'm'
                                    ");
        if($q6){
            echo"<script>window.alert ('SPK No $IdSpkUpahHd berhasil di buka kembali '); document.location.href='../../../../../../../media?page=c252&$a';</script>";
        }
        else {
            echo"<script>window.alert ('UnSubmit gagal'); window.history.go(-1)</script>"; 
        }
    }

    //request tax review
    else if(isset($_POST['BtnReqTax'])){
        //mengirim task ke tax
        $qSendTask = mysqli_query($koneksi,"INSERT INTO
                                                tr_task_hd           
                                                (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                VALUES
                                                ('".$MyIdDivision."', '".$IdDivTujuanFinance."', '".$IdProjectDefault."', '".$TypeTransaksi."', '".$IdSpkUpahHd."', 'Please review the taxes', 'a', '".$MyIdJabatan."','".$IdJabatanTujuanAll."','".$UserId."', now())
                                            ");

        if($qSendTask){
            //upodate tr_spk_upah_hd m --> n
            $q7 = mysqli_query($koneksi,"UPDATE 
                                            tr_spk_upah_hd
                                        SET
                                            StatusSpkUpahHd = 'n',
                                            lastUpdateBy = '".$UserId."',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                            IdProject = '".$IdProjectDefault."' AND
                                            StatusSpkUpahHd = 'm'
                                    ");
            if($q7){
                if($TelegramNotif == 'y'){
                    //mengirim notif ke telegram
                    $Pesan = '🤖 [#'.$IdProjectDefault.'-'.$NmProjectDefault.'] Ada permintaan review Tax atas SPK no ['.$IdSpkUpahHd.'].';

                    $data = [
                    'chat_id' => $chat_id_Vuk,
                    'text' => $Pesan,
                    ];
                    $responseTele = file_get_contents("https://api.telegram.org/bot$apiToken_Vuk/sendMessage?" . http_build_query($data));
                }

                echo"<script>window.alert ('Request tax review untuk SPK No $IdSpkUpahHd berhasil dibuat, Silahkan pantau progress request ini melalu jendela task'); document.location.href='../../../../../../../media?page=c252&$a';</script>";
            }
            else {
                echo"<script>window.alert ('Request tax review gagal, silahkan ulangi kembali 2'); window.history.go(-1)</script>"; 
            }
        }
        else {
            echo"<script>window.alert ('Request tax review gagal, silahkan ulangi kembali'); window.history.go(-1)</script>"; 
        }
    }


    


    
?>