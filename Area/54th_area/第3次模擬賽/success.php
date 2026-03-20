<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="vue3.js"></script>
    <link rel="stylesheet" href="style.css">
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
        <a href="admin.php">網站管理</a>
    </nav>
    <div class="title">
        <h1>訂房資訊 完成</h1>
    </div>
    <div class="box">
        <h1>訂房資訊：<?=$_GET['id']?></h1>
    </div>
</div>
<script>
    const {ref, reactive, onMounted, computed} = Vue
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