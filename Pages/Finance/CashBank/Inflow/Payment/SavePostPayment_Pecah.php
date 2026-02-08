<?php
if ($TipeTransHd == 'O') {
    ob_start();
    include "../AddNewInflow_View.php";
    $html = ob_get_contents();
    ob_end_clean();

    $response = array(
        'status' => 'sukses',
        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
            Payment  berhasil diposting. ',
        'html' => $html
    );
} else {
    $q60 = mysqli_query($koneksi, "SELECT
                                    tr_invoice_inflow.NoTransaksi AS IdTransaksi,
                                    tr_invoice_inflow.TypeTransaksi AS TypeTransaksiFinInvTag,
                                    tr_invoice_inflow.IdProject AS IdProject_Pecah,
                                    tr_invoice_inflow.InvNo AS InvNo_Pecah
                                FROM
                                    tr_ncb_dt,
                                    tr_invoice_inflow
                                WHERE
                                    tr_ncb_dt.IdNcbHd = '$IdNcbHd' AND
                                    tr_ncb_dt.TipeTrans in ('V','C') AND
                                    tr_ncb_dt.NoDetailTrans = tr_invoice_inflow.IdInvInf
                            ");
    $Jumlah_q60 = mysqli_num_rows($q60);

    if ($Jumlah_q60 > 0) {
        $Berhasil_q61 = 0;
        while ($data_q60 = mysqli_fetch_assoc($q60)) {
            $IdTransaksi = $data_q60['IdTransaksi'];
            $TypeTransaksiFinInvTag = $data_q60['TypeTransaksiFinInvTag'];
            $IdProject_Pecah = $data_q60['IdProject_Pecah'];
            $InvNo_Pecah =  $data_q60['InvNo_Pecah'];

            //CUSTOMER INVOICE
            if ($TypeTransaksiFinInvTag == 'INV') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                tr_inv_hd
                                            SET
                                                StatusInvHd = 'e'
                                            WHERE
                                                StatusInvHd = 'd' AND
                                                IdInvHd = '$IdTransaksi' 
                                            ");
            } else if ($TypeTransaksiFinInvTag == 'MPO') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_material_payment
                                                SET
                                                    StatusMaterialPay = 'd',
                                                    NoReffBayar = '$IdNcbHd'
                                                WHERE
                                                    StatusMaterialPay = 'c' AND
                                                    IdPoHd = '$IdTransaksi'  AND
                                                    TypePayment = 5
                                                ");
            } else if ($TypeTransaksiFinInvTag == 'MPR') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_materialretur_payment
                                                SET
                                                    StatusMatReturPayment = 'd',
                                                    NoRefBayar = '$IdNcbHd'
                                                WHERE
                                                    StatusMatReturPayment = 'c' AND
                                                    IdPoReturHd = '$IdTransaksi'  AND
                                                    InvReturNo = '$InvNo_Pecah'
                                                ");
            } else if ($TypeTransaksiFinInvTag == 'SPR') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_alatretur_payment
                                                SET
                                                    StatusAlatReturPayment = 'd',
                                                    NoRefBayar = '$IdNcbHd'
                                                WHERE
                                                    StatusAlatReturPayment = 'c' AND
                                                    IdSpkReturHd = '$IdTransaksi'  AND
                                                    InvReturNo = '$InvNo_Pecah'
                                                ");
            }

            //asset disposal
            else if ($TypeTransaksiFinInvTag == 'ASD') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_asset_disposal_hd
                                                SET
                                                    StatusDisposalHd = 'f',
                                                    NoRefBayar = '$IdNcbHd'
                                                WHERE
                                                    StatusDisposalHd = 'e' AND
                                                    TransaksiNo = '$IdTransaksi'  AND
                                                    AccAction = '1'
                                                ");
            }

            //retur refund dp
            else if ($TypeTransaksiFinInvTag == 'SMA' or $TypeTransaksiFinInvTag == 'SBA' or $TypeTransaksiFinInvTag == 'SSA') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_sewaalat_payment
                                                SET
                                                    StatusSewaPay = 'd',
                                                    NoReffBayar = '$IdNcbHd'
                                                WHERE
                                                    StatusSewaPay = 'c' AND
                                                    IdSpkSewaHd = '$IdTransaksi'  AND
                                                    TipePembayaran = '5'
                                                ");
            }


            //material sales
            else if ($TypeTransaksiFinInvTag == 'IVM') {
                $q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_material_sales_hd
                                                SET
                                                    StatusSalesHd = 'g',
                                                    NoReffBayar = '$IdNcbHd'
                                                WHERE
                                                    StatusSalesHd = 'f' AND
                                                    IdSalesHd = '$IdTransaksi'
                                                ");
            }

            //other
            else {
                $q61 = true;
            }

            if ($q61 == true) {
                $Berhasil_q61++;
            }
        }

        if ($Jumlah_q60 ==   $Berhasil_q61) {
            ob_start();
            include "../AddNewInflow_View.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                    Payment  berhasil diposting. ',
                'html' => $html
            );
        } else {
            //ggal q60
            $gagal_q60 = mysqli_query($koneksi, "SELECT
                                    tr_invoice_inflow.NoTransaksi AS IdTransaksi,
                                    tr_invoice_inflow.TypeTransaksi AS TypeTransaksiFinInvTag,
                                    tr_invoice_inflow.IdProject AS IdProject_Pecah
                                FROM
                                    tr_ncb_dt,
                                    tr_invoice_inflow
                                WHERE
                                    tr_ncb_dt.IdNcbHd = '$IdNcbHd' AND
                                    tr_ncb_dt.TipeTrans in ('V','C') AND
                                    tr_ncb_dt.NoDetailTrans = tr_invoice_inflow.IdInvInf
                            ");

            while ($Datagagal_q60 = mysqli_fetch_assoc($gagal_q60)) {
                $IdTransaksi_gagal = $Datagagal_q60['IdTransaksi'];
                $TypeTransaksiFinInvTag_gagal = $Datagagal_q60['TypeTransaksiFinInvTag'];
                $IdProject_Pecah_gagal = $Datagagal_q60['IdProject_Pecah'];


                if ($TypeTransaksiFinInvTag_gagal == 'INV') {
                    $q61 = mysqli_query($koneksi, "UPDATE
                                                    tr_inv_hd
                                                SET
                                                    StatusInvHd = 'd'
                                                WHERE
                                                    StatusInvHd = 'e' AND
                                                    IdInvHd = '$IdTransaksi_gagal' 
                                                ");
                }
            }
        }
    } else {
        //jika tidak ada data Jumlah_q60
        $q61 = true;
        $Berhasil_q61 = 0;
    }
}
