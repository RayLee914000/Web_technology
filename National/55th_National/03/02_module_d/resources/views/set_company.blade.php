<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>create_company</title>
    <link rel="stylesheet" href="{{asset("set_company.css")}}">
    <script src="{{asset("vue.global.js")}}"></script>
</head>
<body>
<div id="app">
    <nav>
        <h1>新增公司</h1>
        <div>
            <button class="selected" onclick="location='{{asset('company')}}'">管理公司</button>
            <button class="selected" onclick="location='{{asset('product')}}'">管理產品</button>
        </div>
        <button onclick="location='{{asset("logout")}}'">登出</button>
    </nav>
    <div class="form">
        @csrf
        <input type="text" placeholder="公司名稱" name="name" v-model="data.name">
        <input type="text" placeholder="公司地址" name="address" v-model="data.address">
        <input type="text" placeholder="公司電話號碼" name="telephone" v-model="data.telephone">
        <input type="text" placeholder="公司電子郵件" name="email" v-model="data.email">
        <input type="text" placeholder="擁有者姓名" name="owner_name" v-model="data.owner.name">
        <input type="text" placeholder="擁有者手機號碼" name="owner_phone" v-model="data.owner.mobile">
        <input type="text" placeholder="擁有者電子郵件地址" name="owner_email" v-model="data.owner.email">
        <input type="text" placeholder="聯絡人姓名" name="contact_name" v-model="data.contact.name">
        <input type="text" placeholder="聯絡人手機號碼" name="contact_phone" v-model="data.contact.mobile">
        <input type="text" placeholder="聯絡人電子郵件地址" name="contact_email" v-model="data.contact.email">
        <button class="selected" @click="send">送出</button>
    </div>
</div>
<script>
    const {ref} = Vue
    Vue.createApp({
        setup(){
            let data = ref({
                "name" : "",
                "address" : "",
                "telephone" : "",
                "email" : "",
                "owner" : {
                    "name" : "",
                    "mobile" : "",
                    "email" : "",
                },
                "contact" : {
                    "name" : "",
                    "mobile" : "",
                    "email" : "",
                },
            })
            const send = () => {

            }
            return{data, send}
        }
    }).mount("#app")
</script>
</body>
</html>
