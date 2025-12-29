<div class="login-container">
    <form action="index.php?url=login/auth" method="POST" class="login-box">

        <h2>Login ScoutTrack</h2>
        <p class="login-sub">Masukkan username dan password Anda</p>

        <?php if (!empty($data['error'])): ?>
            <div class="login-error"><?= $data['error'] ?></div>
        <?php endif; ?>

        <div class="login-field">
            <label>Username</label>
            <input type="text" name="Username" required>
        </div>

        <div class="login-field">
            <label>Password</label>
            <input type="password" name="Password" required>
        </div>

        <button type="submit" class="login-btn">Login</button>

    </form>
</div>
