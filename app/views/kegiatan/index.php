<div class="table-box">
    <h2>Daftar Kegiatan</h2>

    <?php if ($_SESSION['user']['Role'] === 'pembina'): ?>
        <a href="index.php?url=kegiatan/tambah" class="btn-add">+ Tambah Kegiatan</a>
    <?php endif; ?>
        <a href="index.php?url=kegiatan/laporan" class="btn-add">
        📄 Preview / Export Laporan
        </a>
        
    <div class="table-responsive">    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Pembina</th>
                <th>Tanggal</th>
                <th>Nama Kegiatan</th>
                <th>Materi</th>
                <th>Peserta</th>
                <th>Kendala & Solusi</th>
                <th>Foto</th>
                <?php if ($_SESSION['user']['Role'] === 'pembina'): ?>
                    <th>Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>

        <?php while ($k = $kegiatan->fetch_assoc()): ?>
            <tr>
                <td><?= $k['IdKegiatan'] ?></td>
                <td><?= htmlentities($k['Username']) ?></td>
                <td><?= $k['HariTanggal'] ?></td>
                <td><?= htmlentities($k['NamaKegiatan']) ?></td>
                <td><?= htmlentities($k['Materi']) ?></td>
                <td><?= $k['JumlahPeserta'] ?></td>
                <td><?= htmlentities($k['KendalaSolusi']) ?></td>
                <td>
                    <?php if ($k['Foto']): ?>
                        <img src="../public/uploads/<?= $k['Foto'] ?>" width="70">
                    <?php endif; ?>
                </td>

                <?php if ($_SESSION['user']['Role'] === 'pembina'): ?>
                    <td>
                        <a class="btn-edit" href="index.php?url=kegiatan/edit/<?= $k['IdKegiatan'] ?>"title="Edit">✏️</a>
                        <a class="btn-delete" href="index.php?url=kegiatan/hapus/<?= $k['IdKegiatan'] ?>"title="Hapus">🗑️</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>

        </tbody>
    </table>
</div>
