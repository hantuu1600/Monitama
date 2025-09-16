<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
</head>

<body>
    <h1>Halaman Login</h1>
    <?php if (session()->getFlashdata('msg')): ?>
        <div style="color: red;"><?= session()->getFlashdata('msg') ?></div>
    <?php endif; ?>
    <form action="/login" method="post">
        <label for="email">Email</label><br>
        <input type="email" name="email" required><br><br>
        <label for="password">Password</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>

</html>