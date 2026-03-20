<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>快樂旅遊網</title>
    <link rel="stylesheet" href="style.css">
    <script src="vue-3.2.31.global.js"></script>
</head>
<body>
<div id="app">
    <nav>
        <button onclick="location.href='index.html'">首頁</button>
        <button onclick="location.href='comment.html'">訪客留言</button>
        <button onclick="location.href='book.html'">訪客訂房</button>
        <button onclick="location.href='order.html'">訪客訂餐</button>
        <button onclick="location.href='transport.html'">交通資訊</button>
        <button onclick="location.href='admin.php'">網站管理</button>
    </nav>
    <div class="title">
        <h1>訪客留言 編輯</h1>
        <button class="btn" onclick="location.href='comment.html'">返回留言列表</button>
    </div>
    <div class="box">
        <div class="input">
            <input type="text" v-model="name">
            <label>姓名</label>
        </div>
        <div class="input">
            <input type="text" v-model="email">
            <label>E-mail</label>
            <div class="checkbox">
                <input type="checkbox" v-model="email_state">
                <p @click="email_state = !email_state">顯示</p>
            </div>
        </div>
        <div class="input">
            <input type="text" v-model="phone" placeholder="XX-XXXX-XXXX">
            <label>聯絡電話</label>
            <div class="checkbox">
                <input type="checkbox" v-model="phone_state">
                <p @click="phone_state = !phone_state">顯示</p>
            </div>
        </div>
        <!--        <div class="input">-->
        <!--            <input type="text" placeholder="請點此選擇圖片" disabled @click="upload_file">-->
        <!--            <input type="file" style="display: none" id="file" v-model="phone">-->
        <!--            <label>圖片</label>-->
        <!--        </div>-->
        <div class="input">
            <textarea style="height: 150px" v-model="comment"></textarea>
            <label>內容</label>
        </div>
        <div class="send">
            <button class="cancel" @click="reset">重設</button>
            <button class="btn" @click="send">送出</button>
        </div>
    </div>
</div>
<script>
    const {ref,reactive,onMounted} = Vue
    Vue.createApp({
        setup(){
            let after = ref([])

            let name = ref("")
            let email = ref("")
            let email_state = ref(true)
            let phone = ref("")
            let phone_state = ref(true)
            let comment = ref("")
            let serial = ref("")

            const reset = () => {
                name.value = after.value.name
                email.value = after.value.email
                phone.value = after.value.phone
                comment.value = after.value.comment
                serial.value = after.value.serial
                email_state.value = after.value.email_state==1
                phone_state.value = after.value.phone_state==1
            }

            const send = async () => {
                if(name.value == ""){
                    alert("姓名不可為空")
                    return
                }
                if(email.value == ""){
                    alert("E-mail不可為空")
                    return
                }
                if(!email.value.includes("@") || !email.value.includes(".")){
                    alert("E-mail格式錯誤")
                    return
                }
                if(phone.value == ""){
                    alert("電話不可為空")
                    return
                }
                let phone_check1 = /[[0-9][0-9]-[0-9][0-9][0-9][0-9]-[0-9][0-9][0-9][0-9]/g
                if(!phone_check1.test(phone.value)){
                    alert("電話格式錯誤")
                    return
                }
                let serial_check = /[^0-9]/g
                if(serial.value.length!=4||serial_check.test(serial.value)){
                    alert("留言序號格錯誤")
                    return
                }
                let form = new FormData()
                form.append("name", name.value)
                form.append("email", email.value)
                form.append("email_state",(email_state.value)?1:0)
                form.append("phone", phone.value)
                form.append("phone_state",(phone_state.value)?1:0)
                form.append("comment", comment.value)
                form.append("serial", serial.value)
                let resquest = await fetch(`api.php?set_comment&id=${<?=$_GET['id']?>}}`, {
                    method: "post",
                    body: form
                })
                let json = await resquest.json()
                if(json == "success")
                    location.href="comment.html"
                else
                    alert(json)
            }

            onMounted(async () => {
                let resquest = await fetch(`api.php?get_comment&id=${<?=$_GET['id']?>}`)
                let json = await resquest.json()
                after.value = json
                name.value = after.value.name
                email.value = after.value.email
                phone.value = after.value.phone
                comment.value = after.value.comment
                serial.value = after.value.serial
                email_state.value = after.value.email_state==1
                phone_state.value = after.value.phone_state==1
            })
            return{name, email, phone, comment, reset, send,email_state,phone_state}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .checkbox{
        display: flex;
        position: absolute;
        z-index: 10;
        right: -75px;
        top: -5px;
    }
</style>