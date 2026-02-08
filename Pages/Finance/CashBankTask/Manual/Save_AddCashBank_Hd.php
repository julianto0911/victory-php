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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $IdProject_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd'])); 
    $IdLawanTransaksi_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTransaksi_FormAdd'])); 
    $KeluarMasuk_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KeluarMasuk_FormAdd'])); 
    $TglCashBank_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglCashBank_FormAdd']))); 
    $TypeCashBank_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TypeCashBank_FormAdd'])); 
    $IdMasukDana_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdMasukDana_FormAdd'])); 
    $KetHd_FormAdd = ucwords(mysqli_real_escape_string($koneksi, trim($_POST['KetHd_FormAdd']))); 


    
    //untuk click disini
    $a = ('detail_1='.$IdMasukDana_FormAdd.'&detail_2='.$TypeCashBank_FormAdd);
    $Klik = "<a href='media?page=d121&$a' class='text-info'>Click disini</a>";

    if($IdProject_FormAdd != 'null' AND $IdLawanTransaksi_FormAdd != 'null' AND $KeluarMasuk_FormAdd != 'null' AND $TglCashBank_FormAdd != '--' AND $TypeCashBank_FormAdd != 'undefined' AND $IdMasukDana_FormAdd != 'undefined' AND $TypeCashBank_FormAdd != 'null' AND $IdMasukDana_FormAdd != 'null'){
        //create auto numbner document
            $tgl = date('Y');
            $query = mysqli_query($koneksi, "SELECT MAX(IdTrCashBankHd) as maxid FROM  tr_cashbank_hd WHERE IdTrCashBankHd LIKE 'VUK/TCB/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -5);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdTrCashBankHd = "VUK/TCB/".$tgl."/".sprintf("%05s", $new_urut);

        //insert tr_cashbank_hd
            $q1 = mysqli_query($koneksi,"INSERT INTO 
                                            tr_cashbank_hd
                                            (IdTrCashBankHd, TglCashBank, TypeCashBank, IdMasukDana, KeluarMasuk, StatusCashBank, KetHd, IdProject, IdLawanTransaksi, TypeTransaksi, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('".$IdTrCashBankHd."','".$TglCashBank_FormAdd."','".$TypeCashBank_FormAdd."','".$IdMasukDana_FormAdd."','".$KeluarMasuk_FormAdd."','m','".$KetHd_FormAdd."','".$IdProject_FormAdd."','".$IdLawanTransaksi_FormAdd."','MCB','".$UserId."',now())
                                        ");
            if($q1){
                ob_start();
                include "../View_CashBank.php";
                $html = ob_get_contents();
                ob_end_clean();
        
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$IdTrCashBankHd.' berhasil disimpan, silahkan '.$Klik.' untuk mengisi detail cashbank ini.',
                    'html' => $html
                );
            }
            else {
                $gagal_q1 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_cashbank_hd
                                                    WHERE
                                                        IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                        TglCashBank = '".$TglCashBank_FormAdd."' AND
                                                        TypeCashBank = '".$TypeCashBank_FormAdd."' AND
                                                        IdMasukDana = '".$IdMasukDana_FormAdd."' AND
                                                        KeluarMasuk = '".$KeluarMasuk_FormAdd."' AND
                                                        StatusCashBank = 'm' AND
                                                        IdProject = '".$IdProject_FormAdd."' AND
                                                        TypeTransaksi = '".$TypeCashBank_FormAdd."' AND
                                                        LastUpdateBy = '".$UserId."' AND
                                                        IdLawanTransaksi = '".$IdLawanTransaksi_FormAdd."'
                                                ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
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