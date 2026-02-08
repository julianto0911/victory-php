<div class="card card-outline card-primary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">TASK HISTORY</h3>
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
    <div class="card-body">
        <?php
        if (in_array('97_y', $ValidasiAccess)) {
        ?>
            <!-- ADD NEW TASK
            <div class="row">
                <div class="col-sm">
                    <?php
                    if (in_array('97_y', $ValidasiInput)) {
                        if ($StatusSubkonHd != 'z') {
                    ?>
                            <a data-toggle="modal" data-target="#Form_AddTask" onclick="AddTask();" class="btn btn-warning btn-xs disabled">Add Task</a>
                        <?php
                        } else {
                        ?>
                            <a class="btn btn-warning btn-xs disabled">Add Task</a>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
            <br>
                -->

            <div class="row">
                <div class="col-sm">
                    <?php
                    $q3 = mysqli_query($koneksi, "SELECT
                                                                    tr_task_hd.IdTaskHd as IdTaskBawahHd,
                                                                    tr_task_hd.IdDiv_Asal,
                                                                    tr_task_hd.IdDiv_Tujuan,
                                                                    tr_task_hd.KetTaskHd,
                                                                    tr_task_hd.StatusTaskHd,
                                                                    InputBy AS KirimTaskOleh,
                                                                    InputDate AS KirimTaskPada,
                                                                    DoneBy,
                                                                    DoneDate,
                                                                    ProsesBy,
                                                                    ProsesDate,
                                                                    ManualTask,
                                                                    NoTransaksi,
                                                                    keywords AS keywordsTaskDetail
                                                                FROM
                                                                    tr_task_hd
                                                                WHERE
                                                                    tr_task_hd.TypeTransaksi = 'PPO' AND
                                                                    tr_task_hd.IdProject = '" . $IdProject . "' AND
                                                                    InputDate >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
                                                                ORDER BY
                                                                    tr_task_hd.IdTaskHd desc
                                                            ");
                    $ada_q3 = mysqli_num_rows($q3);

                    if ($ada_q3 == 0) {
                        echo '<i class="fa-solid fa-circle-info"></i> No Tasks record for this transaction';
                    } else {
                    ?>
                        <table class="table table-sm table-hover">
                            <tbody>
                                <?php
                                $no = 1;

                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                    $IdTaskBawahHd = $data_q3['IdTaskBawahHd'];
                                    $IdDiv_Asal = $data_q3['IdDiv_Asal'];
                                    $IdDiv_Tujuan = $data_q3['IdDiv_Tujuan'];
                                    $KetTaskHd = $data_q3['KetTaskHd'];

                                    $ManualTask = $data_q3['ManualTask'];
                                    $NoTransaksi =  $data_q3['NoTransaksi'];


                                    $StatusTaskHd = $data_q3['StatusTaskHd'];
                                    if ($StatusTaskHd == 'a') {
                                        $StatusTaskHd_Kata = '<span class="badge badge-success"> OPEN </span>';
                                    } else if ($StatusTaskHd == 'b') {
                                        $StatusTaskHd_Kata = '<span class="badge badge-warning "> PROCESS </span>';
                                    } else if ($StatusTaskHd == 'c') {
                                        $StatusTaskHd_Kata = '<span class="badge badge-danger "> CLOSED </span>';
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

                                    $ProsesBy = $data_q3['ProsesBy'];
                                    $ProsesDate = $data_q3['ProsesDate'];

                                    $keywordsTaskDetail = $data_q3['keywordsTaskDetail'];


                                ?>
                                    <tr>
                                        <td><?php echo $IdTaskBawahHd; ?></td>
                                        <td>
                                            <?php echo $NmDiv_Asal; ?> &nbsp; <quote class="fa-solid fa-angles-right text-warning"></quote>
                                            <quote class="fa-solid fa-angles-right text-warning"></quote> &nbsp; <?php echo $NmDiv_Tujuan; ?> <br>
                                            <quote class="text-muted"><?php echo $NoTransaksi; ?></quote><br>
                                            <quote class="text-muted"><?php echo ucfirst(strtolower($KetTaskHd)); ?></quote><br>

                                            <br>
                                            <?php
                                            $q6 = mysqli_query($koneksi, "SELECT
                                                                                        KetTaskDt
                                                                                    FROM
                                                                                        tr_task_dt
                                                                                    WHERE
                                                                                        IdTaskHd = '" . $IdTaskBawahHd . "'
                                                                                    ");
                                            $ada_q6 = mysqli_num_rows($q6);

                                            if ($ada_q6) {
                                                while ($data_q6 = mysqli_fetch_assoc($q6)) {
                                                    $KetTaskDt = $data_q6['KetTaskDt'];

                                                    echo '<i class="fa-regular fa-envelope text-danger"></i>' . $KetTaskDt . '<br><br>';
                                                }
                                            }


                                            ?>

                                            <i class="fa-solid fa-location-dot text-success"></i> <?php echo $KirimTaskOleh . ' @ ' . $KirimTaskPada; ?><br>
                                            <?php
                                            if ($ProsesBy != '') {
                                            ?>
                                                <i class="fa-solid fa-location-dot text-warning"></i> <?php echo $ProsesBy . ' @ ' . $ProsesDate; ?>
                                            <?php
                                            }


                                            if ($StatusTaskHd == 'c') {
                                            ?>
                                                <i class="fa-solid fa-location-dot text-danger"></i> <?php echo $DoneBy . ' @ ' . $DoneDate; ?>
                                            <?php
                                            }
                                            ?>
                                            <br>
                                            <?php
                                            if (in_array('97_y', $ValidasiPost)) {
                                                if ($ManualTask == 'y' and $StatusTaskHd == 'a' and ($MyIdDivision == $IdDiv_Tujuan)) {
                                            ?>
                                                    <a data-toggle="modal" data-target="#Form_RejectTaskManual" onclick="RejectTaskManual(<?php echo $no; ?>);" class="btn btn-danger btn-xs small">Reject</a>
                                            <?php
                                                }
                                            }
                                            ?>

                                        </td>
                                        <td class="text-right">
                                            <?php echo $StatusTaskHd_Kata; ?>
                                            <br>
                                            <?php
                                            if (in_array('97_y', $ValidasiInput)) {
                                                if ($StatusTaskHd == 'a' and $MyIdDivision == $IdDiv_Asal) {
                                                    /*
                                                    ?>
                                                        <a data-toggle="modal" data-target="#Form_DelTask" onclick="DelTask(<?php echo $no; ?>);" class="text-danger">DEL</a>
                                                    <?php
                                                    */
                                                }
                                            }
                                            ?>
                                        </td>
                                    </tr>

                                    <input type="number" id="IdDiv_Asal_view-<?php echo $no; ?>" value="<?php echo $IdDiv_Asal; ?>" readonly hidden>
                                    <input type="number" id="IdDiv_Tujuan_view-<?php echo $no; ?>" value="<?php echo $IdDiv_Tujuan; ?>" readonly hidden>
                                    <input type="text" id="KetTaskHd_view-<?php echo $no; ?>" value="<?php echo $KetTaskHd; ?>" readonly hidden>
                                    <input type="number" id="IdTaskHapus_view-<?php echo $no; ?>" value="<?php echo $IdTaskBawahHd; ?>" readonly hidden>
                                    <input type="text" id="NoTransaksi_view-<?php echo $no; ?>" value="<?php echo $NoTransaksi; ?>" readonly hidden>

                                    <input type="text" id="keywordsTaskDetail_view-<?php echo $no; ?>" value="<?php echo $keywordsTaskDetail; ?>" readonly hidden>
                                    <input type="text" id="ManualTask_view-<?php echo $no; ?>" value="<?php echo $ManualTask; ?>" readonly hidden>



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
        } else {
            echo "You don't have access to view this menu !";
        }
        ?>
    </div>
</div>


<!-- add new task -->
<script>
    function AddTask() {
        $("#PesanError_AddTask, #BtnReset_AddTask, #Loading_AddTask, #DetailtaskidDiv").hide();
        $("#ModalTitle_AddTask").html("Add Task");
        $('#Form_AddTask').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormAddTask").val(IdProject_view).attr("readonly", "readonly");

        //content
        var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
        $("#IdDivPengirim_FormAddTask").val(IdDiv_Pengirim_view).attr("readonly", "readonly");


    }
</script>

<!-- del new task -->
<script>
    function DelTask(no) {
        $("#PesanError_DelTask, #BtnReset_DelTask, #Loading_DelTask").hide();
        $("#ModalTitle_DelTask").html("Delete Task");
        $('#Form_DelTask').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormDelTask").val(IdProject_view).attr("readonly", "readonly");

        var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
        $("#IdDivPengirim_FormDelTask").val(IdDiv_Pengirim_view).attr("readonly", "readonly");



        var IdDiv_Tujuan_view = $("#IdDiv_Tujuan_view-" + no).val();
        $("#IdDiv_Tujuan_FormDelTask").val(IdDiv_Tujuan_view).attr("readonly", "readonly");

        var IdDiv_Asal_view = $("#IdDiv_Asal_view-" + no).val();
        $("#IdDiv_Asal_FormDelTask").val(IdDiv_Asal_view).attr("readonly", "readonly");

        var KetTaskHd_view = $("#KetTaskHd_view-" + no).val();
        $("#KetTaskHd_FormDelTask").val(KetTaskHd_view).attr("readonly", "readonly");

        var IdTaskHapus_view = $("#IdTaskHapus_view-" + no).val();
        $("#IdTaskHapus_FormDelTask").val(IdTaskHapus_view).attr("readonly", "readonly");

    }
</script>

<!-- reject task manual -->
<script>
    function RejectTaskManual(no) {
        $("#PesanError_RejectTaskManual, #BtnReset_RejectTaskManual, #Loading_RejectTaskManual").hide();
        $("#ModalTitle_RejectTaskManual").html("Reject Task");
        $('#Form_RejectTaskManual').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormRejectTask").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHd_FormRejectTask").val(IdTaskHdInduk_view).attr("readonly", "readonly");


        //content
        var IdTaskHapus_view = $("#IdTaskHapus_view-" + no).val();
        $("#IdTaskHapus_FormRejectTask").val(IdTaskHapus_view).attr("readonly", "readonly");

        var KetTaskHd_view = $("#KetTaskHd_view-" + no).val();
        $("#KetTaskHd_FormRejectTask").val(KetTaskHd_view).attr("readonly", "readonly");

        var NoTransaksi_view = $("#NoTransaksi_view-" + no).val();
        $("#IdSpkSubkonHd_FormRejectTask").val(NoTransaksi_view).attr("readonly", "readonly");

        var keywordsTaskDetail_view = $("#keywordsTaskDetail_view-" + no).val();
        $("#keywordsTaskDetail_FormRejectTask").val(keywordsTaskDetail_view).attr("readonly", "readonly");

        var ManualTask_view = $("#ManualTask_view-" + no).val();
        $("#ManualTask_FormRejectTask").val(ManualTask_view).attr("readonly", "readonly");


    }
</script>