<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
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
        <button :class="(selected=='comment')?'cancel':'btn'" @click="selected='comment'">留言管理</button>
        <button :class="(selected=='book')?'cancel':'btn'" @click="selected='book'">訂房管理</button>
        <button :class="(selected=='order')?'cancel':'btn'" @click="selected='order'">訂餐館裡</button>
    </div>
    <div class="box">
        <div class="content" v-if="selected=='comment'">
            <div>姓名</div>
            <div>E-mail</div>
            <div>電話</div>
            <div>內容</div>
            <div></div>
            <div></div>
        </div>
        <div class="content" v-if="selected=='comment'" v-for="(item, idx) in comments">
            <div>{{item.name}}</div>
            <div>{{item.email}}</div>
            <div>{{item.phone}}</div>
            <div>{{item.content}}</div>
            <div>
                <button class="btn" @click="reply(id)">回覆</button>
                <button :class="(item.top==1)?'btn':'cancel'" @click="top(item.id, item.top)">置頂</button>
            </div>
            <div>
                <button class="btn" @click="set_comment(item.id)">編輯</button>
                <button class="btn" @click="del_comment(item.id)">刪除</button>
            </div>
        </div>
        <div class="content" v-if="selected=='book'">
            <div>訂房編號</div>
            <div>E-mail</div>
            <div>入住日期</div>
            <div>退房日期</div>
            <div>房號</div>
            <div></div>
        </div>
        <div class="content" v-if="selected=='book'" v-for="(item, idx) in books">
            <div>{{item.room_id}}</div>
            <div>{{item.email}}</div>
            <div>{{item.first}}</div>
            <div>{{item.last}}</div>
            <div>Room{{item.room.toString()}}</div>
            <div>
                <button class="btn" @click="set_book(item.id)">編輯</button>
                <button class="btn" @click="del_book(item.id)">刪除</button>
            </div>
        </div>
        <div class="content" v-if="selected=='order'">
            <div style="width: 50%;">內容</div>
            <div style="width: 50%;">總價</div>
        </div>
        <div class="content" v-if="selected=='order'" v-for="(item, idx) in orders">
            <div style="width: 50%;">{{item.content}}</div>
            <div style="width: 50%;">{{item.sum}}</div>
        </div>
    </div>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let selected = ref("comment")
            let comments = ref([])
            let books = ref([])
            let orders = ref([])
            
            let reply = async(id) => {
                let content = ""
                if(content = prompt("回覆內容：")){
                    let resqeust = await fetch(`api.php?reply=${content}&id=${id}`)
                    location.reload()
                }
            }

            let top = async(id, state) => {
                let resquest = await fetch(`api.php?top=${(state+1)%2}&id=${id}`)
                location.reload()
            }

            let set_comment = (id) => {
                location.href=`set_comment.php?id=${id}`
            }

            let del_comment = async(id) => {
                if(confirm("確定要刪除嗎？")){
                    let resquest = await fetch(`api.php?delete_comment&id=${id}`)
                    location.reload()
                }
            }

            let set_book = (id) => {
                location.href=`set_book.php?id=${id}`
            }

            let del_book = async(id) => {
                if(confirm("確定要刪除嗎？")){
                    let resquest = await fetch(`api.php?del_book&id=${id}`)
                    location.reload()
                }
            }

            onMounted(async() => {
                let resquest = await fetch(`api.php?all_comment`)
                let json = await resquest.json()
                json.forEach(e => comments.value.push(e))
                resquest = await fetch(`api.php?all_book`)
                json = await resquest.json()
                json.forEach(e =>{
                    let d = new Date(e.first)
                    e.first = d.getFullYear()+"-" + (d.getMonth()+1)+"-"+d.getDate()
                    d = new Date(e.last)
                    e.last = d.getFullYear()+"-" + (d.getMonth()+1)+"-"+d.getDate()
                    books.value.push(e)
                })
                resquest = await fetch(`api.php?all_order`)
                json = await resquest.json()
                json.forEach(e => orders.value.push(e))
            })
            return{selected, comments, books, orders, reply, top, set_comment, del_comment, set_book, del_book}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .box{
        justify-content: start;
    }
    .content{
        margin-top: 15px;
        width: 95%; height: 75px;
        display: flex;
        align-items: center;
        justify-content: space-around;
        border: 1px solid cornflowerblue;
        border-radius: 8px;
    }
    .content > div{
        width: calc(100% / 6);
        text-align: center;
    }
</style>