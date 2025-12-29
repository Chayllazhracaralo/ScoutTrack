<div class="form-container">
    <div class="form-box">
        <h2>Tambah User</h2>

        <form action="index.php?url=admin/create/" method="POST">

            <div class="form-field">
                <label>Username</label>
                <input type="text" name="Username" required>
            </div>

            <div class="form-field">
                <label>Role</label>
                <select name="Role" required>
                    <option value="admin">Admin</option>
                    <option value="pembina">Pembina</option>
                </select>
            </div>

            <div class="form-field">
                <label>Password</label>
                <input type="password" name="Password" required>
            </div>

            <button type="submit" class="btn-save">Simpan</button>
            <a href="index.php?url=admin/index" class="btn-cancel">Batal</a>

        </form>
    </div>
</div>
