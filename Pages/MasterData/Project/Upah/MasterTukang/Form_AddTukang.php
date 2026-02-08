<div id="Form_AddTukang" class="modal fade bg-black">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddTukang"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddTukang" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <!-- KIRI -->
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="NmMandor" class="text-primary">Identitas</label>
                                            <input type="text" spellcheck="false" id="NmMandor" class="form-control" placeholder="Nama Lengkap Sesuai KTP/Passport">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <select class="form-control"  id="JenisIdPengenal" required>  
                                                <option value="" selected disabled>Jenis Identitas</option>
                                                <option value="ktp">Kartu Tanda Penduduk</option>
                                                <option value="paspor">Passport</option>  
                                            </select>
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <input type="text" spellcheck="false" id="NoIdPengenal" class="form-control" placeholder="Nomor Identitas">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <textarea id="AlmtMandor" rows="3" placeholder="Alamat sesuai document identitas" spellcheck="false" class="form-control"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="FotoIdMandor">
                                                    <label class="custom-file-label" for="FotoIdMandor" >Upload Foto Identitas</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="FotoDiriMandor">
                                                    <label class="custom-file-label" for="FotoDiriMandor">Upload Foto Diri</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="NmMandor" class="text-primary">Contact Information</label>
                                            <input type="text" spellcheck="false" id="NoHpMandor" class="form-control" placeholder="No Whatsapp" data-inputmask='"mask": "(9999) 9999-9999"' data-mask>
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="NmMandor" class="small">&nbsp;</label>
                                            <input type="text" spellcheck="false" id="NoKontakCadangan" class="form-control" placeholder="Others(Optional)" data-inputmask='"mask": "(9999) 9999-9999"' data-mask>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <!-- KANAN -->
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="IdTukangHd" class="text-primary">Spesifikasi Lapangan</label>
                                            <select class="form-control select2"  id="IdTukangHd" required>  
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
                                            <label for="NpwpMandor" class="text-primary">Tax Information</label>
                                            <input type="text" spellcheck="false" id="NpwpMandor" class="form-control" placeholder="NPWP (Optional)" data-inputmask='"mask": "999.999.999.9-999.999"' data-mask>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="FotoNpwp">
                                                    <label class="custom-file-label" for="FotoNpwp">Upload Foto NPWP (Optional)</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label for="KetMandor" class="text-primary">Keterangan</label>
                                            <textarea id="KetMandor" rows="6" placeholder="Spesifikasi keahlian dan catatan lain (Optional)" spellcheck="false" class="form-control"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_AddTukang"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddTukang" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddTukang" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddTukang" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
