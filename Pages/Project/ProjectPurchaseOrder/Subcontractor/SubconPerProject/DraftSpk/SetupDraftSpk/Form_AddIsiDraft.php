<div id="Form_AddIsiDraft" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddIsiDraft"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddIsiDraft" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted small">Kode Pekerjaan</label>
                                    <input type="text" class = 'form-control' id="KdPekerjaanDraftDt_FormAddIsiDraft" placeholder="Required" spellcheck="false">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nama Pekerjaan</label>
                                    <input type="text" class = 'form-control' id="NmPekerjaanDraftDt_FormAddIsiDraft" placeholder="Required" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted small">Satuan</label>
                                        <select class="form-control select2"  id="IdMsItemSat_FormAddIsiDraft" required>  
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

                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted small">Volume Pekerjaan</label>
                                    <input type="number" class = 'form-control'  id="VolumeDraftDt_FormAddIsiDraft" placeholder="Estimasi" spellcheck="false">
                                </div>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Jenis Pekerjaan</label>
                                        <select class="form-control"  id="TypePekerjaan_FormAddIsiDraft" required>  
                                            <option value="" selected disabled>Pilih</option>
                                            <option value="install" >Install</option>
                                            <option value="supply" >Supply</option>
                                            <option value="all" >All In</option>
                                        </select>
                                </div>                              
                            </div>
                            
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Budgeting No</label>
                                    <input type="text" id="IdTrRapHd_FormAddIsiDraft" class="form-control">           
                                </div>
                            </div>

                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Coa Connected</label>
                                    <select class="form-control select2"  id="KdMsCoaProjectDt_FormAddIsiDraft" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q20 = mysqli_query($koneksi, "SELECT 
                                                                                    tr_project_rap_dt.KdMsCoaProjectDt,
                                                                                    ms_coa_project_dt.NmMsCoaProjectDt
                                                                                FROM 
                                                                                    tr_project_rap_dt,
                                                                                    ms_coa_project_dt
                                                                                WHERE 
                                                                                    tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt and
                                                                                    ms_coa_project_dt.KdMsCoaProjectHd = 3 AND
                                                                                    IdTrRapHd = '".$IdTrRapHd."'
                                                                                GROUP BY
                                                                                    tr_project_rap_dt.KdMsCoaProjectDt
                                                                                ORDER BY 
                                                                                    KdMsCoaProjectHd
                                                                                ");
                                                    while ($data_q20 = mysqli_fetch_array($q20)) {
                                                            $KdMsCoaProjectDt = $data_q20['KdMsCoaProjectDt'];
                                                            $NmMsCoaProjectDt = $data_q20['NmMsCoaProjectDt'];
                                                            echo "<option value=" . $KdMsCoaProjectDt . ">" .$KdMsCoaProjectDt.' - '.$NmMsCoaProjectDt. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>

                           
                            
                        </div>

                        <span id="DetailRapFormAddIsiDraft"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRapFormAddIsiDraft" style="display:none" />



                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Uraian</label>
                                    <textarea class="summernote" id="UraianDraftDt_FormAddIsiDraft" ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number"  id="IdProjectDefault_FormAddIsiDraft" readonly hidden>
                    <input type="text" id="IdDraftHd_FormAddIsiDraft" readonly hidden>
                    <input type="number" id="IdTaskHd_FormAddIsiDraft" readonly hidden>

                    <input type="text" id="TelegramNotif_FormAddIsiDraft" readonly hidden>
                    <input type="text" id="NmProject_FormAddIsiDraft" readonly hidden>

                    <button type="reset" id="BtnReset_AddIsiDraft"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddIsiDraft">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddIsiDraft" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddIsiDraft" class="btn btn-warning btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- select2 -->
    <script>
        $(function() {
            $('.select2').select2({

            })
        })
    </script>

<!-- remove arrow @ input text -->
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
   
<!-- Cek RAP -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#KdMsCoaProjectDt_FormAddIsiDraft').change(function() {

                var KdMsCoaProjectDt_FormAddIsiDraft = $('#KdMsCoaProjectDt_FormAddIsiDraft').val();
                var IdProjectDefault_FormAddIsiDraft  = $('#IdProjectDefault_FormAddIsiDraft').val();

                var VolumeDraftDt_FormAddIsiDraft  = $('#VolumeDraftDt_FormAddIsiDraft').val();
                var HargaSatuanPemasanganDraftDt_FormAddIsiDraft  = $('#HargaSatuanPemasanganDraftDt_FormAddIsiDraft').val();
                var HargaSatuanMaterialDraftDt_FormAddIsiDraft  = $('#HargaSatuanMaterialDraftDt_FormAddIsiDraft').val();
                var IdDraftHd_FormAddIsiDraft  = $('#IdDraftHd_FormAddIsiDraft').val();
                
                var IdTrRapHd_FormAddIsiDraft  = $('#IdTrRapHd_FormAddIsiDraft').val();

                $("#loaderIcon-DetailRapFormAddIsiDraft").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/DetailRapFormAddIsiDraft.php',
                    data:'KdMsCoaProjectDt_FormAddIsiDraft=' + KdMsCoaProjectDt_FormAddIsiDraft + '&IdProjectDefault_FormAddIsiDraft=' + IdProjectDefault_FormAddIsiDraft + '&VolumeDraftDt_FormAddIsiDraft=' + VolumeDraftDt_FormAddIsiDraft + '&HargaSatuanPemasanganDraftDt_FormAddIsiDraft=' + HargaSatuanPemasanganDraftDt_FormAddIsiDraft + '&HargaSatuanMaterialDraftDt_FormAddIsiDraft=' + HargaSatuanMaterialDraftDt_FormAddIsiDraft + '&IdDraftHd_FormAddIsiDraft=' + IdDraftHd_FormAddIsiDraft + '&IdTrRapHd_FormAddIsiDraft=' + IdTrRapHd_FormAddIsiDraft,
                    success: function(data) {

                        $("#DetailRapFormAddIsiDraft").html(data);
                        $("#loaderIcon-DetailRapFormAddIsiDraft").hide();
                    }
                });
            });
        });
    </script>

<!-- HargaSatuanPemasanganDraftDt_FormAddIsiDraft number format 
    <script type="text/javascript">
		var rupiah = document.getElementById('HargaSatuanPemasanganDraftDt_FormAddIsiDraft');
		rupiah.addEventListener('keyup', function(e){
			// tambahkan 'Rp.' pada saat form di ketik
			// gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
			rupiah.value = formatRupiah(this.value, 'Rp. ');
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
			return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
		}
    </script>
    -->
    

<!-- HargaSatuanPemasanganDraftDt_FormAddIsiDraft number format 
    <script type="text/javascript">
		var rupiah1 = document.getElementById('HargaSatuanMaterialDraftDt_FormAddIsiDraft');
		rupiah1.addEventListener('keyup', function(e){
			// tambahkan 'Rp.' pada saat form di ketik
			// gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
			rupiah1.value = formatRupiah(this.value, 'Rp. ');
		});

		/* Fungsi formatRupiah */
		function formatRupiah(angka, prefix){
			var number_string = angka.replace(/[^,\d]/g, '').toString(),
			split   		= number_string.split(','),
			sisa     		= split[0].length % 3,
			rupiah1     	= split[0].substr(0, sisa),
			ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

			// tambahkan titik jika yang di input sudah menjadi angka ribuan
			if(ribuan){
				separator = sisa ? '.' : '';
				rupiah1 += separator + ribuan.join('.');
			}

			rupiah1 = split[1] != undefined ? rupiah1 + ',' + split[1] : rupiah1;
			return prefix == undefined ? rupiah1 : (rupiah1 ? 'Rp. ' + rupiah1 : '');
		}
    </script>
    -->
    




