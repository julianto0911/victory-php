<?php
if (!in_array('104_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
    <?php
} else {
    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    //echo 'var4 = '.$var4.'<br>';

    //memotong REQUEST_URI belakang
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    //echo 'var2 = '.$var2.'<br>';

    //menggabungkan url
    $var5 = $var4 . $var2;
    //echo 'var5 = '.$var5.'<br>';	

    //untuk mendecode url yang di enrypsi
    $IdProject = $_GET['detail_1'];
    $KdMsCoaProjectHd = $_GET['detail_2'];
    $IdPoHd = $_GET['detail_3'];


    if (!in_array($IdProject, $IdProjectAccess)) {
    ?>
        <div class="error-content">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You have no project to view.</h3>
            <p>If you are team member of any project, Please contact your team leader immediately.</p>
        </div>
<?php
    } else {
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project_setting.PakaiKomparasiHarga,
                                        tr_project_setting.PakaiRap
                                    FROM
                                        tr_project,
                                        tr_project_setting
                                    WHERE
                                        tr_project.IdProject = '" . $IdProject . "' AND
                                        tr_project.IdProject = tr_project_setting.IdProject 
                                ");

        $data_q1 = mysqli_fetch_array($q1);
        $NmProject = $data_q1['NmProject'];
        $AlmtProject = $data_q1['AlmtProject'];

        $PakaiKomparasiHarga = $data_q1['PakaiKomparasiHarga'];
        $PakaiRap = $data_q1['PakaiRap'];

        if ($KdMsCoaProjectHd == '2') {
            //material order
            include 'PoMaterial/Index.php';
        }
    }
}
