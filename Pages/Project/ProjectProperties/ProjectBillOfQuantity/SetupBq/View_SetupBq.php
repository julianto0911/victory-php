<?php
    //mengambil status
    $q4 = mysqli_query($koneksi,"SELECT
                                    StatusProjectBqHd
                                FROM
                                    tr_project_bq_hd
                                WHERE
                                    IdProjectBqHd = '".$IdProjectBqHd."' AND
                                    IdProject = '".$IdProject."' 
                                ");
    $data_q4 = mysqli_fetch_array($q4);
    $StatusProjectBqHd = $data_q4['StatusProjectBqHd'];

    //cek ada isi gak di detail setup
    $q6 = mysqli_query($koneksi,"SELECT
                                        IdSetupHd
                                    FROM
                                        tr_project_bq_setup_hd
                                    WHERE
                                        IdProjectBqHd = '".$IdProjectBqHd."'
                                    ");
        $ada_q6 = mysqli_num_rows($q6);
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
<form method="post" action="Pages\Project\ProjectProperties\ProjectBillOfQuantity\SetupBq\Save_PostApproveBq.php"  autocomplete="off">

    <!-- untuk post apprpve -->
    <input type="text" name="IdProjectBqHd_PA" value="<?php echo $IdProjectBqHd; ?>" hidden> 
    <input type="number" name="IdProject_PA" value="<?php echo $IdProject; ?>" hidden> 

    <!-- BUTTON -->
    <div class="row">
        <div class="col-sm-4">
            <div class="row">
                <div class="col-sm-4">
                    <a onclick="location.href='media?page=c101'" class="btn btn-block bg-gradient-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to List</a>
                </div>
                <div class="col-sm-4">
                    <?php
                        if($StatusProjectBqHd == 'a'){
                            if(in_array('34_y',$ValidasiInput)){
                                ?>
                                    <a data-toggle="modal" data-target="#FormSetup_AddHd" onclick="SetupAddHd();" class="btn btn-block bg-gradient-info btn-xs col-sm">Add Header Data</a>
                                <?php
                            }
                            else {
                                ?>
                                    <span class="btn btn-block bg-gradient-info btn-xs col-sm disabled">Add Header Data</span>
                                <?php
                            }
                        }
                        else {
                            ?>
                                <span class="btn btn-block bg-gradient-info btn-xs col-sm disabled">Add Header Data</span>
                            <?php
                        }
                    ?>
                </div>
                <div class="col-sm-4">
                    <?php
                        if($StatusProjectBqHd == 'a'){
                            if(in_array('34_y',$ValidasiInput)){
                                ?>
                                    <a data-toggle="modal" data-target="#FormSetup_HitungBobot" onclick="HitungBobot();" class="btn btn-block bg-gradient-warning btn-xs col-sm">Hitung Bobot</a>
                                <?php
                            }
                            else {
                                ?>
                                    <span class="btn btn-block bg-gradient-warning btn-xs col-sm disabled">Hitung Bobot</span>
                                <?php
                            }
                        }
                        else {
                            ?>
                                <span class="btn btn-block bg-gradient-warning btn-xs col-sm disabled">Hitung Bobot</span>
                            <?php
                        }
                    ?>
                </div>
            </div>
        </div>
        <div class="col-sm-8">
            <div class="row">
                <div class="col-sm-6">
                </div>

                <div class="col-sm-2">
                    <?php
                        if($StatusProjectBqHd == 'a' and $ada_q6 >0){
                            if(in_array('34_y',$ValidasiPost)){
                                ?>
                                    <input type="submit" name="BttnPostingBq" value="Posting" class='btn btn-block bg-fuchsia btn-xs col-sm' onclick="return confirm('Apakah Anda yakin akan Posting BQ ini ?');"/>
                                <?php
                            }
                            else{
                                ?>
                                    <span class="btn btn-block bg-fuchsia btn-xs col-sm disabled">Posting</span>
                                <?php
                            }
                        }
                        else{
                            ?>
                                <span class="btn btn-block bg-fuchsia btn-xs col-sm disabled">Posting</span>
                            <?php
                        }
                    ?>
                    
                </div>

                <div class="col-sm-2">
                    <?php
                        if($StatusProjectBqHd == 'b'){
                            if(in_array('34_y',$ValidasiApprove)){
                                ?>
                                    <input type="submit" name="BtnApproveBq" value="Approve" class='btn btn-block btn-success btn-xs col-sm' onclick="return confirm('Apakah Anda yakin akan Approve BQ ini ?');"/>
                                <?php
                            }
                            else{
                                ?>
                                    <span class="btn btn-block btn-success btn-xs col-sm disabled">Approve</span>
                                <?php
                            }
                        }
                        else{
                            ?>
                                <span class="btn btn-block btn-success btn-xs col-sm disabled">Approve</span>
                            <?php
                        }

                    ?>
                    
                </div>
              
                
                <div class="col-sm-2 text-right">
                    <a href="DocTemp/BoqTemplate.xls"><span class="btn bg-gradient-lime btn-xs col-sm"><i class="fa-solid fa-download"></i>Draft</span></a>
                </div>
            </div>
        </div>
    </div>

    <br>
    
    <div class="row">
        <!-- SUMARRY PEKERJAAN -->
            <div class="col-sm-4">
                <div class="card card-primary">
                    <div class="card-header">
                        SUMARRY PEKERJAAN
                    </div>
                    <div class="card-body">
                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <?php
                                $ActiveTab = 1;
                                $Gt_Bobot = 0;
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                IdSetupHd,
                                                                NmSetupHd
                                                            FROM
                                                                tr_project_bq_setup_hd
                                                            WHERE
                                                                IdProjectBqHd = '".$IdProjectBqHd."' 
                                                        ");

                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdSetupHd = $data_q1['IdSetupHd'];
                                    $NmSetupHd = $data_q1['NmSetupHd'];


                                    //mengambil total bobot per sumary
                                    $q7 = mysqli_query($koneksi,"SELECT
                                                                    SUM(BobotSetupDt) AS TotalBobotHd
                                                                FROM
                                                                    tr_project_bq_setup_dt
                                                                WHERE
                                                                    IdSetupHd = '".$IdSetupHd."'
                                                                ");
                                    $data_q7 = mysqli_fetch_array($q7);
                                    $TotalBobotHd = $data_q7['TotalBobotHd'];

                                    $Gt_Bobot = $Gt_Bobot+$TotalBobotHd;


                                    ?>
                                        <div class="row">
                                            <div class="col-sm">
                                                <?php
                                                    if($StatusProjectBqHd == 'a'){
                                                        if(in_array('34_y',$ValidasiInput)){
                                                            ?>
                                                                <a data-toggle="modal" data-target="#FormSetup_EditHd" onclick="EditHd(<?php echo $ActiveTab; ?>);" class="btn"><span class="text-warning"><i class="fa-solid fa-arrow-down"></i> Edit</span></a>
                                                                <a data-toggle="modal" data-target="#FormSetup_DelHd" onclick="DelHd(<?php echo $ActiveTab; ?>);" class="btn"><span class="text-danger"><i class="fa-solid fa-arrow-down"></i> Del</span></a>
                                                            <?php
                                                        }
                                                    }
                                                ?>

                                                <quote class="float-right text-lime"><i class="fa-solid fa-arrow-down"></i> <?php echo number_format(($TotalBobotHd*100),8,',','.'); ?> %</quote>
                                            </div>
                                            
                                        </div>

                                    <?php
                                   
                                        if($TabWindow == $IdSetupHd){
                                            ?>
                                                <a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home-<?php echo $ActiveTab; ?>" role="tab" aria-controls="v-pills-home" aria-selected="true"><b><?php echo $ActiveTab.'. &nbsp; '.strtoupper($NmSetupHd); ?></b></a>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <a class="nav-link" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home-<?php echo $ActiveTab; ?>" role="tab" aria-controls="v-pills-home" aria-selected="true"><b><?php echo $ActiveTab.'. &nbsp; '.strtoupper($NmSetupHd); ?></b></a>
                                                
                                            <?php
                                        }

                        
                                        $ActiveTab++;
                                }
                            ?>   
                            <br>
                            
                            <div class="alert alert-primary alert-dismissible text-center">
                                TOTAL BOBOT PADA BQ INI : <?php echo number_format(($Gt_Bobot*100),8,',','.'); ?> %
                            </div>                     
                        </div>
                        
                    </div>
                </div>
            </div>

                <!-- add Header Bq -->
                    <script>
                        function SetupAddHd(){
                            $("#PesanError_FormAddHd, #BtnReset_FormAddHd, #Loading_FormAddHd").hide();
                            $("#ModalTitle_FormAddHd").html("Add BQ Header Data");

                            var IdProject_View = $("#IdProject_View").val();
                            $("#IdProject_FormAddHd").val(IdProject_View).attr("readonly","readonly");
                            
                            var IdProjectBqHd_View = $("#IdProjectBqHd_View").val();
                            $("#IdProjectBqHd_FormAddHd").val(IdProjectBqHd_View).attr("readonly","readonly");

                        }
                    </script>

                    <!-- Hitung Bq -->
                    <script>
                        function HitungBobot(){
                            $("#PesanError_HitungBobot, #BtnReset_HitungBobot, #Loading_HitungBobot, #HitungDiv").hide();
                            $("#ModalTitle_HitungBobot").html("Submit Hitung Bobot");

                            var IdProject_View = $("#IdProject_View").val();
                            $("#IdProject_FormHitungBobot").val(IdProject_View).attr("readonly","readonly");
                            
                            var IdProjectBqHd_View = $("#IdProjectBqHd_View").val();
                            $("#IdProjectBqHd_FormHitungBobot").val(IdProjectBqHd_View).attr("readonly","readonly");

                        }
                    </script>

             

                



        <!-- DETAIL PEKERJAAN --> 
            <div class="col-sm-8">
                <div class="card card-warning">
                    <div class="card-header">
                        DETAIL PEKERJAAN
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="v-pills-tabContent">
                            <?php
                                $ActiveTabBawah = 1;
                                $q2 = mysqli_query($koneksi,"SELECT
                                                                IdSetupHd AS IdSetupHd_Bawah,
                                                                NmSetupHd AS NmSetupHd_Bawah
                                                            FROM
                                                                tr_project_bq_setup_hd
                                                            WHERE
                                                                IdProjectBqHd = '".$IdProjectBqHd."' 
                                                        ");

                                while($data_q2 = mysqli_fetch_array($q2)){
                                    $IdSetupHd_Bawah = $data_q2['IdSetupHd_Bawah'];
                                    $NmSetupHd_Bawah = $data_q2['NmSetupHd_Bawah'];

                                    if($TabWindow == $IdSetupHd_Bawah){
                                        ?>
                                            <div class="tab-pane fade show active" id="v-pills-home-<?php echo $ActiveTabBawah; ?>" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                        <?php
                                    }
                                    else{
                                        ?>
                                            <div class="tab-pane fade" id="v-pills-home-<?php echo $ActiveTabBawah; ?>" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                        <?php
                                    }

                                    ?>
                                        
                                            <?php
                                                include 'DetailSetupBq/index.php';
                                            ?>
                                        </div>
    
                                        <input type="number" id="IdSetupHd_View-<?php echo $ActiveTabBawah; ?>" value="<?php echo $IdSetupHd_Bawah; ?>" readonly hidden> 
                                        <input type="text" id="NmSetupHd_View-<?php echo $ActiveTabBawah; ?>" value="<?php echo $NmSetupHd_Bawah; ?>" readonly hidden>
                                      
                                    <?php

                                    $ActiveTabBawah++;
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>

                <!-- ADD Detail Bq -->
                    <script>
                        function AddSetupDt(ActiveTabBawah){
                            $("#PesanError_FormAddDt, #BtnReset_FormAddDt, #Loading_FormAddDt").hide();
                            $("#ModalTitle_FormAddDt").html("Add BQ Detail Data");

                            var IdProject_View = $("#IdProject_View").val();
                            $("#IdProject_FormAddDt").val(IdProject_View).attr("readonly","readonly");
                            
                            var IdProjectBqHd_View = $("#IdProjectBqHd_View").val();
                            $("#IdProjectBqHd_FormAddDt").val(IdProjectBqHd_View).attr("readonly","readonly");

                            var NmProject_View = $("#NmProject_View").val();
                            $("#NmProject_FormAddDt").val(NmProject_View).attr("readonly","readonly");

                            var IdSetupHd_View = $("#IdSetupHd_View-" + ActiveTabBawah).val(); //tabwindow
                            $("#IdSetupHd5_FormAddDt").val(IdSetupHd_View).attr("readonly","readonly");

                            var NmSetupHd_View = $("#NmSetupHd_View-" + ActiveTabBawah).val();
                            $("#NmSetupHd5_FormAddDt").val(NmSetupHd_View).attr("readonly","readonly");

                        }
                    </script>

                


                <!-- DEL Header Bq -->
                    <script>
                        function DelHd(ActiveTab){
                            $("#PesanError_FormDelHd, #BtnReset_FormDelHd, #Loading_FormDelHd").hide();
                            $("#ModalTitle_FormDelHd").html("Delete BQ Header Data");

                            var IdProject_View = $("#IdProject_View").val();
                            $("#IdProject_FormDelHd").val(IdProject_View).attr("readonly","readonly");
                            
                            var IdProjectBqHd_View = $("#IdProjectBqHd_View").val();
                            $("#IdProjectBqHd_FormDelHd").val(IdProjectBqHd_View).attr("readonly","readonly");

                            var IdSetupHd_View = $("#IdSetupHd_View-" + ActiveTab).val(); //tabwindow
                            $("#IdSetupHd_FormDelHd").val(IdSetupHd_View).attr("readonly","readonly");

                            var NmSetupHd_View = $("#NmSetupHd_View-" + ActiveTab).val();
                            $("#NmSetupHd_FormDelHd").val(NmSetupHd_View).attr("readonly","readonly");

                        }
                    </script>

                <!-- EDIT Header Bq -->
                    <script>
                        function EditHd(ActiveTab){
                            $("#PesanError_FormEditHd, #BtnReset_FormEditHd, #Loading_FormEditHd").hide();
                            $("#ModalTitle_FormEditHd").html("Edit BQ Header Data");

                            var IdProject_View = $("#IdProject_View").val();
                            $("#IdProject_FormEditHd").val(IdProject_View).attr("readonly","readonly");
                            
                            var IdProjectBqHd_View = $("#IdProjectBqHd_View").val();
                            $("#IdProjectBqHd_FormEditHd").val(IdProjectBqHd_View).attr("readonly","readonly");

                            var IdSetupHd_View = $("#IdSetupHd_View-" + ActiveTab).val(); //tabwindow
                            $("#IdSetupHd_FormEditHd").val(IdSetupHd_View).attr("readonly","readonly");

                            var NmSetupHd_View = $("#NmSetupHd_View-" + ActiveTab).val();
                            $("#NmSetupHd_FormEditHd").val(NmSetupHd_View);

                        }
                    </script>

                <!-- Import dt -->
                    <script>
                        function ImportDt(ActiveTabBawah) {
                            $("#PesanError_ImportDt, #BtnReset_ImportDt, #Loading_ImportDt").hide();
                            $("#ModalTitle_ImportDt").html("Import data detail pekerjaan");

                            var IdProject_View = $("#IdProject_View").val();
                            $("#IdProject_FormImportDt").val(IdProject_View).attr("readonly","readonly");
                                            
                            var IdProjectBqHd_View = $("#IdProjectBqHd_View").val();
                            $("#IdProjectBqHd_FormImportDt").val(IdProjectBqHd_View).attr("readonly","readonly");

                            var NmProject_View = $("#NmProject_View").val();
                            $("#NmProject_FormImportDt").val(NmProject_View).attr("readonly","readonly");

                            var IdSetupHd_View = $("#IdSetupHd_View-" + ActiveTabBawah).val(); //tabwindow
                            $("#IdSetupHd_FormImportDt").val(IdSetupHd_View).attr("readonly","readonly");

                            var NmSetupHd_View = $("#NmSetupHd_View-" + ActiveTabBawah).val();
                            $("#NmSetupHd_FormImportDt").val(NmSetupHd_View).attr("readonly","readonly");

                        }
                    </script>

            

          

                

                
    </div>



    




</form>
</body>







</html>