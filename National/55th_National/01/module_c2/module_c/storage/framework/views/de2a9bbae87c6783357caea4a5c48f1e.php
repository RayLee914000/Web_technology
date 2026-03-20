<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo e(asset('public/file.css')); ?>">
</head>
<body>
    <img class="back" src="<?php echo e($data['cover']); ?>" alt="picture">
    <p class="title"><?php echo e($data['title']); ?></p>
    <div>
        <div class="content">
            <?php $__currentLoopData = $data['body']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    echo $item
                ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="data">
            <p>Date:<?php echo e($data['date']); ?></p>
            <p>
                tags:
                <?php $__currentLoopData = $data['tags']??[]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(asset('tags/' . $item)); ?>"><?php echo e($item); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </p>
            <p>Draft: false</p>
        </div>
    </div>

</body>
</html>
<?php /**PATH /var/www/html/web02/02/module_c/resources/views/file.blade.php ENDPATH**/ ?>