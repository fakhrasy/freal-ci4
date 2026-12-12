<?= view('bagian/atas', ['judul' => 'Barang Terpasang', 'aktif' => 'jual']) ?>
<table>
  <tr>
    <th class="judul" colspan="2">BARANG BERHASIL DIPASANG</th>
  </tr>
  <tr><td class="label">Nama penjual</td><td><?= esc($penjual) ?></td></tr>
  <tr><td class="label">Nama barang</td><td><?= esc($barang) ?></td></tr>
  <tr><td class="label">Kategori</td><td><?= esc($kategori) ?></td></tr>
  <tr><td class="label">Kondisi</td><td><?= esc($kondisi) ?></td></tr>
  <tr><td class="label">Harga</td><td><?= rupiah($harga) ?></td></tr>
  <tr><td class="label">Stok</td><td><?= $stok ?></td></tr>
  <tr><td class="label">Biaya layanan <?= $persen ?>%</td><td><?= rupiah($biaya) ?></td></tr>
  <tr><td class="label"><strong>Diterima per barang</strong></td><td><strong><?= rupiah($bersih) ?></strong></td></tr>
  <tr>
    <td class="tengah" colspan="2">
      <a class="tombol" href="<?= base_url('beli') ?>">Lihat di halaman beli</a>
      <a class="tombol sekunder" href="<?= base_url('jual') ?>">Jual barang lagi</a>
    </td>
  </tr>
</table>
<?= view('bagian/bawah') ?>
