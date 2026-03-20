<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset("public/product.css")}}">
    <script src="{{asset("public/vue.global.js")}}"></script>
</head>
<body>
<div id="app">
    <nav>
        <h1>管理產品</h1>
        <div>
            <button onclick="location.href='company'">管理公司</button>
            <button onclick="location.href='product'">管理產品</button>
            <button onclick="location.href='user'">管理使用者</button>
        </div>
        <button onclick="location.href='set_product'">新增產品</button>
        <button onclick="location.href='logout'">登出</button>
    </nav>
    <div class="box">
        <p>產品名稱</p>
        <p>GTIN</p>
        <p>描述</p>
        <p>品牌名稱</p>
        <p>原產國</p>
        <p>總重</p>
        <p>淨重</p>
        <p>重量單位</p>
        <p>圖片</p>
        <p>操作</p>
    </div>
    <div class="box" v-for="item in data">
        <p>@{{item.name}}</p>
        <p>@{{item.GTIN}}</p>
        <p>@{{item.description}}</p>
        <p>@{{item.brand}}</p>
        <p>@{{item.country}}</p>
        <p>@{{item.weight}}</p>
        <p>@{{item.content_weight}}</p>
        <p>@{{item.weight_unit}}</p>
        <p><img src="{{asset("public/image/img.png")}}" alt=""></p>
        <p>
            <button>修改</button>
            <button>刪除</button>
        </p>
    </div>
</div>
<script>
    const {ref} = Vue
    Vue.createApp({
        setup(){
            let data = ref(@json($data))
            console.log(data.value)
            return {data}
        }
    }).mount("#app")
</script>
</body>
</html>
