<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if ( ! function_exists('terbilang')) {
    function terbilang($x) {
        $x = (int) round(abs((float)$x));
        $angka = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
        $temp = "";
        if ($x < 12) {
            $temp = " ". $angka[$x];
        } else if ($x < 20) {
            $temp = terbilang($x - 10). " Belas";
        } else if ($x < 100) {
            $temp = terbilang($x / 10). " Puluh". terbilang($x % 10);
        } else if ($x < 200) {
            $temp = " Seratus" . terbilang($x - 100);
        } else if ($x < 1000) {
            $temp = terbilang($x / 100) . " Ratus" . terbilang($x % 100);
        } else if ($x < 2000) {
            $temp = " Seribu" . terbilang($x - 1000);
        } else if ($x < 1000000) {
            $temp = terbilang($x / 1000) . " Ribu" . terbilang($x % 1000);
        } else if ($x < 1000000000) {
            $temp = terbilang($x / 1000000) . " Juta" . terbilang($x % 1000000);
        } else if ($x < 1000000000000) {
            $temp = terbilang($x / 1000000000) . " Milyar" . terbilang(fmod($x, 1000000000));
        } else if ($x < 1000000000000000) {
            $temp = terbilang($x / 1000000000000) . " Trilyun" . terbilang(fmod($x, 1000000000000));
        }      
        return $temp;
    }
}
