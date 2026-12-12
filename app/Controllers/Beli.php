<?php

namespace App\Controllers;

class Beli extends BaseController
{
    protected $helpers = ['form', 'url', 'katalog'];

    public function index()
    {
        return view('view-form-beli', ['barang' => daftar_barang()]);
    }

    public function cetak()
    {
        $barang   = daftar_barang();
        $id_valid = implode(',', array_keys($barang));

        $aturan = [
            'pembeli' => [
                'label' => 'Nama pembeli',
                'rules' => 'required|min_length[3]|alpha_space',
                'errors' => [
                    'required'    => 'Nama pembeli harus diisi',
                    'min_length'  => 'Minimal karakter 3',
                    'alpha_space' => 'Nama harus huruf',
                ],
            ],
            'hp' => [
                'label' => 'No HP',
                'rules' => 'required|numeric|min_length[10]|max_length[13]',
                'errors' => [
                    'required'   => 'No HP harus diisi',
                    'numeric'    => 'No HP harus angka',
                    'min_length' => 'No HP minimal 10 digit',
                    'max_length' => 'No HP maksimal 13 digit',
                ],
            ],
            'barang' => [
                'label' => 'Barang',
                'rules' => "required|in_list[$id_valid]",
                'errors' => [
                    'required' => 'Barang harus dipilih',
                    'in_list'  => 'Barang tidak ada di daftar',
                ],
            ],
            'jumlah' => [
                'label' => 'Jumlah',
                'rules' => 'required|is_natural_no_zero',
                'errors' => [
                    'required'         => 'Jumlah harus diisi',
                    'is_natural_no_zero' => 'Jumlah harus angka lebih dari 0',
                ],
            ],
            'kirim' => [
                'label' => 'Pengiriman',
                'rules' => 'required|in_list[reguler,kilat]',
                'errors' => [
                    'required' => 'Pengiriman harus dipilih',
                    'in_list'  => 'Pengiriman tidak dikenal',
                ],
            ],
        ];

        if (! $this->validate($aturan)) {
            return view('view-form-beli', ['barang' => $barang]);
        }

        $item   = $barang[$this->request->getPost('barang')];
        $jumlah = (int) $this->request->getPost('jumlah');
        $kirim  = $this->request->getPost('kirim');

        if ($jumlah > $item['stok']) {
            return view('view-form-beli', [
                'barang'     => $barang,
                'galat_stok' => 'Stok ' . $item['nama'] . ' hanya ' . $item['stok'],
            ]);
        }

        $subtotal = $item['harga'] * $jumlah;

        if ($subtotal >= 500000) {
            $persen = 10;
        } elseif ($subtotal >= 200000) {
            $persen = 5;
        } else {
            $persen = 0;
        }

        $diskon = $subtotal * $persen / 100;
        $ongkir = ($kirim === 'kilat') ? 30000 : 15000;
        $bayar  = $subtotal - $diskon;

        if ($bayar >= 300000) {
            $ongkir = 0;
            $ket_ongkir = 'Gratis ongkir';
        } else {
            $ket_ongkir = 'Ongkir ' . $kirim;
        }

        $data = [
            'pembeli'    => $this->request->getPost('pembeli'),
            'hp'         => $this->request->getPost('hp'),
            'barang'     => $item['nama'],
            'penjual'    => $item['penjual'],
            'harga'      => $item['harga'],
            'jumlah'     => $jumlah,
            'subtotal'   => $subtotal,
            'persen'     => $persen,
            'diskon'     => $diskon,
            'ket_ongkir' => $ket_ongkir,
            'ongkir'     => $ongkir,
            'total'      => $bayar + $ongkir,
        ];

        return view('view-tampil-beli', $data);
    }
}
