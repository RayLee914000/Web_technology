<?php
header("content-type:image-png");
$image = imagecreate(15,15);
imagecolorallocate($image,245,245,245);
imagestring($image,8,4,0,$_GET['val'],imagecolorallocate($image,0,0,0));
imagepng($image);