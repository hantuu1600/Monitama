<?= csrf_field() ?>
<label for="username">Username</label><br>
<input type="text" id="username" name="username" value="<?= old('username', $user['username'] ?? '') ?>" required style="width: 300px; padding: 5px;"><br><br>

<label for="email">Email</label><br>
<input type="email" id="email" name="email" value="<?= old('email', $user['email'] ?? '') ?>" required style="width: 300px; padding: 5px;"><br><br>

<label for="password">Password</label><br>
<input type="password" id="password" name="password" style="width: 300px; padding: 5px;">
<?php if (isset($user['id'])): ?>
    <br><small style="color: #666;"><i>Kosongkan jika tidak ingin mengubah password.</i></small>
<?php endif; ?>
<br><br>

<label for="role">Role</label><br>
<select name="role" id="role" required style="width: 314px; padding: 5px;">
    <option value="">Pilih Role</option>
    <option value="admin" <?= (old('role', $user['role'] ?? '') == 'admin') ? 'selected' : '' ?>>Admin</option>
    <option value="approval" <?= (old('role', $user['role'] ?? '') == 'approval') ? 'selected' : '' ?>>User Approval</option>
    <option value="unit" <?= (old('role', $user['role'] ?? '') == 'unit') ? 'selected' : '' ?>>User Unit</option>
</select><br><br>

<label for="unit_name">Nama Unit / OPD</label><br>
<select name="unit_name" id="unit_name" style="width: 314px; padding: 5px;">
    <option value="">Pilih Unit</option>
    <?php if (!empty($units)): ?>
        <?php foreach ($units as $unit): ?>
            <option value="<?= esc($unit['nama_unit']) ?>" <?= (old('unit_name', $user['unit_name'] ?? '') == $unit['nama_unit']) ? 'selected' : '' ?>>
                <?= esc($unit['nama_unit']) ?>
            </option>
        <?php endforeach; ?>
    <?php endif; ?>
</select><br>
<small style="color: #666;"><i>*Wajib diisi jika rolenya adalah 'unit'.</i></small>
<br><br>

<button type="submit" style="padding: 10px 15px;">Simpan</button>
<a href="/admin/users" style="text-decoration: none; margin-left: 10px; padding: 10px 15px; background-color: #6c757d; color: white; border-radius: 3px;">Batal</a>