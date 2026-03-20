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
        <h1>訪客留言 新增</h1>
        <button class="btn" onclick="location.href='comment.html'">回留言列表</button>
    </div>
    <div class="box">
        <div class="input">
            <input type="text" v-model="name">
            <label>姓名</label>
        </div>
        <div class="input" style="display: flex;align-items: center; justify-content: space-between">
            <input type="text" disabled style="width: 80%" v-model="img">
            <button class="btn" onclick="document.getElementById('file').click()">選擇圖片</button>
            <input type="file" id="file" style="display: none" @input="input">
            <label>圖片</label>
        </div>
        <div class="input">
            <input type="text" v-model="email" style="width: 86%">
            <button :class="(email_state==1)?'btn':'cancel'" @click="email_state=(email_state+1)%2">{{(email_state==1)?'顯示':'隱藏'}}</button>
            <label>E-mail</label>
        </div>
        <div class="input">
            <input type="text" v-model="phone" style="width: 86%">
            <button :class="(phone_state==1)?'btn':'cancel'" @click="phone_state=(phone_state+1)%2">{{(phone_state==1)?'顯示':'隱藏'}}</button>
            <label>電話</label>
        </div>
        <div class="input">
            <textarea style="height: 150px;" v-model="content"></textarea>
            <label>內容</label>
        </div>
        <div class="send">
            <button class="cancel" @click="cancel">重設</button>
            <button class="important" @click="send">送出</button>
        </div>
    </div>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let old = null
            let name = ref("")
            let email = ref("")
            let phone = ref("")
            let content = ref("")
            let img = ref("")
            let email_state = ref(true)
            let phone_state = ref(true)
            let form = new FormData()
            let cancel = () => {
                name.value = old.name
                email.value = old.email
                phone.value = old.phone
                content.value = old.content
                img.value = old.img
                form = new FormData()
            }
            let send = async () => {
                let phone_check = /[^0-9-]/
                if(name.value == ""){
                    alert("姓名不可為空")
                }else if(email.value == ""){
                    alert("E-mail不可為空")
                }else if(!email.value.includes("@") || !email.value.includes(".")){
                    alert("E-mail格式錯誤")
                }else if(phone.value == ""){
                    alert("電話不可為空")
                }else if(phone_check.test(phone.value)){
                    alert("電話格式錯誤")
                }else{
                    form.append("name", name.value)
                    form.append("email", email.value)
                    form.append("phone", phone.value)
                    form.append("content", content.value)
                    form.append("email_state", email_state.value)
                    form.append("phone_state", phone_state.value)
                    let resquest = await fetch(`api.php?set_comment&id=${<?=$_GET['id']?>}`,{
                        method: "post",
                        body: form
                    })
                    location.href='index.html'
                }
            }
            let input = (e) => {
                img.value = e.target.files[0].name
                form.append("file", e.target.files[0])
            }
            onMounted(async () => {
                let resquest = await fetch(`api.php?get_comment&id=${<?=$_GET['id']?>}`)
                old = await resquest.json()
                name.value = old.name
                email.value = old.email
                phone.value = old.phone
                content.value = old.content
                img.value = old.img
                email_state.value = old.email_state == 1
                phone_state.value = old.phone_state == 1
            })
            return{name, email, phone, content, img, cancel, send, input, email_state, phone_state}
        }
    }).mount("#app")
</script>
</body>
</html>