<div class="row">
    <div class="col-sm">            
        <div class="card card-primary collapsed-card">
            <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                    <h3 class="card-title text-sm">Update Task</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-plus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times fa-xs"></i>                            
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <?php
                    if (in_array('84_y', $ValidasiAccess)) {
                        ?>

                            <div class="row">
                                <div class="col-sm">
                                    <?php
                                        if($StatusSpkUpahHd != 'z'){
                                            if (in_array('84_y', $ValidasiInput)){
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_AddTask" onclick="AddTask();" class="btn btn-warning btn-xs">Add Task</a>                                
                                                <?php
                                            }
                                            else {
                                                echo '<a class="btn btn-warning btn-xs disabled">Add Task</a>';
                                            }

                                        }
                                        else {
                                            echo '<a class="btn btn-warning btn-xs disabled">Add Task</a>';
                                        }
                                    ?>
                                </div>
                            </div>
                            
                            <br>

                            <div class="row">
                                <div class="col-sm">
                                    <?php
                                        $q3 = mysqli_query($koneksi, "SELECT
                                                                        tr_task_hd.IdTaskHd,
                                                                        tr_task_hd.IdDiv_Asal,
                                                                        tr_task_hd.IdDiv_Tujuan,
                                                                        tr_task_hd.KetTaskHd,
                                                                        tr_task_hd.StatusTaskHd,
                                                                        tr_task_hd.InputBy AS KirimTaskOleh,
                                                                        tr_task_hd.InputDate AS KirimTaskPada,
                                                                        tr_task_hd.DoneBy,
                                                                        tr_task_hd.DoneDate
                                                                    FROM
                                                                        tr_task_hd
                                                                    WHERE
                                                                        tr_task_hd.NoTransaksi = '" . $IdSpkUpahHd . "'
                                                                    ORDER BY
                                                                        tr_task_hd.IdTaskHd desc
                                                                    ");
                                        $ada_q3 = mysqli_num_rows($q3);

                                        if($ada_q3 == 0){
                                            echo '<i class="fa-solid fa-circle-info"></i> No Task For This SPK';
                                        }
                                        else {
                                            ?>
                                                <table class="table table-sm table-hover">
                                                    <tbody>
                                                        <?php
                                                            $no = 1;

                                                            while ($data_q3 = mysqli_fetch_array($q3)) {
                                                                $IdTaskHd = $data_q3['IdTaskHd'];
                                                                $IdDiv_Asal = $data_q3['IdDiv_Asal'];
                                                                $IdDiv_Tujuan = $data_q3['IdDiv_Tujuan'];
                                                                $KetTaskHd = $data_q3['KetTaskHd'];
                                                                $KetTaskHd = $data_q3['KetTaskHd'];

                                                                $StatusTaskHd = $data_q3['StatusTaskHd'];
                                                                if ($StatusTaskHd == 'a') {
                                                                    $StatusTaskHd_Kata = '<span class="badge badge-success text-xs"> OPEN </span>';
                                                                } else if ($StatusTaskHd == 'b') {
                                                                    $StatusTaskHd_Kata = '<span class="badge badge-warning  text-xs"> PROCESS </span>';
                                                                } else if ($StatusTaskHd == 'c') {
                                                                    $StatusTaskHd_Kata = '<span class="badge badge-danger  text-xs"> CLOSED </span>';
                                                                }

                                                                $q4 = mysqli_query($koneksi, "SELECT
                                                                                                    sys_division.NmDivision AS NmDiv_Asal
                                                                                                FROM
                                                                                                    sys_division
                                                                                                WHERE
                                                                                                    IdDivison = '" . $IdDiv_Asal . "'
                                                                                            ");

                                                                $data_q4 = mysqli_fetch_array($q4);
                                                                $NmDiv_Asal =  $data_q4['NmDiv_Asal'];


                                                                $q5 = mysqli_query($koneksi, "SELECT
                                                                                                    sys_division.NmDivision AS NmDiv_Tujuan
                                                                                                FROM
                                                                                                    sys_division
                                                                                                WHERE
                                                                                                    IdDivison = '" . $IdDiv_Tujuan . "'
                                                                                            ");
                                                                $data_q5 = mysqli_fetch_array($q5);
                                                                $NmDiv_Tujuan =  $data_q5['NmDiv_Tujuan'];

                                                                //task orang
                                                                $KirimTaskOleh = $data_q3['KirimTaskOleh'];
                                                                $KirimTaskPada = $data_q3['KirimTaskPada'];

                                                                $DoneBy = $data_q3['DoneBy'];
                                                                $DoneDate = $data_q3['DoneDate'];

                                                                    ?>
                                                                        <tr>
                                                                            <td><?php echo $IdTaskHd; ?></td>
                                                                            <td>
                                                                                <?php echo $NmDiv_Asal; ?> &nbsp; <quote class="fa-solid fa-angles-right text-warning"></quote><quote class="fa-solid fa-angles-right text-warning"></quote> &nbsp; <?php echo $NmDiv_Tujuan; ?> <br>
                                                                                <quote class="text-muted"><?php echo ucfirst(strtolower($KetTaskHd)); ?></quote><br>
                                                                                <br>
                                                                                <?php 
                                                                                    $q6 = mysqli_query($koneksi,"SELECT
                                                                                                                    KetTaskDt
                                                                                                                FROM
                                                                                                                    tr_task_dt
                                                                                                                WHERE
                                                                                                                    IdTaskHd = '".$IdTaskHd."'
                                                                                                                ");
                                                                                    $ada_q6 = mysqli_num_rows($q6);

                                                                                    if($ada_q6){
                                                                                        $data_q6 = mysqli_fetch_assoc($q6);
                                                                                        $KetTaskDt = $data_q6['KetTaskDt'];

                                                                                        echo '<i class="fa-regular fa-envelope text-danger"></i> '.$KetTaskDt.'<br><br>';                                               
                                                                                    }
                                                                                    
                                                                                ?>
                                                                                
                                                                                <i class="fa-solid fa-location-dot text-success"></i> <?php echo $KirimTaskOleh.' @ '.$KirimTaskPada; ?><br>
                                                                                <?php
                                                                                    if($StatusTaskHd == 'c'){
                                                                                        ?>
                                                                                            <i class="fa-solid fa-location-dot text-danger"></i> <?php echo $DoneBy.' @ '.$DoneDate; ?>
                                                                                        <?php
                                                                                    }
                                                                                ?>
                                                                            </td>
                                                                            <td class="text-right">
                                                                                <?php echo $StatusTaskHd_Kata; ?>    
                                                                                <br>
                                                                                <?php
                                                                                    if ($StatusTaskHd == 'a' and $IdDiv_Pengirim == $IdDiv_Asal) {
                                                                                        if (in_array('84_y', $ValidasiInput)){
                                                                                            ?>
                                                                                                <a data-toggle="modal" data-target="#Form_DelTask" onclick="DelTask(<?php echo $no; ?>);" class="text-danger">DEL</a>
                                                                                            <?php
                                                                                        }
                                                                                    } 
                                                                                    else {

                                                                                    }
                                                                                ?>                                   
                                                                            </td>
                                                                        </tr>

                                                                        <input type="number" id="IdDiv_Asal_view-<?php echo $no; ?>" value="<?php echo $IdDiv_Asal; ?>" hidden>
                                                                        <input type="number" id="IdDiv_Tujuan_view-<?php echo $no; ?>" value="<?php echo $IdDiv_Tujuan; ?>" hidden>
                                                                        <input type="text" id="KetTaskHd_view-<?php echo $no; ?>" value="<?php echo $KetTaskHd; ?>" hidden>
                                                                        <input type="text" id="IdTaskHd_view-<?php echo $no; ?>" value="<?php echo $IdTaskHd; ?>" hidden>

                                                                        
                                                                    
                                                                        
                                                                    <?php
                                                                $no++;
                                                            }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            <?php
                                        }
                                    ?>
                                </div>
                            </div>
                        <?php
                    }
                    else {
                        echo 'Sorry, You do not have access to view this menu';
                    }
                ?>

            </div>
           
        </div>
    </div>
</div>

<!-- add new task -->
    <script>
        function AddTask() {
            $("#PesanError_AddTask, #BtnReset_AddTask, #Loading_AddTask").hide();
            $("#ModalTitle_AddTask").html("Add Task");
            $('#Form_AddTask').modal({backdrop: 'static', keyboard: false})  

            var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
            $("#IdSpkUpahHd_FormAddTask").val(IdSpkUpahHd_view).attr("readonly","readonly");

            var IdProjectDefault_view = $("#IdProjectDefault_view").val();
            $("#IdProjectDefault_FormAddTask").val(IdProjectDefault_view).attr("readonly","readonly");

            var NmProject_view = $("#NmProject_view").val();
            $("#NmProjectDefault_FormAddTask").val(NmProject_view).attr("readonly","readonly");

            var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
            $("#IdDivPengirim_FormAddTask").val(IdDiv_Pengirim_view).attr("readonly","readonly");

            var AsalTransaksi_view = $("#AsalTransaksi_view").val();
            $("#AsalTransaksi_FormAddTask").val(AsalTransaksi_view).attr("readonly","readonly");

            var IdTaskHd_view = $("#IdTaskHd_view").val();
            $("#IdTaskHd_FormAddTask").val(IdTaskHd_view).attr("readonly","readonly");

            var TelegramNotif_view = $("#TelegramNotif_view").val();
            $("#TelegramNotif_FormAddTask").val(TelegramNotif_view).attr("readonly","readonly");


        }
    </script>

<!-- del new task -->
    <script>
        function DelTask(no) {
            $("#PesanError_DelTask, #BtnReset_DelTask, #Loading_DelTask").hide();
            $("#ModalTitle_DelTask").html("Delete Task");

            var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
            $("#IdSpkUpahHd_FormDelTask").val(IdSpkUpahHd_view).attr("readonly","readonly");

            var IdProjectDefault_view = $("#IdProjectDefault_view").val();
            $("#IdProjectDefault_FormDelTask").val(IdProjectDefault_view).attr("readonly","readonly");

            var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
            $("#IdDivPengirim_FormDelTask").val(IdDiv_Pengirim_view).attr("readonly","readonly");


            var IdDiv_Tujuan_view = $("#IdDiv_Tujuan_view-" + no).val();
            $("#IdDiv_Tujuan_FormDelTask").val(IdDiv_Tujuan_view).attr("readonly","readonly");

            var IdDiv_Asal_view = $("#IdDiv_Asal_view-" +  no).val();
            $("#IdDiv_Asal_FormDelTask").val(IdDiv_Asal_view).attr("readonly","readonly");

            var KetTaskHd_view = $("#KetTaskHd_view-" +  no).val();
            $("#KetTaskHd_FormDelTask").val(KetTaskHd_view).attr("readonly","readonly");

            var IdTaskHd_view = $("#IdTaskHd_view-" +  no).val();
            $("#IdTaskHd_FormDelTask").val(IdTaskHd_view).attr("readonly","readonly");

            var AsalTransaksi_view = $("#AsalTransaksi_view").val();
            $("#AsalTransaksi_FormDelTask").val(AsalTransaksi_view).attr("readonly","readonly");


        
        }
    </script>