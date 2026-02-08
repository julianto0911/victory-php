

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
                    <table id="Table-Tc" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>ID</th>
                                <th>Type Of Document</th>
                                <th style="width: 50%;">Term and Conditions</th>
                                <th class="text-center">Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no=1;
                                
                                foreach($docs as $doc){
                                    $IdTermCondDt = $doc['id'];
                                    $IdMsDoc = $doc['id_ms_doc'];
                                    $NmMsDoc = $doc['doc_category'];
                                    $NmTermCondDt = $doc['doc_name'];
                                    $StatusTermCondDt = $doc['status'];

                                    $StatusTermCondDt_table = '<span class="badge badge-danger text-xs col-12">Passive</span>';
                                    if($StatusTermCondDt == 'y'){
                                        $StatusTermCondDt_table = '<span class="badge badge-success text-xs col-12">Active</span>';
                                    }

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdTermCondDt; ?></td>
                                            <td><?php echo $NmMsDoc; ?></td>
                                            <td><?php echo $NmTermCondDt; ?></td>
                                            <td><?php echo $StatusTermCondDt_table; ?></td>
                                            <td>
                                                <?php
                                                    if(in_array('19_y',$ValidasiInput)){
                                                        ?>
                                                            <a data-toggle="modal" data-target="#Form_EditTc" onclick="EditTc(<?php echo $no; ?>);" class="btn btn-warning btn-xs">Edit</a>
                                                            <a data-toggle="modal" data-target="#Form_DelTc" onclick="DelTc(<?php echo $no; ?>);" class="btn btn-danger btn-xs disabled">Del</a>
                                                        <?php
                                                    }
                                                    else {
                                                        ?>
                                                            <a class="btn btn-warning btn-xs disabled">Edit</a>
                                                            <a class="btn btn-danger btn-xs disabled">Del</a>
                                                        <?php
                                                    }
                                                ?>
                                                <input type="hidden" id="IdTermCondDt_view-<?php echo $no; ?>" value="<?php echo $IdTermCondDt; ?>">
                                                <input type="hidden" id="IdMsDoc_view-<?php echo $no; ?>" value="<?php echo $IdMsDoc; ?>">
                                                <input type="hidden" id="StatusTermCondDt_view-<?php echo $no; ?>" value="<?php echo $StatusTermCondDt; ?>">
                                                <input type="hidden" id="NmTermCondDt_view-<?php echo $no; ?>" value="<?php echo htmlspecialchars($NmTermCondDt, ENT_QUOTES, 'UTF-8'); ?>">
                                    
                                            </td>
                                        </tr>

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

<!--  table properties --->
    <script>
        $(function() {
            $('#Table-Tc').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "order": [2, "asc" ],
            });
        });
    </script>

<!-- edit tc -->
    <script>
        function EditTc(no) {
            console.log(no);
            console.log($("#IdTermCondDt_view-" + no).val());
            console.log($("#StatusTermCondDt_view-" + no).val());
            console.log($("#IdMsDoc_view-" + no).val());
            console.log($("#NmTermCondDt_view-" + no).val());
            $("#PesanError_EditTc, #BtnReset_EditTc, #Loading_EditTc").hide();
            $("#ModalTitle_EditTc").html("Edit Terms and Conditions");

            var IdTermCondDt_view = $("#IdTermCondDt_view-" + no).val();
            $("#IdTermCondDt_FormEdit").val(IdTermCondDt_view).attr("readonly","readonly");

            var StatusTermCondDt_view = $("#StatusTermCondDt_view-" + no).val();
            $("#StatusTermCondDt_FormEdit").val(StatusTermCondDt_view);

            var IdMsDoc_view = $("#IdMsDoc_view-" + no).val();
            $("#IdMsDoc_FormEdit").val(IdMsDoc_view).select2();

            var NmTermCondDt_view = $("#NmTermCondDt_view-" + no).val();
            $("#NmTermCondDt_FormEdit").summernote("code", NmTermCondDt_view);
        }
    </script>