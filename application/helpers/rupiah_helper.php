<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
      
    if ( ! function_exists('rupiah'))
    {
        function rupiah($angka){
            if($angka == null || $angka == 0){
                $hasil_rupiah = 0;
            }else{
                $hasil_rupiah = number_format($angka,0,',','.');
            }
            return $hasil_rupiah;
        }
    }

