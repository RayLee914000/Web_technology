<?php
    include("pdo.php");
    session_start();
    if(isset($_GET['new_comment'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $comment = $_POST['comment'];
        $serial = $_POST['serial'];
        $pdo -> query("INSERT INTO `comment` (`id`, `name`, `email`, `email_state`, `phone`, `phone_state`, `comment`, `serial`, `create_time`, `update_time`, `delete_time`) VALUES (NULL, '$name', '$email', '1', '$phone', '1', '$comment', '$serial', current_timestamp(), current_timestamp(), NULL)");
        echo json_encode("success");
    }
    if(isset($_GET['get_all_comment'])){
        $rows = $pdo -> query("SELECT * FROM `comment`") -> fetchAll(2);
        $rows = array_reverse($rows);
        echo json_encode(($rows));
    }
    if(isset($_GET['del_comment'])){
        $id = $_GET['id'];
        $pdo -> query("UPDATE `comment` SET `delete_time` = current_timestamp() WHERE `comment`.`id` = $id");
        echo json_encode("success");
    }
    if(isset($_GET['get_comment'])){
        $id = $_GET['id'];
        $row = $pdo -> query("SELECT * FROM `comment` WHERE `id` = '$id'") -> fetch(2);
        echo json_encode($row);
    }
    if(isset($_GET['set_comment'])){
        $id = $_GET['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $email_state = $_POST['email_state'];
        $phone = $_POST['phone'];
        $phone_state = $_POST['phone_state'];
        $comment = $_POST['comment'];
        $pdo -> query("UPDATE `comment` SET `name` = '$name', `email` = '$email', `email_state` = '$email_state', `phone` = '$phone', `phone_state` = '$phone_state', `comment` = '$comment' WHERE `comment`.`id` = $id");
        echo json_encode("success");
    }
    if(isset($_GET['get_day_book'])){
        $time = $_GET['time'];
        $rows = $pdo -> query("SELECT * FROM `book` WHERE `first` <= '$time' AND `last` >= '$time'") -> fetchAll(2);
        echo json_encode($rows);
    }
    if(isset($_GET['new_book'])){
        $date = date("Y-m-d");
        $rows = $pdo -> query("SELECT * FROM `book` WHERE `create_time` = '$date'") -> fetchAll(2);
        $roomid = date("Ymd") . str_pad(count($rows) + 1,4,'0',STR_PAD_LEFT);
        $name = $_POST['name'];
        $email = $_POST["email"];
        $phone = $_POST['phone'];
        $remark = $_POST['remark'];
        $room = $_POST['room'];
        $first = $_POST['first'];
        $last = $_POST['last'];
        $pdo -> query("INSERT INTO `book` (`id`, `roomid`, `name`, `email`, `phone`, `remark`, `room`, `first`, `last`) VALUES (NULL, '$roomid', '$name', '$email', '$phone', '$remark', '$room', '$first', '$last')");
        echo json_encode("success");
    }
    if(isset($_GET['login'])){
        $account = $_POST['account'];
        $password = $_POST['password'];
        $verify = $_POST['verify'];
        $row = $pdo -> query("SELECT * FROM `user` WHERE `account` = '$account' AND `password` = '$password'") -> fetch(2);
        if($row!="" && $verify == $_SESSION['verify']) {
            $_SESSION['login'] = true;
            ?>
            <script>
                alert("登入成功")
                location.href='admin.html'
            </script>
            <?php
        }else{
            ?>
            <script>
                alert("登入失敗")
                location.href='admin.phpf'
            </script>
            <?php
        }
    }
    if(isset($_GET['get_all_book'])){
        $rows = $pdo -> query("SELECT * FROM `book`") -> fetchAll(2);
        echo json_encode($rows);
    }