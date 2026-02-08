<?php
if (!in_array('145_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    if (in_array('145_y', $ValidasiInput)) {
        echo '
            <div class="row">
                <div class="col-sm-1">
                    <a data-toggle="modal" data-target="#Form_AddOvertime" onclick="AddOvertime();" class="btn btn-outline-info btn-xs col-sm">New</a>
                </div>
            </div>
            <br>
        ';
    }
?>
    <div class="row">
        <div class="col-sm">
            <table class="table table-sm table-hover" style="width: 100%;" id="TableTransId">
                <thead>
                    <tr>
                        <th>Draft No</th>
                        <th>Transaction No</th>
                        <th>Date</th>
                        <th>Division</th>
                        <th>Site Supervisor</th>
                        <th class='text-right'>Total Manpower</th>
                        <th class='text-right'>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q300 = mysqli_query($koneksi, "SELECT
                                                    tr_overtime_hd.OvertimeDate AS OvertimeDate_Header,
                                                    tr_overtime_hd.IdMandor AS IdMandor_Header,
                                                    payroll_ms_employee.NmEmployee AS NmMandor_Header,
                                                    ms_jobdesk_divisi.NmJobdeskDiv AS NmJobdeskDiv_Header,
                                                    tr_overtime_hd.IdJobdescMain AS IdJobdescMain_Header,
                                                    tr_overtime_hd.StatusOvertimeHd AS StatusOvertimeHd_Header,
                                                    tr_overtime_hd.IdOvertimeHd AS IdOvertimeHd_Header,
                                                    tr_overtime_hd.IdProjectOvertimeHd,
                                                    tr_project.NmProject,
                                                    tr_overtime_hd.Id AS DraftId
                                                FROM
                                                    tr_overtime_hd
                                                    JOIN payroll_ms_employee ON tr_overtime_hd.IdMandor = payroll_ms_employee.IdEmployee 
                                                    JOIN ms_jobdesk_divisi ON tr_overtime_hd.IdJobdescMain = ms_jobdesk_divisi.IdJobdeskDiv 
                                                    JOIN tr_project ON tr_overtime_hd.IdProjectOvertimeHd = tr_project.IdProject
                                                WHERE
                                                    tr_overtime_hd.IdProjectOvertimeHd = '$IdProjectDefault'
                                            ");

                    while ($data_q300 = mysqli_fetch_assoc($q300)) {
                        $DraftId = $data_q300['DraftId'];
                        $IdOvertimeHd_Header = $data_q300['IdOvertimeHd_Header'];
                        $OvertimeDate_Header = $data_q300['OvertimeDate_Header'];

                        $NmJobdeskDiv_Header = $data_q300['NmJobdeskDiv_Header'];
                        $IdMandor_Header = $data_q300['IdMandor_Header'];
                        $NmMandor_Header = $data_q300['NmMandor_Header'];

                        //JUMLAH MAN POWER
                        $q301 = mysqli_query($koneksi, "SELECT
                                                        IdDt
                                                    FROM
                                                        tr_overtime_dt
                                                    WHERE
                                                        IdHd = '$DraftId'
                                                ");
                        $JumlahManPower = mysqli_num_rows($q301);

                        $StatusOvertimeHd = $data_q300['StatusOvertimeHd_Header'];
                        if ($StatusOvertimeHd == 'a') {
                            $StatusKata = '<i class="fa-solid fa-lock-open text-info"></i> Open';
                        } else if ($StatusOvertimeHd == 'b') {
                            $StatusKata = '<i class="fa-solid fa-lock text-success"></i>  Waiting for Posting';
                        } else if ($StatusOvertimeHd == 'c') {
                            $StatusKata = '<i class="fa-solid fa-lock text-warning"></i>   Waiting for Approval';
                        } else if ($StatusOvertimeHd == 'd') {
                            $StatusKata = '<i class="fa-solid fa-lock text-danger"></i>    Released';
                        } else if ($StatusOvertimeHd == 'v') {
                            $StatusKata = '<i class="fa-solid fa-ban text-danger"></i>     Void';
                        }

                        echo "
                            <tr>
                                <td>$DraftId</td>
                                <td>$IdOvertimeHd_Header</td>
                                <td>" . datetoindo($OvertimeDate_Header) . "</td>
                                <td>$NmJobdeskDiv_Header</td>
                                <td>$IdMandor_Header - $NmMandor_Header</td>
                                <td class='text-right'>" . number_format($JumlahManPower) . "</td>
                                <td class='text-right'>$StatusKata</td>
                                <td class='text-right'>
                                    <a href='media?page=a220&" . ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow . '&detail_3=' . $DraftId) . "' class='btn btn-info btn-xs'> DETAIL </a>
                                </td>
                            </tr>
                        ";
                    }

                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- add overtime request -->
    <script>
        function AddOvertime() {
            $("#PesanError_AddOvertime, #Loading_AddOvertime, #BtnReset_AddOvertime").hide();
            $("#ModalTitle_AddOvertime").html("Add New Overtime");
            $('#Form_AddOvertime').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                // Fix aria-hidden warning
                $(this).removeAttr('aria-hidden');
            });

            //default
            var IdProjectTransaksiDefault_view = $("#IdProjectTransaksiDefault_view").val();
            $("#IdProject_Form").val(IdProjectTransaksiDefault_view).attr("readonly", "readonly");

            var NmProjectTransaksiDefault_view = $("#NmProjectTransaksiDefault_view").val();
            $("#NmProject_Form").val(NmProjectTransaksiDefault_view).attr("readonly", "readonly");

        }
    </script>


    <script>
        $(function() {
            $('#TableTransId').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "pageLength": 10,
                "order": [
                    [6, "asc"],
                    [2, "asc"]
                ],
                "language": {
                    "decimal": ",",
                    "thousands": "."
                },
                "buttons": ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#TableTransId_wrapper .col-md-6:eq(0)');
        });
    </script>
<?php
}
?>