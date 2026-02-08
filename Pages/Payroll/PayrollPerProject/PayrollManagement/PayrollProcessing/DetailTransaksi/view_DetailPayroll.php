<!-- ABMIL DATA HEADER -->
<?php

$q03 = mysqli_query($koneksi, "SELECT
                                    tr_payroll_hd.Periode AS Periode_Hd,
                                    tr_payroll_hd.KetHd AS Ket_Hd,
                                    tr_payroll_hd.StatusHd AS StatusHd_Hd,
                                    tr_payroll_hd.FileAsli AS FileAsli_Hd,
                                    ms_payrollocal_setting.BatasDatang AS BatasDatang_Hd,
                                    ms_payrollocal_setting.BatasPulang AS BatasPulang_Hd,
                                    ms_payrollocal_setting.Pph21 AS Pph21_Hd,
                                    ms_payrollocal_setting.TglCutoff AS TglCutoff_Hd,
                                    ms_payrollocal_setting.PersenDailyPaid AS PersenDailyPaid_Hd,
                                    tr_payroll_hd.FullDay AS FullDay_Hd,
                                    ms_payrollocal_setting.UmpAmount,
                                    ms_payrollocal_setting.WajibLembur_1 AS WajibLembur_1_Hd,
                                    ms_payrollocal_setting.MinJamMasuk_1 AS MinJamMasuk_1_Hd,
                                    ms_payrollocal_setting.PengaliLembur_1 AS PengaliLembur_1_Hd,
                                    ms_payrollocal_setting.MaxJamLembur_1 AS MaxJamLembur_1_Hd
                                FROM
                                    tr_payroll_hd
                                    JOIN ms_payrollocal_setting ON tr_payroll_hd.IdProject = ms_payrollocal_setting.IdProject
                                WHERE
                                    tr_payroll_hd.IdPayroll = '$LastIdPay' AND
                                    ms_payrollocal_setting.StatusLocalSetting = 'Y'
                            ");

$data_q03 = mysqli_fetch_assoc($q03);
$Periode_Hd = $data_q03['Periode_Hd'];
$Ket_Hd = $data_q03['Ket_Hd'];

$FileAsli_Hd = $data_q03['FileAsli_Hd'];

$BatasDatang_Hd = $data_q03['BatasDatang_Hd'];
$BatasPulang_Hd = $data_q03['BatasPulang_Hd'];
$Pph21_Hd = $data_q03['Pph21_Hd'];
$TglCutoff_Hd = $data_q03['TglCutoff_Hd'];

$PersenDailyPaid_Hd = $data_q03['PersenDailyPaid_Hd'];
$FullDay_Hd = $data_q03['FullDay_Hd'];

$UmpAmount = $data_q03['UmpAmount'];

//wajib lembur tipe 1
$WajibLembur_1_Hd = $data_q03['WajibLembur_1_Hd'];
$MinJamMasuk_1_Hd = $data_q03['MinJamMasuk_1_Hd'];
$PengaliLembur_1_Hd = $data_q03['PengaliLembur_1_Hd'];
$MaxJamLembur_1_Hd = $data_q03['MaxJamLembur_1_Hd'];

$StatusHd_Hd = $data_q03['StatusHd_Hd'];
if ($StatusHd_Hd == 'a') {
    $StatusHdKata = '<i class="fa-solid fa-lock-open text-info"></i> Open';
} else if ($StatusHd_Hd == 'a') {
    $StatusHdKata = '<i class="fa-solid fa-lock text-warning"></i> Submitted';
} else if ($StatusHd_Hd == 'c') {
    $StatusHdKata = '<i class="fa-solid fa-lock text-warning"></i> Posted';
} else if ($StatusHd_Hd == 'd') {
    $StatusHdKata = '<i class="fa-solid fa-lock text-success"></i> Approved';
}

//periode
list($tahun, $bulan, $tgl_dummy) = explode('-', $Periode_Hd);

$periode = hitungPeriodeGaji($tahun, $bulan, $TglCutoff_Hd);
$tglAwal = $periode['awal'];
$tglAkhir = $periode['akhir'];

//=====> PPH 21
if ($Pph21_Hd == 'T') {
    $Pph21Kata = 'Ditanggung';
} else {
    $Pph21Kata = 'Dipotong';
}

//======> denda
$data_denda = [];
$q07 = mysqli_query($koneksi, "SELECT
                                    ms_payrolldenda.Menit AS MenitDenda_Dba,
                                    ms_payrolldenda.NilaiDenda AS NilaiDenda_Dba
                                FROM
                                    ms_payrolldenda
                                WHERE
                                    ms_payrolldenda.IdProject = '$IdProjectDefault' AND
                                    ms_payrolldenda.StatusPayrollDenda = 'Y'
                                ");
while ($data_q07 = mysqli_fetch_assoc($q07)) {
    $data_denda[] = [
        'NilaiDenda_Dba' => $data_q07['NilaiDenda_Dba'],
        'MenitDenda_Dba' => $data_q07['MenitDenda_Dba']
    ];
}

// Urutkan data denda berdasarkan menit secara ascending
usort($data_denda, function ($a, $b) {
    return $a['MenitDenda_Dba'] <=> $b['MenitDenda_Dba'];
});

//mengambil special date
$specialDays = array();
$q10 = mysqli_query($koneksi, "SELECT
                                    SpecialDay
                                FROM
                                    tr_payroll_specday
                                WHERE
                                    IdProject = '$IdProjectDefault' AND
                                    Periode = '$Periode_Hd'
                                ");
while ($row = mysqli_fetch_assoc($q10)) {
    $specialDays[] = $row['SpecialDay'];
}



//hitung persen absen
function hitungPersenKehadiran($koneksi, $IdFinger_Mesin, $LastIdPay, $tglAwal, $tglAkhir, $FullDay_Hd)
{
    $JumlahAdaAbsen = 0;

    $q01 = mysqli_query($koneksi, "
                            SELECT ClockIn, ClockOut 
                            FROM tr_payroll_dt
                            WHERE IdPayroll = '$LastIdPay'
                            AND IdFinger = '$IdFinger_Mesin'
                            AND ScanDate BETWEEN '$tglAwal' AND '$tglAkhir'
                        ");

    while ($data = mysqli_fetch_assoc($q01)) {
        if (!empty($data['ClockIn']) && !empty($data['ClockOut'])) {
            $JumlahAdaAbsen++;
        }
    }

    if ($FullDay_Hd > 0) {
        return round(($JumlahAdaAbsen / $FullDay_Hd) * 100, 2);
    } else {
        return 0;
    }
}



?>


<!-- BUTTON -->
<div class="row form-group">
    <!-- HEADER -->
    <div class="col-sm">
        <div class="row">
            <div class="col-sm">
                <a onclick="location.href='media?page=a400&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=4'); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back</a>
            </div>

            <?php
            if (!$FileAsli_Hd && $StatusHd_Hd == 'a') {
                echo "
                    <div class='col-sm'>
                        <input type='submit' value='Delete All' onclick='return confirm(`Are you sure you want to delete all data?`)' class='btn btn-danger btn-xs col-sm' name='BttnSave_DelAll'>
                    </div>
                    <div class='col-sm'>
                        <a data-toggle='modal' data-target='#Form_AddImport' onclick='AddImport()' class='btn btn-outline-success btn-xs col-sm' title='Import'><i class='fa-solid fa-fingerprint'></i> Import Finger</a>
                    </div>
                    <div class='col-sm'>
                        <a data-toggle='modal' data-target='#Form_AddQr' onclick='AddQr()' class='btn btn-outline-success btn-xs col-sm' title='Import'><i class='fa-solid fa-qrcode'></i> Import QR</a>
                    </div>
                ";
            }
            if ($FileAsli_Hd && $StatusHd_Hd == 'a') {
                echo "
                    <div class='col-sm'>
                        <input type='submit' value='Delete All' onclick='return confirm(`Are you sure you want to delete all data?`)' class='btn btn-danger btn-xs col-sm' name='BttnSave_DelAll'>
                    </div>
                    <div class='col-sm'>
                        <a data-toggle='modal' data-target='#Form_DelImport' onclick='DelImport()' class='btn btn-outline-danger btn-xs col-sm' title='Delete'>Delete Import</a>
                    </div>
                    <div class='col-sm'>
                        <input type='submit' value='Sumbit Data' onclick='return confirm(`Are you sure you want to process this data?`)' class='btn btn-primary btn-xs col-sm' name='BttnSave_Proses'>
                    </div>
                ";
            }

            if ($StatusHd_Hd == 'b') {
                echo "
                    <div class='col-sm'>
                        <input type='submit' value='Result Reset' onclick='return confirm(`Are you sure  want to delete result data?`)' class='btn btn-danger btn-xs col-sm' name='BttnSave_ResetResult'>
                    </div>
                    <div class='col-sm'>
                        <input type='submit' value='Posting' onclick='return confirm(`Are you sure want to posting this transaction?`)' class='btn bg-fuchsia btn-xs col-sm' name='BttnPost_ResetResult'>
                    </div>
                ";
            }

            if ($StatusHd_Hd == 'c') {
                echo "
                    <div class='col-sm'>
                        <input type='submit' value='Unpost' onclick='return confirm(`Are you sure  want to unpost this transaction ?`)' class='btn btn-outline-danger btn-xs col-sm' name='BttnSave_Unpost'>
                    </div>
                    <div class='col-sm'>
                        <input type='submit' value='Approve' onclick='return confirm(`Are you sure  want to approve this transaction ?`)' class='btn btn-success btn-xs col-sm' name='BttnSave_Approve'>
                    </div>
                ";
            }
            ?>
        </div>
    </div>

    <!-- SPECIAL DATE -->
    <div class="col-sm text-right">
        <?php
        //special date
        if ($StatusHd_Hd == 'a') {
            echo "<a data-toggle='modal' data-target='#Form_AddSpeDate' onclick='AddSpeDate()' class='btn btn-info btn-xs col-sm-3'>Add Holiday</a>";
        }
        ?>
    </div>

    <div class="col-sm text-right">
        <?php
        if ($StatusHd_Hd == 'a') {
            //cek kasbon pada rpt_emploan
            $q13 = mysqli_query($koneksi, "SELECT
                                                IdRptEmpLoan
                                            FROM
                                                rpt_emploan
                                            WHERE
                                                IdPayroll = '$LastIdPay'
                                        ");
            $AdaKasbon_q13 = mysqli_num_rows($q13);
            if ($AdaKasbon_q13 <= 0) {
                echo "
                        <a data-toggle='modal' data-target='#Form_AddLoan' onclick='AddLoan()' class='btn btn-info btn-xs col-sm-3'>Add Loan</a>
                    ";
            } else {
                echo "<a data-toggle='modal' data-target='#Form_DelAllLoan' onclick='DelAllLoan()' class='btn btn-danger btn-xs col-sm-3'>Del All Loan</a>";
                //echo "<a data-toggle='modal' data-target='#Form_AddLoan' onclick='AddLoan()' class='btn btn-info btn-xs col-sm-3'>Add Loan</a>";
            }
        }
        ?>
    </div>
</div>


<!-- HEADER INFORMATION -->
<div class="row ">

    <!-- HEADER -->
    <div class="col-sm">
        <div class="card card-outline card-success collapsed-card">
            <div class="card-header py-2 px-3">
                <h3 class="card-title text-sm"> Header Information</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-4  text-muted">Status</div>
                    <div class="col-sm-1 text-center">:</div>
                    <div class="col-sm">
                        <?php echo $StatusHdKata; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-4  text-muted">Draft Id</div>
                    <div class="col-sm-1 text-center">:</div>
                    <div class="col-sm">
                        <?php echo $LastIdPay; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-4 text-muted">
                        Periode
                    </div>
                    <div class="col-sm-1 text-center">:</div>
                    <div class="col-sm">
                        <?php echo formatBulanTahun($Periode_Hd); ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4 text-muted">
                        Periode date
                    </div>
                    <div class="col-sm-1 text-center">:</div>
                    <div class="col-sm">
                        <?php echo DateTigaDigit($tglAwal) . ' to ' . DateTigaDigit($tglAkhir); ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4 text-muted">
                        Bussiness Day
                    </div>
                    <div class="col-sm-1 text-center">:</div>
                    <div class="col-sm">
                        <?php echo $FullDay_Hd; ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4 text-muted">
                        Original File
                    </div>
                    <div class="col-sm-1 text-center">:</div>
                    <div class="col-sm">
                        <a href="Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/DownloadDataAsli.php?file=<?php echo urlencode($FileAsli_Hd); ?>"> <?php echo $FileAsli_Hd; ?></a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4 text-muted">
                        Cutoff date
                    </div>
                    <div class="col-sm-1 text-center">:</div>
                    <div class="col-sm">
                        <?php echo $TglCutoff_Hd; ?>
                        <input type="text" value="<?php echo $TglCutoff_Hd; ?>" required class="form-control form-control-sm" onfocus="this.blur();" hidden>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4 text-muted">
                        PPh 21
                    </div>
                    <div class="col-sm-1 text-center">:</div>
                    <div class="col-sm">
                        <?php echo $Pph21Kata; ?>
                        <input type="text" value="<?php echo $Pph21Kata; ?>" class="form-control form-control-sm" required onfocus="this.blur();" hidden>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4 text-muted">
                        Min attendance time
                    </div>
                    <div class="col-sm-1 text-center">:</div>
                    <div class="col-sm">
                        <?php echo $PersenDailyPaid_Hd . ' %'; ?>
                        <input type="text" value="<?php echo $PersenDailyPaid_Hd . ' %'; ?>" class="form-control form-control-sm" required onfocus="this.blur();" hidden>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4 text-muted">
                        Note
                    </div>
                    <div class="col-sm-1 text-center">:</div>
                    <div class="col-sm">
                        <?php echo $Ket_Hd; ?>
                        <textarea class="form-control form-control-sm" placeholder="Optional" spellcheck="false" hidden><?php echo $Ket_Hd; ?></textarea>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- SPECIAL DATE -->
    <div class="col-sm">
        <div class="card card-outline card-warning collapsed-card">
            <div class="card-header py-2 px-3">
                <h3 class="card-title text-sm"> Special Date List</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <?php
                $q09 = mysqli_query($koneksi, "SELECT
                                                    IdPaySpeDay,
                                                    SpecialDay,
                                                    KetPaySpeDay,
                                                    StatusPaySpeDay
                                                FROM
                                                    tr_payroll_specday
                                                WHERE
                                                    IdProject = '$IdProjectDefault' AND
                                                    SpecialDay >= '$tglAwal' AND
                                                    SpecialDay <= '$tglAkhir' 
                                                ");
                $ada_speDate = mysqli_num_rows($q09);

                if ($ada_speDate <= 0) {
                    echo '<i class="text-warning">No Special Date recorded.</i>';
                } else {
                ?>

                    <table class="table table-sm table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Desc</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $NoUrutSpeDay = 1;

                            while ($data_q09 = mysqli_fetch_assoc($q09)) {
                                $IdPaySpeDay = $data_q09['IdPaySpeDay'];
                                $SpecialDay = $data_q09['SpecialDay'];
                                $KetPaySpeDay = $data_q09['KetPaySpeDay'];
                                $StatusPaySpeDay = $data_q09['StatusPaySpeDay'];

                                echo "
                                    <tr>
                                        <td>$IdPaySpeDay</td>
                                        <td>" . datetigadigit($SpecialDay) . "</td>
                                        <td>$KetPaySpeDay</td>
                                        <td class='text-right'>
                                ";

                                if ($StatusPaySpeDay == 'a') {
                                    echo "
                                            <a data-toggle='modal' data-target='#Form_EditSpeDate' onclick='EditSpeDate($NoUrutSpeDay)' class='btn btn-outline-warning btn-xs'><i class='fa-solid fa-pen-to-square'></i></a>
                                            <a data-toggle='modal' data-target='#Form_DelSpeDate' onclick='DelSpeDate($NoUrutSpeDay)' class='btn btn-outline-danger btn-xs'><i class='fa-solid fa-trash-can'></i></a>
                                    ";
                                }
                                echo "
                                        </td>
                                    </tr>
                                ";

                                echo "<input type='text' id='IdPaySpeDay_view-$NoUrutSpeDay' value='$IdPaySpeDay' hidden readonly>";
                                echo "<input type='text' id='SpecialDay_view-$NoUrutSpeDay' value='" . DatePendek($SpecialDay) . "' hidden readonly>";
                                echo "<input type='text' id='KetPaySpeDay_view-$NoUrutSpeDay' value='$KetPaySpeDay' hidden readonly>";

                                $NoUrutSpeDay++;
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


    <div class="col-sm">
        <!-- LOAN -->
        <div class="card card-outline card-danger collapsed-card">
            <div class="card-header py-2 px-3">
                <h3 class="card-title text-sm"> Employee Loan Deduction</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Rpt ID</th>
                            <th>Emp ID</th>
                            <th>Emp Name</th>
                            <th class='text-right'>Amount</th>
                            <th class='text-right'></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $UrutLoan = 1;
                        $q12 = mysqli_query($koneksi, "SELECT
                                                                rpt_emploan.IdRptEmpLoan,
                                                                rpt_emploan.IdEmployee AS IdEmpLoan,
                                                                rpt_emploan.Jumlah AS JumlahPotongLoan,
                                                                payroll_ms_employee.NmEmployee AS NmEmpLoan
                                                            FROM
                                                                rpt_emploan
                                                                JOIN payroll_ms_employee ON rpt_emploan.IdEmployee = payroll_ms_employee.IdEmployee
                                                            WHERE
                                                                rpt_emploan.IdPayroll = '$LastIdPay' AND
                                                                rpt_emploan.KeluarMasuk = 'B'
                                                            ");

                        while ($data_q12 = mysqli_fetch_assoc($q12)) {
                            $IdRptEmpLoan = $data_q12['IdRptEmpLoan'];
                            $IdEmpLoan = $data_q12['IdEmpLoan'];
                            $NmEmpLoan = $data_q12['NmEmpLoan'];
                            $JumlahPotongLoan = $data_q12['JumlahPotongLoan'];

                            echo "
                                <tr>
                                    <td>$IdRptEmpLoan</td>
                                    <td>$IdEmpLoan</td>
                                    <td>$NmEmpLoan</td>
                                    <td class='text-right'>" . number_format($JumlahPotongLoan) . "</td>
                                    <td class='text-right'>
                                ";

                            if ($StatusHd_Hd == 'a') {
                                echo "<a data-toggle='modal' data-target='#Form_DelLoanSat' onclick='DelLoanSat($UrutLoan);' class='btn btn-outline-danger btn-xs'><i class='fa-solid fa-trash-can'></i></a>";
                            }

                            echo "</td>
                                </tr>
                                
                                <input type='number' id='IdRptEmpLoanSatuan_view-$UrutLoan' value='$IdRptEmpLoan' hidden readonly>
                                <input type='text' id='IdEmpLoanSatuan_view-$UrutLoan' value='$IdEmpLoan' hidden readonly>
                                <input type='text' id='NmEmpLoanSatuan_view-$UrutLoan' value='$NmEmpLoan' hidden readonly>
                            ";

                            $UrutLoan++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- GENERAL ADJ -->
        <div class="card card-outline card-danger collapsed-card">
            <div class="card-header py-2 px-3">
                <h3 class="card-title text-sm"> General Adjustment</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Emp ID</th>
                            <th>Emp Name</th>
                            <th>Type</th>
                            <th class='text-right'>Amount</th>
                            <th class='text-right'></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $dataAdj = [];
                        $q15 = mysqli_query($koneksi, "SELECT
                                                            tr_payroll_adjustment_dt.IdKatDt AS IdKatDt_Adj,
                                                            ms_kategori_adj.NmKat AS NmKat_Adj,
                                                            tr_payroll_adjustment_dt.TotalAdjDt AS TotalAdjDt_Adj,
                                                            tr_payroll_adjustment_dt.KetAdjDt AS KetAdjDt_Adj,
                                                            tr_payroll_adjustment_dt.IdEmployee AS IdEmp_Adj,
                                                            payroll_ms_employee.NmEmployee AS NmEmployee_Adj
                                                        FROM
                                                            tr_payroll_adjustment
                                                            JOIN tr_payroll_adjustment_hd ON tr_payroll_adjustment.IdHd = tr_payroll_adjustment_hd.IdHd
                                                            JOIN tr_payroll_adjustment_dt ON tr_payroll_adjustment_hd.IdKatHd = tr_payroll_adjustment_dt.IdKatHd
                                                            JOIN ms_kategori_adj ON tr_payroll_adjustment_hd.IdMsKatAdj = ms_kategori_adj.IdMsKatAdj
                                                            JOIN payroll_ms_employee ON tr_payroll_adjustment_dt.IdEmployee = payroll_ms_employee.IdEmployee
                                                        WHERE
                                                            tr_payroll_adjustment.TglPayrollAdj = '$Periode_Hd' AND
                                                            tr_payroll_adjustment.TipePayrollAdj = 'G' AND
                                                            tr_payroll_adjustment.StatuslPayrollAdj in ('c','d') 
                                                    ");
                        while ($data_q15 = mysqli_fetch_assoc($q15)) {
                            $IdEmp_Adj = $data_q15['IdEmp_Adj'];
                            $dataAdj[] = $data_q15;


                            $NmKat_Adj_Hd = $data_q15['NmKat_Adj'];
                            $IdKatDt_Adj_Hd = $data_q15['IdKatDt_Adj'];
                            $TotalAdjDt_Adj_Hd = $data_q15['TotalAdjDt_Adj'];
                            $NmEmp_Adj_Hd = $data_q15['NmEmployee_Adj'];


                            echo "
                                <tr>
                                    <td>$IdKatDt_Adj_Hd</td>
                                    <td>$IdEmp_Adj</td>
                                    <td>$NmEmp_Adj_Hd</td>
                                    <td>$NmKat_Adj_Hd</td>
                                    <td class='text-right'>" . number_format($TotalAdjDt_Adj_Hd) . "</td>
                                </tr>
                            
                            ";
                        }


                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- SUMAARY DATA -->
<?php
if ($StatusHd_Hd == 'b' or $StatusHd_Hd == 'c' or $StatusHd_Hd == 'd') {
    include 'DetailResult.php';
}


if ($StatusHd_Hd == 'a' or $StatusHd_Hd == 'b') {
?>
    <!-- EXPORT -->
    <div class="row">
        <div class="col-sm">
            <?php
            //echo 'LastIdPay = ' . $LastIdPay . '<br>';
            $q00 = mysqli_query($koneksi, "SELECT
                                                IdFinger AS IdFinger_Mesin,
                                                NmDiMesin AS NmFinger_Mesin
                                            FROM
                                                tr_payroll_dt
                                            WHERE
                                                IdPayroll = '$LastIdPay' 
                                            GROUP BY
                                                IdFinger
                                            ORDER BY
                                                IdFinger
                                            ");
            $NoUrutKirim = 0;

            while ($data_q00 = mysqli_fetch_assoc($q00)) {
                $IdFinger_Mesin = $data_q00['IdFinger_Mesin'];
                $NmFinger_Mesin = $data_q00['NmFinger_Mesin'];

                //echo 'IdFinger_Mesin = ' . $IdFinger_Mesin . '<br>';

                //dari finger print
                if (is_numeric($IdFinger_Mesin)) {
                    //checking from database
                    $q02 = mysqli_query($koneksi, "SELECT
                                                payroll_ms_employee_job.IdEmployee AS IdEmp_Dba,
                                                payroll_ms_employee.NmEmployee AS NmEmp_Dba,
                                                payroll_ms_employee.StatusEmployee AS StatusEmployee_Dba,
                                                payroll_ms_employee.IdNumber AS IdNumber_Dba,
                                                payroll_ms_employee_tax.IdStatusPtkp AS IdStatusPtkp_Dba,
                                                ms_status_ptkp.NmStatusPtkp AS NmStatusPtkp_Dba,
                                                ms_status_ptkp.IdTerHd AS IdTerHd_Dba
                                            FROM
                                                payroll_ms_employee_job
                                                JOIN payroll_ms_employee ON payroll_ms_employee_job.IdEmployee = payroll_ms_employee.IdEmployee
                                                JOIN payroll_ms_employee_tax ON payroll_ms_employee.IdEmployee = payroll_ms_employee_tax.IdEmployee
                                                JOIN ms_status_ptkp ON payroll_ms_employee_tax.IdStatusPtkp = ms_status_ptkp.IdStatusPtkp
                                            WHERE
                                                payroll_ms_employee_job.FingerCode = '$IdFinger_Mesin' 
                                        ");
                } else {
                    $q02 = mysqli_query($koneksi, "SELECT
                                                payroll_ms_employee_job.IdEmployee AS IdEmp_Dba,
                                                payroll_ms_employee.NmEmployee AS NmEmp_Dba,
                                                payroll_ms_employee.StatusEmployee AS StatusEmployee_Dba,
                                                payroll_ms_employee.IdNumber AS IdNumber_Dba,
                                                payroll_ms_employee_tax.IdStatusPtkp AS IdStatusPtkp_Dba,
                                                ms_status_ptkp.NmStatusPtkp AS NmStatusPtkp_Dba,
                                                ms_status_ptkp.IdTerHd AS IdTerHd_Dba,
                                                payroll_ms_employee.IdTypePengenal
                                            FROM
                                                payroll_ms_employee_job
                                                JOIN payroll_ms_employee ON payroll_ms_employee_job.IdEmployee = payroll_ms_employee.IdEmployee
                                                JOIN payroll_ms_employee_tax ON payroll_ms_employee.IdEmployee = payroll_ms_employee_tax.IdEmployee
                                                JOIN ms_status_ptkp ON payroll_ms_employee_tax.IdStatusPtkp = ms_status_ptkp.IdStatusPtkp
                                            WHERE
                                                payroll_ms_employee_job.IdEmployee = '$IdFinger_Mesin' 
                                        ");
                }


                $data_q02 = mysqli_fetch_assoc($q02);
                $IdEmp_Dba = $data_q02['IdEmp_Dba'];
                $NmEmp_Dba = $data_q02['NmEmp_Dba'];
                $StatusEmployee_Dba = $data_q02['StatusEmployee_Dba'];
                $IdNumber_Dba = $data_q02['IdNumber_Dba'];

                $IdStatusPtkp_Dba = $data_q02['IdStatusPtkp_Dba'];
                $NmStatusPtkp_Dba = $data_q02['NmStatusPtkp_Dba'];
                $IdTerHd_Dba = $data_q02['IdTerHd_Dba'];
                
                $IdTypePengenal= $data_q02['IdTypePengenal'];

                //cek
                //echo 'IdEmp_Dba = ' . $IdEmp_Dba . '<br>';

                //==========> ID EMPLOYEE
                if ($IdEmp_Dba) {
                    $ValidasiUtamaIdEmp = 1;
                    $ValidasiIdEmp = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="ValidasiIdEmp-' . $IdFinger_Mesin . '" id="ValidasiIdEmp-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-success" checked onclick="return false;">
                                    <label for="ValidasiIdEmp-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                </div>';
                } else {
                    $ValidasiUtamaIdEmp = 0;
                    $ValidasiIdEmp = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox"  value="ValidasiIdEmp-' . $IdFinger_Mesin . '" id="ValidasiIdEmp-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-success"  onclick="return false;">
                                    <label for="ValidasiIdEmp-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                </div>';
                }

                //echo 'ValidasiUtamaIdEmp = ' . $ValidasiUtamaIdEmp . '<br>';

                //==========> NM EMPLOYEE
                if (strcasecmp(trim($NmFinger_Mesin), trim($NmEmp_Dba)) == 0) {
                    $ValidasiUtamaNama = 1;
                    $ValidasiNama = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox"  value="ValidasiNama-' . $IdFinger_Mesin . '" id="ValidasiNama-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-success" checked onclick="return false;">
                                    <label for="ValidasiNama-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                </div>';
                } else {
                    $ValidasiUtamaNama = 0;
                    $ValidasiNama = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox"  value="ValidasiNama-' . $IdFinger_Mesin . '" id="ValidasiNama-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-danger" onclick="return false;">
                                    <label for="ValidasiNama-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                </div>';
                }

                //=========> VALIDASI STATUS EMPLOYEE
                if ($StatusEmployee_Dba == 'A') {
                    $ValidasiUtamaStatusEmp = 1;
                    $ValidasiStatusEmp = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox"  value="ValidasiStatusEmp-' . $IdFinger_Mesin . '" id="ValidasiStatusEmp-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-success" checked onclick="return false;">
                                    <label for="ValidasiStatusEmp-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                </div>';
                } else {
                    $ValidasiUtamaStatusEmp = 0;
                    $ValidasiStatusEmp = '<div class="custom-control custom-checkbox">
                                        <input type="checkbox"  value="ValidasiStatusEmp-' . $IdFinger_Mesin . '" id="ValidasiStatusEmp-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-success"  onclick="return false;">
                                        <label for="ValidasiStatusEmp-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                    </div>';
                }

                //=========> VALIDASI KTP
                $JumlahDigitKtp = strlen($IdNumber_Dba);
                
                
                if ($JumlahDigitKtp == 16 or $JumlahDigitKtp == 9) {
                    //cek apa ada yang double
                    $q_cek_duplikat = mysqli_query($koneksi, "SELECT
                                                                IdEmployee AS IdEmp_CekNik
                                                            FROM    
                                                                payroll_ms_employee
                                                            WHERE
                                                                IdNumber = '$IdNumber_Dba'
                                                        ");
                    $JumlahDoubleKtp = mysqli_num_rows($q_cek_duplikat);

                    if ($JumlahDoubleKtp == 1) {
                        //ktp didak ada double
                        $ValidasiUtamaKtp = 1;
                        $ValidasiKtp = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox"  value="ValidasiKtp-' . $IdFinger_Mesin . '" id="ValidasiKtp-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-success" checked onclick="return false;">
                                    <label for="ValidasiKtp-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                </div>';
                    } else {
                        //ktp ada doyble
                        $ValidasiUtamaKtp = 0;
                        $ValidasiKtp = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox"  value="ValidasiKtp-' . $IdFinger_Mesin . '" id="ValidasiKtp-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-success"  onclick="return false;">
                                    <label for="ValidasiKtp-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                </div>';
                    }
                } else {
                    $ValidasiUtamaKtp = 0;
                    $ValidasiKtp = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="ValidasiKtp-' . $IdFinger_Mesin . '" value="ValidasiKtp-' . $IdFinger_Mesin . '" id="ValidasiKtp-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-success"  onclick="return false;">
                                    <label for="ValidasiKtp-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                </div>';
                }
                
                
                
                

                //========> VALIDASI PTKP
                if ($IdStatusPtkp_Dba) {
                    $ValidasiUtamaPtkp = 1;
                    $ValidasiPtkp = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox"  value="ValidasiStatusPtkp-' . $IdFinger_Mesin . '" id="ValidasiStatusPtkp-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-success" checked onclick="return false;">
                                    <label for="ValidasiStatusPtkp-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                </div>';
                } else {
                    $ValidasiUtamaPtkp = 0;
                    $ValidasiPtkp = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox"  value="ValidasiStatusPtkp-' . $IdFinger_Mesin . '" id="ValidasiStatusPtkp-' . $IdFinger_Mesin . '" class="custom-control-input custom-control-input-success"  onclick="return false;">
                                    <label for="ValidasiStatusPtkp-' . $IdFinger_Mesin . '" class="custom-control-label"></label>
                                </div>';
                }


                //==========> MENGAMBIL JADWAL DEFAULT
                $q04 = mysqli_query($koneksi, "SELECT
                                                tr_shiftassign_dt.IdDt,
                                                tr_timeslot.NmSlot,
                                                tr_timeslot.StartSlot,
                                                tr_timeslot.EndSlot,
                                                tr_timeslot.RestIn,
                                                tr_timeslot.RestOut
                                            FROM
                                                tr_shiftassign_hd
                                                JOIN tr_shiftassign_dt ON tr_shiftassign_hd.IdShiftAssign = tr_shiftassign_dt.IdShiftAssign
                                                JOIN tr_timeslot ON tr_shiftassign_hd.IdSlot = tr_timeslot.IdSlot
                                            WHERE
                                                tr_shiftassign_hd.IdProject = '$IdProjectDefault' AND
                                                tr_shiftassign_hd.StatusShiftAssign = 'c' AND
                                                tr_shiftassign_dt.IdEmployee = '$IdEmp_Dba' AND
                                                tr_timeslot.IdProject = '$IdProjectDefault' AND
                                                tr_timeslot.Tipe = '2' AND
                                                tr_shiftassign_hd.StartDate >= '$tglAwal'
                                            ");

                $CekAdaOwn = mysqli_num_rows($q04);

                if ($CekAdaOwn > 0) {
                    $data_q04 = mysqli_fetch_assoc($q04);
                    $IdDt = $data_q04['IdDt'];
                    $NmSlot = $data_q04['NmSlot'];
                    $StartSlot = $data_q04['StartSlot'];
                    $EndSlot = $data_q04['EndSlot'];
                    $ScheduleTampil = $NmSlot . ' || ' . $StartSlot . ' - ' . $EndSlot;

                    $RestIn = $data_q04['RestIn'];
                    $RestOut = $data_q04['RestOut'];
                } else {
                    //pakai jadwal default
                    $q04 = mysqli_query($koneksi, "SELECT
                                                    tr_timeslot.NmSlot,
                                                    tr_timeslot.StartSlot,
                                                    tr_timeslot.EndSlot,
                                                    tr_timeslot.RestIn,
                                                    tr_timeslot.RestOut
                                                FROM
                                                    tr_timeslot 
                                                WHERE
                                                    tr_timeslot.IdProject = '$IdProjectDefault' AND
                                                    tr_timeslot.StatusSlot = 'Y' AND
                                                    tr_timeslot.AsDefault = 'Y'
                                                ");
                    $data_q04 = mysqli_fetch_assoc($q04);
                    $NmSlot = $data_q04['NmSlot'];
                    $StartSlot = $data_q04['StartSlot'];
                    $EndSlot = $data_q04['EndSlot'];

                    $ScheduleTampil = $NmSlot . ' || ' . $StartSlot . ' - ' . $EndSlot;

                    $RestIn = $data_q04['RestIn'];
                    $RestOut = $data_q04['RestOut'];
                }



                //==========> JAM ISTIRAHAT
                $RestIn_H = new DateTime($RestIn);
                $RestOut_H = new DateTime($RestOut);
                // Hitung selisih
                $intervalRest_H = $RestIn_H->diff($RestOut_H);
                $JamRest = $intervalRest_H->h + ($intervalRest_H->d * 24);

                //==========> TOTAL JAM KERJA  REGULER DIPOTONG ISTIRAHAT
                $StartSlot_hitung = new DateTime($StartSlot);
                $EndSlot_hitung = new DateTime($EndSlot);
                $intervalJamKerja_H = $StartSlot_hitung->diff($EndSlot_hitung);
                $JamKerjaDefault = $intervalJamKerja_H->h + ($intervalJamKerja_H->d * 24);
                $JamKerjaDefaultNetto = $JamKerjaDefault - $JamRest;


                $MinimimJamKerjaYangDihitungHarian =  ($JamKerjaDefaultNetto * $PersenDailyPaid_Hd) / 100;

                //=====> Jadwal lembur
                $data_lembur = [];
                $q08 = mysqli_query($koneksi, "SELECT
                                                tr_overtime_hd.OvertimeDate AS OvertimeDate_Dba,
                                                tr_timeslot.StartSlot AS StartLembur_Dba,
                                                tr_timeslot.EndSlot AS EndLembur_Dba
                                            FROM
                                                tr_overtime_hd
                                                JOIN tr_overtime_dt ON tr_overtime_hd.Id = tr_overtime_dt.IdHd
                                                JOIN tr_timeslot ON tr_overtime_dt.IdSlot = tr_timeslot.IdSlot
                                            WHERE
                                                tr_overtime_hd.IdProjectOvertimeHd = '$IdProjectDefault' AND
                                                tr_overtime_hd.StatusOvertimeHd = 'd' AND
                                                tr_overtime_dt.IdEmployee = '$IdEmp_Dba' AND
                                                tr_timeslot.Tipe = 1
                                        ");

                while ($data_q08 = mysqli_fetch_assoc($q08)) {
                    $data_lembur[] = [
                        'OvertimeDate_Dba' => $data_q08['OvertimeDate_Dba'],
                        'StartLembur_Dba' => $data_q08['StartLembur_Dba'],
                        'EndLembur_Dba' => $data_q08['EndLembur_Dba']
                    ];
                }



                //FORCE MAJURE
                $data_LocalAdj = [];
                $q11 = mysqli_query($koneksi, "SELECT
                                                tr_emp_adj_dt.IdEmployee AS IdEmp_LocalAdj,
                                                tr_emp_adj_dt.TotalJam AS TotalJam_LocalAdj,
                                                tr_payroll_adjustment.TglPayrollAdj
                                            FROM
                                                tr_payroll_adjustment
                                                JOIN tr_emp_adj_dt ON tr_payroll_adjustment.IdHd = tr_emp_adj_dt.IdHd
                                            WHERE
                                                tr_payroll_adjustment.StatuslPayrollAdj in ('c','d') AND
                                                tr_payroll_adjustment.TglPayrollAdj between '$tglAwal' and '$tglAkhir' AND
                                                tr_payroll_adjustment.IdProject = '$IdProjectDefault' 
                                            ");

                while ($data_q11 = mysqli_fetch_assoc($q11)) {
                    $data_LocalAdj[] = [
                        'IdEmp_LocalAdj' => $data_q11['IdEmp_LocalAdj'],
                        'TotalJam_LocalAdj' => $data_q11['TotalJam_LocalAdj'],
                        'TglPayrollAdj' => $data_q11['TglPayrollAdj']
                    ];
                }


                //=====> SALARY
                $q06 = mysqli_query($koneksi, "SELECT
                                                GpProrate,
                                                GajiPokok,
                                                UangMakan,
                                                ThrCond,
                                                ThrAmount,
                                                ThrPeriode,
                                                UangLembur,
                                                TunjAbsen
                                            FROM
                                                payroll_ms_employee_salary
                                            WHERE
                                                IdEmployee = '$IdEmp_Dba'
                                            ");
                $data_q06 = mysqli_fetch_assoc($q06);
                $AdaDataSalary = mysqli_num_rows($q06);

                $GpProrate = $data_q06['GpProrate'];

                $GajiPokok = $data_q06['GajiPokok'];
                $UangMakan  = $data_q06['UangMakan'];

                $ThrCond = $data_q06['ThrCond'];
                if ($ThrCond == '1') {
                    $ThrCondKata = 'Base On Basic Salary';
                } else if ($ThrCond == '2') {
                    $ThrCondKata = 'Base On UMK';
                } else if ($ThrCond == '3') {
                    $ThrCondKata = 'Custom Amount';
                }


                $ThrAmount = $data_q06['ThrAmount'];
                $ThrPeriode = $data_q06['ThrPeriode'];
                if ($ThrPeriode == '1') {
                    $ThrPeriodKata = 'Convert to Daily/365';
                    $ThrAmountPecah = $ThrAmount / 365;
                } else  if ($ThrPeriode == '2') {
                    $ThrPeriodKata = 'Convert to Monthly/12';
                    $ThrAmountPecah = $ThrAmount / 12;
                } else  if ($ThrPeriode == '3') {
                    $ThrPeriodKata = 'Yearly';
                    $ThrAmountPecah = $ThrAmount;
                } else  if ($ThrPeriode == '4') {
                    $ThrPeriodKata = 'No Thr';
                    $ThrAmountPecah = 0;
                }

                $UangLembur = $data_q06['UangLembur'];
                $TunjAbsen = $data_q06['TunjAbsen'];


                //==========> LAST VALIDASI UNTUK CARD
                if ($ValidasiUtamaNama == 1 && $ValidasiUtamaIdEmp == 1 && $ValidasiUtamaStatusEmp == 1 && $ValidasiUtamaKtp == 1 && $ValidasiUtamaPtkp == 1 && $AdaDataSalary == 1) {
                    $WarnaCard = 'success';
                    $AllValidate = 'OKE';
                } else {
                    $WarnaCard = 'danger';
                    $AllValidate = 'FAIL';
                }


                if ($GpProrate == 1) {
                    $GpProrateKata = 'Daily rate';
                    $WajibLemburKata = 'No';
                    $BayaranLembur = 0;
                } else  if ($GpProrate == 2) {
                    $GpProrateKata = 'Hourly rate';
                    $WajibLemburKata = $MinJamMasuk_1_Hd . ' + ' . $MaxJamLembur_1_Hd;
                    $BayaranLembur = $PengaliLembur_1_Hd * $GajiPokok;
                } else  if ($GpProrate == 3) {
                    $GpProrateKata = 'All-in Rate';
                    $WajibLemburKata = 'No';
                    $BayaranLembur = 0;
                }


                //======> LOAN DEDUCTION
                $q14 = mysqli_query($koneksi, "SELECT
                                                rpt_emploan.Jumlah AS PotonganKabon
                                            FROM
                                                rpt_emploan
                                            WHERE
                                                rpt_emploan.IdEmployee = '$IdEmp_Dba' AND
                                                rpt_emploan.IdPayroll = '$LastIdPay'
                                            ");
                $data_q14 = mysqli_fetch_assoc($q14);
                $PotonganKabon = (0 - $data_q14['PotonganKabon']);


                //echo 'PotonganKabon = ' . $PotonganKabon . '<br>';
                //echo 'IdFinger_Mesin = ' . $IdFinger_Mesin . '<br>';
                $IdFinger_Clean = str_replace('.', '-', $IdFinger_Mesin);



                $PersenKehadiran = hitungPersenKehadiran($koneksi, $IdFinger_Mesin, $LastIdPay, $tglAwal, $tglAkhir, $FullDay_Hd);

                if ($PersenKehadiran == 100) {
                    $PersenKehadiranTampil = '<span class="badge text-info border border-info bg-dark text-sm col">' . $PersenKehadiran . ' % </span>';
                } else {
                    $PersenKehadiranTampil = '<span class="badge text-info border border-danger bg-danger text-sm col">' . $PersenKehadiran . ' % </span>';
                }


            ?>
                <!--- START ACCORDION -->

                <div id="accordion">
                    <div class="card card-<?php echo $WarnaCard; ?>">
                        <div class="card-header py-1 px-3">
                            <h4 class="card-title w-100">
                                <a class="d-block w-100 " data-toggle="collapse" href="#collapseOne-<?php echo $IdFinger_Clean; ?>">
                                    <div class="row">
                                        <div class="col">
                                            <?php echo '<span class="badge text-info border border-info bg-dark text-sm col-2">' . $IdFinger_Mesin . '</span> ' . $NmFinger_Mesin; ?>
                                        </div>
                                        <div class="col-1 text-center">
                                            <?php echo $PersenKehadiranTampil; ?>
                                        </div>
                                    </div>


                                </a>
                            </h4>
                        </div>

                        <div id="collapseOne-<?php echo $IdFinger_Clean; ?>" class="collapse" data-parent="#accordion">
                            <div class="card-body">

                                <div class="row">

                                    <!-- VALIDASI -->
                                    <div class="col-sm">
                                        <div class="form-group border p-3">
                                            <div class="row text-bold text-warning">
                                                <div class="col-sm-1">
                                                    Validation
                                                </div>
                                                <div class="col-sm-2">
                                                    Name
                                                </div>
                                                <div class="col-sm">
                                                    Description ( data dicheck berdasarkan IdFinger yang ada pada mesin absen)
                                                </div>
                                            </div>

                                            <!-- ID Employee -->
                                            <div class="row">
                                                <div class="col-sm-1">
                                                    <?php echo $ValidasiIdEmp; ?>
                                                </div>
                                                <div class="col-sm-2">
                                                    ID Employee
                                                </div>
                                                <div class="col-sm">
                                                    <?php echo "Id Employee yang terhubung dengan IdFinger mesin adalah <b><i> $IdEmp_Dba ($NmEmp_Dba)</i></b>"; ?>
                                                </div>
                                            </div>

                                            <!-- Nama -->
                                            <div class="row">
                                                <div class="col-sm-1">
                                                    <?php echo $ValidasiNama; ?>
                                                </div>
                                                <div class="col-sm-2">
                                                    Nama Employee
                                                </div>
                                                <div class="col-sm">
                                                    <?php echo "Nama Pada mesin absen adalah <b><i>$NmFinger_Mesin </i></b> || Nama pada database adalah <b><i> $NmEmp_Dba </i></b>"; ?>
                                                </div>
                                            </div>

                                            <!-- Status emp -->
                                            <div class="row">
                                                <div class="col-sm-1">
                                                    <?php echo $ValidasiStatusEmp; ?>
                                                </div>
                                                <div class="col-sm-2">
                                                    Status Employee
                                                </div>
                                                <div class="col-sm">
                                                    <?php
                                                    if ($StatusEmployee_Dba == 'A') {
                                                        $StatusEmployee_Dba_Tampil = 'Active';
                                                    } else if ($StatusEmployee_Dba == 'P') {
                                                        $StatusEmployee_Dba_Tampil = 'Passive';
                                                    } else  if ($StatusEmployee_Dba == 'B') {
                                                        $StatusEmployee_Dba_Tampil = 'Blacklist';
                                                    }
                                                    echo "Status <b><i>$NmEmp_Dba </i></b> adalah <b><i> $StatusEmployee_Dba_Tampil </i></b>"; ?>
                                                </div>
                                            </div>

                                            <!-- KTP -->
                                            <div class="row">
                                                <div class="col-sm-1">
                                                    <?php echo $ValidasiKtp; ?>
                                                </div>
                                                <div class="col-sm-2">
                                                    NIK
                                                </div>
                                                <div class="col-sm">
                                                    <?php echo "NIK <b><i>$NmEmp_Dba </i></b> yang tersimpan di database adalah <b><i> $IdNumber_Dba </i></b> (Double NIK dan NIK tidak 16digit membuat validasi gagal)"; ?>
                                                </div>
                                            </div>

                                            <!-- PTKP -->
                                            <div class="row">
                                                <div class="col-sm-1">
                                                    <?php echo $ValidasiPtkp; ?>
                                                </div>
                                                <div class="col-sm-2">
                                                    PTKP
                                                </div>
                                                <div class="col-sm">
                                                    <?php echo "Status PTKP <b><i>$NmEmp_Dba </i></b> Adalah <b><i> $NmStatusPtkp_Dba </i></b> (PTKP yang belum terpilih akan membuat validasi gagal)"; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- PERSONAL SALARY -->
                                    <div class="col-sm-4">
                                        <div class="form-group border p-3">

                                            <!-- GP -->
                                            <div class="row">
                                                <div class="col-sm">
                                                    Schedule
                                                </div>
                                                <div class="col-sm">
                                                    <?php echo $NmSlot; ?>
                                                </div>
                                                <div class="col-sm text-right">
                                                    <?php echo $StartSlot . '-' . $EndSlot; ?>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-sm">
                                                    Breaktime
                                                </div>
                                                <div class="col-sm">
                                                    <?php echo $NmSlot; ?>
                                                </div>
                                                <div class="col-sm text-right">
                                                    <?php echo $RestIn . '-' . $RestOut; ?>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-sm">
                                                    Basic Salary
                                                </div>
                                                <div class="col-sm">
                                                    <?php echo $GpProrateKata; ?>
                                                </div>
                                                <div class="col-sm text-right">
                                                    <?php echo number_format($GajiPokok); ?>
                                                </div>
                                            </div>

                                            <!-- UANG MAKAN -->
                                            <div class="row">
                                                <div class="col-sm">
                                                    Meal allowance
                                                </div>
                                                <div class="col-sm">
                                                    Daily
                                                </div>
                                                <div class="col-sm text-right">
                                                    <?php echo number_format($UangMakan); ?>
                                                </div>
                                            </div>

                                            <!-- THR -->
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    THR
                                                </div>
                                                <div class="col-sm">
                                                    <?php echo $ThrCondKata . ' || ' . $ThrPeriodKata; ?>
                                                </div>
                                                <div class="col-sm-2 text-right">
                                                    <?php echo number_format($ThrAmount); ?>
                                                </div>
                                            </div>

                                            <!-- LEMBUR -->
                                            <div class="row">
                                                <div class="col-sm">
                                                    Lembur
                                                </div>
                                                <div class="col-sm">
                                                    Hourly rate
                                                </div>
                                                <div class="col-sm text-right">
                                                    <?php echo number_format($UangLembur); ?>
                                                </div>
                                            </div>

                                            <!-- TUNJANGAN KEHADIRAN -->
                                            <div class="row">
                                                <div class="col-sm">
                                                    Tunjangan Kehadiran
                                                </div>
                                                <div class="col-sm">
                                                    100% Kehadiran / Month
                                                </div>
                                                <div class="col-sm text-right">
                                                    <?php echo number_format($TunjAbsen); ?>
                                                </div>
                                            </div>

                                            <!-- WAJIB LEMBUR -->
                                            <div class="row">
                                                <div class="col-sm">
                                                    Wajib Lembur
                                                </div>
                                                <div class="col-sm">
                                                    <?php echo $WajibLemburKata; ?>
                                                </div>
                                                <div class="col-sm text-right">
                                                    <?php echo number_format($BayaranLembur); ?>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- detail absen -->
                                <div class="table-responsive p-0">
                                    <?php
                                    //echo 'AllValidate = ' . $AllValidate . '<br>';
                                    if ($AllValidate == 'OKE') {

                                    ?>
                                        <table class="table table-sm table-hover text-nowrap" style="width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Rec ID</th>
                                                    <th colspan="2">Clock Date</th>
                                                    <th>Clock In</th>
                                                    <th>Clock Out</th>

                                                    <th class="border-primary text-center">Work Hour</th>
                                                    <th class="border-primary text-right">Base salary</th>

                                                    <th class="border-success text-center">Work Day</th>
                                                    <th class="border-success text-right">Meal allowance</th>

                                                    <th class="border-warning text-center">OT Man</th>

                                                    <th class="border-warning text-center" colspan="3">Request Overtime</th>
                                                    <!--<th class="border-warning text-center">Req (Actual)</th>
                                                <th class="border-warning text-center">Req Pay</th>
                                                <th class="border-warning text-center">OT Pay</th>-->

                                                    <th class="border-info text-right">THR</th>

                                                    <th class="border-danger text-center" colspan="2">Late(Mins)</th>
                                                    <!--<th class="border-danger text-right">Late Penalty</th> -->

                                                    <th class="border-danger text-center" colspan="2">Force Majeure</th>
                                                    <!-- <th class="border-danger text-right">Adj Pay</th> -->

                                                    <th class="text-right">Line Total</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $LineTotal = 0;
                                                $NoUrutPerOrang = 1;

                                                //gt
                                                $Gt_WorkHour = 0;
                                                $Gt_Gp = 0;
                                                $Gt_WorkDay = 0;
                                                $Gt_Um = 0;
                                                $Gt_Thr = 0;
                                                $Gt_MinLate = 0;
                                                $Gt_Denda = 0;
                                                $Gt_JamLemburActual = 0;
                                                $Gt_OtPay = 0;
                                                $Gt_OtWajib = 0;
                                                $Gt_OtSpl = 0;

                                                $Gt_LocAdjHour = 0;
                                                $Gt_LocAdjAmo = 0;

                                                $GrandTotalSalary = 0;

                                                $JumlahAdaAbsen = 0;

                                                $q01 = mysqli_query($koneksi, "SELECT
                                                                            tr_payroll_dt.IdPayrollDt AS IdPayrollDt_Mesin,
                                                                            tr_payroll_dt.ScanDate AS ScanDate_Mesin,
                                                                            tr_payroll_dt.ClockIn AS ClockIn_Mesin,
                                                                            tr_payroll_dt.ClockOut AS ClockOut_Mesin
                                                                        FROM
                                                                            tr_payroll_dt
                                                                        WHERE
                                                                            IdPayroll = '$LastIdPay' AND
                                                                            IdFinger = '$IdFinger_Mesin' AND
                                                                            tr_payroll_dt.ScanDate between '$tglAwal' and '$tglAkhir'
                                                                    ");

                                                // Ambil semua tanggal ScanDate ke dalam array
                                                $tanggalScan = [];
                                                $q01_check = mysqli_query($koneksi, "SELECT ScanDate FROM tr_payroll_dt
                                                                                    WHERE IdPayroll = '$LastIdPay' AND IdFinger = '$IdFinger_Mesin' 
                                                                                    AND ScanDate BETWEEN '$tglAwal' AND '$tglAkhir'");

                                                while ($row = mysqli_fetch_assoc($q01_check)) {
                                                    $tanggalScan[] = $row['ScanDate'];
                                                }

                                                // Ambil hari terakhir
                                                $lastScanDate = !empty($tanggalScan) ? max($tanggalScan) : null;

                                                while ($data_q01 = mysqli_fetch_assoc($q01)) {
                                                    $IdPayrollDt_Mesin = $data_q01['IdPayrollDt_Mesin'];
                                                    $ScanDate_Mesin = $data_q01['ScanDate_Mesin'];
                                                    $ClockIn_Mesin = $data_q01['ClockIn_Mesin'];
                                                    $ClockOut_Mesin = $data_q01['ClockOut_Mesin'];

                                                    //=======> Jam Kerja
                                                    $ClockIn_Mesin_hitung = new DateTime($ClockIn_Mesin);
                                                    $ClockOut_Mesin_hitung = new DateTime($ClockOut_Mesin);

                                                    //jika absen sebelum jadwal masuk
                                                    if ($ClockIn_Mesin_hitung <= $StartSlot_hitung) {
                                                        $ClockIn_Mesin_hitung = $StartSlot_hitung;
                                                    } else {
                                                        $ClockIn_Mesin_hitung = $ClockIn_Mesin_hitung;
                                                    }

                                                    if ($ClockIn_Mesin_hitung > $EndSlot_hitung) {
                                                        $EndSlot_hitung->modify('+1 day');
                                                    }


                                                    $Hari_Mesin = date('D', strtotime($ScanDate_Mesin));
                                                    if ($Hari_Mesin == 'Sun' or (in_array($ScanDate_Mesin, $specialDays))) {
                                                        $Hari_Mesin_mark = '<i class="fa-solid fa-bookmark text-danger"></i>';
                                                    } else {
                                                        $Hari_Mesin_mark = '<i class="fa-solid fa-bookmark text-success"></i>';
                                                    }

                                                    // Hitung selisih
                                                    //absen keluar sebelum jadwal pulang
                                                    if ($ClockOut_Mesin_hitung < $EndSlot_hitung) {
                                                        $interval = $ClockIn_Mesin_hitung->diff($ClockOut_Mesin_hitung);
                                                    }

                                                    //absen keluar sesudah jadwal pulang
                                                    else {
                                                        $interval = $ClockIn_Mesin_hitung->diff($EndSlot_hitung);
                                                    }

                                                    // Hitung total jam dari interval
                                                    $total_jam = $interval->h + ($interval->d * 24);
                                                    $menit = $interval->i;

                                                    // Logika pembulatan: jika menit > 30, jam +1
                                                    if ($menit >= 30) {
                                                        $total_jam += 1;
                                                    }

                                                    if ($ClockOut_Mesin) {
                                                        if ($ClockIn_Mesin >= $RestOut) {
                                                            $TotalJamKerja = $total_jam;
                                                            if ($TotalJamKerja >= $MinimimJamKerjaYangDihitungHarian) {
                                                                $TotalHariKerja = 0.5;
                                                            } else {
                                                                $TotalHariKerja = 0;
                                                            }
                                                        } else {
                                                            if ($ClockOut_Mesin <= $RestOut) {
                                                                $TotalJamKerja = $total_jam;
                                                                $TotalHariKerja = 1;
                                                            } else {
                                                                $TotalJamKerja = $total_jam - $JamRest;
                                                                $TotalHariKerja = 1;
                                                            }
                                                        }
                                                    } else {
                                                        $TotalJamKerja = 0;
                                                        $TotalHariKerja = 0;
                                                    }

                                                    //ADA ABSEN
                                                    if ($ClockIn_Mesin && $ClockOut_Mesin) {
                                                        $JumlahAdaAbsen++;
                                                    }



                                                    //LEMBUR WAJIB
                                                    //====> hitung jam kerja actual berdasar jam absen in dan out 
                                                    $interval_ActualInOut = $ClockIn_Mesin_hitung->diff($ClockOut_Mesin_hitung);
                                                    $total_jam_ActualInOut = $interval_ActualInOut->h + ($interval_ActualInOut->d * 24);
                                                    $menit_ActualInOut = $interval_ActualInOut->i;
                                                    if ($menit_ActualInOut >= 30) {
                                                        $total_jam_ActualInOut += 1;
                                                    }

                                                    //ambil total jam saja
                                                    $TotalJamMasukNetto = $total_jam_ActualInOut - $JamRest;

                                                    $JamYangDiperhitungkanWajibLembur = $TotalJamMasukNetto - $MinJamMasuk_1_Hd;
                                                    if ($JamYangDiperhitungkanWajibLembur <= $MaxJamLembur_1_Hd) {
                                                        $$JamYangDiperhitungkanWajibLembur = $JamYangDiperhitungkanWajibLembur;
                                                    } else {
                                                        $JamYangDiperhitungkanWajibLembur = $MaxJamLembur_1_Hd;
                                                    }

                                                    if ($JamYangDiperhitungkanWajibLembur < 0) {
                                                        $JamYangDiperhitungkanWajibLembur = 0;
                                                    } else {
                                                        $JamYangDiperhitungkanWajibLembur = $JamYangDiperhitungkanWajibLembur;
                                                    }


                                                    if ($GpProrate == 2) {
                                                        if ($TotalJamMasukNetto > $JamKerjaDefaultNetto) {
                                                            $BayaranWajibLemburTotal = $JamYangDiperhitungkanWajibLembur * $GajiPokok * $PengaliLembur_1_Hd;
                                                        } else if ($TotalJamMasukNetto == $JamKerjaDefaultNetto) {
                                                            $BayaranWajibLemburTotal = ($TotalJamMasukNetto - $TotalJamKerja) * $GajiPokok;
                                                        } else {
                                                            $BayaranWajibLemburTotal = $JamYangDiperhitungkanWajibLembur * $GajiPokok * $PengaliLembur_1_Hd;
                                                        }
                                                    } else {
                                                        $BayaranWajibLemburTotal = 0;
                                                    }

                                                    //====> BASIC SALARY
                                                    //hour
                                                    if ($GpProrate == 2) {
                                                        if (($Hari_Mesin == 'Sun') or (in_array($ScanDate_Mesin, $specialDays))) {
                                                            $GpJam = $TotalJamKerja * $UangLembur;
                                                        } else {
                                                            $GpJam = $TotalJamKerja * $GajiPokok;
                                                        }
                                                    }

                                                    //dayly
                                                    elseif ($GpProrate == 1) {
                                                        // daily
                                                        if ($TotalJamKerja >= $MinimimJamKerjaYangDihitungHarian) {
                                                            $GpJam =  $GajiPokok;
                                                        } else {
                                                            $GpJam =  0;
                                                        }
                                                    }
                                                    //allin
                                                    elseif ($GpProrate == 3) {
                                                        // Gaji tetap hanya di hari terakhir
                                                        if ($ScanDate_Mesin == $lastScanDate) {
                                                            $GpJam = $GajiPokok;
                                                        } else {
                                                            $GpJam = 0;
                                                        }
                                                    }

                                                    $Um = $TotalHariKerja * $UangMakan;
                                                    $Thr = $ThrAmountPecah * $TotalHariKerja;


                                                    //========> DENDA. jam pulang ga ada, denda tetep dihiutng
                                                    $intervalDenda = $StartSlot_hitung->diff($ClockIn_Mesin_hitung);
                                                    $total_menit_late = ($intervalDenda->h * 60) + $intervalDenda->i;

                                                    // Cek apakah ClockIn lebih awal dari StartSlot
                                                    if ($intervalDenda->invert == 1) {
                                                        $total_menit_late = -$total_menit_late;
                                                    }

                                                    // Logika penentuan denda yang benar
                                                    $RupiahDenda = 0;
                                                    $applied = false;

                                                    // Cek dari tier tertinggi ke terendah
                                                    for ($i = count($data_denda) - 1; $i >= 0; $i--) {
                                                        if ($total_menit_late >= $data_denda[$i]['MenitDenda_Dba']) {
                                                            $RupiahDenda = $data_denda[$i]['NilaiDenda_Dba'];
                                                            $applied = true;
                                                            break;
                                                        }
                                                    }

                                                    // Jika tidak ada denda yang cocok, tetap 0
                                                    if (!$applied) {
                                                        $RupiahDenda = 0;
                                                    }

                                                    // Hapus pengecekan TotalJamKerja untuk denda
                                                    // Denda tetap dihitung meskipun TotalJamKerja < MinimimJamKerjaYangDihitungHarian
                                                    $RupiahDenda = $RupiahDenda;


                                                    //=====> Overtime
                                                    //=== Cek Lembur Hari Ini Berdasarkan ScanDate
                                                    $StartLembur_HariIni = null;
                                                    $EndLembur_HariIni = null;

                                                    foreach ($data_lembur as $lembur) {
                                                        if ($lembur['OvertimeDate_Dba'] == $ScanDate_Mesin) {
                                                            $StartLembur_HariIni = $lembur['StartLembur_Dba'];
                                                            $EndLembur_HariIni = $lembur['EndLembur_Dba'];
                                                            break; // stop di yang pertama ketemu
                                                        }
                                                    }

                                                    $JamLembur = 0;
                                                    if ($StartLembur_HariIni && $EndLembur_HariIni) {
                                                        $startLembur = new DateTime($StartLembur_HariIni);
                                                        $endLembur = new DateTime($EndLembur_HariIni);
                                                        $AbsenPulang = new DateTime($ClockOut_Mesin);

                                                        if ($startLembur < $AbsenPulang) {

                                                            // Jika jam akhir lembur lebih kecil dari awal, kemungkinan lewat tengah malam
                                                            if ($endLembur < $startLembur) {
                                                                $endLembur->modify('+1 day');
                                                            }

                                                            $intervalLemburMax = $startLembur->diff($endLembur);
                                                            $JamLemburMax = $intervalLemburMax->h + ($intervalLemburMax->i >= 30 ? 1 : 0); // pembulatan jam

                                                            $intervalLemburActual = $startLembur->diff($AbsenPulang);

                                                            $JamLemburActualCek = $intervalLemburActual->h;
                                                            if ($JamLemburActualCek > $JamLemburMax) {
                                                                $JamLemburActual = $JamLemburMax;
                                                            } else {
                                                                $JamLemburActual = $JamLemburActualCek;
                                                            }
                                                        } else {
                                                            $JamLemburActual = 0;
                                                            $JamLemburMax = 0;
                                                        }
                                                    } else {
                                                        $JamLemburActual = 0;
                                                        $JamLemburMax = 0;
                                                    }


                                                    $TotalLemburSpl = $JamLemburActual * $UangLembur;
                                                    $TotalLembur = $JamLemburActual * $UangLembur + $BayaranWajibLemburTotal;


                                                    //=====> local adj
                                                    if ($GpProrate == 2) {
                                                        foreach ($data_LocalAdj as $LocalAdj) {
                                                            if (($LocalAdj['IdEmp_LocalAdj'] == $IdEmp_Dba) && ($LocalAdj['TglPayrollAdj'] == $ScanDate_Mesin)) {
                                                                $JamLocalAdj = 0 - $LocalAdj['TotalJam_LocalAdj'];
                                                                break; // stop di yang pertama ketemu
                                                            } else {
                                                                $JamLocalAdj = 0;
                                                            }
                                                        }
                                                        $RupiahLocalAdj = $JamLocalAdj * $GajiPokok;
                                                    } else {
                                                        $JamLocalAdj = 0;
                                                        $RupiahLocalAdj = 0;
                                                    }

                                                    //=====> All total
                                                    $LineTotal = $GpJam + $Um + $Thr + $RupiahDenda + $TotalLembur + $RupiahLocalAdj;

                                                    //=====> GT
                                                    $Gt_WorkHour = $Gt_WorkHour + $TotalJamKerja;

                                                    //all in
                                                    $Gt_Gp = $Gt_Gp + $GpJam;

                                                    $Gt_WorkDay = $Gt_WorkDay + $TotalHariKerja;
                                                    $Gt_Um = $Gt_Um + $Um;

                                                    $Gt_Thr = $Gt_Thr + $Thr;

                                                    $Gt_MinLate = $Gt_MinLate + $total_menit_late;
                                                    $Gt_Denda = $Gt_Denda + $RupiahDenda;

                                                    $Gt_JamLemburActual = $Gt_JamLemburActual + $JamLemburActual;
                                                    $Gt_OtPay = $Gt_OtPay + $TotalLembur; // all lembur

                                                    //lembur 
                                                    $Gt_OtWajib = $Gt_OtWajib + $BayaranWajibLemburTotal; //wajib
                                                    $Gt_OtSpl = $Gt_OtSpl + $TotalLemburSpl; //spl

                                                    $Gt_LocAdjHour =  $Gt_LocAdjHour + $JamLocalAdj;
                                                    $Gt_LocAdjAmo =  $Gt_LocAdjAmo + $RupiahLocalAdj;


                                                    $GrandTotalSalary = $GrandTotalSalary +  $LineTotal;





                                                    echo "
                                                    <tr>
                                                        <td>$NoUrutPerOrang</td>
                                                        <td>$IdPayrollDt_Mesin</td>
                                                        <td>$Hari_Mesin_mark $Hari_Mesin</td>
                                                        <td>" . DateTigaDigit($ScanDate_Mesin) . "</td>
                                                        <td>$ClockIn_Mesin</td>
                                                        <td>$ClockOut_Mesin</td>

                                                        <td class='text-center'>$TotalJamKerja</td>
                                                        <td class='text-right'>" . number_format($GpJam) . "</td>
                                                        
                                                        <td class='text-center'>$TotalHariKerja</td>
                                                        <td class='text-right'>" . number_format($Um) . "</td>

                                                        <td class='text-right'>" . number_format($BayaranWajibLemburTotal) . "</td>
                                                        <td class='text-center'>$StartLembur_HariIni - $EndLembur_HariIni</td>
                                                        <td class='text-center'>$JamLemburActual</td>
                                                        <td class='text-right'>" . number_format($TotalLemburSpl) . "</td>
                                                        <td class='text-right'>" . number_format($Thr) . "</td>

                                                        <td  class='text-center'>$total_menit_late</td>
                                                        <td class='text-right'>" . number_format($RupiahDenda) . "</td>

                                                        <td  class='text-center'>$JamLocalAdj</td>
                                                        <td class='text-right'>" . number_format($RupiahLocalAdj) . "</td>
                                                
                                                        <td class='text-right text-bold'>" . number_format($LineTotal) . "</td>
                                                    </tr>
                                                    
                                                ";

                                                    //ini ridak dimumculkan <td class='text-right'>" . number_format($TotalLembur) . "</td>
                                                    $NoUrutPerOrang++;
                                                }

                                                //mulai footer
                                                if ($FullDay_Hd == $Gt_WorkDay) {
                                                    $TunjAbsen = $TunjAbsen;
                                                } else {
                                                    $TunjAbsen = 0;
                                                }

                                                if ($FullDay_Hd > 0) {
                                                    $PersenKehadiran = round(($JumlahAdaAbsen / $FullDay_Hd) * 100, 2);
                                                } else {
                                                    $PersenKehadiran = 0;
                                                }

                                                //echo 'FullDay_Hd = ' . $FullDay_Hd . '<br>';
                                                //echo 'JumlahAdaAbsen = ' . $JumlahAdaAbsen . '<br>';
                                                //echo 'PersenKehadiran = ' . $PersenKehadiran . '<br>';
                                                ?>

                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th colspan='6'>Gross Amount</th>
                                                    <th class="text-center"><?php echo number_format($Gt_WorkHour); ?></th>
                                                    <th class="text-right"><?php echo number_format($Gt_Gp); ?></th>
                                                    <th class="text-center"><?php echo number_format($Gt_WorkDay, 1); ?></th>
                                                    <th class="text-right"><?php echo number_format($Gt_Um); ?></th>
                                                    <th class="text-right"><?php echo number_format($Gt_OtWajib); ?></th>
                                                    <th class="text-center">-</th>
                                                    <th class="text-center"><?php echo number_format($Gt_JamLemburActual); ?></th>

                                                    <th class="text-right"><?php echo number_format($Gt_OtSpl); ?></th>
                                                    <!-- <th class="text-right"><?php //echo number_format($Gt_OtPay); 
                                                                                ?></th> -->

                                                    <th class="text-right"><?php echo number_format($Gt_Thr); ?></th>

                                                    <th class="text-center"><?php echo number_format($Gt_MinLate); ?></th>
                                                    <th class="text-right"><?php echo number_format($Gt_Denda); ?></th>

                                                    <th class="text-center"><?php echo number_format($Gt_LocAdjHour, 2); ?></th>
                                                    <th class="text-right"><?php echo number_format($Gt_LocAdjAmo); ?></th>

                                                    <th class="text-right"><?php echo number_format($GrandTotalSalary); ?></th>
                                                </tr>
                                            </tfoot>
                                        </table>

                                        <!-- jaminan & dummy start -->
                                    <?php
                                        //============> JAMINAN
                                        $q102 = mysqli_query($koneksi, "SELECT
                                                                        payroll_ms_employee_salary_jaminan.IdEmpJaminan,
                                                                        payroll_ms_employee_salary_jaminan.BaseAmountOption,
                                                                        ms_payroll_jaminan.NmJaminan,
                                                                        ms_payroll_jaminan.PersenDibayarPerusahaan,
                                                                        ms_payroll_jaminan.PersenDibayarEmployee,
                                                                        ms_payroll_jaminan.Min AS BatasBawahBenefit,
                                                                        ms_payroll_jaminan.Max AS BatasAtasBenerfit,
                                                                        ms_payroll_jaminan.MasukPenghasilanBruto,
                                                                        ms_payroll_jaminan.IdJaminan
                                                                    FROM
                                                                        payroll_ms_employee_salary_jaminan
                                                                        JOIN ms_payroll_jaminan ON payroll_ms_employee_salary_jaminan.IdJaminan = ms_payroll_jaminan.IdJaminan
                                                                    WHERE
                                                                        payroll_ms_employee_salary_jaminan.IdEmployee = '$IdEmp_Dba' AND
                                                                        payroll_ms_employee_salary_jaminan.StatusEmpJaminan = 'Y'
                                                                    ");
                                        $ada_jaminan = mysqli_num_rows($q102);


                                        $q100 = mysqli_query($koneksi, "SELECT
                                                                        payroll_ms_employee_dt.IdMsEmpDt AS IdDummy,
                                                                        payroll_ms_employee_dt.NmEmpDummy,
                                                                        payroll_ms_employee_dt.IdNumber AS NoKtpDummy,
                                                                        payroll_ms_employee_dt.NoKartuKeluarga AS NoKkDummy,
                                                                        payroll_ms_employee_dt.IdStatusPtkp AS IdStatusPtkpDummy,
                                                                        ms_status_ptkp.NmStatusPtkp AS NmStatusPtkpDummy,
                                                                        ms_status_ptkp.IdTerHd AS IdTerHdDummy,
                                                                        payroll_ms_employee_dt.RasioDummy,
                                                                        payroll_ms_employee_dt.Utama AS UtamaDummy
                                                                    FROM
                                                                        payroll_ms_employee_dt
                                                                        JOIN ms_status_ptkp ON payroll_ms_employee_dt.IdStatusPtkp = ms_status_ptkp.IdStatusPtkp
                                                                    WHERE
                                                                        payroll_ms_employee_dt.IdEmployee = '$IdEmp_Dba' AND
                                                                        payroll_ms_employee_dt.StatusEmpDt = 'Y'
                                                                    ");
                                        $ada_Dummy = mysqli_num_rows($q100);



                                        //=======> ADA DUMMY DATA
                                        if ($ada_Dummy > 0) {
                                            include 'View_DataPayroll_Dummy.php';
                                        }

                                        //=======> TIDAK ADA DUMMY DATA
                                        else {
                                            include 'View_DataPayroll_NonDummy.php';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>

            <input type="text" value="<?php echo $Periode_Hd; ?>" id="Periode_Hd_view" hidden readonly>
            <input type="text" value="<?php echo $TglCutoff_Hd; ?>" id="TglCutoff_Hd_view" hidden readonly>
            <input type="number" value="<?php echo $NoUrutKirim; ?>" name="JumlahDataKirim" readonly hidden>
            <input type="text" value="<?php echo formatBulanTahun($Periode_Hd); ?>" id="Periode_Hd_kata_view" hidden readonly>
            <input type="text" value="<?php echo $tglAwal; ?>" id="TglAwal_view" name="TglAwal_view" hidden readonly>
            <input type="text" value="<?php echo $tglAkhir; ?>" id="TglAkhir_view" name="TglAkhir_view" hidden readonly>

        </div>
    </div>

<?php
}
?>

<!-- Add Excel -->
<script>
    function AddImport() {
        $("#PesanError_AddImport, #Loading_AddImport, #BtnReset_AddImport").hide();
        $("#ModalTitle_AddImport").html("Import Fingerprint Data");
        $('#Form_AddImport').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormAddImport").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormAddImport").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastIdPay_view = $("#LastIdPay_view").val();
        $("#LastIdPay_FormAddImport").val(LastIdPay_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormAddImport").val(TabWindow_view).attr("readonly", "readonly");

        var Periode_Hd_view = $("#Periode_Hd_view").val();
        $("#Periode_Hd_FormAddImport").val(Periode_Hd_view).attr("readonly", "readonly");

        var TglCutoff_Hd_view = $("#TglCutoff_Hd_view").val();
        $("#TglCutoff_Hd_FormAddImport").val(TglCutoff_Hd_view).attr("readonly", "readonly");

    }
</script>

<!-- Del Excel -->
<script>
    function DelImport() {
        $("#PesanError_DelImport, #Loading_DelImport, #BtnReset_DelImport").hide();
        $("#ModalTitle_DelImport").html("Delete Import Data");
        $('#Form_DelImport').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormDelImport").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormDelImport").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastIdPay_view = $("#LastIdPay_view").val();
        $("#LastIdPay_FormDelImport").val(LastIdPay_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDelImport").val(TabWindow_view).attr("readonly", "readonly");

        var Periode_Hd_view = $("#Periode_Hd_view").val();
        $("#Periode_Hd_FormDelImport").val(Periode_Hd_view).attr("readonly", "readonly");

        var TglCutoff_Hd_view = $("#TglCutoff_Hd_view").val();
        $("#TglCutoff_Hd_FormDelImport").val(TglCutoff_Hd_view).attr("readonly", "readonly");

    }
</script>

<style>
    blockquote.quote-info {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
        min-height: 300px;
    }

    blockquote.quote-danger {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
        min-height: 300px;
    }
</style>

<!-- add special date -->
<script>
    function AddSpeDate() {
        $("#PesanError_AddSpeDate, #Loading_AddSpeDate, #BtnReset_AddSpeDate").hide();
        $("#ModalTitle_AddSpeDate").html("Add Special Date");
        $('#Form_AddSpeDate').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormAddSpeDate").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormAddSpeDate").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastIdPay_view = $("#LastIdPay_view").val();
        $("#LastIdPay_FormAddSpeDate").val(LastIdPay_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormAddSpeDate").val(TabWindow_view).attr("readonly", "readonly");

        var Periode_Hd_view = $("#Periode_Hd_view").val();
        $("#Periode_Hd_FormAddSpeDate").val(Periode_Hd_view).attr("readonly", "readonly");

        var TglCutoff_Hd_view = $("#TglCutoff_Hd_view").val();
        $("#TglCutoff_Hd_FormAddSpeDate").val(TglCutoff_Hd_view).attr("readonly", "readonly");

        var Periode_Hd_kata_view = $("#Periode_Hd_kata_view").val();
        $("#PeriodeKata_Hd_FormAddSpeDate").val(Periode_Hd_kata_view).attr("readonly", "readonly");

        var TglAwal_view = $("#TglAwal_view").val();
        $("#TglAwal_FormAddSpeDate").val(TglAwal_view).attr("readonly", "readonly");

        var TglAkhir_view = $("#TglAkhir_view").val();
        $("#TglAkhir_FormAddSpeDate").val(TglAkhir_view).attr("readonly", "readonly");



    }
</script>

<!-- edit special day -->
<script>
    function EditSpeDate(Id) {
        $("#PesanError_EditSpeDate, #Loading_EditSpeDate, #BtnReset_EditSpeDate").hide();
        $("#ModalTitle_EditSpeDate").html("Update Special Date");
        $('#Form_EditSpeDate').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormEditSpeDate").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormEditSpeDate").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastIdPay_view = $("#LastIdPay_view").val();
        $("#LastIdPay_FormEditSpeDate").val(LastIdPay_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormEditSpeDate").val(TabWindow_view).attr("readonly", "readonly");

        var Periode_Hd_view = $("#Periode_Hd_view").val();
        $("#Periode_Hd_FormEditSpeDate").val(Periode_Hd_view).attr("readonly", "readonly");

        var TglCutoff_Hd_view = $("#TglCutoff_Hd_view").val();
        $("#TglCutoff_Hd_FormEditSpeDate").val(TglCutoff_Hd_view).attr("readonly", "readonly");

        var Periode_Hd_kata_view = $("#Periode_Hd_kata_view").val();
        $("#PeriodeKata_Hd_FormEditSpeDate").val(Periode_Hd_kata_view).attr("readonly", "readonly");

        var TglAwal_view = $("#TglAwal_view").val();
        $("#TglAwal_FormEditSpeDate").val(TglAwal_view).attr("readonly", "readonly");

        var TglAkhir_view = $("#TglAkhir_view").val();
        $("#TglAkhir_FormEditSpeDate").val(TglAkhir_view).attr("readonly", "readonly");

        //content
        var IdPaySpeDay_view = $("#IdPaySpeDay_view-" + Id).val();
        $("#IdPaySpeDay_FormEditSpeDate").val(IdPaySpeDay_view).attr("readonly", "readonly");

        var SpecialDay_view = $("#SpecialDay_view-" + Id).val();
        $("#TglSpecial_FormEditSpeDate").val(SpecialDay_view);

        var KetPaySpeDay_view = $("#KetPaySpeDay_view-" + Id).val();
        $("#KetDate_FormEditSpeDate").val(KetPaySpeDay_view);

    }
</script>

<!-- Del special day -->
<script>
    function DelSpeDate(Id) {
        $("#PesanError_DelSpeDate, #Loading_DelSpeDate, #BtnReset_DelSpeDate").hide();
        $("#ModalTitle_DelSpeDate").html("Delete Special Date");
        $('#Form_DelSpeDate').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormDelSpeDate").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormDelSpeDate").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastIdPay_view = $("#LastIdPay_view").val();
        $("#LastIdPay_FormDelSpeDate").val(LastIdPay_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDelSpeDate").val(TabWindow_view).attr("readonly", "readonly");

        var Periode_Hd_view = $("#Periode_Hd_view").val();
        $("#Periode_Hd_FormDelSpeDate").val(Periode_Hd_view).attr("readonly", "readonly");

        var TglCutoff_Hd_view = $("#TglCutoff_Hd_view").val();
        $("#TglCutoff_Hd_FormDelSpeDate").val(TglCutoff_Hd_view).attr("readonly", "readonly");

        var Periode_Hd_kata_view = $("#Periode_Hd_kata_view").val();
        $("#PeriodeKata_Hd_FormDelSpeDate").val(Periode_Hd_kata_view).attr("readonly", "readonly");

        var TglAwal_view = $("#TglAwal_view").val();
        $("#TglAwal_FormDelSpeDate").val(TglAwal_view).attr("readonly", "readonly");

        var TglAkhir_view = $("#TglAkhir_view").val();
        $("#TglAkhir_FormDelSpeDate").val(TglAkhir_view).attr("readonly", "readonly");

        //content
        var IdPaySpeDay_view = $("#IdPaySpeDay_view-" + Id).val();
        $("#IdPaySpeDay_FormDelSpeDate").val(IdPaySpeDay_view).attr("readonly", "readonly");

        var SpecialDay_view = $("#SpecialDay_view-" + Id).val();
        $("#TglSpecial_FormDelSpeDate").val(SpecialDay_view).attr("readonly", "readonly");

        var KetPaySpeDay_view = $("#KetPaySpeDay_view-" + Id).val();
        $("#KetDate_FormDelSpeDate").val(KetPaySpeDay_view).attr("readonly", "readonly");

    }
</script>

<!-- add loan -->
<script>
    function AddLoan() {
        $("#PesanError_AddLoan, #Loading_AddLoan, #BtnReset_AddLoan").hide();
        $("#ModalTitle_AddLoan").html("Add Loan");
        $('#Form_AddLoan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormAddLoan").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormAddLoan").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastIdPay_view = $("#LastIdPay_view").val();
        $("#LastIdPay_FormAddLoan").val(LastIdPay_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormAddLoan").val(TabWindow_view).attr("readonly", "readonly");

        var Periode_Hd_view = $("#Periode_Hd_view").val();
        $("#Periode_Hd_FormAddLoan").val(Periode_Hd_view).attr("readonly", "readonly");

        var TglCutoff_Hd_view = $("#TglCutoff_Hd_view").val();
        $("#TglCutoff_Hd_FormAddLoan").val(TglCutoff_Hd_view).attr("readonly", "readonly");

        var Periode_Hd_kata_view = $("#Periode_Hd_kata_view").val();
        $("#PeriodeKata_Hd_FormAddLoan").val(Periode_Hd_kata_view).attr("readonly", "readonly");

        var TglAwal_view = $("#TglAwal_view").val();
        $("#TglAwal_FormAddLoan").val(TglAwal_view).attr("readonly", "readonly");

        var TglAkhir_view = $("#TglAkhir_view").val();
        $("#TglAkhir_FormAddLoan").val(TglAkhir_view).attr("readonly", "readonly");



    }
</script>

<!-- Del All loan -->
<script>
    function DelAllLoan() {
        $("#PesanError_DelAllLoan, #Loading_DelAllLoan, #BtnReset_DelAllLoan").hide();
        $("#ModalTitle_DelAllLoan").html("Delete All Loan");
        $('#Form_DelAllLoan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormDelAllLoan").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormDelAllLoan").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastIdPay_view = $("#LastIdPay_view").val();
        $("#LastIdPay_FormDelAllLoan").val(LastIdPay_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDelAllLoan").val(TabWindow_view).attr("readonly", "readonly");

        var Periode_Hd_view = $("#Periode_Hd_view").val();
        $("#Periode_Hd_FormDelAllLoan").val(Periode_Hd_view).attr("readonly", "readonly");

        var TglCutoff_Hd_view = $("#TglCutoff_Hd_view").val();
        $("#TglCutoff_Hd_FormDelAllLoan").val(TglCutoff_Hd_view).attr("readonly", "readonly");

        var Periode_Hd_kata_view = $("#Periode_Hd_kata_view").val();
        $("#PeriodeKata_Hd_FormDelAllLoan").val(Periode_Hd_kata_view).attr("readonly", "readonly");

        var TglAwal_view = $("#TglAwal_view").val();
        $("#TglAwal_FormDelAllLoan").val(TglAwal_view).attr("readonly", "readonly");

        var TglAkhir_view = $("#TglAkhir_view").val();
        $("#TglAkhir_FormDelAllLoan").val(TglAkhir_view).attr("readonly", "readonly");

    }
</script>

<!-- delete loan sartuan -->
<script>
    function DelLoanSat(id) {
        $("#PesanError_DelLoanSat, #Loading_DelLoanSat, #BtnReset_DelLoanSat").hide();
        $("#ModalTitle_DelLoanSat").html("Delete Single Loan");
        $('#Form_DelLoanSat').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormDelLoanSat").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormDelLoanSat").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastIdPay_view = $("#LastIdPay_view").val();
        $("#LastIdPay_FormDelLoanSat").val(LastIdPay_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDelLoanSat").val(TabWindow_view).attr("readonly", "readonly");

        var Periode_Hd_view = $("#Periode_Hd_view").val();
        $("#Periode_Hd_FormDelLoanSat").val(Periode_Hd_view).attr("readonly", "readonly");

        var TglCutoff_Hd_view = $("#TglCutoff_Hd_view").val();
        $("#TglCutoff_Hd_FormDelLoanSat").val(TglCutoff_Hd_view).attr("readonly", "readonly");

        var Periode_Hd_kata_view = $("#Periode_Hd_kata_view").val();
        $("#PeriodeKata_Hd_FormDelLoanSat").val(Periode_Hd_kata_view).attr("readonly", "readonly");

        var TglAwal_view = $("#TglAwal_view").val();
        $("#TglAwal_FormDelLoanSat").val(TglAwal_view).attr("readonly", "readonly");

        var TglAkhir_view = $("#TglAkhir_view").val();
        $("#TglAkhir_FormDelLoanSat").val(TglAkhir_view).attr("readonly", "readonly");

        var IdRptEmpLoanSatuan_view = $("#IdRptEmpLoanSatuan_view-" + id).val();
        $("#IdRptEmpLoanSatuan_FormDelLoanSat").val(IdRptEmpLoanSatuan_view).attr("readonly", "readonly");

        var IdEmpLoanSatuan_view = $("#IdEmpLoanSatuan_view-" + id).val();
        $("#IdEmpLoanSatuan_FormDelLoanSat").val(IdEmpLoanSatuan_view).attr("readonly", "readonly");

        var NmEmpLoanSatuan_view = $("#NmEmpLoanSatuan_view-" + id).val();
        $("#NmEmpLoanSatuan_FormDelLoanSat").val(NmEmpLoanSatuan_view).attr("readonly", "readonly");



    }
</script>



<!-- Add QR -->
<script>
    function AddQr() {
        $("#PesanError_AddQr, #Loading_AddQr, #BtnReset_AddQr").hide();
        $("#ModalTitle_AddQr").html("Import QR Data");
        $('#Form_AddQr').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectDefaultDetail_view = $("#IdProjectDefaultDetail_view").val();
        $("#IdProject_FormAddQr").val(IdProjectDefaultDetail_view).attr("readonly", "readonly");

        var NmProjectDefaultDetail_view = $("#NmProjectDefaultDetail_view").val();
        $("#NmProject_FormAddQr").val(NmProjectDefaultDetail_view).attr("readonly", "readonly");

        var LastIdPay_view = $("#LastIdPay_view").val();
        $("#LastIdPay_FormAddQr").val(LastIdPay_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormAddQr").val(TabWindow_view).attr("readonly", "readonly");

        var Periode_Hd_view = $("#Periode_Hd_view").val();
        $("#Periode_Hd_FormAddQr").val(Periode_Hd_view).attr("readonly", "readonly");

        var TglCutoff_Hd_view = $("#TglCutoff_Hd_view").val();
        $("#TglCutoff_Hd_FormAddQr").val(TglCutoff_Hd_view).attr("readonly", "readonly");

    }
</script>