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
    include('../../../../../../../../Function/CompressImage.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormOdApprovalCn'])); 
    $IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd_FormOdApprovalCn'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormOdApprovalCn'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormOdApprovalCn'])); 

    //content
    $IdUpahCnDt_FormPostCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdSubkonCnDt_FormOdApprovalCn']));
    $IdMandorCreditNote_FormPostCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplierCreditNote_FormOdApprovalCn']));
    $NmMandorCreditNote_FormPostCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplierCreditNote_FormOdApprovalCn']));
    $TotalUpahCnDt_FormPostCreditNoteKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalSubkonCnDt_FormOdApprovalCn']));
    $TotalUpahCnDt_FormPostCreditNote = preg_replace('/\D/','',$TotalUpahCnDt_FormPostCreditNoteKotor);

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

    //TASK to finance
    $IdDivTujuanFin = '2'; //Finance
    $IdJabatanTujuanFin = '100'; //all staff
    $TypeTransaksi = 'SP1'; // Opname 3000 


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
                    $KetTaskHd = preg_replace('/\D/','',$KetTaskHdDba);

                    if($KetTaskHd == $TotalUpahCnDt_FormPostCreditNote){
                        //cek status == a
                            $q1 = mysqli_query($koneksi, "SELECT
                                                                StatusSubkonCnDt
                                                            FROM
                                                                tr_subkon_cn_dt
                                                            WHERE
                                                                IdSubkonCnDt  = '" . $IdUpahCnDt_FormPostCreditNote . "' AND
                                                                IdSpkSubkonHd = '" . $IdSpkSubkonHd . "'       
                                                        ");
                            $data_q1 = mysqli_fetch_assoc($q1);
                            $StatusSubkonCnDt = $data_q1['StatusSubkonCnDt'];

                            if($StatusSubkonCnDt == 'd'){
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
                                        //mengirim task ke finance
                                        $q3 = mysqli_query($koneksi,"INSERT INTO
                                                                            tr_task_hd
                                                                            (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                                            VALUES
                                                                            ('".$MyIdDivision."', '".$IdDivTujuanFin."', '".$IdProjectDefault."', '".$TypeTransaksi."', '".$IdSpkSubkonHd."', 'Setujui atau tolak Kasbon Subkon ini (rp. ".number_format($TotalUpahCnDt_FormPostCreditNote).")', 'a', '".$MyIdJabatan."', '".$IdJabatanTujuanFin."', '".$UserId."', now())
                                                                        ");


                                        if($q3){
                                            //update tr_subkon_cn_dt d --> b
                                            $q4 = mysqli_query($koneksi,"UPDATE
                                                                            tr_subkon_cn_dt
                                                                        SET
                                                                            StatusSubkonCnDt = 'b',
                                                                            ApprovaBy = '".$UserId."',
                                                                            ApproveDate = now()
                                                                        WHERE
                                                                            IdSubkonCnDt = '".$IdUpahCnDt_FormPostCreditNote."' AND
                                                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                            StatusSubkonCnDt = 'd'
                                                                        ");
                                            if($q4){
                                                if($TelegramNotif == 'y'){
                                                    $Pesan = '🤖 Pengajuan kasbon atas SPK Subkon No ['.$IdSpkSubkonHd.'] telah diapprove dan dihapus oleh ['.$UserName.']. Saat ini task sudah ada di Finance.';
                
                                                    $data = [
                                                    'chat_id' => $ChatId,
                                                    'text' => $Pesan,
                                                    ];
                                                    $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                                                }
                
                                                ob_start();
                                                include "../View_OpnameSubkon.php";
                                                $html = ob_get_contents();
                                                ob_end_clean();
                    
                                                $response = array(
                                                    'status' => 'sukses',
                                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                                Pengajuan Credit Note untuk SPK Subkon No '.$IdSpkSubkonHd.' Sebesar '.$TotalUpahCnDt_FormPostCreditNoteKotor.' berhasil diapprove. Saat ini task sudah ada di Finance. Notifikasi sudah dikirimkan ke telegram',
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
                                                                                        tr_task_hd
                                                                                    WHERE
                                                                                        IdDiv_Asal = '".$MyIdDivision."' AND
                                                                                        IdDiv_Tujuan = '".$DivTujuanFin."' AND
                                                                                        IdProject = '".$IdProjectDefault."' AND
                                                                                        TypeTransaksi = '".$TypeTransaksi."' AND
                                                                                        NoTransaksi = '".$IdSpkSubkonHd."' AND
                                                                                        KetTaskHd = 'Setujui atau tolak Kasbon Subkon ini (rp. ".number_format($TotalUpahCnDt_FormPostCreditNote).")' AND
                                                                                        StatusTaskHd = 'a' AND
                                                                                        IdJabatan_Asal = '".$MyIdJabatan."' AND
                                                                                        IdJabatan_Tujuan = '".$IdJabatanTujuanFin."' AND
                                                                                        InputBy = '".$UserId."'
                                                                                ");
        
                                                $response = array(
                                                    'status' => 'gagal',
                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q4) !',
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
                                                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q3) !',
                                            ); 
                                        }
                                    }
                                    else {
                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q2) !',
                                        );
                                    }
                            }
                            else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Reject CN gagal karena status CN ini sudah berubah. ',
                                );
                            }
                        }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Task yang anda pilih adalah yang sebesar Rp. '.number_format($KetTaskHd,0,',','.').'. Harap proses dengan jumlah CN yang sesuai. ',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
            );
        }

        echo json_encode($response);

?>