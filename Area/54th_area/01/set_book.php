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
        <h1>訪客訂房 選擇訂房資訊</h1>
    </div>
    <div class="box" style="flex-direction: row;">
        <div class="data">
            <div class="data_title">
                <p style="cursor: pointer;" @click="setMonth(-1)">前一個月<<</p>
                <p style="user-select: none;">{{year}}年 {{month}}月</p>
                <p style="cursor: pointer;" @click="setMonth(1)">>>下一個月</p>
            </div>
            <table border="1">
                <tr class="week">
                    <td>日</td>
                    <td>一</td>
                    <td>二</td>
                    <td>三</td>
                    <td>四</td>
                    <td>五</td>
                    <td>六</td>
                </tr>
                <tr v-for="(item, idx) in DayForMonth">
                    <td v-for="i in 7" @click="DaySelect(idx, i-1)" :style="{background: (DayState(idx, i-1))?'yellow':'white'}">
                        <p>{{item[i-1][0]}}</p>
                        <p v-if="item[i-1][0] != undefined">$5000/{{item[i-1][1]}}間</p>
                    </td>
                </tr>
            </table>
        </div>
        <div class="data">
            <div class="input">
                <select>
                    <option value="">1間</option>
                </select>
                <label for="">訂房間數</label>
            </div>
            <div class="input">
                <input type="text" :value="day_num+'天'" disabled>
                <label>入住天數</label>
            </div>
            <div style="width: 100%;display: flex; align-items: center; justify-content: space-around;">
                <div class="input" style="width: 40%;">
                    <input type="text" v-model="first_day" disabled>
                    <label>入住日期</label>
                </div>
                <p style="background-color: cornflowerblue; color: white;padding: 5px;border-radius: 8px;position: relative; left: 15px;">到</p>
                <div class="input" style="width: 40%;">
                    <input type="text" v-model="last_day" disabled>
                    <label>退房前日</label>
                </div>
            </div>
            <div class="input" style="width: 30%;">
                <input type="text" :value="'Room'+room" disabled>
                <label>房號</label>
            </div>
            <div style="width: 100%; display: flex; align-items: center; justify-content: space-around;">
                <button class="btn" @click="AutoSelectRoom">自動產生房間</button>
                <button class="btn" @click="SelectRoom">選擇房號</button>
            </div>
            <div class="send">
                <button class="cancel" @click="cancel">取消</button>
                <button class="btn" @click="check = true">確定訂房</button>
            </div>
        </div>
    </div>
    <div class="check" v-if="check">
        <div class="title">
            <h1>訪客訂房 已選擇的訂房資訊再確認</h1>
        </div>
        <div class="box">
            <div class="input">
                <input disabled type="text" :value="'1間'">
                <label>訂房間數</label>
            </div>
            <div class="input">
                <input disabled type="text" :value="'Room'+room">
                <label>房號</label>
            </div>
            <div class="input">
                <input disabled type="text" :value="day_num+'天'">
                <label>入住天數</label>
            </div>
            <div class="input">
                <input disabled type="text" :value="'$' + (day_num*5000).toLocaleString() + '元'">
                <label>總金額</label>
            </div>
            <div class="input">
                <input disabled type="text" :value="'$' + (day_num*5000*0.3).toLocaleString() + '元(總金額之30%)'">
                <label>需付討金</label>
            </div>
            <div class="send">
                <button class="cancel" @click="check = false">取消</button>
                <button class="btn" @click="send">確定訂房</button>
            </div>
        </div>
    </div>
    <div v-if="select" class="select">
        <div class="title">
            <h1>訪客訂房 選擇房間</h1>
        </div>
        <div class="box">
            <h1>{{first_day}}</h1>
            <div v-for="i in 2" style="display: flex;">
                <div v-for="j in 4" class="room" :style="{background:(!roomstate[(i-1)*4+j-1])?'blue':(select_room == (i-1)*4+j-1)?'yellow':'white'}" @click="select_room = (!roomstate[(i-1)*4+j-1])?select_room:(i-1)*4+j-1">
                    <p>Room{{(i-1) * 4 + j}}</p>
                    <p>{{(!roomstate[(i-1)*4+j-1])?'已訂':'空房'}}</p>
                </div>
            </div>

            <div class="send">
                <button class="cancel" @click="select=false">放棄離開</button>
                <button class="btn" @click="select_room = room - 1">取消選取</button>
                <button class="btn" @click="room=select_room + 1;select=false">確定選取</button>
            </div>
        </div>
    </div>
</div>
<script>
    const {ref, reactive, onMounted, computed} = Vue
    Vue.createApp({
        setup(){
            let year = ref(2024)
            let month = ref(3)
            let DayForMonth = ref([])
            let first = ref(null)
            let last = ref(null)
            let day_num = ref(0)
            let first_day = ref("")
            let last_day = ref("")
            let room = ref(0)
            let roomstate = ref([true,true,true,true,true,true,true,true])
            let select = ref(false)
            let select_room = ref(null)
            let check = ref(false)


            const AutoSelectRoom = async() => {
                if(first.value == null){
                    alert("請先選擇日期")
                    return
                }
                roomstate.value = [true,true,true,true,true,true,true,true,]
                for(let i = first.value; i <= last.value; i+=86400000){
                    let resquest = await fetch(`api.php?room_num&time=${i}`);
                    let json = await resquest.json()
                    json.forEach(element => {
                        roomstate.value[element.room - 1] = false
                    });
                }
                if(!roomstate.value.includes(true)){
                    alert("沒有符合的房間")
                    return
                }
                let rand = Math.floor(Math.random() * 8)
                while(!roomstate.value[rand])
                    rand = Math.floor(Math.random() * 8)
                room.value = rand + 1
                select_room.value = rand
            }

            const SelectRoom = async() => {
                if(first.value == null){
                    alert("請先選擇日期")
                    return
                }
                if(first.value != last.value){
                    alert("單日才可使用")
                    return
                }
                select_room.value = room.value - 1
                roomstate.value = [true,true,true,true,true,true,true,true,]
                for(let i = first.value; i <= last.value; i+=86400000){
                    let resquest = await fetch(`api.php?set_room_num&time=${i}&id=${<?=$_GET['id']?>}`);
                    let json = await resquest.json()
                    json.forEach(element => {
                        roomstate.value[element.room - 1] = false
                    });
                }
                select.value = true
            }
            
            const cancel = () => {
                select_room.value = null
                first.value = null
                last.value = null
                day_num.value = 0
                first_day.value = ""
                last_day.value = ""
                room.value = ""
            }

            const send = () => {
                if(first.value == null){
                    alert("請先選擇日期")
                }else if(room.value == 0){
                    alert("請先選擇房間")
                }else{
                    localStorage.setItem("first", first.value)
                    localStorage.setItem("last", last.value)
                    localStorage.setItem("room", room.value)
                    location.href=`set_data.php?id=${<?=$_GET['id']?>}`
                }
            }

            let setMonth = (idx) => {
                month.value += idx
                if(month.value == 13){
                    month.value = 1
                    year.value++
                }
                if(month.value == 0){
                    month.value = 12
                    year.value--
                }
                DayData()
            }

            let DaySelect = (i, j) => {
                if(DayForMonth.value[i][j][0] == undefined) return
                let Week = ["日","一","二","三","四","五","六"]
                let date = new Date(year.value, month.value - 1, DayForMonth.value[i][j][0])
                let time = date.getTime()
                let day = date.getFullYear() + "-" + (date.getMonth() + 1).toString().padStart(2,"0") + "-" + (date.getDate()).toString().padStart(2,"0") + "星期" + Week[date.getDay()]
                if(first.value == null){
                    first.value = time
                    last.value = time
                    first_day.value = day
                    last_day.value = day
                }
                if(time >= first.value && first.value == last.value){
                    last.value = time
                    last_day.value = day
                }
                day_num.value = (last.value - first.value) / 86400000 + 1
            }
            
            let DayState = (i, j) => {
                if(first.value == null)
                    return false
                let time = new Date(year.value, month.value - 1, DayForMonth.value[i][j][0]).getTime()
                return first.value <= time && last.value >= time
            }

            let DayData = async() => {
                let num = new Date(year.value, month.value, 0).getDate()
                let idx = 0
                DayForMonth.value = []
                DayForMonth.value.push(["","","","","","",""])
                for(let i = 1; i <= num; i++){
                    let date = new Date(year.value, month.value - 1, i)
                    let resquest = await fetch(`api.php?set_room_num&time=${date.getTime()}&id=${<?=$_GET['id']?>}`)
                    let json = await resquest.json()
                    DayForMonth.value[idx][date.getDay()] = [i, 8 - json.length]
                    if(date.getDay() == 6){
                        idx++
                        DayForMonth.value.push(["","","","","","",""])
                    }
                }
            }

            onMounted(async() => {
                DayData()
                let resquest = await fetch("api.php?get_book&id=<?=$_GET['id']?>")
                let json = await resquest.json()
                room.value = json.room
                first.value = json.first
                last.value = json.last
                day_num.value = (last.value - first.value) / 86400000 + 1
                let Week = ["日","一","二","三","四","五","六"]
                let date = new Date(first.value)
                first_day.value = date.getFullYear() + "-" + (date.getMonth() + 1).toString().padStart(2,"0") + "-" + (date.getDate()).toString().padStart(2,"0") + "星期" + Week[date.getDay()]
                date = new Date(last.value)
                last_day.value = date.getFullYear() + "-" + (date.getMonth() + 1).toString().padStart(2,"0") + "-" + (date.getDate()).toString().padStart(2,"0") + "星期" + Week[date.getDay()]
            })
            return{
                year, month, DayForMonth, DayState, DaySelect, day_num, first_day, last_day, room, cancel, setMonth,
                AutoSelectRoom, SelectRoom, roomstate, check, select_room, send, select
            }
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .data{
        width: 45%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .data_title{
        display: flex;
        align-items: center;
        justify-content: space-around;
        color: white;
        background-color: cornflowerblue;
        width: 100%;
        border-radius: 8px;
    }
    .data_title > p{
        margin: 5px;
    }
    table{
        width: 100%;
    }
    td{
        height: 75px;
        text-align: center;
        user-select: none;
    }
    td>p{
        margin: 0;
    }
    .week > td{
        height: 35px;
    }
    .select,.check{
        background: rgb(0, 0, 0, 0.8);
        width: 100vw; height: 100vh;
        padding: 0; margin: 0;
        position: absolute;
        top: 0; left: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .room{
        width: 150px; height: 100px;
        border: 1px solid black;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        margin: 10px;
        user-select: none;
    }
    .room > p {
        margin: 5px;
    }
</style>