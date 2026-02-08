<div class="row">
    <div class="col-sm">            
        <div class="card card-primary collapsed-card">
            <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                    <h3 class="card-title text-sm">Documentations</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-plus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times fa-xs"></i>                            
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <?php
                    if (in_array('85_y', $ValidasiAccess)) {

                        ?>

                            <div class="row">
                                <div class="col-sm">
                                    <?php
                                        if($StatusSpkUpahHd != 'z'){
                                            if (in_array('85_y', $ValidasiInput)){
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_AddDoc" onclick="AddDoc();" class="btn btn-warning btn-xs">Add Document</a>
                                                <?php
                                            }
                                            else {
                                                echo '<a class="btn btn-warning btn-xs disabled">Add Document</a>';
                                            }
                                        }
                                        else {
                                            ?>
                                                <a  class="btn btn-warning btn-xs disabled">Add Document</a>
                                            <?php
                                        }
                                    ?>
                                    
                                </div>
                            </div>
                            
                            <br>

                            <div class="row">
                                <div class="col-sm">
                                    <table class="table table-sm table-hover" style="width: 100%;">
                                    <tbody>
                                            <tr>
                                                <td>
                                                    <a class="btn btn-danger btn-xs btn-xs btn-xs small disabled">Del </a>
                                                    <a class="btn btn-success btn-xs btn-xs btn-xs small disabled">Lock </a>
                                                </td>
                                                <td>
                                                    Surat Perintah Kerja (SPK)
                                                </td>
                                                <td class="col-sm-4 text-right">
                                                
                                                    <a  href="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/ReportOpname/PrintSpk.php?<?php echo ('detail_1='.$IdProjectDefault.'&detail_2=2&detail_3='.$IdSpkUpahHd.'&detail_4='.$NmProject.'&detail_5='.$AlmtProject); ?>" rel="noopener" target="_blank" ><i class="fa-solid fa-download"></i></a>                    
                                                </td>
                                            </tr>

                                            <!-- ktp mandor -->
                                            <tr>
                                                <td>
                                                    <a class="btn btn-danger btn-xs btn-xs btn-xs small disabled">Del </a>
                                                    <a class="btn btn-success btn-xs btn-xs btn-xs small disabled">Lock </a>
                                                </td>
                                                <td>ID Card (Auto Generate)</td>    
                                                <td class="col-sm-4 text-right">
                                                    <?php
                                                        $qKtp = mysqli_query($koneksi,"SELECT
                                                                                            FotoIdMandor
                                                                                        FROM
                                                                                            ms_mandor
                                                                                        WHERE
                                                                                            IdMandor = '".$IdMandor."'
                                                                                    ");
                                                        $dataKtp = mysqli_fetch_assoc($qKtp);
                                                        $FotoIdMandor = $dataKtp['FotoIdMandor'];

                                                        ?>

                                                        <a  href="UploadFile/MasterData/Upah/MasterTukang/IdPengenal/<?php echo $FotoIdMandor; ?>" rel="noopener" target="_blank" ><i class="fa-solid fa-download"></i></a>                    
                                                    
                                                </td>
                                            </tr>
                                            
                                            

                                            <!-- Other data from upload -->
                                            <?php
                                                $no = 1;
                                                $q1 = mysqli_query($koneksi,"SELECT
                                                                                    ms_project_documentations.NmMsDoc,
                                                                                    tr_transaksi_upload.FileLokasi,
                                                                                    tr_transaksi_upload.NmFile,
                                                                                    tr_transaksi_upload.IdTrUpload,
                                                                                    tr_transaksi_upload.IdMsDoc,
                                                                                    tr_transaksi_upload.StatusTrUpload
                                                                                FROM
                                                                                    tr_transaksi_upload,
                                                                                    ms_project_documentations
                                                                                WHERE
                                                                                    tr_transaksi_upload.IdMsDoc = ms_project_documentations.IdMsDoc AND 
                                                                                    tr_transaksi_upload.DocNumber = '".$IdSpkUpahHd."'
                                                                            ");
                                                while($data_q1 = mysqli_fetch_array($q1)){
                                                    $NmMsDoc = $data_q1['NmMsDoc'];
                                                    $FileLokasi = $data_q1['FileLokasi'];
                                                    $NmFile= $data_q1['NmFile'];
                                                    $IdTrUpload = $data_q1['IdTrUpload'];
                                                    $IdMsDoc = $data_q1['IdMsDoc'];
                                                    $StatusTrUpload = $data_q1['StatusTrUpload'];
                                                    
                                                    //echo '$StatusTrUpload = '.$StatusTrUpload;

                                                    ?>
                                                        <tr>
                                                            <td>
                                                                <?php 
                                                                    if($StatusTrUpload == 'a' and $StatusSpkUpahHd != 'z'){
                                                                        if (in_array('85_y', $ValidasiInput)) {
                                                                            ?>
                                                                                <a data-toggle="modal" data-target="#Form_DelDoc" onclick="DelDoc(<?php echo $no; ?>);" class="btn btn-danger btn-xs btn-xs btn-xs small ">Del </a>
                                                                                <a data-toggle="modal" data-target="#Form_LockDoc" onclick="LockDoc(<?php echo $no; ?>);" class="btn btn-success btn-xs btn-xs btn-xs small ">Lock </a>
                                                                            <?php
                                                                        }
                                                                    }
                                                                    else {
                                                                        ?>
                                                                            <a class="btn btn-danger btn-xs btn-xs btn-xs small disabled">Del </a>
                                                                            <a class="btn btn-success btn-xs btn-xs btn-xs small disabled">Lock </a>
                                                                        <?php
                                                                    }

                                                                ?>
                                                                
                                                            </td>
                                                            <td><?php echo $NmMsDoc; ?></td>
                                                            <td class="col-sm-4 text-right">
                                                                <a href="<?php echo $FileLokasi.'/'.$NmFile; ?>" target="_blank"><i class="fa-solid fa-download"></i></a>
                                                            </td>
                                                        </tr>
                                                        
                                                        <input type="number" id="IdTrUpload_view-<?php echo $no; ?>" value="<?php echo $IdTrUpload; ?>" readonly hidden>
                                                        <input type="number" id="IdMsDoc_view-<?php echo $no; ?>" value="<?php echo $IdMsDoc; ?>" readonly hidden>
                                                        <input type="text" id="FileLokasi_view-<?php echo $no; ?>" value="<?php echo $FileLokasi; ?>" readonly hidden>
                                                        <input type="text" id="NmFile_view-<?php echo $no; ?>" value="<?php echo $NmFile; ?>" readonly hidden>
                                                    <?php
                                                    $no++;
                                                }
                                            ?>
                                    </tbody>
                                    </table>
                                </div>
                            </div>

                        <?php
                    }
                    else {
                        echo 'Sorry, You do not have access to view this menu';
                    }
                ?>

            </div>
        </div>
    </div>
</div>

<!-- add new task -->
    <script>
        function AddDoc() {
            $("#PesanError_AddDoc, #BtnReset_AddDoc, #Loading_AddDoc").hide();
            $("#ModalTitle_AddDoc").html("Add Document");

            var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
            $("#IdSpkUpahHd_FormAddDoc").val(IdSpkUpahHd_view).attr("readonly","readonly");

            var IdProjectDefault_view = $("#IdProjectDefault_view").val();
            $("#IdProjectDefault_FormAddDoc").val(IdProjectDefault_view).attr("readonly","readonly");

            var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
            $("#IdDivPengirim_FormAddDoc").val(IdDiv_Pengirim_view).attr("readonly","readonly");

            var AsalTransaksi_view = $("#AsalTransaksi_view").val();
            $("#AsalTransaksi_FormAddDoc").val(AsalTransaksi_view).attr("readonly","readonly");
        }
    </script>

<!-- delete new task -->
    <script>
        function DelDoc(no) {
            $("#PesanError_DelDoc, #BtnReset_DelDoc, #Loading_DelDoc").hide();
            $("#ModalTitle_DelDoc").html("Delete Document");

            var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
            $("#IdSpkUpahHd_FormDelDoc").val(IdSpkUpahHd_view).attr("readonly","readonly");

            var IdProjectDefault_view = $("#IdProjectDefault_view").val();
            $("#IdProjectDefault_FormDelDoc").val(IdProjectDefault_view).attr("readonly","readonly");

            var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
            $("#IdDivPengirim_FormDelDoc").val(IdDiv_Pengirim_view).attr("readonly","readonly");

            var AsalTransaksi_view = $("#AsalTransaksi_view").val();
            $("#AsalTransaksi_FormDelDoc").val(AsalTransaksi_view).attr("readonly","readonly");

            var IdTrUpload_view = $("#IdTrUpload_view-" + no).val();
            $("#IdTrUpload_FormDelDoc").val(IdTrUpload_view).attr("readonly","readonly");

            var IdMsDoc_view = $("#IdMsDoc_view-" + no).val();
            $("#IdMsDoc_FormDelDoc").val(IdMsDoc_view).attr("readonly","readonly");

            var FileLokasi_view = $("#FileLokasi_view-" + no).val();
            $("#FileLokasi_FormDelDoc").val(FileLokasi_view).attr("readonly","readonly");

            var NmFile_view = $("#NmFile_view-" + no).val();
            $("#NmFile_FormDelDoc").val(NmFile_view).attr("readonly","readonly");
        }
    </script>

<!-- lock new task -->
    <script>
        function LockDoc(no) {
            $("#PesanError_LockDoc, #BtnReset_LockDoc, #Loading_LockDoc").hide();
            $("#ModalTitle_LockDoc").html("Lock Document");

            var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
            $("#IdSpkUpahHd_FormLockDoc").val(IdSpkUpahHd_view).attr("readonly","readonly");

            var IdProjectDefault_view = $("#IdProjectDefault_view").val();
            $("#IdProjectDefault_FormLockDoc").val(IdProjectDefault_view).attr("readonly","readonly");

            var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
            $("#IdDivPengirim_FormLockDoc").val(IdDiv_Pengirim_view).attr("readonly","readonly");

            var AsalTransaksi_view = $("#AsalTransaksi_view").val();
            $("#AsalTransaksi_FormLockDoc").val(AsalTransaksi_view).attr("readonly","readonly");

            var IdTrUpload_view = $("#IdTrUpload_view-" + no).val();
            $("#IdTrUpload_FormLockDoc").val(IdTrUpload_view).attr("readonly","readonly");

            var IdMsDoc_view = $("#IdMsDoc_view-" + no).val();
            $("#IdMsDoc_FormLockDoc").val(IdMsDoc_view).attr("readonly","readonly");

        }
    </script>
