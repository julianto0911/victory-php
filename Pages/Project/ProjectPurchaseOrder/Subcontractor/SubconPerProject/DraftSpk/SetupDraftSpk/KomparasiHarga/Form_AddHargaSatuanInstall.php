<div id="Form_AddHargaSatuanInstall" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddHargaSatuanInstall"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddHargaSatuanInstall" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Sub Kontraktor</label>
                                    <input type="text" id="NmSupplier_Komp_AddHargaSatuanInstallForm" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Kode Pekerjaan Install</label>
                                    <input type="text" id="KdPekerjaanDraftDt_AddHargaSatuanInstallForm" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nama Pekerjaan</label>
                                    <input type="text" id="NmPekerjaanDraftDt_AddHargaSatuanInstallForm" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Unit Price</label>
                                    <input type="text" id="Harga_Komp_AddHargaSatuanInstallForm" class="form-control text-lg" placeholder="Dalam DPP" onfocus="this.value=''" spellcheck="false">
                                    <quote class="text-warning "><i>Gunakan tanda comma(bukan titik) untuk menambahkan angka dibelakang koma</i></quote>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- default -->
                    <input type = 'number' id='IdProjectDefault_Komparasi_AddHargaSatuanInstallForm' readonly hidden>
                    <input type = 'text' id='IdDraftHd_Komp_AddHargaSatuanInstallForm' readonly hidden>
                    <input type = 'text' id='IdTrRapHd_AddHargaSatuanInstallForm' readonly hidden>
                    <input type = 'number' id='IdTaskHd_AddHargaSatuanInstallForm' readonly hidden>

                    <!-- detail -->
                    <input type = 'number' id='IdSubkonKompDt_AddHargaSatuanInstallForm' readonly hidden>
                    
                    
                    

                    <button type="reset" id="BtnReset_AddHargaSatuanInstall"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddHargaSatuanInstall" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddHargaSatuanInstall" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddHargaSatuanInstall" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- tanpa rupiah -->
    <script type="text/javascript">
		var rupiah = document.getElementById('Harga_Komp_AddHargaSatuanInstallForm');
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
