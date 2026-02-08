<?php
    //card header
            if($StatusSubkonHd != 's'){
                ?>
                    <div class="card card-outline card-primary collapsed-card">
                        <div class="card-header">
                            <h3 class="card-title text-sm">Term & Conditions</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-plus fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times  fa-xs"></i>
                                </button>
                            </div>
                        </div>
                <?php
            }
            else {
                ?>
                    <div class="card card-warning">
                        <div class="card-header">
                            <h3 class="card-title text-sm">Term & Conditions</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times  fa-xs"></i>
                                </button>
                            </div>
                        </div>
                <?php
            }
        ?> 

    <div class="card-body">
        <div class="row">
            <div class="col-sm text-right">
                <?php
                    if(in_array('87_y',$ValidasiInput)){
                        if($StatusSubkonHd == 's'){
                            ?>
                                <a data-toggle="modal" data-target="#Form_AddTc" onclick="AddTc();" class="btn btn-warning btn-xs col-2">Add New</a>
                                <a data-toggle="modal" data-target="#Form_DelTc" onclick="DelTc();" class="btn btn-danger btn-xs col-2">Del All</a>
                            <?php
                        }
                    }
                ?>
                
            </div>
        </div>


        <div class="row">
            <div class="col-sm">
                <?php
                //mengambil data
                $q1 = mysqli_query($koneksi, "SELECT
                                                    ms_term_condition_dt.NmTermCondDt
                                               FROM
                                                    tr_spk_subkon_tc,
                                                    ms_term_condition_dt,
                                                    ms_project_documentations
                                                WHERE
                                                    tr_spk_subkon_tc.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                    tr_spk_subkon_tc.IdTermCondDt = ms_term_condition_dt.IdTermCondDt AND
                                                    ms_project_documentations.IdMsDoc = ms_term_condition_dt.IdMsDoc
                                            ");
                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $NmTermCondDt = $data_q1['NmTermCondDt'];

                ?>
                    <p>
                        <li><?php echo ucfirst(strtolower($NmTermCondDt)); ?></li>
                    </p>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- add new task -->
    <script>
        function AddTc() {
            $("#PesanError_AddTc, #BtnReset_AddTc, #Loading_AddTc").hide();
            $("#ModalTitle_AddTc").html("Add Term & Cond");
            $('#Form_AddTc').modal({
                backdrop: 'static',
                keyboard: false
            });


            //defaulat
            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
            $("#IdDraftHd_FormAddTc").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormAddTc").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormAddTc").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormAddTc").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");


        }
    </script>

<!-- del all task -->
    <script>
        function DelTc() {
            $("#PesanError_DelTc, #BtnReset_DelTc, #Loading_DelTc").hide();
            $("#ModalTitle_DelTc").html("Delete all Term & Cond");
            $('#Form_DelTc').modal({
                backdrop: 'static',
                keyboard: false
            });


            //defaulat
            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
            $("#IdDraftHd_FormDelTc").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormDelTc").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormDelTc").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormDelTc").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");


        }
    </script>