<div class="row">
    <div class="col-sm text-right">
        <?php
        if (in_array('77_y', $ValidasiApprove)) {
        ?>
            <a data-toggle="modal" data-target="#Form_DelAllPendData" onclick="DelAllPendData();" class="btn btn-danger btn-xs col-sm-2 disabled">Delete All</a>
        <?php
        } else {
        ?>
            <a class="btn btn-danger btn-xs col-sm-2 disabled">Delete All</a>
        <?php
        }
        ?>
    </div>
</div>

<br>

<div class="row">
    <div class="col-sm">
        <table class="table table-hover table-bordered" id="example2" style="width: 100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>IDs</th>
                    <th>Name</th>
                    <th>Nik/Passport</th>
                    <th>NPWP</th>
                    <th>Dept Level</th>
                    <th>Jobdesk</th>
                    <th>Duty</th>
                    <th>Type</th>
                    <th>Gender</th>
                    <th>Birthdate</th>
                    <th>Mulai Kerja</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Lock</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $q1 = mysqli_query($koneksi, "SELECT
                                                    payroll_ms_employee.IdEmployee,
                                                    payroll_ms_employee.NmEmployee,
                                                    sys_division.NmDivision,
                                                    ms_jobdesk_divisi.NmJobdeskDiv,
                                                    ms_duty.NmDuty,
                                                    payroll_ms_employee.StatusEmployee,
                                                    sys_user_level.NmUserLevel,
                                                    payroll_ms_employee_job.StatusKerja,
                                                    payroll_ms_employee.Gender,
                                                    payroll_ms_employee.BirthDate,
                                                    payroll_ms_employee_job.StartWork,
                                                    payroll_ms_employee.IdNumber,
                                                    payroll_ms_employee_tax.Npwp
                                                FROM
                                                    payroll_ms_employee,
                                                    payroll_ms_employee_job,
                                                    sys_division,
                                                    ms_jobdesk_divisi,
                                                    ms_duty,
                                                    sys_user_level,
                                                    payroll_ms_employee_tax
                                                WHERE
                                                    payroll_ms_employee.StatusInputan = 'b' AND
                                                    payroll_ms_employee.IdProject = '" . $IdProjectDefault . "'  AND
                                                    payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee AND
                                                    payroll_ms_employee_job.IdDivision = sys_division.IdDivison AND
                                                    payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv AND
                                                    payroll_ms_employee_job.IdDuty  =  ms_duty.IdDuty AND
                                                    payroll_ms_employee_job.IdUserLevel = sys_user_level.IdUserLevel AND
                                                    payroll_ms_employee_tax.IdEmployee = payroll_ms_employee.IdEmployee
                                                ");

                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdEmployee = $data_q1['IdEmployee'];
                    $NmEmployee = $data_q1['NmEmployee'];
                    $NmDivision = $data_q1['NmDivision'];
                    $NmJobdeskDiv  = $data_q1['NmJobdeskDiv'];
                    $NmDuty  = $data_q1['NmDuty'];
                    $StatusEmployee  = $data_q1['StatusEmployee'];
                    $Npwp = $data_q1['Npwp'];

                    if ($StatusEmployee == 'A') {
                        $StatusEmployee_Kata = '<quote class="text-success">ACTIVE</quote>';
                    } else if ($StatusEmployee == 'P') {
                        $StatusEmployee_Kata = '<quote class="text-warning"> PASSIVE</quote>';
                    } else if ($StatusEmployee == 'B') {
                        $StatusEmployee_Kata = '<quote class="text-danger"> BLACKLIST</quote>';
                    }

                    $StatusKerja  = $data_q1['StatusKerja'];
                    if ($StatusKerja == 'T') {
                        $StatusKerjaKata = 'Tetap';
                    } else {
                        $StatusKerjaKata = 'Kontrak';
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
                    
                    //

                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $IdEmployee; ?></td>
                        <td><?php echo $NmEmployee; ?></td>
                        <td><?php echo $IdNumber; ?></td>
                        <td><?php echo $Npwp; ?></td>
                        <td><?php echo $NmUserLevel; ?></td>
                        <td><?php echo $NmJobdeskDiv; ?></td>
                        <td><?php echo $NmDuty; ?></td>
                        <td><?php echo $StatusKerjaKata; ?></td>
                        <td><?php echo $NmGender; ?></td>
                        <td><?php echo datetoindo($BirthDate); ?></td>
                        <td><?php echo datetoindo($StartWork); ?></td>
                        <td class="text-center"><?php echo $StatusEmployee_Kata; ?></td>
                        <td class="text-center"><?php echo $AutolockKata; ?></td>
                        <td class="text-center">
                            <a href="media?page=a104&<?php echo ('detail_1=' . $IdEmployee . '&detail_2=' . $IdProjectDefault . '&detail_3=' . $NmEmployee . '&detail_4=1'); ?>" target="_new" class="btn btn-warning btn-xs">Detail</a>
                        </td>
                    </tr>

                    <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" hidden readonly>


                <?php
                    $no++;
                }
                ?>
            </tbody>
        </table>


    </div>
</div>


<script>
    $(function() {
        $("#example2").DataTable({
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
        }).buttons().container().appendTo('#example2_wrapper .col-md-6:eq(0)');
    });
</script>

<script>
    function DelAllPendData(no) {
        $("#PesanError_DelAllPendData, #BtnReset_DelAllPendData, #Loading_DelAllPendData").hide();
        $("#ModalTitle_DelAllPendData").html("DELETE ALL PENDING DATA");
        $('#Form_DelAllPendData').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelAllPendData").val(IdProjectDefault_view).attr("readonly", "readonly");

    }
</script>