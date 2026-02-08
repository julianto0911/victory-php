<div id="Form_AddSetupDt" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_FormAddDt"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_FormAddDt" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small"> Project</label>
                                    <input type="text" class="form-control form-control-sm" id="NmProject_FormAddDt">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small"> BQ Number</label>
                                    <input type="text" class="form-control form-control-sm" id="IdProjectBqHd_FormAddDt">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small"> Kelompok Summary Pekerjaan</label>
                                    <input type="text" class="form-control form-control-sm" id="NmSetupHd5_FormAddDt">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Pekerjaan Detail</label>
                                    <textarea class="form-control form-control-sm" id="NmSetupDt_FormAddDt" rows="3" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small"> Satuan</label>
                                    <select class="form-control select2"  id="IdMsItemSat_FormAddDt" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                            $IdMsItemSat = $data_q1['IdMsItemSat'];
                                                            $NmMsItemSat = $data_q1['NmMsItemSat'];
                                                            echo "<option value=" . $IdMsItemSat . ">" .$NmMsItemSat. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small"> Qty</label>
                                    <input type="number" class="form-control text-right" id="QtySetupDt_FormAddDt">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small"> Harga Satuan</label>
                                    <input type="text" class="form-control text-right" id="HargaSatuanDt_FormAddDt">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small"> Keterangan Pekerjaan Detail</label>
                                    <textarea class="summernote" id="KetSetupDt_FormAddDt"></textarea>
                                    
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProject_FormAddDt" hidden>
                    <input type="number" id="IdSetupHd5_FormAddDt" hidden>

                    <button type="reset" id="BtnReset_FormAddDt"></button>

                    <div class="modal-footer">
                        <div id="Loading_FormAddDt">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_FormAddDt" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_FormAddDt" class="btn btn-warning btn-sm col-3">Add Detail</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- tanpa rupiah 
    <script type="text/javascript">
		var rupiah1 = document.getElementById('HargaSatuanDt_FormAddDt');
		rupiah1.addEventListener('keyup', function(e){
			// tambahkan 'Rp.' pada saat form di ketik
			// gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
			rupiah1.value = formatRupiah(this.value, '');
		});

		/* Fungsi formatRupiah */
		function formatRupiah(angka, prefix){
			var number_string = angka.replace(/[^,\d]/g, '').toString(),
			split   		= number_string.split(','),
			sisa     		= split[0].length % 3,
			rupiah1     		= split[0].substr(0, sisa),
			ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

			// tambahkan titik jika yang di input sudah menjadi angka ribuan
			if(ribuan){
				separator = sisa ? '.' : '';
				rupiah1 += separator + ribuan.join('.');
			}

			rupiah1 = split[1] != undefined ? rupiah1 + ',' + split[1] : rupiah1;
			return prefix == undefined ? rupiah1 : (rupiah1 ? '' + rupiah1 : '');
		}
	</script>
	-->
