<!DOCTYPE html>
<html>

<head>
    <title>Tambah Data Harga Baru</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
</head>

<body>
    <h1>Form Input Harga Satuan Baru</h1>
    <form action="/unit/harga/store" method="post">
        <?= csrf_field() ?>

        <label for="nomenklatur">Nama Barang/Kegiatan</label><br>
        <input type="text" name="nomenklatur" required><br><br>

        <label for="satuan">Satuan</label><br>
        <input type="text" name="satuan" required><br><br>

        <label for="harga_satuan">Harga Satuan</label><br>
        <input type="number" name="harga_satuan" step="0.01" required><br><br>

        <label for="sumber_data_harga">Sumber Data Harga</label><br>
        <input type="text" name="sumber_data_harga"><br><br>

        <label for="bulan">Bulan</label><br>
        <input type="text" name="bulan" required><br><br>

        <label for="tahun">Tahun</label><br>
        <input type="number" name="tahun" required><br><br>

        <button type="submit">Simpan</button>
        <a href="/unit/dashboard">Batal</a>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
</body>

</html>