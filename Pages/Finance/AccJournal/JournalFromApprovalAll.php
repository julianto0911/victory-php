<?php
//JURNAL SETTING
    $Coa_Cogs = '50001002';
    $Ppn_Masukan = '10010000';
    $Hutang_Usaha = '20001000';
    $Hutang_Pph = '20004001';
    $BiayaMisc = '60004005';

    for($l = 1; $l <= $JumlahDataApprove_FormAdd; $l++){
        $IdTaskHd_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAdd-'.$l])); 
        $TypeTransaksi_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TypeTransaksi_FormAdd-'.$l])); 
        $NoTransaksi_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['NoTransaksi_FormAdd-'.$l])); 
        $IdPayment_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormAdd-'.$l])); 
        $IdOpnameHd_FormAdd  = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameHd_FormAdd-'.$l])); 
        $TotalTagihan_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormAdd-'.$l])); 
        
        $TagihanPpn_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TagihanPpn_FormAdd-'.$l])); 


        if($IdTaskHd_FormAdd != ''){
            //SUBKON
                if($TypeTransaksi_FormAdd == 'SP1'){
                    $q10 = mysqli_query($koneksi,"SELECT
                                            tr_finance_invtagihan.InvNo AS InvNo_GL,
                                            tr_finance_invtagihan.InvDate AS InvDate_GL,
                                            tr_finance_invtagihan.TotalInv AS TotalInv_GL,
                                            tr_finance_invtagihan.IdProject AS IdProject_GL,
                                            tr_subkon_payment.TagihanPpn AS NilaiPpn_GL,
                                            tr_subkon_payment.TagihanPph AS NilaiPph_GL
                                        FROM
                                            tr_finance_invtagihan,
                                            tr_subkon_payment
                                        WHERE
                                            tr_finance_invtagihan.StatusFinInvTag = 'b' AND
                                            tr_finance_invtagihan.TotalInv = '".$TotalTagihan_FormAdd."' AND
                                            tr_finance_invtagihan.IdTaskHd = '".$IdTaskHd_FormAdd ."' AND
                                            tr_finance_invtagihan.IdTaskHd = tr_subkon_payment.IdTaskHd AND
                                            tr_finance_invtagihan.TotalInv = tr_subkon_payment.TotalTagihan
                                    ");

                    $data_q10 = mysqli_fetch_assoc($q10);
                    $InvNo_GL = $data_q10['InvNo_GL'];
                    $InvDate_GL = $data_q10['InvDate_GL'];
                    $IdProject_GL  = $data_q10['IdProject_GL'];

                    $TotalInv_GL = $data_q10['TotalInv_GL'];
                    $NilaiPpn_GL = $data_q10['NilaiPpn_GL'];
                    $NilaiPph_GL = $data_q10['NilaiPph_GL'];
            
                    $NilaiCogs = $TotalInv_GL - $NilaiPpn_GL - $NilaiPph_GL;  
                    $NilaiAp_GL = $TotalInv_GL - $NilaiPph_GL;

                    //MEMBUAT NOMOR GL
                        $SetNoDoc = 'TGL';
                        
                        $tgl = date('y/m');
                        $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM  tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
                        $result = mysqli_fetch_array($query);
                        $maxid = $result['maxid'];
                        $no_urut = substr($maxid, -4);
                        if ($no_urut == "") {
                            $new_urut = 1;
                        } else {
                            $new_urut = $no_urut + 1;
                        }
                        $IdGlHd  = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                    //INSERT tr_gl_hd
                        $q12 = mysqli_query($koneksi,"INSERT INTO
                                                            tr_gl_hd
                                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                                            VALUES
                                                            ('".$IdGlHd."', '".$InvDate_GL."', '".$NoTransaksi_FormAdd."', 'y', '".$InvNo_GL."', 'a', '".$UserId."', now(), '".$IdTaskHd_FormAdd."')
                                                        ");

                    //INSERT tr_gl_dt
                        //debt
                        $q13_D2 = mysqli_query($koneksi,"INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('".$IdGlHd."', '".$Coa_Cogs."', '".$IdProject_GL."', 'D', '".$NilaiCogs."', '".$InvNo_GL."', '".$NoTransaksi_FormAdd."', '".$IdTaskHd_FormAdd."')
                                                        ");

                        if($NilaiPpn_GL > 0 ){
                                $q13_D1 = mysqli_query($koneksi,"INSERT INTO
                                                                        tr_gl_dt
                                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                        VALUES
                                                                        ('".$IdGlHd."', '".$Ppn_Masukan."', '".$IdProject_GL."', 'D', '".$NilaiPpn_GL."', '".$InvNo_GL."', '".$NoTransaksi_FormAdd."', '".$IdTaskHd_FormAdd."')
                                                                ");
                        }
                        else {
                            $q13_D1 = true;
                        }



                        //credit
                        $q13_C1 = mysqli_query($koneksi,"INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('".$IdGlHd."', '".$Hutang_Usaha."', '".$IdProject_GL."', 'C', '".$NilaiAp_GL."', '".$InvNo_GL."', '".$NoTransaksi_FormAdd."', '".$IdTaskHd_FormAdd."')
                                                        ");
                       
                        
                                        
                    //complete
                        if($q12 and $q13_C1 and $q13_D1 and $q13_D2){
                            echo"<script>window.alert ('All checked tasks was approved successfully !'); document.location.href='../../../media?page=d210';</script>";
                        }
                        else {
                            //GAGAL TAANSAKSI SUBKON
                                if($TypeTransaksi_FormAdd == 'SP1'){
                                    //gagal jurnal
                                        $gagal_q12 = mysqli_query($koneksi,"DELETE FROM
                                                                                tr_gl_hd
                                                                            WHERE
                                                                                IdGlHd = '".$IdGlHd."' AND
                                                                                IdTaskHd = '".$IdTaskHd_FormAdd."' AND
                                                                                StatusGlHd = 'a' AND
                                                                            ");

                                        $gagal_q12 = mysqli_query($koneksi,"DELETE FROM
                                                                                tr_gl_dt
                                                                            WHERE
                                                                                IdGlHd = '".$IdGlHd."' AND
                                                                                IdTaskHd = '".$IdTaskHd_FormAdd."' 
                                                                            ");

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
        }

    }

?>