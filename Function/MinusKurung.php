<?php
function MinusKurung($number)
{
    if ($number < 0) {
        $BuangMinus = abs($number);
        return '(' . number_format($BuangMinus, 2, ',', '.') . ')';
    } else {
        return number_format($number, 2, ',', '.');
    }
}
