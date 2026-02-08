<div id="Form_AddProject" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddProject"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddProject" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="NpwpMandor" class="text-muted small">Nama Project</label>
                                    <input type="text" class="form-control form-control-sm" id='NmProject' placeholder="Project Name" spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Tipe Project</label>
                                    <select class="form-control form-control-sm"  id="IdMsProjectType" required> 
                                        <option value="" selected disabled>Choose Project Type</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdMsProjectType, NmMsProjectType FROM ms_project_type WHERE StatusMsProjectType = 'y' ORDER BY NmMsProjectType");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $IdMsProjectType = $data_q1['IdMsProjectType'];
                                                        $NmMsProjectType = $data_q1['NmMsProjectType'];

                                                        echo "<option value=" . $IdMsProjectType . ">" .$NmMsProjectType. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group date" id="reservationdate11" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input form-control-sm" data-target="#reservationdate11" id="TglMulaiProject" required placeholder="Start Date" />
                                        <div class="input-group-append" data-target="#reservationdate11" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group date" id="reservationdate12" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input form-control-sm" data-target="#reservationdate12" id="TglSelesaiProject" required placeholder="Finish Date" />
                                        <div class="input-group-append" data-target="#reservationdate12" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="IdTukangHd" class="text-muted small">Customer Name</label>
                                    <select class="form-control select2"  id="IdCustomer" required>  
                                        <option value="" hidden selected disabled>Untuk penagihan/faktur pajak</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdCustomer, NmCustomer FROM ms_customer WHERE StatusCust = 'y' ORDER BY NmCustomer");
                                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                                            $IdCustomer = $data_q2['IdCustomer'];
                                                            $NmCustomer = $data_q2['NmCustomer'];
                                                            echo "<option value=" . $IdCustomer . ">" .$NmCustomer. "</option>";
                                                    }
                                                ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Nilai Kontrak</label>
                                    <input type="text" id="DppNilaiKontrak" class="form-control form-control-sm" placeholder="nilai dalam DPP">
                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="small text-muted">Alamat Project</label>
                                    <textarea class="form-control form-control-sm" rows="5"  required id="AlmtProject" spellcheck="false" placeholder="Alamat Project (Ini akan dipakai sebagai default alamat pengiriman barang)"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>


                    <button type="reset" id="BtnReset_AddProject"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddProject" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddProject" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddProject" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Start project date picker -->
    <script>
        $('#reservationdate11').datetimepicker({
            format: 'DD-MM-YYYY'
        });
    </script>

<!-- Finish project date picker -->
    <script>
        $('#reservationdate12').datetimepicker({
            format: 'DD-MM-YYYY'
        });
    </script>

<!-- tanpa rupiah -->
	<script type="text/javascript">
		var rupiah = document.getElementById('DppNilaiKontrak');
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

