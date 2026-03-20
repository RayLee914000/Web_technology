<?php
header("content-type:image/png");
$img = imagecreate(23,23);
imagecolorallocate($img,245,245,245);
imagestring($img,8,7,5,$_GET['val'],imagecolorallocate($img,0,0,0));
imagepng($img);