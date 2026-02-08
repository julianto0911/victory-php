<?php
if ($StatusNcbHd_Index == 'a' or $StatusNcbHd_Index == 'g') {
?>
    <div class="row">
        <div class="col-sm">
            <div class="card card-outline card-danger">
                <div class="card-header">
                    <h3 class="card-title text-sm">Expenses</h3>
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
                    <div id="alertPilih"></div>

                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <?php
                                if ($StatusNcbHd_Index == 'a') {
                                    echo '<select class="form-control select2" id="IdSupplier" name="IdSupplier"  style="width:100%">';
                                } else {
                                    echo '<select class="form-control form-control-sm" id="IdSupplier" name="IdSupplier"  style="pointer-events: none;"  style="width:100%">';
                                }
                                ?>
                                <option value="" hidden selected disabled>Select vendor</option>
                                <?php
                                $q12 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                while ($data_q12 = mysqli_fetch_array($q12)) {
                                    $IdSupplier = $data_q12['IdSupplier'];
                                    $NmSupplier = $data_q12['NmSupplier'];
                                    if ($IdSupplier_Index == $IdSupplier) {
                                        echo "<option value=" . $IdSupplier . " selected>" . $NmSupplier . "</option>";
                                    } else {
                                        echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
                                    }
                                }

                                $q13 = mysqli_query($koneksi, "SELECT IdMandor , NmMandor FROM ms_mandor WHERE StatusMandor = 'y' ORDER BY NmMandor");
                                while ($data_q13 = mysqli_fetch_array($q13)) {
                                    $IdMandor = $data_q13['IdMandor'];
                                    $NmMandor = $data_q13['NmMandor'];

                                    if ($IdSupplier_Index == $IdMandor) {
                                        echo "<option value=" . $IdMandor . " selected>" . $IdMandor . ' - ' . $NmMandor . "</option>";
                                    } else {
                                        echo "<option value=" . $IdMandor . ">" . $IdMandor . ' - ' . $NmMandor . "</option>";
                                    }
                                }
                                ?>
                                </select>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-sm-7">
                            <div class="form-group">
                                <select class="form-control select2" id="KdCoaDetail" style="width: 100%;">
                                    <option value="" hidden selected disabled>Account</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail ");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $KdCoaDetail = $data_q1['KdCoaDetail'];
                                        $NmCoaDetail = $data_q1['NmCoaDetail'];
                                        echo "<option value=" . $KdCoaDetail . ">" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm">
                            <div class="form-group">
                                <select class="form-control select2" id="e_IdProject" style="width: 100%;">
                                    <option value="" hidden selected disabled>Select Project</option>
                                    <?php
                                    $q10 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY IdProject ");
                                    while ($data_q10 = mysqli_fetch_array($q10)) {
                                        $IdProject = $data_q10['IdProject'];
                                        $NmProject = $data_q10['NmProject'];
                                        echo "<option value=" . $IdProject . ">" . $IdProject . ' - ' . $NmProject . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <input type="text" name="KetNcbDt" id="KetNcbDt" class="form-control form-control-sm" placeholder="Decription" spellcheck="false">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <input type="text" name="InvNo" id="InvNo" class="form-control form-control-sm" placeholder="Reference No" spellcheck="false" style="text-transform:uppercase">
                            </div>
                        </div>
                        <div class="col-sm">
                            <div class="form-group">
                                <div class="input-group date" id="TglAwalSewa1" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglAwalSewa1" id="InvDate" placeholder="Reference Date" />
                                    <div class="input-group-append" data-target="#TglAwalSewa1" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm">
                            <div class="form-group">
                                <input type="text" name="Amount" id="Amount" class="form-control form-control-sm" placeholder="Amount" spellcheck="false">
                            </div>
                        </div>
                        <div class="col-sm-2">

                            <div class="row">
                                <input type="button" class="btn btn-success btn-sm col-sm" id="AddIdFinInvTag" name="AddIdFinInvTag" value="ADD" style="margin-right: 5px;">
                                <button type="reset" id="BtnReset_AddDetail" class="btn btn-danger btn-sm col-sm">CLEAR</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
}
?>

<!-- view data -->
<div id="list">
    <div id="DataList"></div>
</div>

<!-- fetch data -->
<script type="text/javascript">
    $(document).ready(function() {
        //menampilkan data saat load
        FetchRecord();
    })
</script>


<!-- select2 -->
<script>
    $(function() {
        $('.select2').select2({})
    })
</script>

<!-- submit detail data -->
<script type="text/javascript">
    $('#AddIdFinInvTag').on('click', function() {
        var form_data = new FormData();

        form_data.append('IdFinInvTag', $("#InvNo").val()); // no inv
        form_data.append('IdNcbHd', $("#IdNcbHd").val());
        form_data.append('TipeTransaksi', $("#TipeTransaksi").val());
        form_data.append('TypePayee', $("#TypePayee").val()); //1 external 2 internal

        form_data.append('KetNcbDt', $("#KetNcbDt").val());
        form_data.append('KdCoaDetail', $("#KdCoaDetail").val()); //coa
        form_data.append('InvDate', $("#InvDate").val());
        form_data.append('Amount', $("#Amount").val());
        form_data.append('e_IdProject', $("#e_IdProject").val());

        form_data.append('e_IdSupplier', $("#IdSupplier").val());
        form_data.append('action', 'save'); // Add action parameter



        $.ajax({
            url: 'Pages/Finance/CashBank/Outflow/controllers/inventory_tag_controller.php', 
            dataType: 'text', // <-- what to expect back from the PHP script, if anything
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function(data) {
                if (data == 'kosong') {
                    $('#alertPilih').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data)</div><br>');
                } else if (data == 'true') {
                    FetchRecord();
                    $('#alertPilih').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data successfully saved</div><br>');
                    $("#BtnReset_AddDetail").click();
                } else if (data == 'StatusTagihanBerubah') {
                    $('#alertPilih').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status invoice sudah berubah)</div><br>');
                } else if (data == 'DataDoubleDt') {
                    $('#alertPilih').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Inv sudah ada pada list)</div><br>');
                } else if (data == 'SupplierTidakSama') {
                    $('#alertPilih').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Vendor yang dipilih tidak sama)</div><br>');
                } else {
                    $('#alertPilih').html('<div class="text-danger">Add Data Failed</div><br>');
                }

            }

        });

    });
</script>

<!-- format number -->
<script type="text/javascript">
    var rupiah = document.getElementById('Amount');
    rupiah.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
    }
</script>

<!-- thl 
<script>
    $('#TglAwalSewa1').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>-->
<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const TglAwalSewa1 = new tempusDominus.TempusDominus(document.getElementById('TglAwalSewa1'), {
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

<!--disable space-->
<script>
    onkeypress = "return event.charCode != 32"
    $("input#InvNo").on({
        keydown: function(e) {
            if (e.which === 32)
                return false;
        },
        change: function() {
            this.value = this.value.replace(/\s/g, "");
        }
    })
</script>

<!-- fetch data -->
<script type="text/javascript">
    //fetch menampilkan data detail
    function FetchRecord() {
        var IdNcbHd = $('#IdNcbHd').val();
        var StatusNcbHd_Index = $('#StatusNcbHd_Index').val();


        $.ajax({
            type: 'post',
            url: 'Pages/Finance/CashBank/Outflow/GetDataInvTag.php', // TODO: Move to ajax/get_inventory_tag.php
            data: {
                IdNcbHd: IdNcbHd,
                StatusNcbHd_Index: StatusNcbHd_Index,
            },

            success: function(data) {
                if (data != '') {
                    $('#DataList').html(data);
                }
            }
        })
    }
</script>