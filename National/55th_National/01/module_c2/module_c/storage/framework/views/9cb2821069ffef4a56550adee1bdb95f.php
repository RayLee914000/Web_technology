<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo e(asset('public/folder.css')); ?>">
</head>
<body>
    <header></header>
    <h1>Listing Page Layout</h1>
    <div>
        <ul>
            <?php $__currentLoopData = $data['folder']??[]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e($item['path']); ?>"><?php echo e($item['name']); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $data['file']??[]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(!$item['draft'] && strcmp($item['date'], date('Y-m-d')) < 0): ?>
                    <li><a href="<?php echo e(asset("heritages") . '/' . $item['url']); ?>"><?php echo e($item['name']); ?></a></li>
                    <?php if(isset($item['summary'])): ?>
                        <p><?php echo e($item['summary']); ?></p>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

        <form class="search" action="<?php echo e(asset("search")); ?>">
            <p style="margin-right: 4px">Search </p>
            <input type="text" placeholder="KEYQORD" name="search">
            <button >Search</button>
        </form>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/web02/02/module_c/resources/views/folder.blade.php ENDPATH**/ ?>