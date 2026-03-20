<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="vue3.js"></script>
</head>
<body>
<div id="app">
    <nav>
        <h1>快樂旅遊網</h1>
        <a href="index.html">首頁</a>
        <a href="comment.html">訪客留言</a>
        <a href="book.html">訪客訂房</a>
        <a href="order.html">訪客訂餐</a>
        <a href="transport.html">交通資訊</a>
        <a href="login.php">網站管理</a>
    </nav>
    <div class="title">
        <h1>訂房完成</h1>
    </div>
    <div class="box">
        <h1>訂房編號：<?=$_GET['room_id']?></h1>
    </div>
</div>
<script>
    const {ref, reactive, onMounted, Computed} = Vue
    Vue.createApp({
        setup(){
            
            return{}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>

</style>