<?php

if (!in_array('108_y', $ValidasiInput)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Menu</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
    $IdProject = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    $IdTaskHd = $_GET['detail_5'];

    if (!in_array($IdProject, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    } else {
        //cek dulu apa masih ada retur yang terbuka
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdReturPemakaianHd AS IdReturPemakaianHd_Cek
                                        FROM
                                            tr_retur_pemakaian_hd
                                        WHERE
                                            IdProject = '" . $IdProject . "' AND
                                            StatusRetur = 'a' 
                                        ");
        $DataOpen = mysqli_num_rows($q2);

        if ($DataOpen > 0) {
            //masih ada data yuang beluim di sibmut
            $data_q2 = mysqli_fetch_assoc($q2);
            $IdReturPemakaianHd = $data_q2['IdReturPemakaianHd_Cek'];
        } else {
            //membuat auto number
            $SetNoDoc = 'RPL';
            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdReturPemakaianHd) as maxid FROM  tr_retur_pemakaian_hd WHERE IdReturPemakaianHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdReturPemakaianHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


            $q1 = mysqli_query($koneksi, "INSERT INTO 
                                                tr_retur_pemakaian_hd
                                                (IdReturPemakaianHd,  TglRetur, IdProject, StatusRetur, InputBy, InputDate)
                                                VALUES
                                                ('" . $IdReturPemakaianHd . "', '" . date('Y-m-d') . "', '" . $IdProject . "', 'a', '" . $UserId . "', now())
                                        ");
        }

        if ($IdReturPemakaianHd) {

            $a = ('detail_1=' . $IdProject . '&detail_2=3&detail_5=0&detail_6=' . $IdReturPemakaianHd);
            //include "media?page=c222&$a";
            echo "<script>document.location.href='media?page=c229&$a'; </script>";
        }
    }
}
?>