<script setup>
import * as JS from "../function.js";
import {useRouter} from "vue-router";
import {onMounted, computed} from "vue";
import {delOrder} from "../function.js";
const router = useRouter()
const getOut = async() => {
  JS.exit()
  router.push('/')
}

const record = computed(() => {
  let r = JS.record.item
  r = r.filter((e => {
    return e.Table === JS.data.TableNumber
  }))
  if(r[0] === undefined) return {}
  else return r[0]
})

const menu = computed(() => {
  let data = JS.menu
  if(JS.order.mode !== "all"){
    data = data.filter((e) => {
      return e.mode === JS.order.mode
    })
  }
  if(JS.order.select!==""){
    data = data.filter((e) => {
      return e.name.includes(JS.order.select)
    })
  }
 return data
})
const sendResult = () => {
  if(JS.order.item.length === 0){
    alert("請選擇餐點")
  }else{
    router.push("check")
  }
}
onMounted(async() => {
  let data = await JS.getData("data")
  for (const key in data) {
    JS.data[key] = data[key];
  }
  let order = await JS.getData("order")
  for (const key in order) {
    JS.order[key] = order[key];
  }
  let record = await JS.getData("record")
  for (const key in record) {
    JS.record[key] = record[key];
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
  <div style="width: 100vw; height: calc(100vh - 152px); display: flex">
    <main id="main">
      <ul id="category" class="list">
        <li class="item type" :class="(JS.order.mode === 'all')?'selected':'option'" @click="JS.order.mode='all';JS.save()">全部</li>
        <li class="item type" :class="(JS.order.mode === 'today')?'selected':'option'" @click="JS.order.mode='today';JS.save()">今日特餐</li>
        <li class="item type" :class="(JS.order.mode === 'toast')?'selected':'option'" @click="JS.order.mode='toast';JS.save()">吐司</li>
        <li class="item type" :class="(JS.order.mode === 'burger')?'selected':'option'" @click="JS.order.mode='burger';JS.save()">漢堡</li>
        <li class="item type" :class="(JS.order.mode === 'snack')?'selected':'option'" @click="JS.order.mode='snack';JS.save()">點心</li>
        <li class="item type" :class="(JS.order.mode === 'drink')?'selected':'option'" @click="JS.order.mode='drink';JS.save()">飲品</li>
      </ul>
      <div id="menu">
        <div class="item" v-for="(item) in menu">
          <div style="width: 100%; height: 200px; display: flex; align-items: center;justify-content: center">
            <img class="meal" :src="item.image" alt="">
          </div>
          <div style="display: flex; justify-content: space-between;align-items: center; margin: 0 15px">
            <div>
              <div class="meal-name">{{ item.name }}</div>
              <div class="meal-price">NT${{item.price}}</div>
            </div>
            <button id="addMeal" style="" @click="JS.addOrder(item.id)">+</button>
          </div>
        </div>
      </div>
    </main>
    <aside id="aside">
      <h2 style="width: 80%; background: whitesmoke; padding: 10px 5px;text-align: center;margin-bottom: 10px">{{JS.data.Mode?"內用":"外帶"}}：{{JS.data.PeopleCount}}人</h2>
      <div style="width: 100%; display: flex; justify-content: space-around; padding-bottom: 10px">
        <button id="yetOrderBtn btn" :class="(JS.order.state)?'selected':'option'" @click="JS.order.state=true;JS.save()">未點</button>
        <button id="haveOrderedBtn btn" :class="(JS.order.state)?'option':'selected'" @click="JS.order.state=false;JS.save()">已點</button>
      </div>
      <ul id="yetOrderList" class="list" v-if="JS.order.state">
        <li class="item" v-for="item in JS.order.item">
          <div style="display: flex">
            <p class="name">{{ item.name }}</p>
            <p class="num">NT${{item.price}}</p>
          </div>
          <div style="display: flex">
            <button class="delete" style="font-size: 20px" @click="delOrder(item.name)">刪除</button>
            <p class="amount">x{{item.num}}</p>
          </div>
        </li>
      </ul>
      <ul id="haveOrderedList" class="list" v-else>
        <li class="item" v-for="item in record.item">
          <div style="display: flex">
            <p class="name">{{ item.name }}</p>
            <p class="num">NT${{item.price}}</p>
          </div>
          <div style="display: flex">
            <p></p>
            <p class="amount">x{{item.num}}</p>
          </div>
        </li>
      </ul>
    </aside>
  </div>

  <footer id="footer">
    <div >
      <h2 style="color: white; font-size: 25px">桌號：{{ JS.data.TableNumber }}</h2>
    </div>
    <div>
      <div class="total-price" style="color: white; margin-right: 10px">總計：{{JS.order.total}}元</div>
      <button id="checkout" @click="sendResult()">結帳</button>
    </div>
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
  footer{
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  footer > div{
    display: flex;
    align-items: center;
    font-size: 25px;
    justify-content: space-between;
  }
  main{
    width: 80%;
  }
  #menu > .item{
    box-shadow: 0 5px 10px lightgray;
    border-radius: 8px;
    padding: 10px;
    margin: 10px;
  }
  img{
    object-fit: cover;
    width: 85%;
    height: 85%;
  }
  main>#menu{
    height: calc(100% - 73px);
    overflow-y: auto;
    margin: 10px;
    display: grid;
    grid-template-columns: repeat(4,1fr);
    grid-template-rows: repeat(auto-fill, 300px);
  }
  main > ul{
    margin-top: 10px;
    width: 100%;
    display: flex;
    justify-content: space-around;
    align-items: center;
  }
  main > ul > li{
    background: white;
    border: 1px solid lightsalmon;
    color: lightsalmon;
    width: 100px;
    text-align: center;
    padding: 10px 5px 10px 5px;
    border-radius: 10px;
    cursor: pointer;
  }
  aside{
    width: 20%;
    background: whitesmoke;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  li{
    list-style: none;
  }
  #addMeal{
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 5px 10px;
  }
  button{
    border-radius: 8px;
    font-size: 25px;
    padding: 5px 10px;
  }
  .list {
    width: 90%;
  }
  #category{
    width: 100%;
    display: flex;
    justify-content: space-around;
  }
  .list > li > div{
    margin-top: 10px;
    display: flex;
    height: 30px;
    align-items: center;
    justify-content: space-between;
  }
  #haveOrderedList, #yetOrderList{
    height: calc(100% - 62px - 54px);
    overflow-y: auto;
  }
  .meal-name{
    font-weight: bold;
  }
  .meal-price{
    font-size: 13px;
  }
</style>