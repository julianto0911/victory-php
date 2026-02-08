<?php session_start(); ?>
<style>
    /* Container untuk tabel dengan scroll */
    .table-container {
        height: 70vh;
        /* Atur tinggi sesuai kebutuhan */
        overflow-y: auto;
        position: relative;
    }

    /* Header tetap */
    .table thead {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #6c757d;
        /* Warna background header */
    }

    /* Inner table header */
    .table thead th {
        position: sticky;
        top: 0;
        background-color: #6c757d;
    }

    /* Border untuk header */
    .table thead tr:first-child th {
        border-bottom: 2px solid #6c757d;
    }

    /* Hapus border dari nested table */
    .table-inner,
    .table-inner th,
    .table-inner td {
        border: none !important;
    }
</style>
<?php
date_default_timezone_set('Asia/Jakarta');


//mengambil session login
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;


include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/MinusKurung.php');
include('../../../../Function/DateTigaDigit.php');

$TglAkhirFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhirFilter'])));

if ($TglAkhirFilter != '--') {

    echo '
    <div id="export-buttons" class="col-12 mb-2" style="display: none;">
        <div class = "row">
            <div class = "col-sm">
                <h6> Accounts Payable Aging Report </h6>
                <h6> As of ' . datetoindo($TglAkhirFilter) . ' </h6>
            </div>

            <div class = "col-sm text-right">
                <button onclick="exportToExcel()" class="btn btn-outline-success mb-3">
                    <i class="fa-regular fa-file-excel fa-xl"></i>
                </button>
                <button onclick="exportToPDF()" class="btn btn-outline-danger mb-3">
                    <i class="fa-regular fa-file-pdf fa-xl "></i>
                </button>
            </div>
        </div>
    </div>';



    echo '<div id="ResultId">';
    echo '<div class="card">
            <div class="card-body">
            ';

    //table start

    echo '<div class="table-container">';
    echo '  <table class="table table-sm table-hover" style="width: 100%;" id="TableData">';
    echo '    <thead>';
    echo '      <tr>';
    echo '        <th style="width: 5%; position: sticky; left: 0; z-index: 20;">Vendor ID</th>';
    echo '        <th style="width: 10%; position: sticky; left: 5%; z-index: 20;">Vendor Name</th>';
    echo '        <th style="width: 85%">';
    echo '          <table class="table-inner" style="width: 100%;">';
    echo '            <thead>';
    echo '              <tr>';
    echo '                <th style="width: 13%">Doc No</th>';
    echo '                <th style="width: 10%">Unit</th>';
    echo '                <th style="width: 7%">Doc Date</th>';
    echo '                <th style="width: 7%">Post Date</th>';
    echo '                <th style="width: 7%">Due Date</th>';
    echo '                <th style="width: 7%" class="text-right">Amount</th>';
    echo '                <th style="width: 7%" class="text-right">Paid</th>';
    echo '                <th style="width: 7%" class="text-right">Balance</th>';
    echo '                <th style="width: 7%" class="text-right">Current</th>';
    echo '                <th style="width: 7%" class="text-right">1-30 Days</th>';
    echo '                <th style="width: 7%" class="text-right">31-60 Days</th>';
    echo '                <th style="width: 7%" class="text-right">61-90 Days</th>';
    echo '                <th style="width: 7%" class="text-right">90+ Days</th>';
    echo '              </tr>';
    echo '            </thead>';
    echo '          </table>';
    echo '        </th>';
    echo '      </tr>';
    echo '    </thead>';




    echo '      <tbody>';

    $gt_amo = 0;
    $gt_paid = 0;
    $gt_paid = 0;
    $gt_bal = 0;
    $gt_cur = 0;
    $gt_1_30 = 0;
    $gt_31_60 = 0;
    $gt_61_90 = 0;
    $gt_90 = 0;

    $q0 = mysqli_query($koneksi, "SELECT
                                        IdSupplier
                                    FROM
                                        tr_finance_invtagihan
                                    WHERE
                                        StatusFinInvTag in('b') AND
                                        InvDate <= '$TglAkhirFilter'
                                    GROUP BY
                                        IdSupplier
                                    ORDER BY
                                        IdSupplier ASC
                                ");

    while ($data_q0 = mysqli_fetch_assoc($q0)) {
        $IdSupplier_Dba  = $data_q0['IdSupplier'];

        //MENGAMBIL VENDOR
        if (preg_match("/,/", $IdSupplier_Dba)) {
            $KasBankKriteia = 'Kas';
        } else {
            $KasBankKriteia = 'Other';
        }

        if ($KasBankKriteia == 'Kas') {
            //prelim
            $Pecah = explode(",", $IdSupplier_Dba);
            $IdSumber = $Pecah[0];
            $IdSumberDetail = $Pecah[1];

            if ($IdSumber == 'cash') {
                $q21 = mysqli_query($koneksi, "SELECT
                                NmMsKas AS NmPayee
                            FROM
                                ms_kas
                            WHERE
                                IdMsKas = '" . $IdSumberDetail . "'
                            ");
            } else {
                $q21 = mysqli_query($koneksi, "SELECT
                                NmMsBank AS NmPayee
                            FROM
                                ms_bank
                            WHERE
                                IdMsBank = '" . $IdSumberDetail . "'
                            ");
            }

            $data_q21 = mysqli_fetch_assoc($q21);
            $NmPayee = $data_q21['NmPayee'];

            $NmSupplier = $NmPayee;
        } else {
            if (is_numeric($IdSupplier_Dba)) {
                //echo 'Num';
                $q21 = mysqli_query($koneksi, "SELECT
                                                    NmSupplier
                                                FROM
                                                    ms_supplier
                                                WHERE
                                                    IdSupplier = '$IdSupplier_Dba'
                                                ");
            } else {
                //echo 'mix';
                $q21 = mysqli_query($koneksi, "SELECT
                                                    NmMandor AS NmSupplier
                                                FROM
                                                    ms_mandor
                                                WHERE
                                                    IdMandor = '$IdSupplier_Dba'
                                                ");
            }


            $data_q21 = mysqli_fetch_assoc($q21);
            $NmSupplier = $data_q21['NmSupplier'];

            $NmSupplier = $NmSupplier;
        }



        echo '<tr>';
        echo '<td style="width: 5%">' . $IdSupplier_Dba . '</td>';
        echo '<td style="width: 10%">' . $NmSupplier . '</td>';

        echo '<td style="width: 85%">';

        //MENGAMBIL DETAIL TRANSAKSI PER VENDOR
        echo '<div class="table-responsive">';
        echo '<table style="width: 100%; border: none;">';

        $st_amo = 0;
        $st_paid = 0;
        $st_paid = 0;
        $st_bal = 0;
        $st_cur = 0;
        $st_1_30 = 0;
        $st_31_60 = 0;
        $st_61_90 = 0;
        $st_90 = 0;

        $q2 = mysqli_query($koneksi, "SELECT
                                            tr_finance_invtagihan.InvNo,
                                            tr_finance_invtagihan.InvDate,
                                            tr_finance_invtagihan.InvDueDate,
                                            tr_finance_invtagihan.PaySchDate,
                                            tr_finance_invtagihan.TotalInv,
                                            tr_finance_invtagihan.StatusFinInvTag,
                                            tr_finance_invtagihan.IdTaskHd,
                                            tr_finance_invtagihan.IdFinInvTag,
                                            tr_finance_invtagihan.IdTransaksi,
                                            tr_finance_invtagihan.IdProject,
                                            tr_project.NmProject,
                                            tr_finance_invtagihan.ApproveDate,
                                            tr_finance_invtagihan.IdTransaksi
                                        FROM
                                            tr_finance_invtagihan,
                                            tr_project
                                        WHERE
                                            tr_finance_invtagihan.StatusFinInvTag in('b') AND
                                            tr_finance_invtagihan.IdProject = tr_project.IdProject AND
                                            tr_finance_invtagihan.IdSupplier = '$IdSupplier_Dba' AND
                                            tr_finance_invtagihan.InvDate <= '$TglAkhirFilter'
                                        ORDER BY
                                            tr_finance_invtagihan.InvDate asc
                                        ");
        while ($data_q2 = mysqli_fetch_assoc($q2)) {
            $InvNo = $data_q2['InvNo'];
            $InvDate = $data_q2['InvDate'];
            $InvDueDate = $data_q2['InvDueDate'];
            $PaySchDate = $data_q2['PaySchDate'];
            $TotalInv = $data_q2['TotalInv'];
            $StatusFinInvTag = $data_q2['StatusFinInvTag'];
            $IdTaskHd = $data_q2['IdTaskHd'];
            $IdFinInvTag  = $data_q2['IdFinInvTag'];
            $IdSupplier_Dba  = $data_q2['IdSupplier'];
            $IdTransaksi  = $data_q2['IdTransaksi'];
            $NmProject = $data_q2['NmProject'];
            $IdProject = $data_q2['IdProject'];
            $ApproveDate = $data_q2['ApproveDate'];
            $InvDueDate = $data_q2['InvDueDate'];
            $IdTransaksi = $data_q2['IdTransaksi'];

            //cek yg sudah terbayar
            $q23 = mysqli_query($koneksi, "SELECT
                                                SUM(tr_ncb_dt.e_amount) AS TotalPaid
                                            FROM
                                                tr_ncb_dt,
                                                tr_ncb_hd
                                            WHERE
                                                tr_ncb_hd.IdNcbHd = tr_ncb_dt.IdNcbHd AND
                                                tr_ncb_dt.NoDetailTrans = '$IdFinInvTag' AND
                                                tr_ncb_hd.KeluarMasuk = 'K'
                                        ");
            $data_q23 = mysqli_fetch_assoc($q23);
            $TotalPaid = $data_q23['TotalPaid'];

            $TotalBalance = $TotalInv - $TotalPaid;


            $today = new DateTime();
            $dueDate = new DateTime($InvDueDate);
            $interval = $today->diff($dueDate);
            $daysDiff = (int)$interval->format('%r%a'); // %r untuk tanda positif/negatif


            echo '<tr>';
            echo '<td style="width: 13%">' . $InvNo . '</td>';
            echo '<td style="width: 10%">' . $IdProject . '-' . $NmProject . '</td>';
            echo '<td style="width: 7%">' . DateTigaDigit($InvDate) . '</td>';
            echo '<td style="width: 7%">' . DateTigaDigit($ApproveDate) . '</td>';
            echo '<td style="width: 7%">' . DateTigaDigit($InvDueDate) . '</td>';
            echo '<td style="width: 7%" class="text-right">' . number_format($TotalInv, 2) . '</td>';
            echo '<td style="width: 7%" class="text-right">' . number_format($TotalPaid, 2) . '</td>';
            echo '<td style="width: 7%" class="text-right">' . number_format($TotalBalance, 2) . '</td>';

            //current < 1 hari
            echo '<td style="width: 7%" class="text-right">';
            if ($daysDiff <= 0) {
                echo number_format($TotalBalance, 2);
                $st_cur = $st_cur + $TotalBalance;
            } else {
                echo 0;
            }
            echo '</td>';

            echo '<td style="width: 7%" class="text-right">';
            if ($daysDiff > 0 && $daysDiff <= 30) {
                echo number_format($TotalBalance, 2);
                $st_1_30 = $st_1_30 + $TotalBalance;
            } else {
                echo 0;
            }
            echo '</td>';

            echo '<td style="width: 7%" class="text-right">';
            if ($daysDiff > 30 && $daysDiff <= 60) {
                echo number_format($TotalBalance, 2);
                $st_31_60 = $st_31_60 + $TotalBalance;
            } else {
                echo 0;
            }
            echo '</td>';

            echo '<td style="width: 7%" class="text-right">';
            if ($daysDiff > 60 && $daysDiff <= 90) {
                echo number_format($TotalBalance, 2);
                $st_61_90 = $st_61_90 + $TotalBalance;
            } else {
                echo 0;
            }
            echo '</td>';

            echo '<td style="width: 7%" class="text-right">';
            if ($daysDiff > 90) {
                echo number_format($TotalBalance, 2);
                $st_90 = $st_90 + $TotalBalance;
            } else {
                echo 0;
            }
            echo '</td>';




            echo '</tr>';


            $st_amo = $st_amo + $TotalInv;
            $st_paid = $st_paid + $TotalPaid;
            $st_bal = $st_bal + $TotalBalance;
        }

        echo '<foot>';
        echo '  <tr class="text-warning">';
        echo '      <th colspan="5"></th>';
        echo '      <th style="width: 7%" class="text-right">' . number_format($st_amo, 2) . '</th>';
        echo '      <th style="width: 7%" class="text-right">' . number_format($st_paid, 2) . '</th>';
        echo '      <th style="width: 7%" class="text-right">' . number_format($st_bal, 2) . '</th>';
        echo '      <th style="width: 7%" class="text-right">' . number_format($st_cur, 2) . '</th>';
        echo '      <th style="width: 7%" class="text-right">' . number_format($st_1_30, 2) . '</th>';
        echo '      <th style="width: 7%" class="text-right">' . number_format($st_31_60, 2) . '</th>';
        echo '      <th style="width: 7%" class="text-right">' . number_format($st_61_90, 2) . '</th>';
        echo '      <th style="width: 7%" class="text-right">' . number_format($st_90, 2) . '</th>';
        echo '  </th>';
        echo '<foot>';



        echo '</table>';
        echo '<br>';
        echo '</div>';
        //akhir table detail inv

        echo '</td>';


        echo '</tr>';





        $gt_amo = $gt_amo + $st_amo;
        $gt_paid = $gt_paid + $st_paid;
        $gt_bal = $gt_bal + $st_bal;
        $gt_cur = $gt_cur + $st_cur;
        $gt_1_30 = $gt_1_30 + $st_1_30;
        $gt_31_60 = $gt_31_60 + $st_31_60;
        $gt_61_90 = $gt_61_90 + $st_61_90;
        $gt_90 = $gt_90 + $st_90;
    }


    echo '</tbody>';

    echo '<tfoot>';
    echo '<tr>';
    echo '<td></td>'; // Untuk "Vendor ID"
    echo '<td></td>'; // Untuk "Vendor Name"
    echo '<td>';
    echo '  <table style="width: 100%; border: none;">';
    echo '    <tfoot>';
    echo '      <tr class="bg-secondary">';
    echo '        <th style="width: 13%"></th>';
    echo '        <th style="width: 10%"></th>';
    echo '        <th style="width: 7%"></th>';
    echo '        <th style="width: 7%"></th>';
    echo '        <th style="width: 7%"></th>';
    echo '        <th style="width: 7%" class="text-right">' . number_format($gt_amo, 2) . '</th>';  // Amount Total
    echo '        <th style="width: 7%" class="text-right">' . number_format($gt_paid, 2) . '</th>';  // Paid Total
    echo '        <th style="width: 7%" class="text-right">' . number_format($gt_bal, 2) . '</th>';  // Balance Total
    echo '        <th style="width: 7%" class="text-right">' . number_format($gt_cur, 2) . '</th>';  // Current
    echo '        <th style="width: 7%" class="text-right">' . number_format($gt_1_30, 2) . '</th>';  // 1–30 Days
    echo '        <th style="width: 7%" class="text-right">' . number_format($gt_31_60, 2) . '</th>';  // 31–60 Days
    echo '        <th style="width: 7%" class="text-right">' . number_format($gt_61_90, 2) . '</th>';  // 61–90 Days
    echo '        <th style="width: 7%" class="text-right">' . number_format($gt_90, 2) . '</th>';  // 90+ Days
    echo '      </tr>';
    echo '    </tfoot>';
    echo '  </table>';
    echo '</td>';
    echo '</tr>';
    echo '</tfoot>';




    echo '</table>';



    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
}

?>

<script>
    $(function() {
        $('#TableData').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": false,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "language": {
                    "decimal": ",",
                    "thousands": "."
                }
            }),

            $("#loaderIcon-Broker").hide();
        document.getElementById('export-buttons').style.display = 'block';
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js"></script>
<script>
    function exportToExcel() {
        // Prepare the data for export
        const data = [];

        // Add header row
        data.push([
            'Vendor ID',
            'Vendor Name',
            'Doc No',
            'Unit',
            'Doc Date',
            'Post Date',
            'Due Date',
            'Amount',
            'Paid',
            'Balance',
            'Current',
            '1-30 Days',
            '31-60 Days',
            '61-90 Days',
            '90+ Days'
        ]);

        // Get all vendor rows
        const vendorRows = document.querySelectorAll('#TableData tbody > tr');

        vendorRows.forEach(vendorRow => {
            const vendorId = vendorRow.cells[0].textContent.trim();
            const vendorName = vendorRow.cells[1].textContent.trim();

            // Get the inner table
            const innerTable = vendorRow.querySelector('table');
            if (!innerTable) return;

            // Get only the transaction rows (exclude any footer rows)
            const transactionRows = innerTable.querySelectorAll('tbody > tr');

            transactionRows.forEach(transactionRow => {
                // Skip if this is a footer row (has class 'text-warning')
                if (transactionRow.classList.contains('text-warning')) {
                    return;
                }

                const rowData = [
                    vendorId,
                    vendorName
                ];

                // Add transaction data
                for (let i = 0; i < transactionRow.cells.length; i++) {
                    let cellContent = transactionRow.cells[i].textContent.trim();

                    // Clean numeric values (remove formatting)
                    if (i >= 5) { // Columns with numbers start from index 5
                        cellContent = cellContent.replace(/[^\d.-]/g, '');
                        if (cellContent === '') cellContent = '0';
                        rowData.push(parseFloat(cellContent));
                    } else {
                        rowData.push(cellContent);
                    }
                }

                data.push(rowData);
            });
        });

        // Create workbook
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);

        // Set column widths
        ws['!cols'] = [{
                width: 10
            }, // Vendor ID
            {
                width: 25
            }, // Vendor Name
            {
                width: 20
            }, // Doc No
            {
                width: 15
            }, // Unit
            {
                width: 12
            }, // Doc Date
            {
                width: 12
            }, // Post Date
            {
                width: 12
            }, // Due Date
            {
                width: 15
            }, // Amount
            {
                width: 15
            }, // Paid
            {
                width: 15
            }, // Balance
            {
                width: 15
            }, // Current
            {
                width: 15
            }, // 1-30 Days
            {
                width: 15
            }, // 31-60 Days
            {
                width: 15
            }, // 61-90 Days
            {
                width: 15
            } // 90+ Days
        ];

        // Add worksheet to workbook
        XLSX.utils.book_append_sheet(wb, ws, "Aging Report");

        // Generate filename with current date
        const today = new Date();
        const dateStr = today.toISOString().split('T')[0];
        const filename = `Aging_Report_${dateStr}.xlsx`;

        // Export the workbook
        XLSX.writeFile(wb, filename);
    }
</script>


<!-- Tambahkan di head atau sebelum penutup body -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script>
    function exportToPDF() {
        // Inisialisasi jsPDF
        const {
            jsPDF
        } = window.jspdf;
        const doc = new jsPDF({
            orientation: 'landscape',
            unit: 'mm'
        });

        // Judul Laporan
        const title = "Accounts Payable Aging Report";
        const dateText = "As Of <?= DateToIndo($TglAkhirFilter) ?>";

        doc.setFontSize(16);
        doc.text(title, doc.internal.pageSize.width / 2, 15, {
            align: 'center'
        });
        doc.setFontSize(10);
        doc.text(dateText, doc.internal.pageSize.width / 2, 22, {
            align: 'center'
        });

        // Data untuk PDF
        const data = [];
        const headers = [
            'Vendor ID',
            'Vendor Name',
            'Doc No',
            'Unit',
            'Doc Date',
            'Post Date',
            'Due Date',
            'Amount',
            'Paid',
            'Balance',
            'Current',
            '1-30 Days',
            '31-60 Days',
            '61-90 Days',
            '90+ Days'
        ];

        // Format currency untuk PDF
        const formatCurrency = (num) => {
            return parseFloat(num).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        };

        // Kumpulkan data
        document.querySelectorAll('#TableData tbody > tr').forEach(vendorRow => {
            const vendorId = vendorRow.cells[0].textContent.trim();
            const vendorName = vendorRow.cells[1].textContent.trim();

            vendorRow.querySelectorAll('table tbody > tr').forEach(transactionRow => {
                if (transactionRow.classList.contains('text-warning')) return;

                const rowData = {};
                const cells = transactionRow.cells;

                rowData['Vendor ID'] = vendorId;
                rowData['Vendor Name'] = vendorName;
                rowData['Doc No'] = cells[0].textContent.trim();
                rowData['Unit'] = cells[1].textContent.trim();
                rowData['Doc Date'] = cells[2].textContent.trim();
                rowData['Post Date'] = cells[3].textContent.trim();
                rowData['Due Date'] = cells[4].textContent.trim();
                rowData['Amount'] = formatCurrency(cells[5].textContent.replace(/[^\d.-]/g, '') || 0);
                rowData['Paid'] = formatCurrency(cells[6].textContent.replace(/[^\d.-]/g, '') || 0);
                rowData['Balance'] = formatCurrency(cells[7].textContent.replace(/[^\d.-]/g, '') || 0);
                rowData['Current'] = formatCurrency(cells[8].textContent.replace(/[^\d.-]/g, '') || 0);
                rowData['1-30 Days'] = formatCurrency(cells[9].textContent.replace(/[^\d.-]/g, '') || 0);
                rowData['31-60 Days'] = formatCurrency(cells[10].textContent.replace(/[^\d.-]/g, '') || 0);
                rowData['61-90 Days'] = formatCurrency(cells[11].textContent.replace(/[^\d.-]/g, '') || 0);
                rowData['90+ Days'] = formatCurrency(cells[12].textContent.replace(/[^\d.-]/g, '') || 0);

                data.push(rowData);
            });
        });

        // Buat tabel di PDF
        doc.autoTable({
            head: [headers],
            body: data.map(row => headers.map(header => row[header])),
            startY: 30,
            styles: {
                fontSize: 6,
                cellPadding: 0.5,
                overflow: 'linebreak'
            },
            columnStyles: {
                // Default style untuk semua kolom
                '*': {
                    cellWidth: 'auto',
                    halign: 'left' // Default alignment
                },
                // Override untuk kolom angka
                7: {
                    halign: 'right'
                },
                8: {
                    halign: 'right'
                },
                9: {
                    halign: 'right'
                },
                10: {
                    halign: 'right'
                },
                11: {
                    halign: 'right'
                },
                12: {
                    halign: 'right'
                },
                13: {
                    halign: 'right'
                },
                14: {
                    halign: 'right'
                }
            },
            didDrawPage: function(data) {

                // Informasi waktu download di kanan bawah
                const now = new Date();
                const downloadTime = `Print Date: ${now.toLocaleDateString()} ${now.toLocaleTimeString()}`;

                // Footer
                doc.setFontSize(8);
                doc.setTextColor(100);
                doc.text(
                    `Halaman ${data.pageNumber}`,
                    doc.internal.pageSize.width / 2,
                    doc.internal.pageSize.height - 10, {
                        align: 'center'
                    }
                );

                // Waktu download di kanan bawah
                doc.text(
                    downloadTime,
                    doc.internal.pageSize.width - 10,
                    doc.internal.pageSize.height - 10, {
                        align: 'right'
                    }
                );

                // Anda juga bisa menambahkan informasi user yang mencetak
                doc.text(
                    `Print By: <?php echo $UserName; ?>`,
                    10,
                    doc.internal.pageSize.height - 10, {
                        align: 'left'
                    }
                );
            }
        });

        // Simpan PDF
        doc.save(`Aging_Report_${new Date().toISOString().split('T')[0]}.pdf`);
    }
</script>