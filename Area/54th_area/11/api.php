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
    $room_id = date("Ymd").sprintf("%04d", count($rows) + 1);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $remark = $_POST['remark'];
    $first = $_POST['first'];
    $last = $_POST['last'];
    $room = $_POST['room'];
    $pdo -> query("INSERT INTO `book` (`id`, `room_id`, `name`, `email`, `phone`, `remark`, `room`, `first`, `last`, `create_day`, `delete_s`) VALUES (NULL, '$room_id', '$name', '$email', '$phone', '$remark', '$room', '$first', '$last', current_timestamp(), '0')");
    echo json_encode($room_id);
}
if(isset($_GET['new_comment'])){
    $data = json_decode($_POST['data']);
    $img = isset($_FILES['file'])?'image/' . time() . $_FILES['file']['name']:'';
    if($img != "") move_uploaded_file($_FILES['file']['tmp_name'], $img);
    $pdo -> query("INSERT INTO `comment` (`id`, `name`, `img`, `email`, `email_state`, `phone`, `phone_state`, `content`, `serial`, `reply`, `top`, `create_time`, `update_time`, `delete_time`) VALUES (NULL, '$data->name', '$img', '$data->email', '$data->email_state', '$data->phone', '$data->phone_state', '$data->content', '$data->serial', NULL, '0', current_timestamp(), current_timestamp(), NULL)");
}
if(isset($_GET['all_comment'])){
    $orderby = isset($_GET['orderby'])?$_GET['orderby']:"create_time";
    $sort = isset($_GET['sort'])?$_GET['sort']:"DESC";
    $search = isset($_GET['search'])?$_GET['search']:"";
    if($search == "")
        $rows = $pdo -> query("SELECT * FROM `comment` ORDER BY `top` DESC, `$orderby` $sort") -> fetchAll(2);
    else
        $rows = $pdo -> query("SELECT * FROM `comment` WHERE `name` like '%$search%' OR `email` like '%$search%' OR `phone` like '%$search%' OR `content` like '%$search%' ORDER BY `top` DESC, `$orderby` $sort") -> fetchAll(2);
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
    $img = isset($_FILES['file'])?'image/' . time() . $_FILES['file']['name']:'';
    if($img != ""){
        move_uploaded_file($_FILES['file']['tmp_name'], $img);
        $pdo -> query("UPDATE `comment` SET `name` = '$data->name', `img` = '$img', `email` = '$data->email', `email_state` = '$data->email_state', `phone` = '$data->phone', `phone_state` = '$data->phone_state', `content` = '$data->content' WHERE `comment`.`id` = $id");
    }else{
        $pdo -> query("UPDATE `comment` SET `name` = '$data->name', `email` = '$data->email', `email_state` = '$data->email_state', `phone` = '$data->phone', `phone_state` = '$data->phone_state', `content` = '$data->content' WHERE `comment`.`id` = $id");
    }
}
if(isset($_GET['new_order'])){
    $content = $_GET['content'];
    $sum = $_GET['sum'];
    $pdo -> query("INSERT INTO `orders` (`id`, `content`, `sum`) VALUES (NULL, '$content', '$sum')");
}
if(isset($_GET['login'])){
    session_start();
    $account = $_POST['account'];
    $password = $_POST['password'];
    $row = $pdo -> query("SELECT * FROM `user` WHERE `account` = '$account' AND `password` = '$password'") -> fetch(2);
    if($row){
        if($_POST['verify'] == $_SESSION['verify']){
            $_SESSION['login'] = true
            ?><script>alert("登入成功")</script><?php
            ?><script>location.href='admin.php'</script><?php
        }
    }
    ?><script>alert("登入失敗")</script><?php
    ?><script>location.href='login.php'</script><?php
}
if(isset($_GET['all_book'])){
    $rows = $pdo -> query("SELECT * FROM `book` WHERE `delete_s` = '0'") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['all_order'])){
    $rows = $pdo -> query("SELECT * FROM `orders`") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['reply'])){
    $reply = $_GET['reply'];
    $id = $_GET['id'];
    $pdo -> query("UPDATE `comment` SET `reply` = '$reply' WHERE `comment`.`id` = $id");
}
if(isset($_GET['top'])){
    $top = $_GET['top'];
    $id = $_GET['id'];
    $pdo -> query("UPDATE `comment` SET `top` = '$top' WHERE `comment`.`id` = $id");
}
if(isset($_GET['delete_comment'])){
    $id = $_GET['id'];
    $pdo -> query("DELETE FROM `orders` WHERE `orders`.`id` = $id");
}
if(isset($_GET['del_book'])){
    $id = $_GET['id'];
    $pdo -> query("UPDATE `book` SET `delete_s` = '1' WHERE `book`.`id` = $id");
}
if(isset($_GET['get_set_room'])){
    $time = $_GET['time'];
    $id = $_GET['id'];
    $rows = $pdo -> query("SELECT * FROM `book` WHERE `first` <= $time AND `last` >= $time AND `delete_s` = 0 AND `id` = $id") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['get_book'])){
    $id = $_GET['id'];
    $rows = $pdo -> query("SELECT * FROM `book` WHERE `id` = $id") -> fetch(2);
    echo json_encode($rows);
}
if(isset($_GET['set_book'])){
    $id = $_GET['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $remark = $_POST['remark'];
    $first = $_POST['first'];
    $last = $_POST['last'];
    $room = $_POST['room'];
    $pdo -> query("UPDATE `book` SET `name` = '$name', `email` = '$email', `phone` = '$phone', `remark` = '$remark', `room` = '$room', `first` = '$first', `last` = '$last' WHERE `book`.`id` = $id");
}
if(isset($_GET['verify'])){
    $arr = ["A", "A", "B", "B", "C", "C", "D", "D"];
    shuffle($arr);
    echo json_encode($arr);
}