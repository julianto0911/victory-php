<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
    <div class="row">
        <div class='col-sm'>
            <div class="card">
                <div class="card-body">
                    <table id="TableBq" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Bill Of Quantity No</th>
                                <th style="width: 30%;">Project</th>
                                <th>Description</th>
                                <th class="text-center">Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no = 1;
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                    tr_project_bq_hd.IdProjectBqHd,
                                                                    tr_project_bq_hd.IdProject,
                                                                    tr_project.NmProject,
                                                                    tr_project.AlmtProject,
                                                                    tr_project_bq_hd.KetProjectBqHd,
                                                                    tr_project_bq_hd.StatusProjectBqHd
                                                                FROM
                                                                    tr_project_bq_hd,
                                                                    tr_project
                                                                WHERE
                                                                    tr_project_bq_hd.StatusProjectBqHd != 'z' AND
                                                                    tr_project_bq_hd.IdProject = tr_project.IdProject
                                                            ");
                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdProjectBqHd = $data_q1['IdProjectBqHd'];
                                    $IdProject = $data_q1['IdProject'];
                                    $NmProject = $data_q1['NmProject'];
                                    $AlmtProject = $data_q1['AlmtProject'];
                                    $KetProjectBqHd = $data_q1['KetProjectBqHd'];
                                    $StatusProjectBqHd = $data_q1['StatusProjectBqHd'];

                                    if($StatusProjectBqHd == 'a'){
                                        $StatusProjectBqHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Posting';
                                    }
                                    else if($StatusProjectBqHd == 'b'){
                                        $StatusProjectBqHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Approval';
                                    }
                                    else if($StatusProjectBqHd == 'c'){
                                        $StatusProjectBqHd_Table = '<i class="fa-solid fa-lock text-danger"></i> BQ Locked';
                                    }
                       
                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdProjectBqHd; ?></td>
                                            <td>
                                                <?php echo $NmProject; ?><br>
                                                <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                                            </td>
                                            <td><?php echo $KetProjectBqHd; ?></td>
                                            <td class="text-center"><?php echo $StatusProjectBqHd_Table; ?></td>
                                            <td>
                                                <a href="media?page=c102&<?php echo ('detail_1='.$IdProject.'&detail_2='.$IdProjectBqHd); ?>"><span class="btn btn-info btn-xs">Setup</span></a>

                                                <?php
                                                    if($StatusProjectBqHd == 'a'){
                                                        if(in_array('34_y',$ValidasiInput)){
                                                            ?>
                                                                <a data-toggle="modal" data-target="#Form_EditBq" onclick="EditBq(<?php echo $no; ?>);" class="btn btn-warning btn-xs">Edit</a>
                                                                <a data-toggle="modal" data-target="#Form_DelBq" onclick="DelBq(<?php echo $no; ?>);" class="btn btn-danger btn-xs">Del</a>
                                                            <?php
                                                        }
                                                        else {
                                                            ?>
                                                                <span class="btn btn-warning btn-xs disabled">Edit</span>
                                                                <span class="btn btn-danger btn-xs disabled">Del</span>
                                                            <?php
                                                        }
                                                    }
                                                    else {
                                                        ?>
                                                            <span class="btn btn-warning btn-xs disabled">Edit</span>
                                                            <span class="btn btn-danger btn-xs disabled">Del</span>
                                                        <?php
                                                    }
                                                ?>
                                                
                                                


                                                


                                            </td>
                                        </tr>

                                        <input type="text" id="IdProjectBqHd_view-<?php echo $no; ?>" value="<?php echo $IdProjectBqHd; ?>" hidden>
                                        <input type="number" id="IdProject_view-<?php echo $no; ?>" value="<?php echo $IdProject; ?>" hidden>
                                        <input type="text" id="NmProject_view-<?php echo $no; ?>" value="<?php echo $NmProject; ?>" hidden>
                                        <input type="text" id="KetProjectBqHd_view-<?php echo $no; ?>" value="<?php echo $KetProjectBqHd; ?>" hidden>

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

    <!-- table properties -->
        <script>
            $(function() {
                $('#TableBq').DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                    "responsive": true,
                });
            });
        </script> 

    <!-- edit form --->
        <script>
            function EditBq(no) {
                $("#PesanError_EditBq, #BtnReset_EditBq, #Loading_EditBq").hide();
                $("#ModalTitle_EditBq").html("Edit Bill Of Quantity");

                var IdProjectBqHd_view = $("#IdProjectBqHd_view-" + no).val();
                $("#IdProjectBqHd_FormEdit").val(IdProjectBqHd_view).attr("readonly","readonly");
                
                var IdProject_view = $("#IdProject_view-" + no).val();
                $("#IdProject_FormEdit").val(IdProject_view).attr("readonly","readonly");

                var KetProjectBqHd_view = $("#KetProjectBqHd_view-" + no).val();
                $("#KetProjectBqHd_FormEdit").val(KetProjectBqHd_view);

            }
        </script>

    <!-- edit form --->
        <script>
            function DelBq(no) {
                $("#PesanError_DelBq, #BtnReset_DelBq, #Loading_DelBq").hide();
                $("#ModalTitle_DelBq").html("Delete Bill Of Quantity");

                var IdProjectBqHd_view = $("#IdProjectBqHd_view-" + no).val();
                $("#IdProjectBqHd_FormDel").val(IdProjectBqHd_view).attr("readonly","readonly");
                
                var IdProject_view = $("#IdProject_view-" + no).val();
                $("#IdProject_FormDel").val(IdProject_view).attr("readonly","readonly");

                 var NmProject_view = $("#NmProject_view-" + no).val();
                $("#NmProject_FormDel").val(NmProject_view).attr("readonly","readonly");

                var KetProjectBqHd_view = $("#KetProjectBqHd_view-" + no).val();
                $("#KetProjectBqHd_FormDel").val(KetProjectBqHd_view);

            }
        </script>




</body>
</html>