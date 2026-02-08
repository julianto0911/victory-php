<?php
error_reporting(0);
if (!in_array('123_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabWindow = $_GET['detail_1'];

    //cek dulu apa masih ada penerimaan yang terbuka
    $q2 = mysqli_query($koneksi, "SELECT
                                    IdIntTrans AS IdIntTrans_Cek
                                FROM
                                    tr_internaltransfer
                                WHERE
                                    StatusIntTrans = 'a' AND
                                    LastUpdateBy = '" . $UserId . "'
                                ");
    $DataOpen = mysqli_num_rows($q2);

    echo 'DataOpen = ' . $DataOpen . '<br>';


    if ($DataOpen > 0) {
        //masih ada data yuang beluim di sibmut
        $data_q2 = mysqli_fetch_assoc($q2);
        $IdIntTrans = $data_q2['IdIntTrans_Cek'];
    } else {
        //membuat auto number tr_stockout_hd
        $SetNoDoc = 'NCI';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdIntTrans) as maxid FROM  tr_internaltransfer WHERE IdIntTrans LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdIntTrans = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        $q1 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_internaltransfer
                                        (IdIntTrans,  StatusIntTrans, LastUpdateBy, LastUpdateDate)
                                        VALUES
                                        ('$IdIntTrans', 'a', '$UserId', now())
                                ");
    }

    if ($IdIntTrans) {

        $a = ('detail_1=5&detail_2=' . $IdIntTrans);
        echo "<script>document.location.href='media?page=d235&$a'; </script>";
    }
}
