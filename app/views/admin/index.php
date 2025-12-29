<div class="table-box">
    <h2>Daftar User</h2>    
    <a href="index.php?url=admin/tambah" class="btn-add">+ Tambah User</a>
    <table>
        <thead>
            <tr>
                <th>IdUser</th>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
             <tbody>
                <?php while ($u = $users->fetch_assoc()) : ?>
                
                <tr>
                    <td><?= $u['IdUser'] ?></td>
                    <td><?= htmlentities($u['Username']) ?></td>
                    <td><?= $u['Role'] ?></td>
                    <td class="table-actions">
                        <a class="btn-edit" href="index.php?url=admin/edit/<?= $u['IdUser'] ?>"title="Edit">✏️</a> 
                        <a class="btn-delete" href="index.php?url=admin/hapus/<?= $u['IdUser'] ?>" title="Hapus">🗑️</a>
                    </td>
                </tr>
            </tbody>
                <?php endwhile; ?>
            </table> 
            </div>