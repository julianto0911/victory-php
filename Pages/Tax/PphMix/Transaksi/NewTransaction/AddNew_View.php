<?php
//mengambil data awal
//cek data sebelumbnya sauda ada atau belumn
$q4 = mysqli_query($koneksi, "SELECT
                                        tr_tax_pph_hd.StatusTaxPphHd AS StatusTaxPphHd_Dba,
                                        tr_tax_pph_hd.TaxPeriode AS TaxPeriode_Dba,
                                        tr_tax_pph_hd.TotalPajak AS TotalPajak_Dba,
                                        tr_tax_pph_hd.IdBilling AS IdBilling_Dba,
                                        tr_tax_pph_hd.FotoIdBilling AS FotoIdBilling_Dba
                                    FROM
                                        tr_tax_pph_hd
                                    WHERE
                                        tr_tax_pph_hd.IdTaxPphHd  = '$IdTaxPphHd'
                                ");
$data_q4 = mysqli_fetch_assoc($q4);
$StatusTaxPphHd_Dba = $data_q4['StatusTaxPphHd_Dba'];
$TaxPeriode_Dba = $data_q4['TaxPeriode_Dba'];
$TotalPajak_Dba = $data_q4['TotalPajak_Dba'];

$IdBilling_Dba = $data_q4['IdBilling_Dba'];
$FotoIdBilling_Dba = $data_q4['FotoIdBilling_Dba'];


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
                                    tr_tax_pph_hd,
                                    tr_ncb_hd,
                                    tr_ncb_payment
                                WHERE	
                                    tr_tax_pph_hd.IdTaxPphHd = '$IdTaxPphHd' AND
                                    tr_tax_pph_hd.NoReffBayar = tr_ncb_hd.IdNcbHd AND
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
                                    tr_tax_pph_hd,
                                    tr_ncb_hd,
                                    tr_ncb_payment
                                WHERE	
                                    tr_tax_pph_hd.IdTaxPphHd = '$IdTaxPphHd' AND
                                    tr_tax_pph_hd.NoReffBayar = tr_ncb_hd.IdNcbHd AND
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
                <a onclick="location.href='media?page=f300&<?php echo ('detail_1=4'); ?>'" class=" btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back</a>
            </div>

            <?php
            if ($StatusTaxPphHd_Dba == 'b') {

                //reset
                echo '<div class="col-sm-2">';
                echo '<input type="submit" name="Save_Reset" value="Reset" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`Apakah anda yakin akan reset data ini ?`);" />';
                echo '</div>';

                //send to finance
                echo '<div class="col-sm-2">';
                echo '<a data-toggle="modal" data-target="#Form_SubmitToFinance" onclick="SubmitToFinance()" class="btn btn-success btn-xs col-sm form-group">Submit to finance</a>';
                echo '</div>';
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
<input type="text" id="TotalPajak_Default" name="TotalPajak_Default" value="<?php echo number_format($TotalPajak_Dba, 0, ',', '.'); ?>" readonly hidden>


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
                            <label for="TaxPeriode_Form" class="col-sm col-form-label text-muted">Payment Periode</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="TaxPeriode" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TaxPeriode" id="TaxPeriode_Form" required />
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
                                                                IdProject != '0' AND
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
                            <label for="TaxPeriode_Form" class="col-sm col-form-label text-muted">WHT Selection</label>
                            <div class="col-sm-8">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input class="custom-control-input" type="checkbox" id="checkAllTax">
                                    <label for="checkAllTax" class="custom-control-label font-weight-bold text-primary">Select All WHT</label>
                                </div>
                                <?php
                                $UrutTax = 1;
                                $q1 = mysqli_query($koneksi, "SELECT
                                                                    IdTax AS IdPph_Form, 
                                                                    KetTax
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    NmTax = 'PPH' AND
                                                                    StatusTax = 'y' AND
                                                                    Utama = 'y'
                                                                ORDER BY
                                                                    KetTax
                                                            ");

                                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                    $IdPph_Form = $data_q1['IdPph_Form'];
                                    $KetTax = $data_q1['KetTax'];

                                    echo '<div class="custom-control custom-checkbox">';
                                    echo '<input class="custom-control-input checkbox-tax" type="checkbox" id="IdPph_Form-' . $UrutTax . '" value="' . $IdPph_Form . '">';
                                    echo '<label for="IdPph_Form-' . $UrutTax . '" class="custom-control-label">' . $KetTax . '</label>';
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

        if ($StatusTaxPphHd_Dba == 'd' or $StatusTaxPphHd_Dba == 'e') {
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
        ?>
    </div>
<?php
}
?>

<!-- BAWAH -->
<?php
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
    <div class="card">
        <div class="card-body">
            <table class="table table-sm table-hover" style="width: 100%;" id="TransaksiIdSatu">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Id</th>
                        <th>Vendor</th>
                        <th>Tax Doc</th>
                        <th>Tax Id</th>
                        <th>Project</th>
                        <th>Commercial Inv</th>
                        <th>Commercial Inv Date</th>
                        <th>Reference</th>
                        <th>Tax Description</th>
                        <th class="text-right">Dpp</th>
                        <th class="text-right">Amount</th>
                        <?php
                        if ($StatusTaxPphHd_Dba == 'd') {
                            echo '<th class="text-right">Bupot</th>';
                            echo '<th class="text-right">No Bupot</th>';
                        } else if ($StatusTaxPphHd_Dba == 'e') {
                            echo '<th class="text-right">No Bupot</th>';
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $No = 1;
                    $Gt_NilaiDpp = 0;
                    $Gt_NilaiPph = 0;
                    $q2 = mysqli_query($koneksi, "SELECT
                                                    tr_tax_pph_dt.IdTax,
                                                    ms_tax.KetTax,
                                                    tr_finance_invtagihan.IdSupplier,
                                                    tr_tax_hd.NoDoc AS ComInvNo,
                                                    tr_tax_hd.TglFaktur,
                                                    tr_tax_hd.NoReferensi,
                                                    tr_finance_invtagihan.IdSupplier,
                                                    tr_tax_hd.Dpp,
                                                    tr_tax_hd.Amount,
                                                    tr_tax_hd.NoFaktur,
                                                    tr_finance_invtagihan.IdProject,
                                                    tr_project.NmProject
                                                FROM
                                                    tr_tax_pph_dt,
                                                    tr_tax_hd,
                                                    tr_finance_invtagihan,
                                                    ms_tax,
                                                    tr_project
                                                WHERE
                                                    tr_tax_pph_dt.IdTaxPphHd = '$IdTaxPphHd' AND
                                                    tr_tax_hd.IdTaxHd = tr_tax_pph_dt.IdTax AND
                                                    tr_tax_hd.NoDoc = tr_finance_invtagihan.InvNo AND
                                                    tr_tax_hd.NoReferensi = tr_finance_invtagihan.IdTransaksi AND
                                                    tr_tax_hd.IdTax = ms_tax.IdTax AND
                                                    tr_project.IdProject = tr_finance_invtagihan.IdProject
                                                GROUP BY
                                                    tr_tax_pph_dt.IdTax
                                                
                                            ");

                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                        $IdTax = $data_q2['IdTax'];
                        $KetTax = $data_q2['KetTax'];
                        $IdSupplier  = $data_q2['IdSupplier'];
                        $ComInvNo  = $data_q2['ComInvNo'];
                        $TglFaktur = $data_q2['TglFaktur'];
                        $NoReferensi = $data_q2['NoReferensi'];
                        $Dpp  = $data_q2['Dpp'];
                        $NoFaktur  = $data_q2['NoFaktur'];

                        $NilaiPajak = (0 - $data_q2['Amount']);

                        $Gt_NilaiDpp = $Gt_NilaiDpp + $Dpp;
                        $Gt_NilaiPph = $Gt_NilaiPph + $NilaiPajak;

                        $IdProjectTampil  = $data_q2['IdProject'];
                        $NmProjectTampil  = $data_q2['NmProject'];

                        if (is_numeric($IdSupplier)) {
                            //ambil dari table suplier
                            $TaxDoc = 'NPWP';
                            $q3 = mysqli_query($koneksi, "SELECT
                                                                ms_supplier.NmSupplier,
                                                                ms_supplier.Npwp AS TaxId
                                                            FROM
                                                                ms_supplier
                                                            WHERE
                                                                ms_supplier.IdSupplier  = '$IdSupplier'
                                                            ");
                        } else {
                            //ambil dari table mandor
                            $TaxDoc = 'NIK';
                            $q3 = mysqli_query($koneksi, "SELECT
                                                                ms_mandor.NmMandor AS NmSupplier,
                                                                ms_mandor.NoIdPengenal  AS TaxId
                                                            FROM
                                                                ms_mandor
                                                            WHERE
                                                                ms_mandor.IdMandor  = '$IdSupplier'
                                                            ");
                        }

                        $data_q3 = mysqli_fetch_assoc($q3);
                        $NmSupplier = $data_q3['NmSupplier'];
                        $TaxId = $data_q3['TaxId'];

                    ?>

                        <tr>
                            <td><?php echo $No; ?></td>
                            <td><?php echo $IdTax; ?></td>
                            <td><?php echo $NmSupplier; ?></td>
                            <td><?php echo $TaxDoc; ?></td>
                            <td><?php echo $TaxId; ?></td>
                            <td><?php echo $IdProjectTampil . ' - ' . $NmProjectTampil; ?></td>
                            <td><?php echo $ComInvNo; ?></td>
                            <td><?php echo $TglFaktur; ?></td>
                            <td><?php echo $NoReferensi; ?></td>
                            <td><?php echo $KetTax; ?></td>
                            <td class="text-right"><?php echo number_format($Dpp); ?></td>
                            <td class="text-right"><?php echo number_format($NilaiPajak); ?></td>
                            <?php

                            if ($StatusTaxPphHd_Dba == 'd') {
                                $KetUpload = $IdTaxPphHd . ',' . $IdTax;
                                $q7 = mysqli_query($koneksi, "SELECT
                                                                    NmFile,
                                                                    FileLokasi
                                                                FROM
                                                                    tr_transaksi_upload
                                                                WHERE
                                                                    KetUpload = '$KetUpload'
                                                            ");
                                $data_q7 = mysqli_fetch_assoc($q7);
                                $NmFile = $data_q7['NmFile'];
                                $FileLokasi = $data_q7['FileLokasi'];

                                //echo 'KetUpload = ' . $KetUpload . '<br>';
                                //echo 'NmFile = ' . $NmFile . '<br>';
                                //echo 'FileLokasi = ' . $FileLokasi . '<br>';


                                echo '<td class="text-right">';
                                echo '<a data-toggle="modal" data-target="#Form_AddBupot" onclick="AddBupot(' . $No . ')" class="btn btn-outline-warning btn-xs"><i class="fa-solid fa-pen-to-square"></i></a>';
                                echo '</td>';
                                echo '<td class="text-right">';
                                if ($NmFile != '') {

                                    echo $NoFaktur;
                                    echo '<a href="' . $FileLokasi . '/' . $NmFile . '"  target="_new" style="text-decoration: none; color:aqua"> &nbsp;  &nbsp;  <i class="fa-solid fa-download"></i> </a> &nbsp;  &nbsp; ';
                                    echo '<input type="checkbox" name = "CheckNoBupot" checked value="true" onclick="return false;" required>';
                                } else {
                                    echo '<input type="checkbox" name = "CheckNoBupot" onclick="return false;" required>';
                                }
                                echo '</td>';
                            } else if ($StatusTaxPphHd_Dba == 'e') {
                                $KetUpload = $IdTaxPphHd . ',' . $IdTax;
                                $q7 = mysqli_query($koneksi, "SELECT
                                                                    NmFile,
                                                                    FileLokasi
                                                                FROM
                                                                    tr_transaksi_upload
                                                                WHERE
                                                                    KetUpload = '$KetUpload'
                                                            ");
                                $data_q7 = mysqli_fetch_assoc($q7);
                                $NmFile = $data_q7['NmFile'];
                                $FileLokasi = $data_q7['FileLokasi'];



                                echo '<td class="text-right">';
                                echo $NoFaktur;
                                echo '<a href="' . $FileLokasi . '/' . $NmFile . '"  target="_new" style="text-decoration: none; color:aqua"> &nbsp;  &nbsp;  <i class="fa-solid fa-download"></i> </a> &nbsp;  &nbsp; ';
                                echo '</td>';
                            }

                            ?>
                        </tr>

                        <input type="number" id="IdTax_View-<?php echo $No; ?>" value="<?php echo $IdTax ?>" hidden>
                        <input type="text" id="NmSupplier_View-<?php echo $No; ?>" value="<?php echo $NmSupplier ?>" hidden>
                        <input type="text" id="NoFaktur_View-<?php echo $No; ?>" value="<?php echo $NoFaktur ?>" hidden>

                    <?php
                        $No++;
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="10">TOTAL</th>
                        <th class="text-right"><?php echo number_format($Gt_NilaiDpp); ?></th>
                        <th class="text-right"><?php echo number_format($Gt_NilaiPph); ?></th>
                        <?php
                        if ($StatusTaxPphHd_Dba == 'd') {
                            echo '<th></th>';
                            echo '<th></th>';
                        } else if ($StatusTaxPphHd_Dba == 'e') {
                            echo '<th></th>';
                        }
                        ?>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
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
            fetch('Pages/Tax/PphMix/Transaksi/NewTransaction/Detail_Next1.php', {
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

<!-- add bupot -->
<script>
    function AddBupot(id) {
        $("#PesanError_AddBupot, #BtnReset_AddBupot, #Loading_AddBupot").hide();
        $("#ModalTitle_AddBupot").html("Add Bupot");
        $('#Form_AddBupot').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdTaxPphHd = $("#IdTaxPphHd").val();
        $("#IdTaxPphHd_FormAddBupot").val(IdTaxPphHd).attr("readonly", "readonly");

        //content
        var IdTax_View = $("#IdTax_View-" + id).val();
        $("#IdTax_FormAddBupot").val(IdTax_View).attr("readonly", "readonly");

        var NmSupplier_View = $("#NmSupplier_View-" + id).val();
        $("#NmSupplier_FormAddBupot").val(NmSupplier_View).attr("readonly", "readonly");

        var NoFaktur_View = $("#NoFaktur_View-" + id).val();
        $("#NoBupot_FormAddBupot").val(NoFaktur_View);




    }
</script>

<!-- table properties complete -->
<script>
    $(function() {
        $('#TransaksiIdSatu').DataTable({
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
        }).buttons().container().appendTo('#TransaksiIdSatu_wrapper .col-md-6:eq(0)');
    });
</script>