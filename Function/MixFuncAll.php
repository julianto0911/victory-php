<?php
//menghindari angka banyak dibelakang koma 
function fixFloat2($val, $epsilon = 0.00001)
{
    $val = round($val, 2);
    return (abs($val) < $epsilon) ? 0 : $val;
}

function fixFloat4($val, $epsilon = 0.0000001)
{
    $val = round($val, 4);
    return (abs($val) < $epsilon) ? 0 : $val;
}

//format digit
function fmtQty2($qty)
{
    if ($qty == 0 || $qty == null) return '-';
    $formatted = number_format($qty, 2);
    [$intPart, $decimalPart] = explode('.', $formatted);
    return $intPart . '.<span class="text-muted" style="font-size: 0.8em;">' . $decimalPart . '</span>';
}

function fmtQty4($qty)
{
    if ($qty == 0 || $qty == null) return '-';
    $formatted = number_format($qty, 4);
    [$intPart, $decimalPart] = explode('.', $formatted);
    return $intPart . '.<span class="text-muted" style="font-size: 0.8em;">' . $decimalPart . '</span>';
}


