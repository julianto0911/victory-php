<div class="card card-primary">
    <div class="card-header border-0">
        <div class="d-flex justify-content-between">
            <h3 class="card-title text-sm">Opname</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times fa-xs"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">

        <?php
        //MENGAMBIL DATA DARI tr_opname_subkon_hd
        $q100 = mysqli_query($koneksi, "SELECT
                                                    IdOpnameSubkonHd
                                                FROM
                                                    tr_opname_subkon_hd
                                                WHERE
                                                    IdSpkSubkonHd = '" . $IdDraftHd . "'
                                                ");

        $ada_q100 = mysqli_num_rows($q100);

        if ($ada_q100 == 0) {
        ?>
            <div class="row">
                <div class="col-sm">
                    <i class="fa-solid fa-circle-info"></i> Belum ada data opname yang tersedia untuk SPK ini.
                </div>
            </div>
        <?php
        } else {
        ?>
            <div class='row'>
                <div class="col-sm">
                    <table class="table table-sm table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Document</th>
                                <th>Opname Date</th>
                                <th>Periode</th>
                                <th class="text-right">Progress</th>
                                <th class="text-right">DPP Opname</th>
                                <th class="text-center">COP</th>
                                <th class="text-center">Status</th>
                                <th class="col-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $Gt_OpMon = 0;
                            $Gt_RetOpMon = 0;
                            $Gt_DppAfterRetensi = 0;
                            $Gt_CreditNote = 0;
                            $q1 = mysqli_query($koneksi, "SELECT
                                                                                tr_opname_subkon_hd.IdOpnameSubkonHd,
                                                                                tr_opname_subkon_hd.IdSpkSubkonHd,
                                                                                tr_opname_subkon_hd.TglDoc,
                                                                                tr_opname_subkon_hd.TglMulaiOpname,
                                                                                tr_opname_subkon_hd.TglSelesaiOpname,
                                                                                tr_opname_subkon_hd.TotalInstall,
                                                                                tr_opname_subkon_hd.TotalSupply,
                                                                                tr_opname_subkon_hd.TotalOpname,
                                                                                tr_opname_subkon_hd.CatatanHd,
                                                                                tr_opname_subkon_hd.StatusOpnameSubkonHd,
                                                                                tr_opname_subkon_hd.TotalPotongCn,
                                                                                ms_supplier.NmSupplier,
                                                                                tr_spk_subkon_hd.NmPekerjaanSubkonHd
                                                                            FROM
                                                                                tr_opname_subkon_hd,
                                                                                tr_spk_subkon_hd,
                                                                                ms_supplier
                                                                            WHERE
                                                                                tr_opname_subkon_hd.StatusOpnameSubkonHd in('b','c','z') AND
                                                                                tr_spk_subkon_hd.IdSpkSubkonHd  = tr_opname_subkon_hd.IdSpkSubkonHd AND
                                                                                tr_spk_subkon_hd.IdProject = '" . $IdProjectDefault . "' AND
                                                                                tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                                tr_spk_subkon_hd.IdSpkSubkonHd = '" . $IdDraftHd . "'
                                                                        ");
                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdOpnameUpahHd = $data_q1['IdOpnameSubkonHd'];
                                $IdSpkUpahHd  = $data_q1['IdSpkSubkonHd'];
                                $TglDoc = $data_q1['TglDoc'];
                                $TglMulaiOpname = $data_q1['TglMulaiOpname'];
                                $TglSelesaiOpname = $data_q1['TglSelesaiOpname'];
                                $TotalInstall = $data_q1['TotalInstall'];
                                $TotalSupply = $data_q1['TotalSupply'];
                                $TotalOpname = $data_q1['TotalOpname'];
                                $CatatanHd = $data_q1['CatatanHd'];
                                $StatusOpnameUpahHd = $data_q1['StatusOpnameSubkonHd'];
                                $TotalPotongCn = $data_q1['TotalPotongCn'];
                                $NmSupplier = $data_q1['NmSupplier'];
                                $NmPekerjaanSubkonHd  = $data_q1['NmPekerjaanSubkonHd'];

                                if ($StatusOpnameUpahHd == 'b') {
                                    $StatusOpnameUpahHd_table = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                } else if ($StatusOpnameUpahHd == 'c') {
                                    $StatusOpnameUpahHd_table = '<i class="fa-solid fa-lock text-danger"></i> Approved';
                                } else if ($StatusOpnameUpahHd == 'z') {
                                    $StatusOpnameUpahHd_table = '<i class="fa-solid fa-lock text-danger"></i> Spk Closed';
                                }

                                $ProgressOpnameMonitoring = (($TotalOpname / $TotalDpp) * 100);

                                $Gt_OpMon = $Gt_OpMon + $TotalOpname;

                                $Retensi_OpMon = (($Retensi * $TotalOpname) / 100);
                                $Gt_RetOpMon = $Gt_RetOpMon +  $Retensi_OpMon;

                                $DppAfterRetensi = $TotalOpname - $Retensi_OpMon;
                                $Gt_DppAfterRetensi = $Gt_DppAfterRetensi + $DppAfterRetensi;

                                $Gt_CreditNote = $Gt_CreditNote + $TotalPotongCn;

                                //cek OP
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                    IdOpnameSubkonHd
                                                                from
                                                                    tr_subkon_cop
                                                                where
                                                                    IdOpnameSubkonHd = '$IdOpnameUpahHd' and
                                                                    IdSpkSubkonHd = '$IdDraftHd'
                                                            ");
                                $AdaCop = mysqli_num_rows($q2);


                            ?>
                                <tr>
                                    <td><?php echo $no; ?></td>
                                    <td><?php echo $IdOpnameUpahHd; ?></td>
                                    <td><?php echo datetoindo($TglDoc); ?></td>
                                    <td><?php echo datetoindo($TglMulaiOpname) . ' - ' . datetoindo($TglSelesaiOpname); ?></td>
                                    <td class="text-right"><?php echo number_format($ProgressOpnameMonitoring, 2, ',', '.'); ?> %</td>
                                    <td class="text-right"><?php echo number_format($TotalOpname, 2, ',', '.'); ?></td>
                                    <td class="text-center">
                                        <?php
                                        if ($AdaCop == 1) {
                                            echo '<i class="fa-regular fa-square-check text-success"></i>';
                                        } else {
                                            echo '<i class="fa-regular fa-rectangle-xmark text-danger"></i>';
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center"><?php echo $StatusOpnameUpahHd_table; ?></td>
                                    <td class="text-center">
                                        <?php
                                        if ($StatusOpnameUpahHd == 'b') {
                                            if (in_array('21_y', $ValidasiApprove)  and $AsalTransaksi == 'Purchasing') {
                                        ?>
                                                <a data-toggle="modal" data-target="#Form_ApproveOpname" onclick="ApproveOpname(<?php echo $no; ?>);" class="btn btn-success btn-xs col-sm">Approve</a>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <a class='btn btn-secondary btn-xs  col-sm' href="media?page=c279&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=' . $IdOpnameUpahHd . '&detail_4=4&detail_5=ho'); ?>" target="_blank">Report</a>
                                        <?php
                                        }
                                        ?>

                                    </td>
                                </tr>

                                <input type="text" id="IdSpkUpahHd_View-<?php echo $no; ?>" value="<?php echo $IdSpkUpahHd; ?>" hidden>
                                <input type="text" id="IdOpnameSubkonHd_View-<?php echo $no; ?>" value="<?php echo $IdOpnameUpahHd; ?>" hidden>
                                <input type="text" id="TglMulaiOpname_View-<?php echo $no; ?>" value="<?php echo $TglMulaiOpname; ?>" hidden>
                                <input type="text" id="TglSelesaiOpname_View-<?php echo $no; ?>" value="<?php echo $TglSelesaiOpname; ?>" hidden>
                                <input type="text" id="CatatanHd_View-<?php echo $no; ?>" value="<?php echo $CatatanHd; ?>" hidden>

                            <?php
                                $no++;
                            }

                            $Gt_Progress_OpMon = round((($Gt_OpMon / $TotalDpp) * 100), 2);
                            ?>

                            <input type="text" id="IdProjectDefault_View" value="<?php echo $IdProjectDefault; ?>" hidden>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-left">RESUME OPNAME</th>
                                <th class="text-right"><?php echo number_format($Gt_Progress_OpMon, 2, ',', '.') ?> %</th>
                                <th class="text-right"><?php echo number_format($Gt_OpMon, 2, ',', '.'); ?></th>
                                <th colspan="3"></th>
                            </tr>
                        </tfoot>
                    </table>




                </div>
            </div>
        <?php
        }
        ?>




    </div>
</div>






<!-- table properties -->
<script>
    $(function() {
        $('#TableOpnameListHo').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    });
</script>

<!-- approve opname -->
<script>
    function ApproveOpname(no) {
        $("#PesanError_PostOpname, #BtnReset_PostOpname, #Loading_PostOpname, #LihatFotoPost-Div, #DetailPekerjaanPost-Id, #DetailCreditNoteDelDiv").hide();
        $("#ModalTitle_PostOpname").html("Approval Opname Sub kontraktor");

        //default
        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_DefaultFormPost").val(IdProjectDefault_View).attr("readonly", "readonly");

        //detail
        var IdSpkUpahHd_View = $("#IdSpkUpahHd_View-" + no).val();
        $("#IdSpkUpahHd_DefaultFormPost").val(IdSpkUpahHd_View).attr("readonly", "readonly");

        var IdOpnameSubkonHd_View = $("#IdOpnameSubkonHd_View-" + no).val();
        $("#IdOpnameUpahHd_FormPost").val(IdOpnameSubkonHd_View).attr("readonly", "readonly");


        var TglMulaiOpname_View = $("#TglMulaiOpname_View-" + no).val();
        $("#TglMulaiOpname_FormPost").val(TglMulaiOpname_View).attr("readonly", "readonly");

        var TglSelesaiOpname_View = $("#TglSelesaiOpname_View-" + no).val();
        $("#TglSelesaiOpname_FormPost").val(TglSelesaiOpname_View).attr("readonly", "readonly");

        var CatatanHd_View = $("#CatatanHd_View-" + no).val();
        $("#CatatanHd_FormPost").val(CatatanHd_View).attr("readonly", "readonly");


    }
</script>