<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
    <?php
        //mengambil status hd StatusProjectSchHd
        $q2 = mysqli_query($koneksi,"SELECT
                                        StatusProjectSchHd
                                    FROM
                                        tr_project_sch_hd
                                    WHERE
                                        IdSchHd = '".$IdSchHd."' AND
                                        IdProject = '".$IdProject."'
                                    ");
        $data_q2  = mysqli_fetch_array($q2);
        $StatusProjectSchHd = $data_q2['StatusProjectSchHd'];

    ?>
<!-- BUTTON -->
    <div class="row">
        <div class="col-sm">
            <a onclick="location.href='media?page=c103'" class="btn btn-block bg-gradient-secondary btn-xs col-12"><i class="fa-solid fa-backward"></i> Back to List</a>
        </div>
        <div class="col-sm">
            <?php
                if($StatusProjectSchHd == 'a'){
                    ?>
                        <a data-toggle="modal" data-target="#Form_PostSch" onclick="PostSch()" class="btn bg-fuchsia btn-xs col-12">Posting</a>
                    <?php
                }
            ?>
        </div>
        <div class="col-sm">
             <?php
                if($StatusProjectSchHd == 'b'){
                    ?>
                        <a data-toggle="modal" data-target="#Form_ApproveSch" onclick="ApproveSch()" class="btn bg-success btn-xs col-12">Approve</a>
                    <?php
                }
            ?>
        </div>
        <div class="col-sm-4">
        
        </div>

        <div class="col-sm">
            <?php
                if($StatusProjectSchHd == 'a'){
                    ?>
                        <a data-toggle="modal" data-target="#Form_AddSch" onclick="AddSch()" class="btn bg-gradient-primary btn-xs col-12">Add Data</a>
                    <?php
                }
            ?>
        </div>
        <div class="col-sm">
            <?php
                if($StatusProjectSchHd == 'a'){
                    ?>
                        <a data-toggle="modal" data-target="#Form_DelAllSch" onclick="DelAllSch()" class="btn bg-gradient-danger btn-xs col-12">Delete All</a>
                    <?php
                }
            ?>
        </div>
        <div class="col-sm">
            <?php
                if($StatusProjectSchHd == 'a'){
                    ?>
                        <a data-toggle="modal" data-target="#Form_ImportSch" onclick="ImportSch()" class="btn bg-gradient-success btn-xs col-12">Import Excel</a>
                    <?php
                }
            ?>
        </div>
        <div class="col-sm">
            <?php
                if($StatusProjectSchHd == 'a'){
                    ?>
                        <a href="DocTemp/SchTemplate.xls"><span class="btn bg-gradient-lime btn-xs col-12"><i class="fa-solid fa-download"></i>Draft</span></a>
                        <?php
                }
           ?>
        </div>
    </div>

    <br>

    <!-- CONTENT -->
    <div class="row">
        <div class="col-sm">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">SCHEDULE TABLE</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                <i class="fas fa-expand"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                </div>
                <div class="card-body">
                    <table id="SchList" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th style="width: 10%;">ID</th>
                                <th style="width: 10%;">Date ID</th>
                                <th>Tanggal</th>
                                <th>Rencana Kumulatif (%)</th>
                                <th style="width: 10%;">Action</th>
                            </tr>    
                        </thead>
                        <tbody>
                            <?php 
                                $no = 1;
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                IdSchDt,
                                                                TglSchDt,
                                                                RencanaKumulatif
                                                            FROM
                                                                tr_project_sch_dt
                                                            WHERE
                                                                IdSchHd = '".$IdSchHd."'
                                                            ORDER BY
                                                                TglSchDt
                                                            ");
                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdSchDt = $data_q1['IdSchDt'];
                                    $TglSchDt = $data_q1['TglSchDt'];
                                    $RencanaKumulatif = $data_q1['RencanaKumulatif'];
                                
                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdSchDt; ?></td>
                                            <td><?php echo $TglSchDt; ?></td>
                                            <td><?php echo DateToIndo($TglSchDt); ?></td>
                                            <td><?php echo $RencanaKumulatif; ?></td>
                                            <td>
                                                <?php
                                                    if($StatusProjectSchHd == 'a'){
                                                        ?>
                                                            <a data-toggle="modal" data-target="#Form_EditSch" onclick="EditSch(<?php echo $no; ?>);" class="btn btn-warning btn-xs">Edit</a>
                                                            <a data-toggle="modal" data-target="#Form_DelSch" onclick="DelSch(<?php echo $no; ?>);" class="btn btn-danger btn-xs">Del</a>
                                                        <?php
                                                    }
                                                    else {
                                                        ?>
                                                            <a  class="btn btn-warning btn-xs disabled">Edit</a>
                                                            <a  class="btn btn-danger btn-xs disabled">Del</a>
                                                        <?php
                                                    }
                                                ?>
                                            </td>
                                        </tr>


                                        <input type="number" id="IdSchDt_view-<?php echo $no; ?>" value="<?php echo $IdSchDt; ?>" hidden>
                                        <input type="number" id="RencanaKumulatif_view-<?php echo $no; ?>" value="<?php echo $RencanaKumulatif; ?>" hidden>
                                        <input type="text" id="TglSchDt_view-<?php echo $no; ?>" value="<?php echo DatePendek($TglSchDt); ?>" hidden>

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
</body>
</html>

<!-- table properties -->
    <script>
        $(function() {
            $('#SchList').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "order": [ 2, "asc" ],
            });
        });
    </script>  

<!-- Import dt -->
    <script>
        function ImportSch() {
            $("#PesanError_ImportSch, #BtnReset_ImportSch, #Loading_ImportSch").hide();
            $("#ModalTitle_ImportSch").html("Import data project schedule table");

            var IdProject_View = $("#IdProject_View").val();
            $("#IdProject_FormImportSch").val(IdProject_View).attr("readonly","readonly");

            var IdSchHd_View = $("#IdSchHd_View").val();
            $("#IdSchHd_FormImportSch").val(IdSchHd_View).attr("readonly","readonly");
            
            var NmProject_View = $("#NmProject_View").val();
            $("#NmProject_FormImportSch").val(NmProject_View).attr("readonly","readonly");
         }
    </script>

<!-- Edit Data -->
    <script>
        function EditSch(no) {
            $("#PesanError_EditSch, #BtnReset_EditSch, #Loading_EditSch").hide();
            $("#ModalTitle_EditSch").html("Edit data project schedule table");

            var IdProject_View = $("#IdProject_View").val();
            $("#IdProject_FormEditSch").val(IdProject_View).attr("readonly","readonly");

            var IdSchHd_View = $("#IdSchHd_View").val();
            $("#IdSchHd_FormEditSch").val(IdSchHd_View).attr("readonly","readonly");

            var IdSchDt_view = $("#IdSchDt_view-" + no).val();
            $("#IdSchDt_FormEditSch").val(IdSchDt_view).attr("readonly","readonly");

            var NmProject_View = $("#NmProject_View").val();
            $("#NmProject_FormEditSch").val(NmProject_View).attr("readonly","readonly");

            var RencanaKumulatif_view = $("#RencanaKumulatif_view-" + no).val();
            $("#RencanaKumulatif_FormEditSch").val(RencanaKumulatif_view);

            var TglSchDt_view = $("#TglSchDt_view-" + no).val();
            $("#TglSchDt_FormEditSch").val(TglSchDt_view).attr("readonly","readonly");
         }
    </script>

<!-- ADD Data -->
    <script>
        function AddSch(no) {
            $("#PesanError_AddSch, #BtnReset_AddSch, #Loading_AddSch").hide();
            $("#ModalTitle_AddSch").html("Add data project schedule table");

            var IdProject_View = $("#IdProject_View").val();
            $("#IdProject_FormAddSch").val(IdProject_View).attr("readonly","readonly");

            var IdSchHd_View = $("#IdSchHd_View").val();
            $("#IdSchHd_FormAddSch").val(IdSchHd_View).attr("readonly","readonly");

            var NmProject_View = $("#NmProject_View").val();
            $("#NmProject_FormAddSch").val(NmProject_View).attr("readonly","readonly");

         }
    </script>

<!-- Del Data -->
    <script>
        function DelSch(no) {
            $("#PesanError_DelSch, #BtnReset_DelSch, #Loading_DelSch").hide();
            $("#ModalTitle_DelSch").html("Delete data project schedule table");

            var IdProject_View = $("#IdProject_View").val();
            $("#IdProject_FormDelSch").val(IdProject_View).attr("readonly","readonly");

            var IdSchHd_View = $("#IdSchHd_View").val();
            $("#IdSchHd_FormDelSch").val(IdSchHd_View).attr("readonly","readonly");

            var IdSchDt_view = $("#IdSchDt_view-" + no).val();
            $("#IdSchDt_FormDelSch").val(IdSchDt_view).attr("readonly","readonly");

            var NmProject_View = $("#NmProject_View").val();
            $("#NmProject_FormDelSch").val(NmProject_View).attr("readonly","readonly");

            var RencanaKumulatif_view = $("#RencanaKumulatif_view-" + no).val();
            $("#RencanaKumulatif_FormDelSch").val(RencanaKumulatif_view).attr("readonly","readonly");

            var TglSchDt_view = $("#TglSchDt_view-" + no).val();
            $("#TglSchDt_FormDelSch").val(TglSchDt_view).attr("readonly","readonly");
         }
    </script>

<!-- Del All -->
    <script>
        function DelAllSch() {
            $("#PesanError_DelAllSch, #BtnReset_DelAllSch, #Loading_DelAllSch").hide();
            $("#ModalTitle_DelAllSch").html("Delete All Data");

            var IdProject_View = $("#IdProject_View").val();
            $("#IdProject_FormDelAll").val(IdProject_View).attr("readonly","readonly");

            var IdSchHd_View = $("#IdSchHd_View").val();
            $("#IdSchHd_FormDelAll").val(IdSchHd_View).attr("readonly","readonly");
            
            var NmProject_View = $("#NmProject_View").val();
            $("#NmProject_FormDelAll").val(NmProject_View).attr("readonly","readonly");
         }
    </script>

<!-- Posting -->
    <script>
        function PostSch() {
            $("#PesanError_PostSch, #BtnReset_PostSch, #Loading_PostSch").hide();
            $("#ModalTitle_PostSch").html("Posting Schedule table");

            var IdProject_View = $("#IdProject_View").val();
            $("#IdProject_FormPost").val(IdProject_View).attr("readonly","readonly");

            var IdSchHd_View = $("#IdSchHd_View").val();
            $("#IdSchHd_FormPost").val(IdSchHd_View).attr("readonly","readonly");
            
            var NmProject_View = $("#NmProject_View").val();
            $("#NmProject_FormPost").val(NmProject_View).attr("readonly","readonly");
         }
    </script>

<!-- Approve -->
    <script>
        function ApproveSch() {
            $("#PesanError_ApproveSch, #BtnReset_ApproveSch, #Loading_ApproveSch").hide();
            $("#ModalTitle_ApproveSch").html("Approve Schedule table");

            var IdProject_View = $("#IdProject_View").val();
            $("#IdProject_FormApprove").val(IdProject_View).attr("readonly","readonly");

            var IdSchHd_View = $("#IdSchHd_View").val();
            $("#IdSchHd_FormApprove").val(IdSchHd_View).attr("readonly","readonly");
            
            var NmProject_View = $("#NmProject_View").val();
            $("#NmProject_FormApprove").val(NmProject_View).attr("readonly","readonly");
         }
    </script>