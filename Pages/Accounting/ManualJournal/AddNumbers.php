<?php

if (!in_array('115_y', $ValidasiInput)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else { 
    $TabWindow = $_GET['detail_1'];

    //cek dulu apa masih ada penerimaan yang terbuka
    $q2 = mysqli_query($koneksi, "SELECT
                                    IdGlHd AS IdGlHd_Cek
                                FROM
                                    tr_gl_hd
                                WHERE
                                    AutoJurnal = 'n' AND
                                    StatusGlHd = 'a' AND
                                    LastUpdateBy = '" . $UserId . "'
                                ");
    $DataOpen = mysqli_num_rows($q2);
    if ($DataOpen > 0) {
        //masih ada data yuang beluim di sibmut
        $data_q2 = mysqli_fetch_assoc($q2);
        $IdGlHd = $data_q2['IdGlHd_Cek'];
    } else {
        $SetNoDoc = 'TGL';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdGlHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, AutoJurnal, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '" . date('Y-m-d') . "', 'n', 'a', '$UserId', now(), 0)
                                        ");
    }

    if ($IdGlHd) {
        $a = ('detail_1=1&detail_2=' . $IdGlHd);
        echo "<script>document.location.href='media?page=k102&$a'; </script>";
    }
}
