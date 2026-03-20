<?php
    $value = $_GET["value"];
    header("content-type:image/png");
    $img = imagecreate(15,15);
    imagecolorallocate($img,245,245,245);
    imagestring($img,3,5,0,$value,imagecolorallocate($img,0,0,0));
    imagepng($img);
?>