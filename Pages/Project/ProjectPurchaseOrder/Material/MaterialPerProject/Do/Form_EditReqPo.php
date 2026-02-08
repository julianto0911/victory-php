<div id="Form_EditReqPo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditReqPo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditReqPo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-square-poll-horizontal"></i></span>
                                    </div>
                                    <select class="form-control form-control-sm" id="KdMsCoaProjectHd_FormEdit" required readonly disabled>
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
                                    <div class="input-group date" id="reservationdat_FormEdit" data-target-input="nearest">
                                        <div class="input-group-append" data-target="#reservationdat_FormEdit" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <input type="text" class="form-control form-control-sm datetimepicker-input" data-target="#reservationdat_FormEdit" id='TglPasangPoReq_FormEdit' placeholder="Install Date" />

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
                                    <select class="form-control form-control-sm" id="IdMsMerekView_FormEdit" required readonly disabled>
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

                                    <input type="text" id="IdBarangView_FormEdit" class="form-control form-control-sm" readonly>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-tags"></i></span>
                                    </div>

                                    <input type="text" id="NmBarangView_FormEdit" class="form-control form-control-sm" readonly>

                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-scale-balanced"></i></span>
                                    </div>
                                    <select class="form-control form-control-sm" id="IdMsItemSatView_FormEdit" required readonly disabled>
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
                                    <input type="text" class="form-control form-control-sm text-right" id='QtyPoReqView_FormEdit' placeholder="Qty Order" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-circle-info"></i></span>
                                    </div>
                                    <textarea class="form-control form-control-sm" rows="3" required id="KetPoReqView_FormEdit" spellcheck="false" placeholder="Descriptions"></textarea>
                                </div>
                            </div>
                        </div>



                        <input type="number" id="IdProjectDefaultView_FormEdit" hidden readonly>
                        <input type="number" id="IdPoReqDtView_FormEdit" hidden readonly>
                        <input type="text" id="PakaiRapDefault_FormEdit" hidden readonly>


                    </div>

                    <button type="reset" id="BtnReset_EditReqPo"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditReqPo">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditReqPo" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditReqPo" class="btn btn-warning btn-xs col-3">Edit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!--  date picker -->
<script>
    $('#reservationdat_FormEdit').datetimepicker({
        format: 'DD-MM-YYYY',
    });
</script>

<!-- Grouping QtyReq  -->
    <script type="text/javascript">
		var rupiah = document.getElementById('QtyPoReqView_FormEdit');
		rupiah.addEventListener('keyup', function(e){
			// tambahkan 'Rp.' pada saat form di ketik
			// gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
			rupiah.value = formatRupiah(this.value, '');
		});

		/* Fungsi formatRupiah */
		function formatRupiah(angka, prefix){
			var number_string = angka.replace(/[^,\d]/g, '').toString(),
			split   		= number_string.split(','),
			sisa     		= split[0].length % 3,
			rupiah     		= split[0].substr(0, sisa),
			ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

			// tambahkan titik jika yang di input sudah menjadi angka ribuan
			if(ribuan){
				separator = sisa ? '.' : '';
				rupiah += separator + ribuan.join('.');
			}

			rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
			return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
		}
    </script>


<!-- remove arrow @ input text -->
<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>