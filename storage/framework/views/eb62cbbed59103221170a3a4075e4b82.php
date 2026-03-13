<!-- resources/views/matkul/edit.blade.php -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Mata Kuliah</title>
</head>

<body>
    <h1>Edit Mata Kuliah</h1>

    <form action="<?php echo e(route('matkul.update', $matkul->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        
        <div>
            <label for="kode">Kode: </label>
            <input type="text" name="kode" id="kode" value="<?php echo e(old('kode', $matkul->kode)); ?>" required>
            <?php $__errorArgs = ['kode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span style="color: red"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label for="nama">Nama Mata Kuliah: </label>
            <input type="text" name="nama" id="nama" value="<?php echo e(old('nama', $matkul->nama)); ?>" required>
            <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span style="color: red"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label for="jurusan">Jurusan: </label>
            <input type="text" name="jurusan" id="jurusan" value="<?php echo e(old('jurusan', $matkul->jurusan)); ?>" required>
            <?php $__errorArgs = ['jurusan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span style="color: red"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit">Update</button>
            <a href="<?php echo e(route('matkul.index')); ?>"><button type="button">Batal</button></a>
        </div>
    </form>

    <?php if(session('success')): ?>
        <p style="color: green"><?php echo e(session('success')); ?></p>
    <?php endif; ?>
</body>

</html><?php /**PATH C:\laragon\www\kampus-app\resources\views/matkul/edit.blade.php ENDPATH**/ ?>