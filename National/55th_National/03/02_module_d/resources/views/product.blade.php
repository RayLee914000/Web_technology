<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>product</title>
    <link rel="stylesheet" href="{{asset("product.css")}}">
    <script src="{{asset("vue.global.js")}}"></script>
</head>
<body>
    <div id="app">
        <nav>
            <h1>產品管理</h1>
            <div>
                <button class="selected" onclick="location='{{asset('company')}}'">管理公司</button>
                <button class="selected" onclick="location='{{asset('product')}}'">管理產品</button>
            </div>
            <button class="selected">新增產品</button>
            <button>登出</button>
        </nav>
        <div class="box">
            <p>產品名稱</p>
            <p>描述</p>
            <p>GTIN</p>
            <p>產品品牌名稱</p>
            <p>產品原產國</p>
            <p>產品總重</p>
            <p>產品淨重</p>
            <p>產品重量單位</p>
            <p>所屬公司</p>
            <p>圖片</p>
            <p>狀態</p>
            <p>操作</p>
        </div>
        <div class="box" v-for="item in data">
            <p>@{{ item.name }}</p>
            <p>@{{ item.description }}</p>
            <p>@{{ item.GTIN }}</p>
            <p>@{{ item.brand }}</p>
            <p>@{{ item.country }}</p>
            <p>@{{ item.weight }}</p>
            <p>@{{ item.content_weight }}</p>
            <p>@{{ item.weight_unit }}</p>
            <p>@{{ item.company.name }}</p>
            <img :src="item.image" alt="">
            <div></div>
            <div></div>
        </div>
    </div>
    <script>
        const {ref} = Vue
        Vue.createApp({
            setup(){
                let data = ref(@json($data))
                console.log(data.value)
                return{data}
            }
        }).mount("#app")
    </script>
</body>
</html>
