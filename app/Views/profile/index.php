<!DOCTYPE html>
<html>

<head>
    <title>Profil Saya</title>
</head>

<body>
    <h1>Profil Saya</h1>
    <p><strong>Username:</strong> <?= esc($user['username']) ?></p>
    <p><strong>Email:</strong> <?= esc($user['email']) ?></p>
    <p><strong>Role:</strong> <?= esc($user['role']) ?></p>
    <hr>

    <h3>Ganti Password</h3>

    <?php if (session()->getFlashdata('message')): ?>
        <div style="color: green;"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div style="color: red;"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="/profile/update-password" method="post">
        <?= csrf_field() ?>
        <label for="old_password">Password Lama</label><br>
        <input type="password" name="old_password" required><br><br>

        <label for="new_password">Password Baru</label><br>
        <input type="password" name="new_password" required><br><br>

        <label for="confirm_password">Konfirmasi Password Baru</label><br>
        <input type="password" name="confirm_password" required><br><br>

        <button type="submit">Ubah Password</button>
    </form>
    <br>
    <a href="/logout">Logout</a>
</body>

</html>