<div id="Form_DeleteReqPo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DeleteReqPo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DeleteReqPo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-square-poll-horizontal"></i></span>
                                    </div>
                                    <select class="form-control form-control-sm" id="KdMsCoaProjectHd_FormDel" required readonly disabled>
                                        <option value="" hidden selected disabled>Choose request type</option>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT KdMsCoaProjectHd, NmMsCoaProjectHd FROM ms_coa_project_hd WHERE StatusMsCoaProjectHd = 'y' ORDER BY KdMsCoaProjectHd");
                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $KdMsCoaProjectHd = $data_q2['KdMsCoaProjectHd'];
                                            $NmMsCoaProjectHd = $data_q2['NmMsCoaProjectHd'];
                                            echo "<option value=" . $KdMsCoaProjectHd . ">" . $NmMsCoaProjectHd . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm is-warning">
                                <div class="form-group">
                                    <div class="input-group date" id="reservationdat_FormDel" data-target-input="nearest">
                                        <div class="input-group-append" data-target="#reservationdat_FormDel" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <input type="text" class="form-control datetimepicker-input  form-control-sm" data-target="#reservationdat_FormDel" id='TglPasangPoReq_FormDel' placeholder="Install Date" />

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-copyright"></i></span>
                                    </div>
                                    <select class="form-control  form-control-sm" id="IdMsMerekView_FormDel" required readonly disabled>
                                        <option value="" hidden selected disabled>Choose Item Brand</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdMsMerek, NmMsMerek FROM ms_inventory_merek WHERE StatusMsMerek = 'y' ORDER BY NmMsMerek");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdMsMerek = $data_q1['IdMsMerek'];
                                            $NmMsMerek = $data_q1['NmMsMerek'];


                                            if ($IdMsMerek < 10) {
                                                $IdMsMerek_tampil = '00' . $IdMsMerek;
                                            } else if ($IdMsMerek < 100) {
                                                $IdMsMerek_tampil = '0' . $IdMsMerek;
                                            } else {
                                                $IdMsMerek_tampil = $IdMsMerek;
                                            }


                                            echo "<option value=" . $IdMsMerek . ">" . $IdMsMerek_tampil . ' - ' . $NmMsMerek . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-tags"></i></span>
                                    </div>

                                    <input type="text" id="IdBarangView_FormDel" class="form-control form-control-sm" readonly>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-tags"></i></span>
                                    </div>

                                    <input type="text" id="NmBarangView_FormDel" class="form-control form-control-sm" readonly>

                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-scale-balanced"></i></span>
                                    </div>
                                    <select class="form-control form-control-sm" id="IdMsItemSatView_FormDel" required readonly disabled>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT 
                                                                                    ms_item_satuan.IdMsItemSat, 
                                                                                    ms_item_satuan.NmMsItemSat 
                                                                                FROM 
                                                                                    ms_item_satuan
                                                                                                                                          
                                                                                ");

                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdMsItemSat = $data_q2['IdMsItemSat'];
                                            $NmMsItemSat = $data_q2['NmMsItemSat'];
                                            echo "<option value=" . $IdMsItemSat . ">" . $NmMsItemSat . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-cart-shopping"></i></span>
                                    </div>
                                    <input type="text" class="form-control text-right form-control-sm" id='QtyPoReqView_FormDel' placeholder="Qty Order" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-circle-info"></i></span>
                                    </div>
                                    <textarea class="form-control form-control-sm" rows="3" required id="KetPoReqView_FormDel" spellcheck="false" placeholder="Descriptions"></textarea>
                                </div>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefaultView_FormDel" hidden readonly>
                        <input type="number" id="IdPoReqDtView_FormDel" hidden readonly>
                        <input type="text" id="PakaiRapDefault_FormDel" hidden readonly>

                    </div>

                    <button type="reset" id="BtnReset_DeleteReqPo"></button>

                    <div class="modal-footer">
                        <div id="Loading_DeleteReqPo" class="col-sm-5">
                            <b class='small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DeleteReqPo" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DeleteReqPo" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!--  date picker -->
<script>
    $('#reservationdat_FormDel').datetimepicker({
        format: 'DD-MM-YYYY',
    });
</script>

<!-- Grouping QtyReq -->
<script type="text/javascript">
    var rupiah = document.getElementById('QtyPoReqView_FormDel');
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