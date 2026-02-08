<?php
//SETTING


//JOURNAL HEADER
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










echo 'LastIdPay = ' . $LastIdPay . '<br>';
echo 'StatusHd = ' . $StatusHd . '<br>';
echo 'IdGlHd = ' . $IdGlHd . '<br>';
