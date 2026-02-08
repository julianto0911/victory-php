<div id="Form_EditPekerjaan" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditPekerjaan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditPekerjaan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-9'>
                                <div class="form-group">
                                    <label class="text-muted small">Kode Pekerjaan</label>
                                    <input type="text" class="form-control"  id="KdPekerjaanDetail_FormEdit" >
                                    <input type="text" class="form-control" placeholder="Isi detail pekerjaan (*Required)" spellcheck="false"  id="NmGroupDetail_FormEdit" hidden>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Urutan Ke</label>
                                    <input type="text" class="form-control" placeholder="*Required" spellcheck="false"  id="UrutanRealDalamGroup_FormEdit">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Pekerjaan</label>
                                    <input type="text" class="form-control" placeholder="Isi detail pekerjaan (*Required)" spellcheck="false"  id="NmPekerjaanDetail_FormEdit">
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Uraian Pekerjaan</label>
                                    <textarea class="summernote" id="UraianPekerjaan_FormEdit"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-2'>
                                <div class="form-group">
                                    <label class="text-muted">Satuan</label>
                                    <select class="select2 form-control"  id="IdMsItemSat_FormEdit" required>  
                                        <option value="" disabled selected></option>
                                        <?php
                                            $q1 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y'  ORDER BY NmMsItemSat");
                                                while($data_q1 = mysqli_fetch_array($q1)){
                                                    $IdMsItemSat = $data_q1['IdMsItemSat'];
                                                    $NmMsItemSat = $data_q1['NmMsItemSat'];


                                                    echo "<option value=".$IdMsItemSat.">".$NmMsItemSat."</option>";
                                                }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted text-right">Volume</label>
                                    <input type="number" class="form-control text-right" placeholder="Volume" spellcheck="false" id="Volume_FormEdit" onkeyup="kalkulator2()">
                                </div>
                            </div>
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted text-right">Harga Satuan</label>
                                    <input type="text" class="form-control text-right" placeholder="Harga Satuan" spellcheck="false" id="HargaSatuan_FormEdit" onkeyup="kalkulator2()">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted text-right">Subtotal</label>
                                    <input type="text" class="form-control text-right" placeholder="Subtotal" spellcheck="false" id="Subtotal_FormEdit" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-4'>
                                <div class="form-group">
                                    <label class="text-muted small">No RAP</label>
                                    <select class="form-control"  id="IdTrRapHd_EditForm" required>  
                                        <option value="" disabled selected>Pilih</option>
                                        <?php
                                            $q2 = mysqli_query($koneksi, "SELECT 
                                                                                tr_project_rap_hd.IdTrRapHd
                                                                            FROM 
                                                                                tr_project_rap_hd
                                                                            WHERE 
                                                                                tr_project_rap_hd.StatusTrRapHd = 'd' AND 
                                                                                tr_project_rap_hd.IdProject = '".$IdProjectDefault."'
                                                                            ");
                                                
                                                while($data_q2 = mysqli_fetch_array($q2)){
                                                    $IdTrRapHd = $data_q2['IdTrRapHd'];


                                                    echo "<option value=".$IdTrRapHd.">".$IdTrRapHd."</option>";
                                                }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div id="DetailRap_EditForm"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Validasi_FormEdit">
                                        
                                        <label class="custom-control-label" for="Validasi_FormEdit">Validation</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefaultFormEditPekerjaan" hidden readonly>
                        <input type="text" id="IdSpkUpahHd_FormEdit" hidden readonly>
                        <input type="text" id="IdSpkUpahDtDetail_FormEdit" hidden readonly>
                        <input type="text" id="StatusSpkUpahHd_FormEdit" hidden readonly>
                        
                        

                        <span id="Detail_Validasi_FormEdit"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Validasi_FormEdit" style="display:none" />
                        
                        
                    </div>

                    <button type="reset" id="BtnReset_EditPekerjaan"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditPekerjaan">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditPekerjaan" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditPekerjaan" class="btn btn-warning btn-sm col-3">Update</button>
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

<!-- Subtotal -->
    <script>
        function kalkulator2(){	
            var VolRapDetailClean = document.getElementById('Volume_FormEdit').value;
            var HargaSatuanRapDetailClean = document.getElementById('HargaSatuan_FormEdit').value;

            SubtotalRapDetail = VolRapDetailClean*HargaSatuanRapDetailClean;

            
            document.getElementById('Subtotal_FormEdit').value = SubtotalRapDetail;	
            
                            
        }			
    </script>	

<!-- Detail RAP -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdTrRapHd_EditForm').change(function() {
                var IdTrRapHd = $('#IdTrRapHd_EditForm').val();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/DetailRap.php',
                    data: 'IdTrRapHd=' + IdTrRapHd,
                    success: function(data) {

                        $("#DetailRap_EditForm").html(data);
                    }
                });
            });
        });
    </script>
                        
<!-- Validasi --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#Validasi_FormEdit").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var KdPekerjaan =  $('#KdPekerjaanDetail_FormEdit').val();
                    var NmPekerjaan =  $('#NmPekerjaanDetail_FormEdit').val();
                    var IdMsItemSat =  $('#IdMsItemSat_FormEdit').val();
                    var Volume =  $('#Volume_FormEdit').val();
                    var HargaSatuan =  $('#HargaSatuan_FormEdit').val();
                    var Subtotal =  $('#Subtotal_FormEdit').val();
                    var IdTrRapHd =  $('#IdTrRapHd_EditForm').val();
                    var KdMsCoaProjectDt_fe =  $('#KdMsCoaProjectDt').val();
                    var IdProjectDefault =  $('#IdProjectDefaultFormEditPekerjaan').val();
                    var IdSpkUpahDtDetail =  $('#IdSpkUpahDtDetail_FormEdit').val();
                    var IdSpkUpahHd =  $('#IdSpkUpahHd_FormEdit').val();
                    
                    
                    
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-Validasi_FormEdit").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Detail_Validasi_FormEdit.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&KdPekerjaan=' + KdPekerjaan + '&NmPekerjaan=' + NmPekerjaan+ '&IdMsItemSat=' + IdMsItemSat+ '&Volume=' + Volume+ '&HargaSatuan=' + HargaSatuan+ '&Subtotal=' + Subtotal+ '&IdTrRapHd=' + IdTrRapHd+ '&KdMsCoaProjectDt_fe=' + KdMsCoaProjectDt_fe+ '&IdProjectDefault=' + IdProjectDefault + '&IdSpkUpahDtDetail='+IdSpkUpahDtDetail + '&IdSpkUpahHd='+IdSpkUpahHd,
                    success: function(data) {

                        $("#Detail_Validasi_FormEdit").html(data);
                        $("#loaderIcon-Validasi_FormEdit").hide();
                    }
                });
            });
        });
    </script>

