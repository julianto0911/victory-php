<?php
if (!in_array('149_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    if (!in_array($IdProjectDefault, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    } else {
        if (in_array('149_y', $ValidasiInput)) {
            if($ada_q2000){
                echo '
                    <div class="row">
                        <div class="col-sm-1">
                            <a data-toggle="modal" data-target="#Form_AddNew" onclick="AddNew();" class="btn btn-outline-info btn-xs col-sm">New</a>
                        </div>
                    </div>
                    <br>
                ';
            }
            else {
                echo '<quote class="text-warning">Please configure the local setting before adding a new transaction</quote><br><br>';
            }
        }

?>
        <div class="row">
            <div class="col-sm">
                <table class="table table-sm table-sm table-hover" style="width: 100%;" id="tableHdId">
                    <thead>
                        <tr>
                            <th>Draft ID</th>
                            <th>Transaction No</th>
                            <th>Periode</th>
                            <th>Business days</th>
                            <th>Notes</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q1 = mysqli_query($koneksi, "SELECT
                                                            tr_payroll_hd.IdPayroll AS IdDraft,
                                                            tr_payroll_hd.IdPayrollHd,
                                                            tr_payroll_hd.Periode,
                                                            tr_payroll_hd.KetHd,
                                                            tr_payroll_hd.StatusHd,
                                                            tr_payroll_hd.FullDay
                                                        FROM
                                                            tr_payroll_hd
                                                        WHERE
                                                            tr_payroll_hd.IdProject = '$IdProjectDefault'
                                                    ");

                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdDraft = $data_q1['IdDraft'];
                            $IdPayrollHd = $data_q1['IdPayrollHd'];
                            $Periode = $data_q1['Periode'];
                            $KetHd = $data_q1['KetHd'];
                            $StatusHd = $data_q1['StatusHd'];
                            $FullDay = $data_q1['FullDay'];

                            if ($StatusHd == 'a') {
                                $StatusKata = '<i class="fa-solid fa-lock-open text-info"></i> New';
                            } else if ($StatusHd == 'b') {
                                $StatusKata = '<i class="fa-solid fa-lock-open text-success"></i>  On Process';
                            }


                            echo "  <tr>
                                        <td>$IdDraft</td>
                                        <td>$IdPayrollHd</td>
                                        <td>" . formatBulanTahun($Periode) . "</td>
                                        <td>$FullDay</td>
                                        <td>$KetHd</td>
                                        <td>$StatusKata</td>
                                        <td>
                                            <a href='media?page=a440&" . ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow . '&detail_3=' . $IdDraft) . "' class='btn btn-info btn-xs col-sm'>Details</a>
                                        </td>
                                    </tr>
                                ";
                        }
                        ?>
                    </tbody>

                </table>


                <!-- table -->
                <script>
                    $(function() {
                        $('#tableHdId').DataTable({
                            "paging": true,
                            "lengthChange": true,
                            "searching": true,
                            "ordering": true,
                            "info": true,
                            "autoWidth": true,
                            "responsive": true,
                            "order": [
                                [5, "desc"],
                                [0, "asc"]
                            ]
                        });
                    });
                </script>
            </div>
        </div>


        <!-- AddNew -->
        <script>
            function AddNew() {
                $("#PesanError_AddNew, #Loading_AddNew, #BtnReset_AddNew").hide();
                $("#ModalTitle_AddNew").html("Add New Transaction");
                $('#Form_AddNew').modal({
                    backdrop: 'static',
                    keyboard: false
                }).on('shown.bs.modal', function() {
                    // Fix aria-hidden warning
                    $(this).removeAttr('aria-hidden');
                });

                //default
                var IdProjectTransaksiDefault_view = $("#IdProjectTransaksiDefault_view").val();
                $("#IdProject_FormAddNew").val(IdProjectTransaksiDefault_view).attr("readonly", "readonly");

                var NmProjectTransaksiDefault_view = $("#NmProjectTransaksiDefault_view").val();
                $("#NmProject_FormAddNew").val(NmProjectTransaksiDefault_view).attr("readonly", "readonly");

            }
        </script>
<?php
    }
}
