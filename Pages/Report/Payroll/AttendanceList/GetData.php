<?php
session_start();
date_default_timezone_set('Asia/Jakarta');


// ambil session
$UserId         = $_SESSION['UserId'];
$UserName       = $_SESSION['UserName'];
$IdUserLevel    = $_SESSION['IdUserLevel'];
$IdSysUserLoc   = $_SESSION['IdSysUserLoc'];

$IdMenu         = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput  = $_SESSION['ValidasiInput'];
$ValidasiPost   = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision   = $_SESSION['MyIdDivision'];
$IdUserLevel    = $_SESSION['IdUserLevel'];
$MyIdJabatan    = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/MinusKurung.php');
include('../../../../Function/DateTigaDigit.php');



// filter input
$TglAwalFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglAwalFilter'] ?? '')));
$TglAkhirFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhirFilter'] ?? '')));
$IdProjectFilter = $_POST['c_IdProjectFilter'] ?? []; // array

// buat filter project
$ProjectFilterSql = "";
if (!empty($IdProjectFilter)) {
    if (!in_array("%", $IdProjectFilter)) {
        $safeProjects = array_map(function ($p) use ($koneksi) {
            return "'" . mysqli_real_escape_string($koneksi, $p) . "'";
        }, $IdProjectFilter);

        $ProjectFilterSql = "AND payroll_ms_employee.IdProject IN (" . implode(",", $safeProjects) . ")";
        //$ProjectFilterSqlf = " AND f.IdProject IN (" . implode(",", $safeProjects) . ")";
    } else {
        $ProjectFilterSql = '';
    }
}

if ($TglAwalFilter != '--' && $TglAkhirFilter != '--') {
    //ambil tanggal
    $start = new DateTime($TglAwalFilter);
    $end   = new DateTime($TglAkhirFilter);

    // Tambah 1 hari ke $end supaya termasuk hari terakhir
    $end = $end->modify('+1 day');

    $interval = new DateInterval('P1D'); // step 1 hari
    $daterange = new DatePeriod($start, $interval, $end);

    foreach ($daterange as $date) {
        $dates[] = $date->format("Y-m-d"); // format MySQL
    }

?>
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">
    <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>
    <style>
        /* TEMA UTAMA TABEL */
        .table {
            background-color: #343a40;
            color: #ffffff;
        }

        .table thead th {
            background-color: #23272b !important;
            color: #ffffff !important;
            border-color: #454d55 !important;
        }

        .table tbody td {
            background-color: #343a40 !important;
            color: #ffffff !important;
            border-color: #454d55 !important;
        }

        .table tbody tr:hover td {
            background-color: #3e444a !important;
        }

        /* FIXED COLUMNS KIRI - Pertahankan tema gelap */
        div.DTFC_LeftWrapper table {
            background-color: #23272b !important;
        }

        div.DTFC_LeftWrapper table thead th,
        div.DTFC_LeftWrapper table tbody td {
            background-color: #23272b !important;
            color: #ffffff !important;
            border-color: #454d55 !important;
        }

        div.DTFC_LeftWrapper table tbody tr:hover td {
            background-color: #2e3338 !important;
        }

        div.DTFC_LeftWrapper {
            background-color: #23272b !important;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.3);
        }

        /* SCROLL AREA */
        .dataTables_scrollBody {
            background-color: #343a40 !important;
        }

        /* TEKS DAN ALIGNMENT */
        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        /* HEADER PROJECT - Tambahkan contrast */
        th.text-center {
            background-color: #1a1d20 !important;
        }

        /* Custom width for specific columns */
        #StockTableid th:nth-child(n+5),
        #StockTableid td:nth-child(n+5) {
            width: 500px;
            /* Adjust as needed */
            min-width: 100px;
        }
    </style>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <div class="table-container">
                    <table class="table table-sm table-hover table-bordered text-nowrap" style="width: 100%;" id="AttnTableid">
                        <thead>
                            <tr>
                                <th rowspan="2" class="align-middle">ID</th>
                                <th rowspan="2" class="align-middle">Name</th>
                                <th rowspan="2" class="align-middle">Project</th>
                                <?php foreach ($dates as $tgl): ?>
                                    <th class="text-center" colspan="2"><?php echo DateTigaDigit(date("Y-m-d", strtotime($tgl))); ?></th>
                                <?php endforeach; ?>
                            </tr>
                            <tr>
                                <?php foreach ($dates as $tgl): ?>
                                    <th class="text-center">IN</th>
                                    <th class="text-center">OUT</th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            //AMBIL EMPLOYEE
                            $q1 = mysqli_query($koneksi, "SELECT
                                                                payroll_ms_employee.IdEmployee AS IdEmployee_Det,
                                                                tr_project.NmProject AS NmProject_Det,
                                                                payroll_ms_employee.NmEmployee AS NmEmployee_Det
                                                            FROM
                                                                payroll_ms_employee
                                                                JOIN tr_project ON payroll_ms_employee.IdProject = tr_project.IdProject
                                                            WHERE
                                                                payroll_ms_employee.StatusEmployee = 'A'
                                                                $ProjectFilterSql
                                                        ");
                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                $IdEmployee_Det = $data_q1['IdEmployee_Det'];
                                $NmProject_Det = $data_q1['NmProject_Det'];
                                $NmEmployee_Det = $data_q1['NmEmployee_Det'];

                                $q2 = mysqli_query($koneksi, "SELECT 
                                                                    JamAbsen 
                                                                FROM 
                                                                    tr_absen_dt 
                                                                WHERE 
                                                                    IdEmployee = '$IdEmployee_Det' AND 
                                                                    TglAbsen = '$dates' 
                                                                ORDER BY 
                                                                    JamAbsen ASC
                                                                ");

                            ?>
                                <tr>
                                    <td><?php echo $IdEmployee_Det; ?></td>
                                    <td><?php echo $NmEmployee_Det; ?></td>
                                    <td><?php echo $NmProject_Det; ?></td>

                                    <?php foreach ($dates as $tgl): ?>
                                        <?php
                                        // ambil jam masuk & pulang
                                        $q2 = mysqli_query($koneksi, "SELECT JamAbsen 
                                                                            FROM tr_absen_dt 
                                                                            WHERE IdEmployee = '$IdEmployee_Det' 
                                                                            AND TglAbsen = '$tgl'
                                                                            ORDER BY JamAbsen ASC");

                                        $jamMasuk = '-';
                                        $jamPulang = '-';

                                        if (mysqli_num_rows($q2) > 0) {
                                            $absens = [];
                                            while ($row = mysqli_fetch_assoc($q2)) {
                                                $absens[] = $row['JamAbsen'];
                                            }

                                            // filter double absen (<= 120 menit)
                                            $filtered = [];
                                            $lastTime = null;
                                            foreach ($absens as $jam) {
                                                $currentTime = strtotime($jam);
                                                if ($lastTime === null || ($currentTime - $lastTime) > (120 * 60)) {
                                                    $filtered[] = $jam;
                                                    $lastTime = $currentTime;
                                                }
                                            }

                                            if (count($filtered) > 0) {
                                                $jamMasuk  = $filtered[0];
                                                $jamPulang = (count($filtered) > 1) ? end($filtered) : '-';
                                            }
                                        }
                                        ?>
                                        <td class="text-center"><?php echo $jamMasuk; ?></td>
                                        <td class="text-center"><?php echo $jamPulang; ?></td>
                                    <?php endforeach; ?>

                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>

                    <!--
                    <script>
                        $(function() {
                            $('#AttnTableid').DataTable({
                                scrollX: true,
                                scrollY: "600px", // tambahkan tinggi agar header bisa freeze saat scroll vertikal
                                scrollCollapse: true,
                                fixedColumns: {
                                    leftColumns: 3
                                },
                                fixedHeader: {
                                    header: true
                                },
                                paging: false,
                                lengthChange: false,
                                searching: true,
                                ordering: true,
                                info: true,
                                autoWidth: false,
                                responsive: false,
                                order: [1, "asc"],
                                dom: 'Bfrtip',
                                buttons: ["excel"]
                            });

                            $("#loaderIcon-Broker").hide();
                        });
                    </script>
                    
                    
                    <script>
                        $(function() {
                            $('#AttnTableid').DataTable({
                                scrollX: true,
                                scrollY: "600px", // tambahkan tinggi agar header bisa freeze saat scroll vertikal
                                scrollCollapse: true,
                                fixedColumns: {
                                    leftColumns: 3
                                },
                                fixedHeader: {
                                    header: true
                                },
                                paging: false,
                                lengthChange: false,
                                searching: true,
                                ordering: true,
                                info: true,
                                autoWidth: false,
                                responsive: false,
                                order: [1, "asc"],
                                dom: 'Bfrtip',
                                buttons: [
                                  {
                                    extend: 'excelHtml5',
                                    text: 'Export Excel',
                                    customize: function (xlsx) {
                                      var sheet = xlsx.xl.worksheets['sheet1.xml'];
                                      var parser = new DOMParser();
                                      var xmlDoc = parser.parseFromString(new XMLSerializer().serializeToString(sheet), 'application/xml');
                                
                                      // ambil semua row
                                      var rows = xmlDoc.getElementsByTagName('row');
                                
                                      // buat row baru untuk tanggal
                                      var dateRow = xmlDoc.createElement('row');
                                      dateRow.setAttribute('r', '1');
                                
                                      // ID
                                      var c1 = xmlDoc.createElement('c');
                                      c1.setAttribute('t', 'inlineStr');
                                      c1.setAttribute('r', 'A1');
                                      var is1 = xmlDoc.createElement('is');
                                      var t1 = xmlDoc.createElement('t');
                                      t1.textContent = 'ID';
                                      is1.appendChild(t1);
                                      c1.appendChild(is1);
                                      dateRow.appendChild(c1);
                                
                                      // Name
                                      var c2 = xmlDoc.createElement('c');
                                      c2.setAttribute('t', 'inlineStr');
                                      c2.setAttribute('r', 'B1');
                                      var is2 = xmlDoc.createElement('is');
                                      var t2 = xmlDoc.createElement('t');
                                      t2.textContent = 'Name';
                                      is2.appendChild(t2);
                                      c2.appendChild(is2);
                                      dateRow.appendChild(c2);
                                
                                      // Project
                                      var c3 = xmlDoc.createElement('c');
                                      c3.setAttribute('t', 'inlineStr');
                                      c3.setAttribute('r', 'C1');
                                      var is3 = xmlDoc.createElement('is');
                                      var t3 = xmlDoc.createElement('t');
                                      t3.textContent = 'Project';
                                      is3.appendChild(t3);
                                      c3.appendChild(is3);
                                      dateRow.appendChild(c3);
                                
                                      // Ambil header tanggal dari tabel HTML (row pertama thead)
                                      $('#AttnTableid thead tr:first th').each(function (i) {
                                        if (i > 2) {
                                          var c = xmlDoc.createElement('c');
                                          c.setAttribute('t', 'inlineStr');
                                          var isEl = xmlDoc.createElement('is');
                                          var tEl = xmlDoc.createElement('t');
                                          tEl.textContent = $(this).text().trim();
                                          isEl.appendChild(tEl);
                                          c.appendChild(isEl);
                                          dateRow.appendChild(c);
                                        }
                                      });
                                
                                      // sisipkan sebelum row pertama
                                      var sheetData = xmlDoc.getElementsByTagName('sheetData')[0];
                                      sheetData.insertBefore(dateRow, rows[0]);
                                
                                      // replace sheet di xlsx
                                      xlsx.xl.worksheets['sheet1.xml'] = xmlDoc;
                                    }
                                  }
                                ]


                            });

                            $("#loaderIcon-Broker").hide();
                        });
                    </script>
                    -->
                    
                   <script>
                        $(function() {
                            $('#AttnTableid').DataTable({
                                scrollX: true,
                                scrollY: "600px",
                                scrollCollapse: true,
                                fixedColumns: {
                                    leftColumns: 3
                                },
                                fixedHeader: {
                                    header: true
                                },
                                paging: false,
                                lengthChange: false,
                                searching: true,
                                ordering: true,
                                info: true,
                                autoWidth: false,
                                responsive: false,
                                order: [1, "asc"],
                                dom: 'Bfrtip',
                                buttons: [
                                    {
                                        extend: 'excelHtml5',
                                        text: 'Export Excel',
                                        title: 'Attendance Report',
                                        messageTop: function() {
                                            // Ambil tanggal dari header
                                            var dates = [];
                                            $('#AttnTableid thead tr:first th').each(function(i) {
                                                if (i > 2) {
                                                    dates.push($(this).text().trim());
                                                }
                                            });
                                            
                                            // Buat header dengan struktur yang diinginkan
                                            var headerRow1 = ['ID', 'Name', 'Project'];
                                            var headerRow2 = ['', '', ''];
                                            
                                            dates.forEach(function(date) {
                                                headerRow1.push(date);
                                                headerRow1.push(''); // Kolom kosong untuk merge
                                                headerRow2.push('IN');
                                                headerRow2.push('OUT');
                                            });
                                            
                                            return null; // Kita akan handle di customize function
                                        },
                                        customize: function(xlsx) {
                                            var sheet = xlsx.xl.worksheets['sheet1.xml'];
                                            
                                            // Hapus row yang sudah ada (default export)
                                            var sheetData = sheet.getElementsByTagName('sheetData')[0];
                                            while (sheetData.firstChild) {
                                                sheetData.removeChild(sheetData.firstChild);
                                            }
                                            
                                            // Ambil data dari tabel HTML
                                            var table = $('#AttnTableid')[0];
                                            var dates = [];
                                            
                                            // Ambil tanggal dari header
                                            $(table).find('thead tr:first th').each(function(i) {
                                                if (i > 2) {
                                                    dates.push($(this).text().trim());
                                                }
                                            });
                                            
                                            // ROW 1: Header dengan tanggal (merged)
                                            var row1 = createExcelRow(sheet, 1);
                                            
                                            // Kolom A1-C1
                                            addCellToRow(sheet, row1, 'A1', 'ID');
                                            addCellToRow(sheet, row1, 'B1', 'Name');
                                            addCellToRow(sheet, row1, 'C1', 'Project');
                                            
                                            // Tambahkan tanggal dengan merge
                                            var colIndex = 3; // Mulai dari kolom D (index 3)
                                            dates.forEach(function(date, index) {
                                                var colLetter = numberToColumnLetter(colIndex + 1); // +1 karena Excel mulai dari 1
                                                addCellToRow(sheet, row1, colLetter + '1', date);
                                                colIndex += 2;
                                            });
                                            
                                            // ROW 2: Header IN/OUT
                                            var row2 = createExcelRow(sheet, 2);
                                            
                                            // Kolom A2-C2 (kosong)
                                            addCellToRow(sheet, row2, 'A2', '');
                                            addCellToRow(sheet, row2, 'B2', '');
                                            addCellToRow(sheet, row2, 'C2', '');
                                            
                                            // Tambahkan IN/OUT untuk setiap tanggal
                                            colIndex = 3;
                                            dates.forEach(function(date, index) {
                                                var inCol = numberToColumnLetter(colIndex + 1);
                                                var outCol = numberToColumnLetter(colIndex + 2);
                                                
                                                addCellToRow(sheet, row2, inCol + '2', 'IN');
                                                addCellToRow(sheet, row2, outCol + '2', 'OUT');
                                                
                                                colIndex += 2;
                                            });
                                            
                                            // ROW 3++: Data karyawan
                                            var rowIndex = 3;
                                            $(table).find('tbody tr').each(function() {
                                                var row = createExcelRow(sheet, rowIndex);
                                                var colIndex = 0;
                                                
                                                $(this).find('td').each(function() {
                                                    var cellValue = $(this).text().trim();
                                                    var colLetter = numberToColumnLetter(colIndex + 1);
                                                    addCellToRow(sheet, row, colLetter + rowIndex, cellValue);
                                                    colIndex++;
                                                });
                                                
                                                rowIndex++;
                                            });
                                            
                                            // Buat merge cells untuk tanggal
                                            createMergeCells(sheet, dates);
                                        }
                                    }
                                ]
                            });
                    
                            // Helper functions
                            function createExcelRow(sheet, rowNum) {
                                var sheetData = sheet.getElementsByTagName('sheetData')[0];
                                var row = sheet.createElement('row');
                                row.setAttribute('r', rowNum);
                                sheetData.appendChild(row);
                                return row;
                            }
                            
                            function addCellToRow(sheet, row, cellRef, value) {
                                var cell = sheet.createElement('c');
                                cell.setAttribute('t', 'inlineStr');
                                cell.setAttribute('r', cellRef);
                                
                                var isElem = sheet.createElement('is');
                                var tElem = sheet.createElement('t');
                                tElem.textContent = value;
                                
                                isElem.appendChild(tElem);
                                cell.appendChild(isElem);
                                row.appendChild(cell);
                                
                                return cell;
                            }
                            
                            function numberToColumnLetter(num) {
                                var letter = '';
                                while (num > 0) {
                                    var remainder = (num - 1) % 26;
                                    letter = String.fromCharCode(65 + remainder) + letter;
                                    num = Math.floor((num - 1) / 26);
                                }
                                return letter;
                            }
                            
                            function createMergeCells(sheet, dates) {
                                // Hapus mergeCells yang sudah ada
                                var existingMerge = sheet.getElementsByTagName('mergeCells')[0];
                                if (existingMerge) {
                                    existingMerge.parentNode.removeChild(existingMerge);
                                }
                                
                                // Buat mergeCells baru
                                var mergeCells = sheet.createElement('mergeCells');
                                mergeCells.setAttribute('count', dates.length);
                                
                                var colIndex = 3; // Mulai dari kolom D
                                dates.forEach(function(date, index) {
                                    var startCol = numberToColumnLetter(colIndex + 1);
                                    var endCol = numberToColumnLetter(colIndex + 2);
                                    
                                    var mergeCell = sheet.createElement('mergeCell');
                                    mergeCell.setAttribute('ref', startCol + '1:' + endCol + '1');
                                    mergeCells.appendChild(mergeCell);
                                    
                                    colIndex += 2;
                                });
                                
                                // Tambahkan mergeCells ke sheet
                                var worksheet = sheet.getElementsByTagName('worksheet')[0];
                                worksheet.appendChild(mergeCells);
                            }
                    
                            $("#loaderIcon-Broker").hide();
                        });
                    </script>
                   
                </div>
            </div>
        </div>
    </div>
<?php
}
