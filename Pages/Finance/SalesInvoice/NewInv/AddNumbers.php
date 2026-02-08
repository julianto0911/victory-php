<?php
if (!in_array('113_y', $ValidasiInput)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
 

    $AsalTransaksi = $_GET['detail_2'];

    //cek dulu apa masih ada penerimaan yang terbuka
    $q2 = mysqli_query($koneksi, "SELECT
                                        IdInvHd AS IdInvHdCek
                                    FROM
                                        tr_inv_hd
                                    WHERE
                                        StatusInvHd = 'a' 
                                    ");

    $DataOpen = mysqli_num_rows($q2);



    if ($DataOpen > 0) {
        //masih ada data yuang beluim di sibmut
        $data_q2 = mysqli_fetch_assoc($q2);
        $IdInvHd = $data_q2['IdInvHdCek'];
    } else {
        //membuat auto number tr_stockout_hd
        /*
        $SetNoDoc = 'INV';
        //$tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdInvHd ) as maxid FROM tr_inv_hd");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdInvHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);
        */

        //setting inv
        // setting inv
        $BlnSkrg = date('m');
        $DateSkrg = date('d');
        $TahunSkrg =  date('Y'); // Gunakan 'Y' (4 digit) agar strtotime tidak error
        $TahunSkrgInv =  date('y');
        $BlnSebelumnya = date('m', strtotime("$TahunSkrg-$BlnSkrg-01 -1 month"));

        if ($DateSkrg >= 16) {
            $PakaiBulan = $BlnSkrg;
        } else {
            $PakaiBulan = $BlnSebelumnya;
        }


        //membuat no invoice format baru
        $SetNoDoc = 'INV';
        $query = mysqli_query($koneksi, "SELECT 
                                                MAX(CAST(RIGHT(IdInvHd, 4) AS UNSIGNED)) AS maxid 
                                            FROM 
                                                tr_inv_hd 
                                            WHERE 
                                                IdInvHd LIKE 'VUK/INV/%/%'
                                        ");

        $result = mysqli_fetch_assoc($query);
        $maxid = $result['maxid'] ?? 0;
        $new_urut = $maxid + 1;

        $PakaiTengah = $TahunSkrgInv . '/' . $PakaiBulan;
        $IdInvHd = "VUK/$SetNoDoc/" . $PakaiTengah . "/" . sprintf("%04s", $new_urut);



        $q1 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_inv_hd
                                        (IdInvHd, StatusInvHd, LastUpdateBy, LastUpdateDate)
                                        VALUES
                                        ('$IdInvHd', 'a', '$UserId', now())
                                ");
    }


    if ($IdInvHd) {
        $a = ('detail_1=' . $IdInvHd . '&detail_2=' . $AsalTransaksi);
        echo "<script>document.location.href='media?page=d252&$a'; </script>";
    }
}
