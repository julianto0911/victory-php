<div class="row">

    <!-- LEFT -->
    <div class="col-sm">

        <!-- even time -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title text-sm">Force Majeure 不可抗力 | <?php echo $TipePayrollAdjKata; ?></h3>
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
                <?php
                if ($StatusOvertimeHd_Header == 'a') {
                    echo '
                        <div class="row">
                            <div class="col-sm text-right">
                                <a data-toggle="modal" data-target="#Form_AddHujan" onclick="AddHujan()" class="btn btn-info btn-xs col-sm-1 mb-2" title="Add New Even">New</a>
                            </div>
                        </div>
                    ';
                }
                ?>


                <div class="row">
                    <table class="table table-sm table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Start</th>
                                <th>End</th>
                                <th>Desc</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $NoUrutHujan = 1;
                            $q200 = mysqli_query($koneksi, "SELECT
                                                                tr_payroll_even_dt.IdEvenDt,
                                                                tr_payroll_even_dt.StartEven,
                                                                tr_payroll_even_dt.EndEven,
                                                                tr_payroll_even_dt.KetEven
                                                            from
                                                                tr_payroll_even_dt
                                                            where
                                                                tr_payroll_even_dt.IdHd = '$IdHd' 
                                                            ");
                            while ($data_q200 = mysqli_fetch_assoc($q200)) {
                                $IdEvenDt = $data_q200['IdEvenDt'];
                                $StartEven = $data_q200['StartEven'];
                                $EndEven = $data_q200['EndEven'];
                                $KetEven = $data_q200['KetEven'];

                                echo "
                                        <tr>
                                            <td>$IdEvenDt</td>
                                            <td>$StartEven</td>
                                            <td>$EndEven</td>
                                            <td>" . strtolower(ucwords($KetEven)) . "</td>
                                            <td class='col-sm-1 text-center'>
                                                ";
                                if ($StatusOvertimeHd_Header == 'a') {
                                    echo "
                                        <a data-toggle='modal' data-target='#Form_EditHujan' onclick='EditHujan($NoUrutHujan);' class='btn btn-warning btn-xs' title='Edit'><i class='fa-solid fa-pen-to-square'></i></a>
                                        <a data-toggle='modal' data-target='#Form_DelHujan' onclick='DelHujan($NoUrutHujan);' class='btn btn-danger btn-xs' title='Delete'><i class='fa-solid fa-trash-can'></i></a>
                                        ";
                                }
                                echo "
                                            </td>
                                        </tr>
                                    ";

                                echo "<input type = 'number' id='IdEvenDt_view-$NoUrutHujan' value='$IdEvenDt' hidden readonly>";
                                echo "<input type = 'text' id='StartEven_view-$NoUrutHujan' value='$StartEven' hidden readonly>";
                                echo "<input type = 'text' id='EndEven_view-$NoUrutHujan' value='$EndEven' hidden readonly>";
                                echo "<input type = 'text' id='KetEven_view-$NoUrutHujan' value='$KetEven' hidden readonly>";

                                $NoUrutHujan++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <!-- detail selection employee -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title text-sm">Manpower List 人员</h3>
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
                <!--
                <div class="row form-group">
                    <?php
                    /*
                    //ini untuk semua ivisi
                    $q220 = mysqli_query($koneksi, "SELECT
                                                            payroll_ms_employee_job.IdJobdeskDiv,
                                                            ms_jobdesk_divisi.NmJobdeskDiv
                                                        FROM
                                                            payroll_ms_employee
                                                            JOIN payroll_ms_employee_job ON payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee
                                                            JOIN ms_jobdesk_divisi ON payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv 
                                                        WHERE
                                                            payroll_ms_employee.IdProject = '$IdProjectDefault' AND
                                                            payroll_ms_employee.StatusEmployee = 'A'
                                                        GROUP BY
                                                            payroll_ms_employee_job.IdJobdeskDiv
                                                    ");
                    while ($data_q220 = mysqli_fetch_assoc($q220)) {
                        $IdJobdeskDiv = $data_q220['IdJobdeskDiv'];
                        $NmJobdeskDiv = $data_q220['NmJobdeskDiv'];

                    ?>
                        <div class='col-sm'>
                            <div class='custom-control custom-switch custom-switch-sm'>
                                <input type='checkbox' class='custom-control-input' id='PilihSemua-<?php echo $IdJobdeskDiv; ?>' value="<?php echo $IdJobdeskDiv; ?>">
                                <label class='custom-control-label' for='PilihSemua-<?php echo $IdJobdeskDiv; ?>'><?php echo $NmJobdeskDiv; ?></label>
                            </div>
                        </div>



                        Pilih Semua switch  
                        <script type="text/javascript">
                            $(document).ready(function() {
                                $("#PilihSemua-<?php echo $IdJobdeskDiv; ?>").on('change', function() {
                                    if ($(this).is(':checked')) {
                                        var NilaiValidasiPilihSemua = 1;
                                    } else {
                                        var NilaiValidasiPilihSemua = 0;
                                    }

                                    var IdJobdeskDiv = $('#PilihSemua-<?php echo $IdJobdeskDiv; ?>').val();
                                    var IdProjectDefault = $('#IdProjectDefault_view').val();
                                    var IdHd = $('#IdHd_view').val();
                                    var AsalBack = $('#AsalBack_view').val();

                                    $("#loaderIcon-PilihSemua").show();

                                    $.ajax({
                                        cache: false,
                                        type: 'POST',
                                        url: 'Pages/Payroll/PayrollPerProject/Adjustment/AdjustmentDetail/Save_PilihSemuaDivisi.php',
                                        data: 'NilaiValidasiPilihSemua=' + NilaiValidasiPilihSemua + '&IdJobdeskDiv=' + IdJobdeskDiv + '&IdProjectDefault=' + IdProjectDefault + '&IdHd=' + IdHd + '&AsalBack=' + AsalBack,
                                        dataType: 'json',
                                        success: function(response) {
                                            $("#loaderIcon-PilihSemua").hide();

                                            if (response.status == "sukses") {
                                                Swal.fire({
                                                    position: "top-end",
                                                    icon: 'success',
                                                    title: 'Success',
                                                    timer: 3000,
                                                    toast: true,
                                                    color: "#ffffff",
                                                    html: `<b>${response.pesan}</b>`,
                                                    showConfirmButton: false
                                                });

                                                if (response.html) {
                                                    $("#view").html(response.html);
                                                }

                                            } else {
                                                Swal.fire({
                                                    position: "top-end",
                                                    icon: 'error',
                                                    title: '',
                                                    timer: 3000,
                                                    toast: true,
                                                    color: "#ffffff",
                                                    html: `<b>${response.pesan}</b>`,
                                                    showConfirmButton: false
                                                });

                                                if (response.html) {
                                                    $("#view").html(response.html);
                                                }
                                            }
                                        }
                                    });

                                });
                            });
                        </script>

                    <?php
                    }
                    */
                    ?>

                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-PilihSemua" style="display:none" />

                </div>
                -->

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
                            $q210 = mysqli_query($koneksi, "SELECT IdEvenDt, StartEven, EndEven FROM tr_payroll_even_dt WHERE StatusEvenDt = 'a' AND  IdHd = '$IdHd'");
                            while ($row = mysqli_fetch_assoc($q210)) {
                                $slotList[] = $row;
                            }

                            foreach ($slotList as $slot) {
                                echo "
                                        <th class = 'text-center col-sm-2'>
                                            " . substr($slot['StartEven'], 0, 5) . " - " . substr($slot['EndEven'], 0, 5) . "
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

                            //cek apa IdEmployee sudah ada di tr_emp_adj_dt
                            $q2 = mysqli_query($koneksi, "SELECT
                                                                IdEmpAdjDt  as IdDt,
                                                                IdEvenDt  AS IdSlotHd
                                                            FROM
                                                                tr_emp_adj_dt
                                                            WHERE
                                                                IdHd = '$IdHd' AND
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


                            $NmJobdeskDiv_Tampil = $NmJobdeskDiv;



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
                                $IdSlot = $slot['IdEvenDt'];
                                $isChecked = in_array($IdSlot, $IdSlotHd_Pecah) ? 'checked' : '';

                                //tptal hour
                                $StartSlot = $slot['StartEven']; // format: HH:MM:SS
                                $EndSlot = $slot['EndEven'];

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

                            echo "
                                    <input type='text' id='IdEmployee_view-$NoUrutEmp' value='$IdEmployee' hidden readonly>
                                ";

                            // <input type='text' id='IdHd_view-$NoUrutEmp' value='$IdHd'  readonly>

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


                                        var c_IdHd = $('#IdHd_view').val();
                                        var c_IdEmployee = $('#IdEmployee_view-<?php echo $NoUrutEmp; ?>').val();
                                        var c_IdProjectDefaultDetail = $('#IdProjectDefault_view').val();
                                        var c_NmProjectDefaultDetail = $('#NmProjectDefaultDetail_view').val();
                                        var c_IdJobdescMain = $('#IdJobdescMain_view').val();

                                        var c_TipePayrollAdj = $('#TipePayrollAdj_view').val();


                                        $.ajax({
                                            cache: false,
                                            type: 'POST',
                                            url: 'Pages/Payroll/PayrollPerProject/Adjustment/AdjustmentDetail/Save_SwitchSelectedWorker.php',
                                            data: 'NilaiValidasi=' + NilaiValidasi +
                                                '&IdEmployee=' + c_IdEmployee +
                                                '&IdProjectDefaultDetail=' + c_IdProjectDefaultDetail +
                                                '&NmProjectDefaultDetail=' + c_NmProjectDefaultDetail +
                                                '&IdHd=' + c_IdHd +
                                                '&IdJobdescMain=' + c_IdJobdescMain +
                                                '&SelectedSlots=' + selectedSlots.join(',') +
                                                '&totalJamLembur=' + totalJamLembur +
                                                '&TipePayrollAdj=' + c_TipePayrollAdj,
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

                                                    $("#view2").html(response.html);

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

                                                    $("#view2").html(response.html);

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
                                            url: 'Pages/Payroll/PayrollPerProject/Adjustment/AdjustmentDetail/DetailEmployeeFoto.php',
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


    <!-- RIGHT -->
    <div class="col-sm">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title text-sm">Employees affected by force majeure 受到不可抗力影响的员工 </h3>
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
                <div id="view2"><?php include 'View_DetailSelectedWorker.php'; ?></div>
            </div>
        </div>
    </div>
</div>


<!-- add new hujan -->
<script>
    function AddHujan() {
        $("#PesanError_AddHujan, #BtnReset_AddHujan, #Loading_AddHujan").hide();
        $("#ModalTitle_AddHujan").html("Add New Even");

        //last oke
        $('#Form_AddHujan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fokuskan ke tombol close atau input pertama agar tidak menabrak aturan aria
            $('#BtnClose_AddHujan').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormAddHujan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormAddHujan").val(IdHd_view).attr("readonly", "readonly");


        //co0ntetn
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProject_FormAddHujan").val(NmProjectDefault_view).attr("readonly", "readonly");

        var TipePayrollAdj_view = $("#TipePayrollAdj_view").val();
        $("#TipePayrollAdj_FormAddHujan").val(TipePayrollAdj_view).attr("readonly", "readonly");

        var TipePayrollAdjKata_view = $("#TipePayrollAdjKata_view").val();
        $("#TipePayrollAdjKata_FormAddHujan").val(TipePayrollAdjKata_view).attr("readonly", "readonly");

        var TglPayrollAdj_view = $("#TglPayrollAdj_view").val();
        $("#TglPayrollAdj_FormAddHujan").val(TglPayrollAdj_view).attr("readonly", "readonly");

        var TglPayrollAdjKata_view = $("#TglPayrollAdjKata_view").val();
        $("#TglPayrollAdjKata_FormAddHujan").val(TglPayrollAdjKata_view).attr("readonly", "readonly");






    }
</script>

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

<!-- Edit force majuere -->
<script>
    function EditHujan(id) {
        $("#PesanError_EditHujan, #BtnReset_EditHujan, #Loading_EditHujan").hide();
        $("#ModalTitle_EditHujan").html("Update Force Majeure");

        //last oke
        $('#Form_EditHujan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_EditHujan').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormEditHujan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormEditHujan").val(IdHd_view).attr("readonly", "readonly");


        //co0ntetn
        var IdEvenDt_view = $("#IdEvenDt_view-" + id).val();
        $("#IdEvenDt_FormEditHujan").val(IdEvenDt_view).attr("readonly", "readonly");

        var StartEven_view = $("#StartEven_view-" + id).val();
        $("#StartEven_FormEditHujan").val(StartEven_view);

        var EndEven_view = $("#EndEven_view-" + id).val();
        $("#EndEven_FormEditHujan").val(EndEven_view);

        var KetEven_view = $("#KetEven_view-" + id).val();
        $("#KetEven_FormEditHujan").val(KetEven_view);

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProject_FormEditHujan").val(NmProjectDefault_view).attr("readonly", "readonly");

        var TipePayrollAdj_view = $("#TipePayrollAdj_view").val();
        $("#TipePayrollAdj_FormEditHujan").val(TipePayrollAdj_view).attr("readonly", "readonly");

        var TipePayrollAdjKata_view = $("#TipePayrollAdjKata_view").val();
        $("#TipePayrollAdjKata_FormEditHujan").val(TipePayrollAdjKata_view).attr("readonly", "readonly");

        var TglPayrollAdj_view = $("#TglPayrollAdj_view").val();
        $("#TglPayrollAdj_FormEditHujan").val(TglPayrollAdj_view).attr("readonly", "readonly");

        var TglPayrollAdjKata_view = $("#TglPayrollAdjKata_view").val();
        $("#TglPayrollAdjKata_FormEditHujan").val(TglPayrollAdjKata_view).attr("readonly", "readonly");






    }
</script>

<!-- delete force majuere -->
<script>
    function DelHujan(id) {
        $("#PesanError_DelHujan, #BtnReset_DelHujan, #Loading_DelHujan").hide();
        $("#ModalTitle_DelHujan").html("Update Force Majeure");

        //last oke
        $('#Form_DelHujan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_DelHujan').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormDelHujan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdHd_view = $("#IdHd_view").val();
        $("#IdHd_FormDelHujan").val(IdHd_view).attr("readonly", "readonly");


        //co0ntetn
        var IdEvenDt_view = $("#IdEvenDt_view-" + id).val();
        $("#IdEvenDt_FormDelHujan").val(IdEvenDt_view).attr("readonly", "readonly");

        var StartEven_view = $("#StartEven_view-" + id).val()
        $("#StartEven_FormDelHujan").val(StartEven_view).attr("readonly", "readonly");

        var EndEven_view = $("#EndEven_view-" + id).val();
        $("#EndEven_FormDelHujan").val(EndEven_view).attr("readonly", "readonly");

        var KetEven_view = $("#KetEven_view-" + id).val();
        $("#KetEven_FormDelHujan").val(KetEven_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProject_FormDelHujan").val(NmProjectDefault_view).attr("readonly", "readonly");

        var TipePayrollAdj_view = $("#TipePayrollAdj_view").val();
        $("#TipePayrollAdj_FormDelHujan").val(TipePayrollAdj_view).attr("readonly", "readonly");

        var TipePayrollAdjKata_view = $("#TipePayrollAdjKata_view").val();
        $("#TipePayrollAdjKata_FormDelHujan").val(TipePayrollAdjKata_view).attr("readonly", "readonly");

        var TglPayrollAdj_view = $("#TglPayrollAdj_view").val();
        $("#TglPayrollAdj_FormDelHujan").val(TglPayrollAdj_view).attr("readonly", "readonly");

        var TglPayrollAdjKata_view = $("#TglPayrollAdjKata_view").val();
        $("#TglPayrollAdjKata_FormDelHujan").val(TglPayrollAdjKata_view).attr("readonly", "readonly");

    }
</script>