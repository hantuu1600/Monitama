<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>

<body>

    <h1>Edit User: <?= esc($user['username']) ?></h1>

    <?php if (session()->getFlashdata('errors')): ?>
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px;">
            <b>Terjadi Kesalahan:</b>
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/admin/users/update/<?= $user['id'] ?>" method="post">

        <?= $this->include('admin/users/_form', ['user' => $user]) ?>

    </form>

</body>

</html>