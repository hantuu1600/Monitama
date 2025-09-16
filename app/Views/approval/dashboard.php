<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Approval</title>
    <style>
        .btn {
            padding: 5px 10px;
            cursor: pointer;
            border: none;
        }

        .approve {
            background-color: #28a745;
            color: white;
        }

        .reject {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>

<body>
    <h1>Selamat Datang, <?= session()->get('username') ?>!</h1>
    <p>Berikut adalah data yang memerlukan persetujuan Anda.</p>
    <a href="/logout">Logout</a>
    <hr>

    <?php if (session()->getFlashdata('message')): ?>
        <div style="color: green;"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>

    <h3>Data Menunggu Persetujuan</h3>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Nomenklatur</th>
                <th>Harga Satuan</th>
                <th>Unit Pengusul</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pending_list as $item): ?>
                <tr>
                    <td><?= esc($item['nomenklatur']) ?></td>
                    <td>Rp <?= number_format($item['harga_satuan'], 2, ',', '.') ?></td>
                    <td><?= esc($item['unit']) ?></td>
                    <td style="display: flex; gap: 5px;">
                        <form action="/approval/approve/<?= $item['id'] ?>" method="post" onsubmit="return confirm('Anda yakin ingin menyetujui data ini?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn approve">Terima</button>
                        </form>
                        <form action="/approval/reject/<?= $item['id'] ?>" method="post" onsubmit="return confirm('Anda yakin ingin menolak data ini?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn reject">Tolak</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($pending_list)): ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Tidak ada data yang menunggu persetujuan.</td>
                </tr>
            <?php endif; ?>
        </tbody>

    </table>

    <br>

    <h3>Riwayat Persetujuan</h3>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Nomenklatur</th>
                <th>Harga Satuan</th>
                <th>Unit Pengusul</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($history_list as $item): ?>
                <tr>
                    <td><?= esc($item['nomenklatur']) ?></td>
                    <td>Rp <?= number_format($item['harga_satuan'], 2, ',', '.') ?></td>
                    <td><?= esc($item['unit']) ?></td>
                    <td>
                        <?php
                        $status = $item['status_approval'];
                        $color = ($status == 'approved') ? 'green' : 'red';
                        ?>
                        <b style="color: <?= $color; ?>;"><?= ucfirst($status) ?></b>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($history_list)): ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada riwayat persetujuan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>

</html>
</body>

</html>