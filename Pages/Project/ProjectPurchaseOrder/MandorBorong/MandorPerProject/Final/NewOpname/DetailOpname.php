<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataTable FixedColumns Test</title>
    <!--  -->
    <!-- jQuery 
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    -->

    <!-- DataTables core 
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    -->

    <!-- FixedColumns -->
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">
    <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

    <!-- ✅ Buttons -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <style>
        /* TEMA UTAMA TABEL */
        .table {
            background-color: #343a40;
            color: #ffffff;
        }

        /*
        .table thead th {
            background-color: #23272b !important;
            color: #ffffff !important;
            border-color: #454d55 !important;
        }
        */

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
        /*
        th.text-center {
            background-color: #1a1d20 !important;
        }
        */

        /* Custom width for specific columns */
        #StockTableid th:nth-child(n+5),
        #StockTableid td:nth-child(n+5) {
            width: 500px;
            /* Adjust as needed */
            min-width: 100px;
        }

        /* warna header kiri */
        .table thead th.header-dark {
            background-color: #1a1d20 !important;
            color: #ffffff !important;
            border-color: #454d55 !important;
        }


        /* warna header opname */
        .status-open {
            background-color: #28a745 !important;
            color: white !important;
        }

        .status-submit {
            background-color: #007bff !important;
            color: white !important;
        }

        .status-posting {
            background-color: #ffc107 !important;
            color: black !important;
        }

        .status-approve {
            background-color: #dc3545 !important;
            color: white !important;
        }

        .status-default {
            background-color: #23272b !important;
            color: white !important;
        }
    </style>

</head>

<body>
    <?php
    // 1) Fetch all opname headers for this SPK
    $opnameHdList = [];
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, $IdSpkUpahHd); // Prevent SQL injection
    $qOpnameHd = mysqli_query($koneksi, "SELECT 
                                            IdOpnameUpahHd,
                                            StatusOpnameUpahHd
                                        FROM 
                                            tr_opname_upah_hd
                                        WHERE 
                                            IdSpkUpahHd = '$IdSpkUpahHd' AND
                                            StatusOpnameUpahHd = 'c'
                                    ");
    while ($rowOpnameHd = mysqli_fetch_assoc($qOpnameHd)) {
        $opnameHdList[] = $rowOpnameHd;
    }

    // 2) Fetch all opname details and create a map [IdOpnameUpahHd][IdSpkUpahDt] => OpnameVolume
    $opnameMap = [];
    $qOpnameAll = mysqli_query($koneksi, "SELECT 
                                            h.IdOpnameUpahHd, 
                                            d.IdSpkUpahDt, 
                                            d.OpnameVolume
                                    FROM 
                                        tr_opname_upah_hd h
                                        LEFT JOIN tr_opname_upah_dt d ON d.IdOpnameUpahHd = h.IdOpnameUpahHd
                                    WHERE 
                                        h.IdSpkUpahHd = '$IdSpkUpahHd'
                                ");
    while ($r = mysqli_fetch_assoc($qOpnameAll)) {
        $hd = $r['IdOpnameUpahHd'];
        $dt = $r['IdSpkUpahDt'];
        $opnameMap[$hd][$dt] = $r['OpnameVolume'] ?? 0; // Default to 0 if null
    }
    ?>

    <div class="container-fluid">
        <table id="example" class="display nowrap table table-bordered table-striped">
            <thead>
                <tr>
                    <th rowspan="2" class="header-dark">No</th>
                    <th rowspan="2" class="header-dark">GROUP</th>
                    <th rowspan="2" class="header-dark">Detail</th>
                    <th rowspan="2" class="header-dark">Unit</th>
                    <th rowspan="2" class="header-dark text-end">Vol SPK</th>
                    <th rowspan="2" class="header-dark text-end">Unit Price</th>
                    <?php
                    foreach ($opnameHdList as $opname):
                        $status = strtolower($opname['StatusOpnameUpahHd']); // biar konsisten
                        $class = 'status-default';
                        if ($status === 'a') $class = 'status-open';
                        elseif ($status === 'd') $class = 'status-submit';
                        elseif ($status === 'b') $class = 'status-posting';
                        elseif ($status === 'c') $class = 'status-approve';
                    ?>
                        <th class="text-center <?= $class ?>" colspan="2"
                            data-opname-id="<?= htmlspecialchars($opname['IdOpnameUpahHd']) ?>">
                            <?= htmlspecialchars($opname['IdOpnameUpahHd']) ?>
                        </th>
                    <?php endforeach; ?>


                </tr>
                <tr>
                    <?php foreach ($opnameHdList as $opname): ?>
                        <th class="text-end text-right" data-export="Volume">OP Vol</th>
                        <th class="text-end  text-right" data-export="Subtotal">Total</th>
                    <?php endforeach; ?>
                </tr>
            </thead>

            <tbody>
                <?php
                $grandTotalSub = [];
                $grandTotalVol = [];
                $NoUrut = 1;
                $q100 = mysqli_query($koneksi, "
                                                SELECT
                                                    gdt.KdPekerjaan AS IdGroup,
                                                    gdt.NmGroup,
                                                    dt.NmPekerjaan AS NmPekerjaanDetail,
                                                    dt.UraianPekerjaan AS UraianPekerjaanDetail,
                                                    sat.NmMsItemSat AS NmSatuanDetail,
                                                    dt.Volume AS VolSpkDetail,
                                                    dt.HargaSatuan AS UnitPriceDetail,
                                                    dt.IdSpkUpahDt AS IdSpkUpahDtDetail
                                                FROM tr_spk_upah_group_dt gdt
                                                JOIN tr_spk_upah_dt dt ON gdt.KdPekerjaan = dt.KdPekerjaan
                                                JOIN ms_item_satuan sat ON dt.IdMsItemSat = sat.IdMsItemSat
                                                WHERE gdt.IdSpkUpahHd = '$IdSpkUpahHd'
                                                ORDER BY gdt.Urutan
                                            ");

                while ($row = mysqli_fetch_assoc($q100)):
                    $IdSpkUpahDtDetail = $row['IdSpkUpahDtDetail'];
                    $UnitPriceDetail = $row['UnitPriceDetail'];
                ?>
                    <tr>
                        <td><?= $NoUrut; ?></td>
                        <td><?= htmlspecialchars($row['NmGroup']); ?></td>
                        <td><?= htmlspecialchars($row['NmPekerjaanDetail']); ?></td>
                        <td class="narrow-column"><?= htmlspecialchars($row['NmSatuanDetail']); ?></td>
                        <td class="text-end text-right"><?= number_format($row['VolSpkDetail'], 2); ?></td>
                        <td class="text-end text-right"><?= number_format($UnitPriceDetail, 2); ?></td>
                        <?php foreach ($opnameHdList as $opnameHd):
                            $status = strtolower($opname['StatusOpnameUpahHd']); // biar konsisten

                            $hdId = $opnameHd['IdOpnameUpahHd'];
                            $volOpname = $opnameMap[$hdId][$IdSpkUpahDtDetail] ?? 0;
                            $OpnameSubtotal = $volOpname * $UnitPriceDetail;

                            // Accumulate totals
                            if (!isset($grandTotalSub[$hdId])) {
                                $grandTotalSub[$hdId] = 0;
                                $grandTotalVol[$hdId] = 0;
                            }
                            $grandTotalSub[$hdId] += $OpnameSubtotal;
                            $grandTotalVol[$hdId] += $volOpname;

                            echo "
                                        <td class='text-end text-right'>" . (($volOpname != 0) ? number_format($volOpname, 2) : ' - ') . "</td>
                                        <td class='text-end text-right'>" . (($OpnameSubtotal != 0) ? number_format($OpnameSubtotal, 2) : ' - ') . "</td>
                                    ";
                        ?>

                        <?php endforeach; ?>
                    </tr>
                <?php
                    $NoUrut++;
                endwhile;
                ?>
                <tr class="text-warning font-weight-bold">
                    <td class=" text-warning">Total</td>
                    <td class=""></td>
                    <td class=""></td>
                    <td class=""></td>
                    <td class=""></td>
                    <td class=""></td>
                    <?php foreach ($opnameHdList as $opnameHd):
                        $hdId = $opnameHd['IdOpnameUpahHd'];
                        $totalVol = $grandTotalVol[$hdId] ?? 0;
                        $totalSub = $grandTotalSub[$hdId] ?? 0;
                    ?>
                        <td class="text-end">-</td>
                        <td class="text-end text-right"><?= ($totalSub != 0) ? number_format($totalSub, 2) : '-'; ?></td>
                    <?php endforeach; ?>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        $('#example').DataTable({
            scrollX: true,
            scrollY: '60vh',
            scrollCollapse: true,
            paging: false,
            autoWidth: false,
            ordering: false,
            fixedColumns: {
                left: 6,
                //right: 1
            },
            columnDefs: [{
                    targets: [0, 1, 2, 3],
                    className: 'text-start'
                }, // kolom teks biasa
                {
                    targets: '_all',
                    className: 'text-end'
                } // default: angka rata kanan
            ],
            dom: 'Bfrtip',
            buttons: [{
                extend: 'excelHtml5',
                text: 'Export Excel',
                title: 'Opname Data',
                exportOptions: {
                    // export semua kolom
                    columns: ':visible'
                },
                customize: function(xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];

                    // Loop header row kedua (yang Volume/Subtotal)
                    $('row c[r^="A"]', sheet).each(function() {
                        // biar rapih alignment ke kiri
                        $(this).attr('s', '51');
                    });

                    // 🔥 Ganti header "Volume" & "Subtotal" biar ada kode OpnameHd
                    $('#example thead tr:eq(0) th').each(function(i) {
                        var opnameId = $(this).data('opname-id');
                        if (opnameId) {
                            // cari posisi kolom di excel (mulai dari index)
                            var col1 = String.fromCharCode(65 + i);
                            var col2 = String.fromCharCode(65 + i + 1);

                            // update value di sheet XML
                            $('row:first c[r="' + col1 + '1"] t', sheet).text(opnameId + ' - Volume');
                            $('row:first c[r="' + col2 + '1"] t', sheet).text(opnameId + ' - Subtotal');
                        }
                    });
                }
            }]


        });
    </script>
</body>

</html>