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
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_Komparasi_AddVendorForm'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_Komparasi_Komparasi_AddVendorForm'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_AddVendorForm'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_AddVendorForm'])); 

    $IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier'])); 
    $KetSubkonKompHd = mysqli_real_escape_string($koneksi, trim($_POST['KetSubkonKompHd'])); 

    //defaul hanya untuk add harga satuan komparasi
    $StatusSubkonHd = 's';

    if($IdSupplier != 'null' AND $IdProjectDefault != 'null' AND $IdDraftHd != 'null'){
        //cek status tr_spk_subkon_hd == s
        $q5 = mysqli_query($koneksi,"SELECT
                                        StatusSubkonHd
                                    FROM
                                        tr_spk_subkon_hd
                                    WHERE
                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                        IdProject = '".$IdProjectDefault."' AND
                                        KdMsCoaProjectHd = '3'
                                    ");
        $data_q5 = mysqli_fetch_assoc($q5);
        $StatusSubkonHd = $data_q5['StatusSubkonHd'];

        if($StatusSubkonHd == 's'){
        
            //cek double vendor
            $q1 = mysqli_query($koneksi,"SELECT
                                            IdSubkonKompHd,
                                            IdWarna
                                        FROM
                                            tr_subkon_komp_hd
                                        WHERE
                                            IdSpkSubkonHd = '".$IdDraftHd."' AND
                                            IdSupplier = '".$IdSupplier."'    
                                        ");
            $ada_q1 = mysqli_num_rows($q1);

            if($ada_q1 <=0){

                //random warna
                $IdWarna_dba = array("text-warning","text-lime","text-maroon","text-white","text-info","text-teal","text-orange");
                $IdWarna = $IdWarna_dba[array_rand($IdWarna_dba, 1)];

                //create auto numbner document
                $tgl = date('Y');
                $query = mysqli_query($koneksi, "SELECT MAX(IdSubkonKompHd) as maxid FROM  tr_subkon_komp_hd WHERE IdSubkonKompHd LIKE 'VUK/DSK/$tgl/%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -5);
                if ($no_urut == "") {
                    $new_urut = 1;
                } else {
                    $new_urut = $no_urut + 1;
                }
                $IdSubkonKompHd = "VUK/DSK/" . $tgl . "/" . sprintf("%05s", $new_urut);


                //insert hd data
                $q2 = mysqli_query($koneksi,"INSERT INTO
                                                tr_subkon_komp_hd
                                                (IdSubkonKompHd, TglSubkonKompHd, IdSpkSubkonHd, IdSupplier, KetSubkonKompHd, StatusSubkonKompHd, LatUpdateBy, LastUpdateDate, IdWarna)
                                                VALUES
                                                ('".$IdSubkonKompHd."', '".date('Y-m-d')."','".$IdDraftHd."','".$IdSupplier."','".$KetSubkonKompHd."','a','".$UserId."',now(),'".$IdWarna."')
                                            ");

                if($q2){
                    //mengambil data untuk IdDraftDt
                    $q3 = mysqli_query($koneksi,"SELECT 
                                                        IdSpkSubkonDt,
                                                        VolLap
                                                    FROM
                                                        tr_spk_subkon_dt
                                                    WHERE
                                                        IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                        StatusSubkonDt = 'm'
                                                ");

                    $JumlahDataQ3 = mysqli_num_rows($q3);
                    $JumlahDataBerhasilQ4 = 0;

                    while($data_q3 = mysqli_fetch_array($q3)){
                        $IdDraftDt = $data_q3['IdSpkSubkonDt'];
                        $VolumeDraftDt = $data_q3['VolLap'];


                        //insert ke database tr_subkon_komp_dt
                        $q4 = mysqli_query($koneksi,"INSERT INTO tr_subkon_komp_dt
                                                            (IdSubkonKompHd, IdSpkSubkonDt, VolSubkonKompDt, StatusSubkonKompDt, LastUpdateBy, LastUpdateDate, IdSpkSubkonHd)
                                                            VALUES
                                                            ('".$IdSubkonKompHd."','".$IdDraftDt."','".$VolumeDraftDt."','a','".$UserId."',now(),'".$IdDraftHd."')
                                                    ");
                        
                        if($q4){
                            $JumlahDataBerhasilQ4++;
                        }
                        else{
                            $JumlahDataBerhasilQ4--;
                        }
                        
                        
                    }
                    
                    //echo '$JumlahDataBerhasilQ4 = '.$JumlahDataBerhasilQ4.'<br>';
                    //echo '$JumlahDataQ3 = '.$JumlahDataQ3.'<br>';
                    
                    if($JumlahDataBerhasilQ4 == $JumlahDataQ3){
                        ob_start();
                        include "index.php";
                        $html = ob_get_contents();
                        ob_end_clean();
                
                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                        Penambahan vendor untuk komparasi SPK Subkon Berhasil',
                            'html' => $html
                        );
                    }
                    else {
                        //gagal Q4
                        $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                tr_subkon_komp_dt
                                                            WHERE
                                                                IdSubkonKompHd = '".$IdSubkonKompHd."' AND
                                                                StatusSubkonKompDt = 'a' AND
                                                                LastUpdateBy = '".$UserId."'
                                                        ");

                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_subkon_komp_hd
                                                        WHERE
                                                            IdSubkonKompHd = '".$IdSubkonKompHd."' AND
                                                            TglSubkonKompHd = '".date('Y-m-d')."' AND
                                                            IdDraftHd = '".$IdDraftHd."' AND
                                                            IdSupplier = '".$IdSupplier."' AND
                                                            KetSubkonKompHd = '".$KetSubkonKompHd."' AND
                                                            StatusSubkonKompHd = 'a' AND
                                                            LatUpdateBy = '".$UserId."' AND
                                                            IdWarna = '".$IdWarna."'            
                                                        ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Vendor gagal diinput, Silahkan ulangi kembali 1 !',
                        );  

                    }
                }
                else {
                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_subkon_komp_hd
                                                        WHERE
                                                            IdSubkonKompHd = '".$IdSubkonKompHd."' AND
                                                            TglSubkonKompHd = '".date('Y-m-d')."' AND
                                                            IdDraftHd = '".$IdDraftHd."' AND
                                                            IdSupplier = '".$IdSupplier."' AND
                                                            KetSubkonKompHd = '".$KetSubkonKompHd."' AND
                                                            StatusSubkonKompHd = 'a' AND
                                                            LatUpdateBy = '".$UserId."' AND
                                                            IdWarna = '".$IdWarna."'            
                                                        ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Vendor gagal diinput, Silahkan ulangi kembali !',
                    );                                  
                }
            }
            else{
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Vendor ini sudah ada didalam komparasi Draft SPK ini !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Add New Vendor gagal, silahkan refresh browser anda !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
        );
    }

    echo json_encode($response);


?>