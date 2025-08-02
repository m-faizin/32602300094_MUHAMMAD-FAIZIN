<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<main>
    <div class="title">
        <h1>Data Mahasiswa</h1>
        <a href="crud/tambah"><button>Tambah Data</button></a>
    </div>
    <div class="table">
    <table border="1" cellspacing="0" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Prodi</th>
            <th>Universitas</th>
            <th>No HP</th>
            <th>Action</th>
        </tr>
        <?php if (empty($mahasiswa)) : ?>
            <tr>
                <td colspan="7">Tidak ada data</td>
            </tr>
        <?php else : ?>
            <?php $i = 1; ?>
            <?php foreach ($mahasiswa as $a) : ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($a['nama']) ?></td>
                    <td><?= esc($a['nim']) ?></td>
                    <td><?= esc($a['prodi']) ?></td>
                    <td><?= esc($a['universitas']) ?></td>
                    <td><?= esc($a['no_hp']) ?></td>
                    <td class="action">
                        <a href="crud/hapus/<?= $a['nim']; ?>"><button class
                        ="btn-delete" onclick="return confirm
                        ('Are you sure to delete nim <?= $a['nim'] ?> ?')">
                        Delete</button></a>
                        <a href="crud/edit/<?= $a['nim']; ?>"><button class="btn-update">Update</button></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>
</main>
<?= $this->endSection(); ?>
