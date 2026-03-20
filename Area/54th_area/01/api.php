<?php
include("pdo.php");
session_start();
if(isset($_GET['room_num'])){
    $time = $_GET['time'];
    $rows = $pdo -> query("SELECT * FROM `book` WHERE `first` <= '$time' AND `last` >= '$time'") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['set_room_num'])){
    $time = $_GET['time'];
    $id = $_GET['id'];
    $rows = $pdo -> query("SELECT * FROM `book` WHERE `first` <= '$time' AND `last` >= '$time' AND `id` != $id") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['new_book'])){
    $date = date("Y-m-d");
    $rows = $pdo -> query("SELECT * FROM `book` WHERE `create_day` = '$date'") -> fetchAll(2);
    $room_id = date("Ymd") . str_pad(count($rows) + 1, 4,"0", STR_PAD_LEFT);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $remark = $_POST['remark'];
    $room = $_POST['room'];
    $first = $_POST['first'];
    $last = $_POST['last'];
    $pdo -> query("INSERT INTO `book` (`id`, `room_id`, `name`, `email`, `phone`, `remark`, `room`, `first`, `last`, `create_day`) VALUES (NULL, '$room_id', '$name', '$email', '$phone', '$remark', '$room', '$first', '$last', current_timestamp())");
    echo json_encode($room_id);
}
if(isset($_GET['set_book'])){
    $id = $_GET['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $remark = $_POST['remark'];
    $room = $_POST['room'];
    $first = $_POST['first'];
    $last = $_POST['last'];
    $pdo -> query("UPDATE `book` SET `name` = '$name', `email` = '$email', `phone` = '$phone', `remark` = '$remark', `room` = '$room', `first` = '$first', `last` = '$last' WHERE `book`.`id` = $id");
}
if(isset($_GET['new_order'])){
    $orders = $_POST['orders'];
    $sum = $_POST['sum'];
    $pdo -> query("INSERT INTO `orders` (`id`, `content`, `sum`) VALUES (NULL, '$orders', '$sum')");
}
if(isset($_GET['new_comment'])){
    $img = "image/" . rand(0,999999999999999) . ".jpg";
    if(isset($_FILES['img'])){
        move_uploaded_file($_FILES['img']['tmp_name'], $img);
    }else{
        $img = "";
    }
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $content = $_POST['content'];
    $serial = $_POST['serial'];
    $pdo -> query("INSERT INTO `comment` (`id`, `name`, `img`, `email`, `email_state`, `phone`, `phone_state`, `content`, `serial`, `create_time`, `update_time`, `delete_time`) VALUES (NULL, '$name', '$img', '$email', '1', '$phone', '1', '$content', '$serial', current_timestamp(), current_timestamp(), NULL)");
}
if(isset($_GET['get_all_comment'])){
    $rows1 = $pdo -> query("SELECT * FROM `comment` WHERE `top` = 0") -> fetchAll(2);
    $rows2 = $pdo -> query("SELECT * FROM `comment` WHERE `top` = 1") -> fetchAll(2);
    $rows = array_reverse(array_merge($rows1, $rows2));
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
    $img = "image/" . rand(0,999999999999999) . ".jpg";
    if(isset($_FILES['img'])){
        move_uploaded_file($_FILES['img']['tmp_name'], $img);
    }else{
        $img = "";
    }
    $id = $_GET['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $email_state = $_POST['email_state'];
    $phone = $_POST['phone'];
    $phone_state = $_POST['phone_state'];
    $content = $_POST['content'];
    if($img == "")
        $pdo -> query("UPDATE `comment` SET `name` = '$name', `email` = '$email', `email_state` = '$email_state', `phone` = '$phone', `phone_state` = '$phone_state', `content` = '$content' WHERE `comment`.`id` = $id");
    else
        $pdo -> query("UPDATE `comment` SET `name` = '$name', `img` = '$img', `email` = '$email', `email_state` = '$email_state', `phone` = '$phone', `phone_state` = '$phone_state', `content` = '$content' WHERE `comment`.`id` = $id");
}
if(isset($_GET['login'])){
    $account = $_POST['account'];
    $password = $_POST['password'];
    $verify = $_POST['verify'];
    $row = $pdo -> query("SELECT * FROM `user` WHERE `account` = '$account' AND `password` = '$password'") -> fetch(2);
    if($row!=null){
        if($verify = $_SESSION['verify']){
            $_SESSION['login'] = true;
            ?>
            <script>alert("登入成功")</script>
            <script>location.href='admin.php'</script>
            <?php
        }
    }
    ?>
    <script>alert("登入失敗")</script>
    <script>location.href='login.php'</script>
    <?php
}
if(isset($_GET['get_all_books'])){
    $rows = $pdo -> query("SELECT * FROM `book`") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['get_book'])){
    $id = $_GET['id'];
    $rows = $pdo -> query("SELECT * FROM `book` WHERE `id` = $id") -> fetch(2);
    echo json_encode($rows);
}
if(isset($_GET['get_all_orders'])){
    $rows = $pdo -> query("SELECT * FROM `orders`") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['logout'])){
    unset($_SESSION["login"]);
}
if(isset($_GET['delete_comment'])){
    $id = $_GET['id'];
    $pdo -> query("DELETE FROM `comment` WHERE `comment`.`id` = $id");
}
if(isset($_GET['top'])){
    $id = $_GET['id'];
    $state = $_GET['state'];
    $pdo -> query("UPDATE `comment` SET `top` = '$state' WHERE `comment`.`id` = $id;");
}
if(isset($_GET['delete_comment'])){
    $id = $_GET['id'];
    $pdo -> query("DELETE FROM `book` WHERE `book`.`id` = $id");
}
if(isset($_GET['reply'])){
    $reply = $_GET['reply'];
    $id = $_GET['id'];
    $pdo -> query("UPDATE `comment` SET `reply` = '$reply' WHERE `comment`.`id` = $id");
}