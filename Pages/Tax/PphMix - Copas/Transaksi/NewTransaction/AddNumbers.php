<?php
if (!in_array('128_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabWindow = $_GET['detail_1'];


    //cek dulu apa masih ada penerimaan yang terbuka
    $q2 = mysqli_query($koneksi, "SELECT
                                    IdTaxPphHd AS IdTaxPphHd_Cek
                                FROM
                                    tr_tax_pph_hd
                                WHERE
                                    StatusTaxPphHd = 'a' AND
                                    LastUpdateBy = '$UserId'
                                ");
    $DataOpen = mysqli_num_rows($q2);

    echo 'DataOpen = ' . $DataOpen;

    if ($DataOpen > 0) {
        //masih ada data yuang beluim di sibmut
        $data_q2 = mysqli_fetch_assoc($q2);
        $IdTaxPphHd = $data_q2['IdTaxPphHd_Cek'];
    } else {
        $SetNoDoc = 'PPH';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdTaxPphHd) as maxid FROM  tr_tax_pph_hd WHERE IdTaxPphHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdTaxPphHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        $q1 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_tax_pph_hd
                                        (IdTaxPphHd, TglTaxPphHd, StatusTaxPphHd, LastUpdateBy, LastUpdateDate)
                                        VALUES
                                        ('$IdTaxPphHd', '" . date('Y-m-d') . "', 'a', '$UserId', now())
                                ");
    }

    if ($IdTaxPphHd) {
        $a = ('detail_1=4&detail_2=' . $IdTaxPphHd);
        echo "<script>document.location.href='media?page=f302&$a'; </script>";
    }
}
