<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');
//

$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateTigaDigit.php');

// default
$IdTrRekonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRekonHd']));
$TabWindow = 2;
$a = ('detail_1=' . $IdTrRekonHd . '&detail_2=' . $TabWindow);


// jumlah data
$JumlahDataGl = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataGl']));
$JumlahDataStatment = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataStatment']));
$Periode_A = mysqli_real_escape_string($koneksi, trim($_POST['Periode_viewA']));

define("DEBUG", true); // ubah ke false kalau debug tidak dibutuhkan

// ======================
// Helper Functions
// ======================

function normalizeDate($date)
{
    return date('Y-m-d', strtotime($date));
}

function normalizeValue($val)
{
    return floatval(str_replace([",", "."], "", $val));
}

function normalizePosisi($pos)
{
    return strtoupper(trim($pos));
}

/* asal
function tokenizeText($text)
{
    $stopwords = ["fi", "kbb", "ke", "db", "bi", "fast", "transfer"];

    // 1. Buang HTML tag
    $clean = strtolower(strip_tags($text));

    // 2. Pisahkan angka & huruf yang nempel
    $clean = preg_replace('/([0-9])([a-zA-Z])/u', '$1 $2', $clean);
    $clean = preg_replace('/([a-zA-Z])([0-9])/u', '$1 $2', $clean);

    // 3. Ganti karakter non-alfanumerik (kecuali spasi) jadi spasi
    $clean = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $clean);

    // 4. Rapiin spasi ganda
    $clean = preg_replace('/\s+/', ' ', $clean);

    // 5. Split jadi kata + filter stopword/angka kosong
    $words = array_filter(explode(" ", $clean), function ($w) use ($stopwords) {
        if ($w === "") return false;
        if (ctype_digit($w)) return false;
        if (in_array($w, $stopwords)) return false;
        return true;
    });

    return array_values($words);
}
*/

function tokenizeText($text)
{
    $stopwords = ["fi", "kbb", "ke", "db", "bi", "fast", "transfer" , "biaya", 'banking'];

    // 0. Ganti <br> dengan spasi (anggap pemisah bagian)
    $text = str_ireplace("<br>", " ", $text);

    // 1. Buang HTML tag lain
    $clean = strtolower(strip_tags($text));

    // 2. Pisahkan angka & huruf yang nempel
    $clean = preg_replace('/([0-9])([a-zA-Z])/u', '$1 $2', $clean);
    $clean = preg_replace('/([a-zA-Z])([0-9])/u', '$1 $2', $clean);

    // 3. Ganti karakter non-alfanumerik (kecuali spasi) jadi spasi
    $clean = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $clean);

    // 4. Rapiin spasi ganda
    $clean = preg_replace('/\s+/', ' ', $clean);

    // 5. Split jadi kata + filter stopword / kosong
    $words = array_filter(explode(" ", $clean), function ($w) use ($stopwords) {
        if ($w === "") return false;
        if (in_array($w, $stopwords)) return false;
        return true;
    });

    return array_values($words);
}



// opsional: fuzzy match kata (untuk typo kecil)
function fuzzyIntersect($arr1, $arr2, $maxDistance = 1)
{
    $matches = [];
    foreach ($arr1 as $w1) {
        foreach ($arr2 as $w2) {
            if (levenshtein($w1, $w2) <= $maxDistance) {
                $matches[] = $w1;
                break;
            }
        }
    }
    return $matches;
}

// ======================
// DELETE ALL
// ======================
if (isset($_POST['Save_DeleteAll'])) {
    $q1 = mysqli_query($koneksi, "SELECT StatusRekonHd FROM tr_rekon_hd WHERE IdTrRekonHd = '$IdTrRekonHd'");
    $data_q1 = mysqli_fetch_assoc($q1);

    if ($data_q1['StatusRekonHd'] != 'c') {
        // hapus data anak-anaknya
        $q2 = mysqli_query($koneksi, "SELECT IdRekonRekorDt FROM tr_rekon_rekor WHERE IdTrRekonHd = '$IdTrRekonHd'");
        while ($d = mysqli_fetch_assoc($q2)) {
            mysqli_query($koneksi, "DELETE FROM tr_rekon_gldt WHERE IdRekonRekorDt = '{$d['IdRekonRekorDt']}'");
        }
        mysqli_query($koneksi, "DELETE FROM tr_rekon_rekor WHERE IdTrRekonHd = '$IdTrRekonHd'");
        mysqli_query($koneksi, "DELETE FROM tr_rekon_hd WHERE IdTrRekonHd = '$IdTrRekonHd' AND StatusRekonHd != 'c'");
        mysqli_query($koneksi, "DELETE FROM tr_rekon_sa WHERE IdTrRekonHd = '$IdTrRekonHd' AND StatusRekonSa = 'a'");
        mysqli_query($koneksi, "DELETE FROM tr_rekon_exception WHERE IdTrRekonHd = '$IdTrRekonHd'");

        echo "<script>window.alert('Transaksi berhasil dihapus'); document.location.href='../../../../media?page=d253'; </script>";
    } else {
        echo "<script>window.alert('Transaksi gagal karena status sudah berubah'); document.location.href='../../../../media?page=d254&$a'; </script>";
    }
}

// ======================
// ARRANGE REKOR
// ======================
else if (isset($_POST['Save_ArrangeRekor'])) {
    if ($IdTrRekonHd != '') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            // ambil data statement
            $statements = [];
            for ($s = 1; $s <= $JumlahDataStatment; $s++) {
                $statements[] = [
                    'id' => mysqli_real_escape_string($koneksi, trim($_POST['IdRekonRekorDt_Right_Form-' . $s])),
                    'tanggal' => normalizeDate($_POST['TglRekor_Right_Form-' . $s]),
                    'keterangan' => $_POST['KetRekor_Right_Form-' . $s],
                    'posisi' => normalizePosisi($_POST['Posisi_Right_Form-' . $s]),
                    'nilai' => normalizeValue($_POST['JumlahRekor_Right_Form-' . $s])
                ];
            }

            $matchedStatementIds = [];
            $matchedGlIds = [];
            $Berhasil_q200 = true;

            for ($g = 1; $g <= $JumlahDataGl; $g++) {
                $NilaiMutasi_GL = normalizeValue($_POST['NilaiDt_Left_view-' . $g]);
                $TglGlHd_GL = normalizeDate($_POST['TglGlHd_Left_view-' . $g]);
                $Posisi_GL = normalizePosisi($_POST['Posisi_Left_view-' . $g]);
                $IdGlDt_GL = mysqli_real_escape_string($koneksi, trim($_POST['IdGlDt_Left_view-' . $g]));
                $Ket_GL = $_POST['KetGL_view-' . $g];

                foreach ($statements as $s) {
                    if (in_array($s['id'], $matchedStatementIds)) continue;
                    if (in_array($IdGlDt_GL, $matchedGlIds)) continue;

                    $ketRekorWords = tokenizeText($s['keterangan']);
                    $ketGLWords    = tokenizeText($Ket_GL);

                    /*
                    echo "<pre>";
                    print_r($ketRekorWords);
                    print_r($ketGLWords);
                    echo "</pre>";
                    */



                    //$commonWords = array_intersect($ketRekorWords, $ketGLWords);
                    //$fuzzyWords  = fuzzyIntersect($ketRekorWords, $ketGLWords);
                    //$jumlahKataSama = max(count($commonWords), count($fuzzyWords));


                    /*
                    // hanya ambil kata dengan panjang > 3
                    $commonWords = array_values(array_filter(
                        array_unique(array_intersect($ketRekorWords, $ketGLWords)),
                        fn($w) => strlen($w) > 3
                    ));
                    */
                    $commonWords = [];
                    /*
                    foreach ($ketRekorWords as $w1) {
                        foreach ($ketGLWords as $w2) {
                            // kalau sama persis atau salah satunya mengandung yang lain
                            if (strpos($w1, $w2) !== false || strpos($w2, $w1) !== false) {
                                if (strlen($w1) > 3) {
                                    $commonWords[] = $w1;
                                }
                                break;
                            }
                        }
                    }
                    */
                    foreach ($ketRekorWords as $w1) {
                        foreach ($ketGLWords as $w2) {
                    
                            // skip angka <= 3 digit
                            if (ctype_digit($w1) && strlen($w1) <= 3) {
                                continue;
                            }
                    
                            if (ctype_digit($w1) && strlen($w1) > 3) {
                                // angka panjang > 3 → regex
                                if (preg_match('/\b' . preg_quote($w1, '/') . '\b/', $w2)) {
                                    $commonWords[] = $w1;
                                    break;
                                }
                            } else {
                                // non angka → exact match
                                if ($w1 === $w2) {
                                    $commonWords[] = $w1;
                                    break;
                                }
                            }
                        }
                    }



                    $commonWords = array_values(array_unique($commonWords));


                    $fuzzyWords = array_values(array_filter(
                        array_unique(fuzzyIntersect($ketRekorWords, $ketGLWords)),
                        fn($w) => strlen($w) > 3
                    ));


                    $cntCommon = count($commonWords);
                    $cntFuzzy  = count($fuzzyWords);

                    // gunakan array yang jumlahnya lebih besar (supaya konsisten antara angka dan daftar)
                    /*
                    if ($cntCommon >= $cntFuzzy) {
                        $matches = array_values($commonWords);
                    } else {
                        $matches = array_values($fuzzyWords);
                    }
                    */

                    $matches = array_values($commonWords);
                    $jumlahKataSama = count($matches);



                     /*
                    echo 'jumlahKataSamaatas = ' . $jumlahKataSama . '<br>';
                   
                    if (DEBUG) {
                        echo "<pre>";
                        echo "Tanggal Rekor: {$s['tanggal']} | GL: {$TglGlHd_GL}\n";
                        echo "Posisi Rekor : {$s['posisi']} | GL: {$Posisi_GL}\n";
                        echo "Nilai Rekor  : {$s['nilai']} | GL: {$NilaiMutasi_GL}\n";
                        echo "Common Words : " . implode(",", $commonWords) . "\n";
                        //echo "Fuzzy Words  : " . implode(",", $fuzzyWords) . "\n";
                        echo "</pre>";
                    }
                    */
                    
                    if (
                        ($s['tanggal'] == $TglGlHd_GL) &&
                        ($s['posisi'] == $Posisi_GL) &&
                        ($s['nilai'] == $NilaiMutasi_GL) &&
                        ($jumlahKataSama >= 2)
                    ) {
                        /*
                        echo "<pre>";
                        print_r($ketRekorWords);
                        print_r($ketGLWords);
                        echo "</pre>";
                    
                        echo "<pre>";
                        echo "=== MATCH DITEMUKAN ===\n";
                        echo "No Rekor : {$s['id']} | GL : {$IdGlDt_GL}\n";
                        echo "Tanggal Rekor : {$s['tanggal']} | GL : {$TglGlHd_GL}\n";
                        echo "Posisi Rekor  : {$s['posisi']} | GL : {$Posisi_GL}\n";
                        echo "Nilai Rekor   : {$s['nilai']}   | GL : {$NilaiMutasi_GL}\n";
                        echo "Kata Sama     : $jumlahKataSama (" . implode(",", $commonWords) . ")\n";
                        //echo "Kata Sama     : $jumlahKataSama (" . implode(",", $matches) . ")\n";

                        echo "=======================\n";
                        echo "</pre>";
                        */
                        
                        
                    

                        $q200 = mysqli_query($koneksi, "INSERT INTO tr_rekon_gldt (IdRekonRekorDt, IdGlDt, KetGl)
                                                        VALUES ('{$s['id']}', '$IdGlDt_GL', '$Ket_GL')");
                        $matchedStatementIds[] = $s['id'];
                        $matchedGlIds[] = $IdGlDt_GL;

                        if (!$q200) $Berhasil_q200 = false;
                        break;
                    }
                }
            }

            $q400 = mysqli_query($koneksi, "UPDATE tr_rekon_hd 
                                            SET StatusRekonHd = 'b',
                                                ArrangeBy = '$UserId',
                                                ArrangeDate = NOW()
                                            WHERE StatusRekonHd = 'a' AND IdTrRekonHd = '$IdTrRekonHd'");

            if ($Berhasil_q200 && $q400) {
                
                mysqli_commit($koneksi);
                echo "<script>window.alert('Transaksi berhasil di matching'); document.location.href='../../../../media?page=d254&$a'; </script>";
                

            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert('Transaksi gagal (insert/update)'); document.location.href='../../../../media?page=d254&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert('Transaksi gagal exception'); document.location.href='../../../../media?page=d254&$a'; </script>";
        }
    } else {
        echo "<script>window.alert('Transaksi gagal (ID kosong)'); document.location.href='../../../../media?page=d254&$a'; </script>";
    }
}
