<div class="card card-outline card-success">
    <div class="card-header">
        <h3 class="card-title text-sm">SELECTED EMPLOYEE</h3>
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
        <div class="row form-group">
            <div class="col-sm">
                <a data-toggle="modal" data-target="#Form_AddSingleSw" onclick="AddSingleSw();" class="btn btn-outline-success btn-xs" title="Select one employee"><i class="fa-solid fa-user-plus"></i></a>

                <a data-toggle="modal" data-target="#Form_AddGroupSw" onclick="AddGroupSw();" class="btn btn-outline-success btn-xs" title="Filter employees by group"><i class="fa-solid fa-user-group"></i></a>
            </div>
        </div>

        <div class="row">
            <div class='col-12'>
                <table class="table table-sm table-hover" id="TableSelIds" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Division</th>
                            <th>JobDesc</th>
                            <th>Note</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $NoUrutSel = 1;
                        $q30 = mysqli_query($koneksi, "SELECT
                                                            tr_shiftassign_dt.IdDt AS IdDt_Sel,
                                                            tr_shiftassign_dt.IdEmployee AS IdEmp_Sel,
                                                            tr_shiftassign_dt.KetDt AS KetDt_Sel,
                                                            payroll_ms_employee.NmEmployee AS NmEmp_Sel,
                                                            ms_jobdesk_divisi.NmJobdeskDiv AS NmDiv_Sel,
                                                            ms_duty.NmDuty AS NmDuty_Sel
                                                        FROM
                                                            tr_shiftassign_dt
                                                            JOIN payroll_ms_employee ON tr_shiftassign_dt.IdEmployee = payroll_ms_employee.IdEmployee
                                                            JOIN payroll_ms_employee_job ON payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee
                                                            JOIN ms_jobdesk_divisi ON payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv
                                                            JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                                        WHERE
                                                            tr_shiftassign_dt.IdShiftAssign = '$LastIdShift'
                                                    ");
                        while ($data_q30 = mysqli_fetch_assoc($q30)) {
                            $IdDt_Sel = $data_q30['IdDt_Sel'];
                            $IdEmp_Sel = $data_q30['IdEmp_Sel'];
                            $NmEmp_Sel = $data_q30['NmEmp_Sel'];
                            $KetDt_Sel = $data_q30['KetDt_Sel'];

                            $NmDiv_Sel = $data_q30['NmDiv_Sel'];
                            $NmDuty_Sel = $data_q30['NmDuty_Sel'];

                            echo "
                                <tr>
                                    <td>$IdDt_Sel</td>
                                    <td>$IdEmp_Sel</td>
                                    <td>$NmEmp_Sel</td>
                                    <td>$NmDiv_Sel</td>
                                    <td>$NmDuty_Sel</td>
                                    <td>$KetDt_Sel</td>
                                    <td class='text-right'>
                                    ";

                            if ($StatusShiftAssign_Header == 'a') {
                                echo "<a data-toggle='modal' data-target='#Form_DelSw' onclick='DelSw($NoUrutSel)' class='btn btn-danger btn-xs' title='Delete'><i class='fa-solid fa-trash-can'></i></a>";
                            } else {
                                echo "<a class='btn btn-danger btn-xs disabled' title='Delete' ><i class='fa-solid fa-trash-can'></i></a>";
                            }

                            echo "</td>
                                </tr>
                            ";

                            echo "
                                <input type='number' id='IdDtSel_view-$NoUrutSel' value='$IdDt_Sel' hidden>
                                <input type='text' id='IdEmpSel_view-$NoUrutSel' value='$IdEmp_Sel' hidden>
                                <input type='text' id='NmEmpSel_view-$NoUrutSel' value='$NmEmp_Sel' hidden>
                            ";
                            $NoUrutSel++;
                        }
                        ?>

                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>

<!-- add single eemp -->
<script>
    function AddSingleSw() {
        $("#PesanError_AddSingleSw, #Loading_AddSingleSw, #BtnReset_AddSingleSw").hide();
        $("#ModalTitle_AddSingleSw").html("Select employee");

        $('#Form_AddSingleSw')
            .off('shown.bs.modal') // Hindari inisialisasi ganda
            .on('shown.bs.modal', function() {
                // Hapus atribut aria-hidden agar tidak bentrok dengan focus
                $(this).removeAttr('aria-hidden');

                // Inisialisasi Select2 di sini agar modal sudah terbuka
                $('#IdEmp_FormAddSingleSw').select2({
                    //theme: 'bootstrap4',
                    width: '100%',
                    templateResult: formatEmployeeOption,
                    templateSelection: formatEmployeeSelection,
                    dropdownParent: $('#Form_AddSingleSw') // ← PENTING untuk Select2 dalam modal!
                });
            })
            .modal({
                backdrop: 'static',
                keyboard: false
            });

        // Isi default input dari view
        $("#IdProject_FormAddSingleSw").val($("#IdProjectDefaultDetail_view").val()).prop("readonly", true);
        $("#NmProject_FormAddSingleSw").val($("#NmProjectDefaultDetail_view").val()).prop("readonly", true);
        $("#LastIdShift_FormAddSingleSw").val($("#LastId_view").val()).prop("readonly", true);
        $("#TabWindow_FormAddSingleSw").val($("#TabWindow_view").val()).prop("readonly", true);
    }

    // Custom Select2 dropdown layout
    function formatEmployeeOption(data) {
        if (!data.id) return data.text;

        const parts = data.text.split(' - ');
        if (parts.length < 4) return data.text;

        return $(`
            <div style="display: flex; justify-content: space-between;">
                <span style="width: 20%">${parts[0]}</span>
                <span style="width: 30%">${parts[1]}</span>
                <span style="width: 25%">${parts[2]}</span>
                <span style="width: 25%">${parts[3]}</span>
            </div>
        `);
    }

    function formatEmployeeSelection(data) {
        if (!data.id) return data.text;

        const parts = data.text.split(' - ');
        return `${parts[0]} - ${parts[1]}`;
    }
</script>

<!-- delete -->
<script>
    function DelSw(Id) {
        $("#PesanError_DelSw, #BtnReset_DelSw, #Loading_DelSw").hide();
        $("#ModalTitle_DelSw").html("Delete");

        $('#Form_DelSw').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_DelSw').focus();
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormDel").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormDel").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastId_view = $("#LastId_view").val();
        $("#LastIdShift_FormDel").val(LastId_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDel").val(TabWindow_view).attr("readonly", "readonly");

        //ceponten
        var IdDtSel_view = $("#IdDtSel_view-" + Id).val();
        $("#IdDtSel_FormDel").val(IdDtSel_view).attr("readonly", "readonly");

        var IdEmpSel_view = $("#IdEmpSel_view-" + Id).val();
        $("#IdEmpSel_FormDel").val(IdEmpSel_view).attr("readonly", "readonly");

        var NmEmpSel_view = $("#NmEmpSel_view-" + Id).val();
        $("#NmEmpSel_FormDel").val(NmEmpSel_view).attr("readonly", "readonly");
    }
</script>

<!-- view employee -->
<script>
    $(function() {
        $('#TableSelIds').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true
        });
    });
</script>


<!-- add by division emp -->
<script>
    function AddGroupSw(Id) {
        $("#PesanError_AddGroupSw, #BtnReset_AddGroupSw, #Loading_AddGroupSw, #DetGrSwId, #DivJobId").hide();
        $("#ModalTitle_AddGroupSw").html("Grouping employee selector");

        $('#Form_AddGroupSw').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_AddGroupSw').focus();
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormAddGroupSw").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormAddGroupSw").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastId_view = $("#LastId_view").val();
        $("#LastIdShift_FormAddGroupSw").val(LastId_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormAddGroupSw").val(TabWindow_view).attr("readonly", "readonly");
    }
</script>