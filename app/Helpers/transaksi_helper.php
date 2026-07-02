<?php

if (!function_exists('hitung_ppn')) {

    function hitung_ppn($total_harga)
    {
        return $total_harga * 0.11;
    }
}

if (!function_exists('hitung_biaya_admin')) {

    function hitung_biaya_admin($total_harga)
    {
        if ($total_harga <= 20000000) {
            return $total_harga * 0.006;
        } elseif ($total_harga <= 40000000) {
            return $total_harga * 0.008;
        } else {
            return $total_harga * 0.01;
        }
    }
}

if (!function_exists('hitung_diskon_voucher')) {

    function hitung_diskon_voucher($total_harga, $voucher_code)
    {
        $voucher_code = strtoupper(trim($voucher_code));

        switch ($voucher_code) {

            case 'FLASH10':
                return [
                    'kode' => 'FLASH10',
                    'diskon' => $total_harga * 0.10
                ];

            case 'FLASH15':
                return [
                    'kode' => 'FLASH15',
                    'diskon' => $total_harga * 0.15
                ];

            case 'MEMBER20':
                return [
                    'kode' => 'MEMBER20',
                    'diskon' => $total_harga * 0.20
                ];

            default:
                return [
                    'kode' => null,
                    'diskon' => 0
                ];
        }
    }
}