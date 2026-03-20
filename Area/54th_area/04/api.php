<?php
    include("pdo.php");
    if(isset($_GET['room_num'])){
        $time = $_GET['time'];
        $rows = $pdo -> query("SELECT * FROM `book` WHERE `first` <= $time AND `last` >= $time") -> fetchAll(2);
        echo json_encode($rows);
    }
    if(isset($_GET['new_book'])){
        $date = date("Y-m-d");
        $rows = $pdo -> query("SELECT * FROM `book` WHERE `create_day` = '$date'") -> fetchAll(2);
        $roomid = date("Ymd") . sprintf("%04d", count($rows)+1);
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $remark = $_POST['remark'];
        $first = $_POST['first'];
        $last = $_POST['last'];
        $room = $_POST['room'];
        $pdo -> query("INSERT INTO `book` (`id`, `room_id`, `name`, `email`, `phone`, `remark`, `first`, `last`, `room`, `create_day`) VALUES (NULL, '$roomid', '$name', '$email', '$phone', '$remark', '$first', '$last', '$room', current_timestamp())");
        echo json_encode($roomid);
    }
    if(isset($_GET['new_comment'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $content = $_POST['content'];
        $serial = $_POST['serial'];
        $img = (isset($_FILES['file']))?'./image/' . time().$_FILES['file']['name']:'';
        if($img != "") move_uploaded_file($_FILES['file']['tmp_name'], $img);
        $pdo -> query("INSERT INTO `comment` (`id`, `name`, `email`, `email_state`, `phone`, `phone_state`, `content`, `serial`, `img`, `create_time`, `update_time`, `delete_time`) VALUES (NULL, '$name', '$email', '1', '$phone', '1', '$content', '$serial', '$img', current_timestamp(), current_timestamp(), NULL)");
    }
    if(isset($_GET['all_comment'])){
        $rows = $pdo -> query("SELECT * FROM `comment` ORDER BY `top` DESC , `create_time` DESC") -> fetchAll(2);
        echo json_encode($rows);
    }
    if(isset($_GET['login'])){
        session_start();
        $account = $_POST['account'];
        $password = $_POST['password'];
        $verify = $_POST['verify'];
        $row = $pdo -> query("SELECT * FROM `user` WHERE `account` = '$account' AND `password` = '$password' AND `admin` = 1") -> fetch(2);
        if($row){
            if($_SESSION['verify'] == $verify){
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
    if(isset($_GET['get_comment'])){
        $id = $_GET['id'];
        $row = $pdo -> query("SELECT * FROM `comment` WHERE `id` = $id") -> fetch();
        echo json_encode($row);
    }
    if(isset($_GET['del_comment'])){
        $id = $_GET['id'];

        $pdo -> query("UPDATE `comment` SET `delete_time` = current_timestamp() WHERE `comment`.`id` = $id");
    }
    if(isset($_GET['set_comment'])){
        $id = $_GET['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $content = $_POST['content'];
        $email_state = $_POST['email_state'];
        $phone_state = $_POST['phone_state'];
        $img = (isset($_FILES['file']))?'./image/' . time().$_FILES['file']['name']:'';
        if($img != ""){
            move_uploaded_file($_FILES['file']['tmp_name'], $img);
            $pdo -> query("UPDATE `comment` SET `name` = '$name', `email` = '$email', `email_state` = '$email_state', `phone` = '$phone', `phone_state` = '$phone_state', `content` = '$content', `img` = '$img' WHERE `comment`.`id` = $id");
        }else{
            $pdo -> query("UPDATE `comment` SET `name` = '$name', `email` = '$email', `email_state` = '$email_state', `phone` = '$phone', `phone_state` = '$phone_state', `content` = '$content' WHERE `comment`.`id` = $id");
        }
    }
    if(isset($_GET['all_book'])){
        $rows = $pdo -> query("SELECT * FROM `book`") -> fetchAll(2);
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
        $pdo -> query("DELETE FROM `comment` WHERE `comment`.`id` = $id");
    }
    if(isset($_GET['del_book'])){
        $id = $_GET['id'];
        $pdo -> query("DELETE FROM `book` WHERE `id` = $id");
    }
    if(isset($_GET['get_book'])){
        $id = $_GET['id'];
        $row = $pdo -> query("SELECT * FROM `book` WHERE `id` = '$id'") -> fetch(2);
        echo json_encode($row);
    }
    if(isset($_GET['set_room_num'])){
        $id = $_GET['id'];
        $time = $_GET['time'];
        $rows = $pdo -> query("SELECT * FROM `book` WHERE `first` <= $time AND `last` >= $time AND `id` != $id") -> fetchAll(2);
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
    if(isset($_GET['order'])){
        $content = $_POST['content'];
        $sum = $_POST['sum'];
        $pdo -> query("INSERT INTO `orders` (`id`, `content`, `sum`) VALUES (NULL, '$content', '$sum')");
    }