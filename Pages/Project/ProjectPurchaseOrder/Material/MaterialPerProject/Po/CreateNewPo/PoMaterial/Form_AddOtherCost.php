<div id="Form_AddOtherCost" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddOtherCost"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddOtherCost" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Biaya</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control select2" id="IdGeneralCost_FormAddCost" required>
                                        <option value="" hidden selected disabled>Pilih</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdGeneralCost, NmGeneralCost FROM ms_general_cost WHERE StatusGeneralCost = 'y' ORDER BY NmGeneralCost");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdGeneralCost = $data_q1['IdGeneralCost'];
                                            $NmGeneralCost = $data_q1['NmGeneralCost'];
                                            echo "<option value=" . $IdGeneralCost . ">" . $NmGeneralCost . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Jumlah Biaya</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control" id="JumlahBiayaKotor_FormAddCost" placeholder="exclude taxes">
                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">PPN</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control select2" id="IdTax_FormAddCost" required>
                                        <option value="" hidden selected disabled>Pilih</option>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT 
                                                                            IdTax AS IdPpn, 
                                                                            KetTax AS KetPpn,
                                                                            NilaiTax AS PersenPpn
                                                                        FROM 
                                                                            ms_tax 
                                                                        WHERE 
                                                                            StatusTax = 'y'  AND
                                                                            NmTax = 'PPN'
                                                                        ORDER BY 
                                                                            KetTax
                                                                        ");
                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdPpn = $data_q2['IdPpn'];
                                            $PersenPpn = $data_q2['PersenPpn'];
                                            $KetPpn = $data_q2['KetPpn'];
                                            echo "<option value=" . $IdPpn . "," . $PersenPpn . ">" . $KetPpn . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">PPHs</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control" id="IdPph_FormAddCost" required style="pointer-events: none;">
                                        <!--<option value="" hidden selected disabled>Pilih</option>-->
                                        <?php
                                        $q3 = mysqli_query($koneksi, "SELECT 
                                                                            IdTax AS IdPph, 
                                                                            NilaiTax AS PersenPph,
                                                                            KetTax AS KetPph
                                                                        FROM 
                                                                            ms_tax 
                                                                        WHERE 
                                                                            StatusTax = 'y'  AND
                                                                            NmTax = 'PPH' 
                                                                        ORDER BY 
                                                                            KetTax
                                                                        ");
                                        while ($data_q3 = mysqli_fetch_array($q3)) {
                                            $IdPph = $data_q3['IdPph'];
                                            $PersenPph = $data_q3['PersenPph'];
                                            $KetPph = $data_q3['KetPph'];
                                            echo "<option value=" . $IdPph . "," . $PersenPph . ">" . $KetPph . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Keterangan</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id="Ket_FormAddCost" spellcheck="false" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <?php
                        if ($PakaiRap == 'y') {
                        ?>
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="ValidasiCost">
                                            <label class="custom-control-label" for="ValidasiCost">Validasi RAP</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <span id="DetailValidasiCost"></span>
                            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-ValidasiCost" style="display:none" />
                        <?php
                        }
                        ?>





                        <span id="DetailTax"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTax" style="display:none" />




                        <input type="text" id="IdProject_Default_FormAddCost" readonly hidden>
                        <input type="text" id="PakaiRap_FormAddCost" readonly hidden>
                        <input type="text" id="PakaiKomparasiHarga_FormAddCost" readonly hidden>
                        <input type="text" id="IdPoHd_Default_FormAddCost" readonly hidden>
                        <input type='text' id="Ppn_Default_FormAddCost" readonly hidden>
                        <input type='text' id="PphId_FormAddCost" readonly hidden>

                        <input type='text' id="KoefDpp_FormAddCost" readonly hidden>




                    </div>

                    <button type="reset" id="BtnReset_AddOtherCost"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddOtherCost">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddOtherCost" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddOtherCost" class="btn btn-success btn-xs col-3">Add</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- ValidasiCost -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#ValidasiCost").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var JumlahBiayaKotor_FormAddCost = $('#JumlahBiayaKotor_FormAddCost').val();
                var IdPoHd_Default_FormAddCost = $('#IdPoHd_Default_FormAddCost').val();
                var IdProject_Default_FormAddCost = $('#IdProject_Default_FormAddCost').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailValidasiCost").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/PoMaterial/DetailTax.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&JumlahBiayaKotor_FormAddCost=' + JumlahBiayaKotor_FormAddCost + '&IdPoHd_Default_FormAddCost=' + IdPoHd_Default_FormAddCost + '&IdProject_Default_FormAddCost=' + IdProject_Default_FormAddCost,
                success: function(data) {

                    $("#DetailValidasiCost").html(data);
                    $("#loaderIcon-DetailValidasiCost").hide();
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

<!-- Qty format number -->
<script type="text/javascript">
    var rupiah = document.getElementById('JumlahBiayaKotor_FormAddCost');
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