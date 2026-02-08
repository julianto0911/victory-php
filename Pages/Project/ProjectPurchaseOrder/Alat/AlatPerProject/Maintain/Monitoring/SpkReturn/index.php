<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Return</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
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
        if (!in_array('153_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
        } else {
            $NoUrutRtr = 1;
            $q6000 = mysqli_query($koneksi, "SELECT
                                                tr_alat_retur_hd.IdAlatReturHd,
                                                tr_alat_retur_hd.DppReturHd,
                                                tr_alat_retur_hd.PpnReturHd,
                                                tr_alat_retur_hd.PphReturHd,
                                                tr_alat_retur_hd.GrandTotalRetur,
                                                tr_alat_retur_hd.TglAlatReturHd,
                                                tr_alat_retur_hd.KetAlatReturHd,
                                                tr_alat_retur_hd.StatusAlatReturHd
                                            FROM
                                                tr_alat_retur_hd 
                                            WHERE
                                                tr_alat_retur_hd.IdSpkAlatHd = '$IdSpkAlatbeliHd' AND
                                                tr_alat_retur_hd.StatusAlatReturHd in ('b','c')
                                        ");
            while ($data_q6000 = mysqli_fetch_assoc($q6000)) {
                $IdAlatReturHd = $data_q6000['IdAlatReturHd'];
                $DppReturHd = $data_q6000['DppReturHd'];
                $PpnReturHd = $data_q6000['PpnReturHd'];
                $PphReturHd = $data_q6000['PphReturHd'];
                $GrandTotalRetur = $data_q6000['GrandTotalRetur'];
                $TglAlatReturHd  = $data_q6000['TglAlatReturHd'];
                $KetAlatReturHd = $data_q6000['KetAlatReturHd'];

                $DppReturHd_Matching = round($DppReturHd);
                $SelisihDpp = number_format(($DppReturHd_Matching - $DppReturHd), 2);

                $PpnReturHd_Matching = round($PpnReturHd);
                $SelisihPpn = number_format(($PpnReturHd - $PpnReturHd_Matching), 2);

                $PphReturHd_Matching = round($PphReturHd);
                $SelisihPph = number_format(($PphReturHd - $PphReturHd_Matching), 2);

                //$GrandTotalRetur_Matching = round($GrandTotalRetur);
                //$SelisihGt = $GrandTotalRetur - $GrandTotalRetur_Matching;

                $GrandTotalRetur_Matching = $DppReturHd_Matching + $PpnReturHd_Matching + $PphReturHd_Matching;
                $SelisihGt = number_format(($GrandTotalRetur_Matching - $GrandTotalRetur), 2);

                $StatusAlatReturHd = $data_q6000['StatusAlatReturHd'];
                if ($StatusAlatReturHd == 'b') {
                    $BadgeSetting = 'success';
                    $BttnAddSetting = '';
                } else {
                    $BadgeSetting = 'danger';
                    $BttnAddSetting = 'disabled';
                }

                if ($StatusAlatReturHd == 'c') {
                    $q6200 = mysqli_query($koneksi, "SELECT
                                                    tr_alatretur_payment.TglReturPaymant AS CreateDate,
                                                    tr_alatretur_payment.InvReturNo,
                                                    tr_alatretur_payment.InvReturDate,
                                                    tr_alatretur_payment.TotalDpp,
                                                    tr_alatretur_payment.TotalPpn AS TotalPpnHd,
                                                    tr_alatretur_payment.TotalPph AS TotalPphHd,
                                                    tr_alatretur_payment.TotalMiscRetur,
                                                    tr_alatretur_payment.TotalRetur,
                                                    tr_alatretur_payment.StatusAlatReturPayment,
                                                    tr_alatretur_payment.IdAlatReturPayment,
                                                    tr_alatretur_payment.Solusi
                                                FROM
                                                    tr_alatretur_payment
                                                WHERE
                                                    tr_alatretur_payment.IdSpkHd  = '$IdSpkAlatbeliHd' AND
                                                    tr_alatretur_payment.IdSpkReturHd = '$IdAlatReturHd'
                                                ");
                    $data_q6200 = mysqli_fetch_assoc($q6200);
                    $IdAlatReturPayment = $data_q6200['IdAlatReturPayment'];
                    $CreateDate = $data_q6200['CreateDate'];
                    $InvReturNo = $data_q6200['InvReturNo'];
                    $InvReturDate = $data_q6200['InvReturDate'];
                    $TotalDpp = $data_q6200['TotalDpp'];
                    $TotalPpnHd = $data_q6200['TotalPpnHd'];
                    $TotalPphHd = $data_q6200['TotalPphHd'];
                    $TotalMiscRetur = $data_q6200['TotalMiscRetur'];
                    $TotalRetur = $data_q6200['TotalRetur'];
                    $StatusAlatReturPayment = $data_q6200['StatusAlatReturPayment'];

                    $Solusi  = $data_q6200['Solusi'];
                    if ($Solusi == 'Refund') {
                        $SolusiKata = 'Refund to outsanding inflow';
                    } else if ($Solusi == 'Potong') {
                        $SolusiKata = 'Credit Note to outsanding Outflow';
                    }


                    if ($StatusAlatReturPayment == 'a') {
                        $BttnSettingDel = '';
                    } else  if ($StatusAlatReturPayment == 'c') {
                        $BttnSettingDel = 'disabled';
                    }
                } else {
                    $BttnSettingDel = 'disabled';
                }

        ?>


                <div class='row'>
                    <div class='col-sm'>
                        <span class='badge badge-<?php echo $BadgeSetting; ?> text-sm'><?php echo $IdAlatReturHd; ?></span><br>
                    </div>
                    <div class='col-sm text-right'>
                        <?php
                        if (in_array('153_y', $ValidasiInput)) {
                            echo "<a data-toggle='modal' data-target='#Form_AddSwRtrMatch' onclick='AddSwRtrMatch($NoUrutRtr)' class='btn btn-warning btn-xs col-sm-1 mb-2 $BttnAddSetting' title='Add Matching'><i class='fa-solid fa-rotate'></i></a>";
                            echo "<a data-toggle='modal' data-target='#Form_DelSwRtrMatch' onclick='DelSwRtrMatch($NoUrutRtr)' class='btn btn-danger btn-xs col-sm-1 mb-2 $BttnSettingDel' title='Delete Matching'><i class='fa-solid fa-trash-can'></i></a>";
                        }

                        if (in_array('153_y', $ValidasiApprove)) {
                            echo "<a data-toggle='modal' data-target='#Form_ApprSwRtrMatch' onclick='ApprSwRtrMatch($NoUrutRtr)' class='btn btn-success btn-xs col-sm-1 mb-2 $BttnSettingDel' title='Approve Matching'><i class='fa-solid fa-a'></i></a>";
                        }

                        if ($StatusAlatReturHd == 'c') {
                            echo "<a href='Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Report/ReportReturn.php?" . ('detail_1=' . $IdAlatReturHd) . "' class='btn btn-secondary btn-xs col-sm-1 mb-2' title='Report' target='ReturAlatBeli'><i class='fa-solid fa-file-lines'></i></a>";
                        }

                        ?>
                    </div>
                </div>


                <?php
                echo '<ul>';
                echo "<li>Return Date : " . datetoindo($TglAlatReturHd) . "</li>";
                echo "<li>Reason : $KetAlatReturHd</li>";
                echo '</ul>';
                echo "<table class='table table-sm table-hover' style='width:100%'>";
                echo "  <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th class='text-right'>Qty</th>
                                <th class='text-right'>Unit Price</th>
                                <th class='text-right'>Amount</th>
                                <th class='text-right'>PPN</th>
                                <th class='text-right'>PPH</th>
                                <th class='text-right'>Net Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                ";

                //mengambil data detaul
                $q6100 = mysqli_query($koneksi, "SELECT
                                                    tr_alat_retur_dt.IdSpkDt,
                                                    tr_spk_maintainalat_dt.UraianMainAlatDt AS NmSpkDt,
                                                    tr_alat_retur_dt.QtyRetur,
                                                    tr_alat_retur_dt.DppRetur,
                                                    tr_alat_retur_dt.SubtotalDpp,
                                                    tr_alat_retur_dt.IdPpnRetur,
                                                    tr_alat_retur_dt.TotalPpn,
                                                    tr_alat_retur_dt.IdPphRetur,
                                                    tr_alat_retur_dt.TotalPph,
                                                    tr_alat_retur_dt.LineNetRetur
                                                FROM
                                                    tr_alat_retur_dt
                                                    JOIN tr_spk_maintainalat_dt ON tr_alat_retur_dt.IdSpkDt = tr_spk_maintainalat_dt.IdMainAlatDt 
                                                WHERE
                                                    tr_alat_retur_dt.IdAlatReturHd = '$IdAlatReturHd'
                                            ");
                while ($data_q6100 = mysqli_fetch_assoc($q6100)) {
                    $IdSpkDt  = $data_q6100['IdSpkDt'];
                    $NmSpkDt = $data_q6100['NmSpkDt'];

                    $QtyRetur = $data_q6100['QtyRetur'];
                    $DppRetur = $data_q6100['DppRetur'];
                    $SubtotalDpp = $data_q6100['SubtotalDpp'];

                    $IdPpnRetur = $data_q6100['IdPpnRetur'];
                    $TotalPpn = $data_q6100['TotalPpn'];

                    $IdPphRetur = $data_q6100['IdPphRetur'];
                    $TotalPph = $data_q6100['TotalPph'];

                    $LineNetRetur = $data_q6100['LineNetRetur'];

                    echo "
                        <tr>
                            <td>$IdSpkDt</td>
                            <td>$NmSpkDt</td>
                            <td class='text-right'>" . number_format($QtyRetur, 2, ',', '.') . "</td>
                            <td class='text-right'>" . number_format($DppRetur, 2, ',', '.') . "</td>
                            <td class='text-right'>" . number_format($SubtotalDpp, 2, ',', '.') . "</td>
                            <td class='text-right'>" . number_format($TotalPpn, 2, ',', '.') . "</td>
                            <td class='text-right'>" . number_format($TotalPph, 2, ',', '.') . "</td>
                            <td class='text-right'>" . number_format($LineNetRetur, 2, ',', '.') . "</td>
                        </tr>
                    ";
                }

                echo "      </tbody>";
                echo "      <tfoot>
                            <tr>
                                <th colspan='4'>TOTAL</th>
                                <th class='text-right'>" . number_format($DppReturHd, 2, ',', '.') . "</th>
                                <th class='text-right'>" . number_format($PpnReturHd, 2, ',', '.') . "</th>
                                <th class='text-right'>" . number_format($PphReturHd, 2, ',', '.') . "</th>
                                <th class='text-right'>" . number_format($GrandTotalRetur, 2, ',', '.') . "</th>
                            </tr>
                        </tfoot>
                ";

                echo "</table>";


                //view
                echo "
                    <input type='text' id ='IdAlatReturHd_view-$NoUrutRtr' value='$IdAlatReturHd' readonly hidden>
                    <input type='text' id ='DppReturHd_view-$NoUrutRtr' value=" . number_format($DppReturHd, 2, ',', '.') . " readonly hidden>

                    <input type='text' id ='PpnReturHd_view-$NoUrutRtr' value='$PpnReturHd' readonly hidden>
                    <input type='text' id ='PpnReturHdMatching_view-$NoUrutRtr' value=" . number_format($PpnReturHd_Matching, 2, ',', '.') . " readonly hidden>
                    <input type='text' id ='SelisihPpn_view-$NoUrutRtr' value='$SelisihPpn' readonly hidden>

                    <input type='text' id ='PphReturHd_view-$NoUrutRtr' value='$PphReturHd' readonly hidden>
                    <input type='text' id ='PphReturHdMatching_view-$NoUrutRtr' value=" . number_format($PphReturHd_Matching, 2, ',', '.') . " readonly hidden>
                    <input type='text' id ='SelisihPph_view-$NoUrutRtr' value='$SelisihPph' readonly hidden>

                    <input type='text' id ='GrandTotalRetur_view-$NoUrutRtr' value='$GrandTotalRetur' readonly hidden>
                    <input type='text' id ='GrandTotalReturMatching_view-$NoUrutRtr' value=" . number_format($GrandTotalRetur_Matching, 2, ',', '.') . " readonly hidden>
                    <input type='text' id ='SelisihGt_view-$NoUrutRtr' value=" . number_format($SelisihGt, 2, ',', '.') . " readonly hidden>
                ";


                if ($StatusAlatReturHd == 'c') {
                    if ($StatusAlatReturPayment == 'a') {
                        $StatusAlatReturPaymentKata = '<i class="fa-solid fa-lock-open text-info"></i> Open';
                    } else if ($StatusAlatReturPayment == 'c') {
                        $StatusAlatReturPaymentKata = '<i class="fa-solid fa-lock text-success"></i> Approved';
                    }
                ?>

                    <!-- finance -->
                    <div class="card border border-warning">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm">
                                    <div class="row">
                                        <div class="col-sm">
                                            Solution
                                        </div>
                                        <div class="col-sm-1">
                                            :
                                        </div>
                                        <div class="col-sm">
                                            <?php echo $SolusiKata; ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">
                                            Input Date
                                        </div>
                                        <div class="col-sm-1">
                                            :
                                        </div>
                                        <div class="col-sm">
                                            <?php echo datetoindo($CreateDate); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">
                                            Return Document
                                        </div>
                                        <div class="col-sm-1">
                                            :
                                        </div>
                                        <div class="col-sm">
                                            <?php echo $InvReturNo; ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">
                                            Return Date
                                        </div>
                                        <div class="col-sm-1">
                                            :
                                        </div>
                                        <div class="col-sm">
                                            <?php echo datetoindo($InvReturDate); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">
                                            Status
                                        </div>
                                        <div class="col-sm-1">
                                            :
                                        </div>
                                        <div class="col-sm">
                                            <?php echo $StatusAlatReturPaymentKata; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-2"></div>

                                <div class="col-sm">
                                    <div class="row">
                                        <div class="col-sm">
                                            DPP Full
                                        </div>
                                        <div class="col-sm-1">
                                            :
                                        </div>
                                        <div class="col-sm text-right">
                                            <?php echo number_format($TotalDpp, 2, ',', '.'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">
                                            PPN
                                        </div>
                                        <div class="col-sm-1">
                                            :
                                        </div>
                                        <div class="col-sm text-right">
                                            <?php echo number_format($TotalPpnHd, 2, ',', '.'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">
                                            PPN
                                        </div>
                                        <div class="col-sm-1">
                                            :
                                        </div>
                                        <div class="col-sm text-right">
                                            <?php echo number_format($TotalPphHd, 2, ',', '.'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">
                                            Total
                                        </div>
                                        <div class="col-sm-1">
                                            :
                                        </div>
                                        <div class="col-sm text-right">
                                            <?php echo number_format($TotalRetur, 2, ',', '.'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdAlatReturPayment_view-<?php echo $NoUrutRtr; ?>" value="<?php echo $IdAlatReturPayment; ?>" hidden readonly>
                    <input type="text" id="InvReturNo_view-<?php echo $NoUrutRtr; ?>" value="<?php echo $InvReturNo; ?>" hidden readonly>

                    <!-- accounting -->
                    <?php
                    if ($StatusAlatReturPayment == 'c') {
                    ?>
                        <div class="card border border-success">
                            <div class="card-body">
                                <?php
                                $q6300 = mysqli_query($koneksi, "SELECT
                                                                tr_gl_hd.TglGlHd,
                                                                tr_gl_hd.IdGlHd
                                                            FROM
                                                                tr_gl_hd
                                                            WHERE
                                                                tr_gl_hd.NoRef = '$IdAlatReturHd' AND
                                                                tr_gl_hd.KetGlHd = 'PO Return $IdSpkAlatbeliHd'
                                                            ");


                                while ($data_q6300 = mysqli_fetch_assoc($q6300)) {
                                    $IdGlHd = $data_q6300['IdGlHd'];
                                    $TglGlHd = $data_q6300['TglGlHd'];

                                    echo "  
                                        <table class='table table-sm table-hover'>
                                        <thead>
                                            <tr>
                                                <th colspan='3'><i class='fa-solid fa-quote-left text-success'></i> $IdGlHd</th>
                                                <th colspan='2' class='text-right'><i class='fa-solid fa-quote-left text-success'></i> " . datetoindo($TglGlHd) . "</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                    ";

                                    $Sa_D = 0;
                                    $Sa_C = 0;
                                    $q6301 = mysqli_query($koneksi, "SELECT
                                                                    tr_gl_dt.IdGlDt,
                                                                    tr_gl_dt.KdCoaDetail,
                                                                    mscoa4_detail.NmCoaDetail,
                                                                    tr_gl_dt.Posisi,
                                                                    tr_gl_dt.NilaiDt
                                                                FROM
                                                                    tr_gl_dt
                                                                    JOIN mscoa4_detail ON tr_gl_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail
                                                                WHERE
                                                                    tr_gl_dt.IdGlHd = '$IdGlHd'
                                                                ");
                                    while ($data_q6301 = mysqli_fetch_assoc($q6301)) {
                                        $IdGlDt = $data_q6301['IdGlDt'];
                                        $KdCoaDetail  = $data_q6301['KdCoaDetail'];
                                        $NmCoaDetail = $data_q6301['NmCoaDetail'];

                                        $Posisi = $data_q6301['Posisi'];
                                        $NilaiDt  = $data_q6301['NilaiDt'];
                                        if ($Posisi == 'D') {
                                            $Nilai_D = $NilaiDt;
                                            $Nilai_C = '0';
                                        } else {
                                            $Nilai_D = '0';
                                            $Nilai_C = $NilaiDt;
                                        }

                                        $Sa_D = $Sa_D + $Nilai_D;
                                        $Sa_C = $Sa_C + $Nilai_C;

                                        echo "
                                        <tr>
                                            <td>$IdGlDt</td>
                                            <td>$KdCoaDetail</td>
                                            <td>$NmCoaDetail</td>
                                            <td class='text-right'>" . number_format($Nilai_D, 2, ',', '.') . "</td>
                                            <td class='text-right'>" . number_format($Nilai_C, 2, ',', '.') . "</td>
                                        </tr>
                                        ";
                                    }

                                    echo "  </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan='3'>BALANCE</th>
                                                <th class='text-right'>" . number_format($Sa_D, 2, ',', '.') . "</th>
                                                <th class='text-right'>" . number_format($Sa_C, 2, ',', '.') . "</th>
                                            </tr>
                                        
                                        </tfoot>

                                    </table>
                                ";
                                }


                                ?>
                                </table>



                            </div>
                        </div>
                    <?php
                    }
                    ?>
        <?php
                }
                $NoUrutRtr++;
            }
        }
        ?>
    </div>
</div>


<!-- add retur matring -->
<script>
    function AddSwRtrMatch(id) {
        $("#PesanError_AddSwRtrMatch, #BtnReset_AddSwRtrMatch, #Loading_AddSwRtrMatch, #DetailPay_Div").hide();
        $("#ModalTitle_AddSwRtrMatch").html("Matching");
        $('#Form_AddSwRtrMatch').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdSpkSewaHd_FormAddSwRtrMatch").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddSwRtrMatch").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
        $("#IdDivPengirim_FormAddSwRtrMatch").val(IdDiv_Pengirim_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormAddSwRtrMatch").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormAddSwRtrMatch").val(IdTaskHd_view).attr("readonly", "readonly");




        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormAddSwRtrMatch").val(NmProjectDefault_view).attr("readonly", "readonly");

        var IdAlatReturHd_view = $("#IdAlatReturHd_view-" + id).val();
        $("#IdAlatReturHd_FormAddSwRtrMatch").val(IdAlatReturHd_view).attr("readonly", "readonly");

        var DppReturHd_view = $("#DppReturHd_view-" + id).val();
        $("#DppReturHd_FormAddSwRtrMatch").val(DppReturHd_view).attr("readonly", "readonly");


        //ppm
        var PpnReturHd_view = $("#PpnReturHd_view-" + id).val();
        $("#PpnReturHd_FormAddSwRtrMatch").val(PpnReturHd_view).attr("readonly", "readonly");

        var PpnReturHdMatching_view = $("#PpnReturHdMatching_view-" + id).val();
        $("#PpnReturHdMatching_FormAddSwRtrMatch").val(PpnReturHdMatching_view).attr("readonly", "readonly");

        var SelisihPpn_view = $("#SelisihPpn_view-" + id).val();
        $("#SelisihPpn_FormAddSwRtrMatch").val(SelisihPpn_view).attr("readonly", "readonly");


        //pph
        var PphReturHd_view = $("#PphReturHd_view-" + id).val();
        $("#PphReturHd_FormAddSwRtrMatch").val(PphReturHd_view).attr("readonly", "readonly");

        var PphReturHdMatching_view = $("#PphReturHdMatching_view-" + id).val();
        $("#PphReturHdMatching_FormAddSwRtrMatch").val(PphReturHdMatching_view).attr("readonly", "readonly");

        var SelisihPph_view = $("#SelisihPph_view-" + id).val();
        $("#SelisihPph_FormAddSwRtrMatch").val(SelisihPph_view).attr("readonly", "readonly");

        //GT
        var GrandTotalRetur_view = $("#GrandTotalRetur_view-" + id).val();
        $("#GrandTotalRetur_FormAddSwRtrMatch").val(GrandTotalRetur_view).attr("readonly", "readonly");

        var GrandTotalReturMatching_view = $("#GrandTotalReturMatching_view-" + id).val();
        $("#GrandTotalReturMatching_FormAddSwRtrMatch").val(GrandTotalReturMatching_view).attr("readonly", "readonly");

        var SelisihGt_view = $("#SelisihGt_view-" + id).val();
        $("#SelisihGt_FormAddSwRtrMatch").val(SelisihGt_view).attr("readonly", "readonly");

    }
</script>

<!-- del retur matring -->
<script>
    function DelSwRtrMatch(id) {
        $("#PesanError_DelSwRtrMatch, #BtnReset_DelSwRtrMatch, #Loading_DelSwRtrMatch").hide();
        $("#ModalTitle_DelSwRtrMatch").html("Delete Matching");
        $('#Form_DelSwRtrMatch').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdSpkSewaHd_FormDelSwRtrMatch").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelSwRtrMatch").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
        $("#IdDivPengirim_FormDelSwRtrMatch").val(IdDiv_Pengirim_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormDelSwRtrMatch").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormDelSwRtrMatch").val(IdTaskHd_view).attr("readonly", "readonly");

        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormDelSwRtrMatch").val(NmProjectDefault_view).attr("readonly", "readonly");

        var IdAlatReturHd_view = $("#IdAlatReturHd_view-" + id).val();
        $("#IdAlatReturHd_FormDelSwRtrMatch").val(IdAlatReturHd_view).attr("readonly", "readonly");

        var IdAlatReturPayment_view = $("#IdAlatReturPayment_view-" + id).val();
        $("#IdAlatReturPayment_FormDelSwRtrMatch").val(IdAlatReturPayment_view).attr("readonly", "readonly");

        var InvReturNo_view = $("#InvReturNo_view-" + id).val();
        $("#InvReturNo_FormDelSwRtrMatch").val(InvReturNo_view).attr("readonly", "readonly");

    }
</script>

<!-- approcve retur matring -->
<script>
    function ApprSwRtrMatch(id) {
        $("#PesanError_ApprSwRtrMatch, #BtnReset_ApprSwRtrMatch, #Loading_ApprSwRtrMatch").hide();
        $("#ModalTitle_ApprSwRtrMatch").html("Approve Matching");
        $('#Form_ApprSwRtrMatch').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdSpkSewaHd_FormApprSwRtrMatch").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormApprSwRtrMatch").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
        $("#IdDivPengirim_FormApprSwRtrMatch").val(IdDiv_Pengirim_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormApprSwRtrMatch").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormApprSwRtrMatch").val(IdTaskHd_view).attr("readonly", "readonly");

        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormApprSwRtrMatch").val(NmProjectDefault_view).attr("readonly", "readonly");

        var IdAlatReturHd_view = $("#IdAlatReturHd_view-" + id).val();
        $("#IdAlatReturHd_FormApprSwRtrMatch").val(IdAlatReturHd_view).attr("readonly", "readonly");

        var IdAlatReturPayment_view = $("#IdAlatReturPayment_view-" + id).val();
        $("#IdAlatReturPayment_FormApprSwRtrMatch").val(IdAlatReturPayment_view).attr("readonly", "readonly");

        var InvReturNo_view = $("#InvReturNo_view-" + id).val();
        $("#InvReturNo_FormApprSwRtrMatch").val(InvReturNo_view).attr("readonly", "readonly");



    }
</script>