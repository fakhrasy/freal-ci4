<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($judul ?? 'FReal') ?> | FReal</title>
<style>
body{margin:0;font-family:Arial,Helvetica,sans-serif;font-size:16px;color:#1d2433;background:#f4f6fa}
header{background:#1c2f6b;color:#fff;padding:0 16px;display:flex;flex-wrap:wrap;align-items:center}
header .merek{font-size:22px;font-weight:bold;margin-right:24px;padding:12px 0;color:#fff;text-decoration:none}
header nav a{color:#fff;display:inline-block;padding:12px 14px;min-height:20px;text-decoration:none}
header nav a.aktif{border-bottom:4px solid #fff;font-weight:bold}
header nav a:hover{text-decoration:underline}
main{padding:24px 12px}
table{border-collapse:collapse;background:#fff;width:100%;max-width:600px;margin:0 auto;border:1px solid #9aa5bf}
td,th{border:1px solid #c9d0e0;padding:10px;text-align:left;vertical-align:middle}
th.judul{background:#1c2f6b;color:#fff;text-align:center;font-size:18px}
td.titik{width:12px;text-align:center}
td.label{width:34%}
input[type=text],input[type=number],select{width:100%;box-sizing:border-box;min-height:44px;padding:8px;font-size:16px;border:1px solid #5d6882;background:#fff;color:#1d2433}
label.pilih{display:inline-block;min-height:44px;line-height:44px;margin-right:16px}
input[type=radio]{width:20px;height:20px;vertical-align:middle;margin-right:6px}
button,a.tombol{display:inline-block;min-height:44px;padding:0 20px;font-size:16px;font-weight:bold;background:#b84f06;color:#fff;border:0;cursor:pointer;text-decoration:none;line-height:44px}
button:hover,a.tombol:hover{background:#9c4205}
a.tombol.sekunder{background:#fff;color:#1c2f6b;border:2px solid #1c2f6b;line-height:40px}
a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible{outline:3px solid #b84f06;outline-offset:2px}
td.galat{color:#a4001d;background:#fdecef;font-size:14px;padding:6px 10px}
td.tengah{text-align:center}
td.angka{text-align:right}
.catatan{max-width:600px;margin:12px auto 0;font-size:14px;color:#4d586d}
.galat-kotak{max-width:600px;margin:0 auto 12px;padding:10px;color:#a4001d;background:#fdecef;border:1px solid #a4001d}
</style>
</head>
<body>
<header>
  <a class="merek" href="<?= base_url('beli') ?>">FReal</a>
  <nav>
    <a href="<?= base_url('beli') ?>" <?= ($aktif ?? '') === 'beli' ? 'class="aktif"' : '' ?>>Beli barang</a>
    <a href="<?= base_url('jual') ?>" <?= ($aktif ?? '') === 'jual' ? 'class="aktif"' : '' ?>>Jual barang</a>
  </nav>
</header>
<main>
