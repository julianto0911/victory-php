<?php
if (!in_array('152_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row">
        <div class="col-sm">
            <table class="table table-sm table-hover" style="width: 100%;" id="IdTableReturn">
                <thead>
                    <tr>
                        <th>Return No</th>
                        <th>Return Date</th>
                        <th>Type</th>
                        <th>References</th>
                        <th>Vendor</th>
                        <th>Amount</th>
                        <th>Note</th>
                        <th>Status</th>
                        <th class="col-1 text-center"></th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $No = 1;
                    $q600 = mysqli_query($koneksi, "SELECT
                                                    tr_alat_retur_hd.IdAlatReturHd,
                                                    tr_alat_retur_hd.TglAlatReturHd,
                                                    tr_alat_retur_hd.TipeSpk,
                                                    tr_alat_retur_hd.IdSpkAlatHd,
                                                    tr_alat_retur_hd.StatusAlatReturHd,
                                                    tr_alat_retur_hd.LastUpdateBy,
                                                    tr_alat_retur_hd.LastUpdateDate,
                                                    tr_alat_retur_hd.PostingBy,
                                                    tr_alat_retur_hd.PostingDate,
                                                    ms_supplier.NmSupplier,
                                                    tr_alat_retur_hd.GrandTotalRetur,
                                                    tr_alat_retur_hd.KetAlatReturHd,
                                                    tr_alat_retur_hd.IdSupplier
                                                FROM
                                                    tr_alat_retur_hd
                                                    JOIN ms_supplier ON tr_alat_retur_hd.IdSupplier = ms_supplier.IdSupplier
                                                WHERE
                                                    tr_alat_retur_hd.IdProject = '$IdProjectDefault'
                                    ");
                    while ($data_q600 = mysqli_fetch_assoc($q600)) {
                        $IdAlatReturHd = $data_q600['IdAlatReturHd'];
                        $TglAlatReturHd = $data_q600['TglAlatReturHd'];
                        $TipeSpk = $data_q600['TipeSpk'];
                        $IdSpkAlatHd = $data_q600['IdSpkAlatHd'];

                        if ($TipeSpk == 'B') {
                            $NmTipeSpk = 'Beli';
                        } else if ($TipeSpk == 'S') {
                            $NmTipeSpk = 'Sewa';
                        } else if ($TipeSpk == 'M') {
                            $NmTipeSpk = 'Maintenance';
                        }

                        $NmSupplier = $data_q600['NmSupplier'];
                        $GrandTotalRetur = $data_q600['GrandTotalRetur'];

                        $StatusAlatReturHd = $data_q600['StatusAlatReturHd'];
                        if ($StatusAlatReturHd == 'a') {
                            $StatusKata = '<i class="fa-solid fa-lock-open text-warning"></i>  Waiting for Approval';
                        } else if ($StatusAlatReturHd == 'b') {
                            $StatusKata = '<i class="fa-solid fa-lock text-success"></i>   Approved';
                        } else if ($StatusAlatReturHd == 'c') {
                            $StatusKata = '<i class="fa-solid fa-lock text-danger"></i>    Completed';
                        }

                        $KetAlatReturHd = $data_q600['KetAlatReturHd'];
                        $IdSupplier = $data_q600['IdSupplier'];

                        echo "
                            <tr>
                                <td>$IdAlatReturHd</td>
                                <td>" . datetoindo($TglAlatReturHd) . "</td>
                                <td>$NmTipeSpk</td>
                                <td>$IdSpkAlatHd</td>
                                <td>$NmSupplier</td>
                                <td>" . number_format($GrandTotalRetur, 2, ',', '.') . "</td>
                                <td>$KetAlatReturHd</td>
                                <td>$StatusKata</td>
                                <td class= 'text-center'>
                        ";



                        if ($StatusAlatReturHd == 'a') {
                            if (in_array('152_y', $ValidasiInput) or in_array('152_y', $ValidasiApprove)) {
                                echo "<a data-toggle='modal' data-target='#Form_DelRtr' onclick='DelRtr($No);' class='btn btn-danger btn-xs col-sm-6'>Delete</a>";
                            }
                            if (in_array('152_y', $ValidasiApprove)) {
                                echo "<a data-toggle='modal' data-target='#Form_ApproveRtr' onclick='ApproveRtr($No);' class='btn btn-success btn-xs col-sm-6'>Approve</a>";
                            }

                            echo "
                                    </td>
                                </tr>
                            ";
                        } else {
                            echo "<a data-toggle='modal' data-target='#Form_ViewRtr' onclick='ViewRtr($No);' class='btn btn-info btn-xs col-sm'>View</a>";
                        }

                        echo "
                            <input type='text' id='KetAlatReturHd_view-$No' value='$KetAlatReturHd' hidden readonly>
                            <input type='text' id='TipeSpk_view-$No' value='$TipeSpk' hidden readonly>
                            <input type='text' id='IdSupplier_view-$No' value='$IdSupplier' hidden readonly>
                            <input type='text' id='IdAlatReturHd_view-$No' value='$IdAlatReturHd' hidden readonly>
                            <input type='text' id='IdSpkAlatHd_view-$No' value='$IdSpkAlatHd' hidden readonly>
                        ";

                        $No++;
                    }
                    ?>

                </tbody>
            </table>

            <!-- approve -->
            <script>
                function ApproveRtr(Id) {
                    $("#PesanError_ApproveRtr, #BtnReset_ApproveRtr, #Loading_ApproveRtr, #DetailApproveRtrId").hide();
                    $("#ModalTitle_ApproveRtr").html("Approval");

                    //last oke
                    $('#Form_ApproveRtr').modal({
                        backdrop: 'static',
                        keyboard: false
                    }).on('shown.bs.modal', function() {
                        $('#BtnClose_ApproveRtr').focus();
                    });

                    //Default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormApproveRtr").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormApproveRtr").val(PakaiRapDefault).attr("readonly", "readonly");

                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormApproveRtr").val(NmProject_Default).attr("readonly", "readonly");

                    //condent
                    var KetAlatReturHd_view = $("#KetAlatReturHd_view-" + Id).val();
                    $("#KetAlatReturHd_FormApproveRtr").val(KetAlatReturHd_view).attr("readonly", "readonly");

                    var TipeSpk_view = $("#TipeSpk_view-" + Id).val();
                    $("#TipeSpk_FormApproveRtr").val(TipeSpk_view).attr("readonly", "readonly");

                    var IdSupplier_view = $("#IdSupplier_view-" + Id).val();
                    $("#IdSupplier_FormApproveRtr").val(IdSupplier_view).attr("readonly", "readonly");

                    var IdAlatReturHd_view = $("#IdAlatReturHd_view-" + Id).val();
                    $("#IdAlatReturHd_FormApproveRtr").val(IdAlatReturHd_view).attr("readonly", "readonly");

                    var IdSpkAlatHd_view = $("#IdSpkAlatHd_view-" + Id).val();
                    $("#IdSpkAlatHd_FormApproveRtr").val(IdSpkAlatHd_view).attr("readonly", "readonly");

                }
            </script>

            <!-- Delete  -->
            <script>
                function DelRtr(Id) {
                    $("#PesanError_DelRtr, #BtnReset_DelRtr, #Loading_DelRtr, #DetailDelRtrId").hide();
                    $("#ModalTitle_DelRtr").html("Delete");

                    //last oke
                    $('#Form_DelRtr').modal({
                        backdrop: 'static',
                        keyboard: false
                    }).on('shown.bs.modal', function() {
                        $('#BtnClose_DelRtr').focus();
                    });

                    //Default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormDelRtr").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormDelRtr").val(PakaiRapDefault).attr("readonly", "readonly");

                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormDelRtr").val(NmProject_Default).attr("readonly", "readonly");

                    //condent
                    var KetAlatReturHd_view = $("#KetAlatReturHd_view-" + Id).val();
                    $("#KetAlatReturHd_FormDelRtr").val(KetAlatReturHd_view).attr("readonly", "readonly");

                    var TipeSpk_view = $("#TipeSpk_view-" + Id).val();
                    $("#TipeSpk_FormDelRtr").val(TipeSpk_view).attr("readonly", "readonly");

                    var IdSupplier_view = $("#IdSupplier_view-" + Id).val();
                    $("#IdSupplier_FormDelRtr").val(IdSupplier_view).attr("readonly", "readonly");

                    var IdAlatReturHd_view = $("#IdAlatReturHd_view-" + Id).val();
                    $("#IdAlatReturHd_FormDelRtr").val(IdAlatReturHd_view).attr("readonly", "readonly");

                    var IdSpkAlatHd_view = $("#IdSpkAlatHd_view-" + Id).val();
                    $("#IdSpkAlatHd_FormDelRtr").val(IdSpkAlatHd_view).attr("readonly", "readonly");

                }
            </script>

            <!-- View  -->
            <script>
                function ViewRtr(Id) {
                    $("#PesanError_ViewRtr, #BtnReset_ViewRtr, #Loading_ViewRtr, #DetailViewId").hide();
                    $("#ModalTitle_ViewRtr").html("Delete");

                    //last oke
                    $('#Form_ViewRtr').modal({
                        backdrop: 'static',
                        keyboard: false
                    }).on('shown.bs.modal', function() {
                        $('#BtnClose_ViewRtr').focus();
                    });

                    //Default
                    var IdProject_Default = $("#IdProject_Default").val();
                    $("#IdProjectDefault_FormViewRtr").val(IdProject_Default).attr("readonly", "readonly");

                    var PakaiRapDefault = $("#PakaiRapDefault").val();
                    $("#PakaiRapDefault_FormViewRtr").val(PakaiRapDefault).attr("readonly", "readonly");

                    var NmProject_Default = $("#NmProject_Default").val();
                    $("#NmProjectDefault_FormViewRtr").val(NmProject_Default).attr("readonly", "readonly");

                    //condent
                    var KetAlatReturHd_view = $("#KetAlatReturHd_view-" + Id).val();
                    $("#KetAlatReturHd_FormViewRtr").val(KetAlatReturHd_view).attr("readonly", "readonly");

                    var TipeSpk_view = $("#TipeSpk_view-" + Id).val();
                    $("#TipeSpk_FormViewRtr").val(TipeSpk_view).attr("readonly", "readonly");

                    var IdSupplier_view = $("#IdSupplier_view-" + Id).val();
                    $("#IdSupplier_FormViewRtr").val(IdSupplier_view).attr("readonly", "readonly");

                    var IdAlatReturHd_view = $("#IdAlatReturHd_view-" + Id).val();
                    $("#IdAlatReturHd_FormViewRtr").val(IdAlatReturHd_view).attr("readonly", "readonly");

                    var IdSpkAlatHd_view = $("#IdSpkAlatHd_view-" + Id).val();
                    $("#IdSpkAlatHd_FormViewRtr").val(IdSpkAlatHd_view).attr("readonly", "readonly");

                }
            </script>

            <script>
                $(function() {
                    $('#IdTableReturn').DataTable({
                        "paging": true,
                        "lengthChange": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": true,
                        "responsive": true,
                        "pageLength": 10,
                        "order": [
                            [7, "asc"]
                        ],
                        "language": {
                            "decimal": ",",
                            "thousands": "."
                        },
                        "buttons": ["copy", "csv", "excel", "pdf", "print"]
                    }).buttons().container().appendTo('#IdTableReturn_wrapper .col-md-6:eq(0)');
                });
            </script>

        </div>
    </div>
<?php
}
?>