<!-- LOAN -->
<div class='row'>
    <div class='col'>
        <blockquote class='quote-info'>
            <Div class="row">
                <div class="col header-line-info">
                    <span class="h6 text-info text-bold">LOAN</span>
                </div>
            </Div>
            <div class='row mb-1'>
                <div class='col'>
                    Total kasbon seluruh spk mandoran gabungan atas nama <?php echo $NmMandor . "(Code : " . $IdMandor . ")"; ?>
                </div>
            </div>

            <div class='row mb-1'>
                <div class='col'>
                    <?php
                    //Mengambil semua CN yang terhubnung dengan mandor yang sama -->
                    $NoUrutCn = 1;
                    $q214 = mysqli_query($koneksi, "SELECT
                                                    tr_upah_cn_dt.TotalUpahCnDt AS TotalUpahCnDt_Cn,
                                                    tr_upah_cn_dt.IdSpkUpahHd AS IdSpkUpahHd_Cn,
                                                    tr_project.NmProject AS NmProject_Cn
                                                FROM
                                                    tr_upah_cn_dt
                                                    JOIN tr_spk_upah_hd ON tr_upah_cn_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd
                                                    JOIN tr_project ON tr_spk_upah_hd.IdProject = tr_project.IdProject
                                                WHERE
                                                    tr_spk_upah_hd.IdMandor = '$IdMandor'
                                                ");
                    $AdaKabon = mysqli_num_rows($q214);
                    if ($AdaKabon > 0) {
                    ?>
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>SPK</th>
                                    <th>Project</th>
                                    <th class="text-right">Jumlah Hutang</th>
                                    <th class="text-right">Sudah Dibayar</th>
                                    <th class="text-right">Sisa Hutang</th>
                                    <th class="text-right">Bayar Sekarang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($AdaKabon > 0) {
                                    while ($data_q214 = mysqli_fetch_assoc($q214)) {
                                        $TotalUpahCnDt_Cn = $data_q214['TotalUpahCnDt_Cn'];
                                        $IdSpkUpahHd_Cn = $data_q214['IdSpkUpahHd_Cn'];
                                        $NmProject_Cn  = $data_q214['NmProject_Cn'];

                                        //ambil yang sudah bvayar
                                        $q215 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_upah_cn_pay.JumlahBayar) AS JumlahSudahBayar_Cn
                                                                    FROM
                                                                        tr_upah_cn_pay
                                                                    WHERE
                                                                        tr_upah_cn_pay.IdSpkUpahHd = '$IdSpkUpahHd_Cn' AND
                                                                        tr_upah_cn_pay.NoTransaksi != '$IdOpnameUpahHd_Open'
                                                                ");
                                        $data_q215 = mysqli_fetch_assoc($q215);
                                        $JumlahSudahBayar_Cn = isset($data_q215['JumlahSudahBayar_Cn']) ? $data_q215['JumlahSudahBayar_Cn'] : 0;

                                        if ($IdSpkUpahHd_Cn == $IdSpkUpahHd) {
                                            $Tanda_Cn = '<i class="fa-solid fa-circle-info text-success fa-beat" title="Ini adalah SPK yang sedang anda kerjakan saat ini"></i>';
                                        } else {
                                            $Tanda_Cn = false;
                                        }

                                        $SisaKasbon_Cn =  $TotalUpahCnDt_Cn -  $JumlahSudahBayar_Cn;

                                        //sudah ada data CN yang di save
                                        $q216 = mysqli_query($koneksi, "SELECT
                                                                        JumlahBayar AS JumlahBayarSave
                                                                    FROM
                                                                        tr_upah_cn_pay
                                                                    WHERE
                                                                        NoTransaksi = '$IdOpnameUpahHd_Open' AND
                                                                        IdSpkUpahHd = '$IdSpkUpahHd_Cn' 
                                                                ");
                                        $data_q216 = mysqli_fetch_assoc($q216);
                                        $JumlahBayarSave = (float)($data_q216 && isset($data_q216['JumlahBayarSave'])) ? $data_q216['JumlahBayarSave'] : 0;


                                ?>
                                        <tr>
                                            <td><?php echo $NoUrutCn; ?></td>
                                            <td>
                                                <?php echo $IdSpkUpahHd_Cn . ' ' . $Tanda_Cn; ?>
                                            </td>
                                            <td><?php echo $NmProject_Cn; ?></td>
                                            <td class="text-right"><?php echo number_format($TotalUpahCnDt_Cn, 2); ?></td>
                                            <td class="text-right"><?php echo number_format($JumlahSudahBayar_Cn, 2); ?></td>
                                            <td class="text-right">
                                                <?php echo number_format($SisaKasbon_Cn, 2); ?>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($JumlahBayarSave, 2); ?>
                                            </td>
                                        </tr>
                                <?php
                                        $NoUrutCn++;
                                    }
                                }

                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="6" class="text-left">Total Bayar Sekarang</th>
                                    <th class="text-right">
                                        <?php echo number_format($TotalPotongCn_Open, 2); ?>
                                    </th>
                                </tr>
                            </tfoot>

                        </table>
                    <?php
                    } else {
                        echo 'No data found';
                    }
                    ?>
                </div>
            </div>
        </blockquote>
    </div>
</div>

<!-- SPK INFO -->
<div class='row'>
    <div class='col'>
        <blockquote class='quote-info'>
            <div class="row">
                <div class="col header-line-info">
                    <span class="h6 text-info text-bold">SPK INFORMATION</span>
                </div>
            </div>

            <div class='row mb-1'>
                <div class='col-3'>Opname No</div>
                <div class='col-1'>:</div>
                <div class='col'><?php echo $IdOpnameUpahHd_Open; ?></div>
            </div>


            <div class='row mb-1'>
                <div class='col-3'>Opname Date</div>
                <div class='col-1'>:</div>
                <div class='col'>
                    <?php echo DateToIndo($TglDoc_Open); ?>
                </div>
            </div>

            <div class='row mb-1'>
                <div class='col-3'>Progress Periode</div>
                <div class='col-1'>:</div>
                <div class='col'>
                    <?php echo DateToIndo($TglMulai_Open); ?> - <?php echo DateToIndo($TglSelesai_Open); ?>
                </div>

            </div>

            <div class='row mb-1'>
                <div class='col-3'>Jumlah Tukang</div>
                <div class='col-1'>:</div>
                <div class='col'><?php echo $JumlahTukang_Open; ?></div>
            </div>

            <div class='row form-group'>
                <div class='col-3'>Description</div>
                <div class='col-1'>:</div>
                <div class='col'><?php echo $CatatanHd_Open; ?></div>
            </div>
        </blockquote>
    </div>
</div>

<!-- SPK DETAIL -->
<div class="row">
    <div class="col">
        <blockquote class='quote-info'>
            <Div class="row form-group">
                <div class="col">
                    <span class="h6 text-info text-bold">OPNAME DETAIL</span>
                </div>
            </Div>
            <div class="row">
                <div class="col">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover text-nowrap table-bordered" style="width: 100%;" id="TableIdDetailHasil">
                            <thead>
                                <tr class="bg-black">
                                    <th rowspan="2">No</th>
                                    <th rowspan="2">Group</th>
                                    <th rowspan="2">Detail</th>
                                    <th rowspan="2">Desc</th>
                                    <th colspan="3" class="text-center">SPK</th>
                                    <th colspan="3" class="text-center">Sampai Periode Lalu</th>
                                    <th colspan="3" class="text-center">Opname Saat Ini</th>
                                    <th colspan="3" class="text-center">Sampai Saat Ini</th>
                                </tr>
                                <tr class="bg-black">
                                    <th class="text-right">Vol</th>
                                    <th class="text-right">Unit Price</th>
                                    <th class="text-right">Amount</th>

                                    <th class="text-right">Vol</th>
                                    <th class="text-right">Persen</th>
                                    <th class="text-right">Amount</th>

                                    <th class="text-right">Vol</th>
                                    <th class="text-right">Persen</th>
                                    <th class="text-right">Amount</th>

                                    <th class="text-right">Vol</th>
                                    <th class="text-right">Persen</th>
                                    <th class="text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoUrut = 1;

                                $Gt_Before = 0;
                                $Gt_Last = 0;
                                /*
                                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_opname_upah_dt.IdSpkUpahDt,
                                                    tr_spk_upah_dt.NmPekerjaan,
                                                    tr_spk_upah_group_dt.NmGroup,
                                                    tr_spk_upah_dt.UraianPekerjaan,
                                                    tr_spk_upah_dt.Volume AS Vol_Spk,
                                                    tr_spk_upah_dt.HargaSatuan AS Harga_Spk,
                                                    tr_spk_upah_dt.Subtotal AS Subtotal_Spk,
                                                    tr_opname_upah_hd.TotalOpname AS TotalOpname_Now,
                                                    tr_spk_upah_hd.TotalSpk AS Gt_Spk,
                                                    tr_spk_upah_hd.DppSpk 
                                                FROM
                                                    tr_opname_upah_hd
                                                    JOIN tr_opname_upah_dt ON tr_opname_upah_hd.IdOpnameUpahHd = tr_opname_upah_dt.IdOpnameUpahHd
                                                    JOIN tr_spk_upah_dt ON tr_opname_upah_dt.IdSpkUpahDt = tr_spk_upah_dt.IdSpkUpahDt AND tr_opname_upah_hd.IdSpkUpahHd = tr_spk_upah_dt.IdSpkUpahHd AND tr_spk_upah_dt.StatusSpkUpahDt = 'b'
                                                    JOIN tr_spk_upah_group_dt ON tr_spk_upah_dt.KdPekerjaan = tr_spk_upah_group_dt.KdPekerjaan
                                                    JOIN tr_spk_upah_hd ON tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd
                                                WHERE
                                                    tr_opname_upah_hd.IdOpnameUpahHd  = '$IdOpnameUpahHd_Open' AND
                                                    tr_opname_upah_hd.IdSpkUpahHd = '$IdSpkUpahHd' 
                                            ");
                                */
                                 $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_opname_upah_dt.IdSpkUpahDt,
                                                                tr_spk_upah_dt.NmPekerjaan,
                                                                tr_spk_upah_group_dt.NmGroup,
                                                                tr_spk_upah_dt.UraianPekerjaan,
                                                                tr_spk_upah_dt.Volume AS Vol_Spk,
                                                                tr_spk_upah_dt.HargaSatuan AS Harga_Spk,
                                                                tr_spk_upah_dt.Subtotal AS Subtotal_Spk,
                                                                tr_opname_upah_hd.TotalOpname AS TotalOpname_Now,
                                                                tr_spk_upah_hd.TotalSpk AS Gt_Spk,
                                                                tr_spk_upah_hd.DppSpk,
                                                                tr_spk_upah_dt.StatusSpkUpahDt
                                                            FROM
                                                                tr_opname_upah_hd
                                                                JOIN tr_opname_upah_dt ON tr_opname_upah_hd.IdOpnameUpahHd = tr_opname_upah_dt.IdOpnameUpahHd
                                                                JOIN tr_spk_upah_dt ON tr_opname_upah_dt.IdSpkUpahDt = tr_spk_upah_dt.IdSpkUpahDt 
                                                                	AND tr_opname_upah_hd.IdSpkUpahHd = tr_spk_upah_dt.IdSpkUpahHd 													
                                                                	AND tr_spk_upah_dt.StatusSpkUpahDt = 'b'
                                                                JOIN tr_spk_upah_group_dt ON tr_spk_upah_dt.KdPekerjaan = tr_spk_upah_group_dt.KdPekerjaan 
                                                                	AND tr_opname_upah_hd.IdSpkUpahHd = tr_spk_upah_group_dt.IdSpkUpahHd
                                                                JOIN tr_spk_upah_hd ON tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd
                                                            WHERE
                                                                tr_opname_upah_hd.IdOpnameUpahHd  = '$IdOpnameUpahHd_Open' AND
                                                                tr_opname_upah_hd.IdSpkUpahHd = '$IdSpkUpahHd' 
                                                            ");
                                                     
                                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                    $IdSpkUpahDt = $data_q1['IdSpkUpahDt'];
                                    $NmPekerjaan = $data_q1['NmPekerjaan'];

                                    $NmGroup = $data_q1['NmGroup'];
                                    $UraianPekerjaan = $data_q1['UraianPekerjaan'];

                                    $TotalOpname_Now = $data_q1['TotalOpname_Now'];
                                    $Gt_Spk = $data_q1['Gt_Spk'];
                                    $DppSpk  = $data_q1['DppSpk'];

                                    //spk
                                    $Vol_Spk  = $data_q1['Vol_Spk'];
                                    $Harga_Spk  = $data_q1['Harga_Spk'];
                                    $Amount_Spk  = $data_q1['Subtotal_Spk'];

                                    //sampai periode lalu
                                    $q212 = mysqli_query($koneksi, "SELECT
                                                                SUM(tr_opname_upah_dt.OpnameVolume) AS Vol_TotalLalu
                                                            from
                                                                tr_opname_upah_dt
                                                            where
                                                                tr_opname_upah_dt.IdSpkUpahDt = '$IdSpkUpahDt' AND
                                                                tr_opname_upah_dt.IdOpnameUpahHd != '$IdOpnameUpahHd_Open'
                                                        ");
                                    $data_q212 = mysqli_fetch_assoc($q212);
                                    $Vol_TotalLalu = (float)$data_q212['Vol_TotalLalu'];
                                    $Persen_TotalLalu =  ($Vol_TotalLalu / $Vol_Spk) * 100;
                                    $AmountTotalLalu = $Vol_TotalLalu * $Harga_Spk;

                                    $Gt_Before = $Gt_Before + $AmountTotalLalu;

                                    //opname NOW
                                    $q213 = mysqli_query($koneksi, "SELECT
                                                                OpnameVolume AS VolOpSave
                                                            FROM
                                                                tr_opname_upah_dt
                                                            WHERE
                                                                IdOpnameUpahHd = '$IdOpnameUpahHd_Open' AND
                                                                IdSpkUpahDt = '$IdSpkUpahDt' 
                                                        ");
                                    $data_q213 = mysqli_fetch_assoc($q213);
                                    $VolOpSave = (float)($data_q213 && isset($data_q213['VolOpSave'])) ? $data_q213['VolOpSave'] : 0;
                                    $Persen_OpSave =  ($VolOpSave / $Vol_Spk) * 100;
                                    $AmountOpSave = $VolOpSave * $Harga_Spk;

                                    //sampai dengan saat ini
                                    $VolSdSaatIni = $Vol_TotalLalu + $VolOpSave;
                                    $PersenSdSaatIni = $Persen_TotalLalu + $Persen_OpSave;
                                    $AmountSdSaatIni = $AmountTotalLalu + $AmountOpSave;
                                    $Gt_Last = $Gt_Last + $AmountSdSaatIni;


                                    echo "
                                        <tr>
                                            <td>$NoUrut</td>
                                            <td>$NmGroup</td>
                                            <td>$NmPekerjaan</td>
                                            <td>$UraianPekerjaan</td>

                                            <td class='text-right'>" . number_format($Vol_Spk, 2) . "</td>
                                            <td class='text-right'>" . number_format($Harga_Spk, 2) . "</td>
                                            <td class='text-right'>" . number_format($Amount_Spk, 2) . "</td>

                                            <td class='text-right'>" . number_format($Vol_TotalLalu, 2) . "</td>
                                            <td class='text-right'>" . number_format($Persen_TotalLalu, 2) . "</td>
                                            <td class='text-right'>" . number_format($AmountTotalLalu, 2) . "</td>

                                            <td class='text-right'>" . number_format($VolOpSave, 2) . "</td>
                                            <td class='text-right'>" . number_format($Persen_OpSave, 2) . "</td>
                                            <td class='text-right'>" . number_format($AmountOpSave, 2) . "</td>

                                            <td class='text-right'>" . number_format($VolSdSaatIni, 2) . "</td>
                                            <td class='text-right'>" . number_format($PersenSdSaatIni, 2) . "</td>
                                            <td class='text-right'>" . number_format($AmountSdSaatIni, 2) . "</td>
                                        </tr>
                                    ";
                                    $NoUrut++;
                                }

                                $Gt_persen_Now = ($TotalOpname_Now / $DppSpk) * 100;
                                $Gt_persen_Before = ($Gt_Before / $DppSpk) * 100;
                                $Gt_persen_Last = ($Gt_Last / $DppSpk) * 100;
                                ?>
                            </tbody>

                            <tfoot>
                                <tr class="bg-black">
                                    <th>TOTAL</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>

                                    <th class="text-right"><?php echo number_format($DppSpk, 2); ?></th>

                                    <th></th>
                                    <th class="text-right"><?php echo number_format($Gt_persen_Before, 2); ?></th>
                                    <th class="text-right"><?php echo number_format($Gt_Before, 2); ?></th>

                                    <th></th>
                                    <th class="text-right"><?php echo number_format($Gt_persen_Now, 2); ?></th>
                                    <th class="text-right"><?php echo number_format($TotalOpname_Now, 2); ?></th>

                                    <th></th>
                                    <th class="text-right"><?php echo number_format($Gt_persen_Last, 2); ?></th>
                                    <th class="text-right"><?php echo number_format($Gt_Last, 2); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </blockquote>
    </div>
</div>


<script>
    $(function() {
        var table = $('#TableIdDetailHasil').DataTable({
            paging: false,
            searching: true,
            ordering: true,
            info: false,
            autoWidth: true,
            responsive: false,
            fixedHeader: true, // ini akan membuat <thead> sticky otomatis
            //scrollY: '500px', // tinggi scroll
            scrollX: true, // wajib kalau pakai FixedColumns
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'excelHtml5',
                    text: 'Excel',
                    exportOptions: {
                        columns: ':visible',
                        footer: true
                    },
                    customize: function(xlsx) {
                        var sheet = xlsx.xl.worksheets['sheet1.xml'];

                        // geser baris ke bawah
                        $('row', sheet).each(function() {
                            var r = parseInt($(this).attr('r'), 10);
                            if (r >= 2) {
                                $(this).attr('r', r + 1);
                                $('c', this).each(function() {
                                    var ref = $(this).attr('r');
                                    var col = ref.replace(/\d+/g, '');
                                    var row = parseInt(ref.match(/\d+/)[0], 10);
                                    if (row >= 2) {
                                        $(this).attr('r', col + (row + 1));
                                    }
                                });
                            }
                        });

                        // header grup
                        var groupRow =
                            '<row r="2">' +
                            '<c r="A2" t="inlineStr"><is><t></t></is></c>' +
                            '<c r="B2" t="inlineStr"><is><t></t></is></c>' +
                            '<c r="C2" t="inlineStr"><is><t></t></is></c>' +
                            '<c r="D2" t="inlineStr"><is><t></t></is></c>' +
                            '<c r="E2" t="inlineStr"><is><t>SPK</t></is></c>' +
                            '<c r="H2" t="inlineStr"><is><t>Sampai Periode Lalu</t></is></c>' +
                            '<c r="K2" t="inlineStr"><is><t>Opname Saat Ini</t></is></c>' +
                            '<c r="N2" t="inlineStr"><is><t>Sampai Saat Ini</t></is></c>' +
                            '</row>';
                        $('row[r="1"]', sheet).after(groupRow);

                        // merge cell
                        var mergeCells = $('mergeCells', sheet);
                        if (mergeCells.length === 0) {
                            var worksheet = sheet.getElementsByTagName('worksheet')[0];
                            mergeCells = $('<mergeCells count="0"/>');
                            $(worksheet).append(mergeCells);
                        }
                        mergeCells.append('<mergeCell ref="E2:G2"/>');
                        mergeCells.append('<mergeCell ref="H2:J2"/>');
                        mergeCells.append('<mergeCell ref="K2:M2"/>');
                        mergeCells.append('<mergeCell ref="N2:P2"/>');
                        mergeCells.attr('count', mergeCells.find('mergeCell').length);

                        // footer
                        var lastRow = $('row', sheet).last().attr('r');
                        var newRow = parseInt(lastRow) + 1;
                        var footerCells = [];
                        $("#TableIdDetailHasil tfoot th").each(function(i) {
                            footerCells.push($(this).text().trim());
                        });
                        var footerRow = '<row r="' + newRow + '">';
                        footerCells.forEach(function(cell, i) {
                            var colLetter = String.fromCharCode(65 + i);
                            footerRow += '<c r="' + colLetter + newRow + '" t="inlineStr"><is><t>' + cell + '</t></is></c>';
                        });
                        footerRow += '</row>';
                        $('sheetData', sheet).append(footerRow);
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: ':visible',
                        footer: true
                    },
                    customize: function(doc) {
                        doc.defaultStyle.fontSize = 8;
                        doc.styles.tableHeader.fontSize = 9;
                        doc.pageMargins = [20, 20, 20, 20];

                        // ambil table body yang otomatis digenerate datatables
                        var tableBody = doc.content[1].table.body;

                        // bikin header baris pertama (header grup)
                        var groupHeader = [{
                                text: 'No',
                                rowSpan: 2,
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: 'Group',
                                rowSpan: 2,
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: 'Detail',
                                rowSpan: 2,
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: 'Desc',
                                rowSpan: 2,
                                style: 'tableHeader',
                                alignment: 'center'
                            },

                            {
                                text: 'SPK',
                                colSpan: 3,
                                style: 'tableHeader',
                                alignment: 'center'
                            }, {}, {},
                            {
                                text: 'Sampai Periode Lalu',
                                colSpan: 3,
                                style: 'tableHeader',
                                alignment: 'center'
                            }, {}, {},
                            {
                                text: 'Opname Saat Ini',
                                colSpan: 3,
                                style: 'tableHeader',
                                alignment: 'center'
                            }, {}, {},
                            {
                                text: 'Sampai Saat Ini',
                                colSpan: 3,
                                style: 'tableHeader',
                                alignment: 'center'
                            }, {}, {}
                        ];

                        // bikin header baris kedua (sub-header detail)
                        var detailHeader = [
                            '', '', '', '',
                            {
                                text: 'Vol',
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: 'Unit Price',
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: 'Amount',
                                style: 'tableHeader',
                                alignment: 'center'
                            },

                            {
                                text: 'Vol',
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: '%',
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: 'Amount',
                                style: 'tableHeader',
                                alignment: 'center'
                            },

                            {
                                text: 'Vol',
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: '%',
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: 'Amount',
                                style: 'tableHeader',
                                alignment: 'center'
                            },

                            {
                                text: 'Vol',
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: '%',
                                style: 'tableHeader',
                                alignment: 'center'
                            },
                            {
                                text: 'Amount',
                                style: 'tableHeader',
                                alignment: 'center'
                            }
                        ];

                        // hapus header default bawaan datatables
                        tableBody.shift();

                        // tambahkan header baru (2 baris)
                        tableBody.unshift(detailHeader);
                        tableBody.unshift(groupHeader);

                        // kasih tahu pdfmake kalau ada 2 baris header
                        doc.content[1].table.headerRows = 2;

                        // -------------------------
                        // ⬇️ Tambah footer manual
                        // -------------------------
                        var footerCells = [];
                        $("#TableIdDetailHasil tfoot th").each(function() {
                            footerCells.push({
                                text: $(this).text().trim(),
                                style: 'tableHeader',
                                alignment: 'center'
                            });
                        });

                        if (footerCells.length > 0) {
                            tableBody.push(footerCells); // tambahkan ke akhir body tabel
                        }
                    }
                },
                {
                    extend: 'print',
                    text: 'Print',
                    exportOptions: {
                        columns: ':visible',
                        footer: true, // ⬅️ WAJIB supaya footer ikut
                        format: {
                            header: function(data, columnIdx) {
                                let headers = [
                                    "No", "Group", "Detail", "Desc",
                                    "SPK Vol", "SPK Unit Price", "SPK Amount",
                                    "Sampai Periode Lalu Vol", "Sampai Periode Lalu %", "Sampai Periode Lalu Amount",
                                    "Opname Saat Ini Vol", "Opname Saat Ini %", "Opname Saat Ini Amount",
                                    "Sampai Saat Ini Vol", "Sampai Saat Ini %", "Sampai Saat Ini Amount"
                                ];
                                return headers[columnIdx];
                            }
                        }
                    },
                    customize: function(win) {
                        // set landscape dan styling
                        var css = '@page { size: landscape; } body { font-size:10pt; }';
                        var head = win.document.head || win.document.getElementsByTagName('head')[0];
                        var style = win.document.createElement('style');
                        style.type = 'text/css';
                        style.media = 'print';
                        style.appendChild(win.document.createTextNode(css));
                        head.appendChild(style);

                        // clone footer asli ke print view
                        var footer = $('#TableIdDetailHasil tfoot').clone();
                        $(win.document.body).find('table').append(footer);
                    }
                }
            ],
            fixedColumns: {
                leftColumns: 7 // <- freeze 7 kolom pertama
            }
        });

        table.buttons().container().appendTo('#TableIdDetailHasil_wrapper .col-md-6:eq(0)');
    });
</script>


<style>
    /* Hapus sticky manual */
    thead tr:first-child th,
    thead tr:nth-child(2) th {
        position: unset;
        top: unset;
        z-index: unset;
        background: unset;
    }

    .dataTables_scrollBody {
        max-height: 500px;
        /* maksimal 500px */
        overflow-y: auto;
        /* scroll muncul jika lebih tinggi */
    }
</style>