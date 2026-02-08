<?php
    session_start();
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];


    include('../../../Connection/DbaConnection.php');
    include('../../../Library/inc.session.php');
    include('../../../Function/DateToIndo.php');
    include('../../../Function/TglMysql_Vuk.php');   
    include('../../../Function/DatePendek.php');   
    
    if(!in_array('6_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
    else {
            ?>
                                        <table id="example1" class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>PRELIMINARIES</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $noindex = 1;
                                                $q1 = mysqli_query($koneksi, "SELECT
                                                                                        tr_project_rap_dt.KdMsCoaProjectDt AS KdMsCoaProjectDt_1,
                                                                                        ms_coa_project_dt.NmMsCoaProjectDt AS NmMsCoaProjectDt_1
                                                                                    FROM
                                                                                        tr_project_rap_dt,
                                                                                        ms_coa_project_dt
                                                                                    WHERE
                                                                                        tr_project_rap_dt.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                                        tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                                        ms_coa_project_dt.KdMsCoaProjectHd = '1'
                                                                                    GROUP BY
                                                                                        tr_project_rap_dt.KdMsCoaProjectDt
                                                                                        
                                                                                ");

                                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                                    $KdMsCoaProjectDt_1 = $data_q1['KdMsCoaProjectDt_1'];
                                                    $NmMsCoaProjectDt_1 = $data_q1['NmMsCoaProjectDt_1'];

                                                    ?>
                                                        <tr>
                                                            <td>
                                                                <?php echo $KdMsCoaProjectDt_1 . ' - ' . strtoupper($NmMsCoaProjectDt_1); ?>


                                                                <?php
                                                                //mengambil detail 
                                                                $TotalDetail_q2 = 0;
                                                                $no = 1;
                                                                $q2 = mysqli_query($koneksi, "SELECT
                                                                                                                tr_project_rap_dt.NmRapDetail,
                                                                                                                ms_item_satuan.NmMsItemSat,
                                                                                                                tr_project_rap_dt.VolRapDetail,
                                                                                                                tr_project_rap_dt.HargaSatuanRapDetail,
                                                                                                                tr_project_rap_dt.SubtotalRapDetail,
                                                                                                                tr_project_rap_dt.IdTrRapDt,
                                                                                                                tr_project_rap_dt.IdMsItemSat,
                                                                                                                tr_project_rap_dt.KetRapDetail,
                                                                                                                tr_project_rap_dt.StatusRapDetail,
                                                                                                                tr_project_rap_dt.LastUpdateBy,
                                                                                                                tr_project_rap_dt.LastUpdateDate
                                                                                                            FROM
                                                                                                                tr_project_rap_dt,
                                                                                                                ms_item_satuan
                                                                                                            WHERE
                                                                                                                tr_project_rap_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                                                                                tr_project_rap_dt.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                                                                tr_project_rap_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_1 . "'

                                                                            
                                                                                                        ");
                                                                while ($data_q2 = mysqli_fetch_array($q2)) {
                                                                    $IdTrRapDt =  $data_q2['IdTrRapDt'];
                                                                    $NmRapDetail = $data_q2['NmRapDetail'];
                                                                    $NmMsItemSat = $data_q2['NmMsItemSat'];

                                                                    $IdMsItemSat  = $data_q2['IdMsItemSat'];

                                                                    $VolRapDetail = $data_q2['VolRapDetail'];
                                                                    $HargaSatuanRapDetail = $data_q2['HargaSatuanRapDetail'];
                                                                    $SubtotalRapDetail = $data_q2['SubtotalRapDetail'];

                                                                    $TotalDetail_q2 = $SubtotalRapDetail + $TotalDetail_q2;

                                                                    //menggabungkan urutan nomor
                                                                    $gabno = (($noindex.$no)+1000000); //1.000.000 untuk prelim 

                                                                    //untuk info 
                                                                    $KetRapDetail = $data_q2['KetRapDetail'];
                                                                    $StatusRapDetail = $data_q2['StatusRapDetail'];
                                                                    $LastUpdateBy = $data_q2['LastUpdateBy'];
                                                                    $LastUpdateDate = $data_q2['LastUpdateDate'];

                                                                    if($StatusRapDetail =='y'){
                                                                        $StatusRapDetailKata = 'Active';
                                                                    }
                                                                    else {
                                                                        $StatusRapDetailKata = 'Passive';
                                                                    }

                                                                    ?>

                                                                        <tr data-widget="expandable-table" aria-expanded="false">
                                                                            <td>
                                                                                <div class="row">
                                                                                    <div class="col-sm-10">

                                                                                        <div class="row">
                                                                                            <div class="col-sm-6">
                                                                                                <button type="button" class="btn btn-info p-0">
                                                                                                    <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                                                                                                </button>
                                                                                                &nbsp; &nbsp; <?php echo $NmRapDetail; ?>
                                                                                            </div>
                                                                                            <div class="col-sm">
                                                                                                <?php echo $NmMsItemSat; ?>
                                                                                            </div>
                                                                                            <div class="col-sm text-right">
                                                                                                <?php echo number_format($VolRapDetail, 0, ',', '.'); ?>
                                                                                            </div>
                                                                                            <div class="col-sm text-right">
                                                                                                <?php echo number_format($HargaSatuanRapDetail, 0, ',', '.'); ?>
                                                                                            </div>
                                                                                            <div class="col-sm text-right">
                                                                                                <?php echo number_format($SubtotalRapDetail, 0, ',', '.'); ?>
                                                                                            </div>
                                                                                        </div>

                                                                                    </div>


                                                                                    <div class="col-sm-2 text-right">
                                                                                        <a data-toggle="modal" data-target="#Form_InfoRapDet" onclick="InfoRapDet(<?php echo $gabno; ?>);" class="btn btn-info btn-xs"><i class="fa-solid fa-circle-info"></i></a>
                                                                                        <!-- <a data-toggle="modal" data-target="#Form_DeleteRapDet" onclick="DeleteRapDet(<?php echo $gabno; ?>);" class="btn btn-danger btn-xs"><i class="fa-solid fa-trash-can"></i></a>-->
                                                                                        <?php
                                                                                            if($StatusTrRapHd_Index == 'a'){
                                                                                                ?>
                                                                                                    <a data-toggle="modal" data-target="#Form_DeleteRapDet" onclick="DeleteRapDet(<?php echo $gabno; ?>);" class="btn btn-danger btn-xs"><i class="fa-solid fa-trash-can"></i></a>
                                                                                                <?php
                                                                                            }
                                                                                            else {
                                                                                                ?>
                                                                                                    <a class="btn btn-danger btn-xs disabled"><i class="fa-solid fa-trash-can"></i></a>
                                                                                                <?php
                                                                                            }
                                                                                        ?>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                        <input type='number' id='IdTrRapDtView-<?php echo $gabno; ?>' value="<?php echo $IdTrRapDt; ?>" readonly hidden>
                                                                        <input type='text' id='NmRapDetailView-<?php echo $gabno ?>' value="<?php echo $NmRapDetail; ?>" readonly hidden>
                                                                        <input type='text' id='KdMsCoaProjectDt_gabung_View-<?php echo $gabno; ?>' value="<?php echo $KdMsCoaProjectDt_1.' - '.$NmMsCoaProjectDt_1; ?>" readonly hidden>
                                                                        <input type='number' id='IdMsItemSatView-<?php echo $gabno; ?>' value="<?php echo $IdMsItemSat; ?>" readonly hidden>
                                                                        <input type='text' id='VolRapDetailView-<?php echo $gabno; ?>' value="<?php echo number_format($VolRapDetail, 0, ',', '.'); ?>" readonly hidden>
                                                                        <input type='text' id='HargaSatuanRapDetailView-<?php echo $gabno; ?>' value="<?php echo number_format($HargaSatuanRapDetail, 0, ',', '.'); ?>" readonly hidden>
                                                                        <input type='text' id='SubtotalRapDetailView-<?php echo $gabno; ?>' value="<?php echo number_format($SubtotalRapDetail, 0, ',', '.'); ?>" readonly hidden>
                                                                        <input type='number' id='KdMsCoaProjectDtView-<?php echo $gabno; ?>' value="<?php echo $KdMsCoaProjectDt_1; ?>" readonly hidden>

                                                                        <input type='text' id='KetRapDetailView-<?php echo $gabno; ?>' value="<?php echo $KetRapDetail; ?>" readonly hidden>
                                                                        <input type='text' id='StatusRapDetailKataView-<?php echo $gabno; ?>' value="<?php echo $StatusRapDetailKata; ?>" readonly hidden>
                                                                        <input type='text' id='LastUpdateByView-<?php echo $gabno; ?>' value="<?php echo $LastUpdateBy; ?>" readonly hidden>
                                                                        <input type='text' id='LastUpdateDateView-<?php echo $gabno; ?>' value="<?php echo $LastUpdateDate; ?>" readonly hidden>

                                                                    <?php
                                                                     $no++;
                                                                    }
                                                                ?>
                                                                
                                                                
                                                            </td>

                                                            <td class="bg-secondary text-right">
                                                                <div class="row">
                                                                    <div class="col-sm text-left text-bold">ROW TOTAL</div>
                                                                    <div class="col-sm text-right text-bold"><?php echo number_format($TotalDetail_q2, 0, ',', '.'); ?></div>
                                                                    <div class="col-sm-2"></div>
                                                                </div>
                                                            </td>
                                                        </tr>

                                                        
                                                    <?php
                                                    $noindex++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
            <?php
    }
?>

<script>
        $(function() {
            $('#example1').DataTable({
                "paging": false,
                "lengthChange": false,
                "searching": true,
                "ordering": false,
                "info": false,
                "autoWidth": false,
                "responsive": false,
            });
        });
    </script>





