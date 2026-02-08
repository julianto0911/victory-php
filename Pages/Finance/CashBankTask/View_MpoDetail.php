<?php
                //MATERIAL ORDER 
                    //CASH BEFORE DELIVERY(2) AND PEMBAYARAN DP(3)
                        $no = 1;
                        
                        $q1 = mysqli_query($koneksi,"SELECT
                                                        tr_po_hd.IdPoHd,
                                                        tr_po_hd.TglPoHd,
                                                        tr_project.NmProject,
                                                        ms_supplier.NmSupplier,
                                                        tr_po_hd.GrandTotalPoHd,
                                                        tr_po_hd.SisaTagihan,
                                                        tr_po_hd.IdProject,
                                                        tr_po_hd.IdSupplier,
                                                        tr_po_hd.IdPaymentTerm
                                                    FROM
                                                        tr_po_hd,
                                                        tr_project,
                                                        ms_supplier
                                                    WHERE
                                                        tr_po_hd.StatusPoHd not in ('a','b') AND
                                                        tr_po_hd.IdPaymentTerm in ('1','2','3') AND
                                                        tr_po_hd.IdProject = tr_project.IdProject AND
                                                        tr_po_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                        tr_po_hd.SisaTagihan >0
                                                    ");
                        

                        while($data_q1 = mysqli_fetch_array($q1)){
                            $IdTrans = $data_q1['IdPoHd'];
                            $TglTrans = $data_q1['TglPoHd'];
                            $IdProject = $data_q1['IdProject'];
                            $NmProject = $data_q1['NmProject'];
                            $NmLawanTrans = $data_q1['NmSupplier'];
                            $IdLawanTrans = $data_q1['IdSupplier'];

                            $GrandTotal = $data_q1['GrandTotalPoHd'];
                            $SisaTagihan = $data_q1['SisaTagihan'];

                            $TypeTrans= substr($IdTrans,4,3);
                            if($TypeTrans == 'MPO'){
                                $TypeTransKata = 'Pembayaran Material Project '.$NmProject;
                            }

                            //payment term
                            $IdPaymentTerm = $data_q1['IdPaymentTerm'];
                            if($IdPaymentTerm == 1){
                                //tempo --> cek dulu inv matching
                                $q2 = mysqli_query($koneksi,"SELECT
                                                                    IdInvMatchHd
                                                                FROM
                                                                    tr_inv_match_hd
                                                                WHERE
                                                                    IdPoHd = '".$IdTrans."' AND
                                                                    StatusInvMatchHd = 'b'
                                                            ");
                                $ada_q2 = mysqli_num_rows($q2);
                            }
                            else if($IdPaymentTerm == 2){
                                //cash before delivery
                                $ada_q2 = 1;
                            }
                            else if($IdPaymentTerm == 3){
                                //cash before delivery
                                $ada_q2 = 1;
                            }

                            ?>
                                <tr>
                                    <td>
                                        <quote class="text-muted"><?php echo DateToIndo($TglTrans); ?></quote><br>
                                        <a href='Pages/Project/ProjectPurchaseOrder/HoSide/HoSideDetail/Report/PoReportPrint?<?php echo ('detail_1=' . $IdProject . '&detail_2=2&detail_3=' . $IdTrans); ?>' target="_blank" class="text-white"><?php echo $IdTrans; ?> <i class="fa-solid fa-download text-primary"></i></a>
                                    </td>
                                    <td class="align-middle">
                                        <quote class="text-muted"><?php echo $TypeTransKata; ?></quote><br>
                                        <?php echo strtoupper($NmLawanTrans); ?>
                                    </td>
                                    <td class="text-right align-middle">
                                        <div class="row">
                                            <div class="col-sm">
                                                <quote class="text-muted">Tag : </quote>
                                            </div>
                                            <div class="col-sm">
                                                <quote class="text-muted"><?php echo number_format($GrandTotal, 0, ',', '.'); ?></quote>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm">
                                                Sisa :
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($SisaTagihan, 0, ',', '.'); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-right align-middle">
                                        <?php
                                            if($ada_q2 == 1){
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_Utama" onclick="OneForm(<?php echo $no; ?>);" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                                <?php
                                            }
                                            else{
                                                ?>
                                                    <a class="btn btn-outline-info btn-xs"><i class="fa-solid fa-hourglass-half"></i></a>
                                                <?php
                                            }
                                        ?>
                                       
                                    </td>
                                </tr>

                                <input type="text" id="TypeTrans_view-<?php echo $no; ?>" value="<?php echo $TypeTrans; ?>" hidden>
                                <input type="text" id="IdTrans_view-<?php echo $no; ?>" value="<?php echo $IdTrans; ?>" hidden>
                                <input type="text" id="IdProject_view-<?php echo $no; ?>" value="<?php echo $IdProject; ?>" hidden>
                                <input type="text" id="NmProject_view-<?php echo $no; ?>" value="<?php echo $NmProject; ?>" hidden>
                                <input type="text" id="NmLawanTrans_view-<?php echo $no; ?>" value="<?php echo $NmLawanTrans; ?>" hidden>
                                <input type="text" id="IdLawanTrans_view-<?php echo $no; ?>" value="<?php echo $IdLawanTrans; ?>" hidden>


                            <?php
                            $no++;
                        }
            ?>
<!-- OutMpo -->
    <script>
        function OneForm(no) {
            $("#PesanError_Utama, #BtnReset_Utama, #Loading_Utama, #Detail_Utama_div").hide();
            $("#ModalTitle_Utama").html("Processing Transaction");

            var IdTrans_view = $("#IdTrans_view-" + no).val();
            $("#IdTrans_Form").val(IdTrans_view).attr("readonly", "readonly");

            var TypeTrans_view = $("#TypeTrans_view-" + no).val();
            $("#TypeTrans_Form").val(TypeTrans_view).attr("readonly", "readonly");

            var IdProject_view = $("#IdProject_view-" + no).val();
            $("#IdProject_Form").val(IdProject_view).attr("readonly", "readonly");

            var NmProject_view = $("#NmProject_view-" + no).val();
            $("#NmProject_Form").val(NmProject_view).attr("readonly", "readonly");

            var NmLawanTrans_view = $("#NmLawanTrans_view-" + no).val();
            $("#NmLawanTrans_Form").val(NmLawanTrans_view).attr("readonly", "readonly");

            var IdLawanTrans_view = $("#IdLawanTrans_view-" + no).val();
            $("#IdLawanTrans_Form1").val(IdLawanTrans_view).attr("readonly", "readonly");
        }
    </script>