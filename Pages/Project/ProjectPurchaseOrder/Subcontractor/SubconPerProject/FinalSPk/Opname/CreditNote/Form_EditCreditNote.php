<div id="Form_EditCreditNote" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditCreditNote"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditCreditNote" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">ID CN</label>
                                    <input type="text" class="form-control" id="IdUpahCnDt_FormEditCreditNote">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">No SPK</label>
                                    <input type="text" class="form-control" id="IdSpkUpahHd_DefaultFormEditCreditNote">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Mandor</label>
                                        <input type="text" class="form-control" id="IdMandorCreditNote_FormEditCreditNote">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">&nbsp;</label>
                                    <input type="text" class="form-control" id="NmMandorCreditNote_FormEditCreditNote">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Keterangan</label>
                                    <textarea rows="5" class="form-control" placeholder="Isi dengan barang yang diambil. Semua nilai disini akan dipotong pada pembayaaran hasil opname" id="KetUpahCnDt_FormEditCreditNote" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Total Pengambilan</label>
                                    <input type="text" class="form-control" id="TotalUpahCnDt_FormEditCreditNote" placeholder="Sesuai bukti" spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small">Tanggal</label>
                                    <div class="input-group date" id="DatePicker-2" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" data-target="#DatePicker-2" id="TglUpahCnDt_FormEditCreditNote" required placeholder="Required" />
                                        <div class="input-group-append" data-target="#DatePicker-2" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                <label class="small">Ganti Bukti</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="FotoBukti_FormEditCreditNote">
                                            <label class="custom-file-label custom-file-label-sm small" for="FotoBukti_FormEditCreditNote" >Upload Foto Bukti Hutang</label>
                                        </div>
                                    </div>
                                    <quote class="text-warning small">*Jangan diganti jika tidak ingin dirubah</quote>
                                </div>
                            </div>   
                            <div class="col-sm">
                                <div class="form-group">
                                     <label class="small">File Bukti Lama</label>
                                    <input type="text" class="form-control form-control-sm" id="FotoBuktiLama" >   
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormEditCreditNote" value="true" required>
                                            <label class="form-check-label" for="CheckDulu_FormEditCreditNote">
                                                <i class="fa-solid fa-triangle-exclamation text-danger"></i> SAYA MENGERTI bahwa<br>
                                                    1. Jangan mengeluarkan Barang/Uang dulu sebelum mendapat Approval dari OD.<br><br>
                                                    2. Jika terdapat selisih kas/barang akibat hal diatas, maka user id saya yang bertanggung jawab mengganti.
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <input type="number" id= 'IdProjectDefault_DefaultFormEditCreditNote' readonly hidden>
                    <input type="number" id= 'IdTaskHd_FormEditCreditNote' readonly hidden>
                    <input type="text" id= 'TabWindowDefault_FormEditCreditNote' readonly hidden>

                    <button type="reset" id="BtnReset_EditCreditNote"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditCreditNote" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_EditCreditNote" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditCreditNote" class="btn btn-warning btn-sm col-3">Edit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- TotalPengambilan_FormAddCreditNote number format -->
    <script type="text/javascript">
		var rupiah = document.getElementById('TotalUpahCnDt_FormEditCreditNote');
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

<!-- datepicker -->
    <script>
        $('#DatePicker-2').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>


