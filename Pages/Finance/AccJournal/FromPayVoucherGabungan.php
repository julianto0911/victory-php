<?php
    //setting jurnal
        $HutangUsaha_Coa = '20001000';
        $Pph_Coa = '20004001';
        $BiayaBank_Coa = '60004000';

     //MENGHITUNG NILAI
        if($BiayaBank_FormSps > 0){
            $TotalKeluarBank = $TotalInv_FormAddPay + $BiayaBank_FormSps;
        }
        else {
            $TotalKeluarBank = $TotalInv_FormAddPay;
        }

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

    
    //membuat jurnal sendireian
        $q12 = mysqli_query($koneksi,"INSERT INTO
                                        tr_gl_hd
                                        (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                        VALUES
                                        ('".$IdGlHd."', '".$TglBayar_FormAddPay."', '".$NoId_FormAddPay."', 'y', '".$IdTrCashBankHd."', 'a', '".$UserId."', now(), '".$IdTaskGeneral."')
                                    ");

    //gl dt
        




    //MENGAMBIL DATA
        $q100 = mysqli_query($koneksi,"SELECT
                                            tr_subkon_payment.TotalTagihan AS TotalInv_FormAddPay,
                                            tr_subkon_payment.TagihanPph AS TagihanPphGeneral,
                                            tr_finance_invtagihan.IdProject AS IdProjectGeneral,
                                            tr_finance_invtagihan.InvNo AS InvNoGeneral,
                                            tr_subkon_payment.IdTaskHd AS IdTaskGeneral
                                        FROM
                                            tr_finance_voucher_hd,
                                            tr_finance_invtagihan,
                                            tr_subkon_payment
                                        WHERE
                                            tr_finance_voucher_hd.IdVoucherHd = '".$NoId_FormAddPay."' AND
                                            tr_finance_voucher_hd.StatusVoucherHd = 'b' AND
                                            tr_finance_voucher_hd.IdVoucherHd = tr_finance_invtagihan.IdVoucherHd  AND
                                            tr_subkon_payment.TotalTagihan = tr_finance_invtagihan.TotalInv AND
                                            tr_finance_invtagihan.IdTaskHd = tr_subkon_payment.IdTaskHd
                                    ");
        $adaData100 = mysqli_num_rows($q100);
        $Berhasil13 = 0;
        while($data_q100 = mysqli_fetch_assoc($q100)){
            $TotalInv_FormAddPay = $data_q100['TotalInv_FormAddPay'];
            $TagihanPphGeneral = $data_q100['TagihanPphGeneral'];
            $IdProjectGeneral = $data_q100['IdProjectGeneral'];
            $InvNoGeneral  = $data_q100['InvNoGeneral'];
            $IdTaskGeneral = $data_q100['IdTaskGeneral'];

            $NilaiAp_GL = $TotalInv_FormAddPay - $TagihanPphGeneral;

            if($TagihanPphGeneral != null or  $TagihanPphGeneral != '' or  $TagihanPphGeneral != 'null'  or  $TagihanPphGeneral != 'NULL'){
                $q13_C2 = mysqli_query($koneksi,"INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('".$IdGlHd."', '".$Pph_Coa."', '".$IdProjectGeneral."', 'C', '".(0-$TagihanPphGeneral)."', '".$InvNoGeneral."', '".$NoId_FormAddPay."', '".$IdTaskGeneral."')
                                                ");
            }
            else {
                $q13_C2 = true;
            }

            $q13_D1 = mysqli_query($koneksi,"INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('".$IdGlHd."', '".$HutangUsaha_Coa."', '".$IdProjectGeneral."', 'D', '".$NilaiAp_GL."', '".$InvNoGeneral."', '".$NoId_FormAddPay."', '".$IdTaskGeneral."')
                                            ");


            if($q13_C2 and $q13_D1){
                $Berhasil13++;
            }

        }

        //credit
         $q13_C1 = mysqli_query($koneksi,"INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('".$IdGlHd."', '".$CoaMasukDana_FormSps."', 0, 'C', '".$TotalKeluarBank."', 'Gabungan', '".$NoId_FormAddPay."', 0)
                                            ");

        //debt
        if($BiayaBank_FormSps > 0){
            $q13_D2 = mysqli_query($koneksi,"INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('".$IdGlHd."', '".$BiayaBank_Coa."', '0', 'D', '".$BiayaBank_FormSps."', 'Gabungan', '".$NoId_FormAddPay."', 0)
                                        ");
        }
        else {
            $q13_D2 = true;
        }

        if(($Berhasil13 == $adaData100) AND $q13_C1 AND $q13_D2){
            $a1 = ('detail_1='.$NoId_FormAddPay);
            $ClickSini = "<a href='Pages/Finance/Report/PrintVoucher.php?$a1' target='_blank' style='text-decoration: none; color:aqua'> Click Here </a>"; 

            ob_start();
            include "../view_VbList.php";
            $html = ob_get_contents();
            ob_end_clean();
                            
            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                            Proses Pembayaran untuk Doc No # '.$NoId_FormAddPay.' sebesar Rp. '.number_format($TotalInv_FormAddPay).' berhasil. '.$ClickSini.' to print your voucher',
                'html' => $html
            );
        }
        else {
            //gagal jurnal
            $gagal_q12 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_gl_hd
                                                WHERE
                                                    IdGlHd = '".$IdGlHd."' AND
                                                    IdTaskHd = '".$IdTaskGeneral."' AND
                                                    StatusGlHd = 'a' AND
                                                ");

            $gagal_q12 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_gl_dt
                                                WHERE
                                                    IdGlHd = '".$IdGlHd."' AND
                                                    IdTaskHd = '".$IdTaskGeneral."' 
                                                ");



            $gagal_q8 = mysqli_query($koneksi,"UPDATE
                                                tr_finance_voucher_hd
                                            SET
                                                StatusVoucherHd = 'a',
                                                DoneBy = null,
                                                DoneDate = null
                                            WHERE
                                                StatusVoucherHd = 'b' AND
                                                IdVoucherHd = '".$NoId_FormAddPay."'                           
                                            ");



            $gagal_q2 = mysqli_query($koneksi,"SELECT
                                            tr_finance_invtagihan.StatusFinInvTag,
                                            tr_finance_invtagihan.IdProject,
                                            tr_finance_invtagihan.IdTransaksi,
                                            tr_task_hd.NoTransaksi AS NoTransaksiFromTask,
                                            tr_subkon_payment.IdSubkonPayment AS IdPaymentGeneral,
                                            tr_finance_invtagihan.IdTaskHd AS IdTaskGeneral,
                                            tr_subkon_payment.TipePembayaran AS TipePembayaranGeneral,
                                            tr_finance_invtagihan.IdFinInvTag
                                        FROM
                                            tr_finance_invtagihan,
                                            tr_task_hd,
                                            tr_subkon_payment
                                        WHERE
                                            tr_finance_invtagihan.IdVoucherHd  = '".$NoId_FormAddPay."' AND
                                            tr_finance_invtagihan.IdTaskHd = tr_task_hd.IdTaskHd AND
                                            tr_finance_invtagihan.IdTaskHd = tr_subkon_payment.IdTaskHd and
                                            tr_finance_invtagihan.StatusFinInvTag = 'c'
                                        ");

            while($data_gagal_q2 = mysqli_fetch_assoc($gagal_q2)){
                $IdFinInvTag = $data_gagal_q2['IdFinInvTag'];
                $IdPaymentGeneral = $data_gagal_q2['IdPaymentGeneral'];
                $IdTaskGeneral = $data_gagal_q2['IdTaskGeneral'];

                //mengbubah statu tr_subkon_payment d --> c
                $gagal_q5 = mysqli_query($koneksi,"UPDATE
                                                tr_subkon_payment
                                            SET
                                                StatusSubPay = 'c',
                                                ApproveBy = null,
                                                ApproveDate = null,
                                                NoReffBayar = null
                                            WHERE
                                                StatusSubPay = 'd' AND
                                                IdSubkonPayment = '".$IdPaymentGeneral."' 
                                            ");

                //merubah status tr_task_hd  c --> b
                $q6 = mysqli_query($koneksi,"UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'b',
                                                DoneBy = null,
                                                DoneDate = null
                                            WHERE
                                                StatusTaskHd = 'c' AND
                                                IdTaskHd = '".$IdTaskGeneral."'
                                            ");
                //tr_finance_invtagihan d --> c
                if($TipePembayaranGeneral != 3){
                    $q7 = mysqli_query($koneksi,"UPDATE
                                                        tr_finance_invtagihan
                                                    SET
                                                        StatusFinInvTag = 'c',
                                                        PaidBy = null,
                                                        PaidDate = null
                                                    WHERE
                                                        StatusFinInvTag = 'd' AND
                                                        IdFinInvTag  = '".$IdFinInvTag."'
                                                    ");
                }
            }

            $gagal_q3 = mysqli_query($koneksi,"DELETE FROM  
                                                    tr_cashbank_hd
                                                WHERE
                                                    IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                    TglCashBank = '".date('Y-m-d')."' AND
                                                    TypeCashBank = '".$CashBank_FormSps."' AND
                                                    IdMasukDana = '".$IdMasukDana_FormSps."' AND
                                                    KeluarMasuk = 'o' AND
                                                    IdReferensi = '".$IdVoucherHd."' AND
                                                    TotalCashBank = '".($TotalInv_FormAddPay+$BiayaBank_FormSps)."' AND
                                                    NoReferensi = '".$NoRefCashBank_FormSps."' AND
                                                    StatusCashBank = 'a' AND
                                                    KetHd = '".$KetHd_FormSps."' AND
                                                    IdProject = '0' AND
                                                    IdLawanTransaksi = '".$IdPayee_FormAddPay."' AND
                                                    TypeTransaksi = '0' AND
                                                    LastUpdateBy = '".$UserId."'
                                            ");



            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal, Silahkan ulangi kembali (q8)!',
            );
        }
       
?>