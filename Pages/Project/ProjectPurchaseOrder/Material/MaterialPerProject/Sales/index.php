<?php
if (!in_array('169_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <table class="table table-sm table-hover" style="width: 100%;" id="SalesTableId">
        <thead>
            <tr>
                <th>Draft No</th>
                <th>Invoice No</th>
                <th>Inv Date</th>
                <th>Inv DueDate</th>
                <th>Customer</th>
                <th class='text-right'>Amount</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            <?php
            $q1 = mysqli_query($koneksi, "SELECT
                                        tr_material_sales_hd.IdDraftHd,
                                        tr_material_sales_hd.IdSalesHd,
                                        tr_material_sales_hd.IdCustomer,
                                        ms_customer.NmCustomer,
                                        tr_material_sales_hd.TotalInv,
                                        tr_material_sales_hd.StatusSalesHd,
                                        tr_material_sales_hd.InvDate,
                                        tr_material_sales_hd.InvDueDate
                                    FROM
                                        tr_material_sales_hd
                                        JOIN ms_customer ON tr_material_sales_hd.IdCustomer = ms_customer.IdCustomer
                                    WHERE
                                        IdProject = '$IdProject'

                                ");
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdDraftHd = $data_q1['IdDraftHd'];
                $IdSalesHd = $data_q1['IdSalesHd'];
                $IdCustomer = $data_q1['IdCustomer'];
                $TotalInv = $data_q1['TotalInv'];

                $InvDate = $data_q1['InvDate'];
                $InvDueDate = $data_q1['InvDueDate'];

                $StatusSalesHd = $data_q1['StatusSalesHd'];
                if ($StatusSalesHd == 'a') {
                    $StatusSalesHdKata =  '<i class="fa-solid fa-lock-open text-info"></i> 2000 | Open';
                } else if ($StatusSalesHd == 'b') {
                    $StatusSalesHdKata =  '<i class="fa-solid fa-lock text-info"></i>  2000 | Waiting For Approval';
                } else if ($StatusSalesHd == 'c') {
                    $StatusSalesHdKata =  '<i class="fa-solid fa-lock text-warning"></i>   Finance | Waiting For Input';
                } else if ($StatusSalesHd == 'd') {
                    $StatusSalesHdKata =  '<i class="fa-solid fa-lock text-success"></i>    Tax | Waiting For Allocation';
                } else if ($StatusSalesHd == 'e') {
                    $StatusSalesHdKata =  '<i class="fa-solid fa-lock text-warning"></i>     Finance | Waiting For Final Approval';
                } else if ($StatusSalesHd == 'f') {
                    $StatusSalesHdKata =  '<i class="fa-solid fa-lock text-purple"></i>      Invoice released';
                } else if ($StatusSalesHd == 'g') {
                    $StatusSalesHdKata =  '<i class="fa-solid fa-lock text-danger"></i>       Completed';
                }

                $Linkenk = ('detail_1=' . $IdDraftHd . '&detail_2=' . $TabWindow . '&detail_3=' . $PakaiRap);

                echo "
                    <tr>
                        <td>$IdDraftHd</td>
                        <td>$IdSalesHd</td>
                        <td>" . DateTigaDigit($InvDate) . "</td>
                        <td>" . DateTigaDigit($InvDueDate) . "</td>
                        <td>$IdCustomer  -  $NmCustomer</td>
                        <td class='text-right'>" . number_format($TotalInv) . "</td>
                        <td>$StatusSalesHdKata</td>
                        <td class='text-right'><a href='media?page=J501&$Linkenk' class='btn btn-info btn-xs'>Detail</a></td>
                    </tr>
                ";
            }
            ?>
        </tbody>
    </table>

    <script>
        $(function() {
            $('#SalesTableId').DataTable({
                paging: true,
                lengthChange: true,
                searching: true,
                ordering: true,
                info: true,
                autoWidth: false,
                responsive: true,
                order: [
                    [6, "desc"],
                ],
                language: {
                    decimal: ",",
                    thousands: "."
                },
                dom: "<'row mb-2'<'col-md-4 d-flex align-items-center'l>" +
                    "<'col-md-4 d-flex align-items-center justify-content-center'B>" +
                    "<'col-md-4 d-flex justify-content-end'f>>" +
                    "<'row'<'col-12'tr>>" +
                    "<'row'<'col-md-5'i><'col-md-7'p>>",
                buttons: [{
                        extend: 'copy',
                        className: 'btn btn-secondary btn-xs mr-1'
                    },
                    {
                        extend: 'csv',
                        className: 'btn btn-secondary btn-xs mr-1'
                    },
                    {
                        extend: 'excel',
                        className: 'btn btn-secondary btn-xs mr-1'
                    },
                    {
                        extend: 'pdf',
                        className: 'btn btn-secondary btn-xs mr-1'
                    },
                    {
                        extend: 'print',
                        className: 'btn btn-secondary btn-xs'
                    }
                ]
            });
        });
    </script>
<?php
}
