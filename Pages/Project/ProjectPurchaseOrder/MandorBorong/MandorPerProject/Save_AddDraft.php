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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultForm_1']));

    //content
    $TglPasang = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglPasang'])));
    $IdMandor = mysqli_real_escape_string($koneksi, trim($_POST['IdMandor'])); 
    $NmPekerjaanHd = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaanHd'])))); 
    $IdJenisPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdJenisPekerjaan'])); 
    $TglMulai = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMulai']))); 
    $TglSelesai = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSelesai']))); 

    $Retensi = mysqli_real_escape_string($koneksi, trim($_POST['Retensi']));
    $JumlahPekerja = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPekerja']));

    $IdKetentuan = mysqli_real_escape_string($koneksi, trim($_POST['IdKetentuan']));

    $KetSpkUpahHd = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['KetSpkUpahHd'])))); 

    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindow']));

    if($KdMsCoaProjectHd != '--'  AND $TglPasang != '--'  AND $IdMandor !='undefined' AND $IdMandor !='null' AND $NmPekerjaanHd != '' AND $TglMulai != '--' AND $TglSelesai != '--' AND $Retensi != '' AND $IdProjectDefault != '' AND $JumlahPekerja != '' AND $IdJenisPekerjaan != '' AND $IdKetentuan != 'null'){
        //cek double
        $q1 = mysqli_query($koneksi,"SELECT
                                        IdSpkUpahHd
                                    FROM
                                        tr_spk_upah_hd
                                    WHERE
                                        NmPekerjaan = '".$NmPekerjaanHd."' AND
                                        IdMandor = '".$IdMandor."' AND
                                        TglMulai = '".$TglMulai."' AND
                                        TglSelesai = '".$TglSelesai."' AND
                                        StatusSpkUpahHd != 'z' AND
                                        IdProject = '".$IdProjectDefault."' AND
                                        KdMsCoaProjectHd = 4
                                    ");

        $ada_q1 = mysqli_fetch_row($q1);

        if($ada_q1 <= 0){
            //create auto numbner document
            $SetNoDoc = 'SPU';
            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdSpkUpahHd) as maxid FROM  tr_spk_upah_hd WHERE IdSpkUpahHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdSpkUpahHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

            //Insert
            $q2 = mysqli_query($koneksi,"INSERT INTO
                                            tr_spk_upah_hd
                                            (IdSpkUpahHd, TglCreateSpkUpahHd, IdJenisPekerjaan, NmPekerjaan, IdMandor, Retensi, JumlahPekerja, TglMulai, TglSelesai, RevisiKe, SpkUtama, StatusSpkUpahHd, IdProject, KdMsCoaProjectHd, KetSpkUpahHd, lastUpdateBy, LastUpdateDate, IdKetentuan)
                                            VALUES
                                            ('".$IdSpkUpahHd."','".date('Y-m-d')."','".$IdJenisPekerjaan."','".$NmPekerjaanHd."','".$IdMandor."','".$Retensi."','".$JumlahPekerja."','".$TglMulai."','".$TglSelesai."',0,'SpkUtama','a','".$IdProjectDefault."','4','".$KetSpkUpahHd."','".$UserId."',now(),'".$IdKetentuan."')
                                        ");
            if($q2){
                $LinkDetail = ('detail_1='.$IdProjectDefault.'&detail_2='.$IdSpkUpahHd.'&detail_3=1&detail_4=Qs&detail_5=0');

                ob_start();
                include "View_MandorBorong.php";
                $html = ob_get_contents();
                ob_end_clean();
    
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                Draft SPK No '.$IdSpkUpahHd.' berhasil dibuat <a href="media?page=c252&'.$LinkDetail.'" class="text-warning">Klik disini</a> untuk menambahkan detail pekerjaan atau klik icon pada tab surat perintah kerja dengan status New',
                    'html' => $html
                );
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM tr_spk_upah_hd
                                                        WHERE
                                                            IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                            TglCreateSpkUpahHd = '".date('Y-m-d')."' AND
                                                            NmPekerjaan = '".$NmPekerjaanHd."' AND
                                                            IdMandor = '".$IdMandor."' AND
                                                            TglMulai = '".$TglMulai."' AND
                                                            TglSelesai = '".$TglSelesai."' AND
                                                            StatusSpkUpahHd = 'a' AND
                                                            lastUpdateBy = '".$UserId."',
                                                            Retensi = '".$Retensi."',
                                                            KetSpkUpahHd = '".$KetSpkUpahHd."' AND
                                                            IdProject = '".$IdProjectDefault."' AND
                                                            KdMsCoaProjectHd = 4
                                                ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali',
                );
            }

        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> SPK yang sama sudah pernah di input, Silahkan cek kembali',
            );
        }

    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Isi semua data yang diperlukan',
        );
    }

    echo json_encode($response); 

?>