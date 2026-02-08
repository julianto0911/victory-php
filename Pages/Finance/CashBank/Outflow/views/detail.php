<!-- BUTTON CENTER -->
<div class="row form-group">
    <div class="col-sm-1">
        <a href="media?page=d230&<?php echo ('detail_1=2'); ?>" class="btn btn-xs btn-secondary col-sm"> <i class="fa-solid fa-backward"></i> Back</a>
    </div>

    <?php
    // Use MVC model to get outflow data
    // Paths are relative to Outflow directory (where AddNewOutflow.php is located)
    require_once(__DIR__ . '/../models/BaseModel.php');
    require_once(__DIR__ . '/../models/OutflowModel.php');
    require_once(__DIR__ . '/../config/constants.php');
    
    // Ensure $koneksi is available (should be included in AddNewOutflow.php)
    if (!isset($koneksi)) {
        echo '<div class="alert alert-danger">Database connection not available</div>';
        return;
    }
    
    $outflowModel = new OutflowModel($koneksi);
    $outflow = $outflowModel->getById($IdNcbHd);
    
    if (!$outflow) {
        echo '<div class="alert alert-danger">Outflow not found</div>';
        return;
    }
    
    $StatusNcbHd_Index = $outflow['StatusNcbHd'];
    $CashBank_Index = $outflow['CashBank'];
    $IdCashBankDetail_Index = $outflow['IdCashBankDetail'];
    $IdMsVoucher = $outflow['IdMsVoucher'];
    $TotalNcbHd_Index = $outflow['TotalNcbHd'];
    $IdSupplier_Index = $outflow['IdSupplier'];
    $TglNcbHd_Index = $outflow['TglNcbHd'];
    $InternalMemo_Index = $outflow['InternalMemo'];

    // Get status display using constants
    switch ($StatusNcbHd_Index) {
        case STATUS_OPEN:
            $StatusNcbHd_IndexKata = '<span class = "badge badge-info text-sm col-sm"> O P E N </span>';
            break;
        case STATUS_SUBMITTED:
            $StatusNcbHd_IndexKata = '<span class = "badge badge-success text-sm col-sm"> S U B M I T T E D </span>';
            break;
        case STATUS_POSTED:
            $StatusNcbHd_IndexKata = '<span class = "badge badge-warning text-sm col-sm"> P O S T E D </span>';
            break;
        case STATUS_ON_PAYMENT:
            $StatusNcbHd_IndexKata = '<span class = "badge badge-warning text-sm col-sm"> ON PAYMENT </span>';
            break;
        case STATUS_COMPLETED:
            $StatusNcbHd_IndexKata = '<span class = "badge badge-danger text-sm col-sm"> COMPLETED </span>';
            break;
        case STATUS_LOCKED:
            $StatusNcbHd_IndexKata = '<span class = "badge badge-secondary text-sm col-sm"> L O C K E D </span>';
            break;
        default:
            $StatusNcbHd_IndexKata = '<span class = "badge badge-muted text-sm col-sm"> UNKNOWN </span>';
    }

    //echo 'CashBank_Index = ' . $CashBank_Index . '<br>';
    if ($IdCashBankDetail_Index != '') {
        if ($CashBank_Index == 'cash') {
            $q01 = mysqli_query($koneksi, "SELECT
                                            KdCoaDetail AS KdCoaSumberDana
                                        from
                                            ms_kas
                                        where
                                            IdMsKas  = '$IdCashBankDetail_Index'
                                        ");
        } else if ($CashBank_Index == 'bank') {
            $q01 = mysqli_query($koneksi, "SELECT
                                            KdCoaDetail AS KdCoaSumberDana
                                        from
                                            ms_bank
                                        where
                                            IdMsBank = '$IdCashBankDetail_Index'
                                        ");
        }
        $data_q01 = mysqli_fetch_assoc($q01);
        $KdCoaSumberDana = $data_q01['KdCoaSumberDana'];
    }

    //echo 'StatusNcbHd_Index = ' . $StatusNcbHd_Index . '<br>';
    //echo 'TipeTransHd = ' . $TipeTransHd . '<br>';

    if ($StatusNcbHd_Index == STATUS_OPEN) {
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_AddOutflow" value="Save" class="btn btn-outline-info btn-xs col-sm text-white" onclick="return confirm(`Apakah anda yakin akan save data ini ?`)" />';
        echo '</div>';
    } else if ($StatusNcbHd_Index == STATUS_LOCKED) {
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_AddOutflow" value="Save" class="btn btn-outline-info btn-xs col-sm text-white" onclick="return confirm(`Apakah anda yakin akan save data ini ?`)" />';
        echo '</div>';
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_ResetOutflow" value="Reset" class="btn btn-outline-danger btn-xs col-sm text-white" onclick="return confirm(`Vendor akan terbuka kembali dan detail yang sudah tersimpan akan terhapus semua. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_SubmitOutflow" value="Submit" class="btn btn-outline-success btn-xs col-sm text-white" onclick="return confirm(`Data yang sudah disubmit akan terbentuk jurnal dan draft voucher. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
    } else if ($StatusNcbHd_Index == STATUS_SUBMITTED) {
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_UnsubmitOutflow" value="UnSubmit" class="btn btn-outline-success btn-xs col-sm" onclick="return confirm(`Anda akan membuka kembali data yang sudah disubmit. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
        if (in_array('111_y', $ValidasiPost)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="Save_SavePost" value="Posting" class="btn btn-warning btn-xs col-sm" onclick="return confirm(`Pastikan voucher draft sudah ditandatangani. Dengan posting data ini, maka nomor voucher akan tergenerate. Apakah anda akan melanjutkan ?`)" />';
            echo '</div>';
        }
    } else if ($StatusNcbHd_Index == STATUS_POSTED and in_array('111_y', $ValidasiApprove)) {
        echo '<div class="col-sm-1">';
        echo '<a data-toggle="modal" data-target="#Form_AddPayment" onclick="AddPayment()" class="btn bg-purple btn-xs col-sm">Make Payment</a>';
        echo '</div>';
    }
    ?>


    <div class="col-sm"></div>

    <div class="col-sm-2">
        <?php
        if ($StatusNcbHd_Index == 'b') {
            echo '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $IdNcbHd) . '" class="btn btn-outline-secondary btn-xs col-sm" target="_new"><i class="fa-regular fa-file-lines"></i> Voucher Draft</a>';
        }
        if ($StatusNcbHd_Index == 'c'  or $StatusNcbHd_Index == 'd'  or $StatusNcbHd_Index == 'e') {
            echo '<a href="Pages/Finance/CashBank/Report/VoucherDraft?' . ('detail_1=' . $IdNcbHd) . '" class="btn btn-outline-secondary btn-xs col-sm" target="_new"><i class="fa-regular fa-file-lines"></i> ' . $IdMsVoucher . '</a>';
        }
        ?>
    </div>

    <div class="col-sm-1">
        <?php echo $StatusNcbHd_IndexKata; ?>
    </div>
</div>


<div class="row">

    <!--LEFT SIDE -->
    <div class="col-sm">
        <div class="row">
            <!-- DETAIL VENDOIR BILLS-->
            <div class="col-sm">
                <?php
                if ($TipeTransHd == 'V' or $TipeTransHd == 'I') {
                ?>
                    <div class="card card-outline card-danger">
                        <div class="card-header">
                            <h3 class="card-title text-sm">Vendor Bills</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-plus fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times fa-xs"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php
                            if ($TipeTransHd == 'V') {
                            ?>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <?php
                                            if ($StatusNcbHd_Index == 'a') {
                                                echo '<select class="form-control select2" id="IdSupplier" name="IdSupplier" required style="width:100%">';
                                            } else {
                                                echo '<select class="form-control form-control-sm" id="IdSupplier" name="IdSupplier" required style="pointer-events: none;"  style="width:100%">';
                                            }
                                            ?>
                                            <option value="" hidden selected disabled>Select vendor</option>
                                            <?php
                                            $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                                $IdSupplier = $data_q1['IdSupplier'];
                                                $NmSupplier = $data_q1['NmSupplier'];

                                                if ($StatusNcbHd_Index == 'a') {
                                                    echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
                                                } else {
                                                    if ($IdSupplier == $IdSupplier_Index) {
                                                        echo "<option value=" . $IdSupplier . " selected>" . $NmSupplier . "</option>";
                                                    }
                                                }
                                            }

                                            $q11 = mysqli_query($koneksi, "SELECT IdMandor , NmMandor FROM ms_mandor WHERE StatusMandor = 'y' ORDER BY NmMandor");
                                            while ($data_q11 = mysqli_fetch_array($q11)) {
                                                $IdMandor = $data_q11['IdMandor'];
                                                $NmMandor = $data_q11['NmMandor'];

                                                if ($StatusNcbHd_Index == 'a') {
                                                    echo "<option value=" . $IdMandor . ">" . $IdMandor . ' - ' . $NmMandor . "</option>";
                                                } else {
                                                    if ($IdMandor == $IdSupplier_Index) {
                                                        echo "<option value=" . $IdMandor . " selected>" . $IdMandor . ' - ' . $NmMandor . "</option>";
                                                    }
                                                }
                                            }

                                            ?>
                                            </select>
                                        </div>

                                    </div>
                                </div>
                            <?php
                            } else if ($TipeTransHd == 'I') {
                                $Pecah1 = explode(",", $IdSupplier_Index);
                                $IdSumberDana = $Pecah1[0];
                                $IdSumberDanaDetail = $Pecah1[1];

                            ?>
                                <div class="row">
                                    <div class="col-sm">
                                        <?php
                                        if ($StatusNcbHd_Index == 'a') {
                                            echo '<select class="form-control" id="IdSumberDana_FormAdd" required>';
                                        } else {
                                            echo '<select class="form-control form-control-sm" id="IdSumberDana_FormAdd" required style="pointer-events: none;">';
                                        }
                                        ?>

                                        <option value="" selected disabled>Select Payee</option>

                                        <?php
                                        if ($StatusNcbHd_Index == 'a') {
                                            echo '<option value="cash">Cash</option>';
                                            echo '<option value="bank">Bank</option>';
                                        } else {
                                            if ($IdSumberDana == 'cash') {
                                                echo '<option value="cash" selected>Cash</option>';
                                                echo '<option value="bank">Bank</option>';
                                            } else {
                                                echo '<option value="cash">Cash</option>';
                                                echo '<option value="bank" selected>Bank</option>';
                                            }
                                        }

                                        ?>

                                        </select>
                                    </div>

                                    <?php
                                    if ($StatusNcbHd_Index == 'a') {
                                    ?>
                                        <div class="col-sm">
                                            <span id="DetailSumberDana"></span>
                                            <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailSumberDana" style="display:none" />
                                        </div>
                                        <?php
                                    } else {
                                        echo '<div class="col-sm">';
                                        if ($IdSumberDana == 'cash') {
                                        ?>

                                            <select class="form-control form-control-sm" id="IdSumberDanaDetail_FormAdd" required style="pointer-events: none;">
                                                <option value="" selected disabled>Choose One</option>
                                                <?php
                                                $q11 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas FROM ms_kas WHERE StatusMsKas = 'y' and IdMsKas = '$IdSumberDanaDetail' ORDER BY NmMsKas");
                                                while ($data_q11 = mysqli_fetch_array($q11)) {
                                                    $IdMsKas = $data_q11['IdMsKas'];
                                                    $NmMsKas = $data_q11['NmMsKas'];
                                                    echo "<option value=" . $IdMsKas . " selected>" . $NmMsKas . "</option>";
                                                }
                                                ?>
                                            </select>
                                        <?php

                                        } else if ($IdSumberDana == 'bank') {
                                        ?>

                                            <select class="form-control form-control-sm" id="IdSumberDanaDetail_FormAdd" required style="pointer-events: none;">
                                                <option value="" selected disabled>Choose One</option>
                                                <?php
                                                $q11 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank FROM ms_bank WHERE StatusMsBank = 'y' and IdMsBank = '$IdSumberDanaDetail'  ORDER BY NmMsBank");
                                                while ($data_q11 = mysqli_fetch_array($q11)) {
                                                    $IdMsBank = $data_q11['IdMsBank'];
                                                    $NmMsBank = $data_q11['NmMsBank'];
                                                    echo "<option value=" . $IdMsBank . " selected>" . $NmMsBank . "</option>";
                                                }
                                                ?>
                                            </select>
                                    <?php
                                        }
                                        echo '</div>';
                                    }
                                    ?>
                                </div>

                                <input type="text" value="<?php echo $IdSupplier_Index; ?>" name="IdSupplier" hidden readonly>

                                <!-- detail sumber dana -->
                                <script type="text/javascript">
                                    $(document).ready(function() {
                                        $('#IdSumberDana_FormAdd').change(function() {

                                            var IdSumberDana_FormAdd = $('#IdSumberDana_FormAdd').val();

                                            $("#loaderIcon-DetailSumberDana").show();

                                            $.ajax({
                                                type: 'POST',
                                                url: 'Pages/Finance/CashBank/Outflow/views/components/sumber_dana_detail.php',
                                                data: 'IdSumberDana=' + IdSumberDana_FormAdd,
                                                success: function(data) {

                                                    $("#DetailSumberDana").html(data);
                                                    $("#loaderIcon-DetailSumberDana").hide();
                                                }
                                            });
                                        });
                                    });
                                </script>

                            <?php
                            }
                            ?>

                            <br><br>

                            <span id="DetailSupplier"></span>
                            <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-Supplier" style="display:none" />


                            <?php
                            if ($StatusNcbHd_Index == 'g') {
                            ?>
                                <div class="row">
                                    <div class="col-sm">
                                        <?php
                                        //echo 'IdSupplier_Indexs = ' . $IdSupplier_Index;

                                        $q20 = mysqli_query($koneksi, "SELECT
                                                                                tr_finance_invtagihan.IdFinInvTag,
                                                                                tr_finance_invtagihan.InvNo,
                                                                                tr_finance_invtagihan.TotalInv AS FullAmount,
                                                                                tr_finance_invtagihan.TypeTransaksiFinInvTag,
                                                                                tr_finance_invtagihan.IdTransaksi,
                                                                                tr_finance_invtagihan.IdTaskHd,
                                                                                tr_finance_invtagihan.IdProject AS IdProjectTagihan,
                                                                                tr_finance_invtagihan.InvDate,
                                                                                tr_project.NmProject AS NmProjectTagihan
                                                                            FROM
                                                                                tr_finance_invtagihan,
                                                                                tr_project
                                                                            WHERE
                                                                                tr_finance_invtagihan.IdSupplier = '$IdSupplier_Index' AND
                                                                                tr_finance_invtagihan.IdProject = tr_project.IdProject and
                                                                                tr_finance_invtagihan.StatusFinInvTag = 'b'
                                                                        ");
                                        $ada_q20 = mysqli_num_rows($q20);

                                        if ($ada_q20 == 0) {
                                            echo 'No data recorded for this vendor';
                                        } else {
                                        ?>
                                            <table class="table table-sm table-hover" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Inv No</th>
                                                        <th>Inv Date</th>
                                                        <th>Coa</th>
                                                        <th>Project</th>
                                                        <th class="text-right">Inv Amount</th>
                                                        <th class="text-right">Paid Amount</th>
                                                        <th class="text-right">Balace Amount</th>
                                                        <th class="text-right">This Voucher</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $NoVb = 1;
                                                    while ($data_q20 = mysqli_fetch_assoc($q20)) {
                                                        $IdFinInvTag = $data_q20['IdFinInvTag'];
                                                        $InvNo = $data_q20['InvNo'];
                                                        $FullAmount = $data_q20['FullAmount'];
                                                        $TipeTrans = 'V';
                                                        $TypeTransaksiFinInvTag  = $data_q20['TypeTransaksiFinInvTag'];
                                                        $IdTransaksi  = $data_q20['IdTransaksi'];
                                                        $IdTaskHd_Tagihan = $data_q20['IdTaskHd'];
                                                        $IdProjectTagihan = $data_q20['IdProjectTagihan'];
                                                        $InvDate = $data_q20['InvDate'];
                                                        $NmProjectTagihan = $data_q20['NmProjectTagihan'];

                                                        //2000 material == MPO reguilar po
                                                        if ($TypeTransaksiFinInvTag == 'MPO') {
                                                            $q6 = mysqli_query($koneksi, "SELECT
                                                                            tr_material_payment.TypePayment
                                                                        FROM
                                                                            tr_material_payment
                                                                        WHERE
                                                                            IdPoHd = '$IdTransaksi' AND
                                                                            IdTaskHd = '$IdTaskHd_Tagihan' AND
                                                                            StatusMaterialPay in ('c','d')
                                                                    ");
                                                            $data_q6 = mysqli_fetch_assoc($q6);
                                                            $TypePayment = $data_q6['TypePayment'];

                                                            if ($TypePayment == 2 or $TypePayment == 3) {
                                                                //DP to vendor (2) and pembayaran sebagain(3)
                                                                $KdCoaAcc = '10008000'; //from coa setting nantinya
                                                            } else if ($TypePayment == 1) {
                                                                //term 
                                                                $KdCoaAcc = '20001000'; //AP
                                                            }
                                                        }

                                                        //1000 prelim == toptup + DPO
                                                        else if ($TypeTransaksiFinInvTag == 'PPO' or $TypeTransaksiFinInvTag == 'DPO') {
                                                            if ($IdSumberDana == 'cash') {
                                                                $q30 = mysqli_query($koneksi, "SELECT KdCoaDetail  FROM ms_kas WHERE IdMsKas = '$IdSumberDanaDetail '");
                                                            } else if ($IdSumberDana == 'bank') {
                                                                $q30 = mysqli_query($koneksi, "SELECT KdCoaDetail  FROM ms_bank WHERE IdMsBank = '$IdSumberDanaDetail '");
                                                            }

                                                            $data_q30 = mysqli_fetch_assoc($q30);
                                                            $KdCoaAcc = $data_q30['KdCoaDetail'];
                                                        }


                                                        //3000 SPS and SOS
                                                        else if ($TypeTransaksiFinInvTag == 'SPS' or $TypeTransaksiFinInvTag == 'SOS') {
                                                            $KdCoaAcc = '20001000';
                                                        }

                                                        //4000 
                                                        else if ($TypeTransaksiFinInvTag == 'U01') {
                                                            $KdCoaAcc = '10008000';
                                                        } else if ($TypeTransaksiFinInvTag == 'U02') {
                                                            $KdCoaAcc = '20001000';
                                                        } else if ($TypeTransaksiFinInvTag == 'U03') {
                                                            $KdCoaAcc = '10008000';
                                                        } else if ($TypeTransaksiFinInvTag == 'U04') {
                                                            $KdCoaAcc = '20001000';
                                                        }

                                                        //5000 sewa
                                                        else if ($TypeTransaksiFinInvTag == 'SW1') {
                                                            //dp
                                                            $KdCoaAcc = '10008000';
                                                        } else if ($TypeTransaksiFinInvTag == 'SW2') {
                                                            //payment
                                                            $KdCoaAcc = '20001000';
                                                        }

                                                        //5000 beli
                                                        else if ($TypeTransaksiFinInvTag == 'BL1') {
                                                            //dp
                                                            $KdCoaAcc = '10008000';
                                                        } else if ($TypeTransaksiFinInvTag == 'BL2') {
                                                            //payment
                                                            $KdCoaAcc = '20001000';
                                                        }


                                                        //MVB Manual bills
                                                        else if ($TypeTransaksiFinInvTag == 'MVB') {
                                                            //$KdCoaAcc = '20002000';

                                                            $q100 = mysqli_query($koneksi, "SELECT
                                                                                                    ms_categorybills.KdCoaDetail as KdCoaDetail_Mvb
                                                                                                FROM
                                                                                                    tr_manualbill
                                                                                                    JOIN ms_categorybills ON tr_manualbill.IdKategoriBills = ms_categorybills.IdKategoriBills
                                                                                                WHERE
                                                                                                    tr_manualbill.InvNo = '$InvNo'
                                                                                            ");
                                                            $data_q100 = mysqli_fetch_assoc($q100);
                                                            $KdCoaAcc = $data_q100['KdCoaDetail_Mvb'];
                                                        }

                                                        //VENDOR RETUR
                                                        else if ($TypeTransaksiFinInvTag == 'MPR') {
                                                            $KdCoaAcc = '20001000';
                                                        }

                                                        //KASBON
                                                        else if ($TypeTransaksiFinInvTag == 'PEL') {
                                                            //cek karyawan local atau cina
                                                            $parts = explode('-', $InvNo);
                                                            $IdEmployee = $parts[1];

                                                            $q50 = mysqli_query($koneksi, "SELECT
                                                                    ms_country.KdCoaKasbon AS KdCoaAcc
                                                                FROM
                                                                    ms_country
                                                                    JOIN payroll_ms_employee ON ms_country.IdCountry = payroll_ms_employee.IdCountry
                                                                WHERE
                                                                    payroll_ms_employee.IdEmployee = '$IdEmployee'
                                                            ");
                                                            $data_q50 = mysqli_fetch_assoc($q50);
                                                            $KdCoaAcc = $data_q50['KdCoaAcc'];
                                                        }

                                                        //nama coa
                                                        $q40 = mysqli_query($koneksi, "SELECT
                                                                                                mscoa4_detail.NmCoaDetail AS NmCoaAcc
                                                                                            FROM
                                                                                                mscoa4_detail
                                                                                            WHERE
                                                                                                mscoa4_detail.KdCoaDetail  = '$KdCoaAcc'
                                                                                            ");
                                                        $data_q40 = mysqli_fetch_assoc($q40);
                                                        $NmCoaAcc = $data_q40['NmCoaAcc'];




                                                        //MENGAMBIL INV YAG SUDAH TERBAYAR
                                                        $q7 = mysqli_query($koneksi, "SELECT 
                                                                                                SUM(e_amount) AS TotalPaid
                                                                                            FROM
                                                                                                tr_ncb_dt,
                                                                                                tr_ncb_hd
                                                                                            WHERE
                                                                                                tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                                                                tr_ncb_dt.NoDetailTrans = '$IdFinInvTag' AND
                                                                                                tr_ncb_hd.IdNcbHd != '$IdNcbHd' AND
                                                                                                tr_ncb_hd.KeluarMasuk = 'K'
                                                                                            ");
                                                        $data_q7 = mysqli_fetch_assoc($q7);
                                                        $TotalPaid_cek = $data_q7['TotalPaid'];
                                                        if ($TotalPaid_cek) {
                                                            $TotalPaid = $TotalPaid_cek;
                                                        } else {
                                                            $TotalPaid = 0;
                                                        }

                                                        //mengambil current payment
                                                        $q8 = mysqli_query($koneksi, "SELECT 
                                                                                                SUM(e_amount) AS TotalCurrent
                                                                                            FROM
                                                                                                tr_ncb_dt
                                                                                            WHERE
                                                                                                NoDetailTrans = '$IdFinInvTag' AND
                                                                                                IdNcbHd = '$IdNcbHd'
                                                                                            ");
                                                        $data_q8 = mysqli_fetch_assoc($q8);
                                                        $TotalCurrentCek = $data_q8['TotalCurrent'];

                                                        if ($TotalCurrentCek == 0) {
                                                            $TotalCurrent = 0;
                                                        } else {
                                                            $TotalCurrent = $TotalCurrentCek;
                                                        }

                                                        $TotalBalance_cek = $FullAmount - $TotalPaid;
                                                        $TotalBalance = round($TotalBalance_cek, 2);



                                                    ?>
                                                        <tr>
                                                            <td scope="row">
                                                                <?php echo $IdFinInvTag; ?>
                                                                <input type="text" name="IdFinInvTag-<?php echo $NoVb; ?>" value="<?php echo $IdFinInvTag; ?>" hidden>
                                                            </td>
                                                            <td>
                                                                <?php echo $InvNo; ?> <br>

                                                                <?php
                                                                if ($TypeTransaksiFinInvTag == 'MPR') {
                                                                    echo '<div class="badge badge-danger text-xs"> RETURN </div>';
                                                                } else {
                                                                    echo "<quote class='text-muted'>$IdTransaksi</quote>";
                                                                }
                                                                ?>

                                                            </td>
                                                            <td>
                                                                <?php echo datetoindo($InvDate); ?>
                                                                <input type="text" name="InvDate-<?php echo $NoVb; ?>" value="<?php echo $InvDate; ?>" hidden>
                                                            </td>
                                                            <td>
                                                                <?php echo $KdCoaAcc; ?><br>
                                                                <quote class="text-muted"><?php echo $NmCoaAcc; ?></quote>
                                                                <input type="text" name="KdCoaAcc-<?php echo $NoVb; ?>" value="<?php echo $KdCoaAcc; ?>" hidden>
                                                            </td>

                                                            <td>
                                                                <?php echo $IdProjectTagihan; ?><br>
                                                                <quote class="text-muted"><?php echo $NmProjectTagihan; ?></quote>
                                                                <input type="number" name="IdProjectTagihan-<?php echo $NoVb; ?>" value="<?php echo $IdProjectTagihan; ?>" hidden>
                                                            </td>
                                                            <td class="text-right"><?php echo number_format($FullAmount, 0, ',', '.'); ?></td>
                                                            <td class="text-right"><?php echo number_format($TotalPaid, 0, ',', '.'); ?></td>
                                                            <td class="text-right">
                                                                <?php echo number_format($TotalBalance, 0, ',', '.'); ?><br>
                                                                <input type="text" id="myInput-<?php echo $NoVb; ?>" value="<?php echo round($TotalBalance); ?>" hidden>
                                                                <a type="button" onclick="myFunction(<?php echo $NoVb; ?>)" value="Copy" class="btn btn-xs btn-warning "> <i class="fa-solid fa-copy fa-xs"></i></a>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($StatusNcbHd_Index == 'a' or $StatusNcbHd_Index == 'g') {

                                                                    // Format tampilan untuk user (pakai koma/titik)
                                                                    $displayValue = number_format($TotalCurrent, 2, ',', '.');
                                                                    // Nilai asli untuk kirim
                                                                    $realValue = number_format($TotalCurrent, 2, '.', '');

                                                                    if ($TypeTransaksiFinInvTag != 'MPR') {
                                                                        if ($TotalBalance >= 0) {
                                                                ?>
                                                                            <!-- Input tampilan untuk user -->
                                                                            <input type="text" class="form-control form-control-sm text-right"
                                                                                id="CurrentPayDisplay-<?php echo $NoVb; ?>"
                                                                                value="<?php echo $displayValue; ?>"
                                                                                onclick="this.select()"
                                                                                oninput="updateHiddenValue('<?php echo $NoVb; ?>')">

                                                                            <!-- Input hidden untuk kirim -->
                                                                            <input type="hidden"
                                                                                name="CurrentPay-<?php echo $NoVb; ?>"
                                                                                id="CurrentPay-<?php echo $NoVb; ?>"
                                                                                value="<?php echo $realValue; ?>">

                                                                        <?php
                                                                        } else {
                                                                        ?>
                                                                            <input type="text" class="form-control form-control-sm text-right"
                                                                                id="CurrentPayDisplay-<?php echo $NoVb; ?>"
                                                                                value="<?php echo $displayValue; ?>"
                                                                                onclick="this.select()"
                                                                                oninput="updateHiddenValue('<?php echo $NoVb; ?>')">

                                                                            <input type="hidden"
                                                                                name="CurrentPay-<?php echo $NoVb; ?>"
                                                                                id="CurrentPay-<?php echo $NoVb; ?>"
                                                                                value="<?php echo $realValue; ?>">
                                                                        <?php
                                                                        }
                                                                    } else {
                                                                        ?>
                                                                        <input type="text" class="form-control form-control-sm text-right"
                                                                            id="CurrentPayDisplay-<?php echo $NoVb; ?>"
                                                                            value="<?php echo $displayValue; ?>"
                                                                            onclick="this.select()"
                                                                            oninput="updateHiddenValue('<?php echo $NoVb; ?>')">

                                                                        <input type="hidden"
                                                                            name="CurrentPay-<?php echo $NoVb; ?>"
                                                                            id="CurrentPay-<?php echo $NoVb; ?>"
                                                                            value="<?php echo $realValue; ?>">
                                                                <?php
                                                                    }
                                                                } else {
                                                                    echo $TotalCurrent;
                                                                }
                                                                ?>
                                                            </td>

                                                        </tr>

                                                        <input type="text" name="TipeTrans-<?php echo $NoVb; ?>" value="<?php echo $TipeTrans; ?>" hidden>
                                                    <?php
                                                        $NoVb++;
                                                    }
                                                    ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="8">TOTAL</th>
                                                        <th>
                                                            <?php if ($StatusNcbHd_Index == 'a' or $StatusNcbHd_Index == 'g') { ?>
                                                                <!-- Input tampilan (currency) -->
                                                                <input type="text"
                                                                    id="TotalNcbHdSatuanDisplay"
                                                                    class="form-control form-control-sm text-right"
                                                                    value="<?php echo number_format($TotalNcbHd_Index, 2, ',', '.'); ?>"
                                                                    oninput="updateTotalNcbHdSatuan()">

                                                                <!-- Hidden untuk nilai murni -->
                                                                <input type="hidden"
                                                                    id="TotalNcbHdSatuan"
                                                                    name="TotalNcbHdSatuan"
                                                                    value="<?php echo number_format($TotalNcbHd_Index, 2, '.', ''); ?>">
                                                            <?php } else {
                                                                echo number_format($TotalNcbHd_Index, 2, ',', '.');
                                                            } ?>
                                                        </th>
                                                    </tr>
                                                </tfoot>


                                            </table>
                                            <input type="number" name="JumlahDataVb" value="<?php echo $NoVb - 1; ?>" id="JumlahDataVb" hidden>
                                        <?php
                                        }
                                        ?>
                                        <script>
                                            function updateHiddenValue(noVb) {
                                                let inputEl = document.getElementById("CurrentPayDisplay-" + noVb);
                                                let raw = inputEl.value;

                                                // Ambil angka murni: hapus semua titik ribuan, ganti koma jadi titik
                                                let numericValue = parseFloat(raw.replace(/\./g, '').replace(',', '.')) || 0;

                                                // Simpan ke hidden (format PHP dengan titik desimal)
                                                document.getElementById("CurrentPay-" + noVb).value = numericValue.toFixed(2);

                                                // Cek apakah user sedang mengetik koma
                                                let parts = raw.split(',');
                                                if (parts.length > 1) {
                                                    // Ada desimal → format integer saja, desimal tetap user input
                                                    let intPart = parts[0].replace(/\./g, '');
                                                    let decPart = parts[1].replace(/[^0-9]/g, ''); // hanya angka
                                                    inputEl.value = new Intl.NumberFormat('id-ID', {
                                                        minimumFractionDigits: 0
                                                    }).format(intPart) + ',' + decPart;
                                                } else {
                                                    // Tidak ada desimal → format ribuan normal tanpa koma
                                                    inputEl.value = new Intl.NumberFormat('id-ID', {
                                                        minimumFractionDigits: 0,
                                                        maximumFractionDigits: 0
                                                    }).format(numericValue);
                                                }

                                                // Jalankan kalkulator
                                                if (typeof kalkulator === "function") {
                                                    kalkulator();
                                                }
                                            }


                                            function kalkulator() {
                                                var JumlahDataVb = document.getElementById('JumlahDataVb').value;
                                                var TotalVbPilih = 0;

                                                for (var i = 1; i <= JumlahDataVb; i++) {
                                                    var CurrentPay = parseFloat(document.getElementById('CurrentPay-' + i).value) || 0;
                                                    TotalVbPilih += CurrentPay;
                                                }

                                                // Update hidden
                                                document.getElementById('TotalNcbHdSatuan').value = TotalVbPilih.toFixed(2);

                                                // Update tampilan user
                                                document.getElementById('TotalNcbHdSatuanDisplay').value = new Intl.NumberFormat('id-ID', {
                                                    minimumFractionDigits: 2,
                                                    maximumFractionDigits: 2
                                                }).format(TotalVbPilih);
                                            }


                                            function myFunction(noVb) {
                                                // Ambil nilai asli dari hidden myInput
                                                let rawValue = document.getElementById("myInput-" + noVb).value;

                                                // Pastikan angka valid
                                                let numericValue = parseFloat(rawValue) || 0;

                                                // Format untuk tampilan (ribuan dengan koma)
                                                let formattedValue = new Intl.NumberFormat('id-ID', {
                                                    minimumFractionDigits: 2,
                                                    maximumFractionDigits: 2
                                                }).format(numericValue);

                                                // Set tampilan untuk user
                                                document.getElementById("CurrentPayDisplay-" + noVb).value = formattedValue;

                                                // Set hidden untuk dikirim ke server (pakai titik desimal)
                                                document.getElementById("CurrentPay-" + noVb).value = numericValue.toFixed(2);

                                                // Copy ke clipboard nilai asli (tanpa format ribuan)
                                                navigator.clipboard.writeText(numericValue.toFixed(2))
                                                    .then(() => {
                                                        console.log("Copied to clipboard:", numericValue.toFixed(2));
                                                    })
                                                    .catch(err => {
                                                        console.error("Clipboard copy failed:", err);
                                                    });

                                                // Jalankan kalkulator jika tersedia
                                                if (typeof kalkulator === "function") {
                                                    kalkulator();
                                                }
                                            }

                                            function updateTotalNcbHdSatuan() {
                                                let displayEl = document.getElementById("TotalNcbHdSatuanDisplay");
                                                let hiddenEl = document.getElementById("TotalNcbHdSatuan");
                                                let raw = displayEl.value;

                                                // Konversi ke angka murni
                                                let numericValue = parseFloat(raw.replace(/\./g, '').replace(',', '.')) || 0;

                                                // Simpan ke hidden (format titik desimal)
                                                hiddenEl.value = numericValue.toFixed(2);

                                                // Cek apakah ada koma (user sedang input desimal)
                                                let parts = raw.split(',');
                                                if (parts.length > 1) {
                                                    let intPart = parts[0].replace(/\./g, '');
                                                    let decPart = parts[1].replace(/[^0-9]/g, '');
                                                    displayEl.value = new Intl.NumberFormat('id-ID', {
                                                        minimumFractionDigits: 0
                                                    }).format(intPart) + ',' + decPart;
                                                } else {
                                                    displayEl.value = new Intl.NumberFormat('id-ID', {
                                                        minimumFractionDigits: 0
                                                    }).format(numericValue);
                                                }
                                            }
                                        </script>


                                    </div>
                                </div>
                            <?php
                            } else if ($StatusNcbHd_Index == 'b' or $StatusNcbHd_Index == 'c'  or $StatusNcbHd_Index == 'd' or $StatusNcbHd_Index == 'e') {
                            ?>
                                <div class="row">
                                    <div class="col-sm">
                                        <table class="table table-sm table-hover" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Inv No</th>
                                                    <th>Inv Date</th>
                                                    <th>Coa</th>
                                                    <th>Project</th>
                                                    <th class="text-right">Inv Amount</th>
                                                    <th class="text-right">Paid Amount</th>
                                                    <th class="text-right">Balace Amount</th>
                                                    <th class="text-right">This Voucher</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                $q20 = mysqli_query($koneksi, "SELECT
                                                                                    tr_finance_invtagihan.InvNo,
                                                                                    tr_ncb_dt.NoDetailTrans as IdFinInvTag,
                                                                                    tr_finance_invtagihan.InvDate,
                                                                                    tr_ncb_dt.KdCoaDetail,
                                                                                    tr_project.NmProject as NmProject_NcbDt,
                                                                                    tr_finance_invtagihan.IdProject AS IdProject_NcbDt,
                                                                                    tr_finance_invtagihan.TotalInv,
                                                                                    tr_ncb_dt.e_amount,
                                                                                    mscoa4_detail.NmCoaDetail,
                                                                                    tr_finance_invtagihan.TypeTransaksiFinInvTag,
                                                                                    tr_finance_invtagihan.IdTransaksi AS IdTransaksiInvTag
                                                                                FROM
                                                                                    tr_ncb_dt,
                                                                                    tr_finance_invtagihan,
                                                                                    tr_project,
                                                                                    mscoa4_detail
                                                                                WHERE
                                                                                    tr_ncb_dt.NoDetailTrans = tr_finance_invtagihan.IdFinInvTag AND
                                                                                    tr_ncb_dt.IdNcbHd = '$IdNcbHd' AND
                                                                                    tr_project.IdProject = tr_finance_invtagihan.IdProject AND
                                                                                    tr_ncb_dt.e_amount !=0 AND
                                                                                    mscoa4_detail.KdCoaDetail = tr_ncb_dt.KdCoaDetail
                                                                                ");

                                                while ($data_q20 = mysqli_fetch_assoc($q20)) {
                                                    $IdFinInvTag = $data_q20['IdFinInvTag'];
                                                    $InvNo = $data_q20['InvNo'];
                                                    $InvDate = $data_q20['InvDate'];
                                                    $KdCoaAcc = $data_q20['KdCoaDetail'];
                                                    $IdProject_NcbDt = $data_q20['IdProject_NcbDt'];
                                                    $NmProject_NcbDt = $data_q20['NmProject_NcbDt'];
                                                    $FullAmount = $data_q20['TotalInv'];
                                                    $TotalCurrent = $data_q20['e_amount'];
                                                    $NmCoaDetail = $data_q20['NmCoaDetail'];
                                                    $TypeTransaksiFinInvTag  = $data_q20['TypeTransaksiFinInvTag'];
                                                    $IdTransaksiInvTag = $data_q20['IdTransaksiInvTag'];

                                                    $q7 = mysqli_query($koneksi, "SELECT 
                                                                                        SUM(e_amount) AS TotalPaid
                                                                                    FROM
                                                                                        tr_ncb_dt,
                                                                                        tr_ncb_hd
                                                                                    WHERE
                                                                                        tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                                                        tr_ncb_dt.NoDetailTrans = '$IdFinInvTag' AND
                                                                                        tr_ncb_hd.IdNcbHd != '$IdNcbHd' AND
                                                                                        tr_ncb_hd.KeluarMasuk = 'K'
                                                                                    ");
                                                    $data_q7 = mysqli_fetch_assoc($q7);
                                                    $TotalPaid_cek2 = $data_q7['TotalPaid'];
                                                    if ($TotalPaid_cek2) {
                                                        $TotalPaid = $TotalPaid_cek2;
                                                    } else {
                                                        $TotalPaid = 0;
                                                    }


                                                    $TotalBalance = $FullAmount - $TotalPaid - $TotalCurrent;

                                                ?>
                                                    <tr>
                                                        <td scope="row">
                                                            <?php echo $IdFinInvTag; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $InvNo; ?><br>
                                                            <?php
                                                            if ($TypeTransaksiFinInvTag == 'MPR') {
                                                                echo '<div class="badge badge-danger text-xs"> RETURN </div>';
                                                            } else {
                                                                echo "<quote class='text-muted'>$IdTransaksiInvTag</quote>";
                                                            }
                                                            ?>

                                                        </td>
                                                        <td>
                                                            <?php echo DateTigaDigit($InvDate); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $KdCoaAcc; ?><br>
                                                            <quote class="text-muted"><?php echo $NmCoaDetail; ?></quote>
                                                        </td>

                                                        <td>
                                                            <?php echo $IdProject_NcbDt; ?><br>
                                                            <quote class="text-muted"><?php echo $NmProject_NcbDt; ?></quote>
                                                        </td>
                                                        <td class="text-right"><?php echo number_format($FullAmount, 2, ',', '.'); ?></td>
                                                        <td class="text-right"><?php echo number_format($TotalPaid, 2, ',', '.'); ?></td>
                                                        <td class="text-right"><?php echo number_format($TotalBalance, 2, ',', '.'); ?></td>
                                                        <td class="text-right"><?php echo number_format($TotalCurrent, 2, ',', '.'); ?></td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="8">TOTAL</th>
                                                    <th class="text-right"><?php echo number_format($TotalNcbHd_Index, 2, ',', '.'); ?></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                <?php
                }

                // DETAIL EXPENSES 
                if ($TipeTransHd == 'E') {
                    include 'components/expense_detail.php';
                }
                ?>
            </div>
        </div>

        <!-- PAYMENT INDEX -->
        <div class="row">
            <div class="col-sm">
                <?php
                if ($StatusNcbHd_Index == 'c' or $StatusNcbHd_Index == 'd' or $StatusNcbHd_Index == 'e') {
                    include 'components/payment_list.php';
                }
                ?>
            </div>
        </div>

        <!-- ACCOUNTING -->
        <div class="row">
            <div class="col">
                <?php
                if ($StatusNcbHd_Index != 'a' and $StatusNcbHd_Index != 'g' and $StatusNcbHd_Index != 'b') {
                    include 'components/accounting_section.php';
                }
                ?>
            </div>
        </div>


    </div>



    <!--RIGHT SIDE DETAIL SPUURSE OF FUND -->
    <div class="col-sm-3">
        <!-- Header Information -->
        <div class="row">
            <div class="col-sm">
                <?php include 'components/header_info.php'; ?>
            </div>
        </div>

        <!-- detail bank -->
        <div class="row">
            <div class="col-sm">
                <?php include 'components/fund_info.php'; ?>
            </div>
        </div>

        <!-- setting -->
        <div class="row">
            <div class="col-sm">
                <?php include 'components/setting_panel.php'; ?>
            </div>
        </div>
    </div>
</div>

<input type="text" value="<?php echo $IdMsVoucher; ?>" id="IdMsVoucher" readonly name="IdMsVoucher" hidden>
<input type="text" value="<?php echo $TotalNcbHd_Index; ?>" id="TotalNcbHd" readonly name="TotalNcbHd" hidden>
<input type="text" value="<?php echo number_format($TotalNcbHd_Index, 2, ',', '.'); ?>" id="TotalNcbHdKata" readonly name="TotalNcbHdKata" hidden>

<input type="text" id="StatusNcbHd_Index" value="<?php echo $StatusNcbHd_Index; ?>" name="StatusNcbHd_Index" hidden>
<input type="text" value="<?php echo $CashBank_Index; ?>" id="CashBank_Index" readonly name="CashBank_Index" hidden>
<input type="text" value="<?php echo $IdCashBankDetail_Index; ?>" id="IdCashBankDetail_Index" readonly name="IdCashBankDetail_Index" hidden>

<input type="text" value="<?php echo $TotalNcbHd_Index; ?>" id="TotalPaidNow" readonly name="TotalPaidNow" hidden>
<input type="text" value="<?php echo number_format($TotalNcbHd_Index, 2, ',', '.'); ?>" id="TotalPaidNowKata" readonly name="TotalPaidNowKata" hidden>

<input type="text" value="<?php echo $KdCoaSumberDana; ?>" id="KdCoaSumberDana_Index" readonly name="KdCoaSumberDana_Index" hidden>


<!-- select vendor -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdSupplier').change(function() {

            var IdSupplier = $('#IdSupplier').val();
            var IdNcbHd = $('#IdNcbHd').val();

            $("#loaderIcon-Supplier").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBank/Outflow/views/components/supplier_detail.php',
                data: 'IdSupplier=' + IdSupplier + '&IdNcbHd=' + IdNcbHd,
                success: function(data) {

                    $("#DetailSupplier").html(data);
                    $("#loaderIcon-Supplier").hide();
                }
            });
        });
    });
</script>

<!-- remove arrow @ input text -->
<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>