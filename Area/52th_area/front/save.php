<?php
    include("../link.php");
    $start = $_GET["start"];
    $end = $_GET["end"];
    $id = $_GET["id"];
    $sql = "UPDATE `work` SET `start`='$start',`end`='$end' WHERE `id` = '$id'";
    $link -> query($sql);
?>