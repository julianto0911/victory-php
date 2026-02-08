<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

$TglAwalFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglAwalFilter'])));
$TglAkhirFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhirFilter'])));
$KdCoaDetailFilter = mysqli_real_escape_string($koneksi, trim($_POST['c_KdCoaDetail']));


if ($TglAwalFilter != '--' and $TglAkhirFilter != '--' and $KdCoaDetailFilter != '') {
    //mengecek data sebelumbtya
    $q0 = mysqli_query($koneksi, "SELECT
                                    tr_gl_dt.KdCoaDetail AS KdCoaDetail_All,
                                    mscoa4_detail.NmCoaDetail AS NmCoaDetail_All
                                FROM
                                    tr_gl_hd,
                                    tr_gl_dt,
                                    mscoa4_detail
                                WHERE
                                    tr_gl_hd.IdGLHd = tr_gl_dt.IdGlHd AND
                                    tr_gl_dt.KdCoaDetail like '$KdCoaDetailFilter' AND
                                    mscoa4_detail.KdCoaDetail = tr_gl_dt.KdCoaDetail AND
                                    tr_gl_hd.StatusGlHd = 'c'
                                GROUP BY
                                    tr_gl_dt.KdCoaDetail
                                ");
    $ada_q0 = mysqli_num_rows($q0);



    if ($ada_q0 > 0) {
?>
        <div id="ResultId">
            <div class="card">
                <div class="card-body">
                    <table class="table table-sm table-hover" style="width: 100%;" id="TableGlId">
                        <thead>
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            //========> MENGAMBIL KD COA
                            while ($data_q0 = mysqli_fetch_assoc($q0)) {
                                $KdCoaDetail_All = $data_q0['KdCoaDetail_All'];
                                $NmCoaDetail_All = $data_q0['NmCoaDetail_All'];
                            ?>
                                <tr class="text-bold bg-warning">
                                    <td>#</td>
                                    <td><?php echo $KdCoaDetail_All; ?></td>
                                    <td><?php echo $NmCoaDetail_All; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>

                                <tr class="text-bold">
                                    <td>No</td>
                                    <td>Date</td>
                                    <td>Project</td>
                                    <td>Acc</td>
                                    <td>Acc Name</td>
                                    <td>Vendor/Customers</td>
                                    <td>Description</td>
                                    <td>Journal No</td>
                                    <td>SPK/PO/Transc Id</td>
                                    <td>Voucher</td>
                                    <td>Inv No</td>
                                    <td class="text-right">Debit</td>
                                    <td class="text-right">Credit</td>
                                </tr>

                                <?php

                                //===> MENGAMBIL SALDO AWAL DEBET
                                $q3 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_gl_dt.NilaiDt) AS SA_Debit
                                                                    FROM
                                                                        tr_gl_hd,
                                                                        tr_gl_dt,
                                                                        mscoa4_detail
                                                                    WHERE
                                                                        tr_gl_hd.TglGlHd < '$TglAwalFilter' AND
                                                                        tr_gl_hd.IdGLHd = tr_gl_dt.IdGlHd AND
                                                                        tr_gl_dt.KdCoaDetail = '$KdCoaDetail_All' AND
                                                                        mscoa4_detail.KdCoaDetail = tr_gl_dt.KdCoaDetail AND
                                                                        tr_gl_dt.Posisi = 'D' AND
                                                                        tr_gl_hd.StatusGlHd = 'c'
                                                                    ");
                                $data_q3 = mysqli_fetch_assoc($q3);
                                $SA_Debit_Cek = $data_q3['SA_Debit'];

                                if ($SA_Debit_Cek == '') {
                                    $SA_Debit = 0;
                                } else {
                                    $SA_Debit =  $SA_Debit_Cek;
                                }

                                //===> MENGAMBIL SALDO AWAL CREDIT
                                $q4 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_gl_dt.NilaiDt) AS SA_Credit
                                                                    FROM
                                                                        tr_gl_hd,
                                                                        tr_gl_dt,
                                                                        mscoa4_detail
                                                                    WHERE
                                                                        tr_gl_hd.TglGlHd < '$TglAwalFilter' AND
                                                                        tr_gl_hd.IdGLHd = tr_gl_dt.IdGlHd AND
                                                                        tr_gl_dt.KdCoaDetail = '$KdCoaDetail_All' AND
                                                                        mscoa4_detail.KdCoaDetail = tr_gl_dt.KdCoaDetail AND
                                                                        tr_gl_dt.Posisi = 'C' AND
                                                                        tr_gl_hd.StatusGlHd = 'c'
                                                                    ");
                                $data_q4 = mysqli_fetch_assoc($q4);
                                $SA_Credit_Cek = $data_q4['SA_Credit'];

                                if ($SA_Credit_Cek == '') {
                                    $SA_Credit = 0;
                                } else {
                                    $SA_Credit =  $SA_Credit_Cek;
                                }

                                $TotalSaldoAwalCek = $SA_Debit - $SA_Credit; //nilai sebenearnya

                                if ($TotalSaldoAwalCek >= 0) {
                                    $TotalSaldoAwalCekPositive = $TotalSaldoAwalCek;
                                    $GtSa_d = $TotalSaldoAwalCekPositive;
                                    $GtSa_c = 0;
                                } else {
                                    $TotalSaldoAwalCekPositive = 0 - $TotalSaldoAwalCek;
                                    $GtSa_d = 0;
                                    $GtSa_c = $TotalSaldoAwalCekPositive;
                                }

                                if (strpos($TotalSaldoAwalCekPositive, ".") !== false) {
                                    // Is float
                                    $decimalSaPosTampil = strlen($TotalSaldoAwalCekPositive) - (strpos($TotalSaldoAwalCekPositive, ".") + 1);
                                } else {
                                    // Is integer == no decimals
                                    $decimalSaPosTampil = 0;
                                }

                                $TotalSaldoAwalCekPositiveTampil =  number_format($TotalSaldoAwalCekPositive,2);


                                ?>
                                <tr>
                                    <td>0</td>
                                    <td><?php echo DateToIndo($TglAwalFilter); ?></td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>Opening Balance</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td class="text-right">
                                        <?php
                                        if ($TotalSaldoAwalCek > 0) {
                                            echo $TotalSaldoAwalCekPositiveTampil;
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td class="text-right">
                                        <?php
                                        if ($TotalSaldoAwalCek < 0) {
                                            echo $TotalSaldoAwalCekPositiveTampil;
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                </tr>

                                <?php
                                //========> MENGAMBOL DETAIL TRANSAIKSI
                                $NoDetail = 1;
                                $Gt_Debit = 0;
                                $Gt_Credit = 0;
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                tr_gl_hd.IdGlHd,
                                                                tr_gl_dt.IdProject,
                                                                tr_gl_dt.Posisi,
                                                                tr_gl_dt.NilaiDt,
                                                                tr_gl_dt.NoRefDt,
                                                                tr_gl_dt.KetGlDt,
                                                                tr_gl_hd.KetGlHd,
                                                                tr_gl_hd.NoRef AS NoRefHd,
                                                                tr_gl_hd.TglGlHd,
                                                                tr_project.IdProject,
                                                                tr_project.NmProject
                                                            FROM
                                                                tr_gl_hd,
                                                                tr_gl_dt,
                                                                mscoa4_detail,
                                                                tr_project
                                                            WHERE
                                                                tr_gl_hd.TglGlHd >= '$TglAwalFilter' AND
                                                                tr_gl_hd.TglGlHd <= '$TglAkhirFilter' AND
                                                                tr_gl_hd.IdGLHd = tr_gl_dt.IdGlHd AND
                                                                tr_gl_dt.KdCoaDetail = '$KdCoaDetail_All' AND
                                                                mscoa4_detail.KdCoaDetail = tr_gl_dt.KdCoaDetail AND
                                                                tr_gl_dt.IdProject = tr_project.IdProject AND
                                                                tr_gl_hd.StatusGlHd = 'c'
                                                            ORDER BY
                                                                tr_gl_hd.TglGlHd
                                                        ");
                                                        
                                while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                    $IdGlHd = $data_q2['IdGlHd'];
                                    $IdProject = $data_q2['IdProject'];
                                    $Posisi = $data_q2['Posisi'];
                                    $NoRefDt = $data_q2['NoRefDt'];
                                    $KetGlDt = $data_q2['KetGlDt'];
                                    $KetGlHd = $data_q2['KetGlHd'];
                                    $NoRefHd  = $data_q2['NoRefHd'];
                                    $TglGlHd = $data_q2['TglGlHd'];

                                    $IdProject =  $data_q2['IdProject'];
                                    $NmProject =  $data_q2['NmProject'];

                                    $NilaiDt = $data_q2['NilaiDt'];
                                    if (strpos($NilaiDt, ".") !== false) {
                                        // Is float
                                        $decimalsNilaiDt = strlen($NilaiDt) - (strpos($NilaiDt, ".") + 1);
                                    } else {
                                        // Is integer == no decimals
                                        $decimalsNilaiDt = 0;
                                    }

                                    $NilaiDtTampil =  number_format($NilaiDt, 2);

                                    //gt
                                    if ($Posisi == 'D') {
                                        $Gt_Debit = $Gt_Debit + $NilaiDt;
                                    } else if ($Posisi == 'C') {
                                        $Gt_Credit = $Gt_Credit + $NilaiDt;
                                    }

                                    $TypeTransaksi = substr($NoRefHd, 4, 3);
                                    $TypeKeterangan = substr($KetGlHd, 4, 3);
                                    
                                    if ($TypeTransaksi == 'VCR') {
                                        $NmTtansaksi = 'Pembayaran';
                                        $NoPoSpk = '-';

                                        if ($TypeKeterangan == 'NCB') {
                                            $NoVoucher = '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $KetGlHd) . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';

                                            //from tagihan
                                            $q000 = mysqli_query($koneksi, "SELECT
                                                                                tr_ncb_hd.IdSupplier AS IdLawanTransaksiCek
                                                                            FROM
                                                                                tr_ncb_hd
                                                                            WHERE
                                                                                tr_ncb_hd.IdMsVoucher = '$NoRefHd' 
                                                                            ");

                                            $data_q000 = mysqli_fetch_assoc($q000);
                                            $IdLawanTransaksiCek = $data_q000['IdLawanTransaksiCek'];

                                                if (is_numeric($IdLawanTransaksiCek)) {
                                                    $q100 = mysqli_query($koneksi, "SELECT
                                                                                        tr_ncb_hd.IdSupplier AS IdLawanTransaksi,
                                                                                        ms_supplier.NmSupplier AS NmLawanTransaksi
                                                                                    FROM
                                                                                        tr_ncb_hd,
                                                                                        ms_supplier
                                                                                    WHERE
                                                                                        tr_ncb_hd.IdMsVoucher = '$NoRefHd' AND
                                                                                        tr_ncb_hd.IdSupplier = ms_supplier.IdSupplier 
                                                                                    ");
                                                    
                                                } else {
                                                    $q100 = mysqli_query($koneksi, "SELECT
                                                                                        tr_ncb_hd.IdSupplier AS IdLawanTransaksi,
                                                                                        ms_mandor.NmMandor AS NmLawanTransaksi
                                                                                    FROM
                                                                                        tr_ncb_hd,
                                                                                        ms_mandor
                                                                                    WHERE
                                                                                        tr_ncb_hd.IdMsVoucher = '$NoRefHd' AND
                                                                                        tr_ncb_hd.IdSupplier = ms_mandor.IdMandor 
                                                                                    ");
                                                    
                                                    
                                                }
                                        } 
                                        
                                        else if ($TypeKeterangan == 'TCB') {
                                            $NoVoucher = '<a href="Pages/Finance/Report/PrintVoucher?' . ('detail_1=' . $NoRefHd . '&detail_2=3') . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';

                                            //from petty cas
                                            $q100 = mysqli_query($koneksi, "SELECT
                                                                                tr_finance_invtagihan.IdSupplier AS IdLawanTransaksi
                                                                            FROM
                                                                                tr_finance_invtagihan
                                                                            WHERE
                                                                                tr_finance_invtagihan.IdVoucherHd = '$NoRefHd' 
                                                                            ");
                                        }
                                        
                                        
                                    } 
                                    else if ($TypeTransaksi == 'NCI') {
                                        $NmTtansaksi = 'Internal Flow';
                                    } else if ($TypeTransaksi == 'INV') {
                                        $NmTtansaksi = 'Inflow from Invoice';
                                    } else if ($TypeTransaksi == 'MVB') {
                                        $NmTtansaksi = 'Manual Bills';
                                        $NoVoucher = '-';
                                        $NoPoSpk = '<a href="media?page=d241&' . ('detail_1=1&detail_2=' . $NoRefHd) . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';

                                        $q100 = mysqli_query($koneksi, "SELECT
                                                                            tr_manualbill.IdSupplier AS IdLawanTransaksi,
                                                                            ms_supplier.NmSupplier AS NmLawanTransaksi,
                                                                            tr_manualbill.InvNo
                                                                        FROM
                                                                            tr_manualbill,
                                                                            ms_supplier
                                                                        WHERE
                                                                            tr_manualbill.IdMvb = '$NoRefHd' AND
                                                                            ms_supplier.IdSupplier = tr_manualbill.IdSupplier 
                                                                        ");

                                    } else if ($TypeTransaksi == 'MPO') {
                                        $NmTtansaksi = 'Material Transaction';
                                        $NoVoucher = '-';
                                        $NoPoSpk = '<a href="media?page=J201&' . ('detail_1=' . $IdProject . '&detail_2=' . $NoRefHd . '&detail_3=Purchasing&detail_4=0') . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';


                                        $q100 = mysqli_query($koneksi, "SELECT
                                                                            tr_po_hd.IdSupplier AS IdLawanTransaksi,
                                                                            ms_supplier.NmSupplier AS NmLawanTransaksi
                                                                        FROM
                                                                            tr_po_hd,
                                                                            ms_supplier
                                                                        WHERE
                                                                            tr_po_hd.IdPoHd = '$NoRefHd' AND
                                                                            ms_supplier.IdSupplier = tr_po_hd.IdSupplier 
                                                                        ");
                                    } else if ($TypeTransaksi == 'GRN') {
                                        $NmTtansaksi = 'Penerimaan material di gudang';
                                        $NoPoSpk = '<a href="media?page=c227&' . ('detail_1=' . $IdProject . '&detail_2=2&detail_5=0&detail_6=' . $NoRefHd) . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';
                                        $NoVoucher = '-';

                                        $q100 = mysqli_query($koneksi, "SELECT
                                                                            tr_gr_hd.IdSupplier AS IdLawanTransaksi,
                                                                            ms_supplier.NmSupplier AS NmLawanTransaksi
                                                                        FROM
                                                                            tr_gr_hd,
                                                                            ms_supplier
                                                                        WHERE
                                                                            tr_gr_hd.IdGrHd = '$NoRefHd' AND
                                                                            ms_supplier.IdSupplier = tr_gr_hd.IdSupplier 
                                                                        ");
                                    } else if ($TypeTransaksi == 'GRA') {
                                        $NmTtansaksi = 'Alat Receiving';
                                        $NoPoSpk = '<a href="media?page=c320&' . ('detail_1='.$IdProject.'&detail_2=6&detail_5=0&detail_6=' . $NoRefHd) . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';

                                    } else if ($TypeTransaksi == 'SOP') {
                                        $NmTtansaksi = 'Pengeluaran Material Gudang';
                                        $NoVoucher = '-';
                                        $NoPoSpk = '<a href="media?page=c222&' . ('detail_1=' . $IdProject . '&detail_2=2&detail_5=0&detail_6=' . $NoRefHd) . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';
                                    } else if ($TypeTransaksi == 'RPL') {
                                        $NmTtansaksi = 'Retur Material Gudang';
                                    } else if ($TypeTransaksi == 'MPR') {
                                        $NmTtansaksi = 'Retur PO Material';
                                    } else if ($TypeTransaksi == 'DPO') {
                                        $NmTtansaksi = 'Material Direct Purchase';
                                    } else if ($TypeTransaksi == 'SBA') {
                                        $NmTtansaksi = 'Pembelian Asset';
                                        $NoPoSpk = '<a href="media?page=c297&' . ('detail_1=' . $NoRefHd . '&detail_2=' . $IdProject . '&detail_3=AdminHo&detail_4=0&detail_5=4') . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';
                                        $NoVoucher = '-';

                                        $q100 = mysqli_query($koneksi, "SELECT
                                                                            tr_spk_alatbeli_hd.IdSupplier AS IdLawanTransaksi,
                                                                            ms_supplier.NmSupplier AS NmLawanTransaksi
                                                                        FROM
                                                                            tr_spk_alatbeli_hd,
                                                                            ms_supplier
                                                                        WHERE
                                                                            tr_spk_alatbeli_hd.IdSpkAlatbeliHd = '$NoRefHd' AND
                                                                            ms_supplier.IdSupplier = tr_spk_alatbeli_hd.IdSupplier 
                                                                        ");
                                    } else if ($TypeTransaksi == 'SSA') {
                                        $NmTtansaksi = 'Sewa Alat';
                                        $NoPoSpk = '<a href="media?page=C287&' . ('detail_1=' . $NoRefHd . '&detail_2=' . $IdProject . '&detail_3=AdminHo&detail_4=0&detail_5=4') . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';
                                        $NoVoucher = '-';

                                        $q100 = mysqli_query($koneksi, "SELECT
                                                                            tr_spk_finalsewaalat_hd.IdSupplier AS IdLawanTransaksi,
                                                                            ms_supplier.NmSupplier AS NmLawanTransaksi
                                                                        FROM
                                                                            tr_spk_finalsewaalat_hd,
                                                                            ms_supplier
                                                                        WHERE
                                                                            tr_spk_finalsewaalat_hd.IdSpkSewaHd = '$NoRefHd' AND
                                                                            ms_supplier.IdSupplier = tr_spk_finalsewaalat_hd.IdSupplier 
                                                                        ");
                                    } else if ($TypeTransaksi == 'SMA') {
                                        $NmTtansaksi = 'Service and maintainance alat';
                                        $NoPoSpk = '<a href="media?page=c293&' . ('detail_1=' . $NoRefHd . '&detail_2=' . $IdProject . '&detail_3=AdminHo&detail_4=0&detail_5=4') . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';
                                        $NoVoucher = '-';

                                        $q100 = mysqli_query($koneksi, "SELECT
                                                                            tr_spk_maintainalat_hd.IdSupplier AS IdLawanTransaksi,
                                                                            ms_supplier.NmSupplier AS NmLawanTransaksi
                                                                        FROM
                                                                            tr_spk_maintainalat_hd,
                                                                            ms_supplier
                                                                        WHERE
                                                                            tr_spk_maintainalat_hd.IdSpkMainAlatHd = '$NoRefHd' AND
                                                                            ms_supplier.IdSupplier = tr_spk_maintainalat_hd.IdSupplier 
                                                                        ");
                                    } else if ($TypeTransaksi == 'SPS') {
                                        $NmTtansaksi = 'Transaksi subkontraktor';
                                        $NoVoucher = '-';
                                        $NoPoSpk = '<a href="media?page=s301&' . ('detail_1=' . $IdProject . '&detail_2=' . $NoRefHd . '&detail_3=Purchasing&detail_4=0') . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';

                                        $q100 = mysqli_query($koneksi, "SELECT
                                                                            tr_spk_subkon_hd.IdSupplier AS IdLawanTransaksi,
                                                                            ms_supplier.NmSupplier AS NmLawanTransaksi
                                                                        FROM
                                                                            tr_spk_subkon_hd,
                                                                            ms_supplier
                                                                        WHERE
                                                                            tr_spk_subkon_hd.IdSpkSubkonHd = '$NoRefHd' AND
                                                                            tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier 
                                                                        ");
                                    } else if ($TypeTransaksi == 'SPU') {
                                        $NmTtansaksi = 'Transaksi Mandor Borong';
                                        $NoVoucher = '-';
                                        $NoPoSpk = '<a href="media?page=c268&' . ('detail_1=' . $IdProject . '&detail_2=' . $NoRefHd . '&detail_3=Purchasing&detail_4=0') . '" style="color: aqua"  target="new" >' . $NoRefHd . '</a>';

                                        $q100 = mysqli_query($koneksi, "SELECT
                                                                            tr_spk_upah_hd.IdMandor AS IdLawanTransaksi,
                                                                            ms_mandor.NmMandor AS NmLawanTransaksi
                                                                        FROM
                                                                            tr_spk_upah_hd,
                                                                            ms_mandor
                                                                        WHERE
                                                                            tr_spk_upah_hd.IdSpkUpahHd = '$NoRefHd' AND
                                                                            tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor 
                                                                        ");
                                    
                                        
                                        
                                    } 
                                    else if ($TypeTransaksi == 'VAT') {
                                        $NmTtansaksi = 'SPT Masa';
                                         $NoVoucher = '-';
                                         $NoPoSpk = $NoRefHd;
                                    }
                                    
                                    else {
                                        $NmTtansaksi = '<div class="text-danger">Check KetGlHd</div>';
                                    }

                                    //LAWAN TRANSAKSI
                                    $data_q100 = mysqli_fetch_assoc($q100);
                                    $IdLawanTransaksi = $data_q100['IdLawanTransaksi'];
                                    //$InvNoCek = $data_q100['InvNo'];


                                    
                                    if (strpos($IdLawanTransaksi, ',') !== false) {
                                        $NmLawanTransaksi = 'Petty Cash';
                                        $GabLawanTrans = $NmLawanTransaksi;
                                    } else {
                                        $NmLawanTransaksi = $data_q100['NmLawanTransaksi'];
                                        $GabLawanTrans = $IdLawanTransaksi . '-' . $NmLawanTransaksi;
                                    }


                

                                    if (($TypeTransaksi == 'VCR' and $TypeKeterangan != 'TCB') or $TypeTransaksi == 'MVB') {
                                        $InvNo = $data_q100['InvNo'];
                                    } else {
                                        $InvNo = '-';
                                    }


                                ?>
                                    <tr>
                                        <td>
                                            <?php echo $NoDetail; ?>
                                        </td>
                                        <td><?php echo datetoindo($TglGlHd); ?></td>
                                        <td><?php echo $IdProject . ' - ' . $NmProject; ?></td>
                                        <td><?php echo $KdCoaDetail_All; ?></td>
                                        <td><?php echo $NmCoaDetail_All; ?></td>
                                        <td>
                                            <?php echo $GabLawanTrans; ?>
                                        </td>
                                        <td><?php echo $NmTtansaksi; ?></td>
                                        <td>
                                            <a href="Pages/Report/Accounting/GeneralLedger/Detail/Journal.php?<?php echo ('detail_1=' . $IdGlHd); ?>" target="new" style="color: aqua"><?php echo $IdGlHd; ?></a>
                                        </td>
                                        <td>
                                            <?php echo $NoPoSpk; ?>
                                        </td>
                                        <td><a style="color: aqua"><?php echo $NoVoucher; ?></a></td>
                                        <td>
                                            <?php echo $InvNo; ?>
                                        </td>
                                        <td class="text-right">
                                            <?php
                                            if ($Posisi == 'D') {
                                                echo $NilaiDtTampil;
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-right">
                                            <?php
                                            if ($Posisi == 'C') {
                                                echo $NilaiDtTampil;
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                    $NoDetail++;
                                }


                                //GRAND TOTAL
                                $GrandTotalDebit = $Gt_Debit + $GtSa_d;
                                if (strpos($GrandTotalDebit, ".") !== false) {
                                    // Is float
                                    $decimalsGrandTotalDebit = strlen($GrandTotalDebit) - (strpos($GrandTotalDebit, ".") + 1);
                                } else {
                                    // Is integer == no decimals
                                    $decimalsGrandTotalDebit = 0;
                                }

                                $GrandTotalDebitTampil =  number_format($GrandTotalDebit, 2);

                                $GrandTotalCredit =  $Gt_Credit + $GtSa_c;
                                if (strpos($GrandTotalCredit, ".") !== false) {
                                    // Is float
                                    $decimalsGrandTotalCredit = strlen($GrandTotalCredit) - (strpos($GrandTotalCredit, ".") + 1);
                                } else {
                                    // Is integer == no decimals
                                    $decimalsGrandTotalCredit = 0;
                                }

                                $GrandTotalCreditTampil =  number_format($GrandTotalCredit, 2);
                                
                                
                                $GtAllCek = $GrandTotalDebit - $GrandTotalCredit;
                                
                                if($GtAllCek >0){
                                    $GtAll = $GtAllCek;
                                    $GtAllTampilDebt =  number_format($GtAll, 2);
                                    $GtAllTampilCredit =  '-';
                                }else {
                                    $GtAll = 0-$GtAllCek;
                                    $GtAllTampilCredit =  number_format($GtAll, 2);
                                    $GtAllTampilDebt =  '-';
                                }
                                
                                $GtAllTampil =  number_format($GtAll, 2);

                                ?>
                                <tr class="text-bold text-right text-warning">
                                    <td class="text-left">TOTAL</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><?php echo $GrandTotalDebitTampil; ?></td>
                                    <td><?php echo $GrandTotalCreditTampil; ?></td>
                                </tr>
                                <tr class="text-bold text-right text-warning">
                                    <td  class="text-left">BALANCE</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td><?php echo $GtAllTampilDebt; ?></td>
                                    <td><?php echo $GtAllTampilCredit; ?></td>
                                </tr>
                                <tr>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>

                    <script>
                        $(function() {
                            $("#TableGlId").DataTable({
                                "paging": false,
                                "lengthChange": true,
                                "searching": true,
                                "ordering": false,
                                "info": false,
                                "autoWidth": true,
                                "responsive": true,
                                "buttons": ["copy", "csv", "excel", "pdf", "print"]
                            }).buttons().container().appendTo('#TableGlId_wrapper .col-md-6:eq(0)');

                            $("#loaderIcon-Broker").hide();
                        });
                    </script>

                </div>
            </div>
        </div>


    <?php
    } else {
        echo '<div class="error-content text-center">';
        echo  '<br><br>';
        echo  '<h3><i class="fas fa-exclamation-triangle text-warning"></i> No Data Found</h3>';
        echo '<p>Please Check your filter field.</p>';
        echo '</div>';

    ?>
        <script>
            $("#loaderIcon-Broker").hide();
        </script>
<?php
    }
}
