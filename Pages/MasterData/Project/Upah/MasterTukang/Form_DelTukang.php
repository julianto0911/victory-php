<div id="Form_DelTukang" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelTukang"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelTukang" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="text-muted small">ID Tukang</label>
                                    <input type="text" class="form-control form-control-sm" id='IdMandor_FormDel' spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Nama</label>
                                    <input type="text" class="form-control form-control-sm" id='NmMandor_FormDel' spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                    <select class="form-control form-control-sm" id="StatusMandor_FormDel" required style="pointer-events: none;">
                                        <option value="" disabled>Status</option>
                                        <option value="y">Active</option>
                                        <option value="n">Passive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Jenis Identitas</label>
                                    <select class="form-control form-control-sm" id="JenisIdPengenal_FormDel" required style="pointer-events: none;">
                                        <option value="" disabled>Jenis Identitas</option>
                                        <option value="ktp">Kartu Tanda Penduduk</option>
                                        <option value="paspor">Passport</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Nomor Identitas</label>
                                    <input type="text" class="form-control form-control-sm" id='NoIdPengenal_FormDel' spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Alamat</label>
                                    <textarea class="form-control form-control-sm" rows="2" id="AlmtMandor_FormDel" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">No. WhatsApp</label>
                                    <input type="text" class="form-control form-control-sm" id='NoHpMandor_FormDel' spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Spesifikasi Lapangan</label>
                                    <select class="form-control form-control-sm" id="IdTukangHd_FormDel" required style="pointer-events: none;">
                                        <option value="" hidden selected disabled>Pilih</option>
                                        <?php
                                            $q1 = mysqli_query($koneksi, "SELECT IdTukangHd, NmTukangHd FROM ms_tukang_hd WHERE StatusTukangHd = 'y' ORDER BY NmTukangHd");
                                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                                $IdTukangHd = $data_q1['IdTukangHd'];
                                                $NmTukangHd = $data_q1['NmTukangHd'];
                                                echo "<option value=" . $IdTukangHd . ">" . $NmTukangHd . "</option>";
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">NPWP</label>
                                    <input type="text" class="form-control form-control-sm" id='NpwpMandor_FormDel' spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea class="form-control form-control-sm" rows="3" id="KetMandor_FormDel" spellcheck="false" placeholder="Keterangan (Optional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_DelTukang"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelTukang" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DelTukang" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelTukang" class="btn btn-danger btn-sm col-3" value="1">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

