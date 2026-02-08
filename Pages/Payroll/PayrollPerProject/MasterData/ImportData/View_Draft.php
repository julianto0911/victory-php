<!-- PRIMARI DATA -->
<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title text-sm">PRIMARY DATA</h3>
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
                <table class="table table-hover table-sm" id="TableIdProp">
                    <thead>
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: 6%;">ID Employee</th>
                            <th style="width: 10%;">Name</th>
                            <th>Identity</th>
                            <th>Kartu Keluarga</th>
                            <th>Birth</th>
                            <th style="width: 25%;">Address(Base on Id Card)</th>
                            <th>Notes</th>
                            <th>Status</th>
                            <th style="width: 10%;">System</th>
                            <th style="width: 3%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $NoEmployee = 1;
                        $MunculProses_Employee = 0;
                        $Qemployee = mysqli_query($koneksi, "SELECT
                                                                    payroll_ms_employee.IdEmployee,
                                                                    payroll_ms_employee.NmEmployee,
                                                                    payroll_ms_employee.IdTypePengenal,
                                                                    ms_tipe_pengenal.NmTypePengenal,
                                                                    payroll_ms_employee.IdNumber,
                                                                    payroll_ms_employee.NoKartuKeluarga,
                                                                    payroll_ms_employee.IdCountry,
                                                                    ms_country.NmCountry,
                                                                    payroll_ms_employee.Gender,
                                                                    payroll_ms_employee.BirthPlace,
                                                                    payroll_ms_employee.BirthDate,
                                                                    payroll_ms_employee.AlamatKtp,
                                                                    payroll_ms_employee.KetEmployee,
                                                                    payroll_ms_employee.StatusEmployee,
                                                                    payroll_ms_employee.StatusInputan AS StatusInputanEmp
                                                                FROM
                                                                    payroll_ms_employee,
                                                                    ms_tipe_pengenal,
                                                                    ms_country
                                                                WHERE
                                                                    payroll_ms_employee.StatusInputan = 'a' AND
                                                                    payroll_ms_employee.IdProject = '" . $IdProjectDefault . "' AND
                                                                    payroll_ms_employee.IdTypePengenal = ms_tipe_pengenal.IdTypePengenal AND
                                                                    payroll_ms_employee.IdCountry = ms_country.IdCountry 
                                                                ");

                        while ($data_Qemployee = mysqli_fetch_array($Qemployee)) {
                            $IdEmployee = $data_Qemployee['IdEmployee'];
                            $NmEmployee = $data_Qemployee['NmEmployee'];
                            $IdTypePengenal = $data_Qemployee['IdTypePengenal'];
                            $NmTypePengenal = $data_Qemployee['NmTypePengenal'];
                            $IdNumber = $data_Qemployee['IdNumber'];
                            $NoKartuKeluarga = $data_Qemployee['NoKartuKeluarga'];
                            $IdCountry = $data_Qemployee['IdCountry'];
                            $NmCountry = $data_Qemployee['NmCountry'];
                            $StatusInputanEmp = $data_Qemployee['StatusInputanEmp'];

                            $Gender = $data_Qemployee['Gender'];
                            if ($Gender == 'M') {
                                $NmGender = 'Male';
                            } else if ($Gender == 'F') {
                                $NmGender = 'Female';
                            }

                            $BirthPlace = $data_Qemployee['BirthPlace'];
                            $BirthDate = $data_Qemployee['BirthDate'];
                            $AlamatKtp = $data_Qemployee['AlamatKtp'];
                            $KetEmployee = $data_Qemployee['KetEmployee'];

                            $StatusEmployee = $data_Qemployee['StatusEmployee'];
                            if ($StatusEmployee == 'A') {
                                $NmStatusEmployee = 'Active';
                            } else if ($StatusEmployee == 'P') {
                                $NmStatusEmployee = 'Passive';
                            }


                            //Validasi
                            if ($NoKartuKeluarga == '' and $IdTypePengenal == 1) {
                                //ktp dan nomor ktp kosonng
                                $MunculProses_Employee++;
                                $BgError = 'bg-danger';
                                $CatSystem = '<quote class= "text-danger">No KK tidak bokeh kosong</quote>';
                            } else {
                                //cek no Id disisi sama dalam 1 file import baru
                                $q1 = mysqli_query($koneksi, "SELECT 
                                                                            COUNT(*) AS JumlahDupliKtp
                                                                        FROM 
                                                                            payroll_ms_employee
                                                                        WHERE
                                                                            IdNumber = '" . $IdNumber . "' AND
                                                                            StatusInputan = 'a'
                                                                        GROUP BY 
                                                                            IdNumber
                                                                    ");
                                $data_q1 = mysqli_fetch_assoc($q1);
                                $JumlahDupliKtp = $data_q1['JumlahDupliKtp'];

                                if ($JumlahDupliKtp > 1) {
                                    //ada double
                                    $MunculProses_Employee++;
                                    $BgError = 'bg-danger';
                                    $CatSystem = '<quote class= "text-danger">Ada Double No Identity <br> pada data excel baru</quote>';
                                } else {
                                    //cek No ktp harus 16 digit
                                    $JumlahStringIdNumber = strlen($IdNumber);
                                    if ($IdTypePengenal == 1 and $JumlahStringIdNumber != 16) {
                                        $MunculProses_Employee++;
                                        $BgError = 'bg-danger';
                                        $CatSystem = '<quote class= "text-danger">No KTP harus 16 digit </quote>';
                                    } else {
                                        //cek kk harus 16 digit
                                        $JumlahStringKk = strlen($NoKartuKeluarga);
                                        if ($IdTypePengenal == '1' and $JumlahStringKk != 16) {
                                            $MunculProses_Employee++;
                                            $BgError = 'bg-danger';
                                            $CatSystem = '<quote class= "text-danger">No KK harus 16 digit</quote>';
                                        } else {
                                            //cek apa sudah ada di database sebelumnya bukan dari file baru import
                                            $q2 = mysqli_query($koneksi, "SELECT
                                                                                    payroll_ms_employee.IdNumber AS IdNumberDbaCek,
                                                                                    tr_project.NmProject AS NmProjectDbaCek,
                                                                                    payroll_ms_employee.NmEmployee AS NmEmployeeDbaCek,
                                                                                    payroll_ms_employee.StatusEmployee AS StatusEmployeeDbaCek
                                                                                FROM
                                                                                    payroll_ms_employee,
                                                                                    tr_project
                                                                                WHERE
                                                                                    payroll_ms_employee.IdNumber = '" . $IdNumber . "' AND
                                                                                    payroll_ms_employee.StatusInputan != 'a' AND
                                                                                    payroll_ms_employee.IdProject = tr_project.IdProject 

                                                                                ");
                                            $Ada_q2 = mysqli_num_rows($q2);


                                            if ($Ada_q2 != 0) {
                                                $data_q2 = mysqli_fetch_assoc($q2);
                                                $NmProjectDbaCek = $data_q2['NmProjectDbaCek'];
                                                $NmEmployeeDbaCek = $data_q2['NmEmployeeDbaCek'];
                                                $StatusEmployeeDbaCek = $data_q2['StatusEmployeeDbaCek'];


                                                $MunculProses_Employee++;
                                                $BgError = 'bg-danger';

                                                //blacklist
                                                if ($StatusEmployeeDbaCek == 'B') {
                                                    $CatSystem = '<quote class= "text-danger">NIK masuk dalam daftar BLACKLIST.<br>ID terpakai di <quote class="text-warning"> ' . $NmProjectDbaCek . ' </quote><br> atas nama <quote class="text-warning"> ' . $NmEmployeeDbaCek . '</quote>';
                                                } else {
                                                    $CatSystem = '<quote class= "text-danger">ID terpakai di <quote class="text-warning"> ' . $NmProjectDbaCek . ' </quote><br> atas nama <quote class="text-warning"> ' . $NmEmployeeDbaCek . '</quote>';
                                                }
                                            } else {
                                                //All Pass
                                                $BgError = '';
                                                $CatSystem = '<quote class= "text-success text-bold">Passed</quote>';
                                            }
                                        }
                                    }
                                }
                            }

                        ?>
                            <tr>
                                <td><?php echo $NoEmployee; ?></td>
                                <td class="<?php echo $BgError; ?>"><?php echo $IdEmployee; ?></td>
                                <td>
                                    <?php echo $NmEmployee; ?><br>
                                    <quote class="text-muted"> <?php echo $NmGender; ?></quote>
                                </td>
                                <td>

                                    <?php echo $IdNumber; ?> <br>
                                    <quote class="text-muted"><?php echo $NmTypePengenal; ?></quote>
                                    <?php
                                    if ($StatusEmployeeDbaCek == 'B') {
                                        echo '<br><i class="fa-solid fa-triangle-exclamation text-danger"></i> <i class="text-danger">BLACKLIST NIK</i>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php echo $NmCountry; ?><br>
                                    <quote class="text-muted"><?php echo $NoKartuKeluarga; ?></quote>

                                </td>
                                <td>
                                    <?php echo $BirthPlace; ?><br>
                                    <quote class="text-muted"><?php echo datetoindo($BirthDate); ?></quote>
                                </td>
                                <td class="align-middle"><?php echo $AlamatKtp; ?></td>
                                <td class="align-middle"><?php echo $KetEmployee; ?></td>
                                <td class="align-middle"><?php echo $NmStatusEmployee; ?></td>

                                <td class="align-middle">
                                    <?php echo $CatSystem; ?>
                                </td>
                                <td class="align-middle">
                                    <?php
                                    if ($StatusInputanEmp == 'a') {
                                    ?>
                                        <a data-toggle="modal" data-target="#Form_EditEmp" onclick="EditEmp(<?php echo $NoEmployee; ?>);" class="btn btn-warning btn-xs"><i class="fa-solid fa-pen-to-square fa-xs"></i></a>
                                        <a data-toggle="modal" data-target="#Form_DelEmp" onclick="DelEmp(<?php echo $NoEmployee; ?>);" class="btn btn-danger btn-xs"><i class="fa-solid fa-trash fa-xs"></i></a>
                                    <?php
                                    }
                                    ?>
                                </td>
                            </tr>

                            <!-- view record -->
                            <input type="text" id="IdEmp_Emp-<?php echo $NoEmployee; ?>" value="<?php echo $IdEmployee; ?>" hidden readonly>
                            <input type="text" id="NmEmp_Emp-<?php echo $NoEmployee; ?>" value="<?php echo $NmEmployee; ?>" hidden readonly>
                            <input type="number" id="IdTypePengenal_Emp-<?php echo $NoEmployee; ?>" value="<?php echo $IdTypePengenal; ?>" hidden readonly>
                            <input type="text" id="IdNumber_Emp-<?php echo $NoEmployee; ?>" value="<?php echo $IdNumber; ?>" hidden readonly>
                            <input type="number" id="IdCountry_Emp-<?php echo $NoEmployee; ?>" value="<?php echo $IdCountry; ?>" hidden readonly>
                            <input type="text" id="NoKk_Emp-<?php echo $NoEmployee; ?>" value="<?php echo $NoKartuKeluarga; ?>" hidden readonly>

                            <input type="text" id="BirthPlace_Emp-<?php echo $NoEmployee; ?>" value="<?php echo $BirthPlace; ?>" hidden readonly>
                            <input type="text" id="BirthDate_Emp-<?php echo $NoEmployee; ?>" value="<?php echo DatePendek($BirthDate); ?>" hidden readonly>

                            <input type="text" id="AlamatKtp_Emp-<?php echo $NoEmployee; ?>" value="<?php echo $AlamatKtp; ?>" hidden readonly>
                            <input type="text" id="KetEmployee_Emp-<?php echo $NoEmployee; ?>" value="<?php echo $KetEmployee; ?>" hidden readonly>
                            <input type="text" id="StatusEmployee-<?php echo $NoEmployee; ?>" value="<?php echo $StatusEmployee; ?>" hidden readonly>

                            <input type="text" id="Gender_Emp-<?php echo $NoEmployee; ?>" value="<?php echo $Gender; ?>" hidden readonly>

                        <?php
                            $NoEmployee++;
                        }

                        ?>




                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- table properties -->
    <script>
        $(function() {
            $("#TableIdProp").DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "buttons": ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#TableIdProp_wrapper .col-md-6:eq(0)');
        });
    </script>

    <!-- edit -->
    <script>
        function EditEmp(NoEmployee) {
            $("#PesanError_EditEmp, #BtnReset_EditEmp, #Loading_EditEmp").hide();
            $("#ModalTitle_EditEmp").html("Edit Primary Data");
            $('#Form_EditEmp').modal({
                backdrop: 'static',
                keyboard: false
            })

            //default
            var IdProject_viewDraft = $("#IdProject_viewDraft").val();
            $("#IdProject_FormEditEmp").val(IdProject_viewDraft).attr("readonly", "readonly");

            var NmProject_viewDraft = $("#NmProject_viewDraft").val();
            $("#NmProject_FormEditEmp").val(NmProject_viewDraft).attr("readonly", "readonly");

            //Kontent
            var IdEmp_Emp = $("#IdEmp_Emp-" + NoEmployee).val();
            $("#IdEmp_FormEditEmp").val(IdEmp_Emp).attr("readonly", "readonly");

            var NmEmp_Emp = $("#NmEmp_Emp-" + NoEmployee).val();
            $("#NmEmp_FormEditEmp").val(NmEmp_Emp);

            var IdTypePengenal_Emp = $("#IdTypePengenal_Emp-" + NoEmployee).val();
            $("#IdTypePengenal_FormEditEmp").val(IdTypePengenal_Emp);

            var IdNumber_Emp = $("#IdNumber_Emp-" + NoEmployee).val();
            $("#IdNumber_FormEditEmp").val(IdNumber_Emp);

            var IdCountry_Emp = $("#IdCountry_Emp-" + NoEmployee).val();
            $("#IdCountry_FormEditEmp").val(IdCountry_Emp);

            var NoKk_Emp = $("#NoKk_Emp-" + NoEmployee).val();
            $("#NoKk_FormEditEmp").val(NoKk_Emp);

            var BirthPlace_Emp = $("#BirthPlace_Emp-" + NoEmployee).val();
            $("#BirthPlace_FormEditEmp").val(BirthPlace_Emp);

            var BirthDate_Emp = $("#BirthDate_Emp-" + NoEmployee).val();
            $("#BirthDate_FormEditEmp").val(BirthDate_Emp);

            var AlamatKtp_Emp = $("#AlamatKtp_Emp-" + NoEmployee).val();
            $("#AlamatKtp_FormEditEmp").val(AlamatKtp_Emp);

            var KetEmployee_Emp = $("#KetEmployee_Emp-" + NoEmployee).val();
            $("#KetEmployee_FormEditEmp").val(KetEmployee_Emp);

            var StatusEmployee = $("#StatusEmployee-" + NoEmployee).val();
            $("#StatusEmployee_FormEditEmp").val(StatusEmployee);

            var Gender_Emp = $("#Gender_Emp-" + NoEmployee).val();
            $("#Gender_FormEditEmp").val(Gender_Emp);

        }
    </script>

    <!-- delete -->
    <script>
        function DelEmp(NoEmployee) {
            $("#PesanError_DelEmp, #BtnReset_DelEmp, #Loading_DelEmp").hide();
            $("#ModalTitle_DelEmp").html("Delete Primary Data");
            $('#Form_DelEmp').modal({
                backdrop: 'static',
                keyboard: false
            })

            //default
            var IdProject_viewDraft = $("#IdProject_viewDraft").val();
            $("#IdProject_FormDelEmp").val(IdProject_viewDraft).attr("readonly", "readonly");

            var NmProject_viewDraft = $("#NmProject_viewDraft").val();
            $("#NmProject_FormDelEmp").val(NmProject_viewDraft).attr("readonly", "readonly");

            //Kontent
            var IdEmp_Emp = $("#IdEmp_Emp-" + NoEmployee).val();
            $("#IdEmp_FormDelEmp").val(IdEmp_Emp).attr("readonly", "readonly");

            var NmEmp_Emp = $("#NmEmp_Emp-" + NoEmployee).val();
            $("#NmEmp_FormDelEmp").val(NmEmp_Emp);

        }
    </script>


</div>



<!-- TAX DATA -->
<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title text-sm">TAX DATA</h3>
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
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-hover table-sm" id="TableTaxId">
                            <thead>
                                <tr>
                                    <th style="width: 3%;">No</th>
                                    <th style="width: 6%;">ID Employee</th>
                                    <th style="width: 10%;">Name</th>
                                    <th>Npwp</th>
                                    <th>Subject Pajak</th>
                                    <th>Status PTKP</th>
                                    <th style="width: 10%;">System</th>
                                    <th style="width: 3%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoTax = 1;
                                $MunculProses_Tax = 0;
                                $Qtax = mysqli_query($koneksi, "SELECT
                                                                        payroll_ms_employee.IdEmployee AS IdEmployeeTax,
                                                                        payroll_ms_employee.NmEmployee AS NmEmployeeTax,
                                                                        payroll_ms_employee_tax.Npwp,
                                                                        payroll_ms_employee_tax.IdStatusPtkp,
                                                                        ms_status_ptkp.NmStatusPtkp,
                                                                        payroll_ms_employee_tax.IdSubjectPajak
                                                                    FROM
                                                                        payroll_ms_employee,
                                                                        payroll_ms_employee_tax,
                                                                        ms_status_ptkp
                                                                    WHERE
                                                                        payroll_ms_employee.IdEmployee = payroll_ms_employee_tax.IdEmployee AND
                                                                        payroll_ms_employee_tax.StatusInputan = 'a' AND
                                                                        payroll_ms_employee_tax.IdStatusPtkp = ms_status_ptkp.IdStatusPtkp AND
                                                                        payroll_ms_employee.IdProject = '" . $IdProjectDefault . "'
                                    
                                                                ");
                                while ($data_Qtax = mysqli_fetch_assoc($Qtax)) {
                                    $IdEmployeeTax = $data_Qtax['IdEmployeeTax'];
                                    $NmEmployeeTax = $data_Qtax['NmEmployeeTax'];
                                    $Npwp = $data_Qtax['Npwp'];
                                    $IdStatusPtkp = $data_Qtax['IdStatusPtkp'];
                                    $NmStatusPtkp = $data_Qtax['NmStatusPtkp'];

                                    $IdSubjectPajak = $data_Qtax['IdSubjectPajak'];
                                    if ($IdSubjectPajak == 1) {
                                        $NmSubjectPajak = 'Pegawai Tetap';
                                    } else if ($IdSubjectPajak == 2) {
                                        $NmSubjectPajak = 'Pegawai Tidak Tetap';
                                    }

                                    //VALIDASI

                                    $q3 = mysqli_query($koneksi, "SELECT 
                                                                            COUNT(*) AS JumlahDupliNpwp
                                                                        FROM 
                                                                            payroll_ms_employee_tax
                                                                        WHERE
                                                                            Npwp = '" . $Npwp . "' AND
                                                                            StatusInputan = 'a'
                                                                        GROUP BY 
                                                                            Npwp
                                                                       
                                                                    ");
                                    $data_q3 = mysqli_fetch_assoc($q3);
                                    $JumlahDupliNpwp = $data_q3['JumlahDupliNpwp'];

                                    if ($Npwp != '' and $JumlahDupliNpwp > 1) {
                                        $MunculProses_Tax++;
                                        $BgError_Tax = 'bg-danger';
                                        $CatSystem_Tax = '<quote class= "text-danger">No Npwp double pada file excel baru </quote>';
                                    } else {
                                        //npwp sudah dipakai di status lain 
                                        $q4 = mysqli_query($koneksi, "SELECT
                                                                                payroll_ms_employee_tax.Npwp AS NpwpDbaCek,
                                                                                payroll_ms_employee.NmEmployee AS NmEmployeeNpwpDbaCek,
                                                                                tr_project.NmProject AS NmProjectNpwpDbaCek
                                                                            FROM
                                                                                payroll_ms_employee_tax,
                                                                                payroll_ms_employee,
                                                                                tr_project
                                                                            WHERE
                                                                                payroll_ms_employee_tax.Npwp = '" . $Npwp . "' AND
                                                                                payroll_ms_employee_tax.StatusInputan != 'a'  AND
                                                                                payroll_ms_employee_tax.IdEmployee = payroll_ms_employee.IdEmployee AND
                                                                                payroll_ms_employee.IdProject = tr_project.IdProject


                                                                            ");
                                        $Ada_q4 = mysqli_num_rows($q4);

                                        if ($Ada_q4 != 0 and $Ada_q4 == '') {
                                            $data_q4 = mysqli_fetch_assoc($q4);
                                            $NmProjectNpwpDbaCek = $data_q4['NmProjectNpwpDbaCek'];
                                            $NmEmployeeNpwpDbaCek = $data_q4['NmEmployeeNpwpDbaCek'];

                                            $MunculProses_Tax++;
                                            $BgError_Tax = 'bg-danger';
                                            $CatSystem_Tax = '<quote class= "text-danger">NPWP terpakai di <quote class="text-warning"> ' . $NmProjectNpwpDbaCek . ' </quote><br> atas nama <quote class="text-warning"> ' . $NmEmployeeNpwpDbaCek . '</quote>';
                                        } else {
                                            //All Pass
                                            $BgError_Tax = '';
                                            $CatSystem_Tax = '<quote class= "text-success text-bold">Passed</quote>';
                                        }
                                    }

                                ?>
                                    <tr>
                                        <td><?php echo $NoTax; ?></td>
                                        <td class="<?php echo $BgError_Tax; ?>"><?php echo $IdEmployeeTax; ?></td>
                                        <td><?php echo $NmEmployeeTax; ?></td>
                                        <td><?php echo $Npwp; ?></td>
                                        <td><?php echo $NmSubjectPajak; ?></td>
                                        <td><?php echo $NmStatusPtkp; ?></td>
                                        <td><?php echo $CatSystem_Tax; ?></td>
                                        <td class="text-center">
                                            <?php
                                            if ($StatusInputanEmp == 'a') {
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_EditTax" onclick="EditTax(<?php echo $NoTax; ?>);" class="btn btn-warning btn-xs"><i class="fa-solid fa-pen-to-square fa-xs"></i></a>
                                            <?php
                                            }
                                            ?>
                                        </td>
                                    </tr>

                                    <input type="text" id="IdEmp_Tax-<?php echo $NoTax; ?>" value="<?php echo $IdEmployeeTax; ?>" hidden readonly>
                                    <input type="text" id="NmEmp_Tax-<?php echo $NoTax; ?>" value="<?php echo $NmEmployeeTax; ?>" hidden readonly>
                                    <input type="text" id="Npwp_Tax-<?php echo $NoTax; ?>" value="<?php echo $Npwp; ?>" hidden readonly>
                                    <input type="text" id="IdSubjectPajak_Tax-<?php echo $NoTax; ?>" value="<?php echo $IdSubjectPajak; ?>" hidden readonly>
                                    <input type="text" id="IdStatusPtkp_Tax-<?php echo $NoTax; ?>" value="<?php echo $IdStatusPtkp; ?>" hidden readonly>

                                <?php
                                    $NoTax++;
                                }

                                ?>

                            </tbody>

                        </table>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- table properties -->
    <script>
        $(function() {
            $("#TableTaxId").DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "buttons": ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#TableTaxId_wrapper .col-md-6:eq(0)');
        });
    </script>

    <!-- edit npwp -->
    <script>
        function EditTax(NoTax) {
            $("#PesanError_EditTax, #BtnReset_EditTax, #Loading_EditTax").hide();
            $("#ModalTitle_EditTax").html("Edit NPWP Data");
            $('#Form_EditTax').modal({
                backdrop: 'static',
                keyboard: false
            })

            //default
            var IdProject_viewDraft = $("#IdProject_viewDraft").val();
            $("#IdProject_FormEditTax").val(IdProject_viewDraft).attr("readonly", "readonly");

            var NmProject_viewDraft = $("#NmProject_viewDraft").val();
            $("#NmProject_FormEditTax").val(NmProject_viewDraft).attr("readonly", "readonly");

            //Kontent
            var IdEmp_Tax = $("#IdEmp_Tax-" + NoTax).val();
            $("#IdEmp_FormEditTax").val(IdEmp_Tax).attr("readonly", "readonly");

            var NmEmp_Tax = $("#NmEmp_Tax-" + NoTax).val();
            $("#NmTax_FormEditTax").val(NmEmp_Tax).attr("readonly", "readonly");

            var IdSubjectPajak_Tax = $("#IdSubjectPajak_Tax-" + NoTax).val();
            $("#IdSubjectPajak_FormEditTax").val(IdSubjectPajak_Tax);


            var IdStatusPtkp_Tax = $("#IdStatusPtkp_Tax-" + NoTax).val();
            $("#IdStatusPtkp_FormEditTax").val(IdStatusPtkp_Tax);

            var Npwp_Tax = $("#Npwp_Tax-" + NoTax).val();
            $("#Npwp_FormEditTax").val(Npwp_Tax);
        }
    </script>




</div>



<!-- JOB DATA -->
<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title text-sm">JOB DESC DATA</h3>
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
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-hover table-sm" id="TableJobId">
                            <thead>
                                <tr>
                                    <th style="width: 3%;">No</th>
                                    <th style="width: 6%;">ID Employee</th>
                                    <th style="width: 10%;">Name</th>
                                    <th>Start Date</th>
                                    <th>Recruitment</th>
                                    <th>Division</th>
                                    <th>Finger ID</th>
                                    <th>Equipment ID</th>
                                    <th>Duty</th>
                                    <th style="width: 10%;">System</th>
                                    <th style="width: 3%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoJob = 1;
                                $MunculProses_Job = 0;
                                $Qjob = mysqli_query($koneksi, "SELECT
                                                                        payroll_ms_employee_job.IdEmployee AS IdEmployeeJob,
                                                                        payroll_ms_employee.NmEmployee AS NmEmployeeJob,
                                                                        payroll_ms_employee_job.StartWork,
                                                                        payroll_ms_employee_job.Recruitment,
                                                                        payroll_ms_employee_job.IdDivision,
                                                                        sys_division.NmDivision,
                                                                        payroll_ms_employee_job.FingerCode,
                                                                        payroll_ms_employee_job.EquipCode,
                                                                        payroll_ms_employee_job.IdUserLevel,
                                                                        sys_user_level.NmUserLevel,
                                                                        payroll_ms_employee_job.IdJobdeskDiv,
                                                                        ms_jobdesk_divisi.NmJobdeskDiv,
                                                                        payroll_ms_employee_job.IdDuty,
                                                                        ms_duty.NmDuty,
                                                                        payroll_ms_employee_job.StatusKerja


                                                                    FROM
                                                                        payroll_ms_employee_job,
                                                                        payroll_ms_employee,
                                                                        sys_division,
                                                                        sys_user_level,
                                                                        ms_jobdesk_divisi,
                                                                        ms_duty
                                                                    WHERE
                                                                        payroll_ms_employee_job.StatusInputan = 'a' AND
                                                                        payroll_ms_employee_job.IdEmployee = payroll_ms_employee.IdEmployee AND
                                                                        payroll_ms_employee.IdProject = '" . $IdProjectDefault . "' AND
                                                                        payroll_ms_employee_job.IdDivision = sys_division.IdDivison AND
                                                                        payroll_ms_employee_job.IdUserLevel = sys_user_level.IdUserLevel AND
                                                                        payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv AND
                                                                        payroll_ms_employee_job.IdDuty = ms_duty.IdDuty


                                    
                                                                ");
                                while ($data_Qjob = mysqli_fetch_assoc($Qjob)) {
                                    $IdEmployeeJob = $data_Qjob['IdEmployeeJob'];
                                    $NmEmployeeJob = $data_Qjob['NmEmployeeJob'];
                                    $StartWork = $data_Qjob['StartWork'];

                                    $Recruitment = $data_Qjob['Recruitment'];
                                    if ($Recruitment == 'L') {
                                        $RecruitmentName = 'Local';
                                    } else if ($Recruitment == 'H') {
                                        $RecruitmentName = 'HR';
                                    }

                                    $IdDivision = $data_Qjob['IdDivision'];
                                    $NmDivision = $data_Qjob['NmDivision'];
                                    $FingerCode = $data_Qjob['FingerCode'];
                                    $EquipCode = $data_Qjob['EquipCode'];

                                    $NmUserLevel = $data_Qjob['NmUserLevel'];
                                    $NmJobdeskDiv = $data_Qjob['NmJobdeskDiv'];
                                    $NmDuty = $data_Qjob['NmDuty'];

                                    $StatusKerja = $data_Qjob['StatusKerja'];
                                    if ($StatusKerja == 'T') {
                                        $NmStatusKerja = 'Pegawai Tetap';
                                    } else if ($StatusKerja == 'K') {
                                        $NmStatusKerja = 'Pegawai Kontrak';
                                    }

                                    $IdUserLevel_Job = $data_Qjob['IdUserLevel'];
                                    $IdJobdeskDiv  = $data_Qjob['IdJobdeskDiv'];
                                    $IdDuty  = $data_Qjob['IdDuty'];

                                    //VALIDASI
                                    //finger ID pada file import baru
                                    $q5 = mysqli_query($koneksi, "SELECT 
                                                                            COUNT(*) AS JumlahDupliFinger
                                                                        FROM 
                                                                            payroll_ms_employee_job,
                                                                            payroll_ms_employee
                                                                        WHERE
                                                                            payroll_ms_employee_job.FingerCode = '" . $FingerCode . "' AND
                                                                            payroll_ms_employee_job.IdEmployee  = payroll_ms_employee.IdEmployee AND
                                                                            payroll_ms_employee.IdProject = '" . $IdProjectDefault . "'
                                                                        GROUP BY 
                                                                            FingerCode
                                                                        ");
                                    $data_q5 = mysqli_fetch_assoc($q5);
                                    $JumlahDupliFinger = $data_q5['JumlahDupliFinger'];

                                    if ($FingerCode != '' and $JumlahDupliFinger > 1) {
                                        //ada duplikat fingercode
                                        $MunculProses_Job++;
                                        $BgError_Job = 'bg-danger';
                                        $CatSystem_Job = '<quote class= "text-danger">Ada double finger code';
                                    } else {
                                        //ada double no equipment
                                        $q6 = mysqli_query($koneksi, "SELECT 
                                                                            COUNT(*) AS JumlahDupliEquip
                                                                        FROM 
                                                                            payroll_ms_employee_job,
                                                                            payroll_ms_employee
                                                                        WHERE
                                                                            payroll_ms_employee_job.EquipCode = '" . $EquipCode . "' AND
                                                                            payroll_ms_employee_job.IdEmployee  = payroll_ms_employee.IdEmployee AND
                                                                            payroll_ms_employee.IdProject = '" . $IdProjectDefault . "'
                                                                        GROUP BY 
                                                                            EquipCode
                                                                        ");
                                        $data_q6 = mysqli_fetch_assoc($q6);
                                        $JumlahDupliEquip = $data_q6['JumlahDupliEquip'];

                                        if ($EquipCode != '' and  $JumlahDupliEquip > 1) {
                                            //double equip code
                                            $MunculProses_Job++;
                                            $BgError_Job = 'bg-danger';
                                            $CatSystem_Job = '<quote class= "text-danger">Ada double Equipment code';
                                        } else {
                                            //All Pass
                                            $BgError_Job = '';
                                            $CatSystem_Job = '<quote class= "text-success text-bold">Passed</quote>';
                                        }
                                    }


                                ?>
                                    <tr>
                                        <td><?php echo $NoJob; ?></td>
                                        <td class="<?php echo $BgError_Job; ?>"><?php echo $IdEmployeeJob; ?></td>
                                        <td><?php echo $NmEmployeeJob; ?></td>
                                        <td>
                                            <?php echo datetoindo($StartWork); ?><br>
                                            <?php echo $NmStatusKerja; ?>
                                        </td>
                                        <td><?php echo $RecruitmentName; ?></td>
                                        <td>
                                            <?php echo $NmDivision; ?><br>
                                            <?php echo $NmUserLevel; ?>
                                        </td>
                                        <td><?php echo $FingerCode; ?></td>
                                        <td><?php echo $EquipCode; ?></td>
                                        <td>
                                            <?php echo $NmJobdeskDiv; ?><br>
                                            <?php echo $NmDuty; ?>
                                        </td>
                                        <td><?php echo $CatSystem_Job; ?></td>
                                        <td class="text-center">
                                            <?php
                                            if ($StatusInputanEmp == 'a') {
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_EditJob" onclick="EditJob(<?php echo $NoJob; ?>);" class="btn btn-warning btn-xs"><i class="fa-solid fa-pen-to-square fa-xs"></i></a>
                                            <?php
                                            }
                                            ?>
                                        </td>
                                    </tr>


                                    <input type="text" id="IdEmp_Job-<?php echo $NoJob; ?>" value="<?php echo $IdEmployeeJob; ?>" hidden readonly>
                                    <input type="text" id="NmEmp_Job-<?php echo $NoJob; ?>" value="<?php echo $NmEmployeeJob; ?>" hidden readonly>

                                    <input type="text" id="StartWork_Job-<?php echo $NoJob; ?>" value="<?php echo DatePendek($StartWork); ?>" hidden readonly>
                                    <input type="text" id="IdRecruit_Job-<?php echo $NoJob; ?>" value="<?php echo $Recruitment; ?>" hidden readonly>
                                    <input type="text" id="StatusKerja_Job-<?php echo $NoJob; ?>" value="<?php echo $StatusKerja; ?>" hidden readonly>

                                    <input type="text" id="IdUserLevel_Job-<?php echo $NoJob; ?>" value="<?php echo $IdUserLevel_Job; ?>" hidden readonly>
                                    <input type="text" id="IdJobdeskDiv_Job-<?php echo $NoJob; ?>" value="<?php echo $IdJobdeskDiv; ?>" hidden readonly>
                                    <input type="text" id="IdDuty_Job-<?php echo $NoJob; ?>" value="<?php echo $IdDuty; ?>" hidden readonly>

                                    <input type="text" id="IdDivision_Job-<?php echo $NoJob; ?>" value="<?php echo $IdDivision; ?>" hidden readonly>
                                    <input type="text" id="FingerCode_Job-<?php echo $NoJob; ?>" value="<?php echo $FingerCode; ?>" hidden readonly>
                                    <input type="text" id="EquipCode_Job-<?php echo $NoJob; ?>" value="<?php echo $EquipCode; ?>" hidden readonly>

                                <?php
                                    $NoJob++;
                                }
                                ?>
                            </tbody>
                        </table>



                    </div>
                </div>

                <!-- table properties -->
                <script>
                    $(function() {
                        $("#TableJobId").DataTable({
                            "paging": true,
                            "lengthChange": true,
                            "searching": true,
                            "ordering": true,
                            "info": true,
                            "autoWidth": true,
                            "responsive": true,
                            "buttons": ["copy", "csv", "excel", "pdf", "print"]
                        }).buttons().container().appendTo('#TableJobId_wrapper .col-md-6:eq(0)');
                    });
                </script>

                <!-- edit Job -->
                <script>
                    function EditJob(NoJob) {
                        $("#PesanError_EditJob, #BtnReset_EditJob, #Loading_EditJob").hide();
                        $("#ModalTitle_EditJob").html("Edit Job Desc Data");
                        $('#Form_EditJob').modal({
                            backdrop: 'static',
                            keyboard: false
                        })

                        //default
                        var IdProject_viewDraft = $("#IdProject_viewDraft").val();
                        $("#IdProject_FormEditJob").val(IdProject_viewDraft).attr("readonly", "readonly");

                        var NmProject_viewDraft = $("#NmProject_viewDraft").val();
                        $("#NmProject_FormEditJob").val(NmProject_viewDraft).attr("readonly", "readonly");

                        //Kontent
                        var IdEmp_Job = $("#IdEmp_Job-" + NoJob).val();
                        $("#IdEmp_FormEditJob").val(IdEmp_Job).attr("readonly", "readonly");

                        var NmEmp_Job = $("#NmEmp_Job-" + NoJob).val();
                        $("#NmEmp_FormEditJob").val(NmEmp_Job).attr("readonly", "readonly");

                        var StartWork_Job = $("#StartWork_Job-" + NoJob).val();
                        $("#StartWork_FormEditJob").val(StartWork_Job);

                        var IdRecruit_Job = $("#IdRecruit_Job-" + NoJob).val();
                        $("#IdRecruit_FormEditJob").val(IdRecruit_Job);

                        var StatusKerja_Job = $("#StatusKerja_Job-" + NoJob).val();
                        $("#StatusKerja_FormEditJob").val(StatusKerja_Job);

                        var IdDivision_Job = $("#IdDivision_Job-" + NoJob).val();
                        $("#IdDivision_FormEditJob").val(IdDivision_Job);

                        var IdUserLevel_Job = $("#IdUserLevel_Job-" + NoJob).val();
                        $("#IdUserLevel_FormEditJob").val(IdUserLevel_Job);

                        var IdJobdeskDiv_Job = $("#IdJobdeskDiv_Job-" + NoJob).val();
                        $("#IdJobdeskDiv_FormEditJob").val(IdJobdeskDiv_Job);

                        var IdDuty_Job = $("#IdDuty_Job-" + NoJob).val();
                        $("#IdDuty_FormEditJob").val(IdDuty_Job);

                        var FingerCode_Job = $("#FingerCode_Job-" + NoJob).val();
                        $("#FingerCode_FormEditJob").val(FingerCode_Job);

                        var EquipCode_Job = $("#EquipCode_Job-" + NoJob).val();
                        $("#EquipCode_FormEditJob").val(EquipCode_Job);
                    }
                </script>

            </div>
        </div>
    </div>
</div>


<!-- BANK Data -->
<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title text-sm">BANK DATA</h3>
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
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-hover table-sm" id="TableBankId">
                            <thead>
                                <tr>
                                    <th style="width: 3%;">No</th>
                                    <th style="width: 6%;">ID Employee</th>
                                    <th style="width: 10%;">Name</th>
                                    <th>Bank</th>
                                    <th>Account</th>
                                    <th>Default</th>
                                    <th>Note</th>
                                    <th style="width: 10%;">System</th>
                                    <th style="width: 3%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoBank = 1;
                                $MunculProses_Bank = 0;
                                $QBank = mysqli_query($koneksi, "SELECT  
                                                                        payroll_ms_employee_bank.NoRekening,
                                                                        ms_bank_umum.NmBankUmum,
                                                                        payroll_ms_employee_bank.IdEmployee AS IdEmployeeBank,
                                                                        payroll_ms_employee.NmEmployee AS NmEmployeeBank,
                                                                        payroll_ms_employee_bank.NmCabang,
                                                                        payroll_ms_employee_bank.NmRekening,
                                                                        payroll_ms_employee_bank.AsDefault AS AsDefaultBank,
                                                                        payroll_ms_employee_bank.StatusRekening,
                                                                        payroll_ms_employee_bank.CatCabang AS CatRekening,
                                                                        payroll_ms_employee_bank.IdBankUmum,
                                                                        payroll_ms_employee_bank.IdEmpBank  AS IdEmpBank1
                                                                    FROM
                                                                        payroll_ms_employee_bank,
                                                                        ms_bank_umum,
                                                                        payroll_ms_employee
                                                                    WHERE
                                                                        payroll_ms_employee_bank.IdBankUmum = ms_bank_umum.IdBankUmum AND
                                                                        payroll_ms_employee_bank.IdProject = '" . $IdProjectDefault . "' AND
                                                                        payroll_ms_employee_bank.StatusInputan = 'a' AND
                                                                        payroll_ms_employee_bank.IdEmployee = payroll_ms_employee.IdEmployee
                                                                        
                                                            ");

                                while ($data_QBank = mysqli_fetch_assoc($QBank)) {
                                    $IdEmployeeBank = $data_QBank['IdEmployeeBank'];
                                    $NmEmployeeBank = $data_QBank['NmEmployeeBank'];


                                    $NoRekening = $data_QBank['NoRekening'];
                                    $NmBankUmum = $data_QBank['NmBankUmum'];
                                    $IdBankUmum = $data_QBank['IdBankUmum'];

                                    $NmCabang = $data_QBank['NmCabang'];
                                    $NmRekening = $data_QBank['NmRekening'];

                                    $AsDefaultBank = $data_QBank['AsDefaultBank'];
                                    if ($AsDefaultBank == 'y') {
                                        $NmAsDefaultBank = '<quote class="text-success"><i class="fa-solid fa-square-check"></i></quote>';
                                    } else if ($AsDefaultBank == 'n') {
                                        $NmAsDefaultBank = '';
                                    }

                                    $CatRekening = $data_QBank['CatRekening'];

                                    $IdEmpBank1 = $data_QBank['IdEmpBank1'];

                                    //cek double nomor rekening
                                    $q7 = mysqli_query($koneksi, "SELECT
                                                                        payroll_ms_employee_bank.IdEmpBank AS IdEmpBankCek
                                                                    FROM
                                                                        payroll_ms_employee_bank
                                                                    WHERE
                                                                        NoRekening = '" . $NoRekening . "'                                       
                                                                    ");
                                    $JumlahDupliRek = mysqli_num_rows($q7);

                                    if ($JumlahDupliRek > 1) {
                                        //ada duplikat norek
                                        $MunculProses_Bank++;
                                        $BgError_Bank = 'bg-danger';
                                        $CatSystem_Bank = '<quote class= "text-danger">Nomor rekening ini sudah dipakai';
                                    } else {
                                        //All Pass
                                        $BgError_Bank = '';
                                        $CatSystem_Bank = '<quote class= "text-success text-bold">Passed</quote>';
                                    }




                                ?>
                                    <tr>
                                        <td><?php echo $NoBank; ?></td>
                                        <td class="<?php echo $BgError_Bank; ?>"><?php echo $IdEmployeeBank; ?></td>
                                        <td><?php echo $NmEmployeeBank; ?></td>
                                        <td>
                                            <?php echo $NmBankUmum; ?><br>
                                            <quote class="text-muted"><?php echo $NmCabang; ?></quote>
                                        </td>
                                        <td>
                                            <?php echo $NoRekening; ?><br>
                                            <quote class="text-muted"><?php echo ucwords(strtolower($NmRekening)); ?></quote>
                                        </td>
                                        <td><?php echo $NmAsDefaultBank; ?></td>
                                        <td><?php echo $CatRekening; ?></td>
                                        <td><?php echo $CatSystem_Bank; ?></td>
                                        <td class="text-center">
                                            <?php
                                            if ($StatusInputanEmp == 'a') {
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_EditBank" onclick="EditBank(<?php echo $NoBank; ?>);" class="btn btn-warning btn-xs"><i class="fa-solid fa-pen-to-square fa-xs"></i></a>
                                            <?php
                                            }
                                            ?>
                                        </td>
                                    </tr>

                                    <input type="text" id="IdEmpBank1-<?php echo $NoBank; ?>" value="<?php echo $IdEmpBank1; ?>" readonly hidden>
                                    <input type="text" id="IdEmp_Bank-<?php echo $NoBank; ?>" value="<?php echo $IdEmployeeBank; ?>" readonly hidden>
                                    <input type="text" id="NmEmp_Bank-<?php echo $NoBank; ?>" value="<?php echo $NmEmployeeBank; ?>" readonly hidden>

                                    <input type="number" id="IdBankUmum_Bank-<?php echo $NoBank; ?>" value="<?php echo $IdBankUmum; ?>" readonly hidden>
                                    <input type="text" id="NmRekening_Bank-<?php echo $NoBank; ?>" value="<?php echo $NmRekening; ?>" readonly hidden>
                                    <input type="text" id="NoRekening_Bank-<?php echo $NoBank; ?>" value="<?php echo $NoRekening; ?>" readonly hidden>

                                    <input type="text" id="NmCabang_Bank-<?php echo $NoBank; ?>" value="<?php echo $NmCabang; ?>" readonly hidden>
                                    <input type="text" id="CatRekening_Bank-<?php echo $NoBank; ?>" value="<?php echo $CatRekening; ?>" readonly hidden>



                                <?php
                                    $NoBank++;
                                }
                                ?>

                            </tbody>
                        </table>

                    </div>
                </div>

                <!-- table properties -->
                <script>
                    $(function() {
                        $('#TableBankId').DataTable({
                            "paging": true,
                            "lengthChange": true,
                            "searching": true,
                            "ordering": true,
                            "info": true,
                            "autoWidth": true,
                            "responsive": true,
                            "order": [1, "asc"],
                        });
                    });
                </script>

                <!-- EditBank -->
                <script>
                    function EditBank(NoBank) {
                        $("#PesanError_EditBank, #BtnReset_EditBank, #Loading_EditBank").hide();
                        $("#ModalTitle_EditBank").html("Edit Bank Data");
                        $('#Form_EditBank').modal({
                            backdrop: 'static',
                            keyboard: false
                        })

                        //default
                        var IdProject_viewDraft = $("#IdProject_viewDraft").val();
                        $("#IdProject_FormEditBank").val(IdProject_viewDraft).attr("readonly", "readonly");

                        var NmProject_viewDraft = $("#NmProject_viewDraft").val();
                        $("#NmProject_FormEditBank").val(NmProject_viewDraft).attr("readonly", "readonly");

                        //Kontent
                        var IdEmp_Bank = $("#IdEmp_Bank-" + NoBank).val();
                        $("#IdEmp_FormEditBank").val(IdEmp_Bank).attr("readonly", "readonly");

                        var NmEmp_Bank = $("#NmEmp_Bank-" + NoBank).val();
                        $("#NmEmp_FormEditBank").val(NmEmp_Bank).attr("readonly", "readonly");

                        var IdBankUmum_Bank = $("#IdBankUmum_Bank-" + NoBank).val();
                        $("#IdBankUmum_FormEditBank").val(IdBankUmum_Bank).select2();

                        var NmRekening_Bank = $("#NmRekening_Bank-" + NoBank).val();
                        $("#NmRekening_FormEditBank").val(NmRekening_Bank);

                        var NoRekening_Bank = $("#NoRekening_Bank-" + NoBank).val();
                        $("#NoRekening_FormEditBank").val(NoRekening_Bank);

                        var NmCabang_Bank = $("#NmCabang_Bank-" + NoBank).val();
                        $("#NmCabang_FormEditBank").val(NmCabang_Bank);

                        var CatRekening_Bank = $("#CatRekening_Bank-" + NoBank).val();
                        $("#CatRekening_FormEditBank").val(CatRekening_Bank);

                        var IdEmpBank1 = $("#IdEmpBank1-" + NoBank).val();
                        $("#IdEmpBank1_FormEditBank").val(IdEmpBank1).attr("readonly", "readonly");






                    }
                </script>

            </div>
        </div>
    </div>
</div>

<?php
if ($NoBank == $NoEmployee and $NoEmployee == $NoTax and $NoTax == $NoJob) {
    $AdaDataSemua = 'OK';
} else {
    $AdaDataSemua = 'NOTOK';
}

//echo 'AdaDataSemua = ' . $AdaDataSemua;
?>



<!-- Action -->
<div class="row">
    <div class="col-sm">
        <div class='card'>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm text-right">
                        <a data-toggle="modal" data-target="#Form_DeleteAll" onclick="DeleteAll();" class="btn btn-danger col-2">Delete All</a>

                        <?php
                        if ($MunculProses_Employee == 0 and $MunculProses_Tax == 0 and $MunculProses_Job == 0 and $MunculProses_Bank == 0 and $AdaDataSemua == 'OK') {
                        ?>
                            <a data-toggle="modal" data-target="#Form_Selesai" onclick="Selesai();" class="btn btn-success col-2">Finalize the process</a>
                        <?php
                        } else {
                        ?>
                            <a class="btn btn-success disabled">Finalize the process</a>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- delete all-->
    <script>
        function DeleteAll() {
            $("#PesanError_DelAll, #BtnReset_DelAll, #Loading_DelAll").hide();
            $("#ModalTitle_DelAll").html("Delete All Data");
            $('#Form_DelAll').modal({
                backdrop: 'static',
                keyboard: false
            })

            //default
            var IdProject_viewDraft = $("#IdProject_viewDraft").val();
            $("#IdProject_FormDelAll").val(IdProject_viewDraft).attr("readonly", "readonly");

            var NmProject_viewDraft = $("#NmProject_viewDraft").val();
            $("#NmProject_FormDelAll").val(NmProject_viewDraft).attr("readonly", "readonly");

        }
    </script>

    <!-- Selesaikan all-->
    <script>
        function Selesai() {
            $("#PesanError_Selesai, #BtnReset_Selesai, #Loading_Selesai").hide();
            $("#ModalTitle_Selesai").html("Finalize the process");
            $('#Form_Selesai').modal({
                backdrop: 'static',
                keyboard: false
            })

            //default
            var IdProject_viewDraft = $("#IdProject_viewDraft").val();
            $("#IdProject_FormSelesai").val(IdProject_viewDraft).attr("readonly", "readonly");

            var NmProject_viewDraft = $("#NmProject_viewDraft").val();
            $("#NmProject_FormSelesai").val(NmProject_viewDraft).attr("readonly", "readonly");

        }
    </script>






</div>