<?php
    session_start();
    if(isset($_SESSION['login'])){
        header("location=admin.php");
    }
?>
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
        <h1>網站管理 登入</h1>
    </div>
    <form action="api.php?login" method="post" class="box">
        <div class="input">
            <input type="text" v-model="account" name="account">
            <label>帳號</label>
        </div>
        <div class="input">
            <input type="password" v-model="password" name="password">
            <label>密碼</label>
        </div>
        <div class="input">
            <input type="text" v-model="verify" name="verify" @input="input">
            <label>圖形驗證碼</label>
        </div>
        <div style="display:flex; align-items: center; justify-content: space-around; width: 50%;">
            <h2>由小到大排序</h2>
            <div style="display: flex;">
                <img v-for="item in image" width="35" :src="'image.php?val='+item" alt="">
            </div>
            <button class="btn" type="button" @click=getVerify>重新產生驗證碼</button>
        </div>
        <div class="send">
            <button class="cancel" @click="reset" type="button">重設</button>
            <button class="important" type="submit">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref, reactive, onMounted, Computed} = Vue
    Vue.createApp({
        setup(){
            let account = ref("")
            let password = ref("")
            let verify = ref("")
            let image = ref([])

            let getVerify = async() => {
                image.value = []
                let resquest = await fetch("verify.php")
                let json = await resquest.json()
                json.split("").forEach(e => image.value.push(e))
            }
            
            let reset = () => {
                account.value = ""
                password.value = ""
                verify.value = ""
            }

            let input = () => {
                let url = location.href.replace("login.php","") + "image.php?val="
                verify.value = verify.value.replace(url, "");
            }

            onMounted(() => {
                getVerify()
            })
            return{account, password, verify, image, getVerify, reset, input}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>

</style>