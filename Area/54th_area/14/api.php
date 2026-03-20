<?php
function mysql($sql, $data, $state = true){
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=54th_area", "admin", "1234");
    $rows = $pdo -> prepare($sql);
    $rows -> execute($data);
    if($state) return $rows -> fetchAll(2);
}
if(isset($_GET['get_room'])){
    $rows = mysql("SELECT * FROM `book` WHERE `first` <= ? AND `last` >= ? AND `delete_state` = 0", [$_GET['time'], $_GET['time']]);
    echo json_encode($rows);
}
if(isset($_GET['new_book'])){
    $rows = mysql("SELECT * FROM `book` WHERE `create_day` = ?", [date("Y-m-d")]);
    $roomid = date("Ymd") . sprintf("%04d", count($rows) + 1);
    mysql("INSERT INTO `book` (`id`, `room_id`, `name`, `email`, `phone`, `remark`, `first`, `last`, `room`, `sum`, `create_day`, `delete_state`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, current_timestamp(), '0')", [
        $roomid,
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['remark'],
        $_POST['first'],
        $_POST['last'],
        $_POST['room'],
        $_POST['sum'],
    ]);
    echo json_encode($roomid);
}
if(isset($_GET['new_comment'])){
    $data = json_decode($_POST['data']);
    $img = isset($_FILES['file'])? "image/" . time() . $_FILES['file']['name']:"";
    if($img!="")move_uploaded_file($_FILES['file']['tmp_name'], $img);
    mysql("INSERT INTO `comment` (`id`, `name`, `img`, `email`, `email_state`, `phone`, `phone_state`, `content`, `serial`, `reply`, `top`, `create_time`, `update_time`, `delete_time`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, NULL, '0', current_timestamp(), current_timestamp(), NULL)", [
        $data -> name,
        $img,
        $data -> email,
        $data -> email_state,
        $data -> phone,
        $data -> phone_state,
        $data -> content,
        $data -> serial
    ], false);
}
if(isset($_GET['all_comment'])){
    $rows = mysql("SELECT * FROM `comment` ORDER BY `top` DESC, ? ?", [$_GET['orderby'], $_GET['sort']]);
    echo json_encode($rows);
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
if(isset($_GET[''])){
    
}