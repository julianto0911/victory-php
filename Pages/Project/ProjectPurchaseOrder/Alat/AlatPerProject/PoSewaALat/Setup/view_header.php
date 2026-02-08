<div class="col-4">
    <div class="row">
        <div class="col-sm">
            <div class="card card-primary">
                <div class="card-header py-1 px-3">
                    <h3 class="card-title text-sm">Header Information</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand fa-xs"></i></button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus fa-xs"></i></button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times fa-xs"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-1">
                        <div class="row">
                            <div class="col-4 test">Request ID</div>
                            <div class="col"><?php echo $IdAlatReqDt; ?></div>
                        </div>
                    </div>
                    <div class="mb-1">
                        <div class="row">
                            <div class="col-4 test">PO Number</div>
                            <div class="col"><?php echo $IdSpkSewaAlatHd; ?></div>
                        </div>
                    </div>
                    <div class="mb-1">
                        <div class="row">
                            <div class="col-4">PO Date</div>
                            <div class="col">
                                <?php
                                if ($StatusSPkSewaHd == 'a' or $StatusSPkSewaHd == 'h') {
                                    echo '
                                    <div class="input-group date" id="TglSpKSewaHd" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglSpKSewaHd" id="TglSpKSewaHd_FormAddSetup" name="TglSpKSewaHd_FormAddSetup" placeholder="Tanggal" value="' . DatePendek($TglSpKSewaHd) . '" required />
                                        <div class="input-group-append" data-target="#TglSpKSewaHd" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                ';
                                } else {
                                    echo ': ' . datetoindo($TglSpKSewaHd);
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="mb-1">
                        <div class="row">
                            <div class="col-4">Nama Alat</div>
                            <div class="col">
                                <?php
                                if ($StatusSPkSewaHd == 'a' or $StatusSPkSewaHd == 'h') {
                                    echo "<input type = 'text' id='IdMsAlat_FormAddSetup' value='$IdMsAlat' class='form-control form-control-sm' required name='IdMsAlat_FormAddSetup'>";
                                } else {
                                    echo $IdMsAlat;
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="mb-1">
                        <div class="row">
                            <div class="col-4">Vendor</div>
                            <div class="col">
                                <?php
                                if ($StatusSPkSewaHd == 'a' or $StatusSPkSewaHd == 'h') {
                                    echo '<select class="form-control form-control-sm select2" id="IdSupplier_FormAddSetup" name="IdSupplier_FormAddSetup" required style="width:100%">';
                                    echo '<option value="" hidden disabled>Pilih</option>';

                                    $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdSupplierNew = $data_q1['IdSupplier'];
                                        $NmSupplierNew = $data_q1['NmSupplier'];

                                        if ($IdSupplier == $IdSupplierNew) {
                                            echo "<option value=" . $IdSupplierNew . " selected>" . $IdSupplierNew . ' - ' . $NmSupplierNew . "</option>";
                                        } else {
                                            echo "<option value=" . $IdSupplierNew . ">" . $IdSupplierNew . '-' . $NmSupplierNew . "</option>";
                                        }
                                    }

                                    echo '</select>';
                                } else {
                                    echo $NmSupplier;
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="mb-1">
                        <div class="row">
                            <div class="col-4">Periode</div>
                            <div class="col">
                                <?php
                                if ($StatusSPkSewaHd == 'a' or $StatusSPkSewaHd == 'h') {
                                    echo '
                                        <div class="input-group date" id="AwalSewa" data-target-input="nearest">
                                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#AwalSewa" id="AwalSewa_FormAddSetup" name="AwalSewa_FormAddSetup" placeholder="Tanggal" value="' . DatePendek($AwalSewa) . '" required />
                                            <div class="input-group-append" data-target="#AwalSewa" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    ';
                                } else {
                                    echo datetoindo($AwalSewa);
                                }
                                ?>
                            </div>
                            <div class="col">
                                <?php
                                if ($StatusSPkSewaHd == 'a' or $StatusSPkSewaHd == 'h') {
                                    echo '
                                        <div class="input-group date" id="AkhirSewa" data-target-input="nearest">
                                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#AkhirSewa" id="AkhirSewa_FormAddSetup" name="AkhirSewa_FormAddSetup" placeholder="Tanggal" value="' . DatePendek($AkhirSewa) . '" required />
                                            <div class="input-group-append" data-target="#AkhirSewa" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    ';
                                } else {
                                    echo datetoindo($AkhirSewa);
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="mb-1">
                        <div class="row">
                            <div class="col-4">Payment term</div>
                            <div class="col">
                                <?php
                                if ($StatusSPkSewaHd == 'a' or $StatusSPkSewaHd == 'h') {
                                    echo '<select class="form-control form-control-sm" id="IdPaymentTerm_FormAddSetup" name="IdPaymentTerm_FormAddSetup" required>';
                                    echo '  <option value="" disabled>Pilih</option>';

                                    $q3 = mysqli_query($koneksi, "SELECT IdPaymentTerm, NmPaymentTerm FROM ms_payment_term WHERE StatusPaymentTerm = 'y' ORDER BY NmPaymentTerm");
                                    while ($data_q3 = mysqli_fetch_array($q3)) {
                                        $IdPaymentTerm = $data_q3['IdPaymentTerm'];
                                        $NmPaymentTerm = $data_q3['NmPaymentTerm'];

                                        if ($IdPaymentTermDba == $IdPaymentTerm) {
                                            echo "<option value=" . $IdPaymentTerm . " selected>" . $NmPaymentTerm . "</option>";
                                        } else {
                                            echo "<option value=" . $IdPaymentTerm . ">"  . $NmPaymentTerm . "</option>";
                                        }
                                    }

                                    echo '</select>';
                                } else {
                                    echo $NmPaymentTerm;
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="mb-1">
                        <div class="row">
                            <div class="col-4">Payment detail</div>
                            <div class="col">
                                <?php
                                if ($StatusSPkSewaHd == 'a' and $Asal == 'Setup') {
                                    echo '<input type="text" id="KetPayTermDba_FormAddSetup" name="KetPayTermDba_FormAddSetup" value="' . $KetPayTermDba . '" class="form-control form-control-sm col-sm">';
                                } else {
                                    echo $KetPayTermDba;
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-4">SPK Desc</div>
                            <div class="col">
                                <?php
                                if ($StatusSPkSewaHd == 'a' and $Asal == 'Setup') {
                                    echo '<textarea id="KetSpkSewaHd_AddItemSpk" name="KetSpkSewaHd_FormSubmit" class="form-control form-control-sm" placeholder="Keterangan SPK (Optional)" rows="3">' . $KetSpkSewaHd . '</textarea>';
                                } else {
                                    echo $KetSpkSewaHd;
                                }
                                ?>
                            </div>
                        </div>
                    </div>




                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <div class="row text-bold">
                                    <div class="col"><i><?php echo $IdTrRapHdDefault; ?></i></div>
                                </div>
                                <div class="row">
                                    <div class="col"><i><?php echo $KdMsCoaProjectDt; ?></i></div>
                                </div>
                                <div class="row">
                                    <div class="col"><i><?php echo $NmMsCoaProjectDt; ?></i></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-sm">Total Budget</div>
                                    <div class="col-sm text-right"><?php echo number_format($TotalBudget_05, 2, ',', '.'); ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">Used (SPK sewa)</div>
                                    <div class="col-sm text-right"><?php echo number_format($TotalBudgetTerpakai_Sewa, 2, ',', '.'); ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">Used (SPK Beli)</div>
                                    <div class="col-sm text-right"><?php echo number_format($TotalBudgetTerpakai_Beli, 2, ',', '.'); ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">Used (SPK Maintanance)</div>
                                    <div class="col-sm text-right"><?php echo number_format($TotalBudgetTerpakai_Main, 2, ',', '.'); ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">Used (Other Cost)</div>
                                    <div class="col-sm text-right"><?php echo number_format($TotalBudgetTerpakai_AllCost, 2, ',', '.'); ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">Used (Finance Manual Bills)</div>
                                    <div class="col-sm text-right"><?php echo number_format($TotalBudgetTerpakai_Mvb, 2, ',', '.'); ?></div>
                                </div>
                                <div class="row text-bold">
                                    <div class="col-sm">Budget Available</div>
                                    <div class="col-sm text-right"><?php echo number_format($AvailBudget_05, 2, ',', '.'); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!--
    <div class="row">
        <div class="col-sm">
            <?php //include "View_TermCondPoAlat.php"; 
            ?>
        </div>
    </div>
    -->
</div>

<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const TglSpKSewaHd = new tempusDominus.TempusDominus(document.getElementById('TglSpKSewaHd'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });
        const AwalSewa = new tempusDominus.TempusDominus(document.getElementById('AwalSewa'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });

        const AkhirSewa = new tempusDominus.TempusDominus(document.getElementById('AkhirSewa'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });
    });
</script>