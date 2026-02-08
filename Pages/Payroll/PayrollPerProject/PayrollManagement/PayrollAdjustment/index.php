<?php
if (!in_array('150_y', $ValidasiAccess)) {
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
        if (in_array('150_y', $ValidasiInput)) {
            if($ada_q2000){
                echo '
                    <div class="row form-group">
                        <div class="col-sm-1">
                            <a data-toggle="modal" data-target="#Form_AddAdj" onclick="AddAdj();" class="btn btn-outline-info btn-xs col-sm">New</a>
                        </div>
                    </div>
                ';
            }
            else {
                echo '<quote class="text-warning">Please configure the local setting before adding a new transaction</quote><br><br>';
            }
        }

        /*
        function getPeriodePayroll($TglPayrollAdj)
        {
            $tanggal = new DateTime($TglPayrollAdj);
            $cutoffDay = 25;

            // Ambil hari dari tanggal input
            $day = (int)$tanggal->format('d');

            if ($day > $cutoffDay) {
                // Jika lewat dari cutoff, ambil bulan berikutnya tanggal 1
                $tanggal->modify('first day of next month');
            } else {
                // Jika sebelum atau sama dengan cutoff, ambil bulan ini tanggal 1
                $tanggal->modify('first day of this month');
            }

            return $tanggal->format('Y-m-d');
        }
        */

?>

        <div class="row">
            <div class="col-sm">
                <table class="table table-sm table-hover" style="width: 100%;" id="tablePayrollAdjId">
                    <thead>
                        <tr>
                            <th>Draft ID</th>
                            <th>Documnent No</th>
                            <th>Description</th>
                            <th>Adj Date</th>
                            <th>Payroll Periode</th>
                            <th>Side</th>
                            <th>Status</th>
                            <th>sss</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q500 = mysqli_query($koneksi, "SELECT
                                                            IdHd,
                                                            IdPayrollAdj,
                                                            TglPayrollAdj,
                                                            StatuslPayrollAdj,
                                                            InputSite,
                                                            TipePayrollAdj
                                                        FROM
                                                            tr_payroll_adjustment
                                                        WHERE
                                                            tr_payroll_adjustment.IdProject = '$IdProjectDefault' 
                                                        ");
                        while ($data_q500 = mysqli_fetch_assoc($q500)) {
                            $IdHd = $data_q500['IdHd'];
                            $IdPayrollAdj = $data_q500['IdPayrollAdj'];
                            $TglPayrollAdj = $data_q500['TglPayrollAdj'];

                            $InputSite = $data_q500['InputSite'];
                            if ($InputSite == 'L') {
                                $InputSiteKata = 'Project';
                            } else {
                                $InputSiteKata = 'Head Office';
                            }

                            $StatuslPayrollAdj = $data_q500['StatuslPayrollAdj'];
                            if ($StatuslPayrollAdj == 'a') {
                                $StatuslPayrollAdjKata = 'Open';
                            } else if ($StatuslPayrollAdj == 'b') {
                                $StatuslPayrollAdjKata = ' Submitted';
                            } else if ($StatuslPayrollAdj == 'c') {
                                $StatuslPayrollAdjKata = '  Approved';
                            } else if ($StatuslPayrollAdj == 'd') {
                                $StatuslPayrollAdjKata = '   Completed';
                            } else if ($StatuslPayrollAdj == 'v') {
                                $StatuslPayrollAdjKata = '    Void';
                            }

                            $PeriodePayroll = formatBulanTahun(getPeriodePayroll($TglPayrollAdj));
                            $PeriodePayrollUrut = getPeriodePayroll($TglPayrollAdj);

                            $TipePayrollAdj = $data_q500['TipePayrollAdj'];
                            if ($TipePayrollAdj == 'A') {
                                $TipePayrollAdjKata = 'Force majeure : Raining';
                            } else {
                                $TipePayrollAdjKata = 'General ';
                            }

                            $a500 = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdHd . '&detail_3=PayrollManagement');

                            echo "
                                <tr>
                                    <td>$IdHd</td>
                                    <td>$IdPayrollAdj</td>
                                    <td>$TipePayrollAdjKata</td>
                                    <td><quote hidden>$TglPayrollAdj</quote>" . datetoindo($TglPayrollAdj) . "</td>
                                    <td><quote hidden>$PeriodePayrollUrut</quote>$PeriodePayroll</td>
                                    <td>$InputSiteKata</td>
                                    <td>$StatuslPayrollAdjKata</td>
                                    <td class = 'text-right'>
                                ";

                            //hujan
                            if ($TipePayrollAdj == 'A') {
                                echo "<a href='media?page=a600&$a500' class='btn btn-info btn-xs'>Detail</a>";
                            }

                            //general
                            else  if ($TipePayrollAdj == 'G') {
                                echo "<a href='media?page=a610&$a500' class='btn btn-info btn-xs'>Detail</a>";
                            }

                            echo "
                                    </td>
                                </tr>
                            ";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

<?php
    }
}
?>

<!-- table -->
<script>
    $(function() {
        $('#tablePayrollAdjId').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [
                [6, "desc"],
                [3, "asc"]
            ]
        });
    });
</script>


<!-- AddNew -->
<script>
    function AddAdj() {
        $("#PesanError_AddAdj, #Loading_AddAdj, #BtnReset_AddAdj").hide();
        $("#ModalTitle_AddAdj").html("Add Adjustment");

        $('#Form_AddAdj').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_AddAdj').focus();
        });

        //default
        var IdProjectTransaksiDefault_view = $("#IdProjectTransaksiDefault_view").val();
        $("#IdProject_FormAddAdj").val(IdProjectTransaksiDefault_view).attr("readonly", "readonly");

        var NmProjectTransaksiDefault_view = $("#NmProjectTransaksiDefault_view").val();
        $("#NmProject_FormAddAdj").val(NmProjectTransaksiDefault_view).attr("readonly", "readonly");

    }
</script>