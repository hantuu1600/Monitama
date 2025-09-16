<!DOCTYPE html>
<html>

<head>
    <title>Manajemen User</title>
</head>

<body>
    <h1>Daftar User</h1>
    <a href="/admin/users/create">Tambah User Baru</a>
    <br><br>
    <?php if (session()->getFlashdata('message')): ?>
        <div style="color: green;"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= $user['username'] ?></td>
                <td><?= $user['email'] ?></td>
                <td><?= $user['role'] ?></td>
                <td>
                    <a href="/admin/users/edit/<?= $user['id'] ?>">Edit</a>
                    <a href="/admin/users/delete/<?= $user['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="/logout">Logout</a>
</body>

</html>