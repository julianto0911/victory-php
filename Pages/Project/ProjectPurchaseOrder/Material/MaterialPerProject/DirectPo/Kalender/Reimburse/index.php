<?php
if (!in_array('109_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    if (!in_array($IdProject, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    } else {
        //echo '$IdProject = '.$IdProject;
        $q1 = mysqli_query($koneksi, "SELECT 
                                            IdDpoReimHd,
                                            TglReim,
                                            TotalReim,
                                            StatusDpoReimHd,
                                            Keterangan
                                        FROM
                                            tr_dpo_reim_hd
                                        WHERE
                                            IdProject = '" . $IdProject . "' AND
                                            KdMsCoaProjectHd = 2
                                        ");

        $adaQ1 = mysqli_num_rows($q1);

        if ($adaQ1 == 0) {
            echo 'No data';
        } else {

?>
            <table id="TableReimId" class="table table-sm table-hover" style="width:100%;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Req date</th>
                        <th>Doc No</th>
                        <th class="text-right">Amount</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdPrelimReqHd = $data_q1['IdDpoReimHd'];
                        $TglReim = $data_q1['TglReim'];
                        $TotalReim  = $data_q1['TotalReim'];
                        $StatusPrelimReqHd  = $data_q1['StatusDpoReimHd'];
                        $Keterangan = $data_q1['Keterangan'];

                        if ($StatusPrelimReqHd == 'a') {
                            $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Open-Menunggu disubmit proyek';
                        } else if ($StatusPrelimReqHd == 'h') {
                            $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock-open text-success"></i>  Menunggu Response PM';
                        } else if ($StatusPrelimReqHd == 'j') {
                            $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock-open text-success"></i>   Menunggu Response OD';
                        } else if ($StatusPrelimReqHd == 'b') {
                            $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock text-warning"></i>    Diproses Finance';
                        } else if ($StatusPrelimReqHd == 'e') {
                            $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock text-danger"></i>     Completed';
                        } else if ($StatusPrelimReqHd == 'c') {
                            $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock text-danger"></i>     Menunggu Pembayaran';
                        }

                    ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo datetoindo($TglReim); ?></tdle=>
                            <td><?php echo $IdPrelimReqHd; ?></td>
                            <td class="text-right"><?php echo number_format($TotalReim, 0, ',', '.'); ?></td>
                            <td class="text-left"><?php echo $StatusPrelimReqHd_Table; ?></td>
                            <td class="text-center">
                                <?php
                                if ($StatusPrelimReqHd == 'a') {
                                    if (in_array('109_y', $ValidasiInput)) {
                                        echo '<a class="btn btn-solid btn-danger btn-xs col-sm-6" data-toggle="modal" data-target="#Form_DelReim" onclick="DelReim(' . $no . ');">Del</a>';
                                        echo '<a class="btn btn-solid btn-primary btn-xs col-sm-6" data-toggle="modal" data-target="#Form_SubmitReim" onclick="SubmitReim(' . $no . ');">Submit</a>';
                                    }
                                } else if ($StatusPrelimReqHd == 'b' or $StatusPrelimReqHd == 'c') {
                                ?>
                                    <a href="media?page=J401&<?php echo ('detail_1=' . $IdProject . '&detail_3=' . $IdPrelimReqHd . '&detail_6=5&detail_7=2'); ?>" class="btn btn-info btn-xs col-sm">View</a>
                                    <?php
                                }


                                //
                                else if ($StatusPrelimReqHd == 'h') {
                                    if (in_array('109_y', $ValidasiPost)) {
                                    ?>
                                        <a class="btn bg-fuchsia btn-xs col-sm" data-toggle="modal" data-target="#Form_ResponPm" onclick="ResponPm(<?php echo $no; ?>);">PM Response</a>
                                    <?php
                                    }
                                } else if ($StatusPrelimReqHd == 'j') {
                                    if (in_array('109_y', $ValidasiApprove)) {
                                    ?>
                                        <a class="btn btn-success btn-xs col-sm" data-toggle="modal" data-target="#Form_ResponOd" onclick="ResponOd(<?php echo $no; ?>);">OD Response</a>
                                    <?php
                                    }
                                } else if ($StatusPrelimReqHd == 'e') {
                                    ?>
                                    <a class="btn btn-info btn-xs col-sm" data-toggle="modal" data-target="#Form_ViewReim" onclick="ViewReim(<?php echo $no; ?>);">View</a>
                                <?php
                                }


                                ?>

                            </td>
                        </tr>

                        <input type="text" id="IdPrelimReqHd_ViewReim-<?php echo $no; ?>" value="<?php echo $IdPrelimReqHd; ?>" readonly hidden>
                        <input type="text" id="TglReim_ViewReim-<?php echo $no; ?>" value="<?php echo datetoindo($TglReim); ?>" readonly hidden>
                        <input type="text" id="TotalReim_ViewReim-<?php echo $no; ?>" value="<?php echo number_format($TotalReim, 0, ',', '.'); ?>" readonly hidden>
                        <input type="text" id="Keterangan_ViewReim-<?php echo $no; ?>" value="<?php echo $Keterangan; ?>" readonly hidden>
                        

                    <?php
                        $no++;
                    }

                    ?>

                    <input type="text" id="NmProject_ViewReim" value="<?php echo $NmProject; ?>" readonly hidden>
                    <input type="text" id="PakaiRap_ViewReim" value="<?php echo $PakaiRap; ?>" readonly hidden>
                    <input type="number" id="IdProject_ViewReim1" value="<?php echo $IdProject; ?>" readonly hidden>
                </tbody>
            </table>

            <!-- table properties
            <script>
                $(function() {
                    $('#TableReimId').DataTable({
                        "paging": false,
                        "lengthChange": true,
                        "searching": true,
                        "ordering": true,
                        "info": false,
                        "autoWidth": true,
                        "responsive": true,
                        "order": [
                            [4, "desc"],
                        ],
                    });
                });
            </script>
             -->

            <!-- Submit Reimburse -->
            <script>
                function SubmitReim(no) {
                    $("#PesanError_SubmitReim, #BtnReset_SubmitReim, #Loading_SubmitReim, #Detail_SubmitReim_id").hide();
                    $("#ModalTitle_SubmitReim").html("Sumbit Data");
                    $('#Form_SubmitReim').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    //defaualt
                    var IdProject_ViewReim1 = $("#IdProject_ViewReim1").val();
                    $("#IdProjectDefault_FormSubmitReim").val(IdProject_ViewReim1).attr("readonly", "readonly");

                    var NmProject_ViewReim = $("#NmProject_ViewReim").val();
                    $("#NmProject_FormSubmitReim").val(NmProject_ViewReim).attr("readonly", "readonly");

                    var PakaiRap_ViewReim = $("#PakaiRap_ViewReim").val();
                    $("#PakaiRapDefault_FormSubmitReim").val(PakaiRap_ViewReim).attr("readonly", "readonly");

                    //nmproyek
                    //pakai rap



                    //kontent
                    var IdPrelimReqHd_ViewReim = $("#IdPrelimReqHd_ViewReim-" + no).val();
                    $("#IdPrelimReqHd_FormSubmitReim").val(IdPrelimReqHd_ViewReim).attr("readonly", "readonly");

                    var TglReim_ViewReim = $("#TglReim_ViewReim-" + no).val();
                    $("#TglReim_FormSubmitReim").val(TglReim_ViewReim).attr("readonly", "readonly");

                    var TotalReim_ViewReim = $("#TotalReim_ViewReim-" + no).val();
                    $("#TotalReim_FormSubmitReim").val(TotalReim_ViewReim).attr("readonly", "readonly");


                    var Keterangan_ViewReim = $("#Keterangan_ViewReim-" + no).val();
                    $("#Keterangan_FormSubmitReim").val(Keterangan_ViewReim).attr("readonly", "readonly");


                }
            </script>

            <!-- Delete Reimburse -->
            <script>
                function DelReim(no) {
                    $("#PesanError_DelReim, #BtnReset_DelReim, #Loading_DelReim, #Detail_SubmitReim_id").hide();
                    $("#ModalTitle_DelReim").html("Delete Reimbursement / Topup Request");
                    $('#Form_DelReim').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    //default
                    var IdProject_view = $("#IdProject_view").val();
                    $("#IdProjectDefault_FormDelReim").val(IdProject_view).attr("readonly", "readonly");

                    var NmProject_ViewReim = $("#NmProject_ViewReim").val();
                    $("#NmProject_FormDelReim").val(NmProject_ViewReim).attr("readonly", "readonly");

                    var PakaiRap_ViewReim = $("#PakaiRap_ViewReim").val();
                    $("#PakaiRapDefault_FormDelReim").val(PakaiRap_ViewReim).attr("readonly", "readonly");


                    //content
                    var IdPrelimReqHd_ViewReim = $("#IdPrelimReqHd_ViewReim-" + no).val();
                    $("#IdPrelimReqHd_FormDelReim").val(IdPrelimReqHd_ViewReim).attr("readonly", "readonly");

                    var TglReim_ViewReim = $("#TglReim_ViewReim-" + no).val();
                    $("#TglReim_FormDelReim").val(TglReim_ViewReim).attr("readonly", "readonly");

                    var TotalReim_ViewReim = $("#TotalReim_ViewReim-" + no).val();
                    $("#TotalReim_FormDelReim").val(TotalReim_ViewReim).attr("readonly", "readonly");

                    var Keterangan_ViewReim = $("#Keterangan_ViewReim-" + no).val();
                    $("#Keterangan_FormDelReim").val(Keterangan_ViewReim).attr("readonly", "readonly");

                }
            </script>
<?php
        }
    }
}
