<?php
    session_start();
    include ("pdo.php");
    if(isset($_GET['get_book_num'])){
        $time = $_GET['time'];
        $rows = $pdo -> query("SELECT * FROM `book` WHERE `first` <= $time AND `last` >= $time") -> fetchAll(2);
        echo json_encode($rows);
    }
    if(isset($_GET['new_book'])){
        $date = date("Y-m-d");
        $rows = $pdo -> query("SELECT * FROM `book` WHERE `create_day` = '$date'") -> fetchAll(2);
        $roomid = date("Ymd") . str_pad((count($rows) + 1) , 4,"0", STR_PAD_LEFT);
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $remind = $_POST['remind'];
        $first = $_POST['first'];
        $last = $_POST['last'];
        $room = $_POST['room'];
        $pdo -> query("INSERT INTO `book` (`id`, `room_id`, `name`, `email`, `phone`, `remind`, `room`, `first`, `last`, `create_day`) VALUES (NULL, '$roomid', '$name', '$email', '$phone', '$remind', '$room', '$first', '$last', current_timestamp())");
        echo json_encode($roomid);
    }
    if(isset($_GET['new_order'])){
        $content = $_POST['content'];
        $pice = $_POST['pice'];
        $pdo -> query("INSERT INTO `orders` (`id`, `content`, `pice`) VALUES (NULL, '$content', '$pice')");
    }
    if(isset($_GET['login'])){
        $account = $_POST['account'];
        $password = $_POST['password'];
        $verify = $_POST['verify'];
        $row = $pdo -> query("SELECT * FROM `user` WHERE `account` = '$account' AND `password` = '$password'") -> fetch(2);
        if($row != null){
            if($verify == $_SESSION['ans']){
                ?>
                <script>alert("登入成功")</script>
                <script>location.href='admin.html'</script>
                <?php
            }
        }
        ?>
        <script>alert("登入失敗")</script>
        <script>location.href='admin.php'</script>
        <?php
    }
    if(isset($_GET['get_comment_all'])){
        $rows = $pdo -> query("SELECT * FROM `comment`") -> fetchAll(2);
        echo json_encode($rows);
    }
if(isset($_GET['get_book_all'])){
    $rows = $pdo -> query("SELECT * FROM `book`") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['get_order_all'])){
    $rows = $pdo -> query("SELECT * FROM `orders`") -> fetchAll(2);
    echo json_encode($rows);
}
if(isset($_GET['comment_delete'])){
    $id = $_GET['id'];
    $pdo -> query("DELETE FROM `comment` WHERE `comment`.`id` = $id");
}