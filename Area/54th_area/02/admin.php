<?php
    session_start();
    if(!isset($_SESSION['login'])){
        header("location=login.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="vue3.js"></script>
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
        <div class="data" style="height: 75px;" v-if="selected=='comment'">
            <div>姓名</div>
            <div>E-mail</div>
            <div>電話</div>
            <div>內容</div>
            <div></div>
            <div></div>
        </div>
        <div class="data" v-for="(item, idx) in comments" v-if="selected=='comment'">
            <div>{{item.name}}</div>
            <div>{{item.email}}</div>
            <div>{{item.phone}}</div>
            <div>{{item.content}}</div>
            <div>
                <button class="btn" @click="reply(item.id)">回覆</button>
                <button class="btn" v-if="item.top==1" @click="top(idx)">置頂</button>
                <button class="cancel" v-else @click="top(idx)">置頂</button>
            </div>
            <div>
                <button class="btn" @click="set_comment(item.id)">編輯</button>
                <button class="btn" @click="del_comment(item.id)">刪除</button>
            </div>
        </div>
        <div class="data" v-if="selected=='order'">
            <div>內容</div>
            <div>總價</div>
        </div>
        <div class="data" v-for="item in orders" v-if="selected=='order'">
            <div>{{item.content}}</div>
            <div>{{item.sum}}</div>
        </div>
        <div class="data" v-if="selected=='book'">
            <div>訂房編號</div>
            <div>姓名</div>
            <div>E-mail</div>
            <div>入住日期</div>
            <div>退房前日</div>
            <div></div>
        </div>
        <div class="data" v-for="(item, idx) in books" v-if="selected=='book'">
            <div>{{item.room_id}}</div>
            <div>{{item.name}}</div>
            <div>{{item.email}}</div>
            <div>{{item.first}}</div>
            <div>{{item.last}}</div>
            <div>
                <button class="btn" @click="set_book(item.id)">編輯</button>
                <button class="btn" @click="del_book(item.id)">刪除</button>
            </div>
        </div>
    </div>
</div>
<script>
    const {ref, reactive, onMounted, Computed} = Vue
    Vue.createApp({
        setup(){
            let selected = ref("comment")
            let comments = ref([])
            let books = ref([])
            let orders = ref([])

            let set_book = (id) => {
                location.href=`set_book.php?id=${id}`
            }

            let del_book = async(id) => {
                if(confirm("確定要刪除嗎？")){
                    let resquest = await fetch(`api.php?delete_book&id=${id}`)
                    location.reload()
                }
            }

            let reply = async(id) => {
                let re = ""
                if(re = prompt("請輸入回覆內容")){
                    let resquest = await fetch(`api.php?reply&id=${id}&content=${re}`)
                }
            }

            let top = async(idx) => {
                let state = (comments.value[idx].top==1)?0:1
                let resquest = await fetch(`api.php?top&id=${comments.value[idx].id}&state=${state}`)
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

            onMounted(async() => {
                let resquest = await fetch("api.php?all_comment")
                let json = await resquest.json()
                json.forEach(e => {
                    comments.value.push(e)
                })
                resquest = await fetch("api.php?all_book")
                json = await resquest.json()
                json.forEach(e => {
                    let d = new Date(e.first)
                    e.first = d.getFullYear()+"-"+(d.getMonth()+1)+"-"+d.getDate()
                    d = new Date(e.last)
                    e.last = d.getFullYear()+"-"+(d.getMonth()+1)+"-"+d.getDate()
                    books.value.push(e)
                })
                resquest = await fetch("api.php?all_order")
                json = await resquest.json()
                json.forEach(e => {
                    orders.value.push(e)
                })
            })

            return{selected, comments, books, orders, set_comment, del_comment, top, reply, set_book, del_book}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .box{
        justify-content: start;
        overflow-y: auto;
    }
    .data{
        width: 80%; height: 100px;
        display: flex;
        align-items: center;
        justify-content: space-around;
        border: 1px solid cornflowerblue;
        border-radius: 8px;
        margin: 8px;
    }
    .data > div{
        display: flex;
        width: 200px;
        overflow: hidden;
        justify-content: center;
        align-items: center;
    }
</style>