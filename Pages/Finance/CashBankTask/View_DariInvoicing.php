<div class="card-body">
            <table id="InflowTable" class="table table-sm table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width:25%">Document No</th>
                        <th >Description</th>
                        <th class="text-center" style="width:30%">Total Amount</th>
                        <th style="width:5%"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q1 = mysqli_query($koneksi, "SELECT
                                            tr_finance_invoicing.DateInv,
                                            tr_finance_invoicing.IdInv,
                                            tr_finance_invoicing.NoReferensi,
                                            tr_project.NmProject,
                                            tr_finance_invoicing.TotalInv,
                                            tr_finance_invoicing.IdProject,
                                            tr_finance_invoicing.SisaTagihan,
                                            ms_customer.NmCustomer,
                                            ms_customer.IdCustomer
                                       FROM
                                            tr_finance_invoicing,
                                            tr_project,
                                            ms_customer
                                        WHERE
                                            tr_finance_invoicing.StatusInv = 'c' AND
                                            tr_finance_invoicing.IdProject = tr_project.IdProject AND
                                            tr_project.IdCustomer = ms_customer.IdCustomer
                                        ORDER BY
                                            tr_finance_invoicing.DateInv
                                        ");
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdTrans_I_Inv = $data_q1['IdInv'];
                        $TglTrans_I_Inv = $data_q1['DateInv'];
                        $IdProject_I_Inv = $data_q1['IdProject'];
                        $NmProject_I_Inv = $data_q1['NmProject'];
                        $NmLawanTrans_I_Inv = $data_q1['NmCustomer'];
                        $IdLawanTrans_I_Inv = $data_q1['IdCustomer'];

                        $NoReferensi_I_Inv = $data_q1['NoReferensi'];

                        $GrandTotal_I_Inv = $data_q1['TotalInv'];
                        $SisaTagihan_I_Inv = $data_q1['SisaTagihan'];

                        $TypeTrans_I_Inv = substr($IdTrans_I_Inv,4,3);
                        if($TypeTrans_I_Inv == 'INV'){
                            $TypeTransKata_I_Inv = 'Progress Pekerjaan '.$NmProject_I_Inv;
                        }

                        $AsalTrans_I_Inv = substr($NoReferensi_I_Inv,4,3);


                    ?>
                        <tr>
                            <td>
                                <quote class="text-muted"><?php echo datetoindo($TglTrans_I_Inv); ?></quote><br>
                                <a href='Pages\Finance\Invoicing\Project\Report\index?<?php echo ('detail_1=' . $IdProject_I_Inv . '&detail_2=' . $NoReferensi_I_Inv . '&detail_3=' . $IdTrans_I_Inv . '&detail_4=' . $AsalTrans_I_Inv); ?>' target="_blank" class="text-white"><?php echo $IdTrans_I_Inv; ?> <i class="fa-solid fa-download text-primary"></i></a>

                            </td>
                            <td class="align-middle">
                                <quote class="text-muted"><?php echo $TypeTransKata_I_Inv; ?></quote><br>
                                <?php echo strtoupper($NmLawanTrans_I_Inv); ?>
                            </td>
                            <td class="text-right align-middle">
                                <div class="row">
                                    <div class="col-sm">
                                        <quote class="text-muted">Inv : </quote>
                                    </div>
                                    <div class="col-sm">
                                        <quote class="text-muted"><?php echo number_format($GrandTotal_I_Inv, 0, ',', '.'); ?></quote>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        Sisa :
                                    </div>
                                    <div class="col-sm">
                                        <?php echo number_format($SisaTagihan_I_Inv, 0, ',', '.'); ?>
                                    </div>
                                </div>
                            </td>
                            <td class="text-right align-middle">
                                <a data-toggle="modal" data-target="#Form_Utama_I_Inv" onclick="OneForm_I_Inv(<?php echo $no; ?>);" class="btn btn-outline-success btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                            </td>
                        </tr>

                        <input type="text" id="TypeTrans_I_Inv_view-<?php echo $no; ?>" value="<?php echo $TypeTrans_I_Inv; ?>" hidden>
                        <input type="text" id="IdTrans_I_Inv_view-<?php echo $no; ?>" value="<?php echo $IdTrans_I_Inv; ?>" hidden>
                        <input type="text" id="IdProject_I_Inv_view-<?php echo $no; ?>" value="<?php echo $IdProject_I_Inv; ?>" hidden>
                        <input type="text" id="NmProject_I_Inv_view-<?php echo $no; ?>" value="<?php echo $NmProject_I_Inv; ?>" hidden>
                        <input type="text" id="NmLawanTrans_I_Inv_view-<?php echo $no; ?>" value="<?php echo $NmLawanTrans_I_Inv; ?>" hidden>
                        <input type="text" id="IdLawanTrans_I_Inv_view-<?php echo $no; ?>" value="<?php echo $IdLawanTrans_I_Inv; ?>" hidden>

                    <?php
                        $no++;
                    }
                    ?>
                </tbody>
            </table>

</div>

<!-- table Properties -->
    <script>
        $(function() {
            $('#InflowTable').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": false,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script>

<!-- ProcessInflowInv -->
    <script>
        function OneForm_I_Inv(no) {
            $("#PesanError_Utama_I_Inv, #BtnReset_Utama_I_Inv, #Loading_Utama_I_Inv, #Detail_Utama_I_Inv_div").hide();
            $("#ModalTitle_Utama_I_Inv").html("Processing Transaction");

            var IdTrans_I_Inv_view = $("#IdTrans_I_Inv_view-" + no).val();
            $("#IdTrans_I_Inv_Form").val(IdTrans_I_Inv_view).attr("readonly", "readonly");

            var TypeTrans_I_Inv_view = $("#TypeTrans_I_Inv_view-" + no).val();
            $("#TypeTrans_I_Inv_Form").val(TypeTrans_I_Inv_view).attr("readonly", "readonly");

            var IdProject_I_Inv_view = $("#IdProject_I_Inv_view-" + no).val();
            $("#IdProject_I_Inv_Form").val(IdProject_I_Inv_view).attr("readonly", "readonly");

            var NmProject_I_Inv_view = $("#NmProject_I_Inv_view-" + no).val();
            $("#NmProject_I_Inv_Form").val(NmProject_I_Inv_view).attr("readonly", "readonly");

            var NmLawanTrans_I_Inv_view = $("#NmLawanTrans_I_Inv_view-" + no).val();
            $("#NmLawanTrans_I_Inv_Form").val(NmLawanTrans_I_Inv_view).attr("readonly", "readonly");

            var IdLawanTrans_I_Inv_view = $("#IdLawanTrans_I_Inv_view-" + no).val();
            $("#IdLawanTrans_I_Inv_Form1").val(IdLawanTrans_I_Inv_view).attr("readonly", "readonly");
        }
    </script>
