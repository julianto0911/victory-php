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
                                <th style="width: 25%;">Project</th>
                                <th style="width: 25%;">Customer</th>
                                <th>Type</th>
                                <th>Start</th>
                                <th>Finish</th>
                                <th class = 'text-center'>Status</th>
                                <th class = 'text-center'>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no=1;
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                tr_project.IdProject,
                                                                tr_project.NmProject,
                                                                ms_project_type.NmMsProjectType,
                                                                tr_project.AlmtProject,
                                                                tr_project.TglMulaiProject,
                                                                tr_project.TglSelesaiProject,
                                                                tr_project.StatusProject,
                                                                tr_project.LastUpdateBy,
                                                                tr_project.LastUpdateDate,
                                                                ms_customer.IdCustomer,
                                                                ms_customer.NmCustomer,
                                                                ms_customer.AlmtCust
                                                            FROM
                                                                tr_project,
                                                                ms_project_type,
                                                                ms_customer
                                                            WHERE
                                                                tr_project.IdMsProjectType = ms_project_type.IdMsProjectType AND
                                                                ms_customer.IdCustomer = tr_project.IdCustomer
                                                    ");
                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdProject = $data_q1['IdProject'];
                                    $NmProject  = $data_q1['NmProject'];
                                    $NmMsProjectType = $data_q1['NmMsProjectType'];
                                    $AlmtProject = $data_q1['AlmtProject'];
                                    $StatusProject = $data_q1['StatusProject'];
                                    $TglMulaiProject = $data_q1['TglMulaiProject'];
                                    $TglSelesaiProject = $data_q1['TglSelesaiProject'];
                                    $LastUpdateBy = $data_q1['LastUpdateBy'];
                                    $LastUpdateDate = $data_q1['LastUpdateDate'];

                                    if($StatusProject == 'a'){
                                        $StatusProject_Table = '<span class="badge badge-success col-12">On Progress</span>';
                                    }
                                    else if($StatusProject == 'b'){
                                        $StatusProject_Table = '<span class="badge badge-danger col-12">Finished</span>';
                                    }
                                    else if($StatusProject == 'c'){
                                        $StatusProject_Table = '<span class="badge badge-secondary col-12">Canceled</span>';
                                    }

                                    //customer
                                    $IdCustomer = $data_q1['IdCustomer'];
                                    $NmCustomer = $data_q1['NmCustomer'];
                                    $AlmtCust = $data_q1['AlmtCust'];

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdProject; ?></td>
                                            <td>
                                                <?php echo $NmProject; ?>
                                                <br>
                                                <i class = 'text-muted'><?php echo $AlmtProject; ?></i>
                                            </td>
                                            <td>
                                                <?php echo $IdCustomer; ?><br>
                                                <?php echo $NmCustomer; ?><br>
                                                <quote class="text-muted"><?php echo $AlmtCust; ?></quote>

                                            </td>
                                            <td><?php echo $NmMsProjectType; ?></td>
                                            <td><?php echo datetoindo($TglMulaiProject); ?></td>
                                            <td><?php echo datetoindo($TglSelesaiProject); ?></td>
                                            <td><?php echo $StatusProject_Table; ?></td>
                                            <td class = 'text-center'> 
                                                <?php
                                                    if(in_array('3_y',$ValidasiInput)){
                                                        ?>
                                                            <a data-toggle="modal" data-target="#Form_EditProject" onclick="EditProject(<?php echo $no; ?>);"><span class="btn btn-warning btn-xs">Edit</span></a>
                                                            <a data-toggle="modal" data-target="#Form_DeleteProject" onclick="DeleteProject(<?php echo $no; ?>);"><span class="btn btn-danger btn-xs">Del</span></a>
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
