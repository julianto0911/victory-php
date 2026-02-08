<?php
if ($StatusMvbDba == 'a') {
?>
    <div class="row">
        <div class="col-sm">
            <div class="card">

                <div class="card-body">
                    <!-- HEADER -->
                    <div class="row">
                        <!-- LEFT -->
                        <div class="col-sm">
                            <div class="row">
                                <div class="col-sm">
                                    <div id="alertDetail" class="callout callout-warning"></div>
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col-sm">
                                    <select class="form-control select2" id="KdCoaDetail" style="width: 100%;">
                                        <option value="" hidden selected disabled>Select Account</option>
                                        <?php
                                        $q4 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail");
                                        while ($data_q4 = mysqli_fetch_assoc($q4)) {
                                            $KdCoaDetail = $data_q4['KdCoaDetail'];
                                            $NmCoaDetail = $data_q4['NmCoaDetail'];
                                            echo "<option value=" . $KdCoaDetail . ">#" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <?php
                            if ($IdTrRapHdDba != 'NoRap') {
                            ?>
                                <div class="row form-group">
                                    <div class="col-sm">
                                        <select class="form-control select2" id="KdMsCoaProjectDtMix" style="width: 100%;">
                                            <option value="" hidden selected disabled>Select Budget</option>
                                            <?php
                                            $q5 = mysqli_query($koneksi, "SELECT 
                                                                            tr_project_rap_dt.KdMsCoaProjectDt, 
                                                                            ms_coa_project_dt.NmMsCoaProjectDt,
                                                                            ms_coa_project_dt.KdMsCoaProjectHd
                                                                        FROM 
                                                                            tr_project_rap_dt,
                                                                            ms_coa_project_dt
                                                                        WHERE 
                                                                            tr_project_rap_dt.StatusRapDetail = 'y' AND 
                                                                            tr_project_rap_dt.IdTrRapHd = '$IdTrRapHdDba' AND
                                                                            tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                                        GROUP BY
                                                                            tr_project_rap_dt.KdMsCoaProjectDt
                                                                        ORDER BY
                                                                            tr_project_rap_dt.KdMsCoaProjectDt
                                                                    ");

                                            while ($data_q5 = mysqli_fetch_assoc($q5)) {
                                                $KdMsCoaProjectDt = $data_q5['KdMsCoaProjectDt'];
                                                $NmMsCoaProjectDt = ucfirst(strtolower(($data_q5['NmMsCoaProjectDt'])));
                                                $KdMsCoaProjectHd = $data_q5['KdMsCoaProjectHd'];
                                                echo "<option value=" . $KdMsCoaProjectDt . ',' . $KdMsCoaProjectHd . ">" . $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-sm-5">
                                        <span id="DetailBudget"></span>
                                        <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailBudget" style="display:none" />
                                    </div>
                                </div>
                            <?php
                            }
                            ?>

                            <div class="row form-group">
                                <div class="col-sm">
                                    <textarea class="form-control form-control-sm" id="NmDetail" rows="3" placeholder="Detail bills"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT -->
                        <div class="col-sm">
                            <div class="row form-group">
                                <div class="col-sm-4">
                                    <select class="form-control form-control-sm" id="PosNeg">
                                        <option value="" disabled>Criteria</option>
                                        <option value="Plus">Positive</option>
                                        <option value="Minus">Negative</option>
                                    </select>
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm text-right" id="Dpp" placeholder="Nilai Dpp Full" onchange="kalkulator4()" value="0">
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col-sm-4">
                                    <select name="IdPpn" id="IdPpn" class="form-control form-control-sm" onchange="kalkulator4()">

                                        <?php
                                        echo "<option value='100,0,1'> No PPN</option>";
                                        $qPpn = mysqli_query($koneksi, "SELECT IdTax as IdPpn, KetTax as KetPpn, NilaiTax AS PersenPpn, KoefDpp FROM ms_tax WHERE StatusTax = 'y' AND IdTax != 100 AND NmTax = 'PPN' ORDER BY NmTax");
                                        while ($data_qPpn = mysqli_fetch_array($qPpn)) {
                                            $IdPpn = $data_qPpn['IdPpn'];
                                            $KetPpn = $data_qPpn['KetPpn'];
                                            $PersenPpn = $data_qPpn['PersenPpn'];
                                            $KoefDpp = $data_qPpn['KoefDpp'];

                                            echo "<option value=" . $IdPpn . ',' . $PersenPpn . ',' . $KoefDpp . ">" . $KetPpn . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm text-right" id="DppNilaiLain" placeholder="Dpp Nilai Lain" value="0">
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm text-right" id="NilaiPpn" placeholder="Nilai Ppn" onchange="kalkulator4()" value="0">
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col-sm-4">
                                    <select name="IdPph" id="IdPph" class="form-control form-control-sm" onchange="kalkulator4()">
                                        <?php
                                        echo "<option value='101,0'> No PPH</option>";
                                        $qPph = mysqli_query($koneksi, "SELECT IdTax as IdPph, KetTax as KetPph, NilaiTax AS PersenPph FROM ms_tax WHERE StatusTax = 'y' AND IdTax != 101 AND NmTax = 'PPH' ORDER BY NmTax");
                                        while ($data_qPph = mysqli_fetch_array($qPph)) {
                                            $IdPph = $data_qPph['IdPph'];
                                            $KetPph = $data_qPph['KetPph'];
                                            $PersenPph  = $data_qPph['PersenPph'];

                                            echo "<option value=" . $IdPph . ',' . $PersenPph . ">" . $KetPph . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm text-right" id="NilaiPph" placeholder="Nilai Pph" onchange="kalkulator4()" value="0">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="TotalInv" class="col-sm-4 col-form-label text-muted text-sm">Total Amount</label>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm text-right border-warning" id="TotalInv" placeholder="Total Invoice" readonly value="0">
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <button type="reset" id="BtnReset" class="btn btn-danger btn-xs col-sm ">CLEAR</button>
                                </div>
                                <div class="col-sm-6">
                                    <input type="button" class="btn btn-success btn-xs col-sm" id="submit" name="submit" value="ADD DATA">
                                </div>
                            </div>
                        </div>

                        <!-- check budget -->
                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('#KdMsCoaProjectDtMix').change(function() {
                                    var KdMsCoaProjectDtMix = $('#KdMsCoaProjectDtMix').val();
                                    var IdTrRapHd = $('#IdTrRapHd').val();
                                    var IdProject = $('#IdProject').val();

                                    $("#loaderIcon-DetailBudget").show();
                                    $.ajax({
                                        cache: false,
                                        type: 'POST',
                                        url: 'Pages/Finance/ManualBills/List/DetailTransaksi/DetailBudgetDetail.php',
                                        data: 'KdMsCoaProjectDtMix=' + KdMsCoaProjectDtMix + '&IdTrRapHd=' + IdTrRapHd + '&IdProject=' + IdProject,
                                        success: function(data) {

                                            $("#DetailBudget").html(data);
                                            $("#loaderIcon-DetailBudget").hide();
                                        }
                                    });
                                });
                            });
                        </script>
                    </div>

                </div>
            </div>
        </div>
    </div>
<?php
}
?>

<div class="row">
    <div class="col-sm">
        <div id="list">
            <div id="DataList"></div>
        </div>
    </div>
</div>

<!-- fetch data loaded -->
<script type="text/javascript">
    $(document).ready(function() {
        //menampilkan data saat load
        FetchRecord();
    })
</script>

<!-- FORMAT RUPIAH DENGAN 2 DESIMAL -->
<script type="text/javascript">
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString();
        var split = number_string.split(',');
        var sisa = split[0].length % 3;
        var rupiah = split[0].substr(0, sisa);
        var ribuan = split[0].substr(sisa).match(/\d{3}/g);

        if (ribuan) {
            var separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        // Handle decimal part - ensure exactly 2 digits
        var desimal = '';
        if (split.length > 1) {
            desimal = ',' + split[1].substring(0, 2);
        } else {
            desimal = '';
        }

        return prefix == undefined ? rupiah + desimal : prefix + rupiah + desimal;
    }

    // Apply formatting to all currency inputs
    document.addEventListener('DOMContentLoaded', function() {
        ['Dpp', 'DppNilaiLain', 'NilaiPpn', 'NilaiPph', 'TotalInv'].forEach(function(id) {
            var el = document.getElementById(id);
            el.addEventListener('keyup', function() {
                el.value = formatRupiah(el.value, '');
            });
        });
    });
</script>

<!-- KALKULATOR PERHITUNGAN PAJAK -->
<script type="text/javascript">
    function kalkulator4() {
        // Get DPP value and convert to float
        var DppKotor = document.getElementById('Dpp').value;
        var Dpp1 = DppKotor.replace(/\./g, '').replace(/,/g, '.');
        var Dpp = parseFloat(Dpp1) || 0;

        // PPN calculation
        var PecahPpn = document.getElementById('IdPpn').value.split(',');
        var PersenPpn = parseFloat(PecahPpn[1]) || 0;
        var KoefDpp = parseFloat(PecahPpn[2]) || 0;

        var NilaiPpn = (Dpp * PersenPpn / 100).toFixed(2);
        document.getElementById('NilaiPpn').value = formatRupiah(NilaiPpn.toString().replace('.', ','), '');

        var DppNilaiLain = (Dpp * KoefDpp).toFixed(2);
        document.getElementById('DppNilaiLain').value = formatRupiah(DppNilaiLain.toString().replace('.', ','), '');

        // PPH calculation
        var PecahPph = document.getElementById('IdPph').value.split(',');
        var PersenPph = parseFloat(PecahPph[1]) || 0;

        var NilaiPph = (Dpp * PersenPph / 100).toFixed(2);
        document.getElementById('NilaiPph').value = formatRupiah(NilaiPph.toString().replace('.', ','), '');

        // Total Invoice calculation
        var TotalInv = (Dpp + parseFloat(NilaiPpn) - parseFloat(NilaiPph)).toFixed(2);
        document.getElementById('TotalInv').value = formatRupiah(TotalInv.toString().replace('.', ','), '');
    }
</script>

<!-- FUNGSI CLEAN RUPIAH UNTUK BACKEND -->
<script type="text/javascript">
    function cleanRupiah(value) {
        return value.replace(/\./g, '').replace(/,/g, '.');
    }
</script>

<!-- SUBMIT DATA  -->
<script type="text/javascript">
    $('#submit').on('click', function() {

        var form_data = new FormData();
        form_data.append('a_IdMvbIndex', $("#IdMvb_Index").val());
        form_data.append('a_TabWindowIndex', $("#TabWindow_Index").val());

        form_data.append('a_NmDetail', $("#NmDetail").val());
        form_data.append('a_KdCoaDetail', $("#KdCoaDetail").val());
        form_data.append('a_Dpp', cleanRupiah($("#Dpp").val()));
        form_data.append('a_IdPpn', $("#IdPpn").val());
        form_data.append('a_NilaiPpn', cleanRupiah($("#NilaiPpn").val()));
        form_data.append('a_IdPph', $("#IdPph").val());
        form_data.append('a_NilaiPph', cleanRupiah($("#NilaiPph").val()));
        form_data.append('a_TotalInv', cleanRupiah($("#TotalInv").val()));
        form_data.append('a_PosNeg', $("#PosNeg").val());
        form_data.append('a_DppNilaiLain', cleanRupiah($("#DppNilaiLain").val()));

        form_data.append('a_KdMsCoaProjectDtMix', $("#KdMsCoaProjectDtMix").val());
        form_data.append('a_TotalBudgetTersedia', $("#TotalBudgetTersedia").val());
        form_data.append('a_IdTrRapHd', $("#IdTrRapHd").val());

        $.ajax({
            url: 'Pages/Finance/ManualBills/List/DetailTransaksi/Save_DetailData.php',
            dataType: 'text',
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function(data) {
                let alertBox = $('#alertDetail');
                if (data == 'kosong') {
                    alertBox.html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div>');
                } else if (data == 'true') {
                    FetchRecord();
                    alertBox.html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data successfully saved</div>');
                    $("#BtnReset").click();
                } else if (data == 'StatusBerubah') {
                    alertBox.html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Transaksi sudah berubah)</div>');
                } else if (data == 'StatusFotoBerubah') {
                    alertBox.html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Foto Berubah)</div>');
                } else if (data == 'BudgetKurang') {
                    alertBox.html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (No Available Budget)</div>');
                } else {
                    alertBox.html('<div class="text-danger">Add Data Failed</div>');
                }
            }
        });
    });
</script>

<!-- FETCH RECORD -->
<script type="text/javascript">
    function FetchRecord() {
        var IdMvb_Index = $('#IdMvb_Index').val();
        var TabWindow_Index = $('#TabWindow_Index').val();
        var StatusMvbDba_Index = $('#StatusMvbDba_Index').val();

        $.ajax({
            type: 'post',
            url: 'Pages/Finance/ManualBills/List/DetailTransaksi/GetDataDetail.php',
            data: {
                f_IdMvb_Index: IdMvb_Index,
                f_TabWindow: TabWindow_Index,
                f_StatusMvbDba: StatusMvbDba_Index,
            },
            success: function(data) {
                if (data != '') {
                    $('#DataList').html(data);
                }
            }
        });
    }
</script>