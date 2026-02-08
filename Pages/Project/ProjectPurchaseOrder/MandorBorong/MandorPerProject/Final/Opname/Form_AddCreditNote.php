<div id="Form_AddCreditNote" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddCreditNote"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddCreditNote" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">No SPK</label>
                                    <input type="text" class="form-control form-control-sm" id="IdSpkUpahHdDefault_FormAddCreditNote">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Mandor</label>
                                        <input type="text" class="form-control form-control-sm" id="IdMandorCreditNote_FormAddCreditNote">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">&nbsp;</label>
                                    <input type="text" class="form-control form-control-sm" id="NmMandorCreditNote_FormAddCreditNote">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Keterangan</label>
                                    <textarea rows="3" class="form-control form-control-sm" placeholder="Isi dengan barang yang diambil. Semua nilai disini akan dipotong pada pembayaaran hasil opname" id="Ket_FormAddCreditNote" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Nilai Kasbon (Bruto)</label>
                                    <input type="text" class="form-control form-control-sm" id="TotalPengambilan_FormAddCreditNote" placeholder="System akan gross up sesuai ketentuan" spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Tanggal</label>
                                    <div class="input-group date" id="DatePicker-1" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input form-control-sm" data-target="#DatePicker-1" id="TglUpahCnDt_FormAddCreditNote" required placeholder="Required" />
                                        <div class="input-group-append" data-target="#DatePicker-1" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Bukti</label>
                                    <div class="input-group input-group-sm">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="FotoBukti_FormAddCreditNote">
                                            <label class="custom-file-label custom-file-label-sm small" for="FotoBukti_FormAddCreditNote" >Upload Foto Bukti Hutang</label>
                                        </div>
                                    </div>
                                </div>
                            </div>                            
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormAddCreditNote" value="true" required>
                                            <label class="form-check-label" for="CheckDulu_FormAddCreditNote">
                                                <i class="fa-solid fa-triangle-exclamation text-danger"></i> SAYA MENGERTI bahwa<br>
                                                    1. Jangan mengeluarkan Barang/Uang dulu sebelum mendapat Posting dari PM.<br>
                                                    2. Jika terdapat selisih kas/barang akibat hal diatas, maka user id saya yang bertanggung jawab mengganti.
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <input type="number" id= 'IdProjectDefault_FormAddCreditNote' hidden readonly>
                    <input type="text" id= 'TabWindowDefault_FormAddCreditNote' hidden readonly>
                    <input type="text" id= 'NmProjectDefault_FormAddCreditNote' hidden readonly>
                    <input type="text" id= 'TelegramNotif_FormAddCreditNote' hidden readonly>
                    <input type="number" id= 'PersenGrossup_FormAddCreditNote' hidden readonly>
                    

                    <button type="reset" id="BtnReset_AddCreditNote"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddCreditNote" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>
                        
                        <button type="button" id="BtnClose_AddCreditNote" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddCreditNote" class="btn bg-success btn-sm col-3">Ajukan</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- TotalPengambilan_FormAddCreditNote number format -->
    <script type="text/javascript">
		var rupiah1 = document.getElementById('TotalPengambilan_FormAddCreditNote');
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
			rupiah1     		= split[0].substr(0, sisa),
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

<!-- datepicker -->
    <script>
        $('#DatePicker-1').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>

    <style>
        .custom-file-label {
            height: 30px;
        }
    </style>


