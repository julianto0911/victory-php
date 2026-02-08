<div class="card card-primary collapsed-card card-outline">
            <div class="card-header">
                <h3 class="card-title text-sm">Documentation</h3>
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

            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <?php
                            if($StatusSpkUpahHd != 'z'){
                                ?>
                                    <a data-toggle="modal" data-target="#Form_AddDoc" onclick="AddDoc();" class="btn btn-warning btn-xs btn-xs btn-xs btn-xs small text-sm">Add Document</a>
                                <?php
                            }
                            else {
                                ?>
                                    <a class="btn btn-warning btn-xs btn-xs btn-xs btn-xs small disabled">Add Document</a>
                                <?php
                            }
                        ?>
                       
                    </div>
                </div>
                
                <br>

                <div class="row">
                    <div class="col-sm">
                        <table class="table table-sm table-hover small" style="width: 100%;">
                           <tbody>
                                <!-- ktp mandor -->
                                <tr>
                                    <td>
                                        <a class="btn btn-danger btn-xs btn-xs btn-xs small disabled">del </a>
                                        <a class="btn btn-success btn-xs btn-xs btn-xs small disabled">lock </a>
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

                                            <a  href="UploadFile/MasterData/Upah/MasterTukang/IdPengenal/<?php echo $FotoIdMandor; ?>" rel="noopener" target="_blank" ><i class="fa-solid fa-download fa-lg"></i></a>                    
                                           
                                    </td>
                                </tr>


                                <?php 
                                    //spk otomatis 
                                    if($StatusSpkUpahHd == 'c' and $StatusSpkUpahHd == 'd'){
                                        ?>
                                            <tr>
                                                <td>
                                                    <a class="btn btn-danger btn-xs btn-xs btn-xs small disabled">del </a>
                                                    <a class="btn btn-success btn-xs btn-xs btn-xs small disabled">lock </a>
                                                </td>
                                                <td>
                                                    SPK (Auto Generate)
                                                </td>
                                                <td class="col-sm-4 text-right">
                                                    <a  href="Pages\Project\ProjectPurchaseOrder\ProjectSide\Upah\DetailUpah\ReportSpkUpah\PrintSpk?<?php echo ('detail_1='.$IdProjectDefault.'&detail_2=2&detail_3='.$IdSpkUpahHd.'&detail_4='.$NmProject); ?>" rel="noopener" target="_blank" ><i class="fa-solid fa-download fa-lg"></i></a>                    
                                                </td>
                                            </tr>
                                        <?php
                                    }
                                ?>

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

                                        ?>
                                            <tr>
                                                <td>
                                                    <?php 
                                                        if($StatusSpkUpahHd != 'z'){
                                                            if($StatusTrUpload == 'a'){
                                                                ?>
                                                                    <a data-toggle="modal" data-target="#Form_DelDoc" onclick="DelDoc(<?php echo $no; ?>);" class="btn btn-danger btn-xs btn-xs btn-xs small">del</a>
                                                                    <a data-toggle="modal" data-target="#Form_LockDoc" onclick="LockDoc(<?php echo $no; ?>);" class="btn btn-success btn-xs btn-xs btn-xs small">lock</a>
                                                                <?php
                                                            }
                                                            else {
                                                                ?>
                                                                    <a class="btn btn-danger btn-xs btn-xs btn-xs small disabled">Del </a>
                                                                    <a class="btn btn-success btn-xs btn-xs btn-xs small disabled">Lock </a>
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
                                                    <a href="<?php echo $FileLokasi.'/'.$NmFile; ?>" target="_blank"><i class="fa-solid fa-download fa-lg"></i></a>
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

            </div>
        
</div>

<!-- add new task -->
    <script>
        function AddDoc() {
            $("#PesanError_AddDoc, #BtnReset_AddDoc, #Loading_AddDoc").hide();
            $("#ModalTitle_AddDoc").html("Add Document");

            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormAddDoc").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefault_FormAddDoc").val(IdProjectDefault).attr("readonly","readonly");

            var StatusSpkUpahHd_view = $("#StatusSpkUpahHd_view").val();
            $("#StatusSpkUpahHd_FormAddDoc").val(StatusSpkUpahHd_view).attr("readonly","readonly");
        }
    </script>

<!-- delete new task -->
    <script>
        function DelDoc(no) {
            $("#PesanError_DelDoc, #BtnReset_DelDoc, #Loading_DelDoc").hide();
            $("#ModalTitle_DelDoc").html("Delete Document");


            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormDelDoc").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefault_FormDelDoc").val(IdProjectDefault).attr("readonly","readonly");

            var StatusSpkUpahHd_view = $("#StatusSpkUpahHd_view").val();
            $("#StatusSpkUpahHd_FormDelDoc").val(StatusSpkUpahHd_view).attr("readonly","readonly");

            var NmFile_view = $("#NmFile_view-" + no).val();
            $("#NmFile_FormDelDoc").val(NmFile_view).attr("readonly","readonly");

            var FileLokasi_view = $("#FileLokasi_view-" + no).val();
            $("#FileLokasi_FormDelDoc").val(FileLokasi_view).attr("readonly","readonly");

            var IdMsDoc_view = $("#IdMsDoc_view-" + no).val();
            $("#IdMsDoc_FormDelDoc").val(IdMsDoc_view).attr("readonly","readonly");

            var IdTrUpload_view = $("#IdTrUpload_view-" + no).val();
            $("#IdTrUpload_FormDelDoc").val(IdTrUpload_view).attr("readonly","readonly");

        }
    </script>

<!-- delete new task -->
    <script>
        function LockDoc(no) {
            $("#PesanError_LockDoc, #BtnReset_LockDoc, #Loading_LockDoc").hide();
            $("#ModalTitle_LockDoc").html("Delete Document");


            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormLockDoc").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefault_FormLockDoc").val(IdProjectDefault).attr("readonly","readonly");

            var StatusSpkUpahHd_view = $("#StatusSpkUpahHd_view").val();
            $("#StatusSpkUpahHd_FormLockDoc").val(StatusSpkUpahHd_view).attr("readonly","readonly");
            
            var IdTrUpload_view = $("#IdTrUpload_view-" + no).val();
            $("#IdTrUpload_FormLockDoc").val(IdTrUpload_view).attr("readonly","readonly");

            var IdMsDoc_view = $("#IdMsDoc_view-" + no).val();
            $("#IdMsDoc_FormLockDoc").val(IdMsDoc_view).attr("readonly","readonly");
        
        }
    </script>

