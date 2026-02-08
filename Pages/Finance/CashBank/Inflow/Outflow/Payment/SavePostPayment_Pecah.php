<?php
$q60 = mysqli_query($koneksi, "SELECT
                                    tr_finance_invtagihan.IdTransaksi,
                                    tr_finance_invtagihan.IdTaskHd AS IdTaskHd_tagihan,
                                    tr_finance_invtagihan.TypeTransaksiFinInvTag,
                                    tr_finance_invtagihan.IdProject AS IdProject_Pecah,
                                    tr_finance_invtagihan.InvNo AS InvNoPecah,
                                    tr_finance_invtagihan.InvDate AS InvDatePecah
                                FROM
                                    tr_ncb_dt,
                                    tr_finance_invtagihan
                                WHERE
                                    tr_ncb_dt.IdNcbHd = '$IdNcbHd' AND
                                    tr_ncb_dt.TipeTrans = 'V' AND
                                    tr_ncb_dt.NoDetailTrans = tr_finance_invtagihan.IdFinInvTag
                            ");
$Jumlah_q60 = mysqli_num_rows($q60);


if ($Jumlah_q60 > 0) {
    $Berhasil_q61 = 0;
    while ($data_q60 = mysqli_fetch_assoc($q60)) {
        $IdTransaksi = $data_q60['IdTransaksi'];
        $IdTaskHd_tagihan = $data_q60['IdTaskHd_tagihan'];
        $TypeTransaksiFinInvTag = $data_q60['TypeTransaksiFinInvTag'];
        $IdProject_Pecah = $data_q60['IdProject_Pecah'];

        $InvNoPecah = $data_q60['InvNoPecah'];
        $InvDatePecah = $data_q60['InvDatePecah'];

        //2000 MPO
        if ($TypeTransaksiFinInvTag == 'MPO') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_material_payment
                                            SET
                                                StatusMaterialPay = 'd',
                                                NoReffBayar = '$IdNcbHd'
                                            WHERE
                                                StatusMaterialPay = 'c' AND
                                                IdPoHd = '$IdTransaksi' AND
                                                IdTaskHd = '$IdTaskHd_tagihan'
                                            ");
            $q63 = true;
        }

        //1000 PPO topup
        else if ($TypeTransaksiFinInvTag == 'PPO') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_prelim_payment
                                            SET
                                                StatusPrelimPay = 'd',
                                                NoReffBayar = '$IdNcbHd'
                                            WHERE
                                                StatusPrelimPay = 'c' AND
                                                IdPrelimHd = '$IdTransaksi' AND
                                                IdTaskHd = '$IdTaskHd_tagihan'
                                            ");

            //tr_prelim_request_hd b --> e
            $q63 = mysqli_query($koneksi, "UPDATE
                                                tr_prelim_request_hd
                                            SET
                                                StatusPrelimReqHd = 'e',
                                                PostingReimBy = '$UserId',
                                                PostingReimDate = now()
                                            WHERE
                                                IdPrelimReqHd = '$IdTransaksi' AND
                                                StatusPrelimReqHd = 'b' AND
                                                IdProject = '$IdProject_Pecah'
                                            ");

            //cek type pembayaran tr_prelim_request_hd
            $q64 = mysqli_query($koneksi, "SELECT
                                                Tipe AS TipePembayaranPpo
                                            FROM
                                                tr_prelim_request_hd
                                            WHERE
                                                IdPrelimReqHd = '$IdTransaksi' AND
                                                IdProject = '$IdProject_Pecah'
                                        ");
            $data_q64 = mysqli_fetch_assoc($q64);
            $TipePembayaranPpo = $data_q64['TipePembayaranPpo'];

            if ($TipePembayaranPpo == 2) {
                //REIMBURSE
                $q65 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim
                                                SET
                                                    StatusTrPrelim = 'h'
                                                WHERE
                                                    StatusTrPrelim = 'g' AND
                                                    IdPrelimReqHd = '$IdTransaksi'
                                            ");
            }
        }

        //2000 DPO
        else if ($TypeTransaksiFinInvTag == 'DPO') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_dpo_reim_hd
                                            SET
                                                StatusDpoReimHd = 'e',
                                                NoReffBayar = '$IdNcbHd'
                                            WHERE
                                                StatusDpoReimHd = 'c' AND
                                                IdDpoReimHd  = '$IdTransaksi' 
                                            ");

            $q63 = mysqli_query($koneksi, "UPDATE
                                                tr_dpo_1
                                            SET
                                                StatusDpo1 = 'h'
                                            WHERE
                                                StatusDpo1 = 'g' AND
                                                IdDpoReimHd   = '$IdTransaksi' 
                                            ");
        }

        //3000 SPS  
        else if ($TypeTransaksiFinInvTag == 'SPS') {
            $q64 = mysqli_query($koneksi, "SELECT
                                                TipePembayaran AS TipePembayaranSps
                                            FROM
                                                tr_subkon_payment
                                            WHERE
                                                IdSpkSubkonHd = '$IdTransaksi' AND
                                                IdTaskHd = '$IdTaskHd_tagihan'
                                        ");
            $data_q64 = mysqli_fetch_assoc($q64);
            $TipePembayaranSps = $data_q64['TipePembayaranSps'];

            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_subkon_payment
                                            SET
                                                StatusSubPay = 'd',
                                                NoReffBayar = '" . $IdNcbHd . "'
                                            WHERE
                                                StatusSubPay = 'c' AND
                                                IdSpkSubkonHd = '$IdTransaksi' AND
                                                IdTaskHd = '$IdTaskHd_tagihan' 
                                            ");

            // Closing tr_spk_subkon_hd  c --> z
            if ($TipePembayaranSps == 4) {
                $q63 = mysqli_query($koneksi, "UPDATE 
                                                tr_spk_subkon_hd
                                            SET
                                                StatusSubkonHd = 'z',
                                                CloseInputBy = '" . $UserId . "',
                                                CloseInputDate = now()
                                            WHERE
                                                StatusSubkonHd = 'c' AND
                                                IdSpkSubkonHd  = '" . $IdTransaksi . "'
                                            ");
            } else {
                //tidak close spk
                $q63 = true;
            }
        }

        //3000 SOS
        else if ($TypeTransaksiFinInvTag == 'SOS') {
            $q64 = mysqli_query($koneksi, "SELECT
                                                TipePembayaran AS TipePembayaranSps
                                            FROM
                                                tr_subkon_payment
                                            WHERE
                                                IdOpnameSubkonHd = '$IdTransaksi' AND
                                                IdTaskHd = '$IdTaskHd_tagihan'
                                        ");
            $data_q64 = mysqli_fetch_assoc($q64);
            $TipePembayaranSps = $data_q64['TipePembayaranSps'];


            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_subkon_payment
                                            SET
                                                StatusSubPay = 'd',
                                                NoReffBayar = '" . $IdNcbHd . "'
                                            WHERE
                                                StatusSubPay = 'c' AND
                                                IdSpkSubkonHd = '$IdTransaksi' AND
                                                IdTaskHd = '$IdTaskHd_tagihan' 
                                            ");


            $q63 = true;
        }


        //4000
        else if ($TypeTransaksiFinInvTag == 'U01' or $TypeTransaksiFinInvTag == 'U02' or $TypeTransaksiFinInvTag == 'U03' or $TypeTransaksiFinInvTag == 'U04') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_upah_payment
                                            SET
                                                StatusUpahPay = 'd',
                                                NoReffBayar = '" . $IdNcbHd . "'
                                            WHERE
                                                StatusUpahPay = 'c' AND
                                                IdSpkUpahHd = '$IdTransaksi' AND
                                                IdTaskHd = '$IdTaskHd_tagihan' 
                                            ");

            $q63 = true;
        }

        //5000 sewa
        else if ($TypeTransaksiFinInvTag == 'SW1' or $TypeTransaksiFinInvTag == 'SW2') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_sewaalat_payment
                                            SET
                                                StatusSewaPay = 'd',
                                                NoReffBayar = '" . $IdNcbHd . "'
                                            WHERE
                                                StatusSewaPay = 'c' AND
                                                IdSpkSewaHd = '$IdTransaksi' AND
                                                IdTaskHd = '$IdTaskHd_tagihan' 
                                            ");
            $q63 = true;
        }

        //5000 beli
        else if ($TypeTransaksiFinInvTag == 'BL1' or $TypeTransaksiFinInvTag == 'BL2') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_sewaalat_payment
                                            SET
                                                StatusSewaPay = 'd',
                                                NoReffBayar = '" . $IdNcbHd . "'
                                            WHERE
                                                StatusSewaPay = 'c' AND
                                                IdSpkSewaHd = '$IdTransaksi' AND
                                                IdTaskHd = '$IdTaskHd_tagihan' 
                                            ");
            $q63 = true;
        }

        //5000 maintain
        else if ($TypeTransaksiFinInvTag == 'MA1' or $TypeTransaksiFinInvTag == 'MA2') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_sewaalat_payment
                                            SET
                                                StatusSewaPay = 'd',
                                                NoReffBayar = '" . $IdNcbHd . "'
                                            WHERE
                                                StatusSewaPay = 'c' AND
                                                IdSpkSewaHd = '$IdTransaksi' AND
                                                IdTaskHd = '$IdTaskHd_tagihan' 
                                            ");
            $q63 = true;
        }

        //from MVB manual vendor bills
        else if ($TypeTransaksiFinInvTag == 'MVB') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_manualbill
                                            SET
                                                StatusMvb = 'd',
                                                NoReffBayar = '$IdNcbHd'
                                            WHERE
                                                StatusMvb = 'c' AND
                                                IdMvb = '$IdTransaksi' 
                                            ");
            $q63 = true;
        }

        //VENDOR RETUR
        else if ($TypeTransaksiFinInvTag == 'MPR') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_materialretur_payment
                                            SET
                                                StatusMatReturPayment = 'd',
                                                NoRefBayar = '$IdNcbHd'
                                            WHERE
                                                StatusMatReturPayment = 'c' AND
                                                IdPoReturHd = '$IdTransaksi' 
                                            ");

            $q63 = true;
        }


        //TRANSAKSI PPH
        else if ($TypeTransaksiFinInvTag == 'PPH') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_pph_hd
                                            SET
                                                StatusTaxPphHd = 'd',
                                                NoReffBayar = '$IdNcbHd'
                                            WHERE
                                                StatusTaxPphHd = 'c' AND
                                                IdTaxPphHd  = '$IdTransaksi' 
                                            ");
            $q63 = true;
        }

        //TRANSAKSI PPN
        else if ($TypeTransaksiFinInvTag == 'PPN') {
            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_vat_hd
                                            SET
                                                StatusTaxVatHd = 'd',
                                                NoReffBayar = '$IdNcbHd'
                                            WHERE
                                                StatusTaxVatHd = 'c' AND
                                                IdTaxVatHd  = '$IdTransaksi' 
                                            ");
            $q63 = true;
        }


        //PAYROLL KASBON PEL
        else if ($TypeTransaksiFinInvTag == 'PEL') {
            $parts = explode('-', $InvNoPecah);
            $IdEmp = $parts[1];

            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_employee_loan_dt
                                            SET
                                                StatusLoanDt = 'e',
                                                NoReffBayar = '$IdNcbHd'
                                            WHERE
                                                StatusLoanDt = 'd' AND
                                                IdLoanHd  = '$IdTransaksi' 
                                            ");

            $q63 = mysqli_query($koneksi, "INSERT INTO
                                                rpt_emploan
                                                (TglRecord, IdEmployee, IdProject, KeluarMasuk, Jumlah, NoReffHutang, NoReffBayar)
                                                VALUES
                                                ('$TglBayar', '$IdEmp', '$IdProject_Pecah', 'H', '$TotalNcbHd', '$IdTransaksi', '$IdNcbHd')
                                            ");
        }

        //PAYROLL PAY ==> jamsostek
        else if ($TypeTransaksiFinInvTag == 'PAY') {
            $q61 = true;
            $q63 = true;
        }

        //PAYROLL PCL ==> payroll kliring
        else if ($TypeTransaksiFinInvTag == 'PCL') {
            $q61 = true;
            $q63 = true;
        }

        //DEPOSIT DPS
        else if ($TypeTransaksiFinInvTag == 'DPS') {

            $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_deposit_hd
                                            SET
                                                StatusDepo = 'd'
                                            WHERE
                                                StatusDepo = 'c' AND
                                                NoTransaksi  = '$IdTransaksi' 
                                        ");

            $q63 = true;
        }


        //MENGUBAH TANGGAL PPH  tr_tax_hd menjadi tantggal bayar
        $q66 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_hd
                                        SET
                                            TglFaktur = '$TglBayar'
                                        WHERE
                                            NoFaktur = '0' AND
                                            NoDoc = '$InvNoPecah' AND
                                            StatusTaxHd = 'a' AND
                                            TglFaktur = '$InvDatePecah'
                                    ");

        //MENUTUP TASK
        if ($TypeTransaksiFinInvTag == 'MVB') {
            $q62 = true;
        } else {
            $q62 = mysqli_query($koneksi, "UPDATE
                                            tr_task_hd
                                        SET
                                            StatusTaskHd = 'c',
                                            DoneBy = '$UserId',
                                            DoneDate = now()
                                        WHERE
                                            StatusTaskHd = 'b' AND
                                            IdTaskHd = '$IdTaskHd_tagihan'
                                    ");
        }


        //calculate
        if ($q61 == true and $q62 == true and $q63 == true) {
            $Berhasil_q61++;
        }
    }
} else {
    //jika tidak ada data Jumlah_q60
    $q61 = true;
    $q62 = true;
    $q63 = true;
    $Berhasil_q61 = 0;
}

if ($Berhasil_q61 == $Jumlah_q60) {
    ob_start();
    include "../AddNewOutflow_View.php";
    $html = ob_get_contents();
    ob_end_clean();

    $response = array(
        'status' => 'sukses',
        'pesan' => 'Payment has been posted successfully. ',
        'html' => $html
    );
} else {
    $q60_g = mysqli_query($koneksi, "SELECT
                                    tr_finance_invtagihan.IdTransaksi,
                                    tr_finance_invtagihan.IdTaskHd AS IdTaskHd_tagihan,
                                    tr_finance_invtagihan.TypeTransaksiFinInvTag,
                                    tr_finance_invtagihan.IdProject AS IdProject_Pecah
                                FROM
                                    tr_ncb_dt,
                                    tr_finance_invtagihan
                                WHERE
                                    tr_ncb_dt.IdNcbHd = '$IdNcbHd' AND
                                    tr_ncb_dt.TipeTrans = 'V' AND
                                    tr_ncb_dt.NoDetailTrans = tr_finance_invtagihan.IdFinInvTag
                            ");
    $Jumlah_q60_g = mysqli_num_rows($q60_g);
    if ($Jumlah_q60_g > 0) {
        while ($data_g_q60 = mysqli_fetch_assoc($q60_g)) {
            $IdTransaksi_g = $data_g_q60['IdTransaksi'];
            $IdTaskHd_tagihan_g = $data_g_q60['IdTaskHd_tagihan'];
            $TypeTransaksiFinInvTag_g = $data_g_q60['TypeTransaksiFinInvTag'];
            $IdProject_Pecah_g = $data_g_q60['IdProject_Pecah'];

            //echo 'IdTransaksi_g = ' . $IdTransaksi_g . '<br>';
            //echo 'IdTaskHd_tagihan_g = ' . $IdTaskHd_tagihan_g . '<br>';
            //echo 'TypeTransaksiFinInvTag_g = ' . $TypeTransaksiFinInvTag_g . '<br>';

            //GAGAL 2000 MPO
            if ($TypeTransaksiFinInvTag_g == 'MPO') {
                $gagal_q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_material_payment
                                                SET
                                                    StatusMaterialPay = 'c',
                                                    NoReffBayar = null
                                                WHERE
                                                    StatusMaterialPay = 'd' AND
                                                    IdPoHd = '$IdTransaksi_g' AND
                                                    IdTaskHd = '$IdTaskHd_tagihan_g'
                                                ");
            }

            //GAGAL  1000  PPO
            else if ($TypeTransaksiFinInvTag_g == 'PPO') {
                $gagal_q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim_payment
                                                SET
                                                    StatusPrelimPay = 'c',
                                                    NoReffBayar = null
                                                WHERE
                                                    StatusPrelimPay = 'd' AND
                                                    IdPrelimHd = '$IdTransaksi_g' AND
                                                    IdTaskHd = '$IdTaskHd_tagihan_g'
                                                ");

                $qgagal_63 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim_request_hd
                                                    SET
                                                    StatusPrelimReqHd = 'b',
                                                    PostingReimBy = null,
                                                    PostingReimDate = null
                                                    WHERE
                                                    IdPrelimReqHd = '$IdTransaksi_g' AND
                                                    StatusPrelimReqHd = 'e' AND
                                                    IdProject = '$IdProject_Pecah_g'
                                                    ");

                //cek type pembayaran tr_prelim_request_hd
                $gagal_q64 = mysqli_query($koneksi, "SELECT
                                                        Tipe AS TipePembayaranPpo_g
                                                    FROM
                                                        tr_prelim_request_hd
                                                    WHERE
                                                        IdPrelimReqHd = '$IdTransaksi_g' AND
                                                        IdProject = '$IdProject_Pecah_g'
                                                ");
                $data_gagal_q64 = mysqli_fetch_assoc($gagal_q64);
                $TipePembayaranPpo_g = $data_gagal_q64['TipePembayaranPpo_g'];

                if ($TipePembayaranPpo_g == 2) {
                    $gagal_q65 = mysqli_query($koneksi, "UPDATE
                                                            tr_prelim
                                                        SET
                                                            StatusTrPrelim = 'g'
                                                        WHERE
                                                            StatusTrPrelim = 'h' AND
                                                            IdPrelimReqHd = '$IdTransaksi_g'
                                                    ");
                }
            }

            //GAGAL DPO
            else if ($TypeTransaksiFinInvTag_g == 'DPO') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_dpo_reim_hd
                                                SET
                                                    StatusDpoReimHd = 'c',
                                                    NoReffBayar = null
                                                WHERE
                                                    StatusDpoReimHd = 'e' AND
                                                    IdDpoReimHd  = '$IdTransaksi_g' 
                                                ");

                $q63 = mysqli_query($koneksi, "UPDATE
                                                    tr_dpo_1
                                                SET
                                                    StatusDpo1 = 'g'
                                                WHERE
                                                    StatusDpo1 = 'h' AND
                                                    IdDpoReimHd   = '$IdTransaksi_g' 
                                                ");
            }

            //GAGAL SPS
            else if ($TypeTransaksiFinInvTag_g == 'SPS') {
                $g64 = mysqli_query($koneksi, "SELECT
                                                        TipePembayaran AS TipePembayaranSps
                                                    FROM
                                                        tr_subkon_payment
                                                    WHERE
                                                        IdSpkSubkonHd = '$IdTaskHd_tagihan_g' AND
                                                        IdTaskHd = '$IdTaskHd_tagihan_g'
                                                ");
                $data_g64 = mysqli_fetch_assoc($g64);
                $TipePembayaranSps_g = $data_g64['TipePembayaranSps'];

                $gagal_q61 = mysqli_query($koneksi, "UPDATE
                                                        tr_subkon_payment
                                                    SET
                                                        StatusSubPay = 'c',
                                                        NoReffBayar = null
                                                    WHERE
                                                        StatusSubPay = 'd' AND
                                                        IdSpkSubkonHd = '$IdTransaksi_g' AND
                                                        IdTaskHd = '$IdTaskHd_tagihan_g' 
                                                    ");

                // Closing tr_spk_subkon_hd  c --> z
                if ($TipePembayaranSps_g == 4) {
                    $gagal_q63 = mysqli_query($koneksi, "UPDATE 
                                                            tr_spk_subkon_hd
                                                        SET
                                                            StatusSubkonHd = 'c',
                                                            CloseInputBy = null,
                                                            CloseInputDate = null
                                                        WHERE
                                                            StatusSubkonHd = 'z' AND
                                                            IdSpkSubkonHd  = '$IdTransaksi_g'
                                                        ");
                }
            }

            //GAGAL SOS
            else if ($TypeTransaksiFinInvTag_g == 'SOS') {
                $g64 = mysqli_query($koneksi, "SELECT
                                                        TipePembayaran AS TipePembayaranSps
                                                    FROM
                                                        tr_subkon_payment
                                                    WHERE
                                                        IdOpnameSubkonHd = '$IdTaskHd_tagihan_g' AND
                                                        IdTaskHd = '$IdTaskHd_tagihan_g'
                                                ");
                $data_g64 = mysqli_fetch_assoc($g64);
                $TipePembayaranSps_g = $data_g64['TipePembayaranSps'];


                $gagal_q61 = mysqli_query($koneksi, "UPDATE
                                                        tr_subkon_payment
                                                    SET
                                                        StatusSubPay = 'c',
                                                        NoReffBayar = null
                                                    WHERE
                                                        StatusSubPay = 'd' AND
                                                        IdOpnameSubkonHd = '$IdTransaksi_g' AND
                                                        IdTaskHd = '$IdTaskHd_tagihan_g' 
                                                    ");
            }

            //GAGAL MANDOR BORONG U01, U02, U03, U04
            else if ($TypeTransaksiFinInvTag_g == 'U01' or $TypeTransaksiFinInvTag_g == 'U02' or $TypeTransaksiFinInvTag_g == 'U03' or $TypeTransaksiFinInvTag_g == 'U04') {
                $gagal_q61 = mysqli_query($koneksi, "UPDATE
                                                        tr_upah_payment
                                                    SET
                                                        StatusUpahPay = 'c',
                                                        NoReffBayar = null
                                                    WHERE
                                                        StatusUpahPay = 'd' AND
                                                        IdSpkUpahHd = '$IdTransaksi_g' AND
                                                        IdTaskHd = '$IdTaskHd_tagihan_g' 
                                                    ");
            }

            //GAGAL SWA ALAT SW1 + SW2
            else if ($TypeTransaksiFinInvTag_g == 'SW1' or $TypeTransaksiFinInvTag_g == 'SW2') {
                $gagal_q61 = mysqli_query($koneksi, "UPDATE
                                                        tr_sewaalat_payment
                                                    SET
                                                        StatusSewaPay = 'c',
                                                        NoReffBayar = null
                                                    WHERE
                                                        StatusSewaPay = 'd' AND
                                                        IdSpkSewaHd = '$IdTransaksi_g' AND
                                                        IdTaskHd = '$IdTaskHd_tagihan_g' 
                                                    ");
            }

            //GAGAL BELI ALAT BL1 + BL2
            else if ($TypeTransaksiFinInvTag_g == 'BL1' or $TypeTransaksiFinInvTag_g == 'BL2') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_sewaalat_payment
                                                SET
                                                    StatusSewaPay = 'c',
                                                    NoReffBayar = null
                                                WHERE
                                                    StatusSewaPay = 'd' AND
                                                    IdSpkSewaHd = '$IdTransaksi_g' AND
                                                    IdTaskHd = '$IdTaskHd_tagihan_g' 
                                                ");
            }

            //GAGAL MAINTAIL ALAT MA1 + MA2
            else if ($TypeTransaksiFinInvTag_g == 'MA1' or $TypeTransaksiFinInvTag_g == 'MA2') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_sewaalat_payment
                                            SET
                                                StatusSewaPay = 'c',
                                                NoReffBayar = null
                                            WHERE
                                                StatusSewaPay = 'd' AND
                                                IdSpkSewaHd = '$IdTransaksi_g' AND
                                                IdTaskHd = '$IdTaskHd_tagihan_g' 
                                            ");
            }

            //GAGAL MVB
            else if ($TypeTransaksiFinInvTag_g == 'MVB') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_manualbill
                                            SET
                                                StatusMvb = 'c',
                                                NoReffBayar = '$IdNcbHd'
                                            WHERE
                                                StatusMvb = 'd' AND
                                                IdMvb = '$IdTransaksi_g' 
                                            ");
            }

            //GAGAL RETUR PO MPR
            else if ($TypeTransaksiFinInvTag_g == 'MPR') {
                $gagal_q61 = mysqli_query($koneksi, "UPDATE
                                                            tr_materialretur_payment
                                                        SET
                                                            StatusMatReturPayment = 'c',
                                                            NoRefBayar = null
                                                        WHERE
                                                            StatusMatReturPayment = 'd' AND
                                                            IdPoReturHd = '$IdTransaksi' 
                                                        ");
            }


            //GAGAL  task
            if ($TypeTransaksiFinInvTag_g != 'MVB') {
                $gagal_q62 = mysqli_query($koneksi, "UPDATE
                                                    tr_task_hd
                                                SET
                                                    StatusTaskHd = 'b',
                                                    DoneBy = null,
                                                    DoneDate = null
                                                WHERE
                                                    StatusTaskHd = 'c' AND
                                                    IdTaskHd = '$IdTaskHd_tagihan_g'
                                            ");
            }
        }
    }

    $gagal_q5154 = mysqli_query($koneksi, "DELETE FROM
                                                tr_gl_dt
                                            WHERE
                                                IdGlHd = '$IdGlHd' AND
                                                NoRefDt = '$IdMsVoucher' AND
                                                KetGlDt = '$IdNcbHd' AND
                                                IdTaskHd = '0'
                                            ");


    $gagal_q50 = mysqli_query($koneksi, "DELETE FROM
                                            tr_gl_hd
                                        WHERE
                                            IdGlHd = '$IdGlHd' AND
                                            TglGlHd = '$TglBayar' AND
                                            NoRef = '$IdMsVoucher' AND
                                            AutoJurnal = 'y' AND
                                            KetGlHd = '$IdNcbHd' AND
                                            StatusGlHd = 'c' AND
                                            LastUpdateBy = '$UserId' AND
                                            PostBy = '$UserId' AND
                                            IdTaskHd = '0' 
                                        ");


    $gagal_q40 = mysqli_query($koneksi, "UPDATE
                                            tr_ncb_payment
                                        SET
                                            StatusNcbPayment = 'a',
                                            PostBy = null,
                                            PostDate = null
                                        WHERE
                                            StatusNcbPayment = 'b' AND
                                            IdNcbPayment = '$IdNcbPayment'
                                        ");

    if ($StatusNcbHd_Baru == 'e') {
        $gagal_q30 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_hd
                                                SET
                                                    StatusNcbHd = 'd'
                                                WHERE
                                                    IdNcbHd = '$IdNcbHd' AND
                                                    StatusNcbHd = 'e'
                                            ");
    }

    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q61) ',
    );
}
