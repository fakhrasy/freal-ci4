<?= view('bagian/atas', ['judul' => 'Jual Barang', 'aktif' => 'jual']) ?>
<form action="<?= base_url('jual/cetak') ?>" method="post">
<?= csrf_field() ?>
<table>
  <tr>
    <th class="judul" colspan="3">FORM JUAL BARANG</th>
  </tr>
  <tr>
    <td class="label"><label for="penjual">Nama penjual</label></td>
    <td class="titik">:</td>
    <td><input type="text" id="penjual" name="penjual" value="<?= set_value('penjual') ?>" placeholder="Nama Anda"></td>
  </tr>
  <?= galat('penjual') ?>
  <tr>
    <td class="label"><label for="barang">Nama barang</label></td>
    <td class="titik">:</td>
    <td><input type="text" id="barang" name="barang" value="<?= set_value('barang') ?>" placeholder="Nama barang"></td>
  </tr>
  <?= galat('barang') ?>
  <tr>
    <td class="label"><label for="kategori">Kategori</label></td>
    <td class="titik">:</td>
    <td>
      <select id="kategori" name="kategori">
        <option value="">Pilih kategori</option>
        <?php foreach (['Fashion', 'Elektronik', 'Buku', 'Lainnya'] as $k): ?>
        <option value="<?= $k ?>" <?= set_select('kategori', $k) ?>><?= $k ?></option>
        <?php endforeach; ?>
      </select>
    </td>
  </tr>
  <?= galat('kategori') ?>
  <tr>
    <td class="label"><label for="harga">Harga (Rp)</label></td>
    <td class="titik">:</td>
    <td><input type="text" id="harga" name="harga" value="<?= set_value('harga') ?>" placeholder="Harga satuan"></td>
  </tr>
  <?= galat('harga') ?>
  <tr>
    <td class="label"><label for="stok">Stok</label></td>
    <td class="titik">:</td>
    <td><input type="text" id="stok" name="stok" value="<?= set_value('stok') ?>" placeholder="Jumlah stok"></td>
  </tr>
  <?= galat('stok') ?>
  <tr>
    <td class="label">Kondisi</td>
    <td class="titik">:</td>
    <td>
      <label class="pilih"><input type="radio" name="kondisi" value="Baru" <?= set_radio('kondisi', 'Baru', true) ?>>Baru</label>
      <label class="pilih"><input type="radio" name="kondisi" value="Bekas" <?= set_radio('kondisi', 'Bekas') ?>>Bekas</label>
    </td>
  </tr>
  <?= galat('kondisi') ?>
  <tr>
    <td class="tengah" colspan="3"><button type="submit">Pasang barang</button></td>
  </tr>
</table>
</form>
<p class="catatan">Biaya layanan FReal: 1% untuk harga di bawah Rp 100.000, 2% untuk Rp 100.000 ke atas, 3% untuk Rp 500.000 ke atas.</p>
<?= view('bagian/bawah') ?>
