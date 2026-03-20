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
        <h1>訪客訂房 填寫聯絡方式</h1>
    </div>
    <div class="box">
        <div class="input">
            <input type="text" v-model="name">
            <label>姓名</label>
        </div>
        <div class="input">
            <input type="text" v-model="email">
            <label>E-mail</label>
        </div>
        <div class="input">
            <input type="text" v-model="phone">
            <label>電話</label>
        </div>
        <div class="input">
            <textarea v-model="remark" style="height:150px"></textarea>
            <label>備註</label>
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
            let remark = ref("")

            let cancel = () => {
                name.value = old.name
                email.value = old.email
                phone.value = old.phone
                remark.value = old.remark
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
                    let form = new FormData()
                    form.append("name", name.value)
                    form.append("email", email.value)
                    form.append("phone", phone.value)
                    form.append("remark", remark.value)
                    form.append("first", localStorage.getItem("first"))
                    form.append("last", localStorage.getItem("last"))
                    form.append("room", localStorage.getItem("room"))
                    console.log(localStorage.getItem("first"))
                    let resquest = await fetch(`api.php?set_book&id=${<?=$_GET['id']?>}`,{
                        method:"post",
                        body: form
                    })
                    location.href=`index.html`
                }
            }
            onMounted(async() => {
                let resquest = await fetch(`api.php?get_book&id=${<?=$_GET['id']?>}`)
                old = await resquest.json()
                name.value = old.name
                email.value = old.email
                phone.value = old.phone
                remark.value = old.remark
            })
            return{name, email, phone, remark, cancel, send}
        }
    }).mount("#app")
</script>
</body>
</html>