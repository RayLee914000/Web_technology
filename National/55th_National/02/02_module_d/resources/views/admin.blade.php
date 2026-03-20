<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>管理頁面</title>
    <link rel="stylesheet" href="{{asset('public/style.css')}}">
    <script src="{{asset("public/vue.js")}}"></script>
</head>
<body>
<div id="app">
    <h2>公司資訊</h2>
    <div class="company">
        <p>公司名</p>
        <p>公司地址</p>
        <p>公司電話號碼</p>
        <p>公司電子郵件地址</p>
        <p>擁有者姓名</p>
        <p>擁有者手機號碼</p>
        <p>擁有者電子郵件地址</p>
        <p>聯絡人姓名</p>
        <p>聯絡人手機號碼</p>
        <p>聯絡人電子郵件地址</p>
    </div>
    <div class="company">
        <p>name1</p>
        <p>address1</p>
        <p>1234567890</p>
        <p>email1@gmail</p>
        <p>people_name1</p>
        <p>people_mobile1</p>
        <p>people_email1</p>
        <p>people_name2</p>
        <p>people_mobile2</p>
        <p>people_email2</p>
    </div>
    <div class="company">
        <p>name2</p>
        <p>address2</p>
        <p>0987654321</p>
        <p>email1@gmai2</p>
        <p>people_name2</p>
        <p>people_mobile2</p>
        <p>people_email2</p>
        <p>people_name1</p>
        <p>people_mobile1</p>
        <p>people_email1</p>
    </div>
    <h2>停用公司</h2>
    <div class="company">
        <p>公司名稱</p>
        <p>公司地址</p>
        <p>公司電話號碼</p>
        <p>公司電子郵件地址</p>
        <p>擁有者姓名</p>
        <p>擁有者手機號碼</p>
        <p>擁有者電子郵件地址</p>
        <p>聯絡人姓名</p>
        <p>聯絡人手機號碼</p>
        <p>聯絡人電子郵件地址</p>
    </div>
    <div class="company">
        <p>name3</p>
        <p>address3</p>
        <p>12308367393</p>
        <p>email1@gmai3</p>
        <p>people_name3</p>
        <p>people_mobile3</p>
        <p>people_email3</p>
        <p>people_name4</p>
        <p>people_mobile4</p>
        <p>people_email4</p>
    </div>
    <h2>所有產品</h2>
    <div class="company">
        <p>產品名稱</p>
        <p>產品法語名稱</p>
        <p>GTIN</p>
        <p>描述</p>
        <p>法語描述</p>
        <p>產品品牌名稱</p>
        <p>產品原產國</p>
        <p>產品總重</p>
        <p>產品淨重</p>
        <p>產品重量單位</p>
    </div>
    <div class="company">
        <p>name1</p>
        <p>french1</p>
        <p>3124567890123</p>
        <p>description</p>
        <p>description_french</p>
        <p>brand</p>
        <p>country</p>
        <p>100</p>
        <p>58</p>
        <p>kg</p>
    </div>
    <div class="company">
        <p>name2</p>
        <p>french2</p>
        <p>3134567890123</p>
        <p>description2</p>
        <p>description_french2</p>
        <p>brand2</p>
        <p>country2</p>
        <p>10</p>
        <p>8</p>
        <p>g</p>
    </div>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let d = ref("ssdf")
            let company = ref([
                {
                    "id" : 1,
                    "name" : "name1",
                    "address" : "address1",
                    "telephone" : "1234567890",
                    "email" : "email1@gmail",
                    "owner" : 1,
                    "contact" : 2,
                    "show" : true
                },
                {
                    "id" : 2,
                    "name" : "name2",
                    "address" : "address2",
                    "telephone" : "0987654321",
                    "email" : "email2@gmail",
                    "owner" : 2,
                    "contact" : 1,
                    "show" : true
                },
                {
                    "id" : 3,
                    "name" : "name3",
                    "address" : "address3",
                    "telephone" : "5432109876",
                    "email" : "email3@gmail",
                    "owner" : 3,
                    "contact" : 4,
                    "show" : false
                },
            ])
            let product = ref([
                {
                    "id" : 1,
                    "name" : "name1",
                    "name_french" : "french1",
                    "GTIN" : 3124567890123,
                    "description" : "description",
                    "description_french" : "description_french",
                    "brand" : "brand",
                    "country" : "country",
                    "weight" : 100,
                    "content_weight" : 58,
                    "weight_unit" : "kg",
                    "company" : 1,
                    "show" : true
                },
                {
                    "id" : 2,
                    "name" : "name2",
                    "name_french" : "french2",
                    "GTIN" : 3134567890123,
                    "description" : "description2",
                    "description_french" : "description_french2",
                    "brand" : "brand2",
                    "country" : "country2",
                    "weight" : 10,
                    "content_weight" : 8,
                    "weight_unit" : "g",
                    "company" : 2,
                    "show" : true
                },
                {
                    "id" : 3,
                    "name" : "name3",
                    "name_french" : "french",
                    "GTIN" : 3124562890122,
                    "description" : "description3",
                    "description_french" : "description_french3",
                    "brand" : "brand3",
                    "country" : "country3",
                    "weight" : 123,
                    "content_weight" : 100,
                    "weight_unit" : "T",
                    "company" : 3,
                    "show" : false
                },
            ])
            console.log(company.value)
            return{company, product, d}
        }
    }).mount("#app")
</script>
</body>
</html>
