<?php session_start(); ?>
<div id='FormAddDo200T_Det_1_id'>
    <?php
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

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdMacHd = trim($_POST['IdMacHd']);
    $IdProjectDefaultForm_1 = trim($_POST['IdProjectDefaultForm_1']);
    $IdOnsiteReq_1 = trim($_POST['IdOnsiteReq_1']);

    $IdPoReqDtCari = "(Onsite/";


    ?>

    <table class="table table-sm table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Item Code</th>
                <th>Item Brand</th>
                <th>Item Name</th>
                <th class="text-right">Qty</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_mac_dt.IdMacDt,
                                                    tr_mac_dt.IdBarang,
                                                    ms_inventory_barang.NmBarang,
                                                    ms_inventory_merek.NmMsMerek,
                                                    tr_mac_dt.Qty
                                                FROM
                                                    tr_mac_dt
                                                    JOIN ms_inventory_barang ON tr_mac_dt.IdBarang = ms_inventory_barang.IdBarang 
                                                    JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                WHERE
                                                    tr_mac_dt.IdMacHd = '$IdMacHd' AND
                                                    (
                                                        tr_mac_dt.KetMacDt IS NULL
                                                        OR tr_mac_dt.KetMacDt NOT LIKE '$IdPoReqDtCari%'
                                                    )
                                            ");
            $NoTransfer = 1;
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdMacDt = $data_q1['IdMacDt'];
                $IdBarang = $data_q1['IdBarang'];
                $NmBarang  = $data_q1['NmBarang'];
                $NmMsMerek = $data_q1['NmMsMerek'];
                $Qty = $data_q1['Qty'];


                echo '
                        <tr>
                            <td>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="IdMacDt-' . $NoTransfer . '" value="' . $IdMacDt . '" id="IdMacDt-' . $NoTransfer . '" class="custom-control-input">
                                    <label for="IdMacDt-' . $NoTransfer . '" class="custom-control-label">' . $IdMacDt . '</label>
                                </div>
                            </td>
                            <td>' . $IdBarang . '</td>
                            <td>' . $NmMsMerek . '</td>
                            <td>' . $NmBarang . '</td>
                            <td class="text-right">' . number_format($Qty) . '</td>
                        </tr>
                    ';

                $NoTransfer++;
            }
            ?>

            <input type="number" id="JumlahData" value="<?php echo $NoTransfer - 1; ?>" hidden readonly>
        </tbody>
    </table>

</div>