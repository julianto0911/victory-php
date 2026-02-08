<div id="Form_EditTukang" class="modal fade bg-black">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditTukang"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditTukang" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <!-- KIRI -->
                                <div class="row">
                                    <div class='col-sm-4'>
                                        <div class="form-group">
                                            <label for="IdMandor_FormEdit" class="text-warning">Identitas</label>
                                            <input type="text" spellcheck="false" id="IdMandor_FormEdit" class="form-control">
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="NmMandor_FormEdit" class="text-warning"> &nbsp; </label>
                                            <input type="text" spellcheck="false" id="NmMandor_FormEdit" class="form-control" placeholder="Nama Lengkap Sesuai KTP/Passport">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <select class="form-control"  id="JenisIdPengenal_FormEdit" required>  
                                                <option value="" selected disabled>Jenis Identitas</option>
                                                <option value="ktp">Kartu Tanda Penduduk</option>
                                                <option value="paspor">Passport</option>  
                                            </select>
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <input type="text" spellcheck="false" id="NoIdPengenal_FormEdit" class="form-control" placeholder="Nomor Identitas">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <textarea id="AlmtMandor_FormEdit" rows="3" placeholder="Alamat sesuai document identitas" spellcheck="false" class="form-control"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="FotoIdMandor_FormEdit">
                                                    <label class="custom-file-label" for="FotoIdMandor_FormEdit" >Upload Foto Identitas</label>
                                                </div>
                                            </div>
                                            <i class="text-danger">*Foto Jangan dirubah jika tidak ingin diganti</i>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="FotoDiriMandor_FormEdit">
                                                    <label class="custom-file-label" for="FotoDiriMandor_FormEdit">Upload Foto Diri</label>
                                                </div>
                                            </div>
                                            <i class="text-danger">*Foto Jangan dirubah jika tidak ingin diganti</i>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="NoHpMandor_FormEdit" class="text-warning">Contact Information</label>
                                            <input type="text" spellcheck="false" id="NoHpMandor_FormEdit" class="form-control" placeholder="No Whatsapp" data-inputmask='"mask": "(9999) 9999-9999"' data-mask>
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="NoKontakCadangan_FormEdit" class="small">&nbsp;</label>
                                            <input type="text" spellcheck="false" id="NoKontakCadangan_FormEdit" class="form-control" placeholder="Others(Optional)" data-inputmask='"mask": "(9999) 9999-9999"' data-mask>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <!-- KANAN -->
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="StatusMandor_FormEdit" class="text-warning">Status</label>
                                            <select class="form-control"  id="StatusMandor_FormEdit" required>  
                                                <option value="" selected disabled>Status</option>
                                                <option value="y">Active</option>
                                                <option value="n">Passive</option>  
                                            </select>
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="IdTukangHd_FormEdit" class="text-warning">Spesifikasi Lapangan</label>
                                            <select class="form-control select2"  id="IdTukangHd_FormEdit" required>  
                                                <option value="" hidden selected disabled>Pilih</option>
                                                    <?php
                                                        $q1 = mysqli_query($koneksi, "SELECT IdTukangHd, NmTukangHd FROM ms_tukang_hd WHERE StatusTukangHd = 'y' ORDER BY NmTukangHd");
                                                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                                                    $IdTukangHd = $data_q1['IdTukangHd'];
                                                                    $NmTukangHd = $data_q1['NmTukangHd'];
                                                                    echo "<option value=" . $IdTukangHd . ">" .$NmTukangHd. "</option>";
                                                            }
                                                        ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="NpwpMandor_FormEdit" class="text-warning">Tax Information</label>
                                            <input type="text" spellcheck="false" id="NpwpMandor_FormEdit" class="form-control" placeholder="NPWP (Optional)" data-inputmask='"mask": "999.999.999.9-999.999"' data-mask>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="FotoNpwp_FormEdit">
                                                    <label class="custom-file-label" for="FotoNpwp_FormEdit">Upload Foto NPWP (Optional)</label>
                                                </div>
                                            </div>
                                            <i class="text-danger">*Foto Jangan dirubah jika tidak ingin diganti</i>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="KetMandor_FormEdit" class="text-warning">Keterangan</label>
                                            <textarea id="KetMandor_FormEdit" rows="7" placeholder="Spesifikasi keahlian dan catatan lain (Optional)" spellcheck="false" class="form-control"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <button type="reset" id="BtnReset_EditTukang"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditTukang" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_EditTukang" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditTukang" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
