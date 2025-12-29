<div class="form-container">
    <div class="form-box">
        <h2>Edit Kegiatan</h2>

        <form action="index.php?url=kegiatan/update/<?= $kegiatan['IdKegiatan'] ?>" 
              method="POST" 
              enctype="multipart/form-data">

            <div class="form-field">
                <label>Hari & Tanggal</label><br>
                <input type="date" name="HariTanggal" value="<?= $kegiatan['HariTanggal'] ?>" required>
            </div>

            <div class="form-field">
                <label>Nama Kegiatan</label><br>
                <input type="text" name="NamaKegiatan" value="<?= $kegiatan['NamaKegiatan'] ?>" required>
            </div>

            <div class="form-field">
                <label>Materi</label><br>
                <input type="text" name="Materi" value="<?= htmlentities($kegiatan['Materi']) ?>" required>
            </div>

            <div class="form-field">
                <label>Jumlah Peserta</label><br>
                <input type="number" name="JumlahPeserta" value="<?= $kegiatan['JumlahPeserta'] ?>" required>
            </div>

            <div class="form-field">
                <label>Kendala & Solusi</label><br>
                <textarea name="KendalaSolusi"><?= htmlentities($kegiatan['KendalaSolusi']) ?></textarea>
            </div>

            <div class="form-field">
                <label>Foto Baru (opsional)</label><br>
                <input type="file" name="Foto">
            </div>

            <?php if ($kegiatan['Foto']): ?>
                <img src="../public/uploads/<?= $kegiatan['Foto'] ?>" width="120"><br><br>
            <?php endif; ?>

            <button type="submit" class="btn-save">Simpan Perubahan</button>
            <a href="index.php?url=kegiatan/index" class="btn-cancel">Batal</a>

        </form>
    </div>
</div>
