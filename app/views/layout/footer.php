<footer class="footer">
    <div class="footer-left">
        <?php if (!empty($web['Instagram'])): ?>
            <a href="<?= $web['Instagram'] ?>" target="_blank">Instagram<br>@scoutprediksi</a>
        <?php endif; ?>
    </div>

    <div class="footer-center">
        &copy; <?= date('Y') ?> All rights reserved.
    </div>

    <div class="footer-right">
        <strong><?= $web['NamaWeb'] ?></strong><br>
        <?= $web['Slogan'] ?><br>
    </div>
</footer>
