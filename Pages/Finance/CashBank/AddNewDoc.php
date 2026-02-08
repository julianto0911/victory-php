<?php
error_reporting(0);
if (!in_array('111_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabWindow = $_GET['detail_1'];

    //cek dulu apa masih ada penerimaan yang terbuka
    $q2 = mysqli_query($koneksi, "SELECT
                                    IdNcbHd AS IdNcbHd_cek
                                FROM
                                    tr_ncb_hd
                                WHERE
                                    StatusNcbHd = 'a' AND
                                    InputBy = '" . $UserId . "' AND
                                    KeluarMasuk = 'K'
                                ");
    $DataOpen = mysqli_num_rows($q2);

    //echo 'DataOpen = ' . $DataOpen . '<br>';

    if ($DataOpen > 0) {
        //masih ada data yuang beluim di sibmut
        $data_q2 = mysqli_fetch_assoc($q2);
        $IdNcbHd = $data_q2['IdNcbHd_cek'];
    } else {
        //membuat auto number tr_ncb_hd
        $SetNoDoc = 'NCB';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdNcbHd) as maxid FROM  tr_ncb_hd WHERE IdNcbHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdNcbHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        echo 'IdNcbHd = ' . $IdNcbHd . '<br>';
        echo 'UserId = ' . $UserId . '<br>';

        $q1 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_ncb_hd
                                        (IdNcbHd, TglNcbHd, KeluarMasuk, TotalNcbHd,  StatusNcbHd, InputBy, InputDate)
                                        VALUES
                                        ('$IdNcbHd', '" . date('Y-m-d') . "', 'K', '0', 'a', '$UserId', now())
                                ");
    }

    if ($IdNcbHd) {
        $a = ('detail_1=2&detail_2=K&detail_3=' . $IdNcbHd);
        echo "<script>document.location.href='media?page=d232&$a'; </script>";
    }
}
