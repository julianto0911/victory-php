<?php
if (!in_array('147_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    
    if (in_array('147_y', $ValidasiInput)) {
        if($ada_q2000){
            echo '
                <div class="row">
                    <div class="col-sm-1">
                        <a data-toggle="modal" data-target="#Form_AddSlot" onclick="AddSlot();" class="btn btn-outline-info btn-xs col-sm">New</a>
                    </div>
                </div>
                <br>
            ';
        }
        else {
            echo '<quote class="text-warning">Please configure the local setting before adding a new transaction</quote><br><br>';
        }
    }
?>
    <div class="row">
        <div class="col-sm">
            <table class="table table-sm table-hover" style="width: 100%;" id="TableIdSlot">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Clock In</th>
                        <th>Break Out</th>
                        <th>Break In</th>
                        <th>Clock Out</th>
                        <th>Description</th>
                        <th class="text-center">As Default</th>
                        <th class="text-center">Status</th>
                        <th class="col-sm-1 text-right"></th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $NoUrut = 1;
                    $q200 = mysqli_query($koneksi, "SELECT
                                                    IdSlot,
                                                    NmSlot,
                                                    StartSlot,
                                                    EndSlot,
                                                    KetSlot,
                                                    StatusSlot,
                                                    AsDefault,
                                                    RestIn,
                                                    RestOut
                                                FROM
                                                    tr_timeslot
                                                WHERE
                                                    IdProject = '$IdProjectDefault' AND
                                                    Tipe = '2'
                                            ");
                    while ($data_q200 = mysqli_fetch_assoc($q200)) {
                        $IdSlot = $data_q200['IdSlot'];
                        $NmSlot = $data_q200['NmSlot'];
                        $StartSlot = $data_q200['StartSlot'];
                        $EndSlot = $data_q200['EndSlot'];
                        $KetSlot = $data_q200['KetSlot'];

                        $StatusSlot = $data_q200['StatusSlot'];
                        if ($StatusSlot == 'Y') {
                            $StatusSlotKata = '<quote class="text-success">Active</quote>';
                        } else if ($StatusSlot == 'N') {
                            $StatusSlotKata = '<quote class="text-danger">Passive</quote>';
                        }

                        $AsDefault  = $data_q200['AsDefault'];
                        if ($AsDefault == 'Y') {
                            $AsDefaultKata = '<i class="fa-solid fa-square-check text-success"></i>';
                        } else {
                            $AsDefaultKata = '';
                        }
                        
                        $RestIn = $data_q200['RestIn'];
                        $RestOut = $data_q200['RestOut'];


                        echo "
                            <tr>
                                <td>$IdSlot</td>
                                <td>$NmSlot</td>
                                <td>$StartSlot</td>
                                 <td>$RestIn</td>
                                  <td>$RestOut</td>
                                <td>$EndSlot</td>
                                <td>$KetSlot</td>
                                <td class='text-center'>$AsDefaultKata</td>
                                <td class='text-center'>$StatusSlotKata</td>
                                <td class='text-right'>
                                    ";

                        if (in_array('147_y', $ValidasiInput)) {
                            echo "
                                    <a data-toggle='modal' data-target='#Form_EditSlot' onclick='EditSlot($NoUrut)' class='btn btn-warning btn-xs'>EDIT</a>
                                    <a data-toggle='modal' data-target='#Form_DelSlot' onclick='DelSlot($NoUrut)' class='btn btn-danger btn-xs'>DEL</a>
                                ";
                        }

                        echo " </td>
                            </tr>    
                            
                            <input type='text' value='$StatusSlot' id='StatusSlot_view-$NoUrut' hidden readonly>
                            <input type='text' value='$NmSlot' id='NmSlot_view-$NoUrut' hidden readonly>
                            <input type='text' value='$StartSlot' id='StartSlot_view-$NoUrut' hidden readonly>
                            <input type='text' value='$EndSlot' id='EndSlot_view-$NoUrut' hidden readonly>
                            <input type='text' value='$KetSlot' id='KetSlot_view-$NoUrut' hidden readonly>
                            <input type='text' value='$IdSlot' id='IdSlot_view-$NoUrut' hidden readonly>
                            <input type='text' value='$AsDefault' id='AsDefault_view-$NoUrut' hidden readonly>
                            
                            <input type='text' value='$RestIn' id='RestIn_view-$NoUrut' hidden readonly>
                            <input type='text' value='$RestOut' id='RestOut_view-$NoUrut' hidden readonly>

                            ";
                        $NoUrut++;
                    }
                    ?>
                </tbody>

            </table>

        </div>
    </div>

    <!-- add overtime request -->
    <script>
        function AddSlot() {
            $("#PesanError_AddSlot, #Loading_AddSlot, #BtnReset_AddSlot").hide();
            $("#ModalTitle_AddSlot").html("Add New Schedule");
            $('#Form_AddSlot').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                // Fix aria-hidden warning
                $(this).removeAttr('aria-hidden');
            });

            //default
            var IdProjectTransaksiDefault_view = $("#IdProjectTransaksiDefault_view").val();
            $("#IdProject_FormAddSlot").val(IdProjectTransaksiDefault_view).attr("readonly", "readonly");

            var NmProjectTransaksiDefault_view = $("#NmProjectTransaksiDefault_view").val();
            $("#NmProject_FormAddSlot").val(NmProjectTransaksiDefault_view).attr("readonly", "readonly");

        }
    </script>

    <!-- edit overtime request -->
    <script>
        function EditSlot(Id) {
            $("#PesanError_EditSlot, #Loading_EditSlot, #BtnReset_EditSlot").hide();
            $("#ModalTitle_EditSlot").html("Edit Time Slot");
            $('#Form_EditSlot').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                // Fix aria-hidden warning
                $(this).removeAttr('aria-hidden');
            });

            //default
            var IdProjectTransaksiDefault_view = $("#IdProjectTransaksiDefault_view").val();
            $("#IdProject_FormEditSlot").val(IdProjectTransaksiDefault_view).attr("readonly", "readonly");

            var NmProjectTransaksiDefault_view = $("#NmProjectTransaksiDefault_view").val();
            $("#NmProject_FormEditSlot").val(NmProjectTransaksiDefault_view).attr("readonly", "readonly");

            //content
            var StatusSlot_view = $("#StatusSlot_view-" + Id).val();
            $("#StatusSlot_FormEditSlot").val(StatusSlot_view);

            var NmSlot_view = $("#NmSlot_view-" + Id).val();
            $("#NmSlot_FormEditSlot").val(NmSlot_view);

            var StartSlot_view = $("#StartSlot_view-" + Id).val();
            $("#StartSlot_FormEditSlot").val(StartSlot_view).attr("readonly", "readonly");

            var EndSlot_view = $("#EndSlot_view-" + Id).val();
            $("#EndSlot_FormEditSlot").val(EndSlot_view).attr("readonly", "readonly");

            var KetSlot_view = $("#KetSlot_view-" + Id).val();
            $("#KetSlot_FormEditSlot").val(KetSlot_view);

            var IdSlot_view = $("#IdSlot_view-" + Id).val();
            $("#IdSlot_FormEditSlot").val(IdSlot_view);

            var AsDefault_view = $("#AsDefault_view-" + Id).val();
            if (AsDefault_view == 'Y') {
                $("#AsDefault_FormEditSlot").attr("checked", true);
            } else {
                $("#AsDefault_FormEditSlot").attr("checked", false);
            }
            
            var RestIn_view = $("#RestIn_view-" + Id).val();
            $("#RestIn_FormEditSlot").val(RestIn_view).attr("readonly", "readonly");
            
            var RestOut_view = $("#RestOut_view-" + Id).val();
            $("#RestOut_FormEditSlot").val(RestOut_view).attr("readonly", "readonly");

        }
    </script>

    <!-- Delete overtime request -->
    <script>
        function DelSlot(Id) {
            $("#PesanError_DelSlot, #Loading_DelSlot, #BtnReset_DelSlot").hide();
            $("#ModalTitle_DelSlot").html("Delete Time Slot");
            $('#Form_DelSlot').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                // Fix aria-hidden warning
                $(this).removeAttr('aria-hidden');
            });

            //default
            var IdProjectTransaksiDefault_view = $("#IdProjectTransaksiDefault_view").val();
            $("#IdProject_FormDelSlot").val(IdProjectTransaksiDefault_view).attr("readonly", "readonly");

            var NmProjectTransaksiDefault_view = $("#NmProjectTransaksiDefault_view").val();
            $("#NmProject_FormDelSlot").val(NmProjectTransaksiDefault_view).attr("readonly", "readonly");

            //content
            var StatusSlot_view = $("#StatusSlot_view-" + Id).val();
            $("#StatusSlot_FormDelSlot").val(StatusSlot_view).attr("readonly", "readonly");

            var NmSlot_view = $("#NmSlot_view-" + Id).val();
            $("#NmSlot_FormDelSlot").val(NmSlot_view).attr("readonly", "readonly");

            var StartSlot_view = $("#StartSlot_view-" + Id).val();
            $("#StartSlot_FormDelSlot").val(StartSlot_view).attr("readonly", "readonly");

            var EndSlot_view = $("#EndSlot_view-" + Id).val();
            $("#EndSlot_FormDelSlot").val(EndSlot_view).attr("readonly", "readonly");

            var KetSlot_view = $("#KetSlot_view-" + Id).val();
            $("#KetSlot_FormDelSlot").val(KetSlot_view).attr("readonly", "readonly");

            var IdSlot_view = $("#IdSlot_view-" + Id).val();
            $("#IdSlot_FormDelSlot").val(IdSlot_view).attr("readonly", "readonly");
            
            var RestIn_view = $("#RestIn_view-" + Id).val();
            $("#RestIn_FormDelSlot").val(RestIn_view).attr("readonly", "readonly");
            
            var RestOut_view = $("#RestOut_view-" + Id).val();
            $("#RestOut_FormDelSlot").val(RestOut_view).attr("readonly", "readonly");

        }
    </script>

    <!-- table -->
    <script>
        $(function() {
            $('#TableIdSlot').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "order": [
                    [5, "desc"],
                    [1, "asc"]
                ],
                "language": {
                    "decimal": ",",
                    "thousands": "."
                },
            });
        });
    </script>
<?php
}
?>