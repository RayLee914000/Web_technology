<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset("public/user.css")}}">
    <script src="{{asset("public/vue.global.js")}}"></script>
</head>
<body>
<div id="app">
    <nav>
    <h1>管理使用者</h1>
    <div>
        <button onclick="location.href='company'">管理公司</button>
        <button onclick="location.href='product'">管理產品</button>
        <button onclick="location.href='user'">管理使用者</button>
    </div>
    <button onclick="location.href='set_user'">新增使用者</button>
    <button onclick="location.href='logout'">登出</button>
    </nav>
    <div class="box">
        <p>Email</p>
        <p>Name</p>
        <p></p>
        <p></p>
    </div>
    <div class="box" v-for="item, idx in data">
        <p>@{{item.email}}</p>
        <p>@{{item.name}}</p>
        <p><button @click="set(idx)">修改</button></p>
        <p><button>刪除</button></p>
    </div>
</div>
<script>
    const {ref} = Vue
    Vue.createApp({
        setup(){
            let data = ref(@json($data))
            const set = (idx) => {
                location.href=`set_user?id=${data.value[idx].id}`
            }
            return {data, set}
        }
    }).mount("#app")
</script>
</body>
</html>
