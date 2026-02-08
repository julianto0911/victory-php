<?php
//mengambil data
$q000 = mysqli_query($koneksi, "SELECT
                                    tr_overtime_hd.OvertimeDate AS OvertimeDate_Header,
                                    tr_overtime_hd.IdMandor AS IdMandor_Header,
                                    payroll_ms_employee.NmEmployee AS NmMandor_Header,
                                    ms_jobdesk_divisi.NmJobdeskDiv AS NmJobdeskDiv_Header,
                                    tr_overtime_hd.IdJobdescMain AS IdJobdescMain_Header,
                                    tr_overtime_hd.StatusOvertimeHd AS StatusOvertimeHd_Header,
                                    tr_overtime_hd.IdOvertimeHd AS IdOvertimeHd_Header,
                                    tr_overtime_hd.Id  AS Id_Header
                                FROM
                                    tr_overtime_hd
                                    JOIN payroll_ms_employee ON tr_overtime_hd.IdMandor = payroll_ms_employee.IdEmployee 
                                    JOIN ms_jobdesk_divisi ON tr_overtime_hd.IdJobdescMain = ms_jobdesk_divisi.IdJobdeskDiv

                                WHERE
                                    tr_overtime_hd.Id = '$LastId'
                                ");

$data_q000 = mysqli_fetch_assoc($q000);
$OvertimeDate_Header = $data_q000['OvertimeDate_Header'];
$IdMandor_Header  = $data_q000['IdMandor_Header'];
$NmMandor_Header  = $data_q000['NmMandor_Header'];
$NmJobdeskDiv_Header = $data_q000['NmJobdeskDiv_Header'];
$IdJobdescMain_Header = $data_q000['IdJobdescMain_Header'];

$StatusOvertimeHd_Header = $data_q000['StatusOvertimeHd_Header'];
$IdOvertimeHd_Header = $data_q000['IdOvertimeHd_Header'];

$Id_Header = $data_q000['Id_Header'];

//echo 'StatusOvertimeHd_Header = ' . $StatusOvertimeHd_Header . '<br>';


?>
<!-- button -->
<div class="row">
    <div class="col-sm-1">
        <a onclick="location.href='media?page=a200&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=2'); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back</a>
    </div>
    <?php
    if ($StatusOvertimeHd_Header == 'a' and (in_array('145_y', $ValidasiInput))) {
        echo '
            <div class="col-sm-1">
                <input type="submit" name="Save_DelAll" value="Delete All" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`This action will permanently delete all data. Are you sure?\n此操作将永久删除所有数据。您确定吗`);" />
            </div>
            <div class="col-sm-1">
                <input type="submit" name="Save_Reset" value="Reset" class="btn btn-outline-danger btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to reset Overtime-assigned worker data?\n确定要重置已分配加班的员工数据吗？`);" />
            </div>
            <div class="col-sm-1">
                <input type="submit" name="Save_Transkasi" value="Save" class="btn btn-outline-info btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to save this data?\n您确定要保存此数据吗？`);" />
            </div>
            <div class="col-sm-1">
                <input type="submit" name="Save_Submit" value="Submit" class="btn btn-info btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to submit this data?\n您确定要提交这些数据吗？`);" />
            </div>
        ';
    }

    if ($StatusOvertimeHd_Header == 'b') {
        if ((in_array('145_y', $ValidasiInput)) or (in_array('145_y', $ValidasiPost))) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Unsubmit" value="Unsubmit" class="btn btn-outline-info btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to unsubmit this data?\n 您确定要撤回提交这些数据吗？`);" />
                </div>
            ';
        }

        if (in_array('145_y', $ValidasiPost)) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Post" value="Posting" class="btn bg-fuchsia btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to unsubmit this data?\n 您确定要撤回提交这些数据吗？`);" />
                </div>
            ';
        }
    }

    if ($StatusOvertimeHd_Header == 'c') {
        if ((in_array('145_y', $ValidasiPost)) or (in_array('145_y', $ValidasiApprove))) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Unspost" value="Unpost" class="btn btn-outline-danger btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to unpost this data?\n 您确定要取消发布这条数据吗？`);"/>
                </div>
            ';
        }

        if ((in_array('145_y', $ValidasiApprove))) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Approve" value="Approve" class="btn btn-success btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to approve this data?\n 您确定要批准这些数据吗?`);"/>
                </div>
            ';
        }
    }

    if ($StatusOvertimeHd_Header == 'd') {
        if (in_array('145_y', $ValidasiApprove)) {
            echo '
                <div class="col-sm-1">
                    <input type="submit" name="Save_Void" value="Void" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`Are you sure you want to cancel this transaction ?\n 您确定要取消此交易吗？`);"/>
                </div>
            ';
        }
    }

    //report
    if ($StatusOvertimeHd_Header == 'd' or $StatusOvertimeHd_Header == 'c') {
        echo '
            <div class="col-sm-1">
                <a href="Pages/Payroll/PayrollPerProject/Transaksi/Report/OvertimeRequest.php?' . ('detail_1=' . $Id_Header) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> Report</a>
            </div>
        ';
    }
    ?>


    <!-- Status -->
    <div class="col-sm-4 ml-auto">
        <?php
        if ($StatusOvertimeHd_Header != 'v') {

            //STATUS ARROW
            $statusSteps = [
                'a' => 1, // INPUT
                'b' => 2, // SUBMIT
                'c' => 3, // POSTED
                'd' => 4  // APPROVED
            ];

            $activeStep = isset($statusSteps[$StatusOvertimeHd_Header]) ? $statusSteps[$StatusOvertimeHd_Header] : 0;

            $labels = ['INPUT', 'SUBMIT', 'POSTED', 'APPROVED'];

            echo '<div class="row justify-content-end text-right align-items-center">';
            foreach ($labels as $index => $label) {
                $stepNumber = $index + 1;
                $badgeClass = ($stepNumber <= $activeStep) ? 'badge-warning' : 'badge-secondary';

                echo '
                    <div class="col-auto">
                        <span class="badge ' . $badgeClass . ' text-sm col-sm-12">' . $label . '</span>
                    </div>';

                // Tambahkan panah kecuali di akhir
                if ($stepNumber < count($labels)) {
                    echo '<div class="col-sm-1"><i class="fa-solid fa-angles-right"></i></div>';
                }
            }
            echo '</div>';
        } else {
            echo '<div class="row">';
            echo '  <div class="col text-right">';
            echo '    <span class="badge badge-danger text-sm">VOID</span>';
            echo '  </div>';
            echo '</div>';
        }
        ?>

    </div>

</div>

<br>

<input type='text' id='IdJobdescMain_view' value='<?php echo $IdJobdescMain_Header; ?>' readonly hidden name="IdJobdescMain_view">

<div class="row">
    <!-- employee list -->
    <div class="col-sm">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title text-sm">MANPOWER LIST</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-hover" style="width: 100%;" id="TableEmpId">
                    <thead>
                        <tr>
                            <th class="align-middle text-center"><i class="fa-solid fa-camera"></i></th>
                            <th class="align-middle">ID</th>
                            <th class="align-middle">Name</th>
                            <th class="align-middle">Division</th>
                            <th class="align-middle">Duty</th>


                            <?php
                            //ambil slot
                            $slotList = [];
                            $q4 = mysqli_query($koneksi, "SELECT IdSlot, NmSlot, StartSlot, EndSlot FROM tr_timeslot WHERE StatusSlot = 'Y'");
                            while ($row = mysqli_fetch_assoc($q4)) {
                                $slotList[] = $row;
                            }




                            foreach ($slotList as $slot) {
                                echo "
                                        <th class = 'text-center col-sm-2'>
                                            {$slot['NmSlot']}
                                            <br>
                                            " . substr($slot['StartSlot'], 0, 5) . " - " . substr($slot['EndSlot'], 0, 5) . "
                                        </th>
                                        
                                    ";
                            }
                            ?>


                            <th class="align-middle text-center"><i class="fa-solid fa-user-plus"></i></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $NoUrutEmp = 1;
                        $q1 = mysqli_query($koneksi, "SELECT
                                                            payroll_ms_employee.IdEmployee,
                                                            payroll_ms_employee.NmEmployee,
                                                            payroll_ms_employee_job.IdJobdeskDiv,
                                                            ms_jobdesk_divisi.NmJobdeskDiv,
                                                            ms_duty.NmDuty,
                                                            payroll_ms_employee_job.IdDuty
                                                        FROM
                                                            payroll_ms_employee
                                                            JOIN payroll_ms_employee_job ON payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee
                                                            JOIN ms_jobdesk_divisi ON payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv 
                                                            JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                                        WHERE
                                                            payroll_ms_employee.IdProject = '$IdProjectDefault' AND
                                                            payroll_ms_employee.StatusEmployee = 'A'
                                                    ");

                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdEmployee = $data_q1['IdEmployee'];
                            $NmEmployee = $data_q1['NmEmployee'];

                            //jobdesk divisi
                            $IdJobdeskDiv =  $data_q1['IdJobdeskDiv'];
                            $NmJobdeskDiv =  $data_q1['NmJobdeskDiv'];

                            $IdDuty =  $data_q1['IdDuty'];
                            $NmDuty =  $data_q1['NmDuty'];

                            //cek apa IdEmployee sudah ada di tr_overtime_dt
                            $q2 = mysqli_query($koneksi, "SELECT
                                                                IdDt,
                                                                IdSlot AS IdSlotHd
                                                            FROM
                                                                tr_overtime_dt
                                                            WHERE
                                                                IdHd = '$LastId' AND
                                                                IdEmployee = '$IdEmployee'
                                                        ");
                            $adaDiDt = mysqli_num_rows($q2);

                            if ($adaDiDt > 0) {
                                $TampilSelect = 'checked';

                                //slot
                                $data_q2 = mysqli_fetch_assoc($q2);
                                $IdSlotHd = $data_q2['IdSlotHd']; // hasil dari database
                                $IdSlotHd_Pecah = explode(',', $IdSlotHd); // jadi array slot
                            } else {
                                $TampilSelect = '';
                                $IdSlotHd_Pecah = []; // ← penting!
                            }

                            if ($IdJobdescMain_Header == $IdJobdeskDiv) {
                                $NmJobdeskDiv_Tampil = $NmJobdeskDiv;
                            } else {
                                $NmJobdeskDiv_Tampil = '<quote class="text-danger">' . $NmJobdeskDiv . '</quote>';
                            }




                            echo "
                                    <tr class='align-middle'>
                                        <td>
                                            <div class='form-group'>
                                                <div class='custom-control custom-switch custom-switch-sm'>
                                                    <input type='checkbox' class='custom-control-input' id='DetailEmp-$NoUrutEmp'>
                                                    <label class='custom-control-label' for='DetailEmp-$NoUrutEmp'></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            $IdEmployee<br>
                                        </td>
                                        <td>
                                            $NmEmployee
                                            <span id='Detail-DetailEmp-$NoUrutEmp'></span>
                                            <img src='<?php echo IMAGES_BASE_PATH; ?>/loader.gif' height='30px' width='60px' id='loaderIcon-DetailEmp-$NoUrutEmp' style='display:none' />
                                        </td>
                                        <td>$NmJobdeskDiv_Tampil</td>
                                        <td>$NmDuty</td>
                                    ";

                            //ambil slot
                            $TotalJamLembur = 0; // Reset total sebelum loop
                            foreach ($slotList as $slot) {
                                $IdSlot = $slot['IdSlot'];
                                $isChecked = in_array($IdSlot, $IdSlotHd_Pecah) ? 'checked' : '';

                                //tptal hour
                                $StartSlot = $slot['StartSlot']; // format: HH:MM:SS
                                $EndSlot = $slot['EndSlot'];

                                $start = strtotime($StartSlot);
                                $end = strtotime($EndSlot);

                                $durationInSeconds = $end - $start;
                                $durationInHours = $durationInSeconds / 3600;

                                if ($isChecked) {
                                    $TotalJamLembur += $durationInHours;
                                }

                                $durationInHoursFormatted = number_format($durationInHours, 2);

                                if ($StatusOvertimeHd_Header == 'a') {
                                    echo "
                                    <td class='text-center'>
                                            <div class='custom-control custom-checkbox'>
                                                <input type='checkbox' name='IdSlot-$NoUrutEmp-$IdSlot' value='$IdSlot' id='IdSlot-$NoUrutEmp-$IdSlot' class='custom-control-input' $isChecked>
                                                <label for='IdSlot-$NoUrutEmp-$IdSlot' class='custom-control-label'></label>
                                            </div>

                                            <input type='text' id='totalJam-$NoUrutEmp-$IdSlot' value='$durationInHoursFormatted' readonly hidden>
                                    </td>
                                    ";
                                } else {
                                    echo "
                                    <td class='text-center'>
                                            <div class='custom-control custom-checkbox'>
                                                <input type='checkbox' name='IdSlot-$NoUrutEmp-$IdSlot' value='$IdSlot' id='IdSlot-$NoUrutEmp-$IdSlot' class='custom-control-input' $isChecked disabled>
                                                <label for='IdSlot-$NoUrutEmp-$IdSlot' class='custom-control-label'></label>
                                            </div>
                                    </td>
                                    ";
                                }
                            }

                            if ($StatusOvertimeHd_Header == 'a') {
                                echo "
                                        <td>
                                            <div class='form-group'>
                                                <div class='custom-control custom-switch custom-switch-sm custom-switch-on-primary'>
                                                    <input type='checkbox' class='custom-control-input' id='SelectWorker-$NoUrutEmp'  $TampilSelect>
                                                    <label class='custom-control-label' for='SelectWorker-$NoUrutEmp'></label>
                                                </div>
                                            </div>
                                        </td>
                                    ";
                            } else {
                                echo "
                                        <td>
                                            <div class='form-group'>
                                                <div class='custom-control custom-switch custom-switch-off-danger custom-switch-on-primary'>
                                                    <input type='checkbox' class='custom-control-input' id='SelectWorker-$NoUrutEmp'  $TampilSelect disabled>
                                                    <label class='custom-control-label' for='SelectWorker-$NoUrutEmp'></label>
                                                </div>
                                            </div>
                                        </td>
                                    ";
                            }


                            echo "</tr>";

                            /*
                            echo "
                                    <tr style='border:none'>
                                        <td colspan='5' style='border:none'>
                                            <div class='row'>
                                                <div class='col-sm'>
                                                    <span id='Detail-DetailEmp-$NoUrutEmp'></span>
                                                    <img src='<?php echo IMAGES_BASE_PATH; ?>/loader.gif' height='30px' width='60px' id='loaderIcon-DetailEmp-$NoUrutEmp' style='display:none' />
                                                </div>
                                            </div>
                                        </td>
                                        <td colspan='' style='border:none'>

                                        </td>
                                    </tr>
                                ";
                            */





                            echo "
                                    <input type='text' id='IdEmployee_view-$NoUrutEmp' value='$IdEmployee' hidden readonly>
                                    <input type='text' id='IdHd_view-$NoUrutEmp' value='$LastId' hidden readonly>
                                ";

                        ?>

                            <!-- send data worker -->
                            <script>
                                $(document).ready(function() {
                                    $("#SelectWorker-<?php echo $NoUrutEmp; ?>").on('change', function(e) {

                                        // Ambil semua slot checkbox untuk pegawai ini

                                        let selectedSlots = [];
                                        let totalJamLembur = 0;

                                        // hanya untuk slot milik pegawai ini
                                        $("input[id^='IdSlot-<?php echo $NoUrutEmp; ?>-']:checked").each(function() {
                                            let slotId = $(this).val();
                                            selectedSlots.push(slotId);

                                            let totalJamId = "#totalJam-" + $(this).attr("id").split("-").slice(1).join("-");
                                            let totalJamValue = parseFloat($(totalJamId).val()) || 0;

                                            totalJamLembur += totalJamValue;
                                        });


                                        // Jika valid, lanjutkan proses
                                        var NilaiValidasi = $(this).is(':checked') ? 1 : 0;

                                        // Jika belum ada yang dicentang, batalkan aksi dan tampilkan peringatan
                                        if (selectedSlots.length === 0 && NilaiValidasi === 1) {
                                            // Batalkan centang switch (balik ke posisi sebelumnya)
                                            $(this).prop('checked', false);

                                            Swal.fire({
                                                icon: 'warning',
                                                title: 'Slot belum dipilih',
                                                text: 'Harap pilih minimal satu slot waktu sebelum memilih pegawai.',
                                                timer: 3000,
                                                showConfirmButton: false,
                                                toast: true,
                                                position: 'top-end'
                                            });

                                            return; // Hentikan proses
                                        }


                                        var c_IdHd = $('#IdHd_view-<?php echo $NoUrutEmp; ?>').val();
                                        var c_IdEmployee = $('#IdEmployee_view-<?php echo $NoUrutEmp; ?>').val();
                                        var c_IdProjectDefaultDetail = $('#IdProjectDefaultDetail_view').val();
                                        var c_NmProjectDefaultDetail = $('#NmProjectDefaultDetail_view').val();
                                        var c_IdJobdescMain = $('#IdJobdescMain_view').val();


                                        $.ajax({
                                            cache: false,
                                            type: 'POST',
                                            url: 'Pages/Payroll/PayrollPerProject/Transaksi/OvertimeReq/Transaction/DetailTransaksi/Save_SwitchSelectedWorker.php',
                                            data: 'NilaiValidasi=' + NilaiValidasi +
                                                '&IdEmployee=' + c_IdEmployee +
                                                '&IdProjectDefaultDetail=' + c_IdProjectDefaultDetail +
                                                '&NmProjectDefaultDetail=' + c_NmProjectDefaultDetail +
                                                '&IdHd=' + c_IdHd +
                                                '&IdJobdescMain=' + c_IdJobdescMain +
                                                '&SelectedSlots=' + selectedSlots.join(',') +
                                                '&totalJamLembur=' + totalJamLembur,
                                            success: function(response) {
                                                if (response.status == "sukses") {

                                                    Swal.fire({
                                                        position: "top-end",
                                                        icon: 'success',
                                                        title: 'Success',
                                                        timer: 3000, // Menutup otomatis dalam 3 detik
                                                        timerProgressBar: true,
                                                        showConfirmButton: false,
                                                        toast: true,
                                                        color: "#ffffff",
                                                        html: `<b>${response.pesan}</b>`,
                                                        customClass: {
                                                            popup: 'swal2-custom-popup' // Tambah CSS kustom jika perlu
                                                        }
                                                    });

                                                    $("#view").html(response.html);

                                                } else {
                                                    Swal.fire({
                                                        position: "top-end",
                                                        icon: 'error',
                                                        title: 'Fail',
                                                        timer: 3000, // Menutup otomatis dalam 3 detik
                                                        timerProgressBar: true,
                                                        showConfirmButton: false,
                                                        toast: true,
                                                        color: "#ffffff",
                                                        html: `<b>${response.pesan}</b>`,
                                                        customClass: {
                                                            popup: 'swal2-custom-popup' // Tambah CSS kustom jika perlu
                                                        }
                                                    });

                                                    $("#view").html(response.html);

                                                }
                                            }
                                        });
                                    });
                                });
                            </script>

                            <!-- detaiil iemp -->
                            <script type="text/javascript">
                                $(document).ready(function() {
                                    $("#DetailEmp-<?php echo $NoUrutEmp; ?>").on('change', function() {
                                        if ($(this).is(':checked')) {
                                            var NilaiValidasiEmp = 1;
                                            var IdEmployee = $('#IdEmployee_view-<?php echo $NoUrutEmp; ?>').val();
                                        } else {
                                            var NilaiValidasi = 0;
                                        }

                                        $("#loaderIcon-DetailEmp-<?php echo $NoUrutEmp; ?>").show();

                                        $.ajax({
                                            cache: false,
                                            type: 'POST',
                                            url: 'Pages/Payroll/PayrollPerProject/Transaksi/OvertimeReq/Transaction/DetailTransaksi/DetailEmployee.php',
                                            data: 'NilaiValidasiEmp=' + NilaiValidasiEmp + '&IdEmployee=' + IdEmployee,
                                            success: function(data) {

                                                $("#Detail-DetailEmp-<?php echo $NoUrutEmp; ?>").html(data);
                                                $("#loaderIcon-DetailEmp-<?php echo $NoUrutEmp; ?>").hide();
                                            }
                                        });
                                    });
                                });
                            </script>
                        <?php
                            $NoUrutEmp++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-sm">

        <!-- header -->
        <div class="row">
            <div class="col-sm">
                <div class="card">
                    <div class="card-body">
                        <?php include 'ViewDetailHeader.php'; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- selected worker -->
        <div class="row">
            <div class="col-sm">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title text-sm">Overtime-assigned worker</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                <i class="fas fa-expand fa-xs"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus fa-xs"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times fa-xs"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="view"><?php include 'View_DetailSelectedWorker.php'; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- view employee -->
<script>
    $(function() {
        $('#TableEmpId').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [1, "asc"],
            "language": {
                "decimal": ",",
                "thousands": "."
            }
        });
    });
</script>