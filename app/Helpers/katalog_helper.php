<?php

function daftar_barang(): array
{
    $contoh = [
        'B1' => ['nama' => 'Kaos Polos Hitam',   'harga' => 75000,  'stok' => 20, 'penjual' => 'Toko Contoh'],
        'B2' => ['nama' => 'Tas Ransel Kampus',  'harga' => 185000, 'stok' => 8,  'penjual' => 'Toko Contoh'],
        'B3' => ['nama' => 'Headset Kabel',      'harga' => 120000, 'stok' => 15, 'penjual' => 'Toko Contoh'],
    ];

    return $contoh + (session()->get('dagangan') ?? []);
}

function rupiah($angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function galat(string $field): string
{
    $pesan = service('validation')->getError($field);

    return $pesan === '' ? '' : '<tr><td colspan="3" class="galat" role="alert">' . esc($pesan) . '</td></tr>';
}
