<?php
if (!in_array('28_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    include 'Function/DatePendek.php';

    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    $var5 = $var4 . $var2;

    $IdAlatReqDt = $_GET['detail_1'];
    $IdProjectDefault = $_GET['detail_2'];
    $TypeProses = $_GET['detail_3'];
    $TabWindow = $_GET['detail_4'];


    $q1 = mysqli_query($koneksi, "SELECT
                                        NmProject AS NmProjectPenerimaan,
                                        AlmtProject AS AlmtProjectPenerimaan
                                    FROM
                                        tr_project
                                    WHERE
                                        IdProject = '$IdProjectDefault' 
                                    ");
    $data_q1 = mysqli_fetch_assoc($q1);

    $NmProjectPenerimaan = $data_q1['NmProjectPenerimaan'];
    $AlmtProjectPenerimaan = $data_q1['AlmtProjectPenerimaan'];



    echo 'IdAlatReqDt = ' . $IdAlatReqDt . '<br>';
    echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
    echo 'TypeProses = ' . $TypeProses . '<br>';
    echo 'TabWindow = ' . $TabWindow . '<br>';

?>
    <form method="POST" action="Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Request/PenerimaanAlat/SaveSubmit.php" autocomplete="off">



        <?php
        if ($TypeProses == 'M') {
            include 'PenerimaanMaintain/index.php';
        }
        ?>

        <!-- default -->
        <input type="text" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly name="IdProjectDefault_view">
        <input type="text" id="NmProject_view" value="<?php echo $NmProjectPenerimaan; ?>" readonly name="NmProject_view">
        <input type="text" id="IdAlatReqDt_view" value="<?php echo $IdAlatReqDt; ?>" readonly name="IdAlatReqDt_view">
        <input type="text" id="TypeProses_view" value="<?php echo $TypeProses; ?>" readonly name="TypeProses_view">
        <input type="text" id="TabWindow_view" value="<?php echo $TabWindow; ?>" readonly name="TabWindow_view">
    </form>
<?php

}
