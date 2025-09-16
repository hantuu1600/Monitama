<!DOCTYPE html>
<html>

<head>
    <title>Dashboard User Unit</title>
</head>

<body>
    <h1>Selamat Datang, <?= session()->get('username') ?>!</h1>
    <p>Ini adalah halaman dashboard Anda.</p>
    <a href="/unit/harga/new">Tambah Data Harga Baru</a>
    <a href="/logout">Logout</a>
    <hr>

    <h3>Riwayat Data yang Anda Input</h3>
    <table border="1">
        <tr>
            <th>Nomenklatur</th>
            <th>Harga Satuan</th>
            <th>Status</th>
        </tr>
        <?php foreach ($harga_list as $item): ?>
            <tr>
                <td><?= esc($item['nomenklatur']) ?></td>
                <td><?= number_format($item['harga_satuan'], 2, ',', '.') ?></td>
                <td><?= esc($item['status_approval']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <h3>Riwayat Data yang Anda Input</h3>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Nomenklatur</th>
                <th>Harga Satuan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($harga_list as $item): ?>
                <tr>
                    <td><?= esc($item['nomenklatur']) ?></td>
                    <td>Rp <?= number_format($item['harga_satuan'], 2, ',', '.') ?></td>
                    <td>
                        <?php
                        $status = $item['status_approval'];
                        $color = 'grey';
                        if ($status == 'approved') {
                            $color = 'green';
                        } elseif ($status == 'rejected') {
                            $color = 'red';
                        } elseif ($status == 'pending') {
                            $color = 'orange';
                        }
                        ?>
                        <b style="color: <?= $color; ?>;"><?= ucfirst($status) ?></b>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($harga_list)): ?>
                <tr>
                    <td colspan="3" style="text-align: center;">Anda belum menginput data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>