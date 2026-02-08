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
                    <table id="TableSch" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Schedule No</th>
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
                                                                    tr_project_sch_hd.IdSchHd,
                                                                    tr_project_sch_hd.IdProject,
                                                                    tr_project_sch_hd.KetProjectSchHd,
                                                                    tr_project_sch_hd.StatusProjectSchHd,
                                                                    tr_project.NmProject
                                                                FROM
                                                                    tr_project_sch_hd,
                                                                    tr_project
                                                                WHERE
                                                                    tr_project_sch_hd.StatusProjectSchHd != 'z' AND
                                                                    tr_project_sch_hd.IdProject = tr_project.IdProject
                                                            ");
                                                            
                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdSchHd = $data_q1['IdSchHd'];
                                    $IdProject = $data_q1['IdProject'];
                                    $NmProject = $data_q1['NmProject'];
                                    $KetProjectSchHd = $data_q1['KetProjectSchHd'];
                                    $StatusProjectSchHd = $data_q1['StatusProjectSchHd'];

                                    if($StatusProjectSchHd == 'a'){
                                        $StatusProjectSchHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Posting';
                                    }
                                    else if($StatusProjectSchHd == 'b'){
                                        $StatusProjectSchHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Approval';
                                    }
                                    else if($StatusProjectSchHd == 'c'){
                                        $StatusProjectSchHd_Table = '<i class="fa-solid fa-lock text-danger"></i> Schedule Locked';
                                    }

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdSchHd; ?></td>
                                            <td><?php echo $NmProject; ?></td>
                                            <td><?php echo $KetProjectSchHd; ?></td>
                                            <td><?php echo $StatusProjectSchHd_Table; ?></td>
                                            <td>
                                                <a href="media?page=c104&<?php echo ('detail_1='.$IdProject.'&detail_2='.$IdSchHd); ?>"><span class="btn btn-info btn-xs">Setup</span></a>
                                                <?php   
                                                    if($StatusProjectSchHd == 'a'){
                                                        ?>
                                                            <a data-toggle="modal" data-target="#Form_DelSchHd" onclick="DelSchHd(<?php echo $no; ?>);" class="btn btn-danger btn-xs">Del</a>
                                                        <?php
                                                    }
                                                    else {
                                                        ?>
                                                            <a class="btn btn-danger btn-xs disabled">Del</a>
                                                        <?php
                                                    }
                                                ?>
                                            </td>
                                        </tr>

                                        <input type="number" id="IdProject_ViewHd-<?php echo $no; ?>" value="<?php echo $IdProject; ?>" hidden> 
                                        <input type="text" id="IdSchHd_ViewHd-<?php echo $no; ?>" value="<?php echo $IdSchHd; ?>" hidden> 
                                        <input type="text" id="KetProjectSchHd_ViewHd-<?php echo $no; ?>" value="<?php echo $KetProjectSchHd; ?>" hidden> 
                                        <input type="text" id="NmProject_ViewHd-<?php echo $no; ?>" value="<?php echo $NmProject; ?>" hidden> 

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
            $('#TableSch').DataTable({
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

<!-- delete schedule header -->
    <script>
        function DelSchHd(no) {
            $("#PesanError_DelSchHd, #BtnReset_DelSchHd, #Loading_DelSchHd").hide();
            $("#ModalTitle_DelSchHd").html("Delete Schedule table");

            var IdProject_ViewHd = $("#IdProject_ViewHd-" + no).val();
            $("#IdProject_FormDelSchHd").val(IdProject_ViewHd).attr("readonly","readonly");

            var IdSchHd_ViewHd = $("#IdSchHd_ViewHd-"  + no).val();
            $("#IdSchHd_FormDelSchHd").val(IdSchHd_ViewHd).attr("readonly","readonly");
            
            var KetProjectSchHd_ViewHd = $("#KetProjectSchHd_ViewHd-"  + no).val();
            $("#KetProjectSchHd_FormDelSchHd").val(KetProjectSchHd_ViewHd).attr("readonly","readonly");

            var NmProject_ViewHd = $("#NmProject_ViewHd-"  + no).val();
            $("#NmProject_FormDelSchHd").val(NmProject_ViewHd).attr("readonly","readonly");
         }
    </script>