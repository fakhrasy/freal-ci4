<?= view('bagian/atas', ['judul' => 'Nota Pembelian', 'aktif' => 'beli']) ?>
<table>
  <tr>
    <th class="judul" colspan="2">NOTA PEMBELIAN</th>
  </tr>
  <tr><td class="label">Nama pembeli</td><td><?= esc($pembeli) ?></td></tr>
  <tr><td class="label">No HP</td><td><?= esc($hp) ?></td></tr>
  <tr><td class="label">Barang</td><td><?= esc($barang) ?> (<?= esc($penjual) ?>)</td></tr>
  <tr><td class="label">Harga satuan</td><td><?= rupiah($harga) ?></td></tr>
  <tr><td class="label">Jumlah</td><td><?= $jumlah ?></td></tr>
  <tr><td class="label">Subtotal</td><td><?= rupiah($subtotal) ?></td></tr>
  <tr><td class="label">Diskon <?= $persen ?>%</td><td><?= rupiah($diskon) ?></td></tr>
  <tr><td class="label"><?= esc($ket_ongkir) ?></td><td><?= rupiah($ongkir) ?></td></tr>
  <tr><td class="label"><strong>Total bayar</strong></td><td><strong><?= rupiah($total) ?></strong></td></tr>
  <tr>
    <td class="tengah" colspan="2"><a class="tombol" href="<?= base_url('beli') ?>">Beli barang lain</a></td>
  </tr>
</table>
<?= view('bagian/bawah') ?>
