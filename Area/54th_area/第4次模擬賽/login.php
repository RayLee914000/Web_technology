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
            <input type="text" v-model="password" name="password">
            <label>密碼</label>
        </div>
        <div class="input">
            <input type="text" v-model="verify" name="verify" @input="input">
            <label>圖形驗證碼</label>
        </div>
        <div style="width: 60%; display: flex;align-items: center; justify-content: space-around">
            <h2>由小到大</h2>
            <div style="display: flex">
                <img v-for="i in img" :src="'img.php?val='+i" alt="" style="width: 35px">
            </div>
            <button class="btn" @click="getVerify" type="button">重新產生驗證碼</button>
        </div>
        <div class="send">
            <button class="cancel" type="button" @click="cancel">重設</button>
            <button type="submit" class="important">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let account = ref("")
            let password = ref("")
            let verify = ref("")
            let img = ref([])
            let getVerify = async() => {
                img.value = []
                let resquest = await fetch(`verify.php`)
                let json = await resquest.json()
                json.split("").forEach(e => img.value.push(e))
            }
            let cancel = () => {
                account.value = ""
                password.value = ""
                verify.value = ""
            }
            let input = () => {
                let url = location.href.replace("login.php","") + "img.php?val="
                verify.value= verify.value.replace(url, "")
            }

            onMounted(() => {
                getVerify()
            })
            return{account, password, verify, img, getVerify, cancel, input}
        }
    }).mount("#app")
</script>
</body>
</html>