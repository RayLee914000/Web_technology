<script setup>
  import {useRouter} from "vue-router";
  import * as JS from "../function.js";
  import {onMounted} from "vue";
  const router = useRouter()
  const success = () => {
    if(JS.data.TableNumber !== "" && JS.data.PeopleCount !== ""){
      JS.save()
      router.push("/order")
    }else{
      alert("請輸入資料")
    }
  }
  onMounted(async() => {
    let ss = await JS.getData("data")
    for (const key in ss) {
        JS.data[key] = ss[key];
    }
  })
</script>

<template>
  <header id="header">
    <h1 id="logo">龍呷某飽尚厚來點餐</h1>
  </header>
  <main id="main">
    <h2>請輸入桌號</h2>
    <input type="text" name="table" v-model="JS.data.TableNumber" @input="JS.save()">
    <h2>請輸入人數</h2>
    <input type="text" name="headcount" v-model="JS.data.PeopleCount" @input="JS.save()">
    <h2>請選擇內用or外帶</h2>
    <div class="mode">
      <button :class="JS.data.Mode?'selected':''" @click="JS.data.Mode=true; JS.save()">內用</button>
      <button :class="JS.data.Mode?'':'selected'" @click="JS.data.Mode=false; JS.save()">外帶</button>
    </div>
  </main>
  <footer id="footer">
    <button id="confirm" @click="success">確定</button>
  </footer>
</template>

<style scoped>
  main{
    display: flex;
    flex-direction: column;
  }
  h2{
    color: gray;
  }
  main > input{
    margin-bottom: 20px;
    width: 300px;
    font-size: 25px;
    text-align: center;
    border: none;
    background: whitesmoke;
    padding: 10px 5px 10px 5px;
  }
  .mode{
    width: 310px;
    display: flex;
    justify-content: space-between;
  }
  .mode > button{
    width: 45%;
    font-size: 25px;
    padding: 10px 5px 10px 5px;
  }
  footer {
    justify-content: center;
    padding: 0!important;
    width: 100vw!important;
  }
  footer > button{
    width: 100% !important; height:100% !important;
    font-size: 25px;
    color: white;
    border: none;
    background: salmon;
  }
</style>