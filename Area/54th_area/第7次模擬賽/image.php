<?php
header("content-type:image-png");
$img = imagecreate(15,15);
imagecolorallocate($img, 245, 245, 245);
imagestring($img, 8 ,4, 0, $_GET['val'], imagecolorallocate($img, 0, 0, 0));
imagepng($img);