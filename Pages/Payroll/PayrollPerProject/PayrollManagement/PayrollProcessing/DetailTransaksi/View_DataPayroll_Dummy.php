<?php
while ($data_q100 = mysqli_fetch_assoc($q100)) {
    $IdDummy = $data_q100['IdDummy'];
    $NmEmpDummy = $data_q100['NmEmpDummy'];
    $NoKtpDummy = $data_q100['NoKtpDummy'];
    $NoKkDummy = $data_q100['NoKkDummy'];

    $NmStatusPtkpDummy = $data_q100['NmStatusPtkpDummy'];
    $IdTerHdDummy = $data_q100['IdTerHdDummy'];

    $RasioDummy = $data_q100['RasioDummy'];
    $TarifRasioDummy = $RasioDummy / 100;
    $UtamaDummy = $data_q100['UtamaDummy'];

    if ($UtamaDummy == 'Y') {
        $StatusSplit = 'P';
        $IdMsEmpDt = '0';
        $PotonganKabonSplit = $PotonganKabon;
    } else {
        $StatusSplit = 'C';
        $IdMsEmpDt = $IdDummy;
        $PotonganKabonSplit = 0;
    }

    //split area
    $GrandTotalSalary_Split = $GrandTotalSalary * $TarifRasioDummy;
    $TunjAbsen_Split  = $TunjAbsen * $TarifRasioDummy;
    $TotalAdjustment_Split = $TotalAdjustment * $TarifRasioDummy;

    $Gt_Gp_split = $Gt_Gp * $TarifRasioDummy;
    $Gt_Um_split = $Gt_Um * $TarifRasioDummy;
    $Gt_OtPay_split = $Gt_OtPay * $TarifRasioDummy;
    $Gt_Thr_split = $Gt_Thr * $TarifRasioDummy;
    $Gt_Denda_split = $Gt_Denda * $TarifRasioDummy;

    $Gt_LocalAdj_split = $Gt_LocAdjAmo * $TarifRasioDummy;


?>
    <div class='card'>
        <div class='card-body'>

            <!-- dummy header -->
            <div class='row'>
                <div class='col-sm'>
                    <ul>
                        <li>ID : <?php echo $IdDummy; ?></li>
                        <li>Name : <?php echo $NmEmpDummy; ?></li>
                    </ul>
                </div>
                <div class='col-sm'>
                    <ul>
                        <li>Default : <?php echo $UtamaDummy; ?></li>
                        <li>Ratio : <?php echo $RasioDummy; ?> %</li>
                    </ul>
                </div>
                <div class='col-sm'>
                    <ul>
                        <li>NIK : <?php echo $NoKtpDummy; ?></li>
                        <li>KK : <?php echo $NoKkDummy; ?></li>
                    </ul>
                </div>
                <div class='col-sm'>
                    <ul>
                        <li>PTKP : <?php echo $NmStatusPtkpDummy; ?></li>
                        <li>Tier : <?php echo $IdTerHdDummy; ?></li>
                    </ul>
                </div>
            </div>

            <?php
            //====> Dummy default
            if ($UtamaDummy == 'Y') {
                echo '<div class="row">';
                if ($ada_jaminan > 0) {
            ?>
                    <div class="col-sm">
                        <blockquote class='bg-dark quote-info'>
                            <dl class="row">
                                <dt class="col-sm text-bold"><i>Benefits</i></dt>
                                <dd class="col-sm"></dd>
                            </dl>

                            <table class="table table-sm table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Desc</th>
                                        <th class='text-right'>Base Amount</th>
                                        <th colspan="2" class='text-right'>Ditanggung Perusahaan</th>
                                        <th colspan="2" class='text-right'>Ditanggung Pegawai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $Gt_Benefit_DitanggungPerusahaan = 0;
                                    $Gt_Benefit_DitanggungPegawai = 0;

                                    $Gt_MasukPenghasilanBruto = 0;

                                    $UrutJam = 1;

                                    while ($data_q102 = mysqli_fetch_assoc($q102)) {
                                        $IdJaminan = $data_q102['IdJaminan'];
                                        $NmJaminan = $data_q102['NmJaminan'];
                                        $PersenDibayarPerusahaan = $data_q102['PersenDibayarPerusahaan'];
                                        $PersenDibayarEmployee = $data_q102['PersenDibayarEmployee'];

                                        $BatasBawahBenefit = $data_q102['BatasBawahBenefit'];
                                        $BatasAtasBenerfit = $data_q102['BatasAtasBenerfit'];

                                        $BaseAmountOption = $data_q102['BaseAmountOption'];

                                        if ($GrandTotalSalary_Split <= $UmpAmount) {
                                            $BenefitBase = $UmpAmount;
                                        } else {
                                            $BenefitBase = $GrandTotalSalary_Split;
                                        }

                                        if ($BenefitBase <= $BatasAtasBenerfit) {
                                            $BenefitBase = $BenefitBase;
                                        } else {
                                            $BenefitBase = $BatasAtasBenerfit;
                                        }

                                        $NilaiDibayarPerusahaan = round(($BenefitBase * $PersenDibayarPerusahaan) / 100);
                                        $NilaiDibayarPegawai = round(($BenefitBase * $PersenDibayarEmployee) / 100);


                                        $Gt_Benefit_DitanggungPerusahaan = $Gt_Benefit_DitanggungPerusahaan + $NilaiDibayarPerusahaan;
                                        $Gt_Benefit_DitanggungPegawai = $Gt_Benefit_DitanggungPegawai + $NilaiDibayarPegawai;

                                        if ($BaseAmountOption == 'N') {
                                            $BaseAmountOptionKata = 'Normal Base Tarif';
                                        } else {
                                            $BaseAmountOptionKata = 'Dummy Ratio Base Tarif';
                                        }

                                        $MasukPenghasilanBruto = $data_q102['MasukPenghasilanBruto'];
                                        if ($MasukPenghasilanBruto == 'Y') {
                                            $Gt_MasukPenghasilanBruto = $Gt_MasukPenghasilanBruto + $NilaiDibayarPerusahaan;
                                        }



                                        $SatuanPerJaminan = $NilaiDibayarPerusahaan + $NilaiDibayarPegawai;



                                        echo "
                                                <tr>
                                                    <td>$NmJaminan</td>
                                                    <td class='text-right'>" . number_format($BenefitBase) . "</td>
                                                    <td class='text-right'>$PersenDibayarPerusahaan %</td>
                                                    <td class='text-right'>" . number_format($NilaiDibayarPerusahaan) . "</td>
                                                    <td class='text-right'>$PersenDibayarEmployee %</td>
                                                    <td class='text-right'>" . number_format($NilaiDibayarPegawai) . "</td>
                                                </tr>
                                            ";

                                        echo "
                                            <input name = 'IdJaminan_send-$NoUrutKirim-$UrutJam' value='$IdJaminan' hidden readonly>
                                            <input name = 'JamPt_send-$NoUrutKirim-$UrutJam' value='$NilaiDibayarPerusahaan' hidden readonly>
                                            <input name = 'JamKary_send-$NoUrutKirim-$UrutJam' value='$NilaiDibayarPegawai' hidden readonly>
                                        ";

                                        $UrutJam++;
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3"><i class="fa-solid fa-gear"></i> <?php echo $BaseAmountOptionKata; ?></th>
                                        <th class="text-right"><?php echo number_format($Gt_Benefit_DitanggungPerusahaan); ?></th>
                                        <th></th>
                                        <th class="text-right"><?php echo number_format($Gt_Benefit_DitanggungPegawai); ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </blockquote>
                    </div>
                <?php
                } else {
                    $Gt_Benefit_DitanggungPerusahaan = 0;
                    $Gt_Benefit_DitanggungPegawai = 0;
                    $Gt_MasukPenghasilanBruto = 0;
                }


                //====> GENERAL ADJ
                $ada_GeneralAdj = 0;
                foreach ($dataAdj as $adj) {
                    if ($adj['IdEmp_Adj'] == $IdEmp_Dba) {
                        $ada_GeneralAdj++;
                    }
                }



                if ($ada_GeneralAdj > 0) {
                ?>
                    <div class="col-sm">
                        <blockquote class='bg-dark quote-info'>
                            <dl class="row">
                                <dt class="col-sm text-bold"><i>Adjustment</i></dt>
                                <dd class="col-sm"></dd>
                            </dl>

                            <table class="table table-sm table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Ajustment Type</th>
                                        <th>Description</th>
                                        <th class='text-right'>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $TotalAdjustment = 0;
                                    foreach ($dataAdj as $adj) {
                                        if ($adj['IdEmp_Adj'] == $IdEmp_Dba) {
                                            $IdKatDt_Adj = $adj['IdKatDt_Adj'];
                                            $NmKat_Adj = $adj['NmKat_Adj'];
                                            $TotalAdjDt_Adj = $adj['TotalAdjDt_Adj'];
                                            $KetAdjDt_Adj = $adj['KetAdjDt_Adj'];

                                            echo "
                                                <tr>
                                                    <td>$IdKatDt_Adj</td>
                                                    <td>$NmKat_Adj</td>
                                                    <td>$KetAdjDt_Adj</td>
                                                    <td  class='text-right'>" . number_format($TotalAdjDt_Adj) . "</td>
                                                </tr>
                                            ";

                                            $TotalAdjustment = $TotalAdjustment + $TotalAdjDt_Adj;
                                        }
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">TOTAL</th>
                                        <th class="text-right"><?php echo number_format($TotalAdjustment); ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </blockquote>
                    </div>
            <?php
                } else {
                    $TotalAdjustment = 0;
                }

                echo '</div>';
            }

            //bukan utama
            else {
                $Gt_Benefit_DitanggungPerusahaan = 0;
                $Gt_Benefit_DitanggungPegawai = 0;
                $Gt_MasukPenghasilanBruto = 0;
                $TotalAdjustment = 0;
            }


            //=======> PPH21
            $TaxBase_Kotor = $GrandTotalSalary_Split + $TunjAbsen_Split + $Gt_MasukPenghasilanBruto + $TotalAdjustment; //total sebelum pajak
            $TaxBase_Kotor_thp = $GrandTotalSalary_Split + $TunjAbsen_Split + $TotalAdjustment;

            //ditanggung kantor
            if ($Pph21_Hd == 'T') {
                $bruto_sementara = $TaxBase_Kotor;
                $PersenTer_lama = -1;
                $max_loop = 10;

                for ($i = 0; $i < $max_loop; $i++) {

                    // cari persen TER berdasarkan bruto yang baru
                    $q09 = mysqli_query($koneksi, "SELECT
                                                    PersenTer,
                                                    IdTerDt
                                                FROM
                                                    ms_ter_dt
                                                WHERE
                                                    IdTerHd = '$IdTerHdDummy' AND
                                                    StatusTerDt = 'Y' AND
                                                    $bruto_sementara BETWEEN MinAmount AND MaxAmount
                                                LIMIT 1
                                            ");

                    $data_q09 = mysqli_fetch_assoc($q09);
                    $PersenTer = floatval($data_q09['PersenTer']); // misal: 1.00
                    $tarif = $PersenTer / 100;
                    $IdTerDt = $data_q09['IdTerDt'];

                    if ($PersenTer == $PersenTer_lama) break; // TER stabil, selesai

                    $PersenTer_lama = $PersenTer;
                    $bruto_sementara = $TaxBase_Kotor / (1 - $tarif); // update bruto
                }

                $TaxBase = round($bruto_sementara);
                $JumlahTunjPajak = $TaxBase - $TaxBase_Kotor;


                $TakeHomePay = $TaxBase_Kotor_thp - $Gt_Benefit_DitanggungPegawai;
                $JumlahPajak = $JumlahTunjPajak;
            } else if ($Pph21_Hd == 'P') {
                $TaxBase = round($TaxBase_Kotor);
                $JumlahTunjPajak = 0;



                $q09 = mysqli_query($koneksi, "SELECT
                                        PersenTer,
                                        IdTerDt
                                    FROM
                                        ms_ter_dt
                                    WHERE
                                        IdTerHd = '$IdTerHdDummy' AND
                                        StatusTerDt = 'Y' AND
                                        $TaxBase BETWEEN MinAmount AND MaxAmount
                                    LIMIT 1
                                ");
                $data_q09 = mysqli_fetch_assoc($q09);
                $PersenTer = floatval($data_q09['PersenTer']); // misal: 1.00
                $tarif = $PersenTer / 100;
                $IdTerDt = $data_q09['IdTerDt'];

                $JumlahPajak = round($TaxBase * $tarif);
                $TakeHomePay = $TaxBase_Kotor_thp - $JumlahPajak - $Gt_Benefit_DitanggungPegawai;
            }

            $NetTransfer = $TakeHomePay + $PotonganKabonSplit;

            echo "
                    <div class='card'>
                        <div class='card-body bg-dark'>
                            <dl class='row col-sm-6'>
                                <dt class='col-sm-6 text-bold'>Resume</dt>
                                <dd class='col-sm-6 text-bold'> &nbsp; </dd>
                            
                                <dt class='col-sm-6 text-muted'>Basic Salary</dt>
                                <dd class='col-sm-6 text-right'>" . number_format($GrandTotalSalary_Split) . "</dd>

                                <dt class='col-sm-6 text-muted'>Attendance Allowance</dt>
                                <dd class='col-sm-6 text-right'>" . number_format($TunjAbsen_Split) . "</dd>

                                <dt class='col-sm-6 text-muted'>Total Adjustment</dt>
                                <dd class='col-sm-6 text-right'>" . number_format($TotalAdjustment) . "</dd>

                                <dt class='col-sm-6 text-muted'>Premi di bayar perusahaan (JKK, JKM, JKes)</dt>
                                <dd class='col-sm-6 text-right'>" . number_format($Gt_MasukPenghasilanBruto) . "</dd>

                                <dt class='col-sm-6 text-muted'>Tax allowance</dt>
                                <dd class='col-sm-6 text-right'>" . number_format($JumlahTunjPajak) . "</dd>

                                <dt class='col-sm-6 text-muted'>Taxbase</dt>
                                <dd class='col-sm-6 text-right'>" . number_format($TaxBase) . "</dd>

                                <dt class='col-sm-6 text-muted'>Tax PPH 21</dt>
                                <dd class='col-sm-6 text-right'>" . number_format(0 - $JumlahPajak) . "</dd>

                                <dt class='col-sm-6 text-muted'>Premi yang ditanggung pegawai</dt>
                                <dd class='col-sm-6 text-right'>" . number_format(0 - $Gt_Benefit_DitanggungPegawai) . "</dd>

                                <dt class='col-sm-6 text-muted'>Take-home pay</dt>
                                <dd class='col-sm-6 text-right'>" . number_format($TakeHomePay) . "</dd>

                                <dt class='col-sm-6 text-muted'>Loan Deduction</dt>
                                <dd class='col-sm-6 text-right'>" . number_format($PotonganKabonSplit) . "</dd>

                                <dt class='col-sm-6 text-muted'>Transferable Amount</dt>
                                <dd class='col-sm-6 text-right'>" . number_format($NetTransfer) . "</dd>
                            </dl>
                        </div>
                    </div>
                ";
            ?>

        </div>
    </div>



<?php
    echo "<input type='text' value='$IdEmp_Dba' name='IdEmpKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_Gp_split' name='BasicSalaryKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_Um_split' name='MealAloKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_OtPay_split' name='OvertimePayKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_Thr_split' name='ThrKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_Denda_split' name='LatePinaltyKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$TunjAbsen_Split' name='TunjAbsenKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$TotalAdjustment' name='AllAdjustmentKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_LocalAdj_split' name='LocalAdjKirim-$NoUrutKirim' readonly hidden>";

    //pajak2
    echo "<input type='text' value='$JumlahTunjPajak' name='TaxAloKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$TaxBase' name='TaxBaseKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$JumlahPajak' name='TaxAmountKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$TakeHomePay' name='TakeHomePayKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$IdTerDt' name='IdTerDtKirim-$NoUrutKirim' readonly hidden>";


    //benefits
    echo "<input type='text' value='$Gt_Benefit_DitanggungPerusahaan' name='TotalPremiDitanggungPerusahaanKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_Benefit_DitanggungPegawai' name='TotalPremiDitanggungPegawaiKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_MasukPenghasilanBruto' name='Gt_MasukPenghasilanBrutoKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$StatusSplit' name='StatusSplitKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$IdMsEmpDt' name='IdMsEmpDtKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='Y' name='SplitKirim-$NoUrutKirim' readonly hidden>";

    //loan kasbon
    echo "<input type='text' value='$PotonganKabonSplit' name='PotonganKabonKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$NetTransfer' name='NetTransferKirim-$NoUrutKirim' readonly hidden>";

    //jaminan
    echo "<input type='text' value='$ada_jaminan' name='ada_jaminanKirim-$NoUrutKirim' readonly hidden>";

    $NoUrutKirim++;
}
