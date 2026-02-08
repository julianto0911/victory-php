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
                    <table id="example2" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Doc No</th>
                                <th style="width:25%">Project</th>
                                <th style="width:20%">Keterangan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no=1;
                                $q1 = mysqli_query($koneksi,"SELECT 
                                                                    tr_project_rap_hd.IdTrRapHd,
                                                                    tr_project_rap_hd.IdProject,
                                                                    tr_project.NmProject,
                                                                    tr_project.AlmtProject,
                                                                    tr_project_rap_hd.KetTrRapHd,
                                                                    tr_project_rap_hd.StatusTrRapHd,
                                                                    tr_project_rap_hd.lastUpdateBy,
                                                                    tr_project_rap_hd.LastUpdateDate
                                                                FROM
                                                                    tr_project_rap_hd,
                                                                    tr_project
                                                                WHERE
                                                                    tr_project_rap_hd.IdProject = tr_project.IdProject
                                                                order by
                                                                    tr_project_rap_hd.StatusTrRapHd
                                                                ");
                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdTrRapHd = $data_q1['IdTrRapHd'];
                                    $NmProject = $data_q1['NmProject'];
                                    $IdProject  = $data_q1['IdProject'];
                                    $AlmtProject  = $data_q1['AlmtProject'];
                                    $KetTrRapHd = $data_q1['KetTrRapHd'];
                                    $StatusTrRapHd = $data_q1['StatusTrRapHd'];
                                    $lastUpdateBy = $data_q1['lastUpdateBy'];
                                    $LastUpdateDate = $data_q1['LastUpdateDate'];

                                    if($StatusTrRapHd == 'a'){
                                        $StatusTrRapHd_table = '<span class = "badge badge-info col-12">Inputting</span>';
                                    }
                                    else if($StatusTrRapHd == 'b'){
                                        $StatusTrRapHd_table = '<span class = "badge badge-warning col-12">Waiting for posting</span>';
                                    }
                                    else if($StatusTrRapHd == 'c'){
                                        $StatusTrRapHd_table = '<span class = "badge badge-danger col-12">Waiting for Approval</span>';
                                    }
                                    else if($StatusTrRapHd == 'd'){
                                        $StatusTrRapHd_table = '<span class = "badge badge-success col-12">Locked</span>';
                                    }
                                    else if($StatusTrRapHd == 'e'){
                                        $StatusTrRapHd_table = '<span class = "badge badge-purple col-12">Completed</span>';
                                    }

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdTrRapHd; ?></td>
                                            <td>
                                                <?php echo strtoupper($NmProject).'<br><i class = "text-warning">'.$AlmtProject.'</i>'; ?>
                                            </td>
                                            <td><?php echo $KetTrRapHd; ?></td>
                                            <td><?php echo $StatusTrRapHd_table; ?></td>
                                            <td> 
                                                <a href="media?page=c111&<?php echo ('detail_1='.$IdTrRapHd.'&TabWindow=0'); ?>" class="btn btn-info btn-xs">View</a>

                                                <?php
                                                    if($StatusTrRapHd == 'a'){
                                                        if(in_array('6_y',$ValidasiInput)){
                                                            ?>                                                          
                                                                <a data-toggle="modal" data-target="#Form_EditRapList" onclick="EditRapList(<?php echo $no; ?>);" class="btn btn-warning btn-xs">Edit</a>
                                                                <a data-toggle="modal" data-target="#Form_DeleteRapList" onclick="DeleteRapList(<?php echo $no; ?>);" class="btn btn-danger btn-xs">Del</a>
                                                            <?php
                                                        }

                                                    }
                                                    else if($StatusTrRapHd == 'b'){
                                                        if(in_array('6_y',$ValidasiPost)){
                                                            ?>
                                                                <a data-toggle="modal" data-target="#Form_PostingRapList" onclick="PostingRapList(<?php echo $no; ?>);" class="btn bg-fuchsia btn-xs">Post</a>
                                                            <?php
                                                        }
                                                    }
                                                    else if($StatusTrRapHd == 'c'){
                                                        if(in_array('6_y',$ValidasiApprove)){
                                                            ?>
                                                                <a data-toggle="modal" data-target="#Form_ApprRapList" onclick="AppRapList(<?php echo $no; ?>);" class="btn btn-success btn-xs">Aprv</a>
                                                            <?php
                                                        }
                                                    }
                                                ?>
                                                
                                            </td>
                                        </tr>

                                        <input type='text' id='IdTrRapHdView-<?php echo $no; ?>' value="<?php echo $IdTrRapHd; ?>" hidden>
                                        <input type='text' id='NmProjectView-<?php echo $no; ?>' value="<?php echo $NmProject; ?>"  hidden>
                                        <input type='text' id='AlmtProjectView-<?php echo $no; ?>' value="<?php echo $AlmtProject; ?>"  hidden>
                                        <input type='text' id='IdProjectView-<?php echo $no; ?>' value="<?php echo $IdProject; ?>" hidden>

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
            $('#example2').DataTable({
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

<!-- posting -->
    <script>
        function PostingRapList(no) {
            $("#PesanError_PostingRapList, #BtnReset_PostingRapList, #Loading_PostingRapList").hide();
            $("#ModalTitle_PostingRapList").html("Posting RAP");

            var IdTrRapHdView = $("#IdTrRapHdView-" + no).val();
            $("#IdTrRapHd_PostingForm").val(IdTrRapHdView).attr("readonly","readonly");

            var NmProjectView = $("#NmProjectView-" + no).val();
            $("#NmProjectView_PostingForm").val(NmProjectView).attr("readonly","readonly");

            var AlmtProjectView = $("#AlmtProjectView-" + no).val();
            $("#AlmtProjectView_PostingForm").val(AlmtProjectView).attr("readonly","readonly");
            
            var IdProjectView = $("#IdProjectView-" + no).val();
            $("#IdProjectView_PostingForm").val(IdProjectView).attr("readonly","readonly");

        }
    </script>

<!-- approved -->
    <script>
        function AppRapList(no) {
            $("#PesanError_AppRapList, #BtnReset_AppRapList, #Loading_AppRapList").hide();
            $("#ModalTitle_AppRapList").html("Approval RAP");

            var IdTrRapHdView = $("#IdTrRapHdView-" + no).val();
            $("#IdTrRapHd_AppForm").val(IdTrRapHdView).attr("readonly","readonly");

            var NmProjectView = $("#NmProjectView-" + no).val();
            $("#NmProjectView_AppForm").val(NmProjectView).attr("readonly","readonly");

            var AlmtProjectView = $("#AlmtProjectView-" + no).val();
            $("#AlmtProjectView_AppForm").val(AlmtProjectView).attr("readonly","readonly");
            
            var IdProjectView = $("#IdProjectView-" + no).val();
            $("#IdProjectView_AppForm").val(IdProjectView).attr("readonly","readonly");

        }
    </script>
                    