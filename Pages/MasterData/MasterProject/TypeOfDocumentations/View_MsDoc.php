<?php 
require_once __DIR__ . '/../../../../API/ProjectApi.php';
$data = ProjectApi::apiGetDocumentations();
$documentations = $data['data'];

?>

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
                                <th>ID</th>
                                <th>Document Type</th>
                                <th>Description</th>
                                <th class="text-center">Status</th>
                                <th class = 'text-center'>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no=1;
                                foreach($documentations as $doc){ 
                                    $IdMsDoc = $doc['id'];
                                    $NmMsDoc = $doc['name'];
                                    $KetMsDoc = $doc['description'];
                                    $StatusMsDoc = $doc['status'];
                                    $LastUpdateBy = $doc['last_update_by'];
                                    $LastUpdateDate = $doc['last_update_date'];

                                    if($StatusMsDoc == 'y'){
                                        $StatusMsDoc_table = '<span class = "badge badge-success col-12">Aktive</span>';
                                    }
                                    else {
                                        $StatusMsDoc_table = '<span class = "badge badge-danger col-12">Pasive</span>';
                                    }

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdMsDoc; ?></td>
                                            <td><?php echo $NmMsDoc; ?></td>
                                            <td class="text-wrap"><?php echo $KetMsDoc; ?></td>
                                            <td><?php echo $StatusMsDoc_table; ?></td>
                                            <td class = 'text-center align-middle' style="min-width: 100px;">
                                                <?php
                                                    if(in_array("4_y",$ValidasiInput)){
                                                        ?>
                                                            <a data-toggle="modal" data-target="#Form_EditMsDoc" onclick="EditMsDoc(<?php echo $no; ?>);"><span class="btn btn-warning btn-xs">Edit</a>
                                                            <a data-toggle="modal" data-target="#Form_DeleteMsDoc" onclick="DeleteMsDoc(<?php echo $no; ?>);"><span class="btn btn-danger btn-xs disabled">Del</a>
                                                        <?php
                                                    }
                                                    else{
                                                        ?>
                                                            <a><span class="btn btn-warning btn-xs disabled">Edit</a>
                                                            <a><span class="btn btn-danger btn-xs disabled">Del</a>
                                                        <?php
                                                    }
                                                ?>
                                            </td>
                                        </tr>

                                        <input type="number" id="IdMsDoc_view-<?php echo $no; ?>" value="<?php echo $IdMsDoc; ?>" hidden>
                                        <input type="text" id="NmMsDoc_view-<?php echo $no; ?>" value="<?php echo $NmMsDoc; ?>" hidden>
                                        <input type="text" id="KetMsDoc_view-<?php echo $no; ?>" value="<?php echo $KetMsDoc; ?>" hidden>
                                        <input type="text" id="StatusMsDoc_view-<?php echo $no; ?>" value="<?php echo $StatusMsDoc; ?>" hidden>
 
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
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "order": [ 1, "asc" ],
            });
        });
    </script>

<!-- edit -->
    <script>
        function EditMsDoc(no) {
            $("#PesanError_EditMsDoc, #BtnReset_EditMsDoc, #Loading_EditMsDoc").hide();
            $("#ModalTitle_EditMsDoc").html("Edit type of documentation");

            var IdMsDoc_view = $("#IdMsDoc_view-" + no).val();
            $("#IdMsDoc_FormEdit").val(IdMsDoc_view).attr("readonly","readonly");

            var NmMsDoc_view = $("#NmMsDoc_view-" + no).val();
            $("#NmMsDoc_FormEdit").val(NmMsDoc_view);
            
            var KetMsDoc_view = $("#KetMsDoc_view-" + no).val();
            $("#KetMsDoc_FormEdit").val(KetMsDoc_view);

            var StatusMsDoc_view = $("#StatusMsDoc_view-" + no).val();
            $("#StatusMsDoc_FormEdit").val(StatusMsDoc_view);
        }
    </script>
