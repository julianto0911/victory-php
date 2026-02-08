<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<!--
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
-->

<?php
if (isset($_POST['BttnSearchJournal'])) {
    include('Function/TglMysql_Vuk.php');
    //include('Function/Enkripsi/function.php');

    $Keywords_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['Keywords_FormAdd']));
    $TglAwalFilter_FormAdd_Cek = mysqli_real_escape_string($koneksi, trim($_POST['TglAwalFilter_FormAdd']));
    $TglAkhirFilter_FormAdd_Cek = mysqli_real_escape_string($koneksi, trim($_POST['TglAkhirFilter_FormAdd']));

    if ($Keywords_FormAdd == '') {
        $Keywords = '%';
        $Keywords_FilterTampil = 'all record';
    } else {
        $Keywords_FilterTampil = $Keywords_FormAdd;
        $Keywords = '%' . $Keywords_FormAdd . '%';
    }

    if ($TglAwalFilter_FormAdd_Cek != '') {
        $TglAwalFilter_FormAdd =  TglMysql_Vuk($TglAwalFilter_FormAdd_Cek);
    } else {
        $TglAwalFilter_FormAdd = '1990-01-01';
    }

    if ($TglAkhirFilter_FormAdd_Cek != '') {
        $TglAkhirFilter_FormAdd =  TglMysql_Vuk($TglAkhirFilter_FormAdd_Cek);
    } else {
        $TglAkhirFilter_FormAdd = '3000-12-31';
    }

    //search data
    $q1 = mysqli_query($koneksi, "SELECT
                                            tr_gl_hd.IdGlHd,
                                            tr_gl_hd.TglGlHd,
                                            tr_gl_hd.NoRef,
                                            tr_gl_hd.KetGlHd,
                                            tr_gl_hd.StatusGlHd
                                        FROM
                                            tr_gl_hd
                                        WHERE
                                            tr_gl_hd.TglGlHd between '" . $TglAwalFilter_FormAdd . "' and '" . $TglAkhirFilter_FormAdd . "' AND
                                            tr_gl_hd.NoRef like '" . $Keywords . "'
                                            OR
                                            tr_gl_hd.TglGlHd between '" . $TglAwalFilter_FormAdd . "' and '" . $TglAkhirFilter_FormAdd . "' AND
                                            tr_gl_hd.KetGlHd like '" . $Keywords . "'
                                            OR
                                            tr_gl_hd.TglGlHd between '" . $TglAwalFilter_FormAdd . "' and '" . $TglAkhirFilter_FormAdd . "' AND
                                            tr_gl_hd.IdGlHd like '" . $Keywords . "'
                                        ");

?>
    <!-- FILTER INFO -->
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-sm">
                    FILTER : <br>
                    <div class="row">
                        <div class="col-4">
                            <li>Keywords
                        </div>
                        <div class="col-sm">
                            : <?php echo $Keywords_FilterTampil; ?></li>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <li>Periode
                        </div>
                        <div class="col-sm">
                            : <?php echo datetoindo($TglAwalFilter_FormAdd) . ' - ' . datetoindo($TglAkhirFilter_FormAdd); ?></li>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-sm">
                    <?php
                    $AdaData1 = mysqli_num_rows($q1);

                    if ($AdaData1 == 0) {
                        echo 'No Data Recorded';
                    } else {
                    ?>
                        <table class="table table-sm table-hover" id="journalTable" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Journal No</th>
                                    <th>Journal Date</th>
                                    <th class="text-center">Journal Detail</th>
                                    <th class="text-right">Reference</th>
                                    <th class="text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $No = 1;
                                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                    $IdGlHd = $data_q1['IdGlHd'];
                                    $TglGlHd = $data_q1['TglGlHd'];
                                    $KetGlHd = $data_q1['KetGlHd'];
                                    $NoRef = $data_q1['NoRef'];

                                    $StatusGlHd = $data_q1['StatusGlHd'];
                                    if ($StatusGlHd == 'a') {
                                        $StatusKata =  '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                        $StatusExport = 'Open';
                                    } else if ($StatusGlHd == 'c') {
                                        $StatusKata = '<i class="fa-solid fa-lock text-danger"></i> Posted';
                                        $StatusExport = 'Posted';
                                    } else if ($StatusGlHd == 'w') {
                                        $StatusKata = '<i class="fa-solid fa-ban text-danger"></i> Unused';
                                        $StatusExport = 'Unused';
                                    } else if ($StatusGlHd == 'v') {
                                        $StatusKata = '<i class="fa-solid fa-ban text-danger"></i> Void';
                                        $StatusExport = 'Void';
                                    }

                                    // Prepare data untuk ekspor
                                    $exportJournalDetails = array();
                                    $Gt_D = 0;
                                    $Gt_C = 0;

                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                                tr_gl_dt.KdCoaDetail,
                                                                                mscoa4_detail.NmCoaDetail,
                                                                                tr_gl_dt.Posisi,
                                                                                tr_gl_dt.NilaiDt,
                                                                                tr_gl_dt.IdProject,
                                                                                tr_project.NmProject,
                                                                                tr_gl_dt.NoRefDt AS NoRefDetail
                                                                            FROM
                                                                                tr_gl_dt,
                                                                                mscoa4_detail,
                                                                                tr_project
                                                                            WHERE
                                                                                tr_gl_dt.IdGlHd = '" . $IdGlHd . "' AND
                                                                                tr_gl_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail AND
                                                                                tr_gl_dt.IdProject = tr_project.IdProject
                                                                            ORDER BY
                                                                                tr_gl_dt.IdGlDt
                                                                            ");

                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $KdCoaDetail = $data_q2['KdCoaDetail'];
                                        $NmCoaDetail = $data_q2['NmCoaDetail'];
                                        $NilaiDt = $data_q2['NilaiDt'];
                                        $IdProject = $data_q2['IdProject'];
                                        $NmProject = $data_q2['NmProject'];
                                        $NoRefDetail = $data_q2['NoRefDetail'];

                                        $Posisi = $data_q2['Posisi'];
                                        if ($Posisi == 'D') {
                                            $Gt_D =  $Gt_D + $NilaiDt;
                                            $PosisiKata = '<span class="badge badge-success text-xs col-sm">DR</span>';
                                        } else if ($Posisi == 'C') {
                                            $Gt_C =  $Gt_C + $NilaiDt;
                                            $PosisiKata = '<span class="badge badge-danger text-xs col-sm">CR</span>';
                                        }

                                        // Format untuk ekspor (setiap detail sebagai array terpisah)
                                        $exportJournalDetails[] = array(
                                            'project' => $IdProject . ' - ' . $NmProject,
                                            'coa' => $KdCoaDetail . ' - ' . $NmCoaDetail,
                                            'debit' => ($Posisi == 'D' ? number_format($NilaiDt, 2, ',', '.') : '0,00'),
                                            'credit' => ($Posisi == 'C' ? number_format($NilaiDt, 2, ',', '.') : '0,00')
                                        );
                                    }

                                    // Tambahkan total
                                    $exportJournalDetails[] = array(
                                        'project' => 'TOTAL',
                                        'coa' => '',
                                        'debit' => number_format($Gt_D, 2, ',', '.'),
                                        'credit' => number_format($Gt_C, 2, ',', '.')
                                    );

                                ?>
                                    <tr data-journal-details='<?php echo json_encode($exportJournalDetails); ?>'
                                        data-status="<?php echo $StatusExport; ?>"
                                        data-journal-no="<?php echo $IdGlHd; ?>"
                                        data-journal-date="<?php echo datetoindo($TglGlHd); ?>"
                                        data-reference="<?php echo $NoRef . ' | ' . $KetGlHd; ?>">
                                        <td><?php echo $No; ?></td>
                                        <td><?php echo $IdGlHd; ?></td>
                                        <td>
                                            <quote hidden><?php echo $TglGlHd; ?></quote>
                                            <?php echo datetoindo($TglGlHd); ?>
                                        </td>
                                        <td>
                                            <?php
                                            // Reset untuk tampilan
                                            $Gt_D = 0;
                                            $Gt_C = 0;
                                            mysqli_data_seek($q2, 0);

                                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                                $KdCoaDetail = $data_q2['KdCoaDetail'];
                                                $NmCoaDetail = $data_q2['NmCoaDetail'];
                                                $NilaiDt = $data_q2['NilaiDt'];
                                                $IdProject = $data_q2['IdProject'];
                                                $NmProject = $data_q2['NmProject'];
                                                $NoRefDetail = $data_q2['NoRefDetail'];

                                                $Posisi = $data_q2['Posisi'];
                                                if ($Posisi == 'D') {
                                                    $Gt_D =  $Gt_D + $NilaiDt;
                                                    $PosisiKata = '<span class="badge badge-success text-xs col-sm">DR</span>';
                                                } else if ($Posisi == 'C') {
                                                    $Gt_C =  $Gt_C + $NilaiDt;
                                                    $PosisiKata = '<span class="badge badge-danger text-xs col-sm">CR</span>';
                                                }
                                            ?>
                                                <div class="row">
                                                    <div class="col-sm-3">
                                                        <?php echo $IdProject . ' - ' . $NmProject; ?><br>
                                                    </div>
                                                    <div class="col-sm-5">
                                                        <?php echo $KdCoaDetail . ' - ' . $NmCoaDetail; ?><br>
                                                    </div>
                                                    <div class="col-sm text-right">
                                                        <?php
                                                        if ($Posisi == 'D') {
                                                            echo number_format($NilaiDt, 2);
                                                        }
                                                        ?>
                                                    </div>
                                                    <div class="col-sm text-right">
                                                        <?php
                                                        if ($Posisi == 'C') {
                                                            echo number_format($NilaiDt, 2);
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                            <div class="row">
                                                <div class="col-sm-8"></div>
                                                <div class="col-sm text-right text-bold text-warning"><?php echo number_format($Gt_D, 2); ?></div>
                                                <div class="col-sm text-right text-bold text-warning"><?php echo number_format($Gt_C, 2); ?></div>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <?php echo $NoRef; ?><br>
                                            <?php echo $KetGlHd; ?>
                                        </td>
                                        <td class="text-right">
                                            <?php echo $StatusKata; ?>
                                        </td>

                                    </tr>
                                <?php
                                    $No++;
                                }
                                ?>
                            </tbody>
                        </table>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Load required libraries 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    -->

    <script>
        $(document).ready(function() {
            var table = $('#journalTable').DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": [{
                        extend: 'excel',
                        text: 'Excel (Detail Rows)',
                        action: function(e, dt, button, config) {
                            var dataForExcel = [];

                            // Header
                            dataForExcel.push(['No', 'Journal No', 'Journal Date', 'Project', 'COA Detail', 'Debit', 'Credit', 'Reference', 'Status']);

                            // Isi data
                            $('#journalTable tbody tr').each(function(index) {
                                var journalDetails = $(this).data('journal-details');
                                var journalNo = $(this).data('journal-no');
                                var journalDate = $(this).data('journal-date');
                                var reference = $(this).data('reference');
                                var status = $(this).data('status');

                                for (var i = 0; i < journalDetails.length; i++) {
                                    var detail = journalDetails[i];

                                    // Ubah string angka ke number asli
                                    var debitVal = detail.debit.replace(/\./g, '').replace(',', '.');
                                    var creditVal = detail.credit.replace(/\./g, '').replace(',', '.');

                                    var rowData = [
                                        (i === 0) ? (index + 1) : '',
                                        (i === 0) ? journalNo : '',
                                        (i === 0) ? journalDate : '',
                                        detail.project,
                                        detail.coa,
                                        (debitVal === '' || debitVal === '0,00') ? 0 : parseFloat(debitVal),
                                        (creditVal === '' || creditVal === '0,00') ? 0 : parseFloat(creditVal),
                                        (i === 0) ? reference : '',
                                        (i === 0) ? status : ''
                                    ];
                                    dataForExcel.push(rowData);
                                }

                                dataForExcel.push(['', '', '', '', '', '', '', '', '']);
                            });

                            // Worksheet
                            var worksheet = XLSX.utils.aoa_to_sheet(dataForExcel);

                            // Atur format kolom Debit & Credit jadi number dengan 2 desimal
                            var range = XLSX.utils.decode_range(worksheet['!ref']);
                            for (var C = 5; C <= 6; ++C) { // kolom F (Debit) & G (Credit)
                                for (var R = 1; R <= range.e.r; ++R) {
                                    var cell = worksheet[XLSX.utils.encode_cell({
                                        r: R,
                                        c: C
                                    })];
                                    if (cell && typeof cell.v === 'number') {
                                        cell.t = 'n'; // tipe number
                                        cell.z = '#,##0.00'; // format angka
                                    }
                                }
                            }

                            var workbook = XLSX.utils.book_new();
                            XLSX.utils.book_append_sheet(workbook, worksheet, 'Journal Report');
                            XLSX.writeFile(workbook, 'Journal_Report_' + new Date().toISOString().slice(0, 10) + '.xlsx');
                        }

                    },
                    {
                        extend: 'excel',
                        text: 'Excel (Standard)',
                        exportOptions: {
                            format: {
                                body: function(data, row, column, node) {
                                    if (column === 3) {
                                        // Format khusus untuk Journal Detail
                                        var details = $(node).closest('tr').data('journal-details');
                                        var formatted = '';
                                        for (var i = 0; i < details.length; i++) {
                                            formatted += details[i].project + ' | ' +
                                                details[i].coa + ' | ' +
                                                details[i].debit + ' | ' +
                                                details[i].credit + '\n';
                                        }
                                        return formatted;
                                    }
                                    if (column === 5) {
                                        return $(node).closest('tr').data('status');
                                    }
                                    return data.replace(/(<([^>]+)>)/gi, "");
                                }
                            }
                        }
                    },
                    {
                        extend: 'copy',
                        exportOptions: {
                            format: {
                                body: function(data, row, column, node) {
                                    if (column === 3) {
                                        var details = $(node).closest('tr').data('journal-details');
                                        var formatted = '';
                                        for (var i = 0; i < details.length; i++) {
                                            formatted += details[i].project + ' | ' +
                                                details[i].coa + ' | ' +
                                                details[i].debit + ' | ' +
                                                details[i].credit + '\n';
                                        }
                                        return formatted;
                                    }
                                    if (column === 5) {
                                        return $(node).closest('tr').data('status');
                                    }
                                    return data.replace(/(<([^>]+)>)/gi, "");
                                }
                            }
                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            format: {
                                body: function(data, row, column, node) {
                                    if (column === 3) {
                                        var details = $(node).closest('tr').data('journal-details');
                                        var formatted = '';
                                        for (var i = 0; i < details.length; i++) {
                                            formatted += details[i].project + ' | ' +
                                                details[i].coa + ' | ' +
                                                details[i].debit + ' | ' +
                                                details[i].credit + '\n';
                                        }
                                        return formatted;
                                    }
                                    if (column === 5) {
                                        return $(node).closest('tr').data('status');
                                    }
                                    return data.replace(/(<([^>]+)>)/gi, "");
                                }
                            }
                        }
                    },
                    {
                        extend: 'print',
                        exportOptions: {
                            format: {
                                body: function(data, row, column, node) {
                                    if (column === 3) {
                                        var details = $(node).closest('tr').data('journal-details');
                                        var formatted = '';
                                        for (var i = 0; i < details.length; i++) {
                                            formatted += details[i].project + ' | ' +
                                                details[i].coa + ' | ' +
                                                details[i].debit + ' | ' +
                                                details[i].credit + '\n';
                                        }
                                        return formatted;
                                    }
                                    if (column === 5) {
                                        return $(node).closest('tr').data('status');
                                    }
                                    return data.replace(/(<([^>]+)>)/gi, "");
                                }
                            }
                        }
                    }
                ]
            });

            // Tambahkan container untuk tombol
            table.buttons().container().appendTo('#journalTable_wrapper .col-md-6:eq(0)');
        });
    </script>
<?php
}
?>