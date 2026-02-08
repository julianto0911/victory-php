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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_Komparasi_ChooseVendorForm'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_Komparasi_ChooseVendorForm'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_ChooseVendorForm'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_ChooseVendorForm']));

    //defaul status
    $StatusSubkonHd = 't';

    $NmSupplier_ChooseVendorForm = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_ChooseVendorForm'])); 
    $IdSukonKompHd_ChooseVendorForm = mysqli_real_escape_string($koneksi, trim($_POST['IdSukonKompHd_ChooseVendorForm'])); 
    $IdSupplier_ChooseVendorForm = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_ChooseVendorForm'])); 

    //tele
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_ChooseVendorForm'])); 
    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_ChooseVendorForm'])); 


    if($IdProjectDefault != '' AND $IdDraftHd != '' AND $NmSupplier_ChooseVendorForm != '' AND $IdSukonKompHd_ChooseVendorForm != '' AND $IdSupplier_ChooseVendorForm != ''){
        //cek status StatusDraftHd == d
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusSubkonHd
                                    FROM
                                        tr_spk_subkon_hd
                                    WHERE
                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                        IdProject = '".$IdProjectDefault."' AND
                                        KdMsCoaProjectHd = '3'
                                    ");

        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusDraftHd = $data_q1['StatusSubkonHd'];

        if($StatusDraftHd =='t'){
            //cek dulu isi tr_subkon_komp_dt > 0
            $q4 = mysqli_query($koneksi,"SELECT
                                            IdSubkonKompDt
                                        FROM
                                            tr_subkon_komp_dt
                                        WHERE
                                            IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' AND
                                            StatusSubkonKompDt = 'a' AND
                                            HargaSubkonKompDt <=0 AND
                                            IdSpkSubkonHd = '".$IdDraftHd."'
                                            OR
                                            IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' AND
                                            StatusSubkonKompDt = 'a' AND
                                            HargaSubkonKompDt is null AND
                                            IdSpkSubkonHd = '".$IdDraftHd."'
                                        ");

            $ada_q4 = mysqli_num_rows($q4);

            if($ada_q4 <=0){
                //tr_subkon_komp_hd cek cuma boleh 1 yang status b
                    $q2 = mysqli_query($koneksi,"SELECT
                                                    IdSubkonKompHd
                                                FROM
                                                    tr_subkon_komp_hd
                                                WHERE
                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                    StatusSubkonKompHd = 'b'
                                                ");
                    $ada_q2 = mysqli_fetch_assoc($q2);

                    if($ada_q2 < 1){
                        //hanya pay term yang sudah 100% yang bisa dipilih tr_subkon_pay_term
                        $q4 = mysqli_query($koneksi,"SELECT
                                                        MAX(PersenPay) AS LastPersen
                                                    FROM
                                                        tr_subkon_pay_term
                                                    WHERE
                                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                        IdSupplier = '".$IdSupplier_ChooseVendorForm."' AND
                                                        IdSubkonKompHd = '".$IdSukonKompHd_ChooseVendorForm."' 
                                                ");
                        $data_q4 = mysqli_fetch_assoc($q4);
                        $LastPersen = $data_q4['LastPersen'];

                        if($LastPersen == 100){
                            $q3 = mysqli_query($koneksi,"UPDATE
                                                            tr_subkon_komp_hd
                                                        SET
                                                            StatusSubkonKompHd = 'b'
                                                        WHERE
                                                            StatusSubkonKompHd = 'a' AND
                                                            IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                            IdSupplier = '".$IdSupplier_ChooseVendorForm."' AND
                                                            IdSubkonKompHd  = '".$IdSukonKompHd_ChooseVendorForm."' 
                                                        ");
                                if($q3){
                                    ob_start();
                                    include "../KomparasiHarga/index.php";
                                    $html = ob_get_contents();
                                    ob_end_clean();
                            
                                    $response = array(
                                        'status' => 'sukses',
                                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                    Pemilihan vendor berhasil, Silahkan klik tombol respon untuk langkah selanjutnya.',
                                        'html' => $html
                                    );
                                }
                                else {
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pemilihan vendor gagal, Silahkan ulangi kembali!',
                                    );
                                }
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda tidak bisa memilih vendor ini karena belum meiliki payment term. Silahkan reject dan beri pesan untuk melengkapi data! ',
                            );
                        }

                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pemilihan vendor hanya boleh satu !',
                        );
                    }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Harga komparasi masih ada yang kosong, Silahkan reject permintaan ini di tombol respond!',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah, Silahkan refresh browser dan ulangi kembali !',
            );
        }   
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }

    echo json_encode($response);

?>