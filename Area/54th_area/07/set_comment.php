<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-wi
    dth, initial-scale=1.0">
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
        <button class="btn" onclick="location.href='comment.html'">返回留言列表</button>
    </div>
    <div class="box">
        <div class="input">
            <input type="text" v-model="name">
            <label>姓名</label>
        </div>
        <div class="input">
            <input type="text" style="width: 80%;" disabled v-model="img">
            <input type="file" style="display: none;" id="file" @input="input" accept=".jpg,.png">
            <button class="btn" onclick="document.getElementById('file').click()">選擇圖片</button>
            <label>圖片</label>
        </div>
        <div class="input">
            <input type="text" v-model="email" style="width: 80%">
            <button :class="(email_state==1)?'btn':'cancel'">{{(email_state==1)?'顯示':'隱藏'}}</button>
            <label>E-mail</label>
        </div>
        <div class="input">
            <input type="text" v-model="phone" style="width: 80%">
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
            let old = ref("")
            let name = ref("")
            let img = ref("")
            let email = ref("")
            let phone = ref("")
            let content = ref("")
            let form = new FormData()

            let cancel = () => {
                name.value = old.name
                email.value = old.email
                phone.value = old.phone
                img.value = old.img
                content.value = old.content
                form = new FormData()
            }
            let send = async() => {
                let phone_check = /[^0-9-]/
                let serial_check = /^\d{4}$/
                if(name.value == ""){
                    alert("姓名不可為空")
                }else if(email.value == ""){
                    alert("E-mail不可為空")
                }else if(!email.value.includes("@")||!email.value.includes(".")){
                    alert("E-mail格式錯誤")
                }else if(phone.value == ""){
                    alert("電話不可為空")
                }else if(phone_check.test(phone.value)){
                    alert("電話格式錯誤")
                }else if(!serial_check.test(serial.value)){
                    alert("留言序號錯誤")
                }else{
                    form.append("name", name.value)
                    form.append("email", email.value)
                    form.append("phone", phone.value)
                    form.append("content", content.value)
                    form.append("serial", serial.value)
                    let resquest = await fetch(`api.php?new_comment`,{
                        method: "post",
                        body: form
                    })
                    location.href=`comment.html`
                }
            }
            let input = (e) => {
                img.value = e.target.files[0].name
                form.append("file", e.target.files[0])
            }
            onMounted(async() => {
                let resquest = await fetch(`api.php?get_comment&id=${1}`)
                old = await resquest.json()
                
                name.value = old.name
                email.value = old.email
                phone.value = old.phone
                img.value = old.img
                content.value = old.content
            })

            return{name, img, email, phone, content, cancel, send, input}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
</style>