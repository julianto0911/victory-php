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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd'])); 
    $TabWindow = 1;

    //konten
    $TglAwalProgress_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglAwalProgress_FormAdd']))); 
    $TglAkhirProgress_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglAkhirProgress_FormAdd']))); 
    $KetPengajuanHd_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KetPengajuanHd_FormAdd'])); 
    $IdSchDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSchDt_FormAdd'])); 

    //CEK PENGAJUAN YANG BELUM SELESAI
        $q3 = mysqli_query($koneksi,"SELECT
                                        IdTrPengajuanHd
                                    FROM
                                        tr_project_progress_pengajuan_hd
                                    WHERE
                                        IdProject = '".$IdProjectDefault."' AND
                                        StatusPengajuanHd in ('a','b');

                                    ");
        $ada_q3 = mysqli_num_rows($q3);

        if($ada_q3 == 0){
            if($IdProjectDefault != '' AND $TglAwalProgress_FormAdd != '--' AND $TglAkhirProgress_FormAdd != '--'){
                if($TglAwalProgress_FormAdd <= $TglAkhirProgress_FormAdd){
                    //mengecek tanggal periode
                    $q1 = mysqli_query($koneksi,"SELECT 
                                                        MAX(TglAkhirPengajuanHd) AS TglTerakhirOpname
                                                    FROM
                                                        tr_project_progress_pengajuan_hd
                                                    WHERE
                                                        IdProject = '".$IdProjectDefault."'
                                                    ");
                    $data_q1 = mysqli_fetch_array($q1);
                    $TglTerakhirOpname = $data_q1['TglTerakhirOpname'];

                    if($TglTerakhirOpname != ''){
                        $TglAwalPeriodeBaru = date('Y-m-d', strtotime("1 days", strtotime($TglTerakhirOpname)));
                    }
                    else{
                        $TglAwalPeriodeBaru = $TglAwalProgress_FormAdd;
                    }

                    if($TglAwalProgress_FormAdd == $TglAwalPeriodeBaru){
                        //membuat nomor otomatis
                            $tgl = date('Y');
                            $query = mysqli_query($koneksi, "SELECT MAX(IdTrPengajuanHd) as maxid FROM  tr_project_progress_pengajuan_hd WHERE IdTrPengajuanHd LIKE 'VUK/WID/$tgl/%'");
                            $result = mysqli_fetch_array($query);
                            $maxid = $result['maxid'];
                            $no_urut = substr($maxid, -5);
                            if ($no_urut == "") {
                                $new_urut = 1;
                            } else {
                                $new_urut = $no_urut + 1;
                            }
                            $IdTrPengajuanHd  = "VUK/WID/" . $tgl . "/" . sprintf("%05s", $new_urut);

                            //insert data tr_project_progress_pengajuan_hd
                            $q2 = mysqli_query($koneksi,"INSERT INTO
                                                            tr_project_progress_pengajuan_hd
                                                            (IdTrPengajuanHd, TglPengajuanHd, IdProject, TglAwalPengajuanHd, TglAkhirPengajuanHd, IdSchDt, KetPengajuanHd, StatusPengajuanHd, LastUpdateBy, LastUpdateDate)
                                                            VALUES
                                                            ('".$IdTrPengajuanHd."','".date('Y-m-d')."','".$IdProjectDefault."','".$TglAwalPeriodeBaru."','".$TglAkhirProgress_FormAdd."','".$IdSchDt_FormAdd."','".$KetPengajuanHd_FormAdd."','a','".$UserId."',now())       
                                                        ");
                            if($q2){
                                ob_start();
                                include "View_WorkPerProject.php";
                                $html = ob_get_contents();
                                ob_end_clean();
                                                                        
                                $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                Pengajuan Progress claim No '.$IdTrPengajuanHd.' untuk periode pekerjaan tgl '.datetoindo($TglAwalPeriodeBaru).' s/d '.datetoindo($TglAkhirProgress_FormAdd).' berhasil dibuat.',
                                    'html' => $html
                                );
                            }
                            else {
                                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                        tr_project_progress_pengajuan_hd
                                                                    WHERE
                                                                        IdTrPengajuanHd = '".$IdTrPengajuanHd."' AND
                                                                        IdProject = '".$IdProjectDefault."' AND
                                                                        TglAwalPengajuanHd = '".$TglAwalPeriodeBaru."' AND
                                                                        TglAkhirPengajuanHd = '".$TglAkhirProgress_FormAdd."' AND
                                                                        StatusPengajuanHd = 'a' AND
                                                                        LastUpdateBy = '".$UserId."' AND
                                                                        IdSchDt  = '".$IdSchDt_FormAdd."'
                                                                    "); 
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                );                                  
                            }
                    }
                    else {
                        //periode tidak sesuai
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Periode akhir progress tercatat tanggal '.datetoindo($TglTerakhirOpname).'. Silahkan pilih periode mulai untuk opname ini tgl '.datetoindo($TglAwalPeriodeBaru).' !',
                            );
                    }
                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tanggal awal pekerjaan tidak boleh lebih besar dari tanggal Akhir !',
                    );
                }
                    
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pengajuan claim untuk project ini tidak dapat dilakukan karena masih ada pengajuan yang belum selesai !',
            );
        }

    echo json_encode($response);

?>
