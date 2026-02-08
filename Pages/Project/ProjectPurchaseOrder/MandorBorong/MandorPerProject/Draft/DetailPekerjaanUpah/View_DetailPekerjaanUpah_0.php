<?php
//mengambil data
    $q2 = mysqli_query($koneksi, "SELECT 
                                    tr_spk_upah_hd.IdMandor,
                                    tr_spk_upah_hd.Retensi,
                                    tr_spk_upah_hd.JumlahPekerja,
                                    tr_spk_upah_hd.NmPekerjaan,
                                    tr_spk_upah_hd.TglMulai,
                                    tr_spk_upah_hd.TglSelesai,
                                    tr_spk_upah_hd.KetSpkUpahHd,
                                    tr_spk_upah_hd.StatusSpkUpahHd,
                                    tr_spk_upah_hd.IdJenisPekerjaan,
                                    tr_spk_upah_hd.IdKetentuan,
                                    ms_ketentuan_harga_tax.NmKetentuan,
                                    tr_spk_upah_hd.IdPpn,
                                    tr_spk_upah_hd.IdPph
                                FROM
                                    tr_spk_upah_hd,
                                    ms_mandor,
                                    ms_ketentuan_harga_tax
                                WHERE
                                    tr_spk_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                    tr_spk_upah_hd.KdMsCoaProjectHd = 4 AND
                                    tr_spk_upah_hd.IdProject = '" . $IdProjectDefault . "' AND
                                    tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                    ms_ketentuan_harga_tax.Idketentuan = tr_spk_upah_hd.IdKetentuan
                            ");

    $data_q2 = mysqli_fetch_array($q2);
        $IdMandor = $data_q2['IdMandor'];
        $Retensi = $data_q2['Retensi'];
        $NmPekerjaan = $data_q2['NmPekerjaan'];
        $TglMulai = $data_q2['TglMulai'];
        $TglSelesai = $data_q2['TglSelesai'];
        $KetSpkUpahHd  = $data_q2['KetSpkUpahHd'];
        $StatusSpkUpahHd = $data_q2['StatusSpkUpahHd'];
        $JumlahPekerja = $data_q2['JumlahPekerja'];

        $IdJenisPekerjaan = $data_q2['IdJenisPekerjaan'];
        $IdKetentuan = $data_q2['IdKetentuan'];

        $IdPpn_Dba = $data_q2['IdPpn'];
        $IdPph_Dba = $data_q2['IdPph'];


    //echo 'UserId = '.$UserId.'<br>';
    //echo 'IdDivAsal = '.$IdDivAsal.'<br>';


?>



    <section class="signup-step-container">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-md-12">
                    <div class="wizard">
                        <div class="wizard-inner">
                            <div class="connecting-line"></div>
                            <ul class="nav nav-tabs" role="tablist">
                                <?php

                                    //step 1
                                        if($StatusSpkUpahHd == 'a'){
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step1" data-toggle="tab" aria-controls="step1" role="tab"><span class="round-tab">1</span> <i>Submit Draft</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step1" data-toggle="tab" aria-controls="step1" role="tab" aria-expanded="true"><span class="round-tab">1 </span> <i>[D] Submit</i></a>
                                                </li>
                                            <?php
                                        }

                                    //step 2
                                        if($StatusSpkUpahHd == 'n' or $StatusSpkUpahHd == 'p' or $StatusSpkUpahHd == 'q' or $StatusSpkUpahHd == 'c'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step2" data-toggle="tab" aria-controls="step2" role="tab"><span class="round-tab">2</span> <i>[D] Request Tax Review</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step2" data-toggle="tab" aria-controls="step2" role="tab"><span class="round-tab">2</span> <i>[D] Request Tax Review</i></a>
                                                </li>
                                            <?php
                                        }

                                    //step 3
                                        if($StatusSpkUpahHd == 'p' or $StatusSpkUpahHd == 'q' or $StatusSpkUpahHd == 'c'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step3" data-toggle="tab" aria-controls="step3" role="tab"><span class="round-tab">3</span> <i>[D] Tax Confirmed</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step3" data-toggle="tab" aria-controls="step3" role="tab"><span class="round-tab">3</span> <i>[D] Tax Confirmed</i></a>
                                                </li>
                                            <?php
                                        }

                                    //step 4
                                        if($StatusSpkUpahHd == 'q' or $StatusSpkUpahHd == 'c'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step4" data-toggle="tab" aria-controls="step4" role="tab"><span class="round-tab">4</span> <i>[D] PM Approval</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step4" data-toggle="tab" aria-controls="step4" role="tab"><span class="round-tab">4</span> <i>[D] PM Approval</i></a>
                                                </li>
                                            <?php
                                        }

                                    //step 4
                                        if($StatusSpkUpahHd == 'c'){
                                            ?>
                                                <li role="presentation" class="active">
                                                    <a href="#step5" data-toggle="tab" aria-controls="step5" role="tab"><span class="round-tab">5</span> <i>[D] OD Approval</i></a>
                                                </li>
                                                <li role="presentation" class="active">
                                                    <a href="#step6" data-toggle="tab" aria-controls="step6" role="tab"><span class="round-tab">6</span> <i>[FINAL] SPK</i></a>
                                                </li>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step5" data-toggle="tab" aria-controls="step5" role="tab"><span class="round-tab">5</span> <i>[D] OD Approval</i></a>
                                                </li>
                                                <li role="presentation" class="disabled">
                                                    <a href="#step6" data-toggle="tab" aria-controls="step6" role="tab"><span class="round-tab">6</span> <i>[FINAL] SPK</i></a>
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



<!-- Form save all PO -->
    <form method="post" action="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Save_SelesaikanSpk.php" autocomplete="off">
        <!-- button control -->
        <div class="row">

            <div class="col-sm-3">
                <div class="row">

                    <!-- back buton -->
                    <div class="col-sm">
                        <?php
                            if($AsalTransaksi == 'Tax'){
                                ?>
                                    <a onclick="location.href='media?page=f001&<?php echo ('detail_1='.$IdTaskHd.'&detail_2=Mandor&detail_3='.$IdSpkUpahHd); ?>&BackFromTask=y'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Task List</a>
                                <?php
                            }
                            else {
                                ?>
                                    <a onclick="location.href='media?page=c259&<?php echo ('detail_1=' . $IdProjectDefault.'&detail_2=1'); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to List</a>
                                <?php
                            }
                        ?>
                    </div>

                    <div class="col-sm">
                        <?php
                           
                                if ($StatusSpkUpahHd == 'a') {
                                    if (in_array('74_y', $ValidasiInput)) {
                                        ?>
                                            <input type="submit" name="BtnSubmitSpk" value="Submit SPK" class='btn  btn-info btn-xs col-sm' onclick="return confirm('Apakah anda yakin akan submit data ini ?');" />
                                        <?php
                                    }
                                    else {
                                        ?>
                                            <a class='btn btn-info btn-xs col-sm disabled'>Submit SPK</a>
                                        <?php
                                    }
                                } 
                                else if ($StatusSpkUpahHd == 'm') {
                                    if (in_array('74_y', $ValidasiInput)) {
                                        ?>
                                            <input type="submit" name="BtnUnSubmitSpk" value="UnSubmit SPK" class='btn btn-outline-info btn-xs col-sm' onclick="return confirm('Apakah anda yakin akan UnSubmit kembali SPK ini ?');" />
                                        <?php
                                    }
                                    else {           
                                        echo "<a class='btn btn-outline-info btn-xs col-sm disabled'>Submit SPK</a>";
                                    }
                                } 
                                else {
                                    ?>
                                        <input class='btn btn-info btn-xs col-sm disabled' value="Submit SPK" />
                                    <?php
                                }
                           
                        ?>
                    </div>
                </div>
            </div>


            <div class="col-sm">
                <?php
                    if ($StatusSpkUpahHd == 'a') {
                        if (in_array('74_y', $ValidasiInput)) {
                            ?>
                                <a data-toggle="modal" data-target="#Form_AddGroup" onclick="AddGroup();" class="btn btn-warning btn-xs col-2">Add New Group</a>
                            <?php
                        }
                        else {
                            echo '<a class="btn btn-outline-warning btn-xs col-2 disabled">Tambah Pekerjaan</a>';
                        }
                    } 
                    else {
                        echo '<a class="btn btn-outline-warning btn-xs col-2 disabled">Tambah Pekerjaan</a>';
                    }

                    if ($StatusSpkUpahHd == 'm'){
                        if (in_array('74_y', $ValidasiInput)) {
                            ?>
                                <input type="submit" name="BtnReqTax" value="Request Tax Review" class='btn btn-info btn-xs col-2' onclick="return confirm('Apakah anda yakin akan mengajukan tax review ?');" />
                            <?php
                        }
                        else {
                            echo '<input value="Request Tax Review" class="btn btn-info btn-xs col-2 disabled"/>';
                        }
                    }   
                    else {
                        echo '<input value="Request Tax Review" class="btn btn-info btn-xs col-2 disabled"/>';
                    }   

                    //tax confirm
                    if ($StatusSpkUpahHd == 'n'){
                        if (in_array('79_y', $ValidasiInput)) {
                            ?>
                                <a data-toggle="modal" data-target="#Form_ConfTax" onclick="ConfTax();" class="btn btn-info btn-xs col-2">Confirm Tax</a>
                            <?php
                        }
                        else {
                            echo '<input value="Confirm Tax" class="btn btn-info btn-xs col-2 disabled"/>';
                        }
                    }   
                    else {
                        echo '<input value="Confirm Tax" class="btn btn-info btn-xs col-2 disabled"/>';
                    } 

                    //pm approval
                    if ($StatusSpkUpahHd == 'p'){
                        if (in_array('74_y', $ValidasiPost)) {
                            ?>
                                <a data-toggle="modal" data-target="#Form_PmApproval" onclick="PmApproval();" class="btn btn-info btn-xs col-2">PM Approval</a>
                            <?php
                        }
                        else {
                            echo '<input value="PM Approval" class="btn btn-info btn-xs col-2 disabled" />';
                        }
                    }   
                    else {
                        echo '<input value="PM Approval" class="btn btn-info btn-xs col-2 disabled" />';
                    } 

                    //od approval
                    if ($StatusSpkUpahHd == 'q'){
                        if (in_array('74_y', $ValidasiApprove)) {
                            ?>
                                <a data-toggle="modal" data-target="#Form_OdApproval" onclick="OdApproval();" class="btn btn-info btn-xs col-2">OD Approval</a>
                            <?php
                        }
                        else {
                            echo '<input value="OD Approval" class="btn btn-info btn-xs col-2 disabled" />';
                        }
                    }   
                    else {
                        echo '<input value="OD Approval" class="btn btn-info btn-xs col-2 disabled" />';
                    } 
                    
                ?>
            </div>


           


        </div>

        <br>

        <div class="row">
            <!-- HEADER -->
            <div class="col-sm-3">
                <?php
                    include "View_DetailHeader.php";
                ?>

                <div id="viewDocument"><?php include "Dokumentasi/index.php"; ?></div>
                
                <?php include "Task/index.php"; ?>
                
            </div>


            <!-- DETAIL Pekerjaan-->
            <div class="col-sm">
                <div id="view"><?php include "View_DetailPekerjaanUpah.php"; ?></div>
                
                <?php                    
                    if($StatusSpkUpahHd == 'a'){
                        include "View_DetailTerm.php"; 
                    }
                    else {
                        include "View_DetailTermView.php"; 
                    }         
                ?>
            </div>
        </div>
        

        <input type='number' id='IdProjectDefault' name='IdProjectDefault' value="<?php echo $IdProjectDefault; ?>" readonly hidden>
        <input type='text' id='StatusSpkUpahHd_view' name='StatusSpkUpahHd_view' value="<?php echo $StatusSpkUpahHd; ?>" readonly hidden>
        <input type='text' id='NmProjectDefault_view' name='NmProjectDefault_view' value="<?php echo $NmProject; ?>" readonly hidden>
        <input type='text' id='TelegramNotif_view' name='TelegramNotif_view' value="<?php echo $TelegramNotif; ?>" readonly hidden>
        <input type='text' id='IdSpkUpahHd_index_view' name='IdSpkUpahHd_index_view' value="<?php echo $IdSpkUpahHd; ?>" readonly hidden>
        
        <input type='number' id='YourDivindex_view' name='YourDivindex_view' value="<?php echo $IdDivAsal; ?>" readonly hidden>
        <input type='number' id='IdTaskHd_index_view' name='IdTaskHd_index_view' value="<?php echo $IdTaskHd; ?>" readonly hidden>
        <input type='text' id='AsalTransaksi_index_view' name='AsalTransaksi_index_view' value="<?php echo $AsalTransaksi; ?>" readonly hidden>

        <input type='text' id='MyIdDivision_index_view' name='MyIdDivision_index_view' value="<?php echo $MyIdDivision; ?>" readonly hidden>
        <input type='text' id='MyIdJabatan_index_view' name='MyIdJabatan_index_view' value="<?php echo $MyIdJabatan; ?>" readonly hidden>

        
    </form>

<!-- AddGroup -->
    <script>
        function AddGroup() {
            $("#PesanError_AddGroup, #Loading_AddGroup, #BtnReset_AddGroup").hide();
            $("#ModalTitle_AddGroup").html("Add New Group");
            $('#Form_AddGroup').modal({backdrop: 'static', keyboard: false})  

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProject_FormAddGroup").val(IdProjectDefault).attr("readonly","readonly");

            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormAddGroup").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

        }
    </script> 

<!-- tax conf -->
    <script>
        function ConfTax() {
            $("#PesanError_ConfTax, #Loading_ConfTax, #BtnReset_ConfTax").hide();
            $("#ModalTitle_ConfTax").html("Confirm Tax review");
            $('#Form_ConfTax').modal({backdrop: 'static', keyboard: false})  

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProject_FormConfTax").val(IdProjectDefault).attr("readonly","readonly");

            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormConfTax").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var IdPpn = $("#IdPpn").val();
            $("#IdPpn_FormConfTax").val(IdPpn).attr("readonly","readonly");

            var IdPph = $("#IdPph").val();
            $("#IdPph_FormConfTax").val(IdPph).attr("readonly","readonly");

            var MyIdDivision_index_view = $("#MyIdDivision_index_view").val();
            $("#MyIdDivision_FormConfTax").val(MyIdDivision_index_view).attr("readonly","readonly");

            var MyIdJabatan_index_view = $("#MyIdJabatan_index_view").val();
            $("#MyIdJabatan_FormConfTax").val(MyIdJabatan_index_view).attr("readonly","readonly");


            var IdTaskHd_index_view = $("#IdTaskHd_index_view").val();
            $("#IdTaskHd_FormConfTax").val(IdTaskHd_index_view).attr("readonly","readonly");

            var AsalTransaksi_index_view = $("#AsalTransaksi_index_view").val();
            $("#AsalTransaksi_FormConfTax").val(AsalTransaksi_index_view).attr("readonly","readonly");

            //telegram
            var NmProjectDefault_view = $("#NmProjectDefault_view").val();
            $("#NmProjectDefault_FormConfTax").val(NmProjectDefault_view).attr("readonly","readonly");

            var TelegramNotif_view = $("#TelegramNotif_view").val();
            $("#TelegramNotif_FormConfTax").val(TelegramNotif_view).attr("readonly","readonly");



        }
    </script> 

<!-- PM Approval -->
    <script>
        function PmApproval() {
            $("#PesanError_PmApproval, #Loading_PmApproval, #BtnReset_PmApproval").hide();
            $("#ModalTitle_PmApproval").html("PM Approval");
            $('#Form_PmApproval').modal({backdrop: 'static', keyboard: false})  

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProject_FormPmApproval").val(IdProjectDefault).attr("readonly","readonly");

            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormPmApproval").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var IdPpn = $("#IdPpn").val();
            $("#IdPpn_FormPmApproval").val(IdPpn).attr("readonly","readonly");

            var IdPph = $("#IdPph").val();
            $("#IdPph_FormPmApproval").val(IdPph).attr("readonly","readonly");

            var MyIdDivision_index_view = $("#MyIdDivision_index_view").val();
            $("#MyIdDivision_FormPmApproval").val(MyIdDivision_index_view).attr("readonly","readonly");

            var MyIdJabatan_index_view = $("#MyIdJabatan_index_view").val();
            $("#MyIdJabatan_FormPmApproval").val(MyIdJabatan_index_view).attr("readonly","readonly");


            var IdTaskHd_index_view = $("#IdTaskHd_index_view").val();
            $("#IdTaskHd_FormPmApproval").val(IdTaskHd_index_view).attr("readonly","readonly");

            var AsalTransaksi_index_view = $("#AsalTransaksi_index_view").val();
            $("#AsalTransaksi_FormPmApproval").val(AsalTransaksi_index_view).attr("readonly","readonly");

            //telegram
            var NmProjectDefault_view = $("#NmProjectDefault_view").val();
            $("#NmProjectDefault_FormPmApproval").val(NmProjectDefault_view).attr("readonly","readonly");

            var TelegramNotif_view = $("#TelegramNotif_view").val();
            $("#TelegramNotif_FormPmApproval").val(TelegramNotif_view).attr("readonly","readonly");



        }
    </script> 

<!-- OD Approval -->
    <script>
        function OdApproval() {
            $("#PesanError_OdApproval, #Loading_OdApproval, #BtnReset_OdApproval").hide();
            $("#ModalTitle_OdApproval").html("OD Approval");
            $('#Form_OdApproval').modal({backdrop: 'static', keyboard: false})  

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProject_FormOdApproval").val(IdProjectDefault).attr("readonly","readonly");

            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormOdApproval").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var IdPpn = $("#IdPpn").val();
            $("#IdPpn_FormOdApproval").val(IdPpn).attr("readonly","readonly");

            var IdPph = $("#IdPph").val();
            $("#IdPph_FormOdApproval").val(IdPph).attr("readonly","readonly");

            var MyIdDivision_index_view = $("#MyIdDivision_index_view").val();
            $("#MyIdDivision_FormOdApproval").val(MyIdDivision_index_view).attr("readonly","readonly");

            var MyIdJabatan_index_view = $("#MyIdJabatan_index_view").val();
            $("#MyIdJabatan_FormOdApproval").val(MyIdJabatan_index_view).attr("readonly","readonly");


            var IdTaskHd_index_view = $("#IdTaskHd_index_view").val();
            $("#IdTaskHd_FormOdApproval").val(IdTaskHd_index_view).attr("readonly","readonly");

            var AsalTransaksi_index_view = $("#AsalTransaksi_index_view").val();
            $("#AsalTransaksi_FormOdApproval").val(AsalTransaksi_index_view).attr("readonly","readonly");

            var IdKetentuan = $("#IdKetentuan").val();
            $("#IdKetentuan_FormOdApproval").val(IdKetentuan).attr("readonly","readonly");

            //telegram
            var NmProjectDefault_view = $("#NmProjectDefault_view").val();
            $("#NmProjectDefault_FormOdApproval").val(NmProjectDefault_view).attr("readonly","readonly");

            var TelegramNotif_view = $("#TelegramNotif_view").val();
            $("#TelegramNotif_FormOdApproval").val(TelegramNotif_view).attr("readonly","readonly");



        }
    </script> 

