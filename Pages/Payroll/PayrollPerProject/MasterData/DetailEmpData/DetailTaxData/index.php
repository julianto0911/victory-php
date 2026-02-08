<div class="row">
    <div class="col-sm">
        <blockquote class='bg-dark quote-secondary'>
            <div class="row">
                <div class="col-sm">

                </div>
                <div class="col-sm-4 text-right">
                    <a data-toggle="modal" data-target="#Form_EditTax" onclick="EditTax();" class="btn btn-solid btn-xs btn-warning col-2">Edit</a>
                </div>
            </div>

            <dl class="row">
                <dt class="col-sm-4 text-bold"><?php echo $StatusEmployee_GlobalKata; ?></dt>
                <dd class="col-sm-8 text-bold"> &nbsp;</dd>
                <dt class="col-sm-4 text-muted">ID Employee</dt>
                <dd class="col-sm-8 text-bold"><?php echo $IdEmployee; ?></dd>
                <dt class="col-sm-4 text-muted">Employee Name</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmEmployee_Global; ?></dd>
            </dl>
        </blockquote>

        <blockquote class='bg-dark quote-primary'>
            <dl class="row">
                <?php
                $q4 = mysqli_query($koneksi, "SELECT
                                                    payroll_ms_employee_tax.Npwp,
                                                    payroll_ms_employee_tax.IdStatusPtkp,
                                                    ms_status_ptkp.NmStatusPtkp,
                                                    payroll_ms_employee_tax.IdSubjectPajak
                                                FROM
                                                    payroll_ms_employee_tax,
                                                    ms_status_ptkp
                                                WHERE
                                                    payroll_ms_employee_tax.IdEmployee = '" . $IdEmployee . "'  AND
                                                    payroll_ms_employee_tax.IdStatusPtkp = ms_status_ptkp.IdStatusPtkp
                                                ");
                $data_q4 = mysqli_fetch_assoc($q4);
                $Npwp = $data_q4['Npwp'];
                $NmStatusPtkp = $data_q4['NmStatusPtkp'];

                $IdSubjectPajak = $data_q4['IdSubjectPajak'];
                if ($IdSubjectPajak == '1') {
                    $NmSubjectPajak = 'Pegawai Tetap';
                } else if ($IdSubjectPajak == '2') {
                    $NmSubjectPajak = 'Pegawai Tidak Tetap';
                }

                $IdStatusPtkp = $data_q4['IdStatusPtkp'];
                ?>

                <dt class="col-sm-4 text-muted">Npwp</dt>
                <dd class="col-sm-8 text-bold"><?php echo $Npwp; ?></dd>
                <dt class="col-sm-4 text-muted">Subject Pajak</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmSubjectPajak; ?></dd>
                <dt class="col-sm-4 text-muted">Status PTKP</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmStatusPtkp; ?></dd>
            </dl>


            <input type="text" id="IdEmp_Tax" value="<?php echo $IdEmployee; ?>" readonly hidden>
            <input type="text" id="NmEmp_Tax" value="<?php echo $NmEmployee; ?>" readonly hidden>
            <input type="text" id="Npwp_Tax" value="<?php echo $Npwp; ?>" readonly hidden>
            <input type="text" id="IdSubjectPajak_Tax" value="<?php echo $IdSubjectPajak; ?>" hidden readonly>
            <input type="text" id="IdStatusPtkp_Tax" value="<?php echo $IdStatusPtkp; ?>" hidden readonly>

        </blockquote>

        <!-- dummy data -->
        <blockquote class='bg-dark quote-success'>
            <?php
            if (in_array('151_y', $ValidasiAccess)) {
            ?>
                <dl class="row">
                    <dt class="col-sm-4 text-muted">Dummy data</dt>
                    <dd class="col-sm-4 text-bold"> &nbsp;</dd>
                    <dd class="col-sm-4 text-bold text-right">
                        <a data-toggle="modal" data-target="#Form_AddDefaultSplit" onclick="AddDefaultSplit();" class="btn btn-solid btn-xs btn-primary col-2">Default</a>
                        <a data-toggle="modal" data-target="#Form_AddSplit" onclick="AddSplit();" class="btn btn-solid btn-xs btn-success col-2">Add</a>
                    </dd>

                    <dt class="col-sm">
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ratio (%)</th>
                                    <th>Name</th>
                                    <th>NIK</th>
                                    <th>Kartu Keluarga</th>
                                    <th>PTKP</th>
                                    <th>Bank</th>
                                    <th>Account No</th>
                                    <th>Account Name</th>
                                    <th>Status</th>
                                    <th class='text-center'>Default</th>
                                    <th>Notes</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $NoUrutSplit = 1;
                                $q5 = mysqli_query($koneksi, "SELECT
                                                                payroll_ms_employee_dt.IdMsEmpDt AS IdMsEmpDtDummy,
                                                                payroll_ms_employee_dt.NmEmpDummy,
                                                                payroll_ms_employee_dt.IdNumber AS NoKtpDummy,
                                                                payroll_ms_employee_dt.NoKartuKeluarga AS NoKkDummy,
                                                                ms_status_ptkp.NmStatusPtkp AS NmStatusPtkpDummy,
                                                                payroll_ms_employee_dt.KetEmpDt AS KetEmpDtDummy,
                                                                payroll_ms_employee_dt.StatusEmpDt AS StatusEmpDtDummy,
                                                                payroll_ms_employee_dt.NoRekening AS NoRekeningDummy,
                                                                payroll_ms_employee_dt.NmRekening AS NmRekeningDummy,
                                                                payroll_ms_employee_dt.FotoKtp AS FotoKtpDummy,
                                                                payroll_ms_employee_dt.IdBankUmum AS IdBankUmumDummy,
                                                                payroll_ms_employee_dt.IdStatusPtkp AS IdStatusPtkpDummy,
                                                                payroll_ms_employee_dt.RasioDummy,
                                                                payroll_ms_employee_dt.Utama AS AsDefault_Dummy
                                                            FROM
                                                                payroll_ms_employee_dt
                                                                JOIN ms_status_ptkp ON payroll_ms_employee_dt.IdStatusPtkp = ms_status_ptkp.IdStatusPtkp
                                                            WHERE
                                                                payroll_ms_employee_dt.IdEmployee = '$IdEmployee'
                                                        ");
                                while ($data_q5 = mysqli_fetch_assoc($q5)) {
                                    $IdMsEmpDtDummy = $data_q5['IdMsEmpDtDummy'];
                                    $NmEmpDummy = $data_q5['NmEmpDummy'];
                                    $NoKtpDummy = $data_q5['NoKtpDummy'];
                                    $NoKkDummy = $data_q5['NoKkDummy'];
                                    $NmStatusPtkpDummy = $data_q5['NmStatusPtkpDummy'];
                                    $KetEmpDtDummy = $data_q5['KetEmpDtDummy'];
                                    $StatusEmpDtDummy = $data_q5['StatusEmpDtDummy'];
                                    $NoRekeningDummy = $data_q5['NoRekeningDummy'];
                                    $NmRekeningDummy = $data_q5['NmRekeningDummy'];
                                    $FotoKtpDummy = $data_q5['FotoKtpDummy'];


                                    if ($StatusEmpDtDummy == 'Y') {
                                        $StatusDummyKata = '<quote class="text-success">Active</quote>';
                                    } else if ($StatusEmpDtDummy == 'N') {
                                        $StatusDummyKata = '<quote class="text-danger">Passive</quote>';
                                    }

                                    $FotoKtpDummyPath = 'UploadFile/Payroll/EmployeeDataDummy/' . $FotoKtpDummy;

                                    //mengambil bank
                                    $IdBankUmumDummy = $data_q5['IdBankUmumDummy'];

                                    if ($IdBankUmumDummy != 0) {
                                        $q6 = mysqli_query($koneksi, "SELECT
                                                                        ms_bank_umum.NmBankUmum AS NmBankUmumDummy
                                                                    FROM
                                                                        ms_bank_umum
                                                                    WHERE
                                                                        ms_bank_umum.IdBankUmum  = '$IdBankUmumDummy'
                                                                ");
                                        $data_q6 = mysqli_fetch_assoc($q6);
                                        $NmBankUmumDummy = $data_q6['NmBankUmumDummy'];
                                    } else {
                                        $NmBankUmumDummy = '';
                                    }

                                    $IdStatusPtkpDummy = $data_q5['IdStatusPtkpDummy'];
                                    $RasioDummy = $data_q5['RasioDummy'];


                                    $AsDefault_Dummy = $data_q5['AsDefault_Dummy'];
                                    if ($AsDefault_Dummy == 'Y') {
                                        $AsDefault_DummyKata = '<i class="fa-solid fa-square-check text-success"></i>';
                                    } else {
                                        $AsDefault_DummyKata = '<i class="fa-solid fa-square-check text-danger"></i>';
                                    }





                                    echo "<tr>
                                            <td>$IdMsEmpDtDummy</td>
                                            <td>$RasioDummy</td>
                                            <td>$NmEmpDummy</td>
                                            <td>$NoKtpDummy</td>
                                            <td>$NoKkDummy</td>
                                            <td>$NmStatusPtkpDummy</td>
                                            <td>$NmBankUmumDummy</td>
                                            <td>$NoRekeningDummy</td>
                                            <td>$NmRekeningDummy</td>
                                            <td>$StatusDummyKata</td>
                                            <td class='text-center'>$AsDefault_DummyKata</td>
                                            <td>$KetEmpDtDummy</td>
                                            <td class='text-right'>
                                                <a data-toggle='modal' data-target='#imgModal'
                                                    data-img-src='$FotoKtpDummyPath'
                                                    onclick='showImageInModal(this)'
                                                    class='btn btn-solid btn-xs btn-info col-auto'><i class='fa-solid fa-camera'></i>
                                                </a>
                                                <a data-toggle='modal' data-target='#Form_EditSplit' onclick='EditSplit($NoUrutSplit)' class='btn btn-solid btn-xs btn-warning col-auto'><i class='fa-solid fa-pen-to-square'></i></a>
                                                <a data-toggle='modal' data-target='#Form_DelSplit' onclick='DelSplit($NoUrutSplit)' class='btn btn-solid btn-xs btn-danger col-auto'><i class='fa-solid fa-trash-can'></i></a>
                                            </td>
                                        </tr>";

                                    if ($AsDefault_Dummy == 'N') {
                                        $q7 = mysqli_query($koneksi, "SELECT
                                                                            payroll_ms_employee.IdEmployee as IdEmployee_IndukCek,
                                                                            payroll_ms_employee.NmEmployee as NmEmployee_IndukCek,
                                                                            tr_project.NmProject AS NmProject_IndukCek
                                                                        FROM
                                                                            payroll_ms_employee
                                                                            JOIN tr_project ON payroll_ms_employee.IdProject = tr_project.IdProject
                                                                        WHERE
                                                                            IdNumber = '$NoKtpDummy'
                                                                    ");

                                        while ($data_q7 = mysqli_fetch_assoc($q7)) {
                                            $IdEmployee_IndukCek = $data_q7['IdEmployee_IndukCek'];
                                            $NmEmployee_IndukCek = $data_q7['NmEmployee_IndukCek'];
                                            $NmProject_IndukCek = $data_q7['NmProject_IndukCek'];

                                            // Tambahkan baris baru di bawahnya
                                            echo "<tr>
                                                <td colspan='13' style='border-top: none !important; background: transparent; padding-top: 0.25rem;' class=''>
                                                    <span class='badge badge-primary text-sm'>ON PRIMARY</span> This ID number is already linked to employee ID <strong class='text-warning'>$IdEmployee_IndukCek</strong> under the name <strong  class='text-warning'>$NmEmployee_IndukCek</strong> in the <strong class='text-warning'>$NmProject_IndukCek</strong> project
                                                </td>
                                            </tr>";
                                        }

                                        $q8 = mysqli_query($koneksi, "SELECT
                                                                            payroll_ms_employee_dt.IdMsEmpDt as IdMsEmpDt_DummyCek,
                                                                            payroll_ms_employee_dt.NmEmpDummy as NmEmployee_DummyCek,
                                                                            payroll_ms_employee_dt.IdEmployee as IdEmployee_DummyCek,
                                                                            tr_project.NmProject as NmProject_DummyCek
                                                                        FROM
                                                                            payroll_ms_employee_dt
                                                                            JOIN payroll_ms_employee ON payroll_ms_employee_dt.IdEmployee = payroll_ms_employee.IdEmployee
                                                                            JOIN tr_project ON payroll_ms_employee.IdProject = tr_project.IdProject
                                                                        WHERE
                                                                            payroll_ms_employee_dt.IdNumber = '$NoKtpDummy' AND
                                                                            payroll_ms_employee_dt.IdMsEmpDt != '$IdMsEmpDtDummy' AND
                                                                            payroll_ms_employee_dt.StatusEmpDt = 'N'

                                                                    ");
                                        while ($data_q8 = mysqli_fetch_assoc($q8)) {
                                            $IdMsEmpDt_DummyCek = $data_q8['IdMsEmpDt_DummyCek'];
                                            $NmEmployee_DummyCek = $data_q8['NmEmployee_DummyCek'];
                                            $IdEmployee_DummyCek = $data_q8['IdEmployee_DummyCek'];
                                            $NmProject_DummyCek  = $data_q8['NmProject_DummyCek'];

                                            // Tambahkan baris baru di bawahnya
                                            echo "  <tr>
                                                        <td colspan='13' style='border-top: none !important; background: transparent; padding-top: 0.25rem;' class=''>
                                                            <span class='badge badge-success text-sm'>ON DUMMY</span> This ID number is already linked to employee ID <strong  class='text-warning'>$IdEmployee_DummyCek</strong> under the name <strong class='text-warning'>$NmEmployee_DummyCek</strong> in the <strong class='text-warning'>$NmProject_DummyCek</strong> project
                                                        </td>
                                                    </tr>
                                            ";
                                        }
                                    }


                                    echo "
                                        <input type='text' value='$IdMsEmpDtDummy' id='IdMsEmpDtDummy_view-$NoUrutSplit' hidden>
                                        <input type='text' value='$NmEmpDummy' id='NmEmpDummy_view-$NoUrutSplit' hidden>
                                        <input type='text' value='$NoKtpDummy' id='NoKtpDummy_view-$NoUrutSplit' hidden>
                                        <input type='text' value='$IdStatusPtkpDummy' id='IdStatusPtkpDummy_view-$NoUrutSplit' hidden>
                                        <input type='text' value='$NoKkDummy' id='NoKkDummy_view-$NoUrutSplit' hidden>
                                        <input type='text' value='$IdBankUmumDummy' id='IdBankUmumDummy_view-$NoUrutSplit' hidden>
                                        <input type='text' value='$NoRekeningDummy' id='NoRekeningDummy_view-$NoUrutSplit' hidden>
                                        <input type='text' value='$NmRekeningDummy' id='NmRekeningDummy_view-$NoUrutSplit' hidden>
                                        <input type='text' value='$StatusEmpDtDummy' id='StatusEmpDtDummy_view-$NoUrutSplit' hidden>
                                        <input type='text' value='$KetEmpDtDummy' id='KetEmpDtDummy_view-$NoUrutSplit' hidden>

                                        <input type='text' value='$FotoKtpDummyPath' id='FotoKtpDummyPath_view-$NoUrutSplit' hidden>
                                        <input type='text' value='$RasioDummy' id='RasioDummy_view-$NoUrutSplit' hidden>
                                    ";

                                    $NoUrutSplit++;
                                }
                                ?>
                            </tbody>

                        </table>
                    </dt>
                </dl>
            <?php
            } else {
                echo '
                    <dt class="col-sm-4 text-muted">Dummy data</dt>
                    <dd class="col-sm-4 text-bold"> &nbsp;</dd>
                    <dt class="col-sm-4 text-muted">Oops! You Do Not Have Permission To Access This Menu</dt>
                    <dd class="col-sm-4 text-bold"> &nbsp;</dd>
                    ';
            }
            ?>
        </blockquote>
    </div>
</div>

<!-- edit npwp -->
<script>
    function EditTax() {
        $("#PesanError_EditTax, #BtnReset_EditTax, #Loading_EditTax").hide();
        $("#ModalTitle_EditTax").html("Edit TAX Data");
        $('#Form_EditTax').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormEditTax").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var NmProject_DetailGlobal = $("#NmProject_DetailGlobal").val();
        $("#NmProject_FormEditTax").val(NmProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmp_FormEditTax").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmTax_FormEditTax").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");


        //Kontent
        var IdSubjectPajak_Tax = $("#IdSubjectPajak_Tax").val();
        $("#IdSubjectPajak_FormEditTax").val(IdSubjectPajak_Tax);

        var IdStatusPtkp_Tax = $("#IdStatusPtkp_Tax").val();
        $("#IdStatusPtkp_FormEditTax").val(IdStatusPtkp_Tax);

        var Npwp_Tax = $("#Npwp_Tax").val();
        $("#Npwp_FormEditTax").val(Npwp_Tax);


    }
</script>

<!-- add split data -->
<script>
    function AddSplit() {
        $("#PesanError_AddSplit, #BtnReset_AddSplit, #Loading_AddSplit").hide();
        $("#ktpPreview").hide().attr("src", "");
        $("#ModalTitle_AddSplit").html("Add Split Data");
        $('#Form_AddSplit').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormAddSplit").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var NmProject_DetailGlobal = $("#NmProject_DetailGlobal").val();
        $("#NmProject_FormAddSplit").val(NmProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmp_FormAddSplit").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmTax_FormAddSplit").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");

    }
</script>

<!-- Modal Gambar KTP -->
<div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 90%;">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-body text-center p-0 position-relative">
                <!-- Tombol Close -->
                <button type="button" class="close position-absolute" style="top: 10px; right: 15px; font-size: 3rem; color: yellow; z-index: 1051;" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>

                <!-- Gambar -->
                <img id="modalImage" src="" alt="Preview" style="width: 70%; height: auto;" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<script>
    function showImageInModal(el) {
        var modalImg = document.getElementById("modalImage");
        var imgSrc = el.getAttribute("data-img-src");
        modalImg.src = imgSrc;
    }
</script>

<!-- script edit -->
<script>
    function EditSplit(Id) {
        $("#PesanError_EditSplit, #BtnReset_EditSplit, #Loading_EditSplit").hide();
        //$("#ktpPreview").hide().attr("src", "");
        $("#ModalTitle_EditSplit").html("Edit Split Data");
        $('#Form_EditSplit').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormEditSplit").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var NmProject_DetailGlobal = $("#NmProject_DetailGlobal").val();
        $("#NmProject_FormEditSplit").val(NmProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmp_FormEditSplit").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmTax_FormEditSplit").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");


        //content
        var IdMsEmpDtDummy_view = $("#IdMsEmpDtDummy_view-" + Id).val();
        $("#IdMsEmpDtDummy_FormEditSplit").val(IdMsEmpDtDummy_view).attr("readonly", "readonly");

        var NmEmpDummy_view = $("#NmEmpDummy_view-" + Id).val();
        $("#NmEmpDummy_FormEditSplit").val(NmEmpDummy_view).attr("readonly", "readonly");

        var NoKtpDummy_view = $("#NoKtpDummy_view-" + Id).val();
        $("#IdNumber_FormEditSplit").val(NoKtpDummy_view).attr("readonly", "readonly");

        var IdStatusPtkpDummy_view = $("#IdStatusPtkpDummy_view-" + Id).val();
        $("#IdStatusPtkp_FormEditSplit").val(IdStatusPtkpDummy_view).attr("readonly", "readonly");

        var NoKkDummy_view = $("#NoKkDummy_view-" + Id).val();
        $("#NoKartuKeluarga_FormEditSplit").val(NoKkDummy_view).attr("readonly", "readonly");

        var IdBankUmumDummy_view = $("#IdBankUmumDummy_view-" + Id).val();
        $("#IdBankUmum_FormEditSplit").val(IdBankUmumDummy_view).attr("readonly", "readonly");

        var NoRekeningDummy_view = $("#NoRekeningDummy_view-" + Id).val();
        $("#NoRekening_FormEditSplit").val(NoRekeningDummy_view).attr("readonly", "readonly");

        var NmRekeningDummy_view = $("#NmRekeningDummy_view-" + Id).val();
        $("#NmRekening_FormEditSplit").val(NmRekeningDummy_view).attr("readonly", "readonly");

        var StatusEmpDtDummy_view = $("#StatusEmpDtDummy_view-" + Id).val();
        $("#StatusEmpDtDummy_FormEditSplit").val(StatusEmpDtDummy_view);

        var KetEmpDtDummy_view = $("#KetEmpDtDummy_view-" + Id).val();
        $("#KetEmpDt_FormEditSplit").val(KetEmpDtDummy_view);

        //foto
        var FotoKtpDummyPath_view = $("#FotoKtpDummyPath_view-" + Id).val();
        $("#FotoKtpDummyPath_FormEditSplit").val(FotoKtpDummyPath_view);

        // Tampilkan gambar di preview
        if (FotoKtpDummyPath_view !== "") {
            $("#ktpPreviewEdit").attr("src", FotoKtpDummyPath_view).show();
        } else {
            $("#ktpPreviewEdit").hide().attr("src", "");
        }


        var RasioDummy_view = $("#RasioDummy_view-" + Id).val();
        $("#RasioDummy_FormEditSplit").val(RasioDummy_view).attr("readonly", "readonly");


    }
</script>

<!-- script delete -->
<script>
    function DelSplit(Id) {
        $("#PesanError_DelSplit, #BtnReset_DelSplit, #Loading_DelSplit").hide();
        //$("#ktpPreview").hide().attr("src", "");
        $("#ModalTitle_DelSplit").html("Delete dummy Data");
        $('#Form_DelSplit').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormDelSplit").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var NmProject_DetailGlobal = $("#NmProject_DetailGlobal").val();
        $("#NmProject_FormDelSplit").val(NmProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmp_FormDelSplit").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmTax_FormDelSplit").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");


        //content
        var IdMsEmpDtDummy_view = $("#IdMsEmpDtDummy_view-" + Id).val();
        $("#IdMsEmpDtDummy_FormDelSplit").val(IdMsEmpDtDummy_view).attr("readonly", "readonly");

        var NmEmpDummy_view = $("#NmEmpDummy_view-" + Id).val();
        $("#NmEmpDummy_FormDelSplit").val(NmEmpDummy_view).attr("readonly", "readonly");

        var NoKtpDummy_view = $("#NoKtpDummy_view-" + Id).val();
        $("#IdNumber_FormDelSplit").val(NoKtpDummy_view).attr("readonly", "readonly");

        var IdStatusPtkpDummy_view = $("#IdStatusPtkpDummy_view-" + Id).val();
        $("#IdStatusPtkp_FormDelSplit").val(IdStatusPtkpDummy_view).attr("readonly", "readonly");

        var NoKkDummy_view = $("#NoKkDummy_view-" + Id).val();
        $("#NoKartuKeluarga_FormDelSplit").val(NoKkDummy_view).attr("readonly", "readonly");

        var IdBankUmumDummy_view = $("#IdBankUmumDummy_view-" + Id).val();
        $("#IdBankUmum_FormDelSplit").val(IdBankUmumDummy_view).attr("readonly", "readonly");

        var NoRekeningDummy_view = $("#NoRekeningDummy_view-" + Id).val();
        $("#NoRekening_FormDelSplit").val(NoRekeningDummy_view).attr("readonly", "readonly");

        var NmRekeningDummy_view = $("#NmRekeningDummy_view-" + Id).val();
        $("#NmRekening_FormDelSplit").val(NmRekeningDummy_view).attr("readonly", "readonly");

        var StatusEmpDtDummy_view = $("#StatusEmpDtDummy_view-" + Id).val();
        $("#StatusEmpDtDummy_FormDelSplit").val(StatusEmpDtDummy_view).attr("readonly", "readonly");

        var KetEmpDtDummy_view = $("#KetEmpDtDummy_view-" + Id).val();
        $("#KetEmpDt_FormDelSplit").val(KetEmpDtDummy_view).attr("readonly", "readonly");

        //foto
        var FotoKtpDummyPath_view = $("#FotoKtpDummyPath_view-" + Id).val();
        $("#FotoKtpDummyPath_FormDelSplit").val(FotoKtpDummyPath_view);

        // Tampilkan gambar di preview
        if (FotoKtpDummyPath_view !== "") {
            $("#ktpPreviewDel").attr("src", FotoKtpDummyPath_view).show();
        } else {
            $("#ktpPreviewDel").hide().attr("src", "");
        }


        var RasioDummy_view = $("#RasioDummy_view-" + Id).val();
        $("#RasioDummy_FormDelSplit").val(RasioDummy_view).attr("readonly", "readonly");


    }
</script>

<!-- script dummy -->
<script>
    function AddDefaultSplit() {
        $("#PesanError_AddDefaultSplit, #BtnReset_AddDefaultSplit, #Loading_AddDefaultSplit").hide();
        $("#ModalTitle_AddDefaultSplit").html("Add Default Split Data");

        $('#Form_AddDefaultSplit').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fokuskan ke tombol close atau input pertama agar tidak menabrak aturan aria
            $('#BtnClose_AddDefaultSplit').focus();
        });


        //default
        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormAddDefaultSplit").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var NmProject_DetailGlobal = $("#NmProject_DetailGlobal").val();
        $("#NmProject_FormAddDefaultSplit").val(NmProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmp_FormAddDefaultSplit").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmTax_FormAddDefaultSplit").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");

    }
</script>