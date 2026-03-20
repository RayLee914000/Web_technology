<?php
header("content-type:image/png");
$img = imagecreate(25,25);
imagecolorallocate($img ,245,245,245);
imagestring($img,8,9,5, $_GET['val'], imagecolorallocate($img,0,0,0));
imagepng($img);