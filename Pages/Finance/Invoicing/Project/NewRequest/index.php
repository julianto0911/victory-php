<?php
    $q1 = mysqli_query($koneksi,"SELECT
                                    tr_project_realisasi_hd.IdTrRealisasiHd AS NoRequest,
                                    tr_project_realisasi_hd.TglRealisasiHd AS TglRequest,
                                    tr_project_realisasi_hd.IdTrPengajuanOwnerHd,
                                    tr_project_realisasi_hd.IdProject,
                                    tr_project.NmProject,
                                    tr_project_realisasi_hd.ReqInvDate as ReqInvoiceDate,
                                    tr_project_bq_hd.IdProjectBqHd,
                                    tr_project.DppNilaiKontrak
                                FROM
                                    tr_project_realisasi_hd,
                                    tr_project,
                                    tr_project_bq_hd
                                WHERE
                                    tr_project_realisasi_hd.StatusRealisasiHd = 'd' AND
                                    tr_project_realisasi_hd.IdProject = tr_project.IdProject AND
                                    tr_project_realisasi_hd.IdProject = tr_project_bq_hd.IdProject
                                ");

    $ada_q1 = mysqli_num_rows($q1);

    if($ada_q1 == 0){
        echo '<i class="fa-solid fa-circle-info text-info"></i> <quote class="text-info"> Tidak Ada Request Invoice Untuk Saat Ini !</quote>';
    }
    else {
        ?>
            <div class="card card-primary">
                <div class="card-header">
                    <h5 class="card-title">NEW REQUEST WAITING LIST</h5>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                <i class="fas fa-expand"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                </div>
                    
                <div class="card-body">
                        <table id="TableNew" class="table table-bordered table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Type</th>
                                    <th>Document No</th>
                                    <th>Request Date</th>
                                    <th>Project</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    //REQUEST DARI PENGAJUAN PROGRESS tr_project_progress_pengajuan_hd
                                    
                                    $no = 1;
                                
                                    while($data_q1 = mysqli_fetch_array($q1)){
                                        $NoRequest = $data_q1['NoRequest'];
                                        $TglRequest = $data_q1['TglRequest'];
                                        $IdProject = $data_q1['IdProject'];
                                        $NmProject = $data_q1['NmProject'];
                                        $ReqInvoiceDate = $data_q1['ReqInvoiceDate'];
                                        $IdProjectBqHd = $data_q1['IdProjectBqHd']; 
                                        $DppNilaiKontrak = $data_q1['DppNilaiKontrak'];

                                        $IdTrPengajuanOwnerHd = $data_q1['IdTrPengajuanOwnerHd'];

                                        $CekType = substr($NoRequest,4,3);

                                        if($CekType == 'WIR'){
                                            $TypeRequest = 'Claim Progress Project';
                                        }

                                        ?>
                                            <tr>
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $TypeRequest; ?></td>
                                                <td><?php echo $NoRequest; ?></td>
                                                <td><?php echo datetoindo($ReqInvoiceDate); ?></td>
                                                <td><?php echo $NmProject; ?></td>
                                                <td>
                                                    <a href='Pages/Project/ProjectProgress/Work/WorkPerProject/Realisasi/SetupRealisasi/ReportRealisasi/ReportSummary?<?php echo ('detail_1='.$IdProject.'&detail_2='.$IdTrPengajuanOwnerHd.'&detail_3='.$IdProjectBqHd.'&detail_4=0&detail_5=0&detail_6='.$NoRequest); ?>' class="btn btn-xs bg-gradient-secondary" target="_blank">Report</a>
                                                    <a data-toggle="modal" data-target="#Form_Proses" onclick="Proses(<?php echo $no; ?>);" class="btn btn-warning btn-xs">Process</a>
                                                </td>
                                            </tr>

                                            <input type="number" id="IdProject_view-<?php echo $no; ?>" value="<?php echo $IdProject; ?>" hidden>
                                            <input type="text" id="NmProject_view-<?php echo $no; ?>" value="<?php echo $NmProject; ?>" hidden> 
                                            <input type="text" id="TypeRequest_view-<?php echo $no; ?>" value="<?php echo $TypeRequest; ?>" hidden>
                                            <input type="text" id="NoRequest_view-<?php echo $no; ?>" value="<?php echo $NoRequest; ?>" hidden>
                                            <input type="text" id="ReqInvoiceDate_view-<?php echo $no; ?>" value="<?php echo datetoindo($ReqInvoiceDate); ?>" hidden>
                                            <input type="text" id="CekType_view-<?php echo $no; ?>" value="<?php echo $CekType; ?>" hidden>
                                            <input type="text" id="DppNilaiKontrak_view-<?php echo $no; ?>" value="<?php echo $DppNilaiKontrak; ?>" hidden>

                                        <?php
                                        $no++;
                                    }
                                ?>
                            </tbody>
                        </table>
                </div>
            </div>

            <!-- table properties -->
            <script>
                $(function() {
                    $('#TableNew').DataTable({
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

            <!-- proses new request -->
            <script>
                function Proses(no) {
                    $("#PesanError_Proses, #BtnReset_Proses, #Loading_Proses, #DetailNewRequest_div").hide();
                    $("#ModalTitle_Proses").html("Process Invoice Request");

                    //tabwindow
                    var IdProject_view = $("#IdProject_view-" + no).val();
                    $("#IdProject_FormProses").val(IdProject_view).attr("readonly","readonly");

                    //konten
                    var NmProject_view = $("#NmProject_view-" + no).val();
                    $("#NmProject_FormProses").val(NmProject_view).attr("readonly","readonly");

                    var TypeRequest_view = $("#TypeRequest_view-" + no).val();
                    $("#TypeRequest_FormProses").val(TypeRequest_view).attr("readonly","readonly");

                    var NoRequest_view = $("#NoRequest_view-" + no).val();
                    $("#NoRequest_FormProses").val(NoRequest_view).attr("readonly","readonly");

                    var ReqInvoiceDate_view = $("#ReqInvoiceDate_view-" + no).val();
                    $("#ReqInvoiceDate_FormProses").val(ReqInvoiceDate_view).attr("readonly","readonly");

                    var CekType_view = $("#CekType_view-" + no).val();
                    $("#CekType_FormProses").val(CekType_view).attr("readonly","readonly");

                    var DppNilaiKontrak_view = $("#DppNilaiKontrak_view-" + no).val();
                    $("#DppNilaiKontrak_FormProses").val(DppNilaiKontrak_view).attr("readonly","readonly");
                }
            </script>
        <?php
    }
?>