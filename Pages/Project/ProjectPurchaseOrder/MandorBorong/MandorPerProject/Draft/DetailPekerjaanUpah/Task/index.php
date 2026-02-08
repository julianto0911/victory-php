<div class="card card-primary collapsed-card card-outline">
    <div class="card-header">
        <h3 class="card-title text-sm">Task List</h3>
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
                                                        DoneDate
                                                    FROM
                                                        tr_task_hd
                                                    WHERE
                                                        tr_task_hd.NoTransaksi = '" . $IdSpkUpahHd . "'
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



                            ?>
                                <tr>
                                    <td><?php echo $IdTaskBawahHd; ?></td>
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
                                                                            IdTaskHd = '".$IdTaskBawahHd."'
                                                                        ");
                                            $ada_q6 = mysqli_num_rows($q6);

                                            if($ada_q6){
                                                $data_q6 = mysqli_fetch_assoc($q6);
                                                $KetTaskDt = $data_q6['KetTaskDt'];

                                                echo '<i class="fa-regular fa-envelope text-danger"></i>'.$KetTaskDt.'<br><br>';                                               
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
                                    </td>
                                </tr>

                                <input type="number" id="IdDiv_Asal_view-<?php echo $no; ?>" value="<?php echo $IdDiv_Asal; ?>" hidden>
                                <input type="number" id="IdDiv_Tujuan_view-<?php echo $no; ?>" value="<?php echo $IdDiv_Tujuan; ?>" hidden>
                                <input type="text" id="KetTaskHd_view-<?php echo $no; ?>" value="<?php echo $KetTaskHd; ?>" hidden>
                                <!--<input type="text" id="IdTaskHd_view-<?php echo $no; ?>" value="<?php echo $IdTaskBawahHd; ?>" -->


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
    </div>
</div>