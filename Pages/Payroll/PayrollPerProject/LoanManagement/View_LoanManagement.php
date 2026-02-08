<div class="card">
    <div class="card-body">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableLoanId">
            <thead>
                <tr>
                    <th>Ledger ID</th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th class='text-right'>Total Loan</th>
                    <th class='text-right'>Installment</th>
                    <th class='text-right'>Balance</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                <?php
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_employee_loan.IdEmployee,
                                                    tr_employee_loan.StatusEmpLoan,
                                                    payroll_ms_employee.NmEmployee,
                                                    tr_employee_loan.IdEmpLoan
                                                FROM
                                                    tr_employee_loan
                                                    JOIN payroll_ms_employee ON tr_employee_loan.IdEmployee = payroll_ms_employee.IdEmployee
                                                WHERE
                                                    payroll_ms_employee.IdProject = '$IdProjectDefault'
                                                ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdEmployee = $data_q1['IdEmployee'];
                    $StatusEmpLoan = $data_q1['StatusEmpLoan'];
                    $NmEmployee = $data_q1['NmEmployee'];
                    $IdEmpLoan  = $data_q1['IdEmpLoan'];

                    if ($StatusEmpLoan == 'a') {
                        $StatusEmpLoanKata = 'Open';
                    } else {
                        $StatusEmpLoanKata = 'Closed';
                    }

                    $a = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdEmpLoan);

                    //balamnce
                    $q2 = mysqli_query($koneksi, "SELECT
                                                        SUM(CASE WHEN rpt_emploan.KeluarMasuk = 'H' THEN rpt_emploan.Jumlah ELSE 0 END) AS JumlahHutang,
                                                        SUM(CASE WHEN rpt_emploan.KeluarMasuk = 'B' THEN rpt_emploan.Jumlah ELSE 0 END) AS JumlahBayar
                                                    FROM
                                                        rpt_emploan
                                                    WHERE
                                                        rpt_emploan.IdEmployee = '$IdEmployee'
                                                ");

                    $data_q2 = mysqli_fetch_assoc($q2);

                    $JumlahHutang = $data_q2['JumlahHutang'];
                    if ($JumlahHutang) {
                        $JumlahHutangPakai =  $JumlahHutang;
                    } else {
                        $JumlahHutangPakai =  0;
                    }

                    $JumlahBayar = $data_q2['JumlahBayar'];
                    if ($JumlahBayar) {
                        $JumlahBayarPakai =  $JumlahBayar;
                    } else {
                        $JumlahBayarPakai =  0;
                    }

                    $SisaHutang = $JumlahHutang - $JumlahBayar;


                    echo "
                        <tr>
                            <td>$IdEmpLoan</td>
                            <td>$IdEmployee</td>
                            <td>$NmEmployee</td>
                            <td class='text-right'>" . number_format($JumlahHutangPakai) . "</td>
                            <td class='text-right'>" . number_format($JumlahBayarPakai) . "</td>
                            <td class='text-right'>" . number_format($SisaHutang) . "</td>
                            <td>$StatusEmpLoanKata</td>
                            <td class='text-right'>
                                <a href='media?page=a710&$a' class='btn btn-info btn-xs'>Detail</a>
                            </td>
                        </tr>
                    ";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    $(function() {
        $('#TableLoanId').DataTable({
            "paging": true,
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
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TableLoanId_wrapper .col-md-6:eq(0)');
    });
</script>