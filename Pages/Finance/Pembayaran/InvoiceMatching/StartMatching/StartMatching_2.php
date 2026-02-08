<?php
    //session_start();
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdMenu = $_SESSION['IdMenu'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    //include('Connection/DbaConnection.php');
    //include('Library/inc.session.php');
    //include('Function/DateToIndo.php');
    include('Function/TglMysql_Vuk.php');
    //include('Function/Enkripsi/function.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    


    if(isset($_POST['bttn_StartMatcing1'])){
        //header info
        $InvNo = mysqli_real_escape_string($koneksi, trim($_POST['InvNo'])); 
        $DueDateInv = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['DueDateInv']))); 
        $InvDate  = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDate']))); 
        $FotoInvoice1 = $_FILES['FotoInvoice1']['name'];
        $FotoInvoice2 = $_FILES['FotoInvoice2']['name'];

        $IdPoHd_inv = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_inv'])); 
        $Ppn_inv  = mysqli_real_escape_string($koneksi, trim($_POST['Ppn_inv'])); 
        $IdProject_inv  = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_inv'])); 
 
        //detail info
        $JumlahBarang_inv = mysqli_real_escape_string($koneksi, trim($_POST['JumlahBarang_inv'])); 

        //untuk foto
            //membuat folder untuk file upload foto barang
            if((file_exists("UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject_inv"))&&(is_dir("UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject_inv"))) {
                //folder sudah ada
                $BuatFolder = true;
            }
            else {
                $BuatFolder=mkdir("UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject_inv",0777,true);
            }
            $pathTujuan_fotoInv = "UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject_inv/";

        //membuat nomor otomatis
        $tgl = date('Y');
        $query = mysqli_query($koneksi, "SELECT MAX(IdInvMatchHd) as maxid FROM  tr_inv_match_hd WHERE StatusInvMatchHd = 'b' AND IdInvMatchHd LIKE 'VUK/INM/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -5);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdInvMatchHd = "VUK/INM/" . $tgl . "/" . sprintf("%05s", $new_urut);

        //hapus dulu foto jika refresh
            $q_deleteFoto = mysqli_query($koneksi,"SELECT
                                                        FotoInv1,
                                                        FotoInv2
                                                    FROM
                                                        tr_inv_match_hd
                                                    WHERE
                                                        IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                        Ppn = '".$Ppn_inv."' AND
                                                        StatusInvMatchHd = 'a' AND
                                                        LastUpdateBy = '".$UserId."' AND
                                                        IdPoHd = '".$IdPoHd_inv."'
                                                    ");
            while($data_q_deleteFoto = mysqli_fetch_array($q_deleteFoto)){
                $FotoInv1 = $data_q_deleteFoto['FotoInv1'];
                $FotoInv2 = $data_q_deleteFoto['FotoInv2'];

                //hapus foto 1
                $file_FotoInvoice11 = $pathTujuan_fotoInv.$FotoInv1;
                unlink($file_FotoInvoice11);

                //hapus foto 2
                $file_FotoInvoice22 = $pathTujuan_fotoInv.$FotoInv2;
                unlink($file_FotoInvoice22);
            }


        //jika refresh hapus dulu yang berstatus a
            $DeleteRefresh_hd = mysqli_query($koneksi,"DELETE FROM
                                                            tr_inv_match_hd
                                                        WHERE
                                                            StatusInvMatchHd = 'a' AND
                                                            LastUpdateBy = '".$UserId."'
                                                    ");
            $DeleteRefresh_dt = mysqli_query($koneksi,"DELETE FROM
                                                            tr_inv_match_dt
                                                        WHERE
                                                            StatusInvMatchDt = 'a' AND
                                                            InputBy = '".$UserId."'
                                                    ");

        
            


    
        //insert data to tr_inv_match_hd
        $q1 = mysqli_query($koneksi,"INSERT INTO
                                        tr_inv_match_hd
                                        (IdInvMatchHd, TglInvMatchHd, DueDateInvMatchHd, Ppn, InvoiceNo, InvDate, IdPoHd, StatusInvMatchHd, LastUpdateBy, LastUpdateDate)
                                        VALUES
                                        ('".$IdInvMatchHd."','".date('Y-m-d')."','".$DueDateInv."','".$Ppn_inv."','".$InvNo."','".$InvDate."','".$IdPoHd_inv."','a','".$UserId."',now()) 
                                    ");
        
        if($q1){
            //insert table 
            $JumlahBerhasilQ2 = 1;
            $GrandTotal_Inv = 0;
            for($i=1; $i<$JumlahBarang_inv; $i++){
                $IdBarang_inv = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_inv-'.$i])); 
                $QtyInv = mysqli_real_escape_string($koneksi, trim($_POST['QtyInv-'.$i])); 
                $HargaInv = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuanInv-'.$i])); 
                $SubTotalInv = mysqli_real_escape_string($koneksi, trim($_POST['SubTotalInv-'.$i])); 

                $QtyReq = mysqli_real_escape_string($koneksi, trim($_POST['QtyReq-'.$i])); 
                $QtyPo = mysqli_real_escape_string($koneksi, trim($_POST['QtyPo-'.$i])); 
                $QtyGr = mysqli_real_escape_string($koneksi, trim($_POST['QtyGr-'.$i])); 
                $HargaPo = mysqli_real_escape_string($koneksi, trim($_POST['HargaPo-'.$i])); 

                $GrandTotal_Inv = $GrandTotal_Inv + $SubTotalInv;

            
                //insert 
                $q2 = mysqli_query($koneksi,"INSERT INTO
                                                tr_inv_match_dt
                                                (IdInvMatchHd, IdBarang, QtyReq, QtyPo, QtyGr, QtyInv, HargaPo, HargaInv, StatusInvMatchDt, InputBy, InputDate)
                                                VALUES
                                                ('".$IdInvMatchHd."','".$IdBarang_inv."','".$QtyReq."','".$QtyPo."','".$QtyGr."','".$QtyInv."','".$HargaPo."','".$HargaInv."','a','".$UserId."',now())
                                            ");

                if($q2){
                    $JumlahBerhasilQ2++;
                }
                else{
                    $JumlahBerhasilQ2--;
                }
            }

            if($JumlahBarang_inv == $JumlahBerhasilQ2){
                //upload foto
                $RandomDate_Inv = date('dmYHis');

                //upload pic 1
                $target_Doc_1 = $RandomDate_Inv.'_'.$FotoInvoice1;
                $tmpTujuan_Doc_1 = $_FILES['FotoInvoice1']['tmp_name'];
                move_uploaded_file($tmpTujuan_Doc_1, $pathTujuan_fotoInv.$target_Doc_1);

                //upload pic 2
                if($FotoInv2 !=''){
                    $target_Doc_2 = $RandomDate_Inv.'_'.$FotoInvoice2;
                    $tmpTujuan_Doc_2 = $_FILES['FotoInvoice2']['tmp_name'];
                    move_uploaded_file($tmpTujuan_Doc_2, $pathTujuan_fotoInv.$target_Doc_2);
                }
                else {
                    $target_Doc_2 = NULL;
                }
                


                //update grand total
                $q3 = mysqli_query($koneksi,"UPDATE
                                                    tr_inv_match_hd
                                                SET
                                                    GrandTotal = '".$GrandTotal_Inv."',
                                                    FotoInv1 =  '".$target_Doc_1."',
                                                    FotoInv2 =  '".$target_Doc_2."'
                                                WHERE
                                                    IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                    TglInvMatchHd = '".date('Y-m-d')."' AND
                                                    DueDateInvMatchHd = '".$DueDateInv."' AND
                                                    Ppn = '".$Ppn_inv."' AND
                                                    InvoiceNo = '".$InvNo."' AND
                                                    InvDate = '".$InvDate."' AND
                                                    IdPoHd = '".$IdPoHd_inv."' AND
                                                    StatusInvMatchHd = 'a' AND
                                                    LastUpdateBy = '".$UserId."'
                                                ");

                if($q3){
                        include 'StartMatching_3.php';
                    }
                    else {
                        //gagal q3
                        $gagal_q1 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_inv_match_hd
                                                        WHERE
                                                            IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                            TglInvMatchHd = '".date('Y-m-d')."' AND
                                                            DueDateInvMatchHd = '".$DueDateInv."' AND
                                                            Ppn = '".$Ppn_inv."' AND
                                                            InvoiceNo = '".$InvNo."' AND
                                                            InvDate = '".$InvDate."' AND
                                                            IdPoHd = '".$IdPoHd_inv."' AND
                                                            StatusInvMatchHd = 'a' AND
                                                            LastUpdateBy = '".$UserId."'
                                                ");
                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                tr_inv_match_dt
                                                            WHERE
                                                                IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                                StatusInvMatchDt = 'a' AND
                                                                InputBy = '".$UserId."'      
                                                        ");

                        //hapus foto 1
                            $file_FotoInvoice1 = $pathTujuan_fotoInv.$target_Doc_1;
                            unlink($file_FotoInvoice1);

                            //hapus foto 2
                            $file_FotoInvoice2 = $pathTujuan_fotoInv.$target_Doc_2;
                            unlink($file_FotoInvoice2);                               

                    }
            }
            else {
                //gagal q2
                $gagal_q1 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_inv_match_hd
                                                    WHERE
                                                        IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                        TglInvMatchHd = '".date('Y-m-d')."' AND
                                                        DueDateInvMatchHd = '".$DueDateInv."' AND
                                                        Ppn = '".$Ppn_inv."' AND
                                                        InvoiceNo = '".$InvNo."' AND
                                                        InvDate = '".$InvDate."' AND
                                                        IdPoHd = '".$IdPoHd_inv."' AND
                                                        IdGrHd = '".$IdGrHd_inv."' AND
                                                        StatusInvMatchHd = 'a' AND
                                                        LastUpdateBy = '".$UserId."'
                                            ");
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_inv_match_dt
                                                    WHERE
                                                        IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                        StatusInvMatchDt = 'a' AND
                                                        InputBy = '".$UserId."'      
                                                ");

                //hapus foto 1
                $file_FotoInvoice1 = $pathTujuan_fotoInv.$target_Doc_1;
                unlink($file_FotoInvoice1);

                //hapus foto 2
                $file_FotoInvoice2 = $pathTujuan_fotoInv.$target_Doc_2;
                unlink($file_FotoInvoice2);

            }

        }
        else{
            //gagal q1
            $gagal_q1 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_inv_match_hd
                                                    WHERE
                                                        IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                        TglInvMatchHd = '".date('Y-m-d')."' AND
                                                        DueDateInvMatchHd = '".$DueDateInv."' AND
                                                        Ppn = '".$Ppn_inv."' AND
                                                        InvoiceNo = '".$InvNo."' AND
                                                        InvDate = '".$InvDate."' AND
                                                        IdPoHd = '".$IdPoHd_inv."' AND
                                                        IdGrHd = '".$IdGrHd_inv."' AND
                                                        StatusInvMatchHd = 'a' AND
                                                        LastUpdateBy = '".$UserId."'
                                            ");

            //hapus foto 1
            $file_FotoInvoice1 = $pathTujuan_fotoInv.$target_Doc_1;
            unlink($file_FotoInvoice1);

            //hapus foto 2
            $file_FotoInvoice2 = $pathTujuan_fotoInv.$target_Doc_2;
            unlink($file_FotoInvoice2);

        }
        
        
        








        

    }
?>




