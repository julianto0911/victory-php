<style>
    thead tr:first-child th {
        position: sticky;
        top: 0;
        z-index: 1;
        background: #343a40;
        /* warna header, bisa diganti */
        color: white;
        /* biar jelas */
    }

    thead tr:nth-child(2) th {
        position: sticky;
        top: 32px;
        /* sesuaikan dengan tinggi row pertama */
        z-index: 1;
        background: #343a40;
        color: white;
    }
</style>

<!-- KASBON INFO -->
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
                                                <input type="hidden" id="IdSpkUpahHd_Cn-<?php echo $NoUrutCn; ?>" name="IdSpkUpahHd_Cn-<?php echo $NoUrutCn; ?>" value="<?php echo $IdSpkUpahHd_Cn; ?>">
                                            </td>
                                            <td><?php echo $NmProject_Cn; ?></td>
                                            <td class="text-right"><?php echo number_format($TotalUpahCnDt_Cn, 2); ?></td>
                                            <td class="text-right"><?php echo number_format($JumlahSudahBayar_Cn, 2); ?></td>
                                            <td class="text-right">
                                                <?php echo number_format($SisaKasbon_Cn, 2); ?>
                                                <input type="hidden" id="SisaKasbon_Cn-<?php echo $NoUrutCn; ?>" name="SisaKasbon_Cn-<?php echo $NoUrutCn; ?>" value="<?php echo $SisaKasbon_Cn; ?>">
                                            </td>
                                            <td class="text-right">
                                                <input
                                                    type="text"
                                                    id="Bayar_Cn-<?php echo $NoUrutCn; ?>"
                                                    name="Bayar_Cn-<?php echo $NoUrutCn; ?>"
                                                    class="form-control form-control-sm text-right"
                                                    value="<?php echo number_format($JumlahBayarSave, 2); ?>"
                                                    <?php echo ($SisaKasbon_Cn == 0) ? 'readonly' : ''; ?>>
                                            </td>

                                        </tr>
                                <?php
                                        $NoUrutCn++;
                                    }
                                    echo "<input id='JumlahCn' name='JumlahCn' value='$NoUrutCn' hidden>";
                                }

                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="6" class="text-right">Total Bayar Sekarang</th>
                                    <th class="text-right">
                                        <input type="text" id="TotalBayarInput" name="TotalBayarInput" class="form-control text-right form-control-sm" readonly>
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

<!-- OPNAME INFORMATION -->
<div class='row'>
    <div class='col '>
        <blockquote class='quote-info'>
            <Div class="row">
                <div class="col header-line-info">
                    <span class="h6 text-info text-bold">OPNAME INFORMATION</span>
                </div>
            </Div>
            <div class='row mb-1'>
                <div class='col-3'>Opname No</div>
                <div class='col-1'>:</div>
                <div class='col'><?php echo $IdOpnameUpahHd_Open; ?></div>
            </div>


            <div class='row mb-1'>
                <div class='col-3'>Opname Date</div>
                <div class='col-1'>:</div>
                <div class='col'>
                    <div class='input-group date' id='TglOp1' data-target-input='nearest'>
                        <input type='text' class='form-control datepicker-input form-control-sm col' data-target='#TglOp1' id='TglOp_FormOpen' name='TglOp_FormOpen' value='<?php echo datependek($TglDoc_Open); ?>' required />
                        <div class='input-group-append' data-target='#TglOp1' data-toggle='datetimepicker'>
                            <div class='input-group-text'><i class='fa fa-calendar'></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class='row mb-1'>
                <div class='col-3'>Progress Periode</div>
                <div class='col-1'>:</div>
                <div class='col'>
                    <div class='input-group date' id='StartOp1' data-target-input='nearest'>
                        <input type='text' class='form-control datepicker-input form-control-sm col' data-target='#StartOp1' id='StartOp_FormOpen' name='StartOp_FormOpen' value='<?php echo datependek($TglMulai_Open); ?>' required />
                        <div class='input-group-append' data-target='#StartOp1' data-toggle='datetimepicker'>
                            <div class='input-group-text'><i class='fa fa-calendar'></i></div>
                        </div>
                    </div>
                </div>
                <div class='col'>
                    <div class='input-group date' id='EndOp1' data-target-input='nearest'>
                        <input type='text' class='form-control datepicker-input form-control-sm col' data-target='#EndOp1' id='EndOp_FormOpen' name='EndOp_FormOpen' value='<?php echo datependek($TglSelesai_Open); ?>' required />
                        <div class='input-group-append' data-target='#EndOp1' data-toggle='datetimepicker'>
                            <div class='input-group-text'><i class='fa fa-calendar'></i></div>
                        </div>
                    </div>
                </div>

            </div>

            <div class='row mb-1'>
                <div class='col-3'>Jumlah Tukang</div>
                <div class='col-1'>:</div>
                <div class='col'><input type='number' id='JumlahTukang_FormOpen' name='JumlahTukang_FormOpen' value='<?php echo $JumlahTukang_Open; ?>' class='form-control form-control-sm' required></div>
            </div>

            <div class='row form-group'>
                <div class='col-3'>Description</div>
                <div class='col-1'>:</div>
                <div class='col'><textarea id='CatOpnameHd_FormOpen' name='CatOpnameHd_FormOpen' class='form-control form-control-sm'><?php echo $CatatanHd_Open; ?></textarea></div>
            </div>
        </blockquote>
    </div>
</div>

<blockquote class='quote-info'>
    <div class="col">
        <Div class="row">
            <div class="col header-line-info">
                <span class="h6 text-info text-bold">OPNAME DETAIL</span>
            </div>
        </Div>
        <Div class="row">
            <div class="col">
                <?php

                //DETAIL
                $UrutSemua = 1;
                $q210 = mysqli_query($koneksi, "SELECT
                                                tr_spk_upah_group_dt.Urutan AS Urutan_OpenDet,
                                                tr_spk_upah_group_dt.NmGroup AS NmGroup_OpenDet,
                                                tr_spk_upah_group_dt.KdPekerjaan AS KdPekerjaan_OpenDet
                                            FROM
                                                tr_spk_upah_group_dt
                                            WHERE
                                                tr_spk_upah_group_dt.IdSpkUpahHd = '$IdSpkUpahHd'
                                            ORDER BY
                                                tr_spk_upah_group_dt.Urutan
                                        ");


                while ($data_q210 = mysqli_fetch_assoc($q210)) {
                    $Urutan_OpenDet = $data_q210['Urutan_OpenDet'];
                    $NmGroup_OpenDet = $data_q210['NmGroup_OpenDet'];
                    $KdPekerjaan_OpenDet  = $data_q210['KdPekerjaan_OpenDet'];



                ?>

                    <div class='row'>
                        <div class='col text-bold text-warning'><?php echo $Urutan_OpenDet . ' - ' . $NmGroup_OpenDet; ?></div>
                    </div>

                    <div style="max-height:600px; overflow-y:auto;">
                        <div class='row'>
                            <div class='col'>
                                <table class="table table-sm table-hover" style="width:100%">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th rowspan="2" class="align-middle">No</th>
                                            <th rowspan="2" class="align-middle">Name</th>
                                            <th rowspan="2" class="align-middle">Detail</th>
                                            <th rowspan="2" class="align-middle">Unit</th>
                                            <th rowspan="2" class="col-1 text-center align-middle">SPK</th>
                                            <th colspan="2" class="col-2 text-center">Sampai Periode Lalu</th>
                                            <th colspan="2" class="col-2 text-center">Sampai Hari Ini</th>


                                        </tr>
                                        <tr>
                                            <th class="text-right">Vol</th>
                                            <th class="text-right">Persen</th>
                                            <th class="text-right">Vol</th>
                                            <th class="text-right">Persen</th>


                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        $q211 = mysqli_query($koneksi, "SELECT
                                                                        tr_spk_upah_dt.IdSpkUpahDt  AS IdSpkUpahDt_OpenDet,
                                                                        tr_spk_upah_dt.NmPekerjaan AS NmPekerjaan_OpenDet,
                                                                        tr_spk_upah_dt.UraianPekerjaan AS UraianPekerjaan_OpenDet,
                                                                        tr_spk_upah_dt.UrutanDalamGroup AS UrutanDalamGroup_OpenDet,
                                                                        ms_item_satuan.NmMsItemSat AS NmMsItemSat_OpenDet,
                                                                        tr_spk_upah_dt.Volume AS Vol_OpenDet,
                                                                        tr_spk_upah_dt.HargaSatuan AS HargaSatuan_OpenDet
                                                                    FROM
                                                                        tr_spk_upah_dt
                                                                        JOIN ms_item_satuan ON tr_spk_upah_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                                    WHERE
                                                                        tr_spk_upah_dt.IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                                        tr_spk_upah_dt.KdPekerjaan = '$KdPekerjaan_OpenDet' AND
                                                                        tr_spk_upah_dt.StatusSpkUpahDt = 'b'
                                                                    ORDER BY
                                                                        UrutanDalamGroup
                                                                    ");
                                        while ($data_q211 = mysqli_fetch_assoc($q211)) {
                                            $IdSpkUpahDt_OpenDet = $data_q211['IdSpkUpahDt_OpenDet'];
                                            $UrutanDalamGroup_OpenDet = $data_q211['UrutanDalamGroup_OpenDet'];
                                            $NmPekerjaan_OpenDet = $data_q211['NmPekerjaan_OpenDet'];
                                            $UraianPekerjaan_OpenDet  = $data_q211['UraianPekerjaan_OpenDet'];
                                            $NmMsItemSat_OpenDet = $data_q211['NmMsItemSat_OpenDet'];

                                            $Vol_OpenDet = (float)$data_q211['Vol_OpenDet'];
                                            $HargaSatuan_OpenDet = $data_q211['HargaSatuan_OpenDet'];


                                            //mengambil sampai periode lalu
                                            $q212 = mysqli_query($koneksi, "SELECT
                                                                            SUM(tr_opname_upah_dt.OpnameVolume) AS Vol_TotalLalu
                                                                        from
                                                                            tr_opname_upah_dt
                                                                        where
                                                                            tr_opname_upah_dt.IdSpkUpahDt = '$IdSpkUpahDt_OpenDet' AND
                                                                            tr_opname_upah_dt.IdOpnameUpahHd != '$IdOpnameUpahHd_Open'
                                                                    ");
                                            $data_q212 = mysqli_fetch_assoc($q212);
                                            $Vol_TotalLalu = (float)$data_q212['Vol_TotalLalu'];

                                            $Persen_TotalLalu =  ($Vol_TotalLalu / $Vol_OpenDet) * 100;
                                            if($Persen_TotalLalu >= 100){
                                                $Persen_TotalLalu = 100.00;
                                            } 

                                            //sudah ada data yang di save
                                            $q213 = mysqli_query($koneksi, "SELECT
                                                                            OpnameVolume AS VolOpSave
                                                                        FROM
                                                                            tr_opname_upah_dt
                                                                        WHERE
                                                                            IdOpnameUpahHd = '$IdOpnameUpahHd_Open' AND
                                                                            IdSpkUpahDt = '$IdSpkUpahDt_OpenDet' 
                                                                    ");
                                            $data_q213 = mysqli_fetch_assoc($q213);
                                            $VolOpSave = (float)($data_q213 && isset($data_q213['VolOpSave'])) ? $data_q213['VolOpSave'] : 0;


                                            $Vol_SaatIni = $Vol_TotalLalu + $VolOpSave;
                                            $Persen_SaatIni = ($Vol_OpenDet > 0) ? ($Vol_SaatIni / $Vol_OpenDet) * 100 : 0;
                                            if($Persen_SaatIni >= 100){
                                                $Persen_SaatIni = 100.00;
                                            }

                                            $AmountBaris = (float)($VolOpSave * $HargaSatuan_OpenDet);
                                        ?>
                                            <tr>
                                                <td><?php echo $UrutanDalamGroup_OpenDet;
                                                    ?><?php //echo $IdSpkUpahDt_OpenDet; 
                                                        ?></td>
                                                <td><?php echo $NmPekerjaan_OpenDet; ?></td>
                                                <td><?php echo $UraianPekerjaan_OpenDet; ?></td>
                                                <td><?php echo $NmMsItemSat_OpenDet; ?></td>

                                                <!-- spk -->
                                                <td class="text-right">
                                                    <?php echo number_format($Vol_OpenDet, 2); ?>
                                                    <input id="Vol_OpenDet-<?php echo $UrutSemua; ?>"
                                                        name="Vol_OpenDet-<?php echo $UrutSemua; ?>"
                                                        value="<?php echo $Vol_OpenDet; ?>" hidden>
                                                </td>

                                                <!-- sampai periode lalu -->
                                                <td class="text-right">
                                                    <?php echo number_format($Vol_TotalLalu, 2); ?>
                                                    <input id="Vol_TotalLalu-<?php echo $UrutSemua; ?>" name="Vol_TotalLalu-<?php echo $UrutSemua; ?>" value="<?php echo number_format($Vol_TotalLalu, 2); ?>" hidden>
                                                </td>
                                                <td class="text-right">
                                                    <?php echo number_format($Persen_TotalLalu, 2); ?>
                                                    <input id="Persen_TotalLalu-<?php echo $UrutSemua; ?>" name="Persen_TotalLalu-<?php echo $UrutSemua; ?>" value="<?php echo number_format($Persen_TotalLalu,2); ?>" hidden>
                                                </td>


                                                <!-- sampai saat ini -->
                                                <td>
                                                    <input class="form-control form-control-sm text-right"
                                                        id="Vol_SaatIni-<?php echo $UrutSemua; ?>"
                                                        name="Vol_SaatIni-<?php echo $UrutSemua; ?>"
                                                        value="<?php echo number_format($Vol_SaatIni, 2); ?>" required>
                                                </td>
                                                <td>
                                                    <input class="form-control form-control-sm text-right"
                                                        id="Persen_SaatIni-<?php echo $UrutSemua; ?>"
                                                        name="Persen_SaatIni-<?php echo $UrutSemua; ?>"
                                                        value="<?php echo number_format($Persen_SaatIni, 2); ?>" required>
                                                </td>

                                            </tr>

                                            <input id="IdSpkUpahDt_OpenDet-<?php echo $UrutSemua; ?>" name="IdSpkUpahDt_OpenDet-<?php echo $UrutSemua; ?>" value="<?php echo $IdSpkUpahDt_OpenDet; ?>" hidden>

                                        <?php
                                            $UrutSemua++;
                                        }
                                        ?>

                                    </tbody>


                                </table>
                            </div>
                        </div>
                    </div>

                    <br>

                <?php
                }


                echo '<input id="JumlahData" name="JumlahData" value="' . $UrutSemua . '" hidden>';

                ?>
            </div>
        </Div>
    </div>
</blockquote>

<!-- datetime -->
<script>
    $(document).ready(function() {
        const TglOp1 = new tempusDominus.TempusDominus(document.getElementById('TglOp1'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });

        const StartOp1 = new tempusDominus.TempusDominus(document.getElementById('StartOp1'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });

        const EndOp1 = new tempusDominus.TempusDominus(document.getElementById('EndOp1'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });
    });
</script>

<!--validasi -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // cegah submit form pakai Enter
        document.querySelectorAll("input").forEach(function(input) {
            input.addEventListener("keypress", function(e) {
                if (e.key === "Enter") {
                    e.preventDefault();
                    return false;
                }
            });
        });

        const form = document.querySelector("form");
        const startInput = document.getElementById("StartOp_FormOpen");
        const endInput = document.getElementById("EndOp_FormOpen");
        const TglAwalPeriodeBaru = "<?= date('d-m-Y', strtotime($TglAwalPeriodeBaru)) ?>";
        const JumlahData = parseInt("<?= $UrutSemua - 1 ?>");

        // Fungsi untuk memformat angka dengan pemisah ribuan
        function formatNumber(input) {
            // Hapus semua karakter selain digit dan desimal
            let value = input.value.replace(/[^\d.]/g, '');

            // Pisahkan bagian integer dan desimal
            let parts = value.split('.');
            let integerPart = parts[0];
            let decimalPart = parts.length > 1 ? '.' + parts[1].substring(0, 2) : '';

            // Tambahkan pemisah ribuan
            integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');

            // Gabungkan kembali
            input.value = integerPart + decimalPart;

            return parseFloat(value.replace(/,/g, '')) || 0;
        }

        // Fungsi untuk memformat angka dengan 2 digit desimal
        function format2Digit(input) {
            if (input && input.value !== "") {
                // Hapus format terlebih dahulu, lalu format ke 2 digit
                let numericValue = parseFloat(input.value.replace(/,/g, '')) || 0;
                input.value = numericValue.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }
        }

        function parseDate(str) {
            if (!str) return null;
            let parts = str.split("-");
            return new Date(parts[2], parts[1] - 1, parts[0]);
        }

        function validateDates() {
            let startDate = parseDate(startInput.value);
            let endDate = parseDate(endInput.value);
            let awalPeriode = parseDate(TglAwalPeriodeBaru);

            if (startDate && endDate && startDate > endDate) {
                alert("Tanggal Mulai tidak boleh lebih besar dari Tanggal Selesai!");
                startInput.value = "";
                startInput.focus();
                return false;
            }

            if (startDate && awalPeriode && startDate.getTime() !== awalPeriode.getTime()) {
                alert("Tanggal Mulai harus sama dengan periode opname terakhir: " + TglAwalPeriodeBaru);
                startInput.value = "";
                startInput.focus();
                return false;
            }

            return true;
        }

        // ==== SIMPAN NILAI VALID AWAL ====
        for (let i = 1; i <= JumlahData; i++) {
            let persenEl = document.getElementById("Persen_SaatIni-" + i);
            let volEl = document.getElementById("Vol_SaatIni-" + i);

            if (persenEl) persenEl.dataset.lastValid = persenEl.value;
            if (volEl) volEl.dataset.lastValid = volEl.value;
        }

        function validatePercent() {
            for (let i = 1; i <= JumlahData; i++) {
                let persenLalu = parseFloat(document.getElementById("Persen_TotalLalu-" + i).value) || 0;
                let persenNowEl = document.getElementById("Persen_SaatIni-" + i);
                let volNowEl = document.getElementById("Vol_SaatIni-" + i);
                let volOpenDetEl = document.getElementById("Vol_OpenDet-" + i);

                // Dapatkan nilai numerik (tanpa format)
                let persenNow = parseFloat(persenNowEl.value) || 0;

                if (persenNow < persenLalu) {
                    alert("Persen Saat Ini (baris " + i + ") tidak boleh lebih kecil dari Persen Sampai Periode Lalu (" + persenLalu.toFixed(2) + "%)!");
                    persenNowEl.value = persenNowEl.dataset.lastValid;

                    // Sinkron balik ke volume
                    if (volNowEl && volOpenDetEl) {
                        let volOpenDet = parseFloat(volOpenDetEl.value) || 0;
                        let volNow = ((parseFloat(persenNowEl.value) || 0) / 100 * volOpenDet);
                        volNowEl.value = volNow.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                    }

                    persenNowEl.focus();
                    return false;
                }

                if (persenNow > 100) {
                    alert("Persen Saat Ini (baris " + i + ") tidak boleh lebih besar dari 100%!");
                    persenNowEl.value = persenNowEl.dataset.lastValid;

                    // Sinkron balik ke volume
                    if (volNowEl && volOpenDetEl) {
                        let volOpenDet = parseFloat(volOpenDetEl.value) || 0;
                        let volNow = ((parseFloat(persenNowEl.value) || 0) / 100 * volOpenDet);
                        volNowEl.value = volNow.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                    }

                    persenNowEl.focus();
                    return false;
                }

                // Kalau valid update lastValid
                persenNowEl.dataset.lastValid = persenNowEl.value;
                if (volNowEl) volNowEl.dataset.lastValid = volNowEl.value;
            }
            return true;
        }


        function validateVolume() {
            for (let i = 1; i <= JumlahData; i++) {
                let volLalu = parseFloat(document.getElementById("Vol_TotalLalu-" + i).value) || 0;
                let volNowEl = document.getElementById("Vol_SaatIni-" + i);
                let persenNowEl = document.getElementById("Persen_SaatIni-" + i);
                let volOpenDetEl = document.getElementById("Vol_OpenDet-" + i);

                // Dapatkan nilai numerik (tanpa format)
                let VolNow = parseFloat(volNowEl.value.replace(/,/g, '')) || 0;
                let VolOpenDet = parseFloat(volOpenDetEl.value) || 0;

                if (VolNow < volLalu) {
                    alert("Volume Saat Ini (baris " + i + ") tidak boleh lebih kecil dari Volume Sampai Periode Lalu (" + volLalu.toFixed(2) + ")!");
                    volNowEl.value = volNowEl.dataset.lastValid || "0.00";
                    formatNumber(volNowEl); // Format ulang

                    // Sinkron balik ke persentase
                    if (persenNowEl && volOpenDetEl) {
                        let persen = (parseFloat(volNowEl.value.replace(/,/g, '')) || 0) / VolOpenDet * 100;
                        persenNowEl.value = persen.toFixed(2);
                    }

                    volNowEl.focus();
                    return false;
                }

                if (VolNow > VolOpenDet) {
                    alert("Volume Saat Ini (baris " + i + ") tidak boleh lebih besar dari Volume SPK (" + VolOpenDet.toFixed(2) + ")!");
                    volNowEl.value = volNowEl.dataset.lastValid || "0.00";
                    formatNumber(volNowEl); // Format ulang

                    // Sinkron balik ke persentase
                    if (persenNowEl && volOpenDetEl) {
                        let persen = (parseFloat(volNowEl.value.replace(/,/g, '')) || 0) / VolOpenDet * 100;
                        persenNowEl.value = persen.toFixed(2);
                    }

                    volNowEl.focus();
                    return false;
                }

                volNowEl.dataset.lastValid = volNowEl.value;
                if (persenNowEl) persenNowEl.dataset.lastValid = persenNowEl.value;
            }
            return true;
        }

        function validateBayarCn() {
            let jumlahCn = parseInt(document.getElementById("JumlahCn")?.value) || 0;

            for (let i = 1; i < jumlahCn; i++) {
                let bayarEl = document.getElementById("Bayar_Cn-" + i);
                let sisaKasbonEl = document.getElementById("SisaKasbon_Cn-" + i);

                if (bayarEl && sisaKasbonEl) {
                    // Dapatkan nilai numerik (tanpa format)
                    let bayar = parseFloat(bayarEl.value.replace(/,/g, '')) || 0;
                    let sisaKasbon = parseFloat(sisaKasbonEl.value) || 0;

                    if (bayar > sisaKasbon) {
                        alert("Bayar (baris " + i + ") tidak boleh lebih besar dari Sisa Kasbon (" + sisaKasbon.toFixed(2) + ")");
                        // Kembalikan ke nilai valid sebelumnya
                        bayarEl.value = bayarEl.dataset.lastValid || "0.00";
                        formatNumber(bayarEl); // Format ulang
                        bayarEl.focus();
                        return false;
                    }

                    // Kalau valid, update lastValid
                    bayarEl.dataset.lastValid = bayarEl.value;
                }
            }
            return true;
        }

        form.addEventListener("submit", function(e) {
            if (!validateDates() || !validatePercent() || !validateVolume() || !validateBayarCn()) {
                e.preventDefault();
            }
        });

        startInput.addEventListener("change", validateDates);
        endInput.addEventListener("change", validateDates);

        // Fungsi untuk menghitung total Bayar CN
        /*
        function hitungTotalBayarCn() {
            let jumlahCn = parseInt(document.getElementById("JumlahCn")?.value) || 0;
            let total = 0;

            for (let i = 1; i < jumlahCn; i++) {
                let bayarEl = document.getElementById("Bayar_Cn-" + i);
                if (bayarEl) {
                    // Hapus format untuk perhitungan
                    let val = bayarEl.value.replace(/,/g, '');
                    total += parseFloat(val) || 0;
                }
            }

            document.getElementById("TotalBayarCn").innerText = total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
        */
        function hitungTotalBayarCn() {
            let jumlahCn = parseInt(document.getElementById("JumlahCn")?.value) || 0;
            let total = 0;

            for (let i = 1; i < jumlahCn; i++) {
                let bayarEl = document.getElementById("Bayar_Cn-" + i);
                if (bayarEl) {
                    let val = bayarEl.value.replace(/,/g, '');
                    total += parseFloat(val) || 0;
                }
            }

            // Set hasil ke input, bukan span
            document.getElementById("TotalBayarInput").value = total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }


        // Inisialisasi format untuk semua input Bayar CN
        for (let i = 1; i < (parseInt(document.getElementById("JumlahCn")?.value) || 0); i++) {
            let bayarEl = document.getElementById("Bayar_Cn-" + i);
            if (bayarEl) {
                // Format nilai awal
                formatNumber(bayarEl);
                bayarEl.dataset.lastValid = bayarEl.value;

                // Event listener untuk input
                bayarEl.addEventListener("input", function() {
                    formatNumber(bayarEl);
                    hitungTotalBayarCn();
                    validateBayarCn();
                });

                // Event listener untuk blur (saat keluar dari input)
                bayarEl.addEventListener("blur", function() {
                    // Pastikan format konsisten
                    format2Digit(bayarEl);
                    hitungTotalBayarCn();
                    validateBayarCn();
                });
            }
        }

        // Inisialisasi format untuk semua input Vol_SaatIni
        for (let i = 1; i <= JumlahData; i++) {
            let volInput = document.getElementById("Vol_SaatIni-" + i);
            let persenInput = document.getElementById("Persen_SaatIni-" + i);
            let volOpenDetEl = document.getElementById("Vol_OpenDet-" + i);

            if (volInput) {
                // Format nilai awal
                formatNumber(volInput);
                volInput.dataset.lastValid = volInput.value;

                // Event listener untuk input
                volInput.addEventListener("input", function() {
                    formatNumber(volInput);

                    // Update persentase
                    if (persenInput && volOpenDetEl) {
                        let volOpenDet = parseFloat(volOpenDetEl.value) || 0;
                        let volNow = parseFloat(volInput.value.replace(/,/g, '')) || 0;
                        let persen = (volNow / volOpenDet) * 100;
                        persenInput.value = persen.toFixed(2);
                    }
                });

                // Event listener untuk blur (saat keluar dari input) - TAMBAHKAN VALIDASI DI SINI
                volInput.addEventListener("blur", function() {
                    // Pastikan format konsisten
                    format2Digit(volInput);

                    // Update persentase
                    if (persenInput && volOpenDetEl) {
                        let volOpenDet = parseFloat(volOpenDetEl.value) || 0;
                        let volNow = parseFloat(volInput.value.replace(/,/g, '')) || 0;
                        let persen = (volNow / volOpenDet) * 100;
                        persenInput.value = persen.toFixed(2);
                    }

                    // VALIDASI VOLUME - tambahkan di sini
                    validateVolume();
                });
            }

            if (persenInput) {
                // Event listener untuk persentase (dua arah)
                persenInput.addEventListener("input", function() {
                    if (volInput && volOpenDetEl) {
                        let persen = parseFloat(persenInput.value) || 0;
                        let volOpenDet = parseFloat(volOpenDetEl.value) || 0;
                        let volNow = (persen / 100) * volOpenDet;
                        volInput.value = volNow.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                    }
                });

                persenInput.addEventListener("blur", function() {
                    format2Digit(persenInput);

                    // VALIDASI PERSENTASE - tambahkan di sini
                    validatePercent();
                });
            }
        }



        // Jalankan hitung awal
        hitungTotalBayarCn();

    });
</script>