<div id="Form_AddPekerjaan" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddPekerjaan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPekerjaan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-9'>
                                <div class="form-group">
                                    <label class="text-muted small">Kode Pekerjaan</label>
                                    <input type="text" class="form-control"  id="KdPekerjaan" hidden>
                                    <input type="text" class="form-control" placeholder="Isi detail pekerjaan (*Required)" spellcheck="false"  id="KdPekerjaan2_FormAdd">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Urutan Ke</label>
                                    <input type="text" class="form-control" placeholder="*Required" spellcheck="false"  id="UrutanDalamGroup_FormAdd">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Pekerjaan</label>
                                    <input type="text" class="form-control" placeholder="Isi detail pekerjaan (*Required)" spellcheck="false"  id="NmPekerjaan">
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Uraian Pekerjaan</label>
                                    <textarea class="summernote" id="UraianPekerjaan"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-2'>
                                <div class="form-group">
                                    <label class="text-muted">Satuan</label>
                                    <select class="select2 form-control"  id="IdMsItemSat" required>  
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
                                    <label class="text-muted">Volume</label>
                                    <input type="number" class="form-control text-right" placeholder="Volume" spellcheck="false" id="Volume" onkeyup="kalkulator()">
                                </div>
                            </div>
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <label class="text-muted">Harga Satuan</label>
                                    <input type="text" class="form-control text-right" placeholder="Harga Satuan" spellcheck="false" id="HargaSatuan" onkeyup="kalkulator()">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted">Subtotal</label>
                                    <input type="text" class="form-control text-right" placeholder="Subtotal" spellcheck="false" id="Subtotal" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-4'>
                                <div class="form-group">
                                    <label class="text-muted small">No RAP</label>
                                    <select class="form-control"  id="IdTrRapHd" required>  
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
                                <div id="DetailRap"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Validasi">
                                        
                                        <label class="custom-control-label" for="Validasi">Validation</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefault" value="<?php echo $IdProjectDefault; ?>" hidden readonly>
                        <input type="text" id="IdSpkUpahHd_FormAdd" hidden readonly>
                        <input type="text" id="StatusSpkUpahHd_FormAdd" hidden readonly>
                        
                        
                        <span id="Detail_Validasi"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Validasi" style="display:none" />
                            

                    </div>

                    <button type="reset" id="BtnReset_AddPekerjaan"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPekerjaan" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddPekerjaan" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddPekerjaan" class="btn btn-success btn-sm col-3">Save</button>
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
        function kalkulator(){	
            var VolRapDetailClean = document.getElementById('Volume').value;
            var HargaSatuanRapDetailClean = document.getElementById('HargaSatuan').value;

            SubtotalRapDetail = VolRapDetailClean*HargaSatuanRapDetailClean;

            
            document.getElementById('Subtotal').value = SubtotalRapDetail;	
            
                            
        }			
    </script>	

<!-- Detail RAP -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdTrRapHd').change(function() {
                var IdTrRapHd = $('#IdTrRapHd').val();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/DetailRap.php',
                    data: 'IdTrRapHd=' + IdTrRapHd,
                    success: function(data) {

                        $("#DetailRap").html(data);
                    }
                });
            });
        });
    </script>
                        
<!-- Validasi --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#Validasi").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var KdPekerjaan =  $('#KdPekerjaan').val();
                    var NmPekerjaan =  $('#NmPekerjaan').val();
                    var IdMsItemSat =  $('#IdMsItemSat').val();
                    var Volume =  $('#Volume').val();
                    var HargaSatuan =  $('#HargaSatuan').val();
                    var Subtotal =  $('#Subtotal').val();
                    var IdTrRapHd =  $('#IdTrRapHd').val();
                    var KdMsCoaProjectDt =  $('#KdMsCoaProjectDt').val();
                    var IdProjectDefault =  $('#IdProjectDefault').val();
                    var IdSpkUpahHd =  $('#IdSpkUpahHd_FormAdd').val();
                    
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-Validasi").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Detail_Validasi.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&KdPekerjaan=' + KdPekerjaan + '&NmPekerjaan=' + NmPekerjaan+ '&IdMsItemSat=' + IdMsItemSat+ '&Volume=' + Volume+ '&HargaSatuan=' + HargaSatuan+ '&Subtotal=' + Subtotal+ '&IdTrRapHd=' + IdTrRapHd+ '&KdMsCoaProjectDt=' + KdMsCoaProjectDt+ '&IdProjectDefault=' + IdProjectDefault+ '&IdSpkUpahHd=' + IdSpkUpahHd,
                    success: function(data) {

                        $("#Detail_Validasi").html(data);
                        $("#loaderIcon-Validasi").hide();
                    }
                });
            });
        });
    </script>

