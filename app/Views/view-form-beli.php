<?= view('bagian/atas', ['judul' => 'Beli Barang', 'aktif' => 'beli']) ?>
<?php if (! empty($galat_stok)): ?>
<div class="galat-kotak" role="alert"><?= esc($galat_stok) ?></div>
<?php endif; ?>
<form action="<?= base_url('beli/cetak') ?>" method="post">
<?= csrf_field() ?>
<table>
  <tr>
    <th class="judul" colspan="3">FORM BELI BARANG</th>
  </tr>
  <tr>
    <td class="label"><label for="pembeli">Nama pembeli</label></td>
    <td class="titik">:</td>
    <td><input type="text" id="pembeli" name="pembeli" value="<?= set_value('pembeli') ?>" placeholder="Nama Anda"></td>
  </tr>
  <?= galat('pembeli') ?>
  <tr>
    <td class="label"><label for="hp">No HP</label></td>
    <td class="titik">:</td>
    <td><input type="text" id="hp" name="hp" value="<?= set_value('hp') ?>" placeholder="08xxxxxxxxxx"></td>
  </tr>
  <?= galat('hp') ?>
  <tr>
    <td class="label"><label for="barang">Pilih barang</label></td>
    <td class="titik">:</td>
    <td>
      <select id="barang" name="barang">
        <option value="">Pilih barang</option>
        <?php foreach ($barang as $id => $b): ?>
        <option value="<?= esc($id) ?>" <?= set_select('barang', $id) ?>><?= esc($b['nama']) ?> (<?= rupiah($b['harga']) ?>, stok <?= $b['stok'] ?>)</option>
        <?php endforeach; ?>
      </select>
    </td>
  </tr>
  <?= galat('barang') ?>
  <tr>
    <td class="label"><label for="jumlah">Jumlah</label></td>
    <td class="titik">:</td>
    <td><input type="text" id="jumlah" name="jumlah" value="<?= set_value('jumlah') ?>" placeholder="Jumlah beli"></td>
  </tr>
  <?= galat('jumlah') ?>
  <tr>
    <td class="label">Pengiriman</td>
    <td class="titik">:</td>
    <td>
      <label class="pilih"><input type="radio" name="kirim" value="reguler" <?= set_radio('kirim', 'reguler', true) ?>>Reguler (Rp 15.000)</label>
      <label class="pilih"><input type="radio" name="kirim" value="kilat" <?= set_radio('kirim', 'kilat') ?>>Kilat (Rp 30.000)</label>
    </td>
  </tr>
  <?= galat('kirim') ?>
  <tr>
    <td class="tengah" colspan="3"><button type="submit">Beli sekarang</button></td>
  </tr>
</table>
</form>
<p class="catatan">Diskon 5% untuk belanja Rp 200.000 ke atas, 10% untuk Rp 500.000 ke atas. Gratis ongkir untuk bayar Rp 300.000 ke atas.</p>
<?= view('bagian/bawah') ?>
