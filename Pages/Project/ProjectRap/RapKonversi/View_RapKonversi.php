<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
    <div class="row">
        <div class='col-sm'>
            <div class="card">
                <div class="card-body">
                    <table id="TableList" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Konversi No</th>
                                <th>RAP No</th>
                                <th>Keterangan</th>
                                <th>Konversi</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no=1;
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                tr_project_rap_konversi.IdKonversi,
                                                                tr_project_rap_konversi.IdProject,
                                                                tr_project.NmProject,
                                                                tr_project_rap_konversi.IdTrRapHd,
                                                                tr_project_rap_konversi.TglKonversi,
                                                                tr_project_rap_konversi.KdMsCoaProjectDt_Asal,
                                                                tr_project_rap_konversi.NilaiKonversi,
                                                                tr_project_rap_konversi.KdMsCoaProjectDt_Tujuan,
                                                                tr_project_rap_konversi.KetKonversi,
                                                                tr_project_rap_konversi.StatusKonversi
                                                            FROM
                                                                tr_project_rap_konversi,
                                                                tr_project
                                                            WHERE   
                                                                tr_project_rap_konversi.IdProject = tr_project.IdProject
                                                            ");

                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdKonversi = $data_q1['IdKonversi'];
                                    $NmProject = $data_q1['NmProject'];
                                    $IdTrRapHd = $data_q1['IdTrRapHd'];
                                    $TglKonversi = $data_q1['TglKonversi'];
                                    $NilaiKonversi = $data_q1['NilaiKonversi'];
                                    $KetKonversi = $data_q1['KetKonversi'];
                                    $StatusKonversi = $data_q1['StatusKonversi'];
                                    $IdProject = $data_q1['IdProject'];

                                    $KdMsCoaProjectDt_Asal = $data_q1['KdMsCoaProjectDt_Asal'];
                                        $q2 = mysqli_query($koneksi,"SELECT 
                                                                        ms_coa_project_dt.NmMsCoaProjectDt AS NmMsCoaProjectDt_Asal, 
                                                                        ms_coa_project_hd.NmMsCoaProjectHd AS NmMsCoaProjectHd_Asal 
                                                                    FROM 
                                                                        ms_coa_project_dt, 
                                                                        ms_coa_project_hd 
                                                                    WHERE 
                                                                        ms_coa_project_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal."'  AND  
                                                                        ms_coa_project_dt.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd
                                                                    ");

                                        $data_q2 = mysqli_fetch_array($q2);
                                        $NmMsCoaProjectDt_Asal = $data_q2['NmMsCoaProjectDt_Asal'];
                                        $NmMsCoaProjectHd_Asal = $data_q2['NmMsCoaProjectHd_Asal'];

                                    $KdMsCoaProjectDt_Tujuan = $data_q1['KdMsCoaProjectDt_Tujuan'];
                                        $q3 = mysqli_query($koneksi,"SELECT 
                                                                        ms_coa_project_dt.NmMsCoaProjectDt AS NmMsCoaProjectDt_Tujuan, 
                                                                        ms_coa_project_hd.NmMsCoaProjectHd AS NmMsCoaProjectHd_Tujuan 
                                                                    FROM 
                                                                        ms_coa_project_dt, 
                                                                        ms_coa_project_hd 
                                                                    WHERE 
                                                                        ms_coa_project_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Tujuan."'  AND  
                                                                        ms_coa_project_dt.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd
                                                                    ");
                                        $data_q3 = mysqli_fetch_array($q3);
                                        $NmMsCoaProjectDt_Tujuan = $data_q3['NmMsCoaProjectDt_Tujuan'];
                                        $NmMsCoaProjectHd_Tujuan = $data_q3['NmMsCoaProjectHd_Tujuan'];

                                    if($StatusKonversi == 'a'){
                                        $StatusKonversi_Table = '<span class="text-fuchsia col-12"> Wait For Posting</span>';
                                    }
                                    else if($StatusKonversi == 'b'){
                                        $StatusKonversi_Table = '<span class="text-success col-12">  Wait For Approval</span>';
                                    }
                                    else if($StatusKonversi == 'c'){
                                        $StatusKonversi_Table = '<span class="text-secondary col-12">   Approved</span>';
                                    }


                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td>
                                                <?php echo $IdKonversi; ?><br>
                                                <quote class="text-muted"><?php echo DateToIndo($TglKonversi); ?></quote>
                                            </td>
                                            <td>
                                                <?php echo $IdTrRapHd; ?><br>
                                                <quote class="text-muted"><?php echo $NmProject; ?></quote>
                                            </td>
                                            <td><?php echo $KetKonversi; ?></td>
                                            <td>
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                <?php echo $NmMsCoaProjectHd_Asal.' - '.$KdMsCoaProjectDt_Asal; ?>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm text-muted">
                                                                <?php echo $NmMsCoaProjectDt_Asal; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm text-center">
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                <i class="fa-solid fa-right-long fa-xl"></i>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                Rp. <?php echo number_format($NilaiKonversi,0,',','.'); ?>
                                                            </div>
                                                        </div>
                                                        

                                                    </div>
                                                    <div class="col-sm">
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                <?php echo $NmMsCoaProjectHd_Tujuan.' - '.$KdMsCoaProjectDt_Tujuan; ?>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm text-muted">
                                                                <?php echo $NmMsCoaProjectDt_Tujuan; ?>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="row">
                                                    <div class="col-sm text-center">
                                                        <?php echo $StatusKonversi_Table; ?>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <?php
                                                    if($StatusKonversi == 'a'){
                                                        if(in_array('25_y',$ValidasiInput)){
                                                            ?>
                                                                <a data-toggle="modal" data-target="#Form_DelKonversi" onclick="DelKonversi(<?php echo $no; ?>);" class="btn btn-danger btn-xs col-sm"> Del </a><br><br>
                                                            <?php
                                                        }
                                                        if(in_array('25_y',$ValidasiPost)){
                                                            ?>
                                                                <a data-toggle="modal" data-target="#Form_PostKonversi" onclick="PostKonversi(<?php echo $no; ?>);" class="btn bg-fuchsia btn-xs col-sm">Post</a>
                                                            <?php
                                                        }                                        
                                                    }
                                                    else if($StatusKonversi == 'b'){
                                                        if(in_array('25_y',$ValidasiApprove)){
                                                            ?>
                                                                <a data-toggle="modal" data-target="#Form_ApproveKonversi" onclick="ApproveKonversi(<?php echo $no; ?>);" class="btn btn-success btn-xs col-sm">Approve</a>
                                                            <?php
                                                        }
                                                    }
                                                    
                                                    
                                                ?>
                                            </td>
                                        </tr>


                                        <input type="number" id="IdProject_View-<?php echo $no; ?>" value="<?php echo $IdProject; ?>" hidden>
                                        <input type="text" id="IdTrRapHd_View-<?php echo $no; ?>" value="<?php echo $IdTrRapHd; ?>"  hidden>
                                        <input type="text" id="IdKonversi_View-<?php echo $no; ?>" value="<?php echo $IdKonversi; ?>"  hidden>
                                        <input type="text" id="KetKonversi_View-<?php echo $no; ?>" value="<?php echo $KetKonversi; ?>"  hidden>
                                        <input type="number" id="NilaiKonversi_View-<?php echo $no; ?>" value="<?php echo $NilaiKonversi; ?>"  hidden>

                                        <input type="text" id="NmMsCoaProjectHd_Asal_view-<?php echo $no; ?>" value="<?php echo $NmMsCoaProjectHd_Asal; ?>"  hidden>
                                        <input type="text" id="NmMsCoaProjectHd_Tujuan_View-<?php echo $no; ?>" value="<?php echo $NmMsCoaProjectHd_Tujuan; ?>"  hidden>
           
    
                                    <?php
                                    $no++;
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<!-- table properties -->
    <script>
        $(function() {
            $('#TableList').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "order": [[ 5, "desc" ]],
            });
        });
    </script>

<!-- posting -->
    <script>
        function PostKonversi(no) {
            $("#PesanError_PostKonversi, #BtnReset_PostKonversi, #Loading_PostKonversi, #DetailKonversiPost_div").hide();
            $("#ModalTitle_PostKonversi").html("Posting Rap Konversi");

            var IdKonversi_View = $("#IdKonversi_View-" + no).val();
            $("#IdKonversi_FormPost").val(IdKonversi_View).attr("readonly","readonly");

            var IdProject_View = $("#IdProject_View-" + no).val();
            $("#IdProject_FormPost").val(IdProject_View).attr("readonly","readonly");
            
            var IdTrRapHd_View = $("#IdTrRapHd_View-" + no).val();
            $("#IdTrRapHd_FormPost").val(IdTrRapHd_View).attr("readonly","readonly");

            var NmMsCoaProjectHd_Asal_view = $("#NmMsCoaProjectHd_Asal_view-" + no).val();
            $("#NmMsCoaProjectHd_Asal_FormPost").val(NmMsCoaProjectHd_Asal_view).attr("readonly","readonly");

            var NmMsCoaProjectHd_Tujuan_View = $("#NmMsCoaProjectHd_Tujuan_View-" + no).val();
            $("#NmMsCoaProjectHd_Tujuan_FormPost").val(NmMsCoaProjectHd_Tujuan_View).attr("readonly","readonly");

            var KetKonversi_View = $("#KetKonversi_View-" + no).val();
            $("#KetKonversi_FormPost").val(KetKonversi_View).attr("readonly","readonly");
        }
    </script>

<!-- Approve -->
    <script>
        function ApproveKonversi(no) {
            $("#PesanError_ApproveKonversi, #BtnReset_ApproveKonversi, #Loading_ApproveKonversi, #DetailKonversiPost_div").hide();
            $("#ModalTitle_ApproveKonversi").html("Approve Rap Konversi");

            var IdKonversi_View = $("#IdKonversi_View-" + no).val();
            $("#IdKonversi_FormApprove").val(IdKonversi_View).attr("readonly","readonly");

            var IdProject_View = $("#IdProject_View-" + no).val();
            $("#IdProject_FormApprove").val(IdProject_View).attr("readonly","readonly");
            
            var IdTrRapHd_View = $("#IdTrRapHd_View-" + no).val();
            $("#IdTrRapHd_FormApprove").val(IdTrRapHd_View).attr("readonly","readonly");

            var NmMsCoaProjectHd_Asal_view = $("#NmMsCoaProjectHd_Asal_view-" + no).val();
            $("#NmMsCoaProjectHd_Asal_FormApprove").val(NmMsCoaProjectHd_Asal_view).attr("readonly","readonly");

            var NmMsCoaProjectHd_Tujuan_View = $("#NmMsCoaProjectHd_Tujuan_View-" + no).val();
            $("#NmMsCoaProjectHd_Tujuan_FormApprove").val(NmMsCoaProjectHd_Tujuan_View).attr("readonly","readonly");

            var KetKonversi_View = $("#KetKonversi_View-" + no).val();
            $("#KetKonversi_FormApprove").val(KetKonversi_View).attr("readonly","readonly");

            var NilaiKonversi_View = $("#NilaiKonversi_View-" + no).val();
            $("#NilaiKonversi_FormApprove").val(NilaiKonversi_View).attr("readonly","readonly");

            
        }
    </script>

<!-- Delete -->
    <script>
        function DelKonversi(no) {
            $("#PesanError_DelKonversi, #BtnReset_DelKonversi, #Loading_DelKonversi, #DetailKonversiPost_div").hide();
            $("#ModalTitle_DelKonversi").html("Delete Rap Konversi");

            var IdKonversi_View = $("#IdKonversi_View-" + no).val();
            $("#IdKonversi_FormDel").val(IdKonversi_View).attr("readonly","readonly");

            var IdProject_View = $("#IdProject_View-" + no).val();
            $("#IdProject_FormDel").val(IdProject_View).attr("readonly","readonly");
            
            var IdTrRapHd_View = $("#IdTrRapHd_View-" + no).val();
            $("#IdTrRapHd_FormDel").val(IdTrRapHd_View).attr("readonly","readonly");

            var NmMsCoaProjectHd_Asal_view = $("#NmMsCoaProjectHd_Asal_view-" + no).val();
            $("#NmMsCoaProjectHd_Asal_FormDel").val(NmMsCoaProjectHd_Asal_view).attr("readonly","readonly");

            var NmMsCoaProjectHd_Tujuan_View = $("#NmMsCoaProjectHd_Tujuan_View-" + no).val();
            $("#NmMsCoaProjectHd_Tujuan_FormDel").val(NmMsCoaProjectHd_Tujuan_View).attr("readonly","readonly");

            var KetKonversi_View = $("#KetKonversi_View-" + no).val();
            $("#KetKonversi_FormDel").val(KetKonversi_View).attr("readonly","readonly");

            var NilaiKonversi_View = $("#NilaiKonversi_View-" + no).val();
            $("#NilaiKonversi_FormDel").val(NilaiKonversi_View).attr("readonly","readonly");

            
        }
    </script>

