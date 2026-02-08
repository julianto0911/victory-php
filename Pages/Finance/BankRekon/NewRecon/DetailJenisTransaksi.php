<?php session_start(); ?>
<div id="ManyGlToStateDiv">
    <?php
    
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

    //content
    $JenisTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['JenisTransaksi']));  //1 = Tampilkan Yang Nominal Sesuai; 2=Tampilkan Semua
    $KdCoaDetailManualForm = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetailManualForm']));
    $TglAwalManualForm = mysqli_real_escape_string($koneksi, trim($_POST['TglAwalManualForm']));
    $TglAkhirManualForm = mysqli_real_escape_string($koneksi, trim($_POST['TglAkhirManualForm']));
    $Posisi_ManualForm = mysqli_real_escape_string($koneksi, trim($_POST['Posisi_Statement']));


    $JumlahRekorKataManualForm = mysqli_real_escape_string($koneksi, trim($_POST['JumlahRekorKataManualForm']));
    
    /*
    $JumlahRekorKataManualFormKotor1 = trim(preg_replace("/[^0-9,]/", "", $JumlahRekorKataManualFormKotor), ".,");
    $JumlahRekorKataManualForm = trim(preg_replace("/[,]/", ".", $JumlahRekorKataManualFormKotor1), ".,");
    */

    if ($JenisTransaksi == 1) {
        $RupiahCari = $JumlahRekorKataManualForm;
    } else {
        $RupiahCari = '%';
    }

    //echo '$RupiahCari = ' . $RupiahCari . '<br>';

    /*
    echo 'Posisi_ManualForm = ' . $Posisi_ManualForm . '<br>';
    echo 'JenisTransaksi = ' . $JenisTransaksi . '<br>';
    echo 'KdCoaDetailManualForm = ' . $KdCoaDetailManualForm . '<br>';
    echo 'TglAwalManualForm = ' . $TglAwalManualForm . '<br>';
    echo 'TglAkhirManualForm = ' . $TglAkhirManualForm . '<br>';
    echo 'JumlahRekorKataManualForm = ' . $JumlahRekorKataManualForm . '<br>';
    echo 'RupiahCari = ' . $RupiahCari . '<br>';
    echo '<br>';
    */

    echo '<table class="table table-sm table-hover" style="width: 100%;">';
    echo '<tr>';
    echo '<th>ID</th>';
    echo '<th>Statement Date</th>';
    echo '<th  class= "col-sm-6">Statement Desc</th>';
    echo '<th class = "text-center">Posision</th>';
    echo '<th class="text-right">Amount</th>';
    echo '<th class= "text-right">Select</th>';
    echo '</tr>';

    //====> MENGAMIL DATA DARI GL YANG BELUM PERNAH DIPAKAI DI di posisi yg sama
    $NoUrut = 1;
    $q1 = mysqli_query($koneksi, "SELECT
                                    tr_gl_hd.IdGlHd AS IdGlHd_Manual,
                                    tr_gl_dt.IdGlDt AS IdGlDt_Manual,
                                    tr_gl_dt.Posisi AS Posisi_Manual,
                                    tr_gl_dt.NilaiDt AS NilaiDt_Manual,
                                    tr_gl_hd.TglGlHd AS TglGlHd_Manual,
                                    tr_gl_hd.NoRef AS NoRef_Manual,
                                    tr_gl_hd.KetGlHd AS KetGlHd_Manual
                                FROM
                                    tr_gl_hd,
                                    tr_gl_dt
                                WHERE
                                    tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                    tr_gl_hd.TglGlHd BETWEEN '$TglAwalManualForm' AND '$TglAkhirManualForm' AND
                                    tr_gl_dt.KdCoaDetail = '$KdCoaDetailManualForm' AND
                                    tr_gl_dt.NilaiDt like '$RupiahCari' AND
                                    tr_gl_dt.Posisi = '$Posisi_ManualForm'
                                ORDER BY
                                    tr_gl_hd.TglGlHd
                                ");
    while ($data_q1 = mysqli_fetch_assoc($q1)) {
        $IdGlHd_Manual = $data_q1['IdGlHd_Manual'];
        $IdGlDt_Manual = $data_q1['IdGlDt_Manual'];
        $Posisi_Manual = $data_q1['Posisi_Manual'];
        $NilaiDt_Manual = $data_q1['NilaiDt_Manual'];
        $NoRef_Manual = $data_q1['NoRef_Manual'];
        $KetGlHd_Manual = $data_q1['KetGlHd_Manual'];
        $TglGlHd_Manual = $data_q1['TglGlHd_Manual'];

        if ($Posisi_Manual == 'D') {
            $PosisiKata = '<span class="badge badge-success text-sm col-sm">IN</span>';
        } else {
            $PosisiKata = '<span class="badge badge-danger text-sm col-sm">OUT</span>';
        }


        //buang data yang sudah ada di tr_rekon_rekor
        $q2 = mysqli_query($koneksi, "SELECT
                                        IdRekonGldt AS IdRekonRekorDt
                                    FROM
                                        tr_rekon_gldt
                                    WHERE
                                        IdGlDt = '$IdGlDt_Manual'
                                ");
        $ada_q2 = mysqli_num_rows($q2);

        if ($ada_q2 == 0) {
            $TipeTrans_Left = substr($NoRef_Manual, 4, 3);

            //MANUAL BILLS
            if ($TipeTrans_Left == 'MVB') {
                $Ket_Left = 'Pembayaran ';
                $q100 = mysqli_query($koneksi, "SELECT
                                                            tr_finance_invtagihan.IdTransaksi AS IdTransaksi_Left,
                                                            tr_ncb_hd.IdSupplier AS IdSupplier_Left,
                                                            tr_finance_invtagihan.InvNo AS InvNo_Left
                                                        FROM
                                                            tr_manualbill,
                                                            tr_ncb_hd,
                                                            tr_finance_invtagihan
                                                        WHERE
                                                            tr_manualbill.IdMvb = '$NoRef_Manual' AND
                                                            tr_manualbill.NoReffBayar = tr_ncb_hd.IdNcbHd AND
                                                            tr_finance_invtagihan.IdTransaksi = tr_manualbill.IdMvb
                                                        ");

                $data_q100 = mysqli_fetch_assoc($q100);
                $IdTransaksi_Left = $data_q100['IdTransaksi_Left'];
                $IdSupplier_Left = $data_q100['IdSupplier_Left'];
                $InvNo_Left = $data_q100['InvNo_Left'];
            }

            //VOUCHER OUT
            else if ($TipeTrans_Left == 'VCR') {
                $Ket_Left = 'Pembayaran ';
                $q100 = mysqli_query($koneksi, "SELECT
                                                tr_ncb_hd.IdSupplier AS IdSupplier_Left,
                                                tr_ncb_dt.TipeTrans AS TipeDt_Left,
                                                tr_ncb_dt.NoDetailTrans AS NoDetailTrans_Left
                                            FROM
                                                tr_ncb_hd,
                                                tr_ncb_dt
                                            WHERE
                                                tr_ncb_hd.IdMsVoucher = '$NoRef_Manual' AND
                                                tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd 
                                            ");

                $data_q100 = mysqli_fetch_assoc($q100);
                $TipeDt_Left = $data_q100['TipeDt_Left'];
                $NoDetailTrans_Left = $data_q100['NoDetailTrans_Left'];
                $IdSupplier_Left = $data_q100['IdSupplier_Left'];

                if ($TipeDt_Left == 'E') {
                    $IdTransaksi_Left = $NoDetailTrans_Left;
                    $InvNo_Left = '';
                } else {
                    $q103 = mysqli_query($koneksi, "SELECT
                                                                tr_finance_invtagihan.IdTransaksi AS IdTransaksi_Left,
                                                                tr_finance_invtagihan.InvNo AS InvNo_Left
                                                            FROM
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                tr_finance_invtagihan.IdFinInvTag = '$NoDetailTrans_Left'
                                                            ");

                    $data_q103 = mysqli_fetch_assoc($q103);

                    $IdTransaksi_Left = $data_q103['IdTransaksi_Left'];
                    $InvNo_Left = $data_q103['InvNo_Left'];
                }
            }

            //CASH IN TRANSIT
            else if ($TipeTrans_Left == 'NCI') {
                $Ket_Left = 'Pindah Buku ';

                $q100 = mysqli_query($koneksi, "SELECT
                                                            CashBankTujuan,
                                                            CashBankTujuanDetail
                                                        FROM
                                                            tr_internaltransfer
                                                        WHERE
                                                            tr_internaltransfer.IdIntTrans = '$NoRef_Manual' 
                                                        ");
                $data_q100 = mysqli_fetch_assoc($q100);
                $CashBankTujuan = $data_q100['CashBankTujuan'];
                $CashBankTujuanDetail = $data_q100['CashBankTujuanDetail'];

                //echo 'CashBankTujuan = ' . $CashBankTujuan;
                //echo 'CashBankTujuanDetail = ' . $CashBankTujuanDetail;

                if ($CashBankTujuan == 'bank') {
                    $q102 = mysqli_query($koneksi, "SELECT
                                                                NoRekening,
                                                                KetMsBank
                                                            FROM
                                                                ms_bank
                                                            WHERE
                                                                IdMsBank = '$CashBankTujuanDetail'
                                                        ");
                    $data_q102 = mysqli_fetch_assoc($q102);
                    $NoRekening = $data_q102['NoRekening'];
                    $KetMsBank = $data_q102['KetMsBank'];

                    $NmBank_Left = $KetMsBank . ' - ' . $NoRekening;
                }

                $IdTransaksi_Left  = $NoRef_Left;
                $InvNo_Left = '';
            }

            //FROM INFLOW VOUCHER VIN
            else if ($TipeTrans_Left == 'VIN') {
                $Ket_Left = 'Penerimaan ';

                $q100 = mysqli_query($koneksi, "SELECT
                                                        tr_ncb_hd.IdSupplier AS IdSupplier_Left,
                                                        tr_ncb_dt.TipeTrans AS TipeDt_Left,
                                                        tr_ncb_dt.NoDetailTrans AS NoDetailTrans_Left,
                                                        tr_invoice_inflow.NoTransaksi AS IdTransaksi_Left,
                                                        tr_invoice_inflow.InvNo AS InvNo_Left
                                                    FROM
                                                        tr_ncb_hd,
                                                        tr_ncb_dt,
                                                        tr_invoice_inflow
                                                    WHERE
                                                        tr_ncb_hd.IdMsVoucher = '$NoRef_Manual' AND
                                                        tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                        tr_ncb_dt.NoDetailTrans = tr_invoice_inflow.IdInvInf
                                                    ");

                $data_q100 = mysqli_fetch_assoc($q100);
                $TipeDt_Left = $data_q100['TipeDt_Left'];
                $NoDetailTrans_Left = $data_q100['NoDetailTrans_Left'];
                $IdSupplier_Left = $data_q100['IdSupplier_Left'];

                $IdTransaksi_Left = $data_q100['IdTransaksi_Left'];
                $InvNo_Left = $data_q100['InvNo_Left'];
            }

            //JURNAL MANUAL
            else {
                $Ket_Left = 'Manual Journal ';
                $IdSupplier_Left = '';
                $InvNo_Left = ucwords($KetGlHd_Left);
                $IdTransaksi_Left = $IdGlHd_Left;
            }



            //supplier
            if (is_numeric($IdSupplier_Left)) {
                $q101 = mysqli_query($koneksi, "SELECT
                                                            NmSupplier AS NmSupplier_Left
                                                        FROM
                                                            ms_supplier
                                                        WHERE
                                                            IdSupplier = '$IdSupplier_Left'
                                                    ");
            } else {
                if ($TipeTrans_Left == 'VIN') {
                    $q101 = mysqli_query($koneksi, "SELECT
                                                            NmCustomer AS NmSupplier_Left
                                                        FROM
                                                            ms_customer
                                                        WHERE
                                                            IdCustomer = '$IdSupplier_Left'
                                                    ");
                } else {
                    if (strpos($IdSupplier_Left, ',') !== false) {
                        $q101 = false;
                    } else {
                        $q101 = mysqli_query($koneksi, "SELECT
                                                            NmMandor AS NmSupplier_Left
                                                        FROM
                                                            ms_mandor
                                                        WHERE
                                                            IdMandor = '$IdSupplier_Left'
                                                    ");
                    }
                }
            }

            if ($q101 == true) {
                if ($TipeTrans_Left == 'NCI') {
                    $NmSupplier_Left = $NmBank_Left;
                } else if ($TipeTrans_Left == '') {
                    $NmSupplier_Left = '';
                } else {
                    $data_q101 = mysqli_fetch_assoc($q101);
                    $NmSupplier_Left = $data_q101['NmSupplier_Left'];
                }
            } else {
                if ($TipeTrans_Left == 'VCR') {
                    $NmSupplier_Left = 'Pengisian Petty Cash';
                }
            }

            $KetGL = $Ket_Left . '<br>' . $NmSupplier_Left . ' <br>' . $InvNo_Left . ' <br>' . $IdTransaksi_Left . ' <br>' . $IdGlHd_Manual;

            //echo 'TipeTrans_Left = ' . $TipeTrans_Left . '<br>';
    ?>

            <tr>
                <td><?php echo $IdGlDt_Manual; ?></td>
                <td><?php echo datetoindo($TglGlHd_Manual); ?></td>
                <td><?php echo $KetGL; ?></td>
                <td><?php echo $PosisiKata; ?></td>
                <td class="text-right"><?php echo number_format($NilaiDt_Manual, 2, ',', '.'); ?></td>
                <td class="text-right">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input custom-control-input-warning" id="IdGlDt_Manual-<?php echo $NoUrut; ?>" value="<?php echo $IdGlDt_Manual; ?>">
                        <label class="custom-control-label" for="IdGlDt_Manual-<?php echo $NoUrut; ?>"> </label>
                    </div>
                </td>
            </tr>

            <input type="number" id="NilaiDt_Manual-<?php echo $NoUrut; ?>" value="<?php echo $NilaiDt_Manual; ?>" hidden readonly>
            <input type="text" id="IdGlHd_Manual-<?php echo $NoUrut; ?>" value="<?php echo $IdGlHd_Manual; ?>" hidden readonly>
            <input type="text" id="KetGL_Manual-<?php echo $NoUrut; ?>" value="<?php echo $KetGL; ?>" readonly hidden>

    <?php
            $NoUrut++;
        }
    }

    echo '</table>';
    ?>
    <input type="number" id="JumlahDataManual" name="JumlahDataManual" value="<?php echo $NoUrut - 1; ?>" hidden readonly>
</div>