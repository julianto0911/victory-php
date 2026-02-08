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
                                <th>Project</th>
                                <th>Document</th>
                                <th>File</th>
                                <th>Keterangan</th>
                                <th class = 'text-center'>Status</th>
                                <th class = 'text-center'>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no=1;
                                $q1 = mysqli_query($koneksi,"SELECT 
                                                                    tr_project_doc.IdTrProjectDoc,
                                                                    tr_project_doc.IdProject,
                                                                    tr_project.NmProject,
                                                                    tr_project_doc.IdMsDoc,
                                                                    ms_project_documentations.NmMsDoc,
                                                                    tr_project_doc.FileTrProjectDoc,
                                                                    tr_project_doc.KetTrProjectDoc,
                                                                    tr_project_doc.StatusTrProjectDoc,
                                                                    tr_project_doc.LastUpdateBy,
                                                                    tr_project_doc.LastUpdateDate
                                                                FROM
                                                                    tr_project_doc,
                                                                    tr_project,
                                                                    ms_project_documentations
                                                                WHERE
                                                                    tr_project_doc.IdProject = tr_project.IdProject AND
                                                                    tr_project_doc.IdMsDoc = ms_project_documentations.IdMsDoc
                                                            ");

                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdTrProjectDoc = $data_q1['IdTrProjectDoc'];
                                    $IdProject  = $data_q1['IdProject'];
                                    $NmProject = $data_q1['NmProject'];
                                    $NmMsDoc = $data_q1['NmMsDoc'];
                                    $KetTrProjectDoc = $data_q1['KetTrProjectDoc'];
                                    $StatusTrProjectDoc = $data_q1['StatusTrProjectDoc'];
                                    $FileTrProjectDoc = $data_q1['FileTrProjectDoc'];
                                    $LastUpdateBy = $data_q1['LastUpdateBy'];
                                    $LastUpdateDate = $data_q1['LastUpdateDate'];

                                    if($StatusTrProjectDoc == 'y'){
                                        $StatusTrProjectDoc_table = '<span class = "badge badge-success col-12 text-xs">Active</span>';
                                    }
                                    else {
                                        $StatusTrProjectDoc_table = '<span class = "badge badge-danger col-12"  text-xs>Passive</span>';
                                    }

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $NmProject; ?></td>
                                            <td><?php echo $NmMsDoc; ?></td>
                                            <td><i class="fa-solid fa-computer-mouse"></i> <a href="UploadFile/ProjectDocument/<?php echo $IdProject; ?>/<?php echo $FileTrProjectDoc; ?>" target="new" class="text-info"><?php echo $FileTrProjectDoc; ?> </a></td>
                                            <td><?php echo $KetTrProjectDoc; ?></td>
                                            <td><?php echo $StatusTrProjectDoc_table; ?></td>
                                            <td class = 'text-center align-middle'> 
                                                <?php
                                                    if(in_array('5_y',$ValidasiInput)){
                                                        ?>
                                                            <a data-toggle="modal" data-target="#Form_EditTrDoc" onclick="EditTrDoc(<?php echo $no; ?>);"><span class="btn btn-warning btn-xs">Edit</span></a>
                                                            <a data-toggle="modal" data-target="#Form_DeleteTrDoc" onclick="DeleteTrDoc(<?php echo $no; ?>);"><span class="btn btn-danger btn-xs">Del</span></a>
                                                        <?php
                                                    }
                                                    else{
                                                        ?>
                                                            <span class="btn btn-warning btn-xs disabled">Edit</span>
                                                            <span class="btn btn-danger btn-xs disabled">Del</span>
                                                        <?php
                                                    }
                                                ?>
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