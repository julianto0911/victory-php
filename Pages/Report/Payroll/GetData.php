<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


//mengambil session login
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

//print_r($ValidasiApprove);

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../Connection/DbaConnection.php');
include('../../../Library/inc.session.php');
include('../../../Function/DateToIndo.php');
include('../../../Function/TglMysql_Vuk.php');
include('../../../Function/Enkripsi/function.php');
include('../../../Function/DatePendek.php');

$FilterWords = (mysqli_real_escape_string($koneksi, trim($_POST['c_FilterWords'])));

if($FilterWords){
?>
<script>
    $("#loaderIcon-Broker").show();
</script>

<div id="ResultId">
    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-sm table-hover" style="width: 100%;" id="EmpListTableid">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Emp ID</th>
                            <th>Emp Name</th>
                            <th>Gender</th>
                            <th>NIK</th>
                            <th>Kartu Keluarga</th>
                            <th>Project</th>
                            <th class='text-center'>Finger Code</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $NoUrut = 1;
                        $q1 = mysqli_query($koneksi, "SELECT
                                                            payroll_ms_employee.IdEmployee,
                                                            payroll_ms_employee.NmEmployee,
                                                            payroll_ms_employee.IdNumber,
                                                            payroll_ms_employee.NoKartuKeluarga,
                                                            tr_project.NmProject,
                                                            payroll_ms_employee.IdProject,
                                                            payroll_ms_employee.Gender,
                                                            payroll_ms_employee.StatusEmployee
                                                        FROM
                                                            payroll_ms_employee
                                                            JOIN tr_project ON payroll_ms_employee.IdProject = tr_project.IdProject
                                                        WHERE
                                                            payroll_ms_employee.IdEmployee like '%$FilterWords%' 
                                                            OR
                                                            payroll_ms_employee.NmEmployee like '%$FilterWords%' 
                                                            OR
                                                            payroll_ms_employee.IdNumber like '%$FilterWords%' 
                                                            OR
                                                            payroll_ms_employee.NoKartuKeluarga like '%$FilterWords%' 
                                                            OR
                                                            tr_project.NmProject like '%$FilterWords%' 
                                                    ");
                                                    
                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdEmp = $data_q1['IdEmployee'];
                            $NmEmp = $data_q1['NmEmployee'];
                            $Nik = $data_q1['IdNumber'];
                            $Kk = $data_q1['NoKartuKeluarga'];
                            $IdProject = $data_q1['IdProject'];
                            $NmProject = $data_q1['NmProject'];
                            $Gender = $data_q1['Gender'];
                            $StatusEmployee = $data_q1['StatusEmployee'];
                            if ($StatusEmployee == 'A') {
                                $StatusEmployeeKata = '<quote class="text-success">ACTIVE</quote>';
                            } else  if ($StatusEmployee == 'P') {
                                $StatusEmployeeKata = '<quote class="text-warning">PASSIVE</quote>';
                            } else  if ($StatusEmployee == 'B') {
                                $StatusEmployeeKata = '<quote class="text-danger">BLACKLIST</quote>';
                            }
                            
                            
                            //mengambil fingercode
                            $q2 = mysqli_query($koneksi,"SELECT
                                                            FingerCode
                                                        from
                                                            payroll_ms_employee_job
                                                        WHERE
                                                            IdEmployee  = '$IdEmp'
                                                        ");
                            $data_q2 = mysqli_fetch_assoc($q2);
                            $FingerCode = $data_q2['FingerCode'];
                            

                            $a = ('detail_1=' . $IdEmp . '&detail_2=' . $IdProject . '&detail_3=' . $NmEmp . '&detail_4=1');
                            
                            //echo 'a = '.$a.'<br>';

                            echo "
                                    <tr>
                                        <td>$NoUrut</td>
                                        <td>$IdEmp</td>
                                        <td>$NmEmp</td>
                                        <td>$Gender</td>
                                        <td>$Nik</td>
                                        <td>$Kk</td>
                                        <td>$IdProject - $NmProject</td>
                                        <td class='text-center'>$FingerCode</td>
                                        <td>$StatusEmployeeKata</td>
                                        <td class='text-right'>
                                    ";    

                                    /*
                                    if (in_array('157_y', $ValidasiPost)) {
                                        
                                        ?>
                                            <a href='media?page=a104&$a' target='_new' class='btn btn-info btn-xs'>Detail</a> 
                                        <?php
                                    }
                                    */
                                    
                                    if (in_array('157_y', $ValidasiPost)) {
                                        echo "<a href='media?page=a104&$a' target='_new' class='btn btn-info btn-xs'>Detail</a>";
                                    }
                                                
                            echo " 
                                    </td>
                                </tr>
                            ";
                            $NoUrut++;
                        }
                        ?>
                    </tbody>
                </table>



                <!-- table properties complete -->
                <script>
                    $(function() {
                        $('#EmpListTableid').DataTable({
                            "paging": false,
                            "lengthChange": true,
                            "searching": true,
                            "ordering": true,
                            "info": false,
                            "autoWidth": true,
                            "responsive": true,
                            "order": [1, "asc"],
                            "language": {
                                "decimal": ",",
                                "thousands": "."
                            },
                            "buttons": ["copy", "csv", "excel", "pdf", "print"]
                        }).buttons().container().appendTo('#EmpListTableid_wrapper .col-md-6:eq(0)');

                        $("#loaderIcon-Broker").hide();
                    });
                </script>
            </div>

        </div>
    </div>
</div>
<?php
}
?>