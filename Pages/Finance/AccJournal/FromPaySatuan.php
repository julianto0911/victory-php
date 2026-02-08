<?php
    //setting jurnal
        $HutangUsaha_Coa = '20001000';
        $Pph_Coa = '20004001';
        $BiayaBank_Coa = '60004000';

    //MENGHITUNG NILAI
        $NilaiAp_GL = $TotalInv_FormAddPay - $TagihanPphGeneral;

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

    //INSERT tr_gl_hd
        $q12 = mysqli_query($koneksi,"INSERT INTO
                                        tr_gl_hd
                                        (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                        VALUES
                                        ('".$IdGlHd."', '".$TglBayar_FormAddPay."', '".$IdVoucherHd."', 'y', '".$IdTrCashBankHd."', 'a', '".$UserId."', now(), '".$IdTaskGeneral."')
                                    ");

     //INSERT tr_gl_dt
        //Debt
            $q13_D1 = mysqli_query($koneksi,"INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('".$IdGlHd."', '".$HutangUsaha_Coa."', '".$IdProject."', 'D', '".$NilaiAp_GL."', '".$InvNoGeneral."', '".$IdVoucherHd."', '".$IdTaskGeneral."')
                                            ");

            if($BiayaBank_FormSps > 0){
                $q13_D2 = mysqli_query($koneksi,"INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('".$IdGlHd."', '".$BiayaBank_Coa."', '".$IdProject."', 'D', '".$BiayaBank_FormSps."', '".$InvNoGeneral."', '".$IdVoucherHd."', '".$IdTaskGeneral."')
                                            ");
            }
            else {
                $q13_D2 = true;
            }

        //credit
            if($TagihanPphGeneral != null or  $TagihanPphGeneral != '' or  $TagihanPphGeneral != 'null'  or  $TagihanPphGeneral != 'NULL'){
                    $q13_C2 = mysqli_query($koneksi,"INSERT INTO
                                                            tr_gl_dt
                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                            VALUES
                                                            ('".$IdGlHd."', '".$Pph_Coa."', '".$IdProject."', 'C', '".(0-$TagihanPphGeneral)."', '".$InvNoGeneral."', '".$IdVoucherHd."', '".$IdTaskGeneral."')
                                                    ");
            }
            else {
                $q13_C2 = true;
            }

        
            $q13_C1 = mysqli_query($koneksi,"INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('".$IdGlHd."', '".$CoaMasukDana_FormSps."', '".$IdProject."', 'C', '".$TotalKeluarBank."', '".$InvNoGeneral."', '".$IdVoucherHd."', '".$IdTaskGeneral."')
                                            ");
            


        if($q12 and $q13_C1 and $q13_D1 and $q13_C2 and $q13_D2){

            $a1 = ('detail_1='.$IdVoucherHd);
            $ClickSini = "<a href='Pages/Finance/Report/PrintVoucher.php?$a1' target='_blank' style='text-decoration: none; color:aqua'> Click Here </a>";     
                ob_start();
                include "../view_VbList.php";
                $html = ob_get_contents();
                ob_end_clean();
                                                            
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                Proses Pembayaran untuk Doc No # '.$InvNo_FormAddPay.' sebesar Rp. '.number_format($TotalInv_FormAddPay).' berhasil. '.$ClickSini.' to print your voucher',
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


            if($TagihanPphGeneral != 0 or $TagihanPphGeneral != 'null' or $TagihanPphGeneral != '' or $TagihanPphGeneral != null ){
                //mengambil jenis pph dulu
                $q11 = mysqli_query($koneksi,"SELECT
                                                    IdPph
                                                FROM
                                                    tr_spk_subkon_dt
                                                WHERE
                                                    IdSpkSubkonHd = '".$IdSpkSubkonHdGeneral."' AND
                                                    IdPph not in(0,101)
                                            ");
                $data_q11 = mysqli_fetch_array($q11);
                $IdPph = $data_q11['IdPph'];


                $q10 = mysqli_query($koneksi,"INSERT INTO tr_tax_hd
                                                    (NoFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate)
                                                    VALUES
                                                    (0, '".$IdPph."', 'i', '".$InvNo_FormAddPay."', '".$TagihanPphGeneral."', '".$IdTaskGeneral."', '".$IdSpkSubkonHdGeneral."', 'c', '".$UserId."', now())
                                            ");

                $gagal_q10 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_tax_hd
                                                    WHERE
                                                        NoFaktur = 0 AND
                                                        IdTax = '".$IdPph."' AND
                                                        KeluarMasuk = 'i' AND
                                                        NoDoc = '".$InvNo_FormAddPay."' AND
                                                        Amount = '".$TagihanPphGeneral."' AND
                                                        IdTaskHd = '".$IdTaskGeneral."' AND
                                                        NoReferensi = '".$IdSpkSubkonHdGeneral."' AND
                                                        StatusTaxHd = 'c' AND
                                                        InputBy = '".$UserId."'
                                                ");
            }

            if($TipePembayaranGeneral == 4){
                //Closing  tr_spk_subkon_hd  z --> c
                $gagal_q9 = mysqli_query($koneksi,"UPDATE 
                                                tr_spk_subkon_hd
                                            SET
                                                StatusSubkonHd = 'c',
                                                CloseInputBy = null,
                                                CloseInputDate = null
                                            WHERE
                                                StatusSubkonHd = 'z' AND
                                                IdSpkSubkonHd  = '".$IdSpkSubkonHdGeneral."'
                                            ");
            }

            if($TipePembayaranGeneral != 3){
                $gagal_q7 = mysqli_query($koneksi,"UPDATE
                                                        tr_finance_invtagihan
                                                    SET
                                                        StatusFinInvTag = 'b',
                                                        PaidBy = null,
                                                        PaidDate = null
                                                    WHERE
                                                        StatusFinInvTag = 'd' AND
                                                        IdFinInvTag  = '".$NoId_FormAddPay."'
                                                    ");
            }
            
            $gagal_q6 = mysqli_query($koneksi,"UPDATE
                                                    tr_task_hd
                                                SET
                                                    StatusTaskHd = 'b',
                                                    DoneBy = null,
                                                    DoneDate = null
                                                WHERE
                                                    StatusTaskHd = 'c' AND
                                                    IdTaskHd = '".$IdTaskGeneral."'
                                                ");
                                                                               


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


            $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_cashbank_dt
                                                    WHERE
                                                        IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                        KetDt = '".$KetHd_FormSps."' AND
                                                        NoRefDt = '".$IdTransaksi."'
                                                    ");

            $gagal_q3 = mysqli_query($koneksi,"DELETE FROM  tr_cashbank_hd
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
                                                            IdProject = '".$IdProject."' AND
                                                            IdLawanTransaksi = '".$IdPayee_FormAddPay."' AND
                                                            TypeTransaksi = '".$TypeTransaksi_FormAdd."' AND
                                                            LastUpdateBy = '".$UserId."'
                                                    ");


            $gagal_q2 = mysqli_query($koneksi,"DELETE FROM tr_finance_voucher_hd
                                                        WHERE
                                                            IdVoucherHd = '".$IdVoucherHd."' AND
                                                            IdSupplier = '".$IdPayee_FormAddPay."' AND
                                                            DateVoucherHd = '".date('Y-m-d')."' AND
                                                            DueDateVoucherHd = '".$SchDate_FormAddPay."' AND
                                                            TotalVoucherHd = '".$TotalInv_FormAddPay."' AND
                                                            StatusVoucherHd = 'b' AND
                                                            InputBy = '".$UserId."' AND
                                                            DoneBy = '".$UserId."' 
                                                    ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal, Silahkan ulangi kembali (Journal) !',
            );
        }



    



?>