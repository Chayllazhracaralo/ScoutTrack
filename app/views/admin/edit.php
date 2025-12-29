<div class="form-container">
    <div class="form-box">
        <h2>Edit User</h2>

        <form action="index.php?url=admin/update/<?= $data['user']['IdUser'] ?>" method="POST">

            <div class="form-field">
                <label>Username</label>
                <input type="text" name="Username" value="<?= $data['user']['Username'] ?>" required>
            </div>

            <div class="form-field">
                <label>Role</label>
                <select name="Role" required>
                    <option value="admin" <?= $data['user']['Role']=='admin'?'selected':'' ?>>Admin</option>
                    <option value="pembina" <?= $data['user']['Role']=='pembina'?'selected':'' ?>>Pembina</option>
                </select>
            </div>

            <div class="form-field">
                <label>Password Baru (opsional)</label>
                <input type="password" name="Password">
            </div>

            <button type="submit" class="btn-save">Simpan Perubahan</button>
            <a href="index.php?url=admin/index" class="btn-cancel">Batal</a>

        </form>
    </div>
</div>
