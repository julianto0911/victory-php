<?php session_start(); ?>
<div id="VoucherDetail">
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
    

    $IdSupplier_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormAdd']));

    //MENGAMBIL DATA DARI tr_finance_invtagihan
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_finance_invtagihan.IdFinInvTag
                                    FROM
                                        tr_finance_invtagihan
                                    WHERE
                                        tr_finance_invtagihan.IdSupplier = '" . $IdSupplier_FormAdd . "' AND
                                        tr_finance_invtagihan.StatusFinInvTag = 'b'
                                ");
    $adaDataQ1 = mysqli_num_rows($q1);



    if ($adaDataQ1 == 0) {
        echo 'No Invoice recorded for this payee';
    } else {
    ?>
        <br>
        <table class="table table-sm table-hover">
            <thead>
                <tr class="text-warning">
                    <th>No</th>
                    <th>Inv No</th>
                    <th>Inv DueDate</th>
                    <th>Payment Schedule</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $NoDetail = 1;
                $q2 = mysqli_query($koneksi, "SELECT
                                                        tr_finance_invtagihan.IdFinInvTag,
                                                        tr_finance_invtagihan.InvNo,
                                                        tr_finance_invtagihan.InvDate,
                                                        tr_finance_invtagihan.InvDueDate,
                                                        tr_finance_invtagihan.PaySchDate,
                                                        tr_finance_invtagihan.TotalInv,
                                                        tr_finance_invtagihan.IdTaskHd AS IdTaskTag,
                                                        tr_finance_invtagihan.IdTransaksi AS IdTransaksiTag,
                                                        tr_finance_invtagihan.IdProject AS IdProjectTag
                                                    FROM
                                                        tr_finance_invtagihan
                                                    WHERE
                                                        tr_finance_invtagihan.StatusFinInvTag = 'b' AND
                                                        tr_finance_invtagihan.IdSupplier = '" . $IdSupplier_FormAdd . "'
                                                    ORDER BY
                                                        tr_finance_invtagihan.InvDueDate
                                                    ");

                while ($data_q2 = mysqli_fetch_assoc($q2)) {
                    $IdFinInvTag = $data_q2['IdFinInvTag'];
                    $InvNo = $data_q2['InvNo'];
                    $InvDate = $data_q2['InvDate'];
                    $InvDueDate = $data_q2['InvDueDate'];
                    $PaySchDate = $data_q2['PaySchDate'];
                    $TotalInv = $data_q2['TotalInv'];

                    $IdTaskTag = $data_q2['IdTaskTag'];
                    $IdTransaksiTag = $data_q2['IdTransaksiTag'];
                    $IdProjectTag = $data_q2['IdProjectTag'];

                ?>
                    <tr>
                        <td>
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input custom-control-input-warning" type="checkbox" id="IdFinInvTag_FormAdd-<?php echo $NoDetail; ?>" name="IdFinInvTag_FormAdd-<?php echo $NoDetail; ?>" checked value="<?php echo $IdFinInvTag; ?>">
                                <label for="IdFinInvTag_FormAdd-<?php echo $NoDetail; ?>" class="custom-control-label"></label>
                            </div>
                        </td>
                        <td><?php echo strtoupper($InvNo); ?></td>
                        <td><?php echo datetoindo($InvDueDate); ?></td>
                        <td><?php echo datetoindo($PaySchDate); ?></td>
                        <td class="text-right"><?php echo number_format($TotalInv, 0, ',', '.'); ?></td>

                        <input type="number" id="IdTaskTag_FormAdd-<?php echo $NoDetail; ?>" value="<?php echo $IdTaskTag; ?>" hidden readonly>
                        <input type="text" id="IdTransaksiTag_FormAdd-<?php echo $NoDetail; ?>" value="<?php echo $IdTransaksiTag; ?>" hidden readonly>
                        <input type="number" id="TotalInvTag_FormAdd-<?php echo $NoDetail; ?>" value="<?php echo $TotalInv; ?>" hidden readonly>
                        <input type="number" id="IdProjectTag_FormAdd-<?php echo $NoDetail; ?>" value="<?php echo $IdProjectTag; ?>" hidden readonly>
                        <input type="text" id="IdSupplier_FormAdd" value="<?php echo $IdSupplier_FormAdd; ?>" readonly hidden>

                    </tr>
                <?php
                    $NoDetail++;
                }
                ?>
            </tbody>
        </table>

        <input type="number" id="JumlahAllData" value="<?php echo $NoDetail - 1; ?>" hidden readonly>






    <?php
    }
    ?>
</div>