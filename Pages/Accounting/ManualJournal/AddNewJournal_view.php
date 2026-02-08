<!-- BUTTON CENTER -->
<div class="row form-group">
    <div class="col-sm-1">
        <a href="media?page=k100&<?php echo ('detail_1=1'); ?>" class="btn btn-xs btn-secondary col-sm"> <i class="fa-solid fa-backward"></i> Back</a>
    </div>

    <?php
    $q2 = mysqli_query($koneksi, "SELECT
                                        tr_gl_hd.StatusGlHd,
                                        tr_gl_hd.NoRef,
                                        tr_gl_hd.TglGlHd,
                                        tr_gl_hd.KetGlHd
                                    FROM
                                        tr_gl_hd
                                    WHERE
                                        tr_gl_hd.IdGlHd  = '$IdGlHd'
                                ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $StatusGlHd_Index = $data_q2['StatusGlHd'];
    $NoRef_Index = $data_q2['NoRef'];
    $TglGlHd_Index = $data_q2['TglGlHd'];
    $KetGlHd_Index = $data_q2['KetGlHd'];

    if ($StatusGlHd_Index == 'a' or $StatusGlHd_Index == 'b') {
        if (in_array('115_y', $ValidasiInput)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="SaveOnly" value="Save" class="btn btn-outline-info btn-xs col-sm text-white" onclick="return confirm(`Save Journal ?`)" />';
            echo '</div>';

            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="SaveDelMj" value="Delete MJ" class="btn btn-outline-danger btn-xs col-sm text-white" onclick="return confirm(`Semua jurnal dan detailnya akan dihapus, Are you sure want to continue ?`)" formnovalidate />';
            echo '</div>';

            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="SaveResetMj" value="Reset Detail" class="btn btn-outline-danger btn-xs col-sm text-white" onclick="return confirm(`Semua detail jurnal akan dihapus, Are you sure want to continue ?`)" formnovalidate/>';
            echo '</div>';
        }
        if (in_array('115_y', $ValidasiPost)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="SaveAndPost" value="Save & Post" class="btn btn-outline-success btn-xs col-sm text-white" onclick="return confirm(`Save And Post ?`)" />';
            echo '</div>';
        }
    }
    if ($StatusGlHd_Index == 'c') {
        if (in_array('115_y', $ValidasiInput)) {
            echo '<div class="col-sm-1">';
            echo "  <a href='media?page=k101&" . ('detail_1=' . $TabWindow) . "' class='btn btn-outline-info btn-xs col'><i class='fa-solid fa-plus'></i> Create New</a>";
            echo "</div>";
        }
        if (in_array('115_y', $ValidasiInput)) {
            echo '<div class="col-sm-1">';
            echo '<a data-toggle="modal" data-target="#Form_VoidMj" onclick="VoidJournal();" class="btn btn-xs col-sm btn-danger"> Void</a>';
            echo '</div>';
        }
    }

    if ($StatusGlHd_Index != 'a') {
        echo '<div class="col-sm-1">';
        echo '<a data-toggle="modal" data-target="#Form_Duplikat" onclick="Duplikat();" class="btn btn-xs col btn-outline-info"><i class="fa-solid fa-clone"></i> Duplicate</a>';
        echo '</div>';
    }

    if ($StatusGlHd_Index != 'a') {
        $aa = ('detail_1=' . $IdGlHd . '&detail_2=' . $TglGlHd_Index . '&detail_3=' . $KetGlHd_Index . '&detail_4=' . $StatusGlHd_Index);
        echo "
            <div class='col-1'>
                <a href='Pages/Accounting/ManualJournal/Report/JournalReport?$aa' class='btn btn-outline-info btn-xs col' target='_blank'><i class='fa-solid fa-print'></i> Report</a>
            </div>
        ";
    }
    ?>

    <div class="col-sm-2 ml-auto">
        <?php
        if ($StatusGlHd_Index != 'v') {

            //STATUS ARROW
            $statusSteps = [
                'a' => 1, // INPUT
                'b' => 2, // SUBMIT
                'c' => 3, // POSTED
            ];

            $activeStep = isset($statusSteps[$StatusGlHd_Index]) ? $statusSteps[$StatusGlHd_Index] : 0;

            $labels = ['INPUT', 'SAVED', 'POSTED'];

            echo '<div class="row justify-content-end text-right align-items-center">';
            foreach ($labels as $index => $label) {
                $stepNumber = $index + 1;
                $badgeClass = ($stepNumber <= $activeStep) ? 'badge-warning' : 'badge-secondary';

                echo '
                    <div class="col-auto">
                        <span class="badge ' . $badgeClass . ' text-sm col-sm-12">' . $label . '</span>
                    </div>';

                // Tambahkan panah kecuali di akhir
                if ($stepNumber < count($labels)) {
                    echo '<div class="col-sm-1"><i class="fa-solid fa-angles-right"></i></div>';
                }
            }
            echo '</div>';
        } else {
            echo '<div class="row">';
            echo '  <div class="col text-right">';
            echo '    <span class="badge badge-danger text-sm">VOID</span>';
            echo '  </div>';
            echo '</div>';
        }
        ?>
    </div>
</div>









<?php
if ($StatusGlHd_Index != 'a') {
    echo "<blockquote class='bg-dark quote-info'>";

    echo "<div class='row'>
            <div class='col-2'>Journal No</div>
            <div class='col'>$IdGlHd</div>
        </div>
    ";
    echo "<div class='row'>
            <div class='col-2'>Journal Date</div>
            <div class='col'>" . datetoindo($TglGlHd_Index) . "</div>
        </div>
    ";
    echo "<div class='row form-group mb-0'>
            <div class='col-2'>Description</div>
            <div class='col'>$KetGlHd_Index</div>
        </div>
    ";

    echo "</blockquote>";
}
?>


<input type="text" value="<?php echo $StatusGlHd_Index; ?>" id='StatusGlHd_Index' hidden readonly>

<!-- HEADER JOURNAL -->
<?php
if ($StatusGlHd_Index != 'c') {
?>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="form-group col-sm-5">
                    <label for="KetGlHd" class="text-muted small">Narration</label>
                    <input type="text" class="form-control form-control-sm" id="KetGlHd" name="KetGlHd" spellcheck="false" required value="<?php echo $KetGlHd_Index; ?>">
                </div>
                <div class="form-group col-sm-2">
                    <label for="TglGlHd" class="text-muted small">Journal Date</label>
                    <div class="input-group date" id="TglGlHd" data-target-input="nearest">
                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglGlHd" id="TglGlHd_Form" name="TglGlHd_Form" placeholder="" required value="<?php echo DatePendek($TglGlHd_Index); ?>">
                        <div class=" input-group-append" data-target="#TglGlHd" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <div class="form-group col-sm-2">
                    <label for="NoRef" class="text-muted small">Reference No</label>
                    <input type="text" class="form-control form-control-sm" id="NoRef" name="NoRef" spellcheck="false" placeholder="optional" value="<?php echo $NoRef_Index; ?>">
                </div>
            </div>
        </div>
    </div>
<?php
}
?>


<!-- DETAIL JOURNAL -->
<?php
if ($StatusGlHd_Index != 'c') {
?>
    <div class="card">
        <div class="card-body">
        <?php
    }
        ?>
        <form method="post" id="AddDetailId">
            <div id="alert"></div>

            <?php
            if ($StatusGlHd_Index != 'c') {
            ?>

                <div class="row">
                    <div class="form-group col-sm-2">
                        <label for="KetGlDt" class="text-muted small">Description</label>
                        <input type="text" id="KetGlDt" class="form-control" spellcheck="false" placeholder="optional">
                    </div>
                    <div class="form-group col-sm">
                        <label for="TglGlHd" class="text-muted small">Account</label>
                        <select class="form-control select2" id="KdCoaDetail" name="KdCoaDetail" style="width:100%">
                            <option value="" hidden selected disabled>Account</option>
                            <?php
                            $q1 = mysqli_query($koneksi, "SELECT 
                                                        mscoa4_detail.KdCoaDetail, 
                                                        mscoa4_detail.NmCoaDetail
                                                    FROM 
                                                        mscoa4_detail
                                                    WHERE 
                                                        mscoa4_detail.StatusCoaDetail = 'y' 
                                                    ORDER BY 
                                                        mscoa4_detail.KdCoaDetail
                                                ");

                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                $KdCoaDetail = $data_q1['KdCoaDetail'];
                                $NmCoaDetail = $data_q1['NmCoaDetail'];

                                echo '<option value=' . $KdCoaDetail . '>' . $KdCoaDetail . '-' . $NmCoaDetail . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-sm-2">
                        <label for="IdProject" class="text-muted small">Project</label>
                        <select class="form-control select2" id="IdProject" name="IdProject" style="width:100%">
                            <option value="" hidden selected disabled>Project</option>
                            <option value="0">0-Gabungan</option>
                            <?php
                            $q1 = mysqli_query($koneksi, "SELECT 
                                                                IdProject,
                                                                NmProject
                                                            FROM 
                                                                tr_project
                                                            WHERE 
                                                                StatusProject = 'a'
                                                            ORDER BY 
                                                                IdProject
                                                        ");

                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                $IdProject = $data_q1['IdProject'];
                                $NmProject = $data_q1['NmProject'];

                                echo '<option value=' . $IdProject . '>' . $IdProject . '-' . $NmProject . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-sm-2 text-center">
                        <label for="Posisi" class="text-muted small">Possision</label>
                        <div class="row">
                            <div class="col-sm">
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input custom-control-input-success" type="radio" id="PosisiRadio1" name="Posisi" value='1'>
                                    <label for="PosisiRadio1" class="custom-control-label text-success">DEBIT</label>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input custom-control-input-danger" type="radio" id="PosisiRadio2" name="Posisi" value='1'>
                                    <label for="PosisiRadio2" class="custom-control-label text-danger">CREDIT</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group col-sm-2 text-center">
                        <label for="TglGlHd" class="text-muted small">Amount</label>
                        <input type="text" id="NilaiDt" class="form-control text-center" spellcheck="false" placeholder="required">
                    </div>



                    <div class="form-group col-sm-1">
                        <label for="submit" class="text-muted small">&nbsp;</label>
                        <input type="button" class="btn btn-success col-sm" id="submit" name="submit" value="ADD">
                    </div>
                </div>
            <?php
            }
            ?>

            <input id="IdGlHd_view" value="<?php echo $IdGlHd; ?>" hidden readonly>
            <input id="TabWindow_view" value="<?php echo $TabWindow; ?>" hidden readonly>
            <input id="KetGlHd_view" value="<?php echo $KetGlHd_Index; ?>" readonly hidden>
            <input id="NoRef_view" value="<?php echo $NoRef_Index; ?>" readonly hidden>

        </form>

        <div id="list">
            <div id="DataList"></div>
        </div>
        <?php
        if ($StatusGlHd_Index != 'c') {
        ?>
        </div>
    </div>
<?php
        }
?>


<!-- properties -->
<script>
    $('#TglGlHd').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- submit detail data -->
<script type="text/javascript">
    $('#submit').on('click', function() {
        var form_data = new FormData();

        //default
        form_data.append('IdGlHd_view', $("#IdGlHd_view").val());
        form_data.append('TabWindow_view', $("#TabWindow_view").val());

        //content
        form_data.append('KdCoaDetail', $("#KdCoaDetail").val());
        form_data.append('IdProject', $("#IdProject").val());
        form_data.append('NilaiDt', $("#NilaiDt").val());
        form_data.append('KetGlDt', $("#KetGlDt").val());

        //radio posision
        if ($("#PosisiRadio1").is(":checked"))
            form_data.append('PosisiRadio1', $("#PosisiRadio1").val());

        if ($("#PosisiRadio2").is(":checked"))
            form_data.append('PosisiRadio2', $("#PosisiRadio2").val());


        $.ajax({
            url: 'Pages/Accounting/ManualJournal/SaveDetail.php',
            dataType: 'text',
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function(data) {
                if (data == 'kosong') {
                    $('#alert').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div><br>');
                } else if (data == 'true') {
                    FetchRecord();
                    $('#alert').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data successfully saved</div><br>');
                    //reset firm
                    $("#KdCoaDetail").val('').select2();
                    $("#IdProject").val('').select2();
                    $("#NilaiDt").val('');
                    $("#KetGlDt").val('');
                    //$("#PosisiRadio1").attr("", false);
                    //$("#PosisiRadio2").attr("", false);
                    document.getElementById("PosisiRadio1").checked = false;
                    document.getElementById("PosisiRadio2").checked = false;

                } else if (data == 'StatusBerubah') {
                    $('#alert').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Jurnal Berubah)</div><br>');
                } else {
                    $('#alert').html('<div class="text-danger">Add Data Failed</div><br>');
                }

            }
        });

    });
</script>

<!-- fetch data -->
<script type="text/javascript">
    $(document).ready(function() {
        //menampilkan data saat load
        FetchRecord();
    })
</script>

<script type="text/javascript">
    //fetch menampilkan data detail
    function FetchRecord() {
        var IdGlHd_view = $('#IdGlHd_view').val();
        var TabWindow_view = $('#TabWindow_view').val();
        var StatusGlHd_Index = $('#StatusGlHd_Index').val();



        $.ajax({
            type: 'post',
            url: 'Pages/Accounting/ManualJournal/GetDataDetail.php',
            data: {
                IdGlHd_view: IdGlHd_view,
                TabWindow_view: TabWindow_view,
                StatusGlHd_Index: StatusGlHd_Index
            },

            success: function(data) {
                if (data != '') {
                    $('#DataList').html(data);
                }
            }
        })
    }
</script>

<!-- amount format number -->
<script type="text/javascript">
    var rupiah = document.getElementById('NilaiDt');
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

<!-- Void Journl -->
<script>
    function VoidJournal() {
        $("#PesanError_VoidMj, #BtnReset_VoidMj, #Loading_VoidMj").hide();
        $("#ModalTitle_VoidMj").html("Void : Manual Journal");
        $('#Form_VoidMj').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var TabWindow = $("#TabWindow").val();
        $("#TabWindow_FormVoidMj").val(TabWindow).attr("readonly", "readonly");

        var IdGlHd = $("#IdGlHd").val();
        $("#IdGlHd_FormVoidMj").val(IdGlHd).attr("readonly", "readonly");

    }
</script>

<!-- Duplikat Journl -->
<script>
    function Duplikat() {
        $("#PesanError_Duplikat, #BtnReset_Duplikat, #Loading_Duplikat").hide();
        $("#ModalTitle_Duplikat").html("MJ Duplication");
        $('#Form_Duplikat').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var TabWindow = $("#TabWindow").val();
        $("#TabWindow_FormDuplikat").val(TabWindow).attr("readonly", "readonly");

        var IdGlHd_view = $("#IdGlHd_view").val();
        $("#IdGlHdLama_FormDuplikat").val(IdGlHd_view).attr("readonly", "readonly");

        var KetGlHd_view = $("#KetGlHd_view").val();
        $("#KetGlHdLama_FormDuplikat").val(KetGlHd_view).attr("readonly", "readonly");

        var NoRef_view = $("#NoRef_view").val();
        $("#NoRefLama_FormDuplikat").val(NoRef_view).attr("readonly", "readonly");
    }
</script>