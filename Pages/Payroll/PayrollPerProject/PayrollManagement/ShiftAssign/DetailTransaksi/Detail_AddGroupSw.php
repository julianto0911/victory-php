<div id="DetGrSwId">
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
    $IdProjectAccess = $_SESSION['IdProjectAccess'];

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/DatePendek.php');
    include('../../../../../../Function/DateTigaDigit.php');
    include('../../../../../../Function/Enkripsi/function.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdCriteria = mysqli_real_escape_string($koneksi, trim($_POST['d_IdCriteria']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['d_IdProject']));



    if ($IdCriteria && $IdProject) {

        echo '<select class="form-control select2" id="IdDivJob_FormAddGroupSw">';
        echo '   <option value="" hidden disabled selected>Filter Detail Criteria</option>';

        if ($IdCriteria == 'Divisi') {
            $q40 = mysqli_query($koneksi, "SELECT
                                                    ms_jobdesk_divisi.IdJobdeskDiv AS IdDiv,
                                                    ms_jobdesk_divisi.NmJobdeskDiv AS NmDiv
                                                FROM
                                                    ms_jobdesk_divisi
                                                WHERE
                                                    ms_jobdesk_divisi.StatusJobdeskDiv = 'y'
                                            ");
            while ($data_q40 = mysqli_fetch_assoc($q40)) {
                $IdDiv = $data_q40['IdDiv'];
                $NmDiv = $data_q40['NmDiv'];

                echo "<option value='$IdDiv'>$NmDiv</option>";
            }
        }


        //
        else if ($IdCriteria == 'Duty') {
            $q40 = mysqli_query($koneksi, "SELECT
                                                    ms_duty.IdDuty AS IdDuty,
                                                    ms_duty.NmDuty AS NmDuty
                                                FROM
                                                    ms_duty
                                                WHERE
                                                    ms_duty.StatusDuty = 'y'
                                            ");
            while ($data_q40 = mysqli_fetch_assoc($q40)) {
                $IdDuty = $data_q40['IdDuty'];
                $NmDuty = $data_q40['NmDuty'];

                echo "<option value='$IdDuty'>$NmDuty</option>";
            }
        }

        echo '</select>';
    }
    ?>
</div>

<span id='DetailGroup2'></span>
<img src='<?php echo IMAGES_BASE_PATH; ?>/loader.gif' height='30px' width='60px' id='loaderIcon-DetailGroup2' style='display:none' />

<!-- select2 -->
<script>
    $('#IdDivJob_FormAddGroupSw').select2({
        dropdownParent: $('#Form_AddGroupSw')
    });
</script>

<!-- IdDivJob_FormAddGroupSw -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdDivJob_FormAddGroupSw').change(function() {

            var IdDivJobMix = $('#IdDivJob_FormAddGroupSw').val();
            var IdProject = $('#IdProject_FormAddGroupSw').val();
            var IdCriteria = $('#IdCriteria_FormAddGroupSw').val();


            $("#loaderIcon-DetailGroup2").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/PayrollManagement/ShiftAssign/DetailTransaksi/Detail_AddGroupSwDetail.php',
                data: 'd_IdDivJobMix=' + IdDivJobMix + '&d_IdProject=' + IdProject + '&d_IdCriteria=' + IdCriteria,
                success: function(data) {

                    $("#DetailGroup2").html(data);
                    $("#loaderIcon-DetailGroup2").hide();
                }
            });
        });
    });
</script>