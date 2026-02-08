<div class="row form-group">
    <div class="col-sm-1">
        <?php
        
            if (in_array('148_y', $ValidasiInput)) {
                 if($ada_q2000){
                    echo '<a data-toggle="modal" data-target="#Form_AddNewAssign" onclick="AddNewAssign();" class="btn btn-outline-info btn-xs col-sm">New</a>';
                 }
                 else {
                     echo '<quote class="text-warning">Please configure the local setting before adding a new transaction</quote><br><br>';
                 }
            }
        ?>
    </div>
    <div class="col-sm text-right text-warning">
        All schedules not configured here will use the default schedule. 所有未在此设置的排班将使用默认排班。
    </div>
</div>

<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th>Draft ID</th>
                    <th>Transaction No</th>
                    <th>Start Date</th>
                    <th>TimeSlot</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Employee</th>
                    <th>Note</th>
                    <th>Status</th>
                    <th class="text-right"></th>
                </tr>
            </thead>

            <tbody>
                <?php
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_shiftassign_hd.IdShiftAssign,
                                                    tr_shiftassign_hd.IdShiftAssignHd,
                                                    tr_shiftassign_hd.StartDate,
                                                    tr_timeslot.NmSlot,
                                                    tr_timeslot.StartSlot,
                                                    tr_timeslot.EndSlot,
                                                    tr_shiftassign_hd.KetShiftAssign,
                                                    tr_shiftassign_hd.StatusShiftAssign
                                                FROM
                                                    tr_shiftassign_hd
                                                    JOIN tr_timeslot ON tr_shiftassign_hd.IdSlot  = tr_timeslot.IdSlot 
                                                WHERE
                                                    tr_shiftassign_hd.IdProject = '$IdProjectDefault'
                                            ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdShiftAssign = $data_q1['IdShiftAssign'];
                    $IdShiftAssignHd = $data_q1['IdShiftAssignHd'];
                    $StartDate = $data_q1['StartDate'];
                    $NmSlot = $data_q1['NmSlot'];

                    $StartSlot = $data_q1['StartSlot'];
                    $EndSlot = $data_q1['EndSlot'];

                    $KetShiftAssign  = $data_q1['KetShiftAssign'];
                    $StatusShiftAssign  = $data_q1['StatusShiftAssign'];
                    if ($StatusShiftAssign == 'a') {
                        $StatusKata = '<i class="fa-solid fa-lock-open text-info"></i> Open';
                    } else if ($StatusShiftAssign == 'b') {
                        $StatusKata = '<i class="fa-solid fa-lock text-success"></i>  Waiting for Approval';
                    } else if ($StatusShiftAssign == 'c') {
                        $StatusKata = '<i class="fa-solid fa-lock text-warning"></i>   Running';
                    } else if ($StatusShiftAssign == 'd') {
                        $StatusKata = '<i class="fa-solid fa-lock text-danger"></i>    Completed';
                    } else if ($StatusShiftAssign == 'v') {
                        $StatusKata = '<i class="fa-solid fa-ban text-danger"></i>     Void';
                    }

                    $q2 = mysqli_query($koneksi, "SELECT
                                                        IdDt
                                                    FROM
                                                        tr_shiftassign_dt
                                                    WHERE
                                                        IdShiftAssign = '$IdShiftAssign'
                                                ");
                    $JumlahPerson = mysqli_num_rows($q2);

                    echo "
                        <tr>
                            <td>$IdShiftAssign</td>
                            <td>$IdShiftAssignHd</td>
                            <td>" . datetoindo($StartDate) . "</td>
                            <td>$NmSlot</td>
                            <td>$StartSlot</td>
                            <td>$EndSlot</td>
                            <td>$JumlahPerson</td>
                            <td>$KetShiftAssign</td>
                            <td>$StatusKata</td>
                            <td class='text-right'>
                                <a href='media?page=a430&" . ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow . '&detail_3=' . $IdShiftAssign) . "' class='btn btn-info btn-xs'> DETAIL </a>
                            </td>
                        </tr>
                    ";
                }
                ?>

            </tbody>

        </table>

    </div>
</div>



<!-- AddNewAssign -->
<script>
    function AddNewAssign() {
        $("#PesanError_AddNewAssign, #Loading_AddNewAssign, #BtnReset_AddNewAssign").hide();
        $("#ModalTitle_AddNewAssign").html("Add New Shift Assignment");
        $('#Form_AddNewAssign').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            // Fix aria-hidden warning
            $(this).removeAttr('aria-hidden');
        });

        //default
        var IdProjectTransaksiDefault_view = $("#IdProjectTransaksiDefault_view").val();
        $("#IdProject_FormAddNewAssign").val(IdProjectTransaksiDefault_view).attr("readonly", "readonly");

        var NmProjectTransaksiDefault_view = $("#NmProjectTransaksiDefault_view").val();
        $("#NmProject_FormAddNewAssign").val(NmProjectTransaksiDefault_view).attr("readonly", "readonly");

    }
</script>