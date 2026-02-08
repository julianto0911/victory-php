<div class="row">
    <?php
    //==========> ADA JAMINAN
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

                            if ($GrandTotalSalary <= $UmpAmount) {
                                $BenefitBase = $UmpAmount;
                            } else {
                                $BenefitBase = $GrandTotalSalary;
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
                                <input name = 'IdJaminan_send-$NoUrutKirim-$UrutJam' value='$IdJaminan' hidden>
                                <input name = 'JamPt_send-$NoUrutKirim-$UrutJam' value='$NilaiDibayarPerusahaan' hidden>
                                <input name = 'JamKary_send-$NoUrutKirim-$UrutJam' value='$NilaiDibayarPegawai' hidden>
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
    ?>


    <?php
    /*
    //==========>  ADJUSTMENT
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
                        while ($data_q103 = mysqli_fetch_assoc($q103)) {
                            $IdKatDt_Adj = $data_q103['IdKatDt_Adj'];
                            $NmKat_Adj = $data_q103['NmKat_Adj'];
                            $TotalAdjDt_Adj = $data_q103['TotalAdjDt_Adj'];
                            $KetAdjDt_Adj = $data_q103['KetAdjDt_Adj'];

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
    */

    //==========>  ADJUSTMENT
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

                                //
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


    //=======> PPH21
    $TaxBase_Kotor = $GrandTotalSalary + $TunjAbsen + $Gt_MasukPenghasilanBruto + $TotalAdjustment; //total sebelum pajak
    $TaxBase_Kotor_thp = $GrandTotalSalary + $TunjAbsen + $TotalAdjustment;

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
                                            IdTerHd = '$IdTerHd_Dba' AND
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
    }

    //dipotong
    else if ($Pph21_Hd == 'P') {
        $TaxBase = round($TaxBase_Kotor);
        $JumlahTunjPajak = 0;

        $q09 = mysqli_query($koneksi, "SELECT
                                        PersenTer,
                                        IdTerDt
                                    FROM
                                        ms_ter_dt
                                    WHERE
                                        IdTerHd = '$IdTerHd_Dba' AND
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

    $NetTransfer = $TakeHomePay + $PotonganKabon;

    echo "
    <div class='card'>
        <div class='card-body'>
            <dl class='row col-sm-6'>
                <dt class='col-sm-6 text-bold'>Resume</dt>
                <dd class='col-sm-6 text-bold'> &nbsp; </dd>
            
                <dt class='col-sm-6 text-muted'>Basic Salary</dt>
                <dd class='col-sm-6 text-right'>" . number_format($GrandTotalSalary) . "</dd>

                <dt class='col-sm-6 text-muted'>Attendance Allowance</dt>
                <dd class='col-sm-6 text-right'>" . number_format($TunjAbsen) . "</dd>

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
                <dd class='col-sm-6 text-right'>" . number_format($PotonganKabon) . "</dd>

                <dt class='col-sm-6 text-muted'>Transferable Amount</dt>
                <dd class='col-sm-6 text-right'>" . number_format($NetTransfer) . "</dd>

            </dl>
        </div>
    </div>
";

    echo "<input type='text' value='$IdEmp_Dba' name='IdEmpKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_Gp' name='BasicSalaryKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_Um' name='MealAloKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_OtPay' name='OvertimePayKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_Thr' name='ThrKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_Denda' name='LatePinaltyKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$TunjAbsen' name='TunjAbsenKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$TotalAdjustment' name='AllAdjustmentKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$Gt_LocAdjAmo' name='LocalAdjKirim-$NoUrutKirim' readonly hidden>";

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
    echo "<input type='text' value='P' name='StatusSplitKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='0' name='IdMsEmpDtKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='N' name='SplitKirim-$NoUrutKirim' readonly hidden>";

    //loan kasbon
    echo "<input type='text' value='$PotonganKabon' name='PotonganKabonKirim-$NoUrutKirim' readonly hidden>";
    echo "<input type='text' value='$NetTransfer' name='NetTransferKirim-$NoUrutKirim' readonly hidden>";


    //jaminan
    echo "<input type='text' value='$ada_jaminan' name='ada_jaminanKirim-$NoUrutKirim' readonly hidden>";


    $NoUrutKirim++;
