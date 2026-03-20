<?php
    session_start();
    if(!isset($_SESSION['login'])){
        header("location:login.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        <button :class="(select=='comment')?'btn':'cancel'" @click="select='comment'">留言管理</button>
        <button :class="(select=='book')?'btn':'cancel'" @click="select='book'">訂房管理</button>
        <button :class="(select=='order')?'btn':'cancel'" @click="select='order'">訂餐管理</button>
    </div>
    <div class="box">
        <div class="content" v-if="select=='comment'">
            <p>姓名</p>
            <p>E-mail</p>
            <p>電話</p>
            <p>內容</p>
            <p></p>
            <p></p>
        </div>
        <div class="content" v-if="select=='comment'" v-for="(item, idx) in comments">
            <p>{{item.name}}</p>
            <p>{{item.email}}</p>
            <p>{{item.phone}}</p>
            <p style="overflow: hidden;">{{item.content}}</p>
            <p style="display: flex;">
                <button class="btn" @click="set_comment(item.id)">編輯</button>
                <button class="cancel" @click="del_comment(item.id)">刪除</button>
            </p>
            <p>
                <button class="btn" @click="reply(item.id)">回復</button>
                <button v-if="item.top==1" class="btn" @click="top(idx)">置頂</button>
                <button v-else class="cancel" @click="top(idx)">置頂</button>
            </p>
        </div>

        <div class="content" v-if="select=='book'">
            <p>訂房編號</p>
            <p>姓名</p>
            <p>E-mail</p>
            <p>入住日期</p>
            <p>退房前日</p>
            <p></p>
        </div>
        <div class="content" v-if="select=='book'" v-for="(item, idx) in books">
            <p>{{item.room_id}}</p>
            <p>{{item.name}}</p>
            <p>{{item.email}}</p>
            <p>{{item.first}}</p>
            <p>{{item.last}}</p>
            <p style="display: flex;">
                <button class="btn" @click="set_book(item.id)">編輯</button>
                <button class="cancel" @click="del_book(item.id)">刪除</button>
            </p>
        </div>

        <div class="content" v-if="select=='order'">
            <p style="width: 45%;">內容</p>
            <p style="width: 45%;">價格</p>
        </div>
        <div class="content" v-if="select=='order'" v-for="(item, idx) in orders">
            <p style="width: 45%;">{{item.content}}</p>
            <p style="width: 45%;">{{item.sum}}</p>
        </div>
    </div>
    <div class="send">
        <div class="btn" @click="logout">登出</div>
    </div>
</div>
<script>
    const {ref, reactive, onMounted, computed} = Vue
    Vue.createApp({
        setup(){
            let select = ref("comment")
            let comments = ref([])
            let books = ref([])
            let orders = ref([])

            const reply = async(id) => {
                if(rep = prompt("回覆內容：")){
                    let resquest = await fetch(`api.php?reply=${rep}&id=${id}`)
                    getData()
                }
            }

            const set_book = (id) => {
                location.href=`set_book.php?id=${id}`
            }

            const del_book = async(id) => {
                if(confirm("確定要刪除嗎？")){
                    let resquest = await fetch(`api.php?delete_comment&id=${id}`)
                    getData()
                }
            }

            const set_comment = (id) => {
                location.href=`set_comment.php?id=${id}`
            }

            const del_comment = async(id) => {
                if(confirm("確定要刪除嗎？")){
                    let resquest = await fetch(`api.php?delete_comment&id=${id}`)
                    getData()
                }
            }

            const top = async(idx) => {
                let state = comments.value[idx].top
                state = (state + 1) % 2
                let resquest = await fetch(`api.php?top&id=${comments.value[idx].id}&state=${state}`)
                getData()
            }

            const logout = async() => {
                let resquest = await fetch("api.php?logout")
                alert("登出成功")
                location.href='login.php'
            }

            const getData = async() =>{
                comments.value = []
                books.value = []
                orders.value = []
                let resquest = await fetch("api.php?get_all_comment")
                let json = await resquest.json()
                json.forEach( e => {
                    comments.value.push(e)
                });
                resquest = await fetch("api.php?get_all_books")
                json = await resquest.json()
                json.forEach( e => {
                    let time = new Date(e.first)
                    let date = time.getFullYear() + "-" + (time.getMonth() + 1).toString().padStart(2, "0") + "-" + time.getDate().toString().padStart(2, "0")
                    e.first = date
                    time = new Date(e.last)
                    date = time.getFullYear() + "-" + (time.getMonth() + 1).toString().padStart(2, "0") + "-" + time.getDate().toString().padStart(2, "0")
                    e.last = date
                    books.value.push(e)
                });
                resquest = await fetch("api.php?get_all_orders")
                json = await resquest.json()
                json.forEach( e => {
                    orders.value.push(e)
                });
            }

            onMounted(() => {
                getData()
            })

            return{select, logout, comments, books, orders, set_comment, del_comment, top, set_book, del_book, reply}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .box{
        overflow-y: auto;
        justify-content: flex-start;
    }
    .content{
        margin: 10px;
        width: 80%;
        height: 100px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: space-around;
        border: 1px solid cornflowerblue;
    }
    .content > p{
        font-size: 20px;
        width: 200px;
        text-align: center;
    }
</style>