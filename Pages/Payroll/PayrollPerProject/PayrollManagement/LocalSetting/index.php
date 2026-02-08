<?php
$q100 = mysqli_query($koneksi, "SELECT
                                        ms_payrollocal_setting.IdLocalSetting,
                                        ms_payrollocal_setting.Pph21,
                                        ms_payrollocal_setting.TglCutoff,
                                        ms_payrollocal_setting.PersenDailyPaid,
                                        ms_payrollocal_setting.UmpAmount,
                                        ms_payrollocal_setting.WajibLembur_1 AS WajibLembur_GpHourly,
                                        ms_payrollocal_setting.MaxJamLembur_1 AS MaxJamLemburWajib_GpHourly,
                                        ms_payrollocal_setting.PengaliLembur_1 AS PengaliLembur_GpHourly,
                                        ms_payrollocal_setting.StatusLocalSetting,
                                        ms_payrollocal_setting.Lat,
                                        ms_payrollocal_setting.Lon,
                                        ms_payrollocal_setting.RadiusAbsen,
                                        ms_payrollocal_setting.ZonaWaktu,
                                        ms_payrollocal_setting.UmurBarcode
                                    FROM
                                        ms_payrollocal_setting
                                    WHERE
                                        ms_payrollocal_setting.IdProject = '$IdProjectDefault'
                                ");
$ada_q100 = mysqli_num_rows($q100);

if ($ada_q100 <= 0) {
    echo '<quote class="text-warning">No local setting found. Please contact your system administrator</quote>';
} else {

    $data_q100 = mysqli_fetch_assoc($q100);
    $IdLocalSetting = $data_q100['IdLocalSetting'];
    $Pph21 = $data_q100['Pph21'];
    if ($Pph21 == 'T') {
        $Pph21Kata = 'Ditanggung';
    } else if ($Pph21 == 'P') {
        $Pph21Kata = 'Dipotong';
    }

    $TglCutoff = $data_q100['TglCutoff'];
    $PersenDailyPaid = $data_q100['PersenDailyPaid'];
    $UmpAmount = $data_q100['UmpAmount'];

    $WajibLembur_GpHourly  = $data_q100['WajibLembur_GpHourly'];
    if ($WajibLembur_GpHourly == 'Y') {
        $WajibLembur_GpHourly_Kata = 'YES';
    } else {
        $WajibLembur_GpHourly_Kata = 'NO';
    }

    $MaxJamLemburWajib_GpHourly  = $data_q100['MaxJamLemburWajib_GpHourly'];
    $PengaliLembur_GpHourly = $data_q100['PengaliLembur_GpHourly'];

    $StatusLocalSetting  = $data_q100['StatusLocalSetting'];
    if ($StatusLocalSetting == 'Y') {
        $StatusLocalSettingKata = 'Active';
    } else {
        $StatusLocalSettingKata = 'Passive';
    }

    //absen
    $Lat = $data_q100['Lat'];
    $Lon = $data_q100['Lon'];
    $RadiusAbsen = $data_q100['RadiusAbsen'];
    $ZonaWaktu = $data_q100['ZonaWaktu'];
    $UmurBarcode = $data_q100['UmurBarcode'];
?>

    <div class="row">
        <div class="col-sm">

            <!-- GENERAL -->
            <blockquote class='bg-dark quote-info'>
                <dl class="row">
                    <dt class="col-sm text-bold"><i>GENERAL</i></dt>
                    <dd class="col-sm"></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>ID</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $IdLocalSetting; ?></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Status</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $StatusLocalSettingKata; ?></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Pph 21</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $Pph21Kata; ?></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Cutoff Date</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $TglCutoff; ?></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Minimum Kehadiran</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $PersenDailyPaid . ' %'; ?></dd>
                    <dd class="col-sm text-warning"><i>Minimum kehadiran yang dapat di perhitungkan sebagai masuk kerja</i></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Upah Minimum Daerah</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3">Rp. <?php echo number_format($UmpAmount, 2); ?></dd>
                </dl>
            </blockquote>

            <!-- HOURLY RATE -->
            <blockquote class='bg-dark quote-success'>
                <dl class="row">
                    <dt class="col-sm text-bold"><i>Hourly rate salary</i></dt>
                    <dd class="col-sm"></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Mandatory overtime</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $WajibLembur_GpHourly_Kata; ?></dd>
                    <dd class="col-sm text-warning"><i>Lembur wajib yang diharuskan setelah jadwal reguler pulang kerja</i></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Max Overtime</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $MaxJamLemburWajib_GpHourly . ' Hour'; ?></dd>
                    <dd class="col-sm text-warning"><i>jam lembur yang diperhitungkan pada Mandatory overtime </i></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Mandatory overtime Rate</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $PengaliLembur_GpHourly . ' x Basic Salary'; ?></dd>
                </dl>










            </blockquote>

            <!-- LATE PINALTY -->
            <blockquote class='bg-dark quote-danger'>
                <dl class="row">
                    <dt class="col-sm text-bold"><i>Late Penalty</i></dt>
                    <dd class="col-sm"></dd>
                </dl>

                <?php
                $q101 = mysqli_query($koneksi, "SELECT
                                                    Menit,
                                                    NilaiDenda
                                                FROM
                                                    ms_payrolldenda
                                                WHERE
                                                    IdProject = '$IdProjectDefault'
                                                ");
                while ($data_q101 = mysqli_fetch_assoc($q101)) {
                    $Menit = $data_q101['Menit'];
                    $NilaiDenda = $data_q101['NilaiDenda'];

                    echo '
                            <dl class="row mb-0 hoverable">
                                <dd class="col-sm-2">' . $Menit . '</dd>
                                <dd class="col-sm-1 text-center">:</dd>
                                <dd class="col-sm-3">Rp. ' . number_format($NilaiDenda) . '</dd>
                            </dl>
                    
                    
                        ';
                }

                ?>





            </blockquote>

            <!-- ATTENDACE -->
            <blockquote class='bg-dark quote-secondary'>
                <dl class="row">
                    <dt class="col-sm text-bold"><i>Attendance</i></dt>
                    <dd class="col-sm"></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Latitude</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $Lat; ?></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Longitude</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $Lon; ?></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Minimum Radius</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo number_format($RadiusAbsen) . ' Meters'; ?></dd>
                    <dd class="col-sm text-warning"><i>Radius minimum user ke lokasi proyek untuk bisa generate barcode</i></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Timezone</i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $ZonaWaktu; ?></dd>
                </dl>

                <dl class="row mb-0 hoverable">
                    <dd class="col-sm-2"><i>Barcode expired in </i></dd>
                    <dd class="col-sm-1 text-center">:</dd>
                    <dd class="col-sm-3"><?php echo $UmurBarcode . ' Seconds'; ?></dd>
                    <dd class="col-sm text-warning"><i>Dihitung sejak barcode issued</i></dd>
                </dl>
            </blockquote>
        </div>
    </div>

    <style>
        blockquote.quote-info {
            border-left: 3px solid #17a2b8;
            padding-left: 1rem;
            margin: 1rem 0;
        }

        blockquote.quote-success {
            border-left: 3px solid #17a2b8;
            padding-left: 1rem;
            margin: 1rem 0;
        }

        blockquote.quote-danger {
            border-left: 3px solid #17a2b8;
            padding-left: 1rem;
            margin: 1rem 0;
        }

        blockquote.quote-secondary {
            border-left: 3px solid #17a2b8;
            padding-left: 1rem;
            margin: 1rem 0;
        }

        dl.row.hoverable {
            transition: background-color 0.2s ease;
        }

        dl.row.hoverable:hover {
            background-color: rgba(101, 105, 103, 0.48);
            cursor: pointer;
            border-radius: 4px;
        }
    </style>

<?php
}
?>