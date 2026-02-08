<?php
    ini_set('session.cookie_lifetime', 0);
    session_start();
    //mengambil session login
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

    include('../../../Connection/DbaConnection.php');
    include('../../../Library/inc.session.php');
    include('../../../Function/DateToIndo.php');
    include('../../../Function/TglMysql_Vuk.php');
    include('../../../Function/Enkripsi/function.php');
    include('../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    if(isset($_POST['Btn_ApproveAll'])){
        $JumlahDataApprove_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataApprove_FormAdd'])); 

        $JumlahDiCheck = 0;
        for($j = 1; $j <= $JumlahDataApprove_FormAdd; $j++){
            $IdTaskHd_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAdd-'.$j])); 

            if($IdTaskHd_FormAdd != ''){
                $JumlahDiCheck++;
            }
        }


        if($JumlahDiCheck  > 0){
            $Berhasil_1 = 0;
            for($i = 1; $i <= $JumlahDataApprove_FormAdd; $i++){
                $IdTaskHd_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAdd-'.$i])); 
                $TypeTransaksi_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TypeTransaksi_FormAdd-'.$i])); 
                $NoTransaksi_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['NoTransaksi_FormAdd-'.$i])); 
                $IdPayment_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormAdd-'.$i])); 
                $IdOpnameHd_FormAdd  = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameHd_FormAdd-'.$i])); 
                $TotalTagihan_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormAdd-'.$i])); 
                $TagihanPpn_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TagihanPpn_FormAdd-'.$i])); 
                
                
        
                if($IdTaskHd_FormAdd != ''){
                    //TAANSAKSI SUBKON
                        if($TypeTransaksi_FormAdd == 'SP1'){
                            $TipePembayaran_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormAdd-'.$i])); 

                            //Updata tr_subkon_payment b --> c
                                $q2 = mysqli_query($koneksi,"UPDATE
                                                                    tr_subkon_payment                                        
                                                                SET
                                                                    StatusSubPay = 'c',
                                                                    ApproveBy = '".$UserId."',
                                                                    ApproveDate = now()
                                                                WHERE
                                                                    IdSpkSubkonHd = '".$NoTransaksi_FormAdd."' AND
                                                                    IdSubkonPayment = '".$IdPayment_FormAdd."' AND
                                                                    StatusSubPay = 'b' AND
                                                                    IdTaskHd = '".$IdTaskHd_FormAdd."'
                                                                ");

                            //merubah tr_finance_invtagihan a --> b
                                if($TipePembayaran_FormAdd == 2){
                                    $q3 = mysqli_query($koneksi,"UPDATE
                                                                    tr_finance_invtagihan
                                                                SET
                                                                    StatusFinInvTag = 'b',
                                                                    ApproveBy = '".$UserId."',
                                                                    ApproveDate = now()                                                            
                                                                WHERE
                                                                    StatusFinInvTag = 'a' AND
                                                                    IdTransaksi = '".$IdOpnameHd_FormAdd."' AND
                                                                    TotalInv = '".$TotalTagihan_FormAdd."'
                                                                ");
                                }
                                else if($TipePembayaran_FormAdd == 1  OR $TipePembayaran_FormAdd == 3 OR $TipePembayaran_FormAdd == 4){
                                    $q3 = mysqli_query($koneksi,"UPDATE
                                                                    tr_finance_invtagihan
                                                                SET
                                                                    StatusFinInvTag = 'b',
                                                                    ApproveBy = '".$UserId."',
                                                                    ApproveDate = now()                                                            
                                                                WHERE
                                                                    StatusFinInvTag = 'a' AND
                                                                    IdTransaksi = '".$NoTransaksi_FormAdd."' AND
                                                                    TotalInv = '".$TotalTagihan_FormAdd."'
                                                                ");
                                }
                                else {
                                    $q3 = true;
                                }

                            //mengubah tr_tax_hd a --> b
                                if($TagihanPpn_FormAdd > 0){
                                    //update tr_tax_hd a-->b
                                    $q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_tax_hd
                                                                SET
                                                                    StatusTaxHd = 'b',
                                                                    PostingBy = '".$UserId."',
                                                                    PostingDate = now()
                                                                WHERE
                                                                    IdTaskHd = '".$IdTaskHd_FormAdd."' AND
                                                                    NoReferensi = '".$NoTransaksi_FormAdd."' AND
                                                                    StatusTaxHd = 'a' AND
                                                                    Amount = '".$TagihanPpn_FormAdd."' 
                                                                ");

                                    if($q4){
                                        $BerhasilQ4 = true;
                                    }
                                    else {
                                        $BerhasilQ4 = false;
                                    }

                                }
                                else {
                                    $BerhasilQ4 = true;
                                }
                        }

                    //BERHASIL SEMUA
                        if($q2 and $q3 and $BerhasilQ4==true){
                            $Berhasil_1++;
                        }    

                }
            }

            //LAST ACTION
                if($Berhasil_1 == $JumlahDiCheck){
                    //AUTO JURNAL
                    include '../AccJournal/JournalFromApprovalAll.php';
                }
                else {
                    //GAGAL TAANSAKSI SUBKON
                        if($TypeTransaksi_FormAdd == 'SP1'){
                            //Updata tr_subkon_payment c --> b
                                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                        tr_subkon_payment                                        
                                                                    SET
                                                                        StatusSubPay = 'b',
                                                                        ApproveBy = null,
                                                                        ApproveDate = null
                                                                    WHERE
                                                                        IdSpkSubkonHd = '".$NoTransaksi_FormAdd."' AND
                                                                        IdSubkonPayment = '".$IdPayment_FormAdd."' AND
                                                                        StatusSubPay = 'c' AND
                                                                        IdTaskHd = '".$IdTaskHd_FormAdd."'
                                                                    ");

                            //merubah tr_finance_invtagihan b --> a
                                if($TipePembayaran_FormAdd == 2){
                                    $q3 = mysqli_query($koneksi,"UPDATE
                                                                    tr_finance_invtagihan
                                                                SET
                                                                    StatusFinInvTag = 'a',
                                                                    ApproveBy = null,
                                                                    ApproveDate = null                                                        
                                                                WHERE
                                                                    StatusFinInvTag = 'b' AND
                                                                    IdTransaksi = '".$IdOpnameHd_FormAdd."' AND
                                                                    TotalInv = '".$TotalTagihan_FormAdd."'
                                                                ");
                                }
                                else if($TipePembayaran_FormAdd == 1){
                                    $q3 = mysqli_query($koneksi,"UPDATE
                                                                    tr_finance_invtagihan
                                                                SET
                                                                    StatusFinInvTag = 'a',
                                                                    ApproveBy = null,
                                                                    ApproveDate = null                                                                  
                                                                WHERE
                                                                    StatusFinInvTag = 'b' AND
                                                                    IdTransaksi = '".$NoTransaksi_FormAdd."' AND
                                                                    TotalInv = '".$TotalTagihan_FormAdd."'
                                                                ");
                                }


                            //update tr_tax_hd a-->b
                            $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_tax_hd
                                                                SET
                                                                    StatusTaxHd = 'a',
                                                                    PostingBy = null,
                                                                    PostingDate = null
                                                                WHERE
                                                                    IdTaskHd = '".$IdTaskHd_FormAdd."' AND
                                                                    NoReferensi = '".$NoTransaksi_FormAdd."' AND
                                                                    StatusTaxHd = 'b' AND
                                                                    Amount = '".$TagihanPpn_FormAdd."' 
                                                                ");


                            
                            echo"<script>window.alert ('Approval failed, Please Try again !'); window.history.go(-1)</script>";
                        }   
                }
        }
        else {
            echo"<script>window.alert ('There is no check data to approve !'); document.location.href='../../../media?page=d210';</script>";
        }
    }
?>