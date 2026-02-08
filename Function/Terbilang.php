<?php
//Lama
function Terbilang($nilai)
{
    $huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
    if ($nilai == 0) {
        return "";
    } elseif ($nilai < 12 & $nilai != 0) {
        return "" . $huruf[$nilai];
    } elseif ($nilai < 20) {
        return Terbilang($nilai - 10) . " Belas ";
    } elseif ($nilai < 100) {
        return Terbilang($nilai / 10) . " Puluh " . Terbilang($nilai % 10);
    } elseif ($nilai < 200) {
        return " Seratus " . Terbilang($nilai - 100);
    } elseif ($nilai < 1000) {
        return Terbilang($nilai / 100) . " Ratus " . Terbilang($nilai % 100);
    } elseif ($nilai < 2000) {
        return " Seribu " . Terbilang($nilai - 1000);
    } elseif ($nilai < 1000000) {
        return Terbilang($nilai / 1000) . " Ribu " . Terbilang($nilai % 1000);
    } elseif ($nilai < 1000000000) {
        return Terbilang($nilai / 1000000) . " Juta " . Terbilang($nilai % 1000000);
    } elseif ($nilai < 1000000000000) {
        return Terbilang($nilai / 1000000000) . " Milyar " . Terbilang($nilai % 1000000000);
    } elseif ($nilai < 100000000000000) {
        return Terbilang($nilai / 1000000000000) . " Trilyun " . Terbilang($nilai % 1000000000000);
    } elseif ($nilai <= 100000000000000) {
        return "Maaf Tidak Dapat di Prose Karena Jumlah nilai Terlalu Besar ";
    }
}

//english
function Terbilang_en($value)
{
    $ones = array(
        "",
        "One",
        "Two",
        "Three",
        "Four",
        "Five",
        "Six",
        "Seven",
        "Eight",
        "Nine",
        "Ten",
        "Eleven",
        "Twelve",
        "Thirteen",
        "Fourteen",
        "Fifteen",
        "Sixteen",
        "Seventeen",
        "Eighteen",
        "Nineteen"
    );

    $tens = array(
        "",
        "",
        "Twenty",
        "Thirty",
        "Forty",
        "Fifty",
        "Sixty",
        "Seventy",
        "Eighty",
        "Ninety"
    );

    if ($value == 0) {
        return "Zero";
    } elseif ($value < 20) {
        return $ones[$value];
    } elseif ($value < 100) {
        $ten = intval($value / 10);
        $unit = $value % 10;
        return $tens[$ten] . ($unit ? "-" . $ones[$unit] : "");
    } elseif ($value < 1000) {
        $hundred = intval($value / 100);
        $remainder = $value % 100;
        return $ones[$hundred] . " Hundred" . ($remainder ? " and " . Terbilang_en($remainder) : "");
    } elseif ($value < 1000000) {
        $thousand = intval($value / 1000);
        $remainder = $value % 1000;
        return Terbilang_en($thousand) . " Thousand" . ($remainder ? " " . Terbilang_en($remainder) : "");
    } elseif ($value < 1000000000) {
        $million = intval($value / 1000000);
        $remainder = $value % 1000000;
        return Terbilang_en($million) . " Million" . ($remainder ? " " . Terbilang_en($remainder) : "");
    } elseif ($value < 1000000000000) {
        $billion = intval($value / 1000000000);
        $remainder = $value % 1000000000;
        return Terbilang_en($billion) . " Billion" . ($remainder ? " " . Terbilang_en($remainder) : "");
    } elseif ($value < 1000000000000000) {
        $trillion = intval($value / 1000000000000);
        $remainder = $value % 1000000000000;
        return Terbilang_en($trillion) . " Trillion" . ($remainder ? " " . Terbilang_en($remainder) : "");
    } else {
        return "Sorry, the number is too large to process.";
    }
}


//mandarin
function Terbilang_ch($value)
{
    $words = array("", "Yī", "Èr", "Sān", "Sì", "Wǔ", "Liù", "Qī", "Bā", "Jiǔ", "Shí", "Shíyī");

    if ($value == 0) {
        return "";
    } elseif ($value < 12) {
        return $words[$value];
    } elseif ($value < 20) {
        return "Shí " . Terbilang_ch($value - 10);
    } elseif ($value < 100) {
        return Terbilang_ch(intval($value / 10)) . " Shí " . Terbilang_ch($value % 10);
    } elseif ($value < 200) {
        return "Yì Bǎi " . Terbilang_ch($value - 100);
    } elseif ($value < 1000) {
        return Terbilang_ch(intval($value / 100)) . " Bǎi " . Terbilang_ch($value % 100);
    } elseif ($value < 2000) {
        return "Yī Qiān " . Terbilang_ch($value - 1000);
    } elseif ($value < 1000000) {
        return Terbilang_ch(intval($value / 1000)) . " Qiān " . Terbilang_ch($value % 1000);
    } elseif ($value < 1000000000) {
        return Terbilang_ch(intval($value / 10000)) . " Wàn " . Terbilang_ch($value % 10000);
    } elseif ($value < 1000000000000) {
        return Terbilang_ch(intval($value / 100000000)) . " Yì " . Terbilang_ch($value % 100000000);
    } else {
        return "Duìbùqǐ, shùliàng tài dà, wúfǎ chǔlǐ. (Sorry, number too large)";
    }
}

//hanzi
function Terbilang_han($value)
{
    $words = array("", "一", "二", "三", "四", "五", "六", "七", "八", "九");
    $units = array("", "十", "百", "千", "万", "亿");

    if ($value == 0) {
        return "零";
    }

    if ($value > 999999999999) {
        return "数值过大"; // Angka terlalu besar
    }

    // Untuk angka < 10.000
    if ($value < 10000) {
        $str = "";
        $digits = str_split(strval($value));
        $len = count($digits);

        for ($i = 0; $i < $len; $i++) {
            $num = intval($digits[$i]);
            $pos = $len - $i - 1;

            if ($num == 0) {
                if ($i < $len - 1 && substr($str, -3) !== "零") {
                    $str .= "零";
                }
            } else {
                $str .= $words[$num] . $units[$pos];
            }
        }

        return rtrim($str, "零");
    }

    // Untuk angka >= 10.000
    $result = "";

    $yi = intval($value / 100000000);
    $wan = intval(($value % 100000000) / 10000);
    $rest = $value % 10000;

    if ($yi > 0) {
        $result .= Terbilang_han($yi) . "亿";
    }

    if ($wan > 0) {
        $result .= Terbilang_han($wan) . "万";
    } elseif ($yi > 0 && ($rest > 0)) {
        // Tambahkan 零 di antara 亿 dan angka kecil
        $result .= "零";
    }

    if ($rest > 0) {
        $result .= Terbilang_han($rest);
    }

    return $result;
}
