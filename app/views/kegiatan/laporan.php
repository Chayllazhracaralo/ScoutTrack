<div class="table-box">
    <h2>Laporan Kegiatan</h2>

    <!-- FORM FILTER TANGGAL -->
    <form method="post" action="index.php?url=kegiatan/preview">
        <div class="form-field">
            <label>Tanggal Awal</label>
            <input type="date" name="tgl_awal" value="<?= $awal ?? '' ?>" required>
        </div>

        <div class="form-field">
            <label>Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" value="<?= $akhir ?? '' ?>" required>
        </div>

        <button type="submit" class="btn-save">Preview</button>
    </form>

    <?php if (!empty($awal) && !empty($akhir)): ?>

        <!-- BUTTON EXPORT PDF -->
        <form method="post" action="index.php?url=kegiatan/exportPdf" target="_blank">
            <input type="hidden" name="tgl_awal" value="<?= $awal ?>">
            <input type="hidden" name="tgl_akhir" value="<?= $akhir ?>">
            <button type="submit" class="btn-add" style="margin-top:10px;">
                📄 Export PDF
            </button>
        </form>

        <!-- TABLE PREVIEW -->
        <table style="margin-top:20px;">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Kegiatan</th>
                    <th>Materi</th>
                    <th>Peserta</th>
                    <th>Kendala & Solusi</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>

            <?php
            // ================================
            // LOOP TANGGAL (PAKAI TIMESTAMP)
            // ================================
            $tglAwal  = strtotime($awal);
            $tglAkhir = strtotime($akhir);

            while ($tglAwal <= $tglAkhir):

                $tgl = date('Y-m-d', $tglAwal);

                if (isset($kegiatanByTanggal[$tgl])):
                    foreach ($kegiatanByTanggal[$tgl] as $k):
            ?>
                <tr>
                    <td><?= $tgl ?></td>
                    <td><?= htmlentities($k['NamaKegiatan']) ?></td>
                    <td><?= $k['Materi'] ?></td>
                    <td><?= htmlentities($k['JumlahPeserta']) ?></td>
                    <td><?= $k['KendalaSolusi'] ?></td>
                    <td>
                        <?php if (!empty($k['Foto'])): ?>
                            <img src="../public/uploads/<?= $k['Foto'] ?>" width="80">
                        <?php endif; ?>
                    </td>
                </tr>
            <?php
                    endforeach;
                else:
            ?>
                <tr>
                    <td><?= $tgl ?></td>
                    <td colspan="4" style="text-align:center;">
                        Tidak ada kegiatan
                    </td>
                </tr>
            <?php
                endif;

                // TAMBAH 1 HARI (TIMESTAMP)
                $tglAwal = strtotime('+1 day', $tglAwal);

            endwhile;
            ?>

            </tbody>
        </table>

    <?php else: ?>
        <p style="margin-top:20px;">
            Silakan pilih rentang tanggal untuk menampilkan laporan kegiatan.
        </p>
    <?php endif; ?>
</div>
