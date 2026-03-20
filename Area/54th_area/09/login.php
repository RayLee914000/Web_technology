<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        <h1>網站管理</h1>
    </div>
    <form action="api.php?login" method="post" class="box">
        <div class="input">
            <input type="text" name="account">
            <label>帳號</label>
        </div>
        <div class="input">
            <input type="text" name="password">
            <label>密碼</label>
        </div>
        <div class="input">
            <input type="text" name="verify" v-model="verify" @input="input">
            <label>圖形驗證碼</label>
        </div>
        <div style="width:50%; display:flex;align-items: center;justify-content: space-around;">
            <h2>由小到大排序</h2>
            <div>
                <img v-for="i in img" :src="'image.php?val='+i" alt="" style="width: 30px;">
            </div>
            <button class="btn" type="button" @click="getImg">驗證碼重新產生</button>
        </div>
        <div class="send">
            <button class="cancel" type="reset">重設</button>
            <button class="important" type="submit">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let verify = ref("")
            let img = ref([])
            const getImg = async() => {
                img.value = []
                let resquest = await fetch(`verify.php`)
                let json = await resquest.json()
                console.log(json);
                json.forEach(e => {
                    img.value.push(e)
                })
            }
            const input = () => {
                let url = location.href.replace("login.php", "") + "image.php?val="
                verify.value = verify.value.replace(url, "")
            }
            onMounted(() => {
                getImg()
            })
            return{verify, img, getImg, input}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .input{
        width: 50%
    }
</style>