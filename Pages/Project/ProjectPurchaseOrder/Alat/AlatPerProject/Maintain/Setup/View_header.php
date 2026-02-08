<div class="card card-primary">
    <div class="card-header py-1 px-3">
        <h3 class="card-title text-sm">Header Information</h3>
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
        <div class="row mb-1">
            <div class="col-sm-4">
                <div class="">
                    Request ID
                </div>
            </div>
            <div class="col-sm">
                : <?php echo $IdAlatReqDt; ?>
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-sm-4">
                <div class="">
                    PO No
                </div>
            </div>
            <div class="col-sm">
                : <?php echo $IdSpkAlatbeliHd; ?>
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-sm-4">
                <div class="">
                    Budget No
                </div>
            </div>
            <div class="col-sm">
                : <?php echo $IdTrRapHd; ?>
            </div>
        </div>

        <div class="row mb-1">
            <div class="col-sm-4">
                <div class="">
                    Currency
                </div>
            </div>
            <div class="col-sm">
                <div class="">
                    <?php
                    if ($StatusSpkAlatMainHd == 'a' and $Asal == 'Setup') {
                    ?>
                        <select class="form-control form-control-sm" id="IdCurrency_FormAddSetup" name="IdCurrency_FormAddSetup" required style="width: 100%;">
                            <option value="" disabled>Pilih</option>
                            <?php
                            $q2 = mysqli_query($koneksi, "SELECT IdCurrency, NmCurrency, KetCurrency FROM sys_currency WHERE StatusCurrency = 'y' ORDER BY NmCurrency");
                            while ($data_q2 = mysqli_fetch_array($q2)) {
                                $IdCurrency = $data_q2['IdCurrency'];
                                $NmCurrency = $data_q2['NmCurrency'];
                                $KetCurrency = $data_q2['KetCurrency'];

                                if ($IdCurrency == $IdCurrencyDba) {
                                    echo "<option value=" . $IdCurrency . " selected>" . $NmCurrency . " - " . $KetCurrency . "</option>";
                                } else {
                                    echo "<option value=" . $IdCurrency . ">" . $NmCurrency . " - " . $KetCurrency . "</option>";
                                }
                            }
                            ?>
                        </select>
                    <?php
                    } else {
                        echo ': ' . $NmCurrency . ' - ' . $KetCurrency;
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="row mb-1">
            <div class="col-sm-4">
                <div class="">
                    Vendor
                </div>
            </div>
            <div class="col-sm">
                <div class="">
                    <?php
                    if ($StatusSpkAlatMainHd == 'a' and $Asal == 'Setup') {
                    ?>
                        <select class="form-control form-control-sm select2" id="IdSupplier_FormAddSetup" name="IdSupplier_FormAddSetup" required style="width: 100%;">
                            <option value="" hidden disabled>Pilih</option>
                            <?php
                            $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdSupplier = $data_q1['IdSupplier'];
                                $NmSupplier = $data_q1['NmSupplier'];

                                if ($IdSupplier == $IdSupplierDba) {
                                    echo "<option value=" . $IdSupplier . " selected>" . $NmSupplier . "</option>";
                                } else {
                                    echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
                                }
                            }
                            ?>
                        </select>
                    <?php
                    } else {
                        echo ': ' . $NmSupplier;
                    }
                    ?>
                </div>
            </div>
        </div>


        <div class="row mb-1">
            <div class="col-sm-4">
                <div class="text-muted">
                    Tanggal PO
                </div>
            </div>
            <div class="col-sm">
                <div class="">
                    <?php
                    if ($StatusSpkAlatMainHd == 'a' and $Asal == 'Setup') {
                    ?>
                        <div class="input-group date" id="TgkSpkAlatbeliHd" data-target-input="nearest">
                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TgkSpkAlatbeliHd" id="TgkSpkAlatbeliHd_FormAddSetup" name="TgkSpkAlatbeliHd_FormAddSetup" placeholder="Tanggal" value="<?php echo DatePendek($TglSpkAlatMainHd); ?>" required />
                            <div class="input-group-append" data-target="#TgkSpkAlatbeliHd" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    <?php
                    } else {
                        echo ': ' . datetoindo($TglSpkAlatMainHd);
                    }
                    ?>
                </div>
            </div>
        </div>



        <div class="row mb-1">
            <div class="col-sm-4">
                <div class="text-muted">
                    Payment Term
                </div>
            </div>
            <div class="col-sm">
                <div class="">
                    <?php
                    if ($StatusSpkAlatMainHd == 'a' and $Asal == 'Setup') {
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
                        echo ': ' . $NmPaymentTerm;
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="row mb-1">
            <div class="col-sm-4">
                <div class="text-muted">
                    Payment Desc
                </div>
            </div>
            <div class="col">
                <?php
                if ($StatusSpkAlatMainHd == 'a' and $Asal == 'Setup') {
                    echo '<input type="text" id="KetPayTermDba_FormAddSetup" name="KetPayTermDba_FormAddSetup" value="' . $KetPayTermDba . '" class="form-control form-control-sm col-sm">';
                } else {
                    echo ': ' . $KetPayTermDba;
                }
                ?>

            </div>
        </div>

        <div class="row mb-1">
            <div class="col-sm">
                <div class="">
                    <?php
                    if ($StatusSpkAlatMainHd == 'a' and $Asal == 'Setup') {
                    ?>
                        <textarea id="KetAlatbeliHd_FormAddSetup" name="KetAlatbeliHd_FormAddSetup" class="form-control form-control-sm" placeholder="Catatan ini akan muncul pada lembar PO/SPK (Optional)" rows="4" spellcheck="false"><?php echo $KetAlatMainHd; ?></textarea>
                    <?php
                    } else {
                    ?>
                        <div class="row">
                            <div class="col-sm-4">
                                Keterangan
                            </div>
                            <div class="col-sm">
                                : <?php echo $KetAlatMainHd; ?>
                            </div>
                        </div>

                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>




    </div>
</div>


<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const TgkSpkAlatbeliHd = new tempusDominus.TempusDominus(document.getElementById('TgkSpkAlatbeliHd'), {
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