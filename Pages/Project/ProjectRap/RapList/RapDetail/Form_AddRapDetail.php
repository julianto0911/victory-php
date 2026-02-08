<div id="Form_AddRapDetail" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddRapDetail"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddRapDetail" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small"> Budget Account</label>
                                    <select class="form-control select2 form-control-sm"  id="KdMsCoaProjectDt" required style="width: 100%;">  
                                        <option value="" hidden selected disabled>Choose Account</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT KdMsCoaProjectDt, NmMsCoaProjectDt FROM ms_coa_project_dt WHERE StatusMsCoaProjectDt = 'y' ORDER BY KdMsCoaProjectDt");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];
                                                        $NmMsCoaProjectDt = $data_q1['NmMsCoaProjectDt'];
                                                        
                                                        echo "<option value=" . $KdMsCoaProjectDt . ">".$KdMsCoaProjectDt.' - '.$NmMsCoaProjectDt. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>                               
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Uraian</label>
                                    <input type="text" class="form-control form-control-sm" id='NmRapDetail' placeholder="Description" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Satuan</label>
                                    <select class="form-control select2"  id="IdMsItemSat" required style="width: 100%;">  
                                        <option value="" hidden selected disabled>Pilih Satuan</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                                            $IdMsItemSat = $data_q2['IdMsItemSat'];
                                                            $NmMsItemSat = $data_q2['NmMsItemSat'];
                                                            echo "<option value=" . $IdMsItemSat . ">" .$NmMsItemSat. "</option>";
                                                    }
                                                ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Volume</label>
                                    <input type="text" class="form-control text-right" id='VolRapDetail' placeholder="Volume" spellcheck="false" onchange="kalkulator()">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Harga Satuan</label>
                                    <input type="text" class="form-control text-right" id='HargaSatuanRapDetail' placeholder="Harga Satuan" spellcheck="false" onchange="kalkulator()">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control text-right border border-primary" id='SubtotalRapDetail' placeholder="Subtotal" spellcheck="false" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea class="form-control" rows="5"  required id="KetRapDetail" spellcheck="false" placeholder="Keterangan (Optional)"></textarea>
                                </div>
                            </div>
                        </div>


                        <input type="text"  id='IdTrRapHd_IndexView' readonly value="<?php echo $IdTrRapHd; ?>" hidden>
                        
                        
                    </div>
                    
                    <button type="reset" id="BtnReset_AddRapDetail"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddRapDetail" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddRapDetail" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddRapDetail" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- remove arrow @ input text -->
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>

<!-- Harga Volume number format -->
    <script type="text/javascript">
		var rupiahVolRapDetail = document.getElementById('VolRapDetail');
		    rupiahVolRapDetail.addEventListener('keyup', function(e){
			// tambahkan 'Rp.' pada saat form di ketik
			// gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
			rupiahVolRapDetail.value = formatRupiah(this.value,);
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
				rupiahVolRapDetail += separator + ribuan.join('.');
			}

			rupiahVolRapDetail = split[1] != undefined ? rupiahVolRapDetail + ',' + split[1] : rupiahVolRapDetail;
			return prefix == undefined ? rupiahVolRapDetail : (rupiahVolRapDetail ? 'Rp. ' + rupiahVolRapDetail : '');
		}
    </script>

<!-- Harga Satuan number format -->
    <script type="text/javascript">
		var rupiah = document.getElementById('HargaSatuanRapDetail');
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

<!-- fungsi calculator subtotal -->
    <script>
        function kalkulator(){	
            var VolRapDetail = document.getElementById('VolRapDetail').value;
            var HargaSatuanRapDetail = document.getElementById('HargaSatuanRapDetail').value;

            var VolRapDetailClean = VolRapDetail.replace(/\D/g, '');
            var HargaSatuanRapDetailClean = HargaSatuanRapDetail.replace(/\D/g, '');
            

            SubtotalRapDetail = Math.ceil(VolRapDetailClean*HargaSatuanRapDetailClean);
            var	number_string = SubtotalRapDetail.toString(),
                sisa 	= number_string.length % 3,
                rupiah 	= number_string.substr(0, sisa),
                ribuan 	= number_string.substr(sisa).match(/\d{3}/g);
                    
            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            
            document.getElementById('SubtotalRapDetail').value = 'Rp. ' + rupiah;	
                            
        }			
    </script>	






