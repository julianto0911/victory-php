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
                    <table id="example2" class="table table-bordered table-hover" style="width:100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>COA Code</th>
                                <th>COA Name</th>
                                <th>Coa Header</th>
                                <th>Descriptions</th>
                                <th class = 'text-center'>Status</th>
                                <th class = 'text-center'>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no=1; 

                                foreach($coaDetail as $item){
                                    $KdMsCoaProjectDt = $item['id'];
                                    $NmMsCoaProjectDt = $item['detail_name'];
                                    $KetMsCoaProjectDt = $item['description'];
                                    $StatusMsCoaProjectDt = $item['status'];
                                    $LastUpdateBy = $item['last_update_by'];
                                    $LastUpdateDate = $item['last_update_date'];
                                    $KdMsCoaProjectHd = $item['master_id'];
                                    $NmMsCoaProjectHd = $item['master_name']; 

                                    if($StatusMsCoaProjectDt == 'y'){
                                        $StatusMsCoaProjectDt_Kata =  "<span class = 'badge badge-success col-12'>Active</span>";
                                    }
                                    else if($StatusMsCoaProjectDt == 'n'){
                                        $StatusMsCoaProjectDt_Kata =  "<span class = 'badge badge-danger'>Passive</span>";
                                    }
                                
                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $KdMsCoaProjectDt; ?></td>
                                            <td><?php echo $NmMsCoaProjectDt; ?></td>
                                            <td><?php echo $NmMsCoaProjectHd; ?></td>
                                            <td><?php echo $KetMsCoaProjectDt; ?></td>
                                            <td  class = 'text-center'><?php echo $StatusMsCoaProjectDt_Kata; ?></td>
                                            <td class = 'text-center align-middle'> 
                                                <?php
                                                    if(in_array('2_y',$ValidasiInput)){
                                                        ?>
                                                            <a data-toggle="modal" data-target="#Form_EditCoaProject" onclick="Edit_CoaProject(<?php echo $no; ?>);"><span class="btn btn-warning btn-xs">Edit</span></a>
                                                            <!--<a data-toggle="modal" data-target="#Form_DelCoaProject" onclick="DelCoaProject(<?php echo $no; ?>);"><span class="btn btn-danger btn-xs disabled">Del</span></a>-->
                                                            
                                                        <?php
                                                    }
                                                    else{
                                                        ?>
                                                            <a><span class="btn btn-warning btn-xs disabled">Edit</span></a>
                                                            <a><span class="btn btn-danger btn-xs disabled">Del</span></a>
                                                        <?php
                                                    }
                                                ?>                                       
                                            </td>
                                        </tr>

                                        <input type = 'text' id='StatusMsCoaProjectDt_view-<?php echo $no; ?>' value='<?php echo $StatusMsCoaProjectDt; ?>' readonly hidden>
                                        <input type = 'text' id='NmMsCoaProjectHd_view-<?php echo $no; ?>' value='<?php echo $KdMsCoaProjectHd.' . '.$NmMsCoaProjectHd; ?>' readonly hidden>
                                        <input type = 'number' id='KdMsCoaProjectDt_view-<?php echo $no; ?>' value='<?php echo $KdMsCoaProjectDt; ?>' readonly hidden>

                                        <input type = 'text' id='NmMsCoaProjectDt_view-<?php echo $no; ?>' value='<?php echo $NmMsCoaProjectDt; ?>' readonly hidden>
                                        <input type = 'text' id='KetMsCoaProjectDt_view-<?php echo $no; ?>' value='<?php echo $KetMsCoaProjectDt; ?>' readonly hidden>
                                        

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
                "order": [[ 1, "asc" ]],
            });
        });
    </script>

<!-- edit coa-->
    <script>
        function Edit_CoaProject(no) {
            $("#PesanError_EditCoaProject, #BtnReset_EditCoaProject, #Loading_EditCoaProject").hide();
            $("#ModalTitle_EditCoaProject").html("Update Project Chart Of Account </i>");

            var StatusMsCoaProjectDt_view = $("#StatusMsCoaProjectDt_view-" + no).val();
            $("#StatusMsCoaProjectDt_form").val(StatusMsCoaProjectDt_view);

            var NmMsCoaProjectHd_view = $("#NmMsCoaProjectHd_view-" + no).val();
            $("#NmMsCoaProjectHd_form").val(NmMsCoaProjectHd_view).attr("readonly","readonly");

            var KdMsCoaProjectDt_view = $("#KdMsCoaProjectDt_view-" + no).val();
            $("#KdMsCoaProjectDt_form").val(KdMsCoaProjectDt_view).attr("readonly","readonly");

            var KetMsCoaProjectDt_view = $("#KetMsCoaProjectDt_view-" + no).val();
            $("#KetMsCoaProjectDt_form").val(KetMsCoaProjectDt_view);

            var NmMsCoaProjectDt_view = $("#NmMsCoaProjectDt_view-" + no).val();
            $("#NmMsCoaProjectDt_form").val(NmMsCoaProjectDt_view);

        }
    </script>

<!-- Del coa-->
    <script>
        function DelCoaProject(no) {
            $("#PesanError_DelCoaProject, #BtnReset_DelCoaProject, #Loading_DelCoaProject").hide();
            $("#ModalTitle_DelCoaProject").html("Delete Project Chart Of Account </i>");

            var StatusMsCoaProjectDt_view = $("#StatusMsCoaProjectDt_view-" + no).val();
            $("#StatusMsCoaProjectDt_FormDel").val(StatusMsCoaProjectDt_view);

            var NmMsCoaProjectHd_view = $("#NmMsCoaProjectHd_view-" + no).val();
            $("#NmMsCoaProjectHd_FormDel").val(NmMsCoaProjectHd_view).attr("readonly","readonly");

            var KdMsCoaProjectDt_view = $("#KdMsCoaProjectDt_view-" + no).val();
            $("#KdMsCoaProjectDt_FormDel").val(KdMsCoaProjectDt_view).attr("readonly","readonly");

            var KetMsCoaProjectDt_view = $("#KetMsCoaProjectDt_view-" + no).val();
            $("#KetMsCoaProjectDt_FormDel").val(KetMsCoaProjectDt_view).attr("readonly","readonly");

            var NmMsCoaProjectDt_view = $("#NmMsCoaProjectDt_view-" + no).val();
            $("#NmMsCoaProjectDt_FormDel").val(NmMsCoaProjectDt_view).attr("readonly","readonly");

        }
    </script>
