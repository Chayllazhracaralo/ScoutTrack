<div class="form-container">
    <div class="form-box">
        <h2>Tambah Kegiatan</h2>

        <form action="index.php?url=kegiatan/simpan" method="POST" enctype="multipart/form-data">

            <div class="form-field">
                <label>Hari & Tanggal</label>
                <input type="date" name="HariTanggal" required>
            </div>

            <div class="form-field">
                <label>Nama Kegiatan</label>
                <input type="text" name="NamaKegiatan" required>
            </div>

            <div class="form-field">
                <label>Materi</label>
                <input type="text" name="Materi" required>
            </div>

            <div class="form-field">
                <label>Jumlah Peserta</label>
                <input type="number" name="JumlahPeserta" required>
            </div>

            <div class="form-field">
                <label>Kendala & Solusi</label><br>
                <textarea name="KendalaSolusi"></textarea>
            </div>

            <div class="form-field">
                <label>Foto</label>
                <input type="file" name="Foto">
            </div>

            <button type="submit" class="btn-save">Simpan</button>
            <a href="index.php?url=kegiatan/index" class="btn-cancel">Batal</a>
        </form>
    </div>
</div>
