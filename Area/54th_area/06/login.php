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
        <a href="transport.html">交通管理</a>
        <a href="login.php">網站管理</a>
    </nav>
    <div class="title">
        <h1>網站管理 登入</h1>
    </div>
    <form action="api.php?login" method="post" class="box">
        <div class="input">
            <input type="text" name="account" v-model="account">
            <label>帳號</label>
        </div>
        <div class="input">
            <input type="text" name="password" v-model="password">
            <label>密碼</label>
        </div>
        <div class="input">
            <input type="text" name="verify" v-model="verify" @input="input">
            <label>圖形驗證碼</label>
        </div>
        <div style="width: 70%; display: flex; justify-content: space-around; align-items: center;">
            <h2>由小到大排序</h2>
            <div style="display: flex;">
                <img v-for="item in image"  style="width: 30px;"  :src="'image.php?val='+item" alt="">
            </div>
            <button @click="getimg" class="btn" type="button">重新產生驗證碼</button>
        </div>
        <div class="send">
            <button class="cancel" @click="cancel" type="button">重設</button>
            <button class="important" type="submit">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let account = ref("")
            let password = ref("")
            let image = ref([])
            let verify = ref("")
            let cancel = () => {
                verify.value = ""
                account.value = ""
                password.value = ""
            }
            let getimg = async() => {
                let resquest = await fetch(`verify.php`)
                let json = await resquest.json()
                image.value = json.split("")
            }
            let input = () => {
                let url = location.href.replace("login.php","") + "image.php?val="
                verify.value = verify.value.replace(url, "")
            }
            onMounted(() => {
                getimg()
            })
            return{account, password, verify, image, cancel, getimg, input}
        }
    }).mount("#app")
</script>
</body>
</html>
<style></style>