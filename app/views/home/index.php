<div class="main-container">

    <!-- ASIDE -->
    <aside class="sidebar" id="sidebar">
        <h2>Menu</h2>
        <a href="index.php?url=home/index&tab=informasi">Informasi</a>
        <a href="index.php?url=home/index&tab=kegiatan">Kegiatan</a>
        <a href="index.php?url=home/index&tab=prestasi">Prestasi</a>
    </aside>

    <!-- CONTENT -->
    <section class="content-box">

        <?php if ($tab === 'informasi'): ?>
            <h2>Informasi</h2>

            <?php if ($informasi && $informasi->num_rows > 0): ?>
                <?php while ($i = $informasi->fetch_assoc()): ?>
                    <article style="margin-bottom:20px;">
                        <h3><?= htmlentities($i['judul']) ?></h3>
                        <p><?= nl2br(htmlentities($i['deskripsi'])) ?></p>
                    </article>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Belum ada informasi yang tersedia.</p>
            <?php endif; ?>

        <?php elseif ($tab === 'kegiatan'): ?>
            <h2>Daftar Kegiatan</h2>

            <?php if ($kegiatan && $kegiatan->num_rows > 0): ?>
                <ul>
                    <?php while ($k = $kegiatan->fetch_assoc()): ?>
                        <li style="margin-bottom:12px;">
                            <strong><?= htmlentities($k['NamaKegiatan']) ?></strong><br>
                            <small><?= htmlentities($k['HariTanggal']) ?></small>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>Belum ada kegiatan yang terdaftar.</p>
            <?php endif; ?>

        <?php elseif ($tab === 'prestasi'): ?>
            <h2>Prestasi</h2>

            <?php if ($prestasi && $prestasi->num_rows > 0): ?>
                <ul>
                    <?php while ($p = $prestasi->fetch_assoc()): ?>
                        <li style="margin-bottom:12px;">
                            <strong><?= htmlentities($p['nama_prestasi']) ?></strong><br>
                            <small>
                                <?= htmlentities($p['nama_sekolah']) ?> (<?= htmlentities($p['tahun']) ?>)
                            </small>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>Belum ada data prestasi.</p>
            <?php endif; ?>

        <?php endif; ?>

    </section>

</div>
