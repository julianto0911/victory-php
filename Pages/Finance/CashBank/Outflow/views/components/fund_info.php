<div class="card card-outline card-danger">
    <div class="card-header">
        <h3 class="card-title text-sm">Source of funds</h3>
    </div>
    <div class="card-body">

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <?php
                    if ($StatusNcbHd_Index == 'a' or $StatusNcbHd_Index == 'g') {
                        echo '<select class="form-control form-control-sm" id="IdCashBank" name="IdCashBank" required  style="width:100%"  >';
                    } else {
                        echo '<select class="form-control form-control-sm" id="IdCashBank" name="IdCashBank" required style="pointer-events: none; width:100%">';
                    }
                    ?>

                    <option value="" selected disabled>Select</option>
                    <?php
                    if ($CashBank_Index == 'cash') {
                        echo '<option value="cash" selected>Cash</option>';
                        echo '<option value="bank">Bank</option>';
                    } else if ($CashBank_Index == 'bank') {
                        echo '<option value="cash">Cash</option>';
                        echo '<option value="bank" selected>Bank</option>';
                    } else {
                        echo '<option value="cash">Cash</option>';
                        echo '<option value="bank">Bank</option>';
                    }
                    ?>
                    </select>
                </div>
            </div>
        </div>

        <div id="DetailTampilDiv">
            <?php
            if ($IdCashBankDetail_Index != '') {
                if ($CashBank_Index == 'bank') {
                    if ($StatusNcbHd_Index == 'a' or $StatusNcbHd_Index == 'g') {
                        echo '<select class="form-control select2" id="IdDetailCashBank" required name="IdDetailCashBank" style="width:100%">';
                    } else {
                        echo '<select class="form-control form-control-sm" id="IdDetailCashBank" required name="IdDetailCashBank" style="pointer-events: none; width:100%;">';
                    }
            ?>

                    <option value="" selected disabled>Choose One</option>
                    <?php
                    $q11 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY NmMsBank");
                    while ($data_q11 = mysqli_fetch_array($q11)) {
                        $IdMsBank = $data_q11['IdMsBank'];
                        $NmMsBank = $data_q11['NmMsBank'];
                        $KetMsBank = $data_q11['KetMsBank'];
                        $NoRekening = $data_q11['NoRekening'];

                        if ($IdCashBankDetail_Index == $IdMsBank) {
                            echo "<option value=" . $IdMsBank . " selected>" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                        } else {
                            echo "<option value=" . $IdMsBank . ">" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                        }
                    }
                    ?>
                    </select>
                <?php
                } else if ($CashBank_Index == 'cash') {
                    if ($StatusNcbHd_Index == 'a' or $StatusNcbHd_Index == 'g') {
                        echo '<select class="form-control select2" id="IdDetailCashBank" required name="IdDetailCashBank" style="width:100%">';
                    } else {
                        echo '<select class="form-control form-control-sm" id="IdDetailCashBank" required name="IdDetailCashBank" style="pointer-events: none; width:100%;">';
                    }
                ?>
                    <option value="" selected disabled>Choose One</option>
                    <?php
                    $q11 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas FROM ms_kas WHERE StatusMsKas = 'y' ORDER BY NmMsKas");
                    while ($data_q11 = mysqli_fetch_array($q11)) {
                        $IdMsKas = $data_q11['IdMsKas'];
                        $NmMsKas = $data_q11['NmMsKas'];

                        if ($IdCashBankDetail_Index == $IdMsKas) {
                            echo "<option value=" . $IdMsKas . " selected>" . $NmMsKas . "</option>";
                        } else {
                            echo "<option value=" . $IdMsKas . ">" . $NmMsKas . "</option>";
                        }
                    }
                    ?>
                    </select>
            <?php
                }
            }

            ?>
        </div>


        <div class="row">
            <div class="col-sm">
                <span id="DetailFund"></span>
                <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailFund" style="display:none" />
            </div>
        </div>


    </div>
</div>

<!-- dropdown mode IdCashBank -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdCashBank').change(function() {

            var IdCashBank = $('#IdCashBank').val();

            $("#loaderIcon-DetailFund").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBank/Outflow/views/components/fund_detail.php',
                data: 'IdCashBank=' + IdCashBank,
                success: function(data) {

                    $("#DetailFund").html(data);
                    $("#loaderIcon-DetailFund").hide();
                }
            });
        });
    });
</script>

