<?php

if (!in_array('30_y', $ValidasiInput)) {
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

    //cek dulu apa masih ada penerimaan yang terbuka
    $q2 = mysqli_query($koneksi, "SELECT
                                    IdProjectStockOut AS IdProjectStockOut_Cek
                                FROM
                                    tr_stockout_hd
                                WHERE
                                    IdProject = '" . $IdProject . "' AND
                                    StatusStockOut = 'a' AND
                                    LastUpdateBy = '" . $UserId . "'
                                ");
    $DataOpen = mysqli_num_rows($q2);


    if ($DataOpen > 0) {
        //masih ada data yuang beluim di sibmut
        $data_q2 = mysqli_fetch_assoc($q2);
        $IdProjectStockOut = $data_q2['IdProjectStockOut_Cek'];
    } else {
        //membuat auto number tr_stockout_hd
        $SetNoDoc = 'SOP';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdProjectStockOut) as maxid FROM  tr_stockout_hd WHERE IdProjectStockOut LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdProjectStockOut = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        $q1 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_stockout_hd
                                        (IdProjectStockOut,  TglStockOut, IdProject, StatusStockOut, LastUpdateBy, LastUpdateDate)
                                        VALUES
                                        ('" . $IdProjectStockOut . "', '" . date('Y-m-d') . "', '" . $IdProject . "', 'a', '" . $UserId . "', now())
                                ");
    }

    if ($IdProjectStockOut) {

        $a = ('detail_1=' . $IdProject . '&detail_2=2&detail_5=0&detail_6=' . $IdProjectStockOut);
        //include "media?page=c222&$a";
        echo "<script>document.location.href='media?page=c222&$a'; </script>";
    }













    echo 'IdProject = ' . $IdProject . '<br>';
    echo 'TabWindow = ' . $TabWindow . '<br>';
    echo 'IdTaskHd = ' . $IdTaskHd . '<br>';
    echo 'IdProjectStockOut = ' . $IdProjectStockOut . '<br>';
}
?>