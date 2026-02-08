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
    
    date_default_timezone_set('Asia/Jakarta');
    

    $NmBarang = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmBarang'])))); 
    $IdMsMerek = mysqli_real_escape_string($koneksi, trim($_POST['IdMsMerek']));
    $KdMsCoaProjectDt = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt']));
    $KetMsBarang = ucfirst(mysqli_real_escape_string($koneksi, trim($_POST['KetMsBarang'])));
    $IdMsItemSat = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat']));

    if($NmBarang != '' AND $IdMsMerek != 'null' AND $KdMsCoaProjectDt !='null' AND $IdMsItemSat !='null'){
        //mencari data double
        $q1 = mysqli_query($koneksi,"SELECT IdBarang FROM  ms_inventory_barang WHERE NmBarang = '".$NmBarang."' AND IdMsItemSat = '".$IdMsMerek."' AND KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND IdMsItemSat = '".$IdMsItemSat."'");
        $ada_q1 = mysqli_fetch_array($q1);

        if($ada_q1 <=0){
            //create auto number kode barnang
            if($IdMsMerek <=9){
                $IdMsMerek_Code = '000'.$IdMsMerek;
            }
            else if($IdMsMerek <=99){
                $IdMsMerek_Code = '00'.$IdMsMerek;
            }
            else if($IdMsMerek <=999){
                $IdMsMerek_Code = '0'.$IdMsMerek;
            }
            else {
                $IdMsMerek_Code = $IdMsMerek;
            }

            $query = mysqli_query($koneksi, "SELECT MAX(IdBarang) as maxid FROM  ms_inventory_barang WHERE IdBarang LIKE '$IdMsMerek_Code-%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -5);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdBarang = $IdMsMerek_Code . "-" . sprintf("%05s", $new_urut);

            //save barang
            $q2= mysqli_query($koneksi,"INSERT INTO
                                            ms_inventory_barang
                                            (IdBarang, NmBarang, IdMsMerek, IdMsItemSat, KdMsCoaProjectDt, StatusBarang, KetBarang, LastUpdateBy)
                                            VALUES
                                            ('".$IdBarang."','".$NmBarang."','".$IdMsMerek."','".$IdMsItemSat."','".$KdMsCoaProjectDt."','y','".$KetMsBarang."','".$UserId."')
                                        ");

            if($q2){
                $NewIdBarang = $IdBarang;
                $NewNmBarang = $NmBarang;

                ob_start();
                include "View_Barang.php";
                $html = ob_get_contents();
                ob_end_clean();
    
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$NewIdBarang.' - '.$NewNmBarang.' berhasil dibuat ',
                    'html' => $html
                );
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM ms_inventory_barang
                                                        WHERE
                                                            IdBarang = '".$IdBarang."' AND
                                                            NmBarang = '".$NmBarang."' AND
                                                            IdMsItemSat = '".$IdMsItemSat."' AND
                                                            KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                            StatusBarang = 'y' AND
                                                            KetBarang = '".$KetMsBarang."' AND
                                                            LastUpdateBy = '".$UserId."'
                                                ");
                
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (07.01)',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data yang sama sudah ada didatabase, Silahkan cek kembali',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
        );
    }

    echo json_encode($response);
?>