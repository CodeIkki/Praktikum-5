<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>

<body>
    <h1>Daftar Mata Kuliah</h1>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $matkul; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <tr>
                    <td><?php echo e($mk->kode); ?></td>
                    <td><?php echo e($mk->nama); ?></td>
                    <td><?php echo e($mk->jurusan); ?></td>
                    <td>
                        <a href="<?php echo e(route('matkul.edit', $mk->id)); ?>">Edit</a>
                        <form action="<?php echo e(route('matkul.delete', $mk->id)); ?>" method="POST" style="display:inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="3">Belum ada data mata kuliah.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <form action="<?php echo e(route('matkul.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <label for="kode">Kode: </label>
        <input type="text" name="kode" id="kode">
        <label for="nama">Nama Mata Kuliah: </label>
        <input type="text" name="nama" id="nama">
        <label for="jurusan">Jurusan: </label>
        <input type="text" name="jurusan" id="jurusan">

        <button type="submit">Tambah</button>
    </form>
</body>

</html><?php /**PATH C:\laragon\www\kampus-app\resources\views/matkul/index.blade.php ENDPATH**/ ?>