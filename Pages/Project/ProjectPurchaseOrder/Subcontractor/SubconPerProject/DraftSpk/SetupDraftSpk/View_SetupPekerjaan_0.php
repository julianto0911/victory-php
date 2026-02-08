<?php
//include('Function/DatePendek.php');
$q2 = mysqli_query($koneksi, "SELECT
                                    StatusSubkonHd,
                                    TglSpkSubkonHd,
                                    NmPekerjaanSubkonHd,
                                    TglMulaiSubkonHd,
                                    TglSelesaiSubkonHd,
                                    KetSubkonHd,
                                    IdSupplier AS IdSupplierIndex
                                FROM
                                    tr_spk_subkon_hd
                                WHERE
                                    IdSpkSubkonHd  = '" . $IdDraftHd . "' and
                                    IdProject = '" . $IdProjectDefault . "' and
                                    KdMsCoaProjectHd = 3 
                                ");
$data_q2 = mysqli_fetch_array($q2);

$StatusSubkonHd = $data_q2['StatusSubkonHd'];
$TglSpkSubkonHd  = $data_q2['TglSpkSubkonHd'];
$NmPekerjaanSubkonHd  = $data_q2['NmPekerjaanSubkonHd'];
$TglMulaiSubkonHd = $data_q2['TglMulaiSubkonHd'];
$TglSelesaiSubkonHd = $data_q2['TglSelesaiSubkonHd'];
$KetSubkonHd = $data_q2['KetSubkonHd'];
$IdSupplierIndex = $data_q2['IdSupplierIndex'];

//echo 'IdTaskHd = '.$IdTaskHd.'<br>';


?>

<br>

<!-- Steps  -->
<section class="signup-step-container">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-md-12">
                <div class="wizard">
                    <div class="wizard-inner">
                        <div class="connecting-line"></div>
                            <ul class="nav nav-tabs" role="tablist">
                           
                                <?php
                                    //-- Step 1 -->
                                        if($StatusSubkonHd == 'n' or $StatusSubkonHd == 'p'  or $StatusSubkonHd == 'r' or $StatusSubkonHd == 's'  or $StatusSubkonHd == 't' or $StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c' or $StatusSubkonHd == 'z'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step1" data-toggle="tab" aria-controls="step1" role="tab" aria-expanded="true"><span class="round-tab bg-danger"> 1 </span> <i>Submit Draft</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step1" data-toggle="tab" aria-controls="step1" role="tab" aria-expanded="true"><span class="round-tab">1 </span> <i>Submit Draft</i></a>
                                                </li>
                                            <?php
                                        }

                                    //-- Step 2 -->
                                        if($StatusSubkonHd == 'p' or $StatusSubkonHd == 'r' or $StatusSubkonHd == 's'  or $StatusSubkonHd == 't' or $StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'  or $StatusSubkonHd == 'z'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step2" data-toggle="tab" aria-controls="step2" role="tab"><span class="round-tab">2</span> <i>Req Hitung Vol Lap</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step2" data-toggle="tab" aria-controls="step2" role="tab"><span class="round-tab">2</span> <i>Req Hitung Vol Lap</i></a>
                                                </li>
                                            <?php
                                        }

                                    //-- Step 3 -->
                                        if($StatusSubkonHd == 'r' or $StatusSubkonHd == 's'  or $StatusSubkonHd == 't' or $StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w'or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'  or $StatusSubkonHd == 'z'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step3" data-toggle="tab" aria-controls="step3" role="tab"><span class="round-tab">3</span> <i>Vol Confirm</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step3" data-toggle="tab" aria-controls="step3" role="tab"><span class="round-tab">3</span> <i>Vol Confirm</i></a>
                                                </li>
                                            <?php
                                        }

                                    //-- Step 4 -->
                                        if($StatusSubkonHd == 's'  or $StatusSubkonHd == 't'  or $StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'z'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step4" data-toggle="tab" aria-controls="step4" role="tab"><span class="round-tab">4</span> <i>PM Approval</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step4" data-toggle="tab" aria-controls="step4" role="tab"><span class="round-tab">4</span> <i>PM Approval</i></a>
                                                </li>
                                            <?php
                                        }

                                    //-- Step 5 -->
                                        if($StatusSubkonHd == 's' or $StatusSubkonHd == 't'  or $StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'  or $StatusSubkonHd == 'z'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step5" data-toggle="tab" aria-controls="step5" role="tab"><span class="round-tab bg-danger">5</span> <i>Price Comp</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step5" data-toggle="tab" aria-controls="step5" role="tab"><span class="round-tab">5</span> <i>Price Comp</i></a>
                                                </li>
                                            <?php
                                        }

                                    //-- Step 6 -->
                                        if($StatusSubkonHd == 't' or $StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'  or $StatusSubkonHd == 'z'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step6" data-toggle="tab" aria-controls="step6" role="tab"><span class="round-tab">6</span> <i>Req Vendor</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step6" data-toggle="tab" aria-controls="step6" role="tab"><span class="round-tab">6</span> <i>Req Vendor</i></a>
                                                </li>
                                            <?php
                                        }

                                    //-- Step 7 -->
                                        if($StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'  or $StatusSubkonHd == 'z'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step7" data-toggle="tab" aria-controls="step7" role="tab"><span class="round-tab">7</span> <i>Vendor Approved</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step7" data-toggle="tab" aria-controls="step7" role="tab"><span class="round-tab">7</span> <i>Vendor Approved</i></a>
                                                </li>
                                            <?php
                                        }

                                    //-- Step 8 -->   
                                        if($StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'  or $StatusSubkonHd == 'z'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step8" data-toggle="tab" aria-controls="step8" role="tab"><span class="round-tab">8</span> <i>Tax Review</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                <a href="#step8" data-toggle="tab" aria-controls="step8" role="tab"><span class="round-tab">8</span> <i>Tax Review</i></a>
                                                </li>
                                            <?php
                                        }

                                    //-- Step 9 -->   
                                        if($StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c' or $StatusSubkonHd == 'z'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step9" data-toggle="tab" aria-controls="step9" role="tab"><span class="round-tab">9</span> <i>Legal Review</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step9" data-toggle="tab" aria-controls="step9" role="tab"><span class="round-tab">9</span> <i>Legal Review</i></a>
                                                </li>
                                            <?php
                                        }
                                    //-- Step 10 -->   
                                        if($StatusSubkonHd == 'b' or $StatusSubkonHd == 'c' or $StatusSubkonHd == 'z'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step10" data-toggle="tab" aria-controls="step10" role="tab"><span class="round-tab">10</span> <i>Final SPK</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step10" data-toggle="tab" aria-controls="step10" role="tab"><span class="round-tab">10</span> <i>Final SPK</i></a>
                                                </li>
                                            <?php
                                        }










                                ?>

                        </ul>
                    </div>


                </div>
            </div>
        </div>
    </div>
</section>

<?php
    if($StatusSubkonHd == 'b'){
        ?>
            <br>
            <div class="row">
                <div class="col-sm text-center">
                <div class="error-content text-center">
                        <br><br>
                        <h3><i class="fas fa-flag text-success fa-bounce"></i> Congratulations, All task has been completed </h3>            
                    </div> 
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-sm text-center">
                    <a href="media?page=s101&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2=2'); ?>" class="btn btn-info btn-lg">GO TO LIST</a>
                </div>
            </div>
            <br>
        <?php
    }
?>



<!-- submit form-->
<form method="post" action="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/Save_SubmitSetupDraft.php" autocomplete="off">
    <!-- button -->
    <div class="row">
        <div class="col-3">
            <div class="row">
                <div class="col-sm">
                    <?php 
                        if($IdTaskHd == 0){
                            if($StatusSubkonHd != 'b'){
                                ?>
                                    <a onclick="location.href='media?page=s101&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=1'); ?>'" class="btn btn-secondary btn-xs col-12"><i class="fa-solid fa-backward"></i> Back to List</a>
                                <?php
                            }
                        }
                        else {
                            ?>
                                <a onclick="location.href='media?page=f001&<?php echo ('detail_1='.$IdTaskHd.'&detail_2=Subcontractor&detail_3='.$IdDraftHd); ?>&BackFromTask=y'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Task List</a>
                            <?php
                        }
                    ?>
                </div>
                <div class="col-sm">
                    <!-- SUBMIT UNSUBMIT -->
                    <?php 
                        if(in_array('87_y',$ValidasiInput)){
                            if($StatusSubkonHd == 'm'){
                                ?>
                                    <input type="submit" name="BtnSubmitDraft" value="Submit Draft" class='btn btn-info btn-xs col-sm' onclick="return confirm('Apakah anda yakin akan submit draft ini ?');" />
                                <?php
                            }
                            else if($StatusSubkonHd == 'n'){
                                ?>
                                    <input type="submit" name="BtnUnsubmitDraft" value="Reopen Draft" class='btn btn-outline-info btn-xs col-sm' onclick="return confirm('Apakah anda yakin akan membuka kembali draft ini ?');" />
                                <?php
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
        <div class="col-sm">
            <?php
                if(in_array('87_y',$ValidasiInput)){
                    if($StatusSubkonHd == 'm'){
                        ?>
                            <a data-toggle="modal" data-target="#Form_AddIsiDraft" onclick="AddIsiDraft();" class="btn btn-warning btn-xs col-2">Tambah Pekerjaan</a>
                        <?php
                    }
                
                    if($StatusSubkonHd == 'n'){
                        ?>
                            <input type="submit" name="BtnReqVolDraft" value="Req Hitung Project" class='btn btn-info btn-xs col-2' onclick="return confirm('Apakah anda yakin akan mengirim request untuk hitung volume ke lapangan ?');" />
                        <?php
                    }
                }
                if(in_array('87_y',$ValidasiPost)){
                    if($StatusSubkonHd == 'p'){
                        ?>
                            <a data-toggle="modal" data-target="#Form_ConfVol" onclick="ConfVol();" class="btn btn-primary btn-xs col-2 btn-beat"><i class="fa-solid fa-beat small text-warning">Respond</i></a>
                        <?php
                    }
                }
                if(in_array('87_y',$ValidasiApprove)){
                    if($StatusSubkonHd == 'r'){
                        ?>
                            <a data-toggle="modal" data-target="#Form_PmVol" onclick="PmVol();" class="btn btn-primary btn-xs col-2 btn-beat"><i class="fa-solid fa-beat small text-warning">Respond</i></a>
                        <?php
                    }
                }
                if(in_array('87_y',$ValidasiInput)){
                    if($StatusSubkonHd == 's'){
                        ?>
                            <a data-toggle="modal" data-target="#Form_ReqVendor" onclick="ReqVendor();" class="btn btn-primary btn-xs col-2 btn-beat"><i class="fa-solid fa-beat small text-warning">Respond</i></a>
                        <?php
                    }
                }
                if(in_array('89_y',$ValidasiInput)){
                    if($StatusSubkonHd == 't'){
                        ?>
                            <a data-toggle="modal" data-target="#Form_PilihVendor" onclick="PilihVendor();" class="btn btn-primary btn-xs col-2 btn-beat"><i class="fa-solid fa-beat small text-warning">Respond</i></a>
                        <?php
                    }
                }
                if(in_array('90_y',$ValidasiInput)){
                    if($StatusSubkonHd == 'u'){
                        ?>
                            <a data-toggle="modal" data-target="#Form_ResponTaxReview" onclick="TaxReview();" class="btn btn-primary btn-xs col-2 btn-beat"><i class="fa-solid fa-beat small text-warning">Respond</i></a>
                        <?php
                    }
                }
                if(in_array('90_y',$ValidasiPost)){
                    if($StatusSubkonHd == 'v'){
                        ?>
                            <a data-toggle="modal" data-target="#Form_ResponLegalReview" onclick="LegalReview();" class="btn btn-primary btn-xs col-2 btn-beat"><i class="fa-solid fa-beat small text-warning">Respond</i></a>
                        <?php
                    }
                }
                if(in_array('89_y',$ValidasiInput)){
                    if($StatusSubkonHd == 'w'){
                        ?>
                            <a data-toggle="modal" data-target="#Form_ResponFinalSpk" onclick="FinalSpk();" class="btn btn-primary btn-xs col-2 btn-beat"><i class="fa-solid fa-beat small text-warning">Respond</i></a>
                        <?php
                    }
                }
            ?>
        </div>
    </div>

    <br>

    <!-- LEGAL REVIEW -->
    <?php
        if($StatusSubkonHd == 'v' or $StatusSubkonHd == 'w'  or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'  or $StatusSubkonHd == 'z'){
            ?>
                <div class="row">
                    <div class="col-sm">
                        <div id="viewLegal"><?php include "LegalReview/index.php"; ?></div>
                    </div>
                </div>
            <?php
        }
    ?>

    <!-- TAX REVIEW -->
    <?php
        if($StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'  or $StatusSubkonHd == 'z'){
            ?>
                <div class="row">
                    <div class="col-sm">
                        <div id="viewTax"><?php include "TaxReview/index.php"; ?></div>
                    </div>
                </div>
            <?php
        }
    ?>

    <!-- KOMPARASI HARGA -->
    <?php 
        if($StatusSubkonHd == 's' OR $StatusSubkonHd == 't' OR $StatusSubkonHd == 'u'  or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'  or $StatusSubkonHd == 'z'){
            ?>
                <div class="row">
                    <div class="col-sm">
                        <div id="viewKomparasi"><?php include "KomparasiHarga/index.php"; ?></div>
                    </div>
                </div>
            <?php
        }
    ?>

    <div class="row">

    <!-- HEADER -->
        <div class="col-sm-3">
            <?php  include "View_SetupHeader.php"; ?>

            <div id="viewDocument">
                <?php include "Dokumentasi/index.php"; ?>
            </div>

            <?php include "Task/index.php"; ?>
        </div>

        <!-- DETAIL Pekerjaan-->
        <div class="col-sm">
            <div id="ViewDetail">
                <?php  include "View_SetupPekerjaan.php";  ?>

            </div>
                <?php                    
                    if($StatusSubkonHd == 's' or $StatusSubkonHd == 't' or $StatusSubkonHd == 'u' or $StatusSubkonHd == 'v'  or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c' or $StatusSubkonHd == 'z'){
                        ?>
                            <div id="viewTc"><?php include "TermAndCond/index.php"; ?></div> 
                        <?php
                    }
                          
                ?>
        </div>
    </div>


    <!-- default -->
    <input type='number' id='IdProjectDefault_SetupDraftView' name='IdProjectDefault_SetupDraftView' value="<?php echo $IdProjectDefault; ?>" readonly hidden>
    <input type='text' id='IdDraftHd_SetupDraftView' name='IdDraftHd_SetupDraftView' value="<?php echo $IdDraftHd; ?>" readonly hidden>
    <input type='text' id='IdTrRapHd_SetupDraftView' name='IdTrRapHd_SetupDraftView' value="<?php echo $IdTrRapHd; ?>" readonly hidden>
    <input type='text' id='NmProject_SetupDraftView' name='NmProject_SetupDraftView' value="<?php echo $NmProject; ?>" readonly hidden>
    <input type='number' id='IdTaskHd_SetupDraftView' name='IdTaskHd_SetupDraftView' value="<?php echo $IdTaskHd; ?>" readonly hidden>
    <input type='text' id='TelegramNotif_SetupDraftView' name='TelegramNotif_SetupDraftView' value="<?php echo $TelegramNotif; ?>" readonly hidden>
    
</form>





<!-- ADD isi Draft button -->
    <script>
        function AddIsiDraft() {
            $("#PesanError_AddIsiDraft, #Loading_AddIsiDraft, #BtnReset_AddIsiDraft, #DetailRapDiv").hide();
            $("#ModalTitle_AddIsiDraft").html("Menambah Detail pekerjaan pada Draft SPK");
            $('#Form_AddIsiDraft').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val(); //default
            $("#IdProjectDefault_FormAddIsiDraft").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val(); //default
            $("#IdDraftHd_FormAddIsiDraft").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormAddIsiDraft").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormAddIsiDraft").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");

            //tele
            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_FormAddIsiDraft").val(TelegramNotif_SetupDraftView).attr("readonly", "readonly");

            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_FormAddIsiDraft").val(NmProject_SetupDraftView).attr("readonly", "readonly");

            //konten
            $('#UraianDraftDt_FormAddIsiDraft').summernote('reset');

        }
    </script>

<!-- Volume lapangan konfirmasi -->
    <script>
        function ConfVol() {
            $("#PesanError_ConfVol, #Loading_ConfVol, #BtnReset_ConfVol").hide();
            $("#ModalTitle_ConfVol").html("Volume Lapangan Confirmation");
            $('#Form_ConfVol').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormConfVol").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val(); 
            $("#IdDraftHd_FormConfVol").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormConfVol").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormConfVol").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");

            //tele
            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_FormConfVol").val(NmProject_SetupDraftView).attr("readonly", "readonly");

            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_FormConfVol").val(TelegramNotif_SetupDraftView).attr("readonly", "readonly");


        }
    </script>

<!-- PM Volume Response -->
    <script>
        function PmVol() {
            $("#PesanError_PmVol, #Loading_PmVol, #BtnReset_PmVol").hide();
            $("#ModalTitle_PmVol").html("Volume Lapangan Approval");
            $('#Form_PmVol').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormPmVol").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val(); 
            $("#IdDraftHd_FormPmVol").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormPmVol").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormPmVol").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");

            //tele
            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_FormPmVol").val(NmProject_SetupDraftView).attr("readonly", "readonly");

            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_FormPmVol").val(TelegramNotif_SetupDraftView).attr("readonly", "readonly");

            //task
            

        }
    </script>

<!-- request pilih Response -->
    <script>
        function ReqVendor() {
            $("#PesanError_ReqVendor, #Loading_ReqVendor, #BtnReset_ReqVendor").hide();
            $("#ModalTitle_ReqVendor").html("Response");
            $('#Form_ReqVendor').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormReqVendor").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val(); 
            $("#IdDraftHd_FormReqVendor").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormReqVendor").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            //tele
            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_FormReqVendor").val(NmProject_SetupDraftView).attr("readonly", "readonly");

            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_FormReqVendor").val(TelegramNotif_SetupDraftView).attr("readonly", "readonly");

            //task
            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormReqVendor").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");

        }
    </script>

<!-- Pemilihan Vendor -->
    <script>
        function PilihVendor() {
            $("#PesanError_PilihVendor, #Loading_PilihVendor, #BtnReset_PilihVendor").hide();
            $("#ModalTitle_PilihVendor").html("Response");
            $('#Form_PilihVendor').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormPilihVendor").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val(); 
            $("#IdDraftHd_FormPilihVendor").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormPilihVendor").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            //tele
            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_FormPilihVendor").val(NmProject_SetupDraftView).attr("readonly", "readonly");

            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_FormPilihVendor").val(TelegramNotif_SetupDraftView).attr("readonly", "readonly");

            //task
            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormPilihVendor").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");

        }
    </script>

<!-- tax review -->
    <script>
        function TaxReview() {
            $("#PesanError_TaxReview, #Loading_TaxReview, #BtnReset_TaxReview").hide();
            $("#ModalTitle_TaxReview").html("Response");
            $('#Form_ResponTaxReview').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormTaxReview").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val(); 
            $("#IdDraftHd_FormTaxReview").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormTaxReview").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormTaxReview").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");

            //tele
            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_FormTaxReview").val(NmProject_SetupDraftView).attr("readonly", "readonly");

            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_FormTaxReview").val(TelegramNotif_SetupDraftView).attr("readonly", "readonly");

        }
    </script>
    
<!-- tax review -->
    <script>
        function LegalReview() {
            $("#PesanError_LegalReview, #Loading_LegalReview, #BtnReset_LegalReview").hide();
            $("#ModalTitle_LegalReview").html("Response");
            $('#Form_ResponLegalReview').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormLegalReview").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val(); 
            $("#IdDraftHd_FormLegalReview").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormLegalReview").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormLegalReview").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");

            //tele
            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_FormLegalReview").val(NmProject_SetupDraftView).attr("readonly", "readonly");

            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_FormLegalReview").val(TelegramNotif_SetupDraftView).attr("readonly", "readonly");

            //content
            var IsiContract_FormAddIsiDraft = $("#IsiContract_FormAddIsiDraft").val();
            $("#IsiContract_FormLegalReview").val(IsiContract_FormAddIsiDraft).attr("readonly", "readonly");

        }
    </script>

<!-- Final SPK -->
    <script>
        function FinalSpk() {
            $("#PesanError_FinalSpk, #Loading_FinalSpk, #BtnReset_FinalSpk").hide();
            $("#ModalTitle_FinalSpk").html("Book to FINAL");
            $('#Form_ResponFinalSpk').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormFinalSpk").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val(); 
            $("#IdDraftHd_FormFinalSpk").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdTrRapHd_SetupDraftView = $("#IdTrRapHd_SetupDraftView").val();
            $("#IdTrRapHd_FormFinalSpk").val(IdTrRapHd_SetupDraftView).attr("readonly", "readonly");

            var IdTaskHd_SetupDraftView = $("#IdTaskHd_SetupDraftView").val();
            $("#IdTaskHd_FormFinalSpk").val(IdTaskHd_SetupDraftView).attr("readonly", "readonly");

            //tele
            var NmProject_SetupDraftView = $("#NmProject_SetupDraftView").val();
            $("#NmProject_FormFinalSpk").val(NmProject_SetupDraftView).attr("readonly", "readonly");

            var TelegramNotif_SetupDraftView = $("#TelegramNotif_SetupDraftView").val();
            $("#TelegramNotif_FormFinalSpk").val(TelegramNotif_SetupDraftView).attr("readonly", "readonly");

            //content
            var JumlahItem = $("#JumlahItem").val();
            $("#JumlahItem_FormFinalSpk").val(JumlahItem).attr("readonly", "readonly");


            var TotalSisaBudgetPass = $("#TotalSisaBudgetPass").val();
            $("#TotalSisaBudgetPass_FormFinalSpk").val(TotalSisaBudgetPass).attr("readonly", "readonly");

            //from header
            var TglSpkSubkonHd_SetupHeader = $("#TglSpkSubkonHd_SetupHeader").val();
            $("#TglSpkSubkonHd_FormFinalSpk").val(TglSpkSubkonHd_SetupHeader).attr("readonly", "readonly");

            var TglMulaiDraftHd_SetupHeader = $("#TglMulaiDraftHd_SetupHeader").val();
            $("#TglMulaiDraftHd_FormFinalSpk").val(TglMulaiDraftHd_SetupHeader).attr("readonly", "readonly");

            var TglSelesaiDraftHd_SetupHeader = $("#TglSelesaiDraftHd_SetupHeader").val();
            $("#TglSelesaiDraftHd_FormFinalSpk").val(TglSelesaiDraftHd_SetupHeader).attr("readonly", "readonly");

            var KetDraftHd_SetupHeader = $("#KetDraftHd_SetupHeader").val();
            $("#KetDraftHd_FormFinalSpk").val(KetDraftHd_SetupHeader).attr("readonly", "readonly");

        }
    </script>
