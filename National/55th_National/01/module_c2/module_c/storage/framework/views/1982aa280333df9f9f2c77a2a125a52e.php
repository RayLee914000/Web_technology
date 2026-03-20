<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>folder</h1>
    <ul>
        <?php $__currentLoopData = $data['folder']??[]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a href="<?php echo e($item['path']); ?>"><?php echo e($item['name']); ?></a></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $data['file']??[]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(!$item['draft'] && strtotime($item['date']) > strtotime(date('Y-m-d'))): ?>
                <li><a href="<?php echo e($item['url']); ?>"><?php echo e($item['name']); ?></a></li>
                <?php if(isset($item['summary'])): ?>
                    <p><?php echo e($item['summary']); ?></p>
                <?php endif; ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</body>
</html>
<?php /**PATH D:\xampp\htdocs\55th_National\module_c\resources\views/folder.blade.php ENDPATH**/ ?>