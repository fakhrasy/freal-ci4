<?php

namespace App\Controllers;

class Jual extends BaseController
{
    protected $helpers = ['form', 'url', 'katalog'];

    public function index()
    {
        return view('view-form-jual');
    }

    public function cetak()
    {
        $aturan = [
            'penjual' => [
                'label' => 'Nama penjual',
                'rules' => 'required|min_length[3]|alpha_space',
                'errors' => [
                    'required'   => 'Nama penjual harus diisi',
                    'min_length' => 'Minimal karakter 3',
                    'alpha_space' => 'Nama harus huruf',
                ],
            ],
            'barang' => [
                'label' => 'Nama barang',
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Nama barang harus diisi',
                    'min_length' => 'Minimal karakter 3',
                ],
            ],
            'kategori' => [
                'label' => 'Kategori',
                'rules' => 'required|in_list[Fashion,Elektronik,Buku,Lainnya]',
                'errors' => [
                    'required' => 'Kategori harus dipilih',
                    'in_list'  => 'Kategori tidak dikenal',
                ],
            ],
            'harga' => [
                'label' => 'Harga',
                'rules' => 'required|is_natural_no_zero',
                'errors' => [
                    'required'         => 'Harga harus diisi',
                    'is_natural_no_zero' => 'Harga harus angka lebih dari 0',
                ],
            ],
            'stok' => [
                'label' => 'Stok',
                'rules' => 'required|is_natural_no_zero',
                'errors' => [
                    'required'         => 'Stok harus diisi',
                    'is_natural_no_zero' => 'Stok harus angka lebih dari 0',
                ],
            ],
            'kondisi' => [
                'label' => 'Kondisi',
                'rules' => 'required|in_list[Baru,Bekas]',
                'errors' => [
                    'required' => 'Kondisi harus dipilih',
                    'in_list'  => 'Kondisi tidak dikenal',
                ],
            ],
        ];

        if (! $this->validate($aturan)) {
            return view('view-form-jual');
        }

        $data = [
            'penjual'  => $this->request->getPost('penjual'),
            'barang'   => $this->request->getPost('barang'),
            'kategori' => $this->request->getPost('kategori'),
            'harga'    => (int) $this->request->getPost('harga'),
            'stok'     => (int) $this->request->getPost('stok'),
            'kondisi'  => $this->request->getPost('kondisi'),
        ];

        if ($data['harga'] >= 500000) {
            $persen = 3;
        } elseif ($data['harga'] >= 100000) {
            $persen = 2;
        } else {
            $persen = 1;
        }

        $data['persen'] = $persen;
        $data['biaya']  = $data['harga'] * $persen / 100;
        $data['bersih'] = $data['harga'] - $data['biaya'];

        $dagangan = session()->get('dagangan') ?? [];
        $id = 'J' . (count($dagangan) + 1);
        $dagangan[$id] = [
            'nama'    => $data['barang'],
            'harga'   => $data['harga'],
            'stok'    => $data['stok'],
            'penjual' => $data['penjual'],
        ];
        session()->set('dagangan', $dagangan);

        return view('view-tampil-jual', $data);
    }
}
