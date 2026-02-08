<?php

if (!in_array('129_y', $ValidasiInput)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $IdProject = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    $IdTaskHd = $_GET['detail_5'];


    //cek dulu apa masih ada penerimaan yang terbuka
    $q2 = mysqli_query($koneksi, "SELECT
                                    IdGrAlatHd AS IdGrAlatHd_Cek
                                FROM
                                    tr_gr_alat_hd
                                WHERE
                                    IdProject = '" . $IdProject . "' AND
                                    StatusGrAlatHd = 'a' AND
                                    LastUpdateBy = '" . $UserId . "'
                                ");
    $DataOpen = mysqli_num_rows($q2);


    if ($DataOpen > 0) {
        //masih ada data yuang beluim di sibmut
        $data_q2 = mysqli_fetch_assoc($q2);
        $IdGrAlatHd = $data_q2['IdGrAlatHd_Cek'];
    } else {
        //membuat auto number tr_stockout_hd
        $SetNoDoc = 'GRA';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdGrAlatHd) as maxid FROM  tr_gr_alat_hd WHERE IdGrAlatHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdGrAlatHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        $q1 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_gr_alat_hd
                                        (IdGrAlatHd, TglGrAlatHd, StatusGrAlatHd, IdProject, LastUpdateBy, LastUpdateDate)
                                        VALUES
                                        ('$IdGrAlatHd', '" . date('Y-m-d') . "', 'a', '$IdProject', '$UserId', now())
                                ");
    }

    if ($IdGrAlatHd) {
        $a = ('detail_1=' . $IdProject . '&detail_2=' . $TabWindow . '&detail_5=0&detail_6=' . $IdGrAlatHd);
        echo "<script>document.location.href='media?page=c320&$a'; </script>";
    }
}
