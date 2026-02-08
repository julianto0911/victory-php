<div class="row">
    <div class="col-sm">
        <table class="table table-hover table-bordered" id="example1" style="width: 100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Reg ID</th>
                    <th>Name</th>
                    <th>Nik/Passport</th>
                    <th>Gender</th>
                    <th>Birthdate</th>
                    <th>Apply Date</th>
                    <th>Posision</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                
                /*
                $q1 = mysqli_query($koneksi, "SELECT
                                                    payroll_ms_employee.IdEmployee,
                                                    payroll_ms_employee.NmEmployee,
                                                    payroll_ms_employee.StatusEmployee,
                                                    payroll_ms_employee.Gender,
                                                    payroll_ms_employee.BirthDate,
                                                    payroll_ms_employee.IdNumber,
                                                    payroll_ms_employee.LastUpdateDate,
                                                    ms_duty.NmDuty
                                                FROM
                                                    payroll_ms_employee
                                                    JOIN payroll_ms_employee_job ON payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee
                                                    JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                                WHERE
                                                    payroll_ms_employee.StatusInputan = 'd' AND
                                                    payroll_ms_employee.IdProject = '$IdProjectDefault'
                                                ");
                */                                
                 
                $q1 = mysqli_query($koneksi, "SELECT
                                                    payroll_ms_employee.IdEmployee,
                                                    payroll_ms_employee.NmEmployee,
                                                    payroll_ms_employee.StatusEmployee,
                                                    payroll_ms_employee.Gender,
                                                    payroll_ms_employee.BirthDate,
                                                    payroll_ms_employee.IdNumber,
                                                    payroll_ms_employee.LastUpdateDate
                                                FROM
                                                    payroll_ms_employee
                                                WHERE
                                                    payroll_ms_employee.StatusInputan = 'd' AND
                                                    payroll_ms_employee.IdProject = '$IdProjectDefault'
                                                ");
                   
                 
                 
                
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdEmployee = $data_q1['IdEmployee'];
                    $NmEmployee = $data_q1['NmEmployee'];
                    $StatusEmployee  = $data_q1['StatusEmployee'];
                    $LastUpdateDate = $data_q1['LastUpdateDate'];
                    
                    
                    //ambil duty
                    $q101 = mysqli_query($koneksi,"SELECT
                                                        ms_duty.NmDuty
                                                    FROM
                                                        payroll_ms_employee_job
                                                        JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                                    WHERE
                                                        payroll_ms_employee_job.IdEmployee = '$IdEmployee'
                                                ");
                                                
                    $data_q101 = mysqli_fetch_assoc($q101);
                    $NmDuty = $data_q101['NmDuty'];


                    if ($StatusEmployee == 'A') {
                        $StatusEmployee_Kata = '<quote class="text-success">ACTIVE</quote>';
                    } else if ($StatusEmployee == 'P') {
                        $StatusEmployee_Kata = '<quote class="text-warning"> PASSIVE</quote>';
                    }


                    //mengambil no telp
                    $q2 = mysqli_query($koneksi, "SELECT
                                                        NoContact AS NoContactHeader
                                                    FROM
                                                        payroll_ms_employee_contact
                                                    WHERE
                                                        IdEmployee = '" . $IdEmployee . "' AND
                                                        NmConcactTipe = 'phone' AND
                                                        AsDefaultContact = 'y'
                                                    ");

                    $data_q2 = mysqli_fetch_assoc($q2);
                    $NoContactHeaderDba = $data_q2['NoContactHeader'];

                    if ($NoContactHeaderDba == '') {
                        $NoContactHeader = '<quote class="text-danger">No Data</quote>';
                    } else {
                        $NoContactHeader = $NoContactHeaderDba;
                    }

                    $NmUserLevel  = $data_q1['NmUserLevel'];

                    //cek apa sudah ada di payroll_tr_record
                    $q3 = mysqli_query($koneksi, "SELECT
                                                        IdPayrollRecord
                                                    FROM
                                                        payroll_tr_record
                                                    WHERE
                                                        payroll_tr_record.IdEmployee = '" . $IdEmployee . "'
                                                ");
                    $ada_q3 = mysqli_num_rows($q3);
                    //echo 'ada_q3 = ' . $ada_q3 . '<br>';
                    if ($ada_q3 > 0) {
                        $AutolockKata = '<i class="fa-solid fa-lock text-danger"></i> Locked';
                    } else {
                        $AutolockKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                    }

                    $Gender = $data_q1['Gender'];
                    if ($Gender == 'M') {
                        $NmGender = 'Male';
                    } else {
                        $NmGender = 'Female';
                    }

                    $BirthDate = $data_q1['BirthDate'];
                    $StartWork = $data_q1['StartWork'];
                    $IdNumber  = $data_q1['IdNumber'];

                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $IdEmployee; ?></td>
                        <td><?php echo $NmEmployee; ?></td>
                        <td><?php echo $IdNumber; ?></td>
                        <td><?php echo $NmGender; ?></td>
                        <td><?php echo datetoindo($BirthDate); ?></td>
                        <td><?php echo datetoindo($LastUpdateDate); ?></td>
                        <td><?php echo $NmDuty; ?></td>
                        <td class="text-center" style="width: 5%;">
                            <a href="media?page=a104&<?php echo ('detail_1=' . $IdEmployee . '&detail_2=' . $IdProjectDefault . '&detail_3=' . $NmEmployee . '&detail_4=1'); ?>" target="_new" class="btn btn-warning btn-xs" title="View Detail"><i class="fa-regular fa-eye"></i></a>
                            <a data-toggle="modal" data-target="#Form_DelEmp" onclick="DelEmp(<?php echo $no; ?>);" class="btn btn-danger btn-xs" title="Delete"><i class="fa-solid fa-trash-can"></i></a>
                        </td>
                    </tr>

                    <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                    <input type="text" id="IdEmployee_view-<?php echo $no; ?>" value="<?php echo $IdEmployee; ?>" readonly hidden>
                    <input type="text" id="NmEmployee_view-<?php echo $no; ?>" value="<?php echo $NmEmployee; ?>" readonly hidden>

                <?php
                    $no++;
                }
                ?>
            </tbody>
        </table>

        <!-- table propertires -->
        <script>
            $(function() {
                $("#example1").DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [
                        [7, "ASC"]
                    ],
                    "buttons": ["copy", "csv", "excel", "pdf", "print"]
                }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            });
        </script>

        <!-- delete dragft -->
        <script>
            function DelEmp(id) {
                $("#PesanError_DelEmp, #BtnReset_DelEmp, #Loading_DelEmp").hide();
                $("#ModalTitle_DelEmp").html("Delete Draft");
                $('#Form_DelEmp').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                //default
                var IdProjectDefault_view = $("#IdProjectDefault_view").val();
                $("#IdProjectDefaultFormDel").val(IdProjectDefault_view).attr("readonly", "readonly");

                //content
                var IdEmployee_view = $("#IdEmployee_view-" + id).val();
                $("#IdEmployeeFormDel").val(IdEmployee_view).attr("readonly", "readonly");

                var NmEmployee_view = $("#NmEmployee_view-" + id).val();
                $("#NmEmployeeFormDel").val(NmEmployee_view).attr("readonly", "readonly");





            }
        </script>


    </div>
</div>