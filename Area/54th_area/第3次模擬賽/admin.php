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
        <h1>網站管理 登入</h1>
    </div>
    <form method="post" action="api.php?login" class="box">
        <div class="input">
            <input type="text" v-model="account" name="account">
            <label>帳號</label>
        </div>
        <div class="input">
            <input type="text" v-model="password" name="password">
            <label>密碼</label>
        </div>
        <div class="input" style="width: 30%">
            <input type="text" v-model="verify" name="verify" @input="input">
            <label>圖形驗證碼</label>
        </div>
        <div style="width: 50%;display: flex; justify-content: space-around;align-items: center">
            <h2>由小到大排序</h2>
            <div>
                <img v-for="item in img" :src="'image.php?val=' + item" alt="" width="50">
            </div>
            <button class="btn" type="button" @click="get_verify">驗證碼重新產生</button>
        </div>
        <div class="send">
            <button class="cancel" type="button">重設</button>
            <button class="btn" type="submit">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref, reactive, onMounted, computed} = Vue
    Vue.createApp({
        setup(){
            let account = ref("")
            let password = ref("")
            let verify = ref("")
            let img = ref([])
            const get_verify = async () => {
                img.value = []
                let resquest = await fetch("verify.php")
                let json = await resquest.json()
                json.split("").forEach(e => {
                    img.value.push(e)
                })
            }
            const input = () => {
                let url = location.href.replace("admin.php","") + "image.php?val="
                verify.value = verify.value.replace(url,"")
            }
            onMounted(() => {
                get_verify()
            })
            return{account, password, verify, img, get_verify, input}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>

</style>