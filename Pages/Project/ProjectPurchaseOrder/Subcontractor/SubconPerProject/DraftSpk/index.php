<!-- DRAFT SPK // INDEX TRANSAKSI PER PROJECT -->
<table id="Table-DraftSpkList" class="table table-bordered table-hover" style="width: 100%;">
    <thead>
        <tr>
            <th>No</th>
            <th>Document</th> 
            <th>Desctiption</th> 
            <th>Note</th> 
            <th class="col-1 text-center">Status</th> 
            <th class="text-center col-1">Action</th> 
        </tr>
    </thead>
    <tbody>
        <?php
            $no = 1;
            $q1 = mysqli_query($koneksi,"SELECT
                                            IdSpkSubkonHd,
                                            TglSpkSubkonHd,
                                            NmPekerjaanSubkonHd,
                                            TglMulaiSubkonHd,
                                            TglSelesaiSubkonHd,
                                            KetSubkonHd,
                                            StatusSubkonHd
                                        FROM
                                            tr_spk_subkon_hd
                                        WHERE
                                            IdProject = '".$IdProjectDefault."' AND
                                            KdMsCoaProjectHd = 3 AND
                                            StatusSubkonHd in ('m','n','p','r','s','t','u','v','w')
                                        ");
            while($data_q1 = mysqli_fetch_array($q1)){
                $IdDraftHd = $data_q1['IdSpkSubkonHd'];
                $TglDraftHd_Dba = $data_q1['TglSpkSubkonHd'];
                $NmPekerjaanDraftHd = $data_q1['NmPekerjaanSubkonHd'];
                $TglMulaiDraftHd = $data_q1['TglMulaiSubkonHd'];
                $TglSelesaiDraftHd = $data_q1['TglSelesaiSubkonHd'];
                $KetDraftHd = $data_q1['KetSubkonHd'];
                
                $StatusDraftHd = $data_q1['StatusSubkonHd'];
                if($StatusDraftHd == 'm'){
                    $StatusDraftHd_Table = '<i class="fa-solid fa-lock-open text-info"></i> New';
                }
                else if($StatusDraftHd == 'n'){
                    $StatusDraftHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Draft Submitted';
                }
                else if($StatusDraftHd == 'p'){
                    $StatusDraftHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Perhitungan Qs';
                }
                else if($StatusDraftHd == 'r'){
                    $StatusDraftHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Approval PM';
                }
                else if($StatusDraftHd == 's'){
                    $StatusDraftHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Komparasi';
                }
                else if($StatusDraftHd == 't'){
                    $StatusDraftHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Pemilihan Vendor';
                }
                else if($StatusDraftHd == 'u'){
                    $StatusDraftHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Tax Review';
                }
                else if($StatusDraftHd == 'v'){
                    $StatusDraftHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Legal Review';
                }
                else if($StatusDraftHd == 'w'){
                    $StatusDraftHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Approval Final Spk';
                }







               

                if($TglDraftHd_Dba == ''){
                    $TglDraftHd = 'Not Set';
                }
                else {
                    $TglDraftHd = DateToIndo($TglDraftHd_Dba);
                }


            
                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td>
                            <quote class="text-muted"><?php echo $TglDraftHd; ?></quote> <br>
                            <?php echo $IdDraftHd; ?>
                        </td>
                        <td>
                            <quote class="text-muted"><?php echo datetoindo($TglMulaiDraftHd).' - '.datetoindo($TglSelesaiDraftHd); ?> </quote> <br>
                            <?php echo $NmPekerjaanDraftHd; ?>
                        </td>
                        <td><?php echo $KetDraftHd; ?></td>
                        <td class="text-center align-middle"><?php echo $StatusDraftHd_Table; ?></td>
                        <td class="text-center align-middle">
                            <?php
                                if(in_array('87_y',$ValidasiAccess)){
                                    ?>
                                        <a href="media?page=s201&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdDraftHd.'&detail_5=0'); ?>" class="btn btn-info btn-xs col-sm-5">Setup</a>
                                    <?php
                                }
                            ?>
                            <?php
                                if($StatusDraftHd == 'm' OR $StatusDraftHd == 'n' OR $StatusDraftHd == 'p' OR $StatusDraftHd == 'r' OR $StatusDraftHd == 's'){
                                    if(in_array('87_y',$ValidasiInput)){
                                        ?>
                                            <a data-toggle="modal" data-target="#Form_DelDraftSubcon" onclick="DelDraftSubcon(<?php echo $no; ?>);" class="btn btn-danger btn-xs  col-sm-5">Del</a>
                                        <?php
                                    }
                                }
                            ?>
                            
                        </td>
                    </tr>

                    <input type="text" id="IdDraftHd_DraftSubconView-<?php echo $no; ?>" value="<?php echo $IdDraftHd; ?>" readonly hidden>
                    <input type="text" id="NmPekerjaanDraftHd_DraftSubconView-<?php echo $no; ?>" value="<?php echo $NmPekerjaanDraftHd; ?>" readonly hidden>
                    <input type="text" id="TglDraftHd_DraftSubconView-<?php echo $no; ?>" value="<?php echo $TglDraftHd; ?>" readonly hidden>
                    <input type="text" id="PeriodePekerjaan_DraftSubconView-<?php echo $no; ?>" value="<?php echo DateToIndo($TglMulaiDraftHd).' s/d '.DateToIndo($TglSelesaiDraftHd); ?>" readonly hidden>

                <?php
                $no++;
            }
        ?>
    </tbody>
</table>


<!-- table properties -->
    <script>
        $(function() {
            $('#Table-DraftSpkList').DataTable({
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

<!-- delete draft -->
    <script>
        function DelDraftSubcon(no) {
            $("#PesanError_DelDraftSubcon, #BtnReset_DelDraftSubcon, #Loading_DelDraftSubcon").hide();
            $("#ModalTitle_DelDraftSubcon").html("Delete Draft Spk Subcon");

            var IdDraftHd_DraftSubconView = $("#IdDraftHd_DraftSubconView-" + no).val();
            $("#IdDraftHd_FormDelDraft").val(IdDraftHd_DraftSubconView).attr("readonly","readonly");

            var NmPekerjaanDraftHd_DraftSubconView = $("#NmPekerjaanDraftHd_DraftSubconView-" + no).val();
            $("#NmPekerjaanDraftHd_FormDelDraft").val(NmPekerjaanDraftHd_DraftSubconView).attr("readonly","readonly");

            var TglDraftHd_DraftSubconView = $("#TglDraftHd_DraftSubconView-" + no).val();
            $("#TglDraftHd_FormDelDraft").val(TglDraftHd_DraftSubconView).attr("readonly","readonly");

            var PeriodePekerjaan_DraftSubconView = $("#PeriodePekerjaan_DraftSubconView-" + no).val();
            $("#PeriodePekerjaan_FormDelDraft").val(PeriodePekerjaan_DraftSubconView).attr("readonly","readonly");
            
            var TotalDraftHd_DraftSubconView = $("#TotalDraftHd_DraftSubconView-" + no).val();
            $("#TotalDraftHd_FormDelDraft").val(TotalDraftHd_DraftSubconView).attr("readonly","readonly");

            var IdProjectDefault = $("#IdProjectDefault").val(); //default
            $("#IdProjectDefault_FormDelDraft").val(IdProjectDefault).attr("readonly","readonly");
            
            

        }
    </script>
