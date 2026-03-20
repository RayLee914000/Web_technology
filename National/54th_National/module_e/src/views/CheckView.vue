<script setup>
import * as JS from "../function.js";
import {onMounted} from "vue";
import {useRouter} from "vue-router";

const router = useRouter()

const getOut = () => {
  JS.exit()
  router.push('/')
}
const goback = () => {
  router.push('/order')
}
const pay = () => {
  router.push("/result")
}
onMounted(async() => {
  let data = await JS.getData("data")
  for(let d in data){
    JS.data[d] = data[d]
  }
  let order = await JS.getData("order")
  for(let d in order){
    JS.order[d] = order[d]
  }
})
</script>

<template>
  <header id="header">
    <h1 id="logo">龍呷某飽尚厚來點餐</h1>
    <form id="search">
      <input type="text" name="search" placeholder="搜尋" v-model="JS.order.select" @input="JS.save()">
    </form>
    <button id="edit" @click="getOut">離開點餐</button>
  </header>
  <main id="main">
    <div style="width: 100%; display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px">
      <div style="display: flex; align-items: center">
        <h1 id="title" style="text-decoration: underline">確認點餐</h1>
        <h2 style="margin-left: 25px">桌號：{{JS.data.TableNumber}}</h2>
      </div>
      <h2>{{(JS.data.Mode)?"內用":"外帶"}}：{{JS.data.PeopleCount}}人</h2>
    </div>
    <div style="height: calc(100% - 150px); overflow-y: auto; margin-top: 50px">
      <ul id="orderList" class="list">
        <li class="item" v-for="item in JS.order.item">
          <div>
            <p class="name">{{item.name}}</p>
            <p class="num">x{{item.num}}</p>
          </div>
          <div>
            <p></p>
            <p class="amount">{{item.price}}元</p>
          </div>
        </li>
      </ul>
    </div>
    <span class="total">總計：{{JS.order.total}}元</span>
  </main>
  <footer id="footer">
    <button id="return" @click="goback">返回點餐頁</button>
    <button id="byCash" @click="pay">現金付款</button>
  </footer>
</template>

<style scoped>
  form{
    width: 45%;
  }
  form > input{
    font-size: 25px;
    width: 100%;
    border: 1px solid lightgray;
    padding: 5px 10px 5px 10px;
    border-radius: 8px;
  }
  button{
    font-size: 25px;
    padding: 5px 10px;
    border-radius: 8px;
  }
  main{
    width: 85vw;
    height: calc(100vh - 152px);
    position: relative;
  }
  footer{
    display: flex;
    justify-content: space-between;
  }
  .total{
    position: absolute;
    bottom: 0; right: 0;
    font-size: 25px;
  }
  li{
    list-style: none;
  }
  .list{
    width: 100%;
  }
  .item{
    width: 100%;
    border-bottom: 1px solid black;
  }
  .item > div{
    display: flex;
    width: 100%;
    justify-content: space-between;
    font-size: 25px;
    margin-bottom: 10px;
  }
</style>