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
                                    IdTaxVatHd AS IdTaxVatHd_Cek
                                FROM
                                    tr_tax_vat_hd
                                WHERE
                                    StatusTaxVatHd = 'a' AND
                                    LastUpdateBy = '$UserId'
                                ");
    $DataOpen = mysqli_num_rows($q2);

    if ($DataOpen > 0) {
        //masih ada data yuang beluim di sibmut
        $data_q2 = mysqli_fetch_assoc($q2);
        $IdTaxVatHd = $data_q2['IdTaxVatHd_Cek'];
    } else {
        $SetNoDoc = 'VAT';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdTaxVatHd) as maxid FROM  tr_tax_vat_hd WHERE IdTaxVatHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdTaxVatHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        $q1 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_tax_vat_hd
                                        (IdTaxVatHd, TglTaxVatHd, StatusTaxVatHd, LastUpdateBy, LastUpdateDate)
                                        VALUES
                                        ('$IdTaxVatHd', '" . date('Y-m-d') . "', 'a', '$UserId', now())
                                ");
    }

    if ($IdTaxVatHd) {
        $a = ('detail_1=2&detail_2=' . $IdTaxVatHd);
        echo "<script>document.location.href='media?page=f402&$a'; </script>";
    }
}
