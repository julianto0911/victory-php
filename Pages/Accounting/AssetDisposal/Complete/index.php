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

$IdProjectAccess = $_SESSION['IdProjectAccess'];
$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateTigaDigit.php');

date_default_timezone_set('Asia/Jakarta');

?>
<div class="row">
    <div class="col">
        <table class="table table-sm table-hover" style="width: 100%;" id="IdOustandingTableComplete">
            <thead>
                <tr>
                    <th>Req ID</th>
                    <th>Transaction No</th>
                    <th>Asset Code</th>
                    <th>Asset Name</th>
                    <th>Request Desc</th>
                    <th>Request By</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q1 = mysqli_query($koneksi, "SELECT
                                                        tr_asset_disposal_hd.IdDisposalHd,
                                                        tr_asset_disposal_hd.IdAssetProject,
                                                        tr_asset_disposal_hd.KetReqHd,
                                                        tr_asset_disposal_hd.StatusDisposalHd,
                                                        tr_asset_disposal_hd.PostBy AS ReqApproveBy,
                                                        tr_asset_disposal_hd.PostDate AS ReqApproveDate,
                                                        tr_asset_project_hd.NmAsset AS NmAsset,
                                                        tr_asset_disposal_hd.TransaksiNo
                                                    FROM
                                                        tr_asset_disposal_hd
                                                        JOIN tr_asset_project_hd ON tr_asset_disposal_hd.IdAssetProject  = tr_asset_project_hd.IdAssetProject 
                                                    WHERE
                                                        tr_asset_disposal_hd.StatusDisposalHd in ('f','v','r')
                                                ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdDisposalHd = $data_q1['IdDisposalHd'];
                    $IdAssetProject = $data_q1['IdAssetProject'];
                    $KetReqHd = $data_q1['KetReqHd'];
                    $ReqApproveBy = $data_q1['ReqApproveBy'];
                    $ReqApproveDate = $data_q1['ReqApproveDate'];
                    $NmAsset  = $data_q1['NmAsset'];

                    $StatusDisposalHd = $data_q1['StatusDisposalHd'];
                    if ($StatusDisposalHd == 'b') {
                        $StatusKata = "<i class='fa-solid fa-lock-open text-info'></i> New";
                    } else  if ($StatusDisposalHd == 'c') {
                        $StatusKata = " <i class='fa-solid fa-lock-open text-success'></i>  Open";
                    } else  if ($StatusDisposalHd == 'd') {
                        $StatusKata = "  <i class='fa-solid fa-lock text-warning'></i>   Waiting for Posting";
                    } else  if ($StatusDisposalHd == 'e') {
                        $StatusKata = "  <i class='fa-solid fa-lock text-danger'></i>    Posted";
                    } else  if ($StatusDisposalHd == 'v') {
                        $StatusKata = "  <i class='fa-solid fa-lock text-danger'></i>     Voided";
                    } else  if ($StatusDisposalHd == 'r') {
                        $StatusKata = "  <i class='fa-solid fa-lock text-danger'></i>      Rejected";
                    } else  if ($StatusDisposalHd == 'f') {
                        $StatusKata = "  <i class='fa-solid fa-lock text-danger'></i>       Completed";
                    }

                    $TransaksiNo = $data_q1['TransaksiNo'] ?? "<i class='text-danger'>Pending ...</i>";

                    echo "
                            <tr>
                                <td>$IdDisposalHd</td>
                                <td>$TransaksiNo</td>
                                <td>$IdAssetProject</td>
                                <td>" . ucwords(strtolower($NmAsset)) . "</td>
                                <td class='col-4'>$KetReqHd</td>
                                <td>$ReqApproveBy @ $ReqApproveDate</td>
                                <td>$StatusKata</td>
                                <td>
                                    <a href='media?page=k211&" . ('detail_1=' . $IdDisposalHd . '&detail_2=3') . "' class='btn btn-info btn-xs' target = 'WinViewDisposal'>Detail</a>
                                </td>
                            </tr>
                        ";
                }
                ?>
            </tbody>
        </table>

        <!-- table properties-->
        <script>
            $(function() {
                $('#IdOustandingTableComplete').DataTable({
                    "paging": false,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [6, "asc"]
                });
            });
        </script>

    </div>
</div>