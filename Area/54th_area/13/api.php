<?php
include("pdo.php");
if(isset($_GET['get_room'])){
    $time = $_GET['time'];
    $rows = $pdo -> query("SELECT * FROM `book` WHERE `first` <= $time AND `last` >= $time AND `delete_s` = 0") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['new_book'])){
    $date = date("Y-m-d");
    $rows = $pdo -> query("SELECT * FROM `book` WHERE `create_day` = '$date'") -> fetchAll(2);
    $room_id = date("Ymd") . sprintf("%04d", count($rows) + 1);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $remark = $_POST['remark'];
    $first = $_POST['first'];
    $last = $_POST['last'];
    $room = $_POST['room'];
    $sum = $_POST['sum'];
    $pdo -> query("INSERT INTO `book` (`id`, `room_id`, `name`, `email`, `phone`, `remark`, `first`, `last`, `room`, `sum`, `create_day`, `delete_s`) VALUES (NULL, '$room_id', '$name', '$email', '$phone', '$remark', '$first', '$last', '$room', '$sum', current_timestamp(), '0')");
    echo json_encode($room_id);
}
if(isset($_GET['new_comment'])){
    $data = json_decode($_POST['data']);
    $img = isset($_FILES['file'])? "image/" . time() . $_FILES['file']['name']: "";
    if($img!="") move_uploaded_file($_FILES['file']['tmp_name'], $img);
    $pdo -> query("INSERT INTO `comment` (`id`, `name`, `img`, `email`, `email_state`, `phone`, `phone_state`, `content`, `serial`, `reply`, `top`, `create_time`, `update_time`, `delete_time`) VALUES (NULL, '$data->name', '$img', '$data->email', '$data->email_state', '$data->phone', '$data->phone_state', '$data->content', '$data->serial', NULL, '0', current_timestamp(), current_timestamp(), NULL)");
}
if(isset($_GET['all_comment'])){
    $orderby = $_GET['orderby'];
    $sort = $_GET['sort'];
    $rows = $pdo -> query("SELECT * FROM `comment` ORDER BY `top` DESC, `$orderby` $sort") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['del_comment'])){
    $id = $_GET['id'];
    $pdo -> query("UPDATE `comment` SET `delete_time` = current_timestamp() WHERE `comment`.`id` = $id");
}
if(isset($_GET['get_comment'])){
    $id = $_GET['id'];
    $row = $pdo -> query("SELECT * FROM `comment` WHERE `id` = $id") -> fetch(2);
    echo json_encode($row);
}
if(isset($_GET['set_comment'])){
    $id = $_GET['id'];
    $data = json_decode($_POST['data']);
    $img = isset($_FILES['file'])? "image/" . time() . $_FILES['file']['name']: "";
    if($img != ""){
        
    }
}
if(isset($_GET[''])){
    
}
if(isset($_GET[''])){
    
}
if(isset($_GET[''])){
    
}
if(isset($_GET[''])){
    
}
if(isset($_GET[''])){
    
}
if(isset($_GET[''])){
    
}