<?php

//mengambil data awal
//cek data sebelumbnya sauda ada atau belumn
$q4 = mysqli_query($koneksi, "SELECT
                                        tr_tax_vat_hd.StatusTaxVatHd AS StatusTaxPphHd_Dba,
                                        tr_tax_vat_hd.TaxPeriode AS TaxPeriode_Dba,
                                        tr_tax_vat_hd.IdBilling AS IdBilling_Dba,
                                        tr_tax_vat_hd.FotoIdBilling AS FotoIdBilling_Dba,
                                        tr_tax_vat_hd.TotalDpp_In AS TotalDpp_In_Dba,
                                        tr_tax_vat_hd.TotalPpn_In AS TotalPpn_In_Dba,
                                        tr_tax_vat_hd.SelisihPpn AS SelisihPpn_Dba
                                    FROM
                                        tr_tax_vat_hd
                                    WHERE
                                        tr_tax_vat_hd.IdTaxVatHd  = '$IdTaxPphHd'
                                ");
$data_q4 = mysqli_fetch_assoc($q4);
$StatusTaxPphHd_Dba = $data_q4['StatusTaxPphHd_Dba'];
$TaxPeriode_Dba = $data_q4['TaxPeriode_Dba'];

$IdBilling_Dba = $data_q4['IdBilling_Dba'];
$FotoIdBilling_Dba = $data_q4['FotoIdBilling_Dba'];

$SelisihPpn_Dba = $data_q4['SelisihPpn_Dba'];

if ($StatusTaxPphHd_Dba == 'a') {
    $StatusTaxPphHdKata_Dba = ' <i class="fa-solid fa-lock-open text-info"></i> OPEN';
} else if ($StatusTaxPphHd_Dba == 'b') {
    $StatusTaxPphHdKata_Dba = ' <i class="fa-solid fa-lock text-warning"></i> SAVED';
} else if ($StatusTaxPphHd_Dba == 'c') {
    $StatusTaxPphHdKata_Dba = ' <i class="fa-solid fa-lock text-purple"></i> Waiting For Payment';
} else if ($StatusTaxPphHd_Dba == 'd') {
    $StatusTaxPphHdKata_Dba = ' <i class="fa-solid fa-lock text-success"></i> Paid';

    //mengambil bukti bayar
    $q5 = mysqli_query($koneksi, "SELECT
                                    tr_ncb_payment.FotoBukti,
                                    tr_ncb_hd.IdMsVoucher
                                FROM	
                                    tr_tax_vat_hd,
                                    tr_ncb_hd,
                                    tr_ncb_payment
                                WHERE	
                                    tr_tax_vat_hd.IdTaxVatHd = '$IdTaxPphHd' AND
                                    tr_tax_vat_hd.NoReffBayar = tr_ncb_hd.IdNcbHd AND
                                    tr_ncb_payment.IdNcbHd = tr_ncb_hd.IdNcbHd
                                ");


    $data_q5 = mysqli_fetch_assoc($q5);
    $FotoBukti = $data_q5['FotoBukti'];
    $IdMsVoucher = $data_q5['IdMsVoucher'];
} else if ($StatusTaxPphHd_Dba == 'e') {
    $StatusTaxPphHdKata_Dba = ' <i class="fa-solid fa-lock text-danger"></i> Completed';

    //mengambil bukti bayar
    $q5 = mysqli_query($koneksi, "SELECT
                                    tr_ncb_payment.FotoBukti,
                                    tr_ncb_hd.IdMsVoucher
                                FROM	
                                    tr_tax_vat_hd,
                                    tr_ncb_hd,
                                    tr_ncb_payment
                                WHERE	
                                    tr_tax_vat_hd.IdTaxVatHd = '$IdTaxPphHd' AND
                                    tr_tax_vat_hd.NoReffBayar = tr_ncb_hd.IdNcbHd AND
                                    tr_ncb_payment.IdNcbHd = tr_ncb_hd.IdNcbHd
                                ");


    $data_q5 = mysqli_fetch_assoc($q5);
    $FotoBukti = $data_q5['FotoBukti'];
    $IdMsVoucher = $data_q5['IdMsVoucher'];
}





?>

<!-- BUTTON -->
<div class="row">
    <div class="col-sm">
        <div class="row">
            <div class="col-sm-2">
                <a onclick="location.href='media?page=f400&<?php echo ('detail_1=2'); ?>'" class=" btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back</a>
            </div>

            <?php
            if ($StatusTaxPphHd_Dba == 'b') {

                //reset
                echo '<div class="col-sm-2">';
                echo '<input type="submit" name="Save_Reset" value="Reset" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`Apakah anda yakin akan reset data ini ?`);" />';
                echo '</div>';

                //send to finance
                if ($SelisihPpn_Dba < 0) {
                    echo '<div class="col-sm-2">';
                    echo '<a data-toggle="modal" data-target="#Form_SubmitToFinance" onclick="SubmitToFinance()" class="btn btn-success btn-xs col-sm form-group">Submit to finance</a>';
                    echo '</div>';
                } else {
                    echo '<div class="col-sm-2">';
                    echo '<input type="submit" name="Save_Finalize" value="Finalize" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`Apakah anda yakin akan menyelsaikan transaksi ?`);" />';
                    echo '</div>';
                }
            } else  if ($StatusTaxPphHd_Dba == 'd') {
                //Final
                echo '<div class="col-sm-2">';
                echo '<input type="submit" name="Save_Finalize" value="Finalize" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`Apakah anda yakin akan menyelsaikan transaksi ?`);" />';
                echo '</div>';
            }
            ?>
        </div>
    </div>
    <div class="col-sm-2 text-right">
        <?php echo $StatusTaxPphHdKata_Dba; ?>
        <br><br>
    </div>
</div>

<!-- ATAS -->
<?php
if ($StatusTaxPphHd_Dba == 'a') {
?>
    <div class="card">
        <div class="card-body">
            <div id='wasa'>
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <label for="TaxPeriode_Form" class="col-sm col-form-label text-muted">Tax Periode</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="TaxPeriode" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TaxPeriode" id="TaxPeriode_Form" required name="TaxPeriode_Form" />
                                    <div class="input-group-append" data-target="#TaxPeriode" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm">
                        <div class="form-group">
                            <label for="IdProject_Form" class="col-sm col-form-label text-muted">Operating Unit</label>

                            <div class="col-sm-8">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input class="custom-control-input" type="checkbox" id="checkAllProjects">
                                    <label for="checkAllProjects" class="custom-control-label font-weight-bold text-primary">Select All Unit</label>
                                </div>
                                <?php
                                $UrutProject = 1;
                                $q6 = mysqli_query($koneksi, "SELECT
                                                                IdProject AS IdProjectForm_Form, 
                                                                NmProject AS NmProjectForm_Form
                                                            FROM
                                                                tr_project
                                                            WHERE
                                                                IdProject != 0 AND
                                                                StatusProject not in ('z')
                                                            ORDER BY
                                                                IdProject
                                                        ");

                                while ($data_q6 = mysqli_fetch_assoc($q6)) {
                                    $IdProjectForm_Form = $data_q6['IdProjectForm_Form'];
                                    $NmProjectForm_Form = $data_q6['NmProjectForm_Form'];

                                    echo '<div class="custom-control custom-checkbox">';
                                    echo '<input class="custom-control-input checkbox-project" type="checkbox" id="IdProject_Form-' . $UrutProject . '" value="' . $IdProjectForm_Form . '">';
                                    echo '<label for="IdProject_Form-' . $UrutProject . '" class="custom-control-label">' . $IdProjectForm_Form . '-' . $NmProjectForm_Form . '</label>';
                                    echo '</div>';

                                    $UrutProject++;
                                }

                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm">
                        <div class="form-group">
                            <label for="TaxPeriode_Form" class="col-sm col-form-label text-muted">VAT Selection</label>

                            <div class="col-sm-8">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input class="custom-control-input" type="checkbox" id="checkAllTax">
                                    <label for="checkAllTax" class="custom-control-label font-weight-bold text-primary">Select All VAT</label>
                                </div>
                                <?php
                                $UrutTax = 1;
                                $q1 = mysqli_query($koneksi, "SELECT
                                                            IdTax AS IdPph_Form, 
                                                            KetTax
                                                        FROM
                                                            ms_tax
                                                        WHERE
                                                            NmTax = 'PPN' AND
                                                            StatusTax = 'y' AND
                                                            IdTax != '100'
                                                        ORDER BY
                                                            KetTax
                                                    ");

                                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                    $IdPph_Form = $data_q1['IdPph_Form'];
                                    $KetTax = $data_q1['KetTax'];

                                    echo '<div class="custom-control custom-checkbox">';
                                    echo '<input class="custom-control-input checkbox-tax" type="checkbox" id="IdPph_Form-' . $UrutTax . '" value="' . $IdPph_Form . '">';
                                    echo '<label for="IdPph_Form-' . $UrutTax . '" class="custom-control-label">'  . $KetTax . '</label>';
                                    echo '</div>';

                                    $UrutTax++;
                                }

                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-sm text-right align-self-end">
                    <div class="form-group">
                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                            <input type="checkbox" class="custom-control-input" id="SwitchNext1">
                            <label class="custom-control-label" for="SwitchNext1">Next</label>
                        </div>
                    </div>
                </div>
            </div>

            <input type="number" id="JumlahDataProject_Form" value="<?php echo $UrutProject - 1; ?>" readonly hidden>
            <input type="number" id="JumlahDataPph_Form" value="<?php echo $UrutTax - 1; ?>" readonly hidden>

        </div>

        <!-- check all id project -->
        <script>
            document.getElementById('checkAllProjects').addEventListener('change', function() {
                const isChecked = this.checked;
                const checkboxes = document.querySelectorAll('.checkbox-project');

                checkboxes.forEach(function(cb) {
                    cb.checked = isChecked;
                });
            });
        </script>

        <!-- check all id taxes -->
        <script>
            document.getElementById('checkAllTax').addEventListener('change', function() {
                const isChecked = this.checked;
                const checkboxes = document.querySelectorAll('.checkbox-tax');

                checkboxes.forEach(function(cb) {
                    cb.checked = isChecked;
                });
            });
        </script>
    </div>
<?php
} else {
?>
    <div class="row">
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fa-regular fa-calendar-days"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Tax Periode</span>
                    <span class="info-box-number"><?php echo $TaxPeriode_Dba; ?></span>
                </div>
            </div>
        </div>

        <?php
        if ($StatusTaxPphHd_Dba == 'c' or $StatusTaxPphHd_Dba == 'd' or $StatusTaxPphHd_Dba == 'e') {
            if ($SelisihPpn_Dba < 0) {
        ?>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="fa-solid fa-share-from-square"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Submit to Finance</span>
                            <span class="info-box-number">
                                <div class="row">
                                    <div class="col-sm">
                                        Id Billing : <?php echo $IdBilling_Dba; ?>
                                    </div>
                                    <div class="col-sm-3 text-right">
                                        <a href="UploadFile/Tax/IdBilling/<?php echo $FotoIdBilling_Dba; ?>" target="_new" style="text-decoration: none; color:aqua"><i class="fa-solid fa-download"></i></a>
                                    </div>
                                </div>
                            </span>
                        </div>
                    </div>
                </div>
            <?php
            }
        }

        if ($StatusTaxPphHd_Dba == 'd' or $StatusTaxPphHd_Dba == 'e') {
            if ($SelisihPpn_Dba < 0) {
            ?>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="fa-solid fa-check-to-slot"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Finance Paid</span>
                            <span class="info-box-number">
                                <div class="row">
                                    <div class="col-sm">
                                        Voucher : <?php echo $IdMsVoucher; ?>
                                    </div>
                                    <div class="col-sm-3 text-right">
                                        <a href="UploadFile/Finance/BuktiTransfer/<?php echo  $FotoBukti; ?>" target="_new" style="text-decoration: none; color:aqua"><i class="fa-solid fa-download"></i></a>
                                    </div>
                                </div>
                            </span>
                        </div>
                    </div>
                </div>
        <?php
            }
        }
        ?>
    </div>
<?php
}
?>




<!-- BAWAH -->
<?php
//echo '$StatusTaxPphHd_Dba = '.$StatusTaxPphHd_Dba.'<br>';
if ($StatusTaxPphHd_Dba == 'a') {
?>
    <div class="row">
        <div class="col-sm">
            <span id="DetailNext1"></span>
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailNext1" style="display:none" />
        </div>
    </div>
<?php
} else {
?>
    <!------ PAJAK MASUKAN (BUY)------>
    <div class="card card-success card-outline">
        <div class="card-header">
            <h3 class="card-title text-sm">VAT INCOMING</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times fa-xs"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-sm table-hover" style="width: 100%;" id='TableId_In'>
                <thead>
                    <tr>
                        <th style="width: 3%;">No</th>
                        <th style="width: 15%;">Vendor</th>
                        <th style="width: 10%;">Tax Id</th>
                        <th style="width: 5%;">Tax Desc</th>
                        <th style="width: 10%;">Tax Invoice</th>
                        <th style="width: 10%;">Tax Date</th>
                        <th style="width: 10%;">Comercial Inv</th>
                        <th style="width: 10%;">Reference</th>
                        <th style="width: 10%;">Op Unit</th>
                        <th class="text-right" style="width: 8%;">Tax Base</th>
                        <th class="text-right" style="width: 8%;">Tax Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //echo 'IdTaxPphHd = ' . $IdTaxPphHd . '<br>';
                    $Urut_In = 1;
                    $GtDpp_Total_In = 0; //TOTAL
                    $GtPpn_Total_In = 0; //TOTAL

                    $GtDpp_080_In = 0; //080
                    $GtPpn_080_In = 0; //080


                    //cek ini
                    $q1 = mysqli_query($koneksi, "SELECT 
                                                        tr_tax_hd.IdTaxHd AS IdTaxHd_In,
                                                        ms_tax.KetTax AS KetTax_In,
                                                        tr_tax_hd.NoDoc AS ComInvNo_In,
                                                        tr_tax_hd.TglFaktur AS TglFaktur_In,
                                                        tr_tax_hd.NoReferensi AS NoRef_In,
                                                        tr_finance_invtagihan.IdSupplier AS IdSupplier_In,
                                                        tr_tax_hd.DppNilaiLain AS Dpp_In,
                                                        tr_tax_hd.Amount AS NilaiTax_In,
                                                        tr_finance_invtagihan.IdProject AS IdProject_In,
                                                        tr_project.NmProject AS NmProject_In,
                                                        tr_tax_hd.NoFaktur AS NoFaktur_In
                                                    FROM
                                                        tr_tax_hd
                                                    JOIN ms_tax 
                                                        ON tr_tax_hd.IdTax = ms_tax.IdTax
                                                    JOIN tr_finance_invtagihan 
                                                        ON tr_tax_hd.NoReferensi = tr_finance_invtagihan.IdTransaksi
                                                    JOIN tr_project 
                                                        ON tr_finance_invtagihan.IdProject = tr_project.IdProject 
                                                    JOIN tr_tax_vat_dt
                                                        ON tr_tax_hd.IdTaxHd = tr_tax_vat_dt.IdTax
                                                    WHERE
                                                        tr_tax_vat_dt.IdTaxVatHd = '$IdTaxPphHd' AND
                                                        tr_tax_hd.StatusTaxHd = 'c' AND
                                                        tr_tax_hd.KeluarMasuk = 'i' 
                                                    GROUP BY
                                                        tr_tax_hd.IdTaxHd
                                                    ORDER BY
                                                        tr_tax_hd.TglFaktur
                                                    ");


                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                        $IdTaxHd_In = $data_q1['IdTaxHd_In'];
                        $TglFaktur_In = $data_q1['TglFaktur_In'];

                        $IdSupplier_In = $data_q1['IdSupplier_In'];
                        if (is_numeric($IdSupplier_In)) {
                            //ambil dari table suplier
                            $TaxDoc = 'NPWP';
                            $q2 = mysqli_query($koneksi, "SELECT
                                                                    ms_supplier.NmSupplier,
                                                                    ms_supplier.Npwp AS TaxId
                                                                FROM
                                                                    ms_supplier
                                                                WHERE
                                                                    ms_supplier.IdSupplier  = '$IdSupplier_In'
                                                                ");
                        } else {
                            //ambil dari table mandor
                            $TaxDoc = 'NIK';
                            $q2 = mysqli_query($koneksi, "SELECT
                                                                    ms_mandor.NmMandor AS NmSupplier,
                                                                    ms_mandor.NoIdPengenal  AS TaxId
                                                                FROM
                                                                    ms_mandor
                                                                WHERE
                                                                    ms_mandor.IdMandor  = '$IdSupplier_In'
                                                                ");
                        }


                        $data_q2 = mysqli_fetch_assoc($q2);
                        $NmSupplier_In = $data_q2['NmSupplier'];
                        $TaxId_In = $data_q2['TaxId'];

                        $NoFaktur_In = $data_q1['NoFaktur_In'];
                        $Dpp_In = $data_q1['Dpp_In'];
                        $NilaiTax_In = $data_q1['NilaiTax_In'];
                        $KetTax_In = $data_q1['KetTax_In'];
                        $ComInvNo_In = $data_q1['ComInvNo_In'];
                        $IdProject_In = $data_q1['IdProject_In'];
                        $NmProject_In = $data_q1['NmProject_In'];
                        $NoRef_In = $data_q1['NoRef_In'];

                        $GtDpp_Total_In = $GtDpp_Total_In + $Dpp_In;
                        $GtPpn_Total_In = $GtPpn_Total_In + $NilaiTax_In;

                        $TigaDigitFp_In = substr($NoFaktur_In, 0, 3);
                        if ($TigaDigitFp_In == '080' OR $TigaDigitFp_In == '081'  OR $TigaDigitFp_In == '082'  OR $TigaDigitFp_In == '083'  OR $TigaDigitFp_In == '084'  OR $TigaDigitFp_In == '085' OR $TigaDigitFp_In == '008') {
                            $GtDpp_080_In = $GtDpp_080_In - $Dpp_In;
                            $GtPpn_080_In = $GtPpn_080_In - $NilaiTax_In;
                        }

                    ?>
                        <tr>
                            <td><?php echo $Urut_In; ?></td>
                            <td><?php echo $NmSupplier_In; ?></td>
                            <td><?php echo $TaxId_In; ?></td>
                            <td><?php echo $KetTax_In; ?></td>
                            <td><?php echo $NoFaktur_In; ?></td>
                            <td><?php echo datetoindo($TglFaktur_In); ?></td>

                            <td><?php echo $ComInvNo_In; ?></td>
                            <td><?php echo $NoRef_In; ?></td>
                            <td><?php echo $IdProject_In . ' - ' . $NmProject_In; ?></td>
                            <td class="text-right"><?php echo number_format($Dpp_In); ?></td>
                            <td class="text-right"><?php echo number_format($NilaiTax_In); ?></td>
                        </tr>

                        <input type="number" id="IdTaxHdIn-<?php echo $Urut_In; ?>" name="IdTaxHdIn-<?php echo $Urut_In; ?>" value="<?php echo $IdTaxHd_In; ?>" readonly hidden>
                    <?php
                        $Urut_In++;
                    }

                    $GtDpp_In = $GtDpp_Total_In + $GtDpp_080_In;
                    $GtPpn_In = $GtPpn_Total_In + $GtPpn_080_In;
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="9">VAT INCOMING TOTAL</th>
                        <th class="text-right"><?php echo number_format($GtDpp_Total_In); ?></th>
                        <th class="text-right"><?php echo number_format($GtPpn_Total_In); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>


    <!------ PAJAK KELUARAN (SELL) ------>
    <div class="card card-danger card-outline">
        <div class="card-header">
            <h3 class="card-title text-sm">VAT OUTGOING</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times fa-xs"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-sm table-hover" style="width: 100%;" id="TableId_Out">
                <thead>
                    <tr>
                        <th style="width: 3%;">No</th>
                        <th style="width: 15%;">Vendor</th>
                        <th style="width: 10%;">Tax Id</th>
                        <th style="width: 5%;">Tax Desc</th>
                        <th style="width: 10%;">Tax Invoice</th>
                        <th style="width: 10%;">Tax Date</th>
                        <th style="width: 10%;">Comercial Inv</th>
                        <th style="width: 10%;">Reference</th>
                        <th style="width: 10%;">Op Unit</th>
                        <th class="text-right" style="width: 8%;">Tax Base</th>
                        <th class="text-right" style="width: 8%;">Tax Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $Urut_Out = 1;

                    $GtDpp_Total_Out = 0; //TOTAL
                    $GtPpn_Total_Out = 0; //TOTAL

                    $GtDpp_080_Out = 0; //080
                    $GtPpn_080_Out = 0; //080

                    $q3 = mysqli_query($koneksi, "SELECT 
                                                        tr_tax_hd.IdTaxHd AS IdTaxHd_Out,
                                                        ms_tax.KetTax AS KetTax_Out,
                                                        tr_tax_hd.NoDoc AS ComInvNo_Out,
                                                        tr_tax_hd.TglFaktur AS TglFaktur_Out,
                                                        tr_tax_hd.NoReferensi AS NoRef_Out,
                                                        tr_invoice_inflow.IdCustomer AS IdCustomer_Out,
                                                        tr_tax_hd.DppNilaiLain AS Dpp_Out,
                                                        tr_tax_hd.Amount AS NilaiTax_Out,
                                                        tr_invoice_inflow.IdProject AS IdProject_Out,
                                                        tr_project.NmProject AS NmProject_Out,
                                                        tr_tax_hd.NoFaktur AS NoFaktur_Out
                                                    FROM
                                                        tr_tax_vat_dt,
                                                        tr_tax_hd,
                                                        ms_tax,
                                                        tr_invoice_inflow,
                                                        tr_project
                                                    WHERE
                                                        tr_tax_vat_dt.IdTaxVatHd = '$IdTaxPphHd' AND
                                                        tr_tax_vat_dt.IdTax = tr_tax_hd.IdTaxHd AND
                                                        tr_tax_hd.StatusTaxHd = 'c' AND
                                                        tr_tax_hd.KeluarMasuk = 'o' AND
                                                        tr_tax_hd.IdTax = ms_tax.IdTax AND
                                                        tr_tax_hd.NoDoc = tr_invoice_inflow.InvNo AND
                                                        tr_tax_hd.NoReferensi = tr_invoice_inflow.NoTransaksi AND
                                                        tr_project.IdProject = tr_invoice_inflow.IdProject
                                                    ORDER BY
                                                        tr_tax_hd.TglFaktur
                                                    ");
                    while ($data_q3 = mysqli_fetch_assoc($q3)) {
                        $IdTaxHd_Out = $data_q3['IdTaxHd_Out'];
                        $TglFaktur_Out = $data_q3['TglFaktur_Out'];

                        $IdCustomer_Out = $data_q3['IdCustomer_Out'];

                        //ambil dari table mcustomer
                        $q21 = mysqli_query($koneksi, "SELECT
                                                            ms_customer.NmCustomer AS NmCustomer,
                                                            ms_customer.Npwp  AS TaxId
                                                        FROM
                                                            ms_customer
                                                        WHERE
                                                            ms_customer.IdCustomer  = '$IdCustomer_Out'
                                                        ");

                        $data_q21 = mysqli_fetch_assoc($q21);
                        $NmCustomer_Out = $data_q21['NmCustomer'];
                        $TaxId_Out = $data_q21['TaxId'];

                        $NoFaktur_Out = $data_q3['NoFaktur_Out'];
                        $Dpp_Out = $data_q3['Dpp_Out'];
                        $NilaiTax_Out = $data_q3['NilaiTax_Out'];
                        $KetTax_Out = $data_q3['KetTax_Out'];
                        $ComInvNo_Out = $data_q3['ComInvNo_Out'];
                        $IdProject_Out = $data_q3['IdProject_Out'];
                        $NmProject_Out = $data_q3['NmProject_Out'];
                        $NoRef_Out = $data_q3['NoRef_Out'];

                        $GtDpp_Total_Out = $GtDpp_Total_Out + $Dpp_Out;
                        $GtPpn_Total_Out = $GtPpn_Total_Out + $NilaiTax_Out;

                        $TigaDigitFp_Out = substr($NoFaktur_Out, 0, 3);
                        if  ($TigaDigitFp_Out == '030' OR $TigaDigitFp_Out == '031'  OR $TigaDigitFp_Out == '032'  OR $TigaDigitFp_Out == '033'  OR $TigaDigitFp_Out == '034' OR $TigaDigitFp_Out == '035' OR $TigaDigitFp_Out == '070' OR $TigaDigitFp_Out == '071' OR $TigaDigitFp_Out == '072' OR $TigaDigitFp_Out == '073' OR $TigaDigitFp_Out == '074' OR $TigaDigitFp_Out == '075' OR $TigaDigitFp_Out == '007' OR $TigaDigitFp_Out == '003') {
                            $GtDpp_080_Out = $GtDpp_080_Out - $Dpp_Out;
                            $GtPpn_080_Out = $GtPpn_080_Out - $NilaiTax_Out;
                        }

                    ?>
                        <tr>
                            <td><?php echo $Urut_Out; ?></td>
                            <td><?php echo $NmCustomer_Out; ?></td>
                            <td><?php echo $TaxId_Out; ?></td>
                            <td><?php echo $KetTax_Out; ?></td>
                            <td><?php echo $NoFaktur_Out; ?></td>
                            <td><?php echo datetoindo($TglFaktur_Out); ?></td>
                            <td><?php echo $ComInvNo_Out; ?></td>
                            <td><?php echo $NoRef_Out; ?></td>
                            <td><?php echo $IdProject_Out . ' - ' . $NmProject_Out; ?></td>
                            <td class="text-right"><?php echo number_format($Dpp_Out); ?></td>
                            <td class="text-right"><?php echo number_format($NilaiTax_Out); ?></td>
                        </tr>

                        <input type="number" id="IdTaxHdOut-<?php echo $Urut_Out; ?>" name="IdTaxHdOut-<?php echo $Urut_Out; ?>" value="<?php echo $IdTaxHd_Out; ?>" readonly hidden>
                    <?php
                        $Urut_Out++;
                    }

                    $GtDpp_Out = $GtDpp_Total_Out + $GtDpp_080_Out;
                    $GtPpn_Out = $GtPpn_Total_Out + $GtPpn_080_Out;
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="9">VAT OUTGOING TOTAL</th>
                        <th class="text-right"><?php echo number_format($GtDpp_Total_Out); ?></th>
                        <th class="text-right"><?php echo number_format($GtPpn_Total_Out); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!------ RESUME ------>
    <?php
    //mengambil kompensasi terakhir
    list($bulan, $tahun) = explode('-', $TaxPeriode_Dba);
    $TaxPeriodeDbaFix = $tahun . '-' . $bulan;

    $q4 = mysqli_query($koneksi, "
                                SELECT 
                                    DppAkhirKompensasi,
                                    PpnAkhirKompensasi
                                FROM 
                                    tr_tax_vat_hd
                                WHERE 
                                    CONCAT(RIGHT(TaxPeriode, 4), '-', LEFT(TaxPeriode, 2)) < '$TaxPeriodeDbaFix'
                                ORDER BY 
                                    CONCAT(RIGHT(TaxPeriode, 4), '-', LEFT(TaxPeriode, 2)) DESC
                            ");

    $data_q4 = mysqli_fetch_assoc($q4);
    $PpnAkhirKompensasiCek = $data_q4['PpnAkhirKompensasi'];
    $DppAkhirKompensasiCek = $data_q4['DppAkhirKompensasi'];


    if ($PpnAkhirKompensasiCek == '') {
        $PpnAkhirKompensasi = 0;
        $DppAkhirKompensasi = 0;
    } else {
        $PpnAkhirKompensasi = $PpnAkhirKompensasiCek;
        $DppAkhirKompensasi = $DppAkhirKompensasiCek;
    }


    $SelisihDpp = ($GtDpp_In + $DppAkhirKompensasi) - $GtDpp_Out;
    $SelisihPpn = ($GtPpn_In + $PpnAkhirKompensasi) - $GtPpn_Out;

    //nexr kompensasi
    if ($SelisihPpn <= 0) {
        $DppNextKompensasi = 0;
        $PpnNextKompensasi = 0;
    } else {
        $DppNextKompensasi = $SelisihDpp;
        $PpnNextKompensasi = $SelisihPpn;
    }
    ?>


    <div class="card card-warning card-outline">
        <div class="card-header">
            <h3 class="card-title text-sm">RESUME</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times fa-xs"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div style="display: flex; justify-content: space-between;">
                <!-- PPN MASUK -->
                <div style="width: 45%;">
                    <h6>VAT INCOMING</h6>
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th class="text-right">Tax Base</th>
                                <th class="text-right">Tax Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Total Transaksi</td>
                                <td class="text-right"><?php echo number_format($GtDpp_Total_In); ?></td>
                                <td class="text-right"><?php echo number_format($GtPpn_Total_In); ?></td>
                            </tr>
                            <tr>
                                <td>Total Transaksi yang dibebaskan dari PPN</td>
                                <td class="text-right"><?php echo number_format($GtDpp_080_In); ?></td>
                                <td class="text-right"><?php echo number_format($GtPpn_080_In); ?></td>
                            </tr>
                        </tbody>
                        <tbod>
                            <tr>
                                <th>PPN Masukan yang dapat diperhitungkan</th>
                                <td class="text-right"><?php echo number_format($GtDpp_In); ?></td>
                                <td class="text-right"><?php echo number_format($GtPpn_In); ?></td>
                            </tr>
                        </tbod>
                    </table>
                </div>


                <!-- PPN keluaran -->
                <div style="width: 45%;">
                    <h6>VAT OUTGOING</h6>
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th class="text-right">Tax Base</th>
                                <th class="text-right">Tax Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Total Transaksi</td>
                                <td class="text-right"><?php echo number_format($GtDpp_Total_Out); ?></td>
                                <td class="text-right"><?php echo number_format($GtPpn_Total_Out); ?></td>
                            </tr>
                            <tr>
                                <td>Total Transaksi dipungut oleh pemungut PPN</td>
                                <td class="text-right"><?php echo number_format($GtDpp_080_Out); ?></td>
                                <td class="text-right"><?php echo number_format($GtPpn_080_Out); ?></td>
                            </tr>
                        </tbody>
                        <tbod>
                            <tr>
                                <th>PPN Keluaran yang dapat diperhitungkan</th>
                                <td class="text-right"><?php echo number_format($GtDpp_Out); ?></td>
                                <td class="text-right"><?php echo number_format($GtPpn_Out); ?></td>
                            </tr>
                        </tbod>
                    </table>
                </div>



            </div>

            <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
                <!-- Resume -->
                <div style="width: 50%; padding: 10px;" class="border border-warning">
                    <h6>RESUME</h6>
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th class="text-right">Tax Base</th>
                                <th class="text-right">Tax Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Kompensasi</td>
                                <td class="text-right"><?php echo number_format($DppAkhirKompensasi); ?></td>
                                <td class="text-right"><?php echo number_format($PpnAkhirKompensasi); ?></td>
                            </tr>
                            <tr>
                                <td>Incoming VAT</td>
                                <td class="text-right"><?php echo number_format($GtDpp_In); ?></td>
                                <td class="text-right"><?php echo number_format($GtPpn_In); ?></td>
                            </tr>

                            <tr>
                                <td>Outgoing VAT</td>
                                <td class="text-right"><?php echo number_format($GtDpp_Out); ?></td>
                                <td class="text-right"><?php echo number_format($GtPpn_Out); ?></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>
                                    <?php
                                    if ($SelisihPpn < 0) {
                                        echo 'PPN YANG HARUS DISETOR ';
                                    } else if ($SelisihPpn > 0) {
                                        echo 'PPN YANG AKAN DIKOMPENSASI KE MASA PAJAK BERIKUTNYA';
                                    } else {
                                        echo 'PPN KELUARAN = PPN MASUKAN';
                                    }
                                    ?>
                                </th>
                                <th class="text-right">
                                    <?php
                                    if ($SelisihDpp < 0) {
                                        echo number_format(0 - $SelisihDpp);
                                    } else if ($SelisihDpp > 0) {
                                        echo number_format($SelisihDpp);
                                    } else {
                                        echo number_format($SelisihDpp);
                                    }
                                    ?>
                                </th>
                                <th class="text-right">
                                    <?php
                                    if ($SelisihPpn < 0) {
                                        echo number_format(0 - $SelisihPpn);
                                    } else if ($SelisihPpn > 0) {
                                        echo number_format($SelisihPpn);
                                    } else {
                                        echo number_format($SelisihPpn);
                                    }
                                    ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <input type="number" id="TotalDpp_In" name="TotalDpp_In" value="<?php echo $GtDpp_In; ?>" readonly hidden>
    <input type="number" id="TotalPpn_In" name="TotalPpn_In" value="<?php echo $GtPpn_In; ?>" readonly hidden>

    <input type="number" id="TotalDpp_Out" name="TotalDpp_Out" value="<?php echo $GtDpp_Out; ?>" readonly hidden>
    <input type="number" id="TotalPpn_Out" name="TotalPpn_Out" value="<?php echo $GtPpn_Out; ?>" readonly hidden>

    <input type="number" id="SelisihDpp" name="SelisihDpp" value="<?php echo $SelisihDpp; ?>" readonly hidden>
    <input type="number" id="SelisihPpn" name="SelisihPpn" value="<?php echo $SelisihPpn; ?>" readonly hidden>
    <input type="text" id="TotalPajak_Default" name="TotalPajak_Default" value="<?php echo number_format(0  - $SelisihPpn, 0, ',', '.'); ?>" readonly hidden>


    <input type="number" id="DppNextKompensasi" name="DppNextKompensasi" value="<?php echo $DppNextKompensasi; ?>" readonly hidden>
    <input type="number" id="PpnNextKompensasi" name="PpnNextKompensasi" value="<?php echo $PpnNextKompensasi; ?>" readonly hidden>

    <input type="number" id="GtDpp_080_In" name="GtDpp_080_In" value="<?php echo 0 - $GtDpp_080_In; ?>" readonly hidden> <!-- IN tidak di perhitungkan -->
    <input type="number" id="GtPpn_080_In" name="GtPpn_080_In" value="<?php echo 0 - $GtPpn_080_In; ?>" readonly hidden> <!-- IN tidak di perhitungkan -->

    <input type="number" id="GtDpp_080_Out" name="GtDpp_080_Out" value="<?php echo 0 - $GtDpp_080_Out; ?>" readonly hidden> <!-- OUT tidak di perhitungkan -->
    <input type="number" id="GtPpn_080_Out" name="GtPpn_080_Out" value="<?php echo 0 - $GtPpn_080_Out; ?>" readonly hidden> <!-- OUT tidak di perhitungkan -->

    <input type="number" id="PpnAkhirKompensasi_Final" name="PpnAkhirKompensasi_Final" value="<?php echo $PpnAkhirKompensasi; ?>" readonly hidden> <!-- untuk finalize kompensasi teraklhir sebelum bulan ini -->

<?php
}
?>


<!-- datetime -->
<script>
    $('#TaxPeriode').datetimepicker({
        format: 'MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- switch next 1 -->
<script>
    let NilaiNext1 = 1; // Deklarasikan di luar kondisi if-else

    $(document).ready(function() {
        $("#SwitchNext1").on('change', function() {
            if ($(this).is(':checked')) {
                NilaiNext1 = 1; // Nilai saat switch dicentang
                $('#wasa input').prop("readonly", "readonly");
                $('#wasa input[type="checkbox"]').prop("disabled", true);
                //$('#wasa input[type="checkbox"]').css("pointer-events", "none");
            } else {
                NilaiNext1 = 0; // Nilai saat switch tidak dicentang
                $('#wasa input').prop("readonly", "");
                $('#wasa input[type="checkbox"]').prop("disabled", false);
                //$('#wasa input[type="checkbox"]').css("pointer-events", "");
            }


            let taxPeriode = $('#TaxPeriode_Form').val();

            //Tax
            let dataTax = [];
            let JumlahDataTax = $('#JumlahDataPph_Form').val();
            for (let i = 1; i <= JumlahDataTax; i++) {
                // Periksa apakah checkbox tercentang
                if ($('#IdPph_Form-' + i).is(':checked')) {
                    let IdPph = $('#IdPph_Form-' + i).val(); // Ambil IdPph_Form dari checkbox yang tercentang

                    dataTax.push({
                        a_IdPph: IdPph, // ID Pph yang tercentang
                        a_TaxPeriode: taxPeriode,
                        a_NilaiNext1: NilaiNext1
                    });
                }
            }

            //Project
            let dataProject = [];
            let JumlahDataProject = $('#JumlahDataProject_Form').val();
            for (let j = 1; j <= JumlahDataProject; j++) {
                // Periksa apakah checkbox tercentang
                if ($('#IdProject_Form-' + j).is(':checked')) {
                    let IdProject = $('#IdProject_Form-' + j).val();

                    dataProject.push({
                        a_IdProject: IdProject,
                        a_TaxPeriode: taxPeriode,
                        a_NilaiNext1: NilaiNext1
                    });
                }
            }

            // Combine dataTax and dataProject into one object
            let combinedData = {
                dataTax: dataTax,
                dataProject: dataProject
            };


            // Kirim data ke server menggunakan Fetch API
            fetch('Pages/Tax/VatTransaction/TransactionList/NewTransaction/Detail_Next1.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(combinedData)
                })
                .then(response => response.text()) // Mengambil response dari server
                .then(result => {
                    console.log('Response from PHP:', result);
                    // Menampilkan hasil response di halaman
                    document.getElementById('DetailNext1').innerHTML = result;
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
    });
</script>

<!-- submit to finance -->
<script>
    function SubmitToFinance() {
        $("#PesanError_SubmitToFinance, #BtnReset_SubmitToFinance, #Loading_SubmitToFinance").hide();
        $("#ModalTitle_SubmitToFinance").html("Submit to Finance");
        $('#Form_SubmitToFinance').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdTaxPphHd = $("#IdTaxPphHd").val();
        $("#IdTaxPphHd_FormAdd").val(IdTaxPphHd).attr("readonly", "readonly");

        var TotalPajak_Default = $("#TotalPajak_Default").val();
        $("#TotalPajak_FormAdd").val(TotalPajak_Default).attr("readonly", "readonly");

        var TotalPpn_In = $("#TotalPpn_In").val();
        $("#TotalPpn_In_FormAdd").val(TotalPpn_In).attr("readonly", "readonly");

        var TotalPpn_Out = $("#TotalPpn_Out").val();
        $("#TotalPpn_Out_FormAdd").val(TotalPpn_Out).attr("readonly", "readonly");

    }
</script>

<!-- table properties IN -->
<script>
    $(function() {
        $('#TableId_In').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
            "order": [6, "asc"],
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TableId_In_wrapper .col-md-6:eq(0)');
    });
</script>

<!-- table properties OUT -->
<script>
    $(function() {
        $('#TableId_Out').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
            "order": [6, "asc"],
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TableId_Out_wrapper .col-md-6:eq(0)');
    });
</script>