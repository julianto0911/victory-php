<?php 
    if($StatusSpkUpahHd == 'c'){
        echo '<div class="card card-warning card-outline collapsed-card">';
    }
    else {
        echo '<div class="card card-warning ">';
    }
    ?>

    <div class="card-header">
        <h3 class="card-title text-sm">Detail Pekerjaan Draft</h3>
        
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <?php
                if($StatusSpkUpahHd == 'c'){
                    ?>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-plus fa-xs"></i>
                        </button>
                    <?php
                }
                else {
                    ?>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus fa-xs"></i>
                        </button>
                    <?php
                }
            ?>
            
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <?php
                    $GrandTotalSpk = 0;;
                    $q1 = mysqli_query($koneksi,"SELECT
                                                    KdPekerjaan,
                                                    NmGroup,
                                                    Urutan
                                                FROM
                                                    tr_spk_upah_group_dt
                                                WHERE
                                                    IdSpkUpahHd = '".$IdSpkUpahHd."'
                                                ORDER BY
                                                    Urutan ASC
                                                ");
                    while($data_q1 = mysqli_fetch_assoc($q1)){
                        $KdPekerjaan = $data_q1['KdPekerjaan'];
                        $NmGroup = $data_q1['NmGroup'];
                        $Urutan = $data_q1['Urutan'];

                        ?>  


                            <div class="callout callout-warning">
                                <?php
                                    if($StatusSpkUpahHd == 'a'){
                                        if (in_array('74_y', $ValidasiInput)) {
                                            ?>
                                                <div class="col-sm">
                                                    <a data-toggle="modal" data-target="#Form_AddPekerjaan" onclick="AddPekerjaan(<?php echo $KdPekerjaan; ?>);" class="btn btn-success btn-xs float-right text-decoration-none">Add Detail</a>
                                                </div>
                                                <div class="col-sm">
                                                    <a data-toggle="modal" data-target="#Form_DelGroup" onclick="DelGroup(<?php echo $KdPekerjaan; ?>);" class="btn btn-danger btn-xs float-right text-decoration-none">Del Group</a>
                                                </div>
                                                <div class="col-sm">
                                                    <a data-toggle="modal" data-target="#Form_EditGroup" onclick="EditGroup(<?php echo $KdPekerjaan; ?>);" class="btn btn-warning btn-xs float-right text-decoration-none">Edit Group</a>
                                                </div>
                                            <?php
                                        }
                                        else {
                                            ?>
                                                <div class="col-sm">
                                                    <a class="btn btn-success btn-xs float-right text-decoration-none disabled">Add Detail</a>
                                                </div>
                                                <div class="col-sm">
                                                    <a class="btn btn-danger btn-xs float-right text-decoration-none disabled">Del Group</a>
                                                </div>
                                                <div class="col-sm">
                                                    <a  class="btn btn-warning btn-xs float-right text-decoration-none disabled">Edit Group</a>
                                                </div>
                                            <?php
                                        }
                                    }
                                    
                                ?>
                                

                                <h5><?php echo $Urutan.' - '.strtoupper($NmGroup); ?></h5>


                                <p>
                                    <?php
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                                tr_spk_upah_dt.NmPekerjaan,
                                                                                ms_item_satuan.NmMsItemSat,
                                                                                tr_spk_upah_dt.Volume,
                                                                                tr_spk_upah_dt.HargaSatuan,
                                                                                tr_spk_upah_dt.Subtotal,
                                                                                tr_spk_upah_dt.UraianPekerjaan,
                                                                                ms_coa_project_dt.NmMsCoaProjectDt,
                                                                                tr_spk_upah_dt.KdMsCoaProjectDt,
                                                                                tr_spk_upah_hd.StatusSpkUpahHd,
                                                                                tr_spk_upah_dt.IdSpkUpahDt,
                                                                                tr_spk_upah_dt.UrutanDalamGroup,
                                                                                tr_spk_upah_dt.IdMsItemSat
                                                                            FROM
                                                                                tr_spk_upah_dt,
                                                                                ms_item_satuan,
                                                                                ms_coa_project_dt,
                                                                                tr_spk_upah_hd
                                                                            WHERE
                                                                                tr_spk_upah_dt.IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                                tr_spk_upah_dt.KdPekerjaan = '".$KdPekerjaan."' AND
                                                                                tr_spk_upah_dt.IdMsItemSat  = ms_item_satuan.IdMsItemSat AND
                                                                                tr_spk_upah_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                                tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                                                tr_spk_upah_dt.StatusSpkUpahDt = 'a'
                                                                            ORDER BY
                                                                            tr_spk_upah_dt.UrutanDalamGroup
                                                                            ");

                                        $ada_q2 = mysqli_num_rows($q2);

                                        $q3 = mysqli_query($koneksi,"SELECT
                                                                            MAX(tr_spk_upah_dt.UrutanDalamGroup) as MaxUrutan
                                                                        FROM
                                                                            tr_spk_upah_dt
                                                                        WHERE
                                                                            tr_spk_upah_dt.IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                            tr_spk_upah_dt.KdPekerjaan = '".$KdPekerjaan."'
                                                                        ");
                                        $data_q3 = mysqli_fetch_assoc($q3);
                                            $MaxUrutan = $data_q3['MaxUrutan'];
                                            if ($MaxUrutan == "") {
                                                $NewUrutan = 1;
                                            } else {
                                                $NewUrutan = $MaxUrutan + 1;
                                            }

                                            

                                        if($ada_q2 == 0){
                                            echo '<quote class="text-danger">No Detail Recorded</quote>';
                                        }
                                        else {
                                            ?>

                                                <table class="table table-sm table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 5%;">No</th>
                                                            <th class="col-4">Nama Pekerjaan</th>
                                                            <th class="col-1">Budget</th>
                                                            <th class="text-right col-1">Volume</th>
                                                            <th class="text-right col-2">Unit Price</th>
                                                            <th class="text-right col-2">Subtotal</th>
                                                            <th style="width: 5%;" class="text-right"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            $noDetail = 1;
                                                            $RowTotal = 0;
                                                            while($data_q2 = mysqli_fetch_assoc($q2)){
                                                                $NmPekerjaan = $data_q2['NmPekerjaan'];
                                                                $NmMsItemSat = $data_q2['NmMsItemSat'];
                                                                $Volume = $data_q2['Volume'];
                                                                $HargaSatuan = $data_q2['HargaSatuan'];
                                                                $Subtotal = $data_q2['Subtotal'];
                                                                $UraianPekerjaan = $data_q2['UraianPekerjaan'];

                                                                $KdMsCoaProjectDt = $data_q2['KdMsCoaProjectDt'];
                                                                $NmMsCoaProjectDt = $data_q2['NmMsCoaProjectDt'];

                                                                $StatusSpkUpahHd = $data_q2['StatusSpkUpahHd'];
                                                                $IdSpkUpahDt = $data_q2['IdSpkUpahDt'];

                                                                $IdMsItemSat = $data_q2['IdMsItemSat'];

                                                                $UrutanRealDalamGroup  = $data_q2['UrutanDalamGroup'];
                                                                $RowTotal = $RowTotal + $Subtotal; 

                                                                
                                                                
                                                                ?>

                                                                    <tr>
                                                                        <td class="align-middle"><?php echo $UrutanRealDalamGroup; ?></td>
                                                                        <td class="align-middle">
                                                                            <?php echo $NmPekerjaan; ?><br>
                                                                            <quote class="text-muted"><?php echo $UraianPekerjaan; ?></quote>
                                                                        </td>
                                                                        <td class="align-middle"><?php echo $KdMsCoaProjectDt.' <br> '.$NmMsCoaProjectDt; ?></td>
                                                                        <td class="text-right align-middle"><?php echo number_format($Volume,2,',','.'); ?><br><quote class="text-muted"><?php echo $NmMsItemSat; ?></quote></td>
                                                                        <td class="text-right align-middle"><?php echo number_format($HargaSatuan,2,',','.'); ?></td>
                                                                        <td class="text-right align-middle"><?php echo number_format($Subtotal,2,',','.'); ?></td>
                                                                        <td class="text-right align-middle">
                                                                            <?php
                                                                                if($StatusSpkUpahHd == 'a' ){
                                                                                    if (in_array('74_y', $ValidasiInput)) {
                                                                                        ?>
                                                                                            <a data-toggle="modal" data-target="#Form_EditPekerjaan" onclick="EditPekerjaan(<?php echo $IdSpkUpahDt; ?>);" class="btn btn-warning btn-xs text-decoration-none col-9">Edit</a>
                                                                                            <br>
                                                                                            <a data-toggle="modal" data-target="#Form_DelPekerjaan" onclick="DelPekerjaan(<?php echo $IdSpkUpahDt; ?>);" class="btn btn-danger btn-xs text-decoration-none col-9">Del</a>
                                                                                        <?php
                                                                                    }
                                                                                    else {
                                                                                        ?>
                                                                                            <a  class="btn btn-warning btn-xs text-decoration-none col-9 disabled">Edit</a>
                                                                                            <br>
                                                                                            <a  class="btn btn-danger btn-xs text-decoration-none col-9 disabled" >Del</a>
                                                                                        <?php
                                                                                    }
                                                                                }
                                                                            ?>
                                                                        </td>
                                                                    </tr>

                                                                    <input type="text" id="IdSpkUpahDtDetail_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $IdSpkUpahDt; ?>" readonly hidden>
                                                                    <input type="text" id="KdPekerjaanDetail_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $KdPekerjaan; ?>" readonly hidden> 
                                                                    <input type="text" id="NmGroupDetail_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $NmGroup; ?>" readonly hidden> 
                                                                    <input type="text" id="NmPekerjaanDetail_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $NmPekerjaan; ?>" readonly hidden> 
                                                                    <input type="text" id="NmMsItemSat_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $NmMsItemSat; ?>" readonly hidden>
                                                                    <input type="text" id="Volume_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $Volume; ?>" readonly hidden>
                                                                    <input type="text" id="HargaSatuan_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $HargaSatuan; ?>" readonly hidden>
                                                                    <input type="text" id="Subtotal_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $Subtotal; ?>" readonly hidden>
                                                                    <input type="number" id="UrutanRealDalamGroup_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $UrutanRealDalamGroup; ?>" readonly hidden>
                                                                    <input type="text" id="UraianPekerjaan_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $UraianPekerjaan; ?>" readonly hidden>
                                                                    <input type="text" id="IdMsItemSat_view-<?php echo $IdSpkUpahDt; ?>" value="<?php echo $IdMsItemSat; ?>" readonly hidden>

                                                                <?php
                                                                $noDetail++;
                                                            }   
                                                        ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th colspan="5">Group Total</th>
                                                            <th class="text-right"><?php echo number_format($RowTotal,2,',','.'); ?></th>
                                                            <th></th>
                                                        </tr>
                                                    </tfoot>


                                                </table>

                                            <?php
                                            $GrandTotalSpk = $GrandTotalSpk+$RowTotal;
                                        }
                                    ?>
                                
                                </p>

        
                            </div>

                            <input type="text" id="KdPekerjaan_view-<?php echo $KdPekerjaan; ?>" value="<?php echo $KdPekerjaan; ?>" readonly hidden>
                            <input type="text" id="KdPekerjaan2_view-<?php echo $KdPekerjaan; ?>" value="<?php echo $Urutan.' - '.strtoupper($NmGroup); ?>" readonly hidden>          
                            <input type="text" id="UrutanDalamGroup_view-<?php echo $KdPekerjaan; ?>" value="<?php echo $NewUrutan; ?>" readonly hidden >   
                            
                            <input type="text" id="NmGroup_view-<?php echo $KdPekerjaan; ?>" value="<?php echo $NmGroup; ?>" readonly hidden> 
                            <input type="text" id="UrutanGroup_view-<?php echo $KdPekerjaan; ?>" value="<?php echo $Urutan; ?>" readonly hidden> 
                            
                        <?php                        
                    }
                ?>
                <input type="number" value="<?php echo number_format($GrandTotalSpk, 2, '.', ''); ?>" name="GrandTotalSpk" required readonly hidden>
            </div>           
        </div>

        <?php
            if($StatusSpkUpahHd != 'c'){
                ?>
                    <div class="row">
                        <div class="col-sm text-center text-lg text-bold">
                            <?php
                                if($GrandTotalSpk > 0){
                                    ?>
                                        GRAND TOTAL : <?php echo number_format($GrandTotalSpk,2,',','.'); ?>
                                    <?php
                                }
                            ?>  
                        </div>           
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-sm">
                            <quote class="text-warning"><i>Seluruh harga diatas adalah harga bruto, belum termasuk gross up dan pemotongan pajak.<br>Nilai gross DPP dan komponen pajak akan ditampilkan pada Final SPK</i></quote>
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
            $('#Table-DetailPekerjaan').DataTable({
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


<!-- AddPekerjaan DETAIL -->
    <script>
        function AddPekerjaan(KdPekerjaan) {
            $("#PesanError_AddPekerjaan, #Loading_AddPekerjaan, #BtnReset_AddPekerjaan, #DetailRap_div, #Detail_Validasi_div").hide();
            $("#ModalTitle_AddPekerjaan").html("Tambah Detail Pekerjaan");
            $('#Form_AddPekerjaan').modal({backdrop: 'static', keyboard: false})  

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefaultFormAddPekerjaan").val(IdProjectDefault).attr("readonly","readonly");

            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormAdd").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var StatusSpkUpahHd_view = $("#StatusSpkUpahHd_view").val();
            $("#StatusSpkUpahHd_FormAdd").val(StatusSpkUpahHd_view).attr("readonly","readonly");

            var KdPekerjaan_view = $("#KdPekerjaan_view-" + KdPekerjaan).val();
            $("#KdPekerjaan").val(KdPekerjaan_view).attr("readonly","readonly");

            var KdPekerjaan2_view = $("#KdPekerjaan2_view-" + KdPekerjaan).val();
            $("#KdPekerjaan2_FormAdd").val(KdPekerjaan2_view).attr("readonly","readonly");

            var UrutanDalamGroup_view = $("#UrutanDalamGroup_view-" + KdPekerjaan).val();
            $("#UrutanDalamGroup_FormAdd").val(UrutanDalamGroup_view);

            $('#UraianPekerjaan').summernote('reset');

        }
    </script>

    <script>
        $('#Tgl-Mulai').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });

        $('#Tgl-Selesai').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });

        $('#Tgl-Mulai-post').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true,
            readonly:true,
        });
        $('#Tgl-Selesai-post').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true,
            readonly:true,
        });

    </script>

<!-- delete pekerjaan -->
    <script>
        function DelPekerjaan(id) {
            $("#PesanError_DelPekerjaan, #Loading_DelPekerjaan, #BtnReset_DelPekerjaan").hide();
            $("#ModalTitle_DelPekerjaan").html("Delete Pekerjaan");
            $('#Form_DelPekerjaan').modal({backdrop: 'static', keyboard: false})  

            //default
            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefault_FormDel").val(IdProjectDefault).attr("readonly","readonly");

            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormDel").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var StatusSpkUpahHd_view = $("#StatusSpkUpahHd_view").val();
            $("#StatusSpkUpahHd_FormDel").val(StatusSpkUpahHd_view).attr("readonly","readonly");


            var IdSpkUpahDtDetail_view = $("#IdSpkUpahDtDetail_view-" + id).val();
            $("#IdSpkUpahDt_FormDel").val(IdSpkUpahDtDetail_view).attr("readonly","readonly");


            var KdPekerjaanDetail_view = $("#KdPekerjaanDetail_view-" + id).val();
            $("#KdPekerjaanDetail_FormDel").val(KdPekerjaanDetail_view).attr("readonly","readonly");

            var NmGroupDetail_view = $("#NmGroupDetail_view-" + id).val();
            $("#NmGroupDetail_FormDel").val(NmGroupDetail_view).attr("readonly","readonly");

            var NmPekerjaanDetail_view = $("#NmPekerjaanDetail_view-" + id).val();
            $("#NmPekerjaanDetail_FormDel").val(NmPekerjaanDetail_view).attr("readonly","readonly");

            var NmMsItemSat_view = $("#NmMsItemSat_view-" + id).val();
            $("#NmMsItemSat_FormDel").val(NmMsItemSat_view).attr("readonly","readonly");

            var Volume_view = $("#Volume_view-" + id).val();
            $("#Volume_FormDel").val(Volume_view).attr("readonly","readonly");

            var HargaSatuan_view = $("#HargaSatuan_view-" + id).val();
            $("#HargaSatuan_FormDel").val(HargaSatuan_view).attr("readonly","readonly");

            var Subtotal_view = $("#Subtotal_view-" + id).val();
            $("#Subtotal_FormDel").val(Subtotal_view).attr("readonly","readonly");




           



            

        }
    </script>

<!-- delete group -->
    <script>
        function DelGroup(id) {
            $("#PesanError_DelGroup, #Loading_DelGroup, #BtnReset_DelGroup").hide();
            $("#ModalTitle_DelGroup").html("Delete Group");
            $('#Form_DelGroup').modal({backdrop: 'static', keyboard: false})  

            //default
            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefault_FormDelGroup").val(IdProjectDefault).attr("readonly","readonly");

            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormDelGroup").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var StatusSpkUpahHd_view = $("#StatusSpkUpahHd_view").val();
            $("#StatusSpkUpahHd_FormDelGroup").val(StatusSpkUpahHd_view).attr("readonly","readonly");

            //content
            var KdPekerjaan2_view = $("#KdPekerjaan2_view-"+id).val();
            $("#KdPekerjaan2_FormDelGroup").val(KdPekerjaan2_view).attr("readonly","readonly");

            var KdPekerjaan_view = $("#KdPekerjaan_view-"+id).val();
            $("#KdPekerjaan_FormDelGroup").val(KdPekerjaan_view).attr("readonly","readonly");

            


        }
    </script>

<!-- edit group namre -->
    <script>
        function EditGroup(id) {
            $("#PesanError_EditGroup, #Loading_EditGroup, #BtnReset_EditGroup").hide();
            $("#ModalTitle_EditGroup").html("Edit Group");
            $('#Form_EditGroup').modal({backdrop: 'static', keyboard: false})  

            //default
            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefault_FormEditGroup").val(IdProjectDefault).attr("readonly","readonly");

            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormEditGroup").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var StatusSpkUpahHd_view = $("#StatusSpkUpahHd_view").val();
            $("#StatusSpkUpahHd_FormEditGroup").val(StatusSpkUpahHd_view).attr("readonly","readonly");

            //content
            var NmGroup_view = $("#NmGroup_view-"+id).val();
            $("#NmGroupDetail_FormEditGroup").val(NmGroup_view);

            var KdPekerjaan_view = $("#KdPekerjaan_view-"+id).val();
            $("#KdPekerjaan_FormEditGroup").val(KdPekerjaan_view).attr("readonly","readonly");

            var UrutanGroup_view = $("#UrutanGroup_view-"+id).val();
            $("#UrutanGroup_FormEditGroup").val(UrutanGroup_view);

            


        }
    </script>

<!-- EditPekerjaan DETAIL -->
    <script>
        function EditPekerjaan(id) {
            $("#PesanError_EditPekerjaan, #Loading_EditPekerjaan, #BtnReset_EditPekerjaan, #DetailRap_div, #Detail_Validasi_div").hide();
            $("#ModalTitle_EditPekerjaan").html("Edit Detail Pekerjaan");
            $('#Form_EditPekerjaan').modal({backdrop: 'static', keyboard: false})  

            var IdProjectDefault = $("#IdProjectDefault").val();
            $("#IdProjectDefaultFormEditPekerjaan").val(IdProjectDefault).attr("readonly","readonly");

            var IdSpkUpahHd_index_view = $("#IdSpkUpahHd_index_view").val();
            $("#IdSpkUpahHd_FormEdit").val(IdSpkUpahHd_index_view).attr("readonly","readonly");

            var StatusSpkUpahHd_view = $("#StatusSpkUpahHd_view").val();
            $("#StatusSpkUpahHd_FormEdit").val(StatusSpkUpahHd_view).attr("readonly","readonly");

            var KdPekerjaanDetail_view = $("#KdPekerjaanDetail_view-" + id).val();
            $("#KdPekerjaanDetail_FormEdit").val(KdPekerjaanDetail_view).attr("readonly","readonly");

            var NmGroupDetail_view = $("#NmGroupDetail_view-" + id).val();
            $("#NmGroupDetail_FormEdit").val(NmGroupDetail_view).attr("readonly","readonly");

            var IdSpkUpahDtDetail_view = $("#IdSpkUpahDtDetail_view-" + id).val();
            $("#IdSpkUpahDtDetail_FormEdit").val(IdSpkUpahDtDetail_view).attr("readonly","readonly");

            var UrutanRealDalamGroup_view = $("#UrutanRealDalamGroup_view-" + id).val();
            $("#UrutanRealDalamGroup_FormEdit").val(UrutanRealDalamGroup_view);

            var NmPekerjaanDetail_view = $("#NmPekerjaanDetail_view-" + id).val();
            $("#NmPekerjaanDetail_FormEdit").val(NmPekerjaanDetail_view);

            var UraianPekerjaan_view = $("#UraianPekerjaan_view-" + id).val();
            $("#UraianPekerjaan_FormEdit").summernote("code", UraianPekerjaan_view);

            var IdMsItemSat_view = $("#IdMsItemSat_view-" + id).val();
            $("#IdMsItemSat_FormEdit").val(IdMsItemSat_view).select2();

            var Volume_view = $("#Volume_view-" + id).val();
            $("#Volume_FormEdit").val(Volume_view);

            var HargaSatuan_view = $("#HargaSatuan_view-" + id).val();
            $("#HargaSatuan_FormEdit").val(HargaSatuan_view);

            var Subtotal_view = $("#Subtotal_view-" + id).val();
            $("#Subtotal_FormEdit").val(Subtotal_view);



        }
    </script>