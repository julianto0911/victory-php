<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
    <style>
.nav-link.active {
  background-color:aquamarine;
}
</style>

</head>

<body>
    <?php
        //membuka Tab 
        

        if($TabWindow){
        }
        else {
            $TabWindow = $_GET['TabWindow'];
        }
        //echo 'TabWindow = '.$TabWindow.'<br>';
        //echo 'IdTrRapHd = '.$IdTrRapHd;

        //mengambil project
        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project.IdProject,
                                        tr_project_rap_hd.StatusTrRapHd AS StatusTrRapHd_Index
                                    FROM
                                        tr_project_rap_hd,
                                        tr_project
                                    WHERE
                                        tr_project_rap_hd.IdProject = tr_project.IdProject AND
                                        tr_project_rap_hd.IdTrRapHd = '".$IdTrRapHd ."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
            $NmProject = $data_q1['NmProject'];
            $AlmtProject = $data_q1['AlmtProject'];
            $IdProject  = $data_q1['IdProject'];
            $StatusTrRapHd_Index  = $data_q1['StatusTrRapHd_Index'];
    ?>
    <div class="row">

        <!-- HEADER -->
        <div class="col-md-3">
            <div class="card card-primary card-outline">
                <div class="card-body box-profile">

                    <h3 class="profile-username text-center"><?php echo $NmProject; ?></h3>
                    <p class="text-muted text-center"><?php echo $AlmtProject; ?></p>

                        <div class="row">
                            <div class="col-sm">
                                <?php
                                    if($StatusTrRapHd_Index == 'a'){
                                        ?>
                                            <a data-toggle="modal" data-target="#Form_RapSelesaiInput" onclick="RapSelesaiInput();" class="btn btn-warning btn-block">Request Posting</a>
                                        <?php
                                    }
                                    else {
                                        ?>
                                            <button type="button" class="btn btn-warning btn-block disabled">Request Posting</button>
                                        <?php
                                    }
                                ?>
                                
                            </div>
                            <div class="col-sm">
                                <!-- <button type="button" class="btn btn-primary btn-block" id="Btn_AddRapDetail" data-toggle="modal" data-target="#Form_AddRapDetail">Add New Data</button> -->
                                <?php
                                    if($StatusTrRapHd_Index == 'a'){
                                        ?>
                                             <button type="button" class="btn btn-primary btn-block" id="Btn_AddRapDetail" data-toggle="modal" data-target="#Form_AddRapDetail">Add New Data</button>
                                        
                                        <?php
                                    }
                                    else {
                                        ?>
                                            <button type="button" class="btn btn-primary btn-block disabled">Add New Data</button>
                                        <?php
                                    }
                                ?>
                            </div>
                        </div>
                                        
                        <br>

                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b>1. Preliminaries</b>
                                <quote class="float-right">
                                    <?php
                                        $q100 = mysqli_query($koneksi,"SELECT
                                                                            SUM(tr_project_rap_dt.SubtotalRapDetail) AS SubtotalRapDetail_1
                                                                        FROM
                                                                            tr_project_rap_dt,
                                                                            ms_coa_project_dt
                                                                        WHERE
                                                                            tr_project_rap_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                            tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                            ms_coa_project_dt.KdMsCoaProjectHd = '1'
                                                                    ");
                                        $data_q100 = mysqli_fetch_array($q100);
                                        $SubtotalRapDetail_1 = $data_q100['SubtotalRapDetail_1'];

                                        echo number_format($SubtotalRapDetail_1,0,',','.');
                                    ?>
                                </quote>
                            </li>
                            <li class="list-group-item">
                                <b>2. Materials</b> 
                                <quote class="float-right">
                                    <?php
                                        $q200 = mysqli_query($koneksi,"SELECT
                                                                            SUM(tr_project_rap_dt.SubtotalRapDetail) AS SubtotalRapDetail_2
                                                                        FROM
                                                                            tr_project_rap_dt,
                                                                            ms_coa_project_dt
                                                                        WHERE
                                                                            tr_project_rap_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                            tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                            ms_coa_project_dt.KdMsCoaProjectHd = '2'
                                                                    ");
                                        $data_q200 = mysqli_fetch_array($q200);
                                        $SubtotalRapDetail_2 = $data_q200['SubtotalRapDetail_2'];

                                        echo number_format($SubtotalRapDetail_2,0,',','.');
                                    ?>
                                </quote>
                            </li>
                            <li class="list-group-item">
                                <b>3. Subcontractor</b> 
                                <quote class="float-right">
                                    <?php
                                        $q300 = mysqli_query($koneksi,"SELECT
                                                                            SUM(tr_project_rap_dt.SubtotalRapDetail) AS SubtotalRapDetail_3
                                                                        FROM
                                                                            tr_project_rap_dt,
                                                                            ms_coa_project_dt
                                                                        WHERE
                                                                            tr_project_rap_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                            tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                            ms_coa_project_dt.KdMsCoaProjectHd = '3'
                                                                    ");
                                        $data_q300 = mysqli_fetch_array($q300);
                                        $SubtotalRapDetail_3 = $data_q300['SubtotalRapDetail_3'];

                                        echo number_format($SubtotalRapDetail_3,0,',','.');
                                    ?>
                                </quote>
                            </li>
                            <li class="list-group-item">
                                <b>4. Mandor Borong</b>
                                <quote class="float-right">
                                    <?php
                                        $q400 = mysqli_query($koneksi,"SELECT
                                                                            SUM(tr_project_rap_dt.SubtotalRapDetail) AS SubtotalRapDetail_4
                                                                        FROM
                                                                            tr_project_rap_dt,
                                                                            ms_coa_project_dt
                                                                        WHERE
                                                                            tr_project_rap_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                            tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                            ms_coa_project_dt.KdMsCoaProjectHd = '4'
                                                                    ");
                                        $data_q400 = mysqli_fetch_array($q400);
                                        $SubtotalRapDetail_4 = $data_q400['SubtotalRapDetail_4'];

                                        echo number_format($SubtotalRapDetail_4,0,',','.');
                                    ?>
                                </quote>
                            </li>
                            <li class="list-group-item">
                                <b>5. Alat</b> 
                                <quote class="float-right">
                                    <?php
                                        $q500 = mysqli_query($koneksi,"SELECT
                                                                            SUM(tr_project_rap_dt.SubtotalRapDetail) AS SubtotalRapDetail_5
                                                                        FROM
                                                                            tr_project_rap_dt,
                                                                            ms_coa_project_dt
                                                                        WHERE
                                                                            tr_project_rap_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                            tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                            ms_coa_project_dt.KdMsCoaProjectHd = '5'
                                                                    ");
                                        $data_q500 = mysqli_fetch_array($q500);
                                        $SubtotalRapDetail_5 = $data_q500['SubtotalRapDetail_5'];

                                        echo number_format($SubtotalRapDetail_5,0,',','.');
                                    ?>
                                </quote>
                            </li>
                            <li class="list-group-item">
                                <b>6.Staff Project</b> 
                                <quote class="float-right">
                                    <?php
                                        $q600 = mysqli_query($koneksi,"SELECT
                                                                            SUM(tr_project_rap_dt.SubtotalRapDetail) AS SubtotalRapDetail_6
                                                                        FROM
                                                                            tr_project_rap_dt,
                                                                            ms_coa_project_dt
                                                                        WHERE
                                                                            tr_project_rap_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                            tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                            ms_coa_project_dt.KdMsCoaProjectHd = '6'
                                                                    ");
                                        $data_q600 = mysqli_fetch_array($q600);
                                        $SubtotalRapDetail_6 = $data_q600['SubtotalRapDetail_6'];

                                        echo number_format($SubtotalRapDetail_6,0,',','.');
                                    ?>
                                </quote>
                            </li>
                            <br>
                            <div class="" style="margin-top: 0.5rem;">
                                <b>TOTAL</b> 
                                <quote class="float-right">
                                    <?php
                                        $GrandTotal = $SubtotalRapDetail_1+$SubtotalRapDetail_2+$SubtotalRapDetail_3+$SubtotalRapDetail_4+$SubtotalRapDetail_5+$SubtotalRapDetail_6;
                                        echo '<h5>'.number_format($GrandTotal,0,',','.').'</h5>';
                                    ?>

                                </quote>
                            </div>
                        </ul>

                        <button type="button" class="btn btn-secondary btn-block btn-xs" onclick="window.location.href='media?page=c110'"><i class="fa-solid fa-backward"></i> &nbsp;  &nbsp;  Back to RAP List</button>
                </div>
            </div>
        </div>

        <!-- DETAIL -->
        <div class='col-md-9'>
            <div class="card card-primary card-tabs">
                <div class="card-header p-0 pt-1">
                    <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                        <?php
                            if($TabWindow == 1){
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#TabPrelim" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">1.PRELIMINARIES</a>
                                    </li>
                                <?php
                            }
                            else {
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#TabPrelim" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">1. PRELIMINARIES</a>
                                    </li>
                                <?php
                            }

                            if($TabWindow == 2){
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#TabMaterials" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">2. MATERIALS</a>
                                    </li>
                                <?php
                            }
                            else{
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#TabMaterials" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">2. MATERIALS</a>
                                    </li>
                                <?php
                            }

                            if($TabWindow == 3){
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-one-messages-tab" data-toggle="pill" href="#TabSubcon" role="tab" aria-controls="custom-tabs-one-messages" aria-selected="false">3. SUBCONTRACTOR</a>
                                    </li>
                                <?php
                            }
                            else {
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-one-messages-tab" data-toggle="pill" href="#TabSubcon" role="tab" aria-controls="custom-tabs-one-messages" aria-selected="false">3. SUBCONTRACTOR</a>
                                    </li>
                                <?php
                            }

                            if($TabWindow == 4){
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#TabUpah" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">4. MANDOR BORONG</a>
                                    </li>
                                <?php
                            }
                            else {
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#TabUpah" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">4. MANDOR BORONG</a>
                                    </li>
                                <?php
                            }

                            if($TabWindow == 5){
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#TabAlat" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">5. ALAT</a>
                                    </li>
                                <?php
                            }
                            else {
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#TabAlat" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">5. ALAT</a>
                                    </li>
                                <?php
                            }

                            if($TabWindow == 6){
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#TabStaf" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">6. STAF PROJECT</a>
                                    </li>
                                <?php
                            }
                            else {
                                ?>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#TabStaf" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">6. STAF PROJECT</a>
                                    </li>
                                <?php
                            }
                        ?>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="custom-tabs-one-tabContent">
                        <?php

                            //DEFAULT TAB
                                if($TabWindow ==''){
                                    ?>
                                        <div class="tab-pane fade show active" id="" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                            Silahkan pilih account header untuk membuka detail.
                                        </div>
                                    <?php
                                }
                                if($TabWindow =='0'){
                                    ?>
                                        <div class="tab-pane fade show active" id="" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                sssssssssssssssssss
                                        </div>
                                    <?php
                                }


                            //TAB PRELIM
                                if($TabWindow == 1){
                                    ?>
                                        <div class="tab-pane fade show active" id="TabPrelim" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                } 
                                else {
                                    ?>
                                        <div class="tab-pane fade" id="TabPrelim" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                }  

                                    // DETAIL ISI PRELIM
                                    include 'View_RapDetail_1.php';
                                
                                    ?>  
                                    
                                    </div>
                                <?php

                            //TAB MATERIALS
                                if($TabWindow == 2){
                                    ?>
                                        <div class="tab-pane fade show active" id="TabMaterials" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                } 
                                else {
                                    ?>
                                        <div class="tab-pane fade" id="TabMaterials" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                }  
                                    // DETAIL ISI Material
                                    include 'View_RapDetail_2.php';
                                ?>     
                                    </div>
                                <?php

                            //TAB SUBKON
                                if($TabWindow == 3){
                                    ?>
                                        <div class="tab-pane fade show active" id="TabSubcon" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                } 
                                else {
                                    ?>
                                        <div class="tab-pane fade" id="TabSubcon" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                }  
                                    // DETAIL ISI Subkon
                                    include 'View_RapDetail_3.php';
                                ?>     
                                    </div>
                                <?php

                            //TAB UPAH
                                if($TabWindow == 4){
                                    ?>
                                        <div class="tab-pane fade show active" id="TabUpah" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                } 
                                else {
                                    ?>
                                        <div class="tab-pane fade" id="TabUpah" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                }  
                                    // DETAIL ISI UPAH
                                    include 'View_RapDetail_4.php';
                                ?>     
                                    </div>
                                <?php

                            //TAB ALAT
                                if($TabWindow == 5){
                                    ?>
                                        <div class="tab-pane fade show active" id="TabAlat" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                } 
                                else {
                                    ?>
                                        <div class="tab-pane fade" id="TabAlat" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                }  
                                    // DETAIL ISI alat
                                    include 'View_RapDetail_5.php';
                                ?>     
                                    </div>

                                    <?php

                            //TAB STAFF PROJECT
                                if($TabWindow == 6){
                                    ?>
                                        <div class="tab-pane fade show active" id="TabStaf" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                } 
                                else {
                                    ?>
                                        <div class="tab-pane fade" id="TabStaf" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                }  
                                    include 'View_RapDetail_6.php';
                                ?>     
                                </div>
                                
                         
                    </div>
                </div>
            </div>
        </div>
      
        <input type='text' id='IdTrRapHd_IndexView2' value="<?php echo $IdTrRapHd; ?>" readonly hidden>
        <input type='text' id='NmProject_IndexView2' value="<?php echo $NmProject; ?>" readonly hidden>
        <input type='text' id='AlmtProject_IndexView2' value="<?php echo $AlmtProject; ?>" readonly hidden>
        <input type='text' id='IdProject_IndexView2' value="<?php echo $IdProject; ?>" readonly hidden>
    </div>
</body>
</html>

<!-- tinggi header modal -->
    <style>
        .card-header {
            padding: 0.3rem;
        }
        .card-title {
            margin-left: 10px;
        }
        .modal-footer {
            height: 50px;
        }
    </style>


<!-- delete detail rap -->
    <script>
        function DeleteRapDet(gabno) {
            $("#PesanError_DeleteRapDet, #BtnReset_DeleteRapDet, #Loading_DeleteRapDet").hide();
            $("#ModalTitle_DeleteRapDet").html("Delete Detail RAP");

            var IdTrRapDtView = $("#IdTrRapDtView-" + gabno).val();
            $("#IdTrRapDtForm").val(IdTrRapDtView).attr("readonly","readonly");

            var KdMsCoaProjectDt_gabung_View = $("#KdMsCoaProjectDt_gabung_View-" + gabno).val();
            $("#KdMsCoaProjectDt_gabung_Form").val(KdMsCoaProjectDt_gabung_View).attr("readonly","readonly");

            var NmRapDetailView = $("#NmRapDetailView-" + gabno).val();
            $("#NmRapDetailForm").val(NmRapDetailView).attr("readonly","readonly");

            var IdMsItemSatView = $("#IdMsItemSatView-" + gabno).val();
            $("#IdMsItemSatForm").val(IdMsItemSatView).attr("readonly","readonly");

            var VolRapDetailView = $("#VolRapDetailView-" + gabno).val();
            $("#VolRapDetailForm").val(VolRapDetailView).attr("readonly","readonly");

            var HargaSatuanRapDetailView = $("#HargaSatuanRapDetailView-" + gabno).val();
            $("#HargaSatuanRapDetailForm").val(HargaSatuanRapDetailView).attr("readonly","readonly");

            var SubtotalRapDetailView = $("#SubtotalRapDetailView-" + gabno).val();
            $("#SubtotalRapDetailForm").val(SubtotalRapDetailView).attr("readonly","readonly");

            var KdMsCoaProjectDtView = $("#KdMsCoaProjectDtView-" + gabno).val();
            $("#KdMsCoaProjectDtForm").val(KdMsCoaProjectDtView).attr("readonly","readonly");

            var IdTrRapHd_IndexView2 = $("#IdTrRapHd_IndexView2").val();
            $("#IdTrRapHd_IndexForm").val(IdTrRapHd_IndexView2).attr("readonly","readonly");

        }
    </script>


<!-- Info detail rap -->
    <script>
        function InfoRapDet(gabno) {
            $("#PesanError_InfoRapDet, #BtnReset_InfoRapDet, #Loading_InfoRapDet").hide();
            $("#ModalTitle_InfoRapDet").html("Information");

            var IdTrRapDtView = $("#IdTrRapDtView-" + gabno).val();
            $("#IdTrRapDtForm_Info").val(IdTrRapDtView).attr("readonly","readonly");

            var KdMsCoaProjectDt_gabung_View = $("#KdMsCoaProjectDt_gabung_View-" + gabno).val();
            $("#KdMsCoaProjectDt_gabung_Form_Info").val(KdMsCoaProjectDt_gabung_View).attr("readonly","readonly");

            var NmRapDetailView = $("#NmRapDetailView-" + gabno).val();
            $("#NmRapDetailForm_Info").val(NmRapDetailView).attr("readonly","readonly");

            var KetRapDetailView = $("#KetRapDetailView-" + gabno).val();
            $("#KetRapDetailForm_Info").val(KetRapDetailView).attr("readonly","readonly");

            var StatusRapDetailKataView = $("#StatusRapDetailKataView-" + gabno).val();
            $("#StatusRapDetailKataForm_Info").val(StatusRapDetailKataView).attr("readonly","readonly");

            var LastUpdateByView = $("#LastUpdateByView-" + gabno).val();
            $("#LastUpdateByForm_Info").val(LastUpdateByView).attr("readonly","readonly");

            var LastUpdateDateView = $("#LastUpdateDateView-" + gabno).val();
            $("#LastUpdateDateForm_Info").val(LastUpdateDateView).attr("readonly","readonly");


        }
    </script>

<!-- Button selesai input rap -->
    <script>
        function RapSelesaiInput() {
            $("#PesanError_RapSelesaiInput, #BtnReset_RapSelesaiInput, #Loading_RapSelesaiInput").hide();
            $("#ModalTitle_RapSelesaiInput").html("Selesaikan Input RAP");


            var IdTrRapHd_IndexView2 = $("#IdTrRapHd_IndexView2").val();
            $("#IdTrRapHd_selesai_form").val(IdTrRapHd_IndexView2).attr("readonly","readonly");

            var NmProject_IndexView2 = $("#NmProject_IndexView2").val();
            $("#NmProject_selesai_form").val(NmProject_IndexView2).attr("readonly","readonly");

            var AlmtProject_IndexView2 = $("#AlmtProject_IndexView2").val();
            $("#AlmtProject_selesai_form").val(AlmtProject_IndexView2).attr("readonly","readonly");

            var IdProject_IndexView2 = $("#IdProject_IndexView2").val();
            $("#IdProject_Posting_Form").val(IdProject_IndexView2).attr("readonly","readonly");


        }
    </script>



