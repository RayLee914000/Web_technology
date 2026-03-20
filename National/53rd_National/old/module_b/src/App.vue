<template>
  <div v-if="!state" class="vw-100 vh-100 d-flex flex-column align-items-center justify-content-center">
    <nav class="nav position-absolute top-0 start-0 p-2">
      <h1 class="text-light">圖片編輯器-</h1>
      <h1 class="text-info">新增專案</h1>
    </nav>
    <div>
      <div class="input-group my-3">
        <span class="input-group-text">寬度：</span>
        <input type="number" class="form-control" placeholder="單位(px)" v-model="width">
      </div>
      <div class="input-group my-3">
        <span class="input-group-text">高度：</span>
        <input type="number" class="form-control" placeholder="單位(px)" v-model="height">
      </div>
      <div class="input-group my-3">
        <span class="input-group-text">背景：</span>
        <input type="color" class="form-control h-auto" v-model="bg">
      </div>
      <button class="btn btn-info text-light" @click="send">確認</button>
    </div>
  </div>
  <div v-else>
    <nav style="height: 8vh;background: rgb(0,0,0,0.5)" class="nav vw-100 p-2 d-flex align-items-center">
      <h1 class="text-light">圖片編輯器-</h1>
      <h1 class="text-info me-5">編輯頁面</h1>
      <div class="d-flex align-items-center ms-5">
        <button class="btn btn-info text-light ms-3" @click="newprogram">新增專案</button>
        <button class="btn btn-info text-light ms-3" @click="undo">復原</button>
        <button class="btn btn-info text-light ms-3" @click="redo">重做</button>
        <button class="btn btn-info text-light ms-3" @click="saveImage()">儲存為樣張</button>
        <button class="btn btn-info text-light ms-3" @click="download">儲存為圖片</button>
        <div class="d-flex align-items-center ms-3">
          <input type="file" class="form-control" @input="background">
        </div>
      </div>
    </nav>
    <div style="height: 90vh" class="vw-100 container-fluid">
      <div class="row h-100 w-100 d-flex">
        <aside class="col-2 h-100 border-end">
          <div class="row">
            <div class="col-6 my-2">
              <button class="btn w-100" :class="(mode=='select')?'btn-info':'btn-light'" @click="mode='select'">選取</button>
            </div>
            <div class="col-6 my-2">
              <button class="btn w-100" :class="(mode=='pen')?'btn-info':'btn-light'" @click="mode='pen'">筆刷</button>
            </div>
            <div class="col-6 my-2">
              <button class="btn w-100" :class="(mode=='paint')?'btn-info':'btn-light'" @click="mode='paint'">油漆桶</button>
            </div>
            <div class="col-6 my-2">
              <button class="btn w-100 btn-info" @click="openModal">樣張</button>
            </div>
            <div class="col-6 my-2">
              <input type="color" class="w-100" v-model="color">
            </div>
            <div class="col-6 my-2 d-flex align-items-center">
              <input type="range" v-model="lineWidth">
            </div>
            <hr class="w-100 bg-light my-2">
            <div class="col-6 my-2">
              <button class="btn w-100 btn-info" @click="createLayout">新增圖層</button>
            </div>
            <div class="col-6 my-2">
              <button class="btn w-100 btn-info" @click="deleteLayout">刪除圖層</button>
            </div>
            <hr class="w-100 bg-light my-2">
            <div style="height: 50vh;overflow: auto">
                <button class="w-100 btn my-2" v-show="!layout.delete" v-for="layout in layouts" :key="layout.id" @click="selectLayout(layout.id)" :class="(layout.select)?'btn-info':'btn-light'">{{layout.id}}</button>
            </div>
          </div>
        </aside>
        <main class="col-10 h-100 p-3">
          <div id="bg" :style="{'background':bg,'height':height+'px','width':width+'px'}">
            <LayoutComponents v-for="layout in layouts" :key="layout.id" :layout="layout"></LayoutComponents>
            <img v-if="show_image.state" draggable="false" :src="show_image.url" alt="" style="position: absolute;" :style="{'top':show_image.y+'px','left':show_image.x+'px'}">
          </div>
        </main>
      </div>
    </div>
  </div>
  <div id="modal" class="modal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h3>請選擇圖片or上傳圖片</h3>
        </div>
        <div class="modal-body">
          <img v-for="(img,idx) in images" :key="idx" :src="img" style="max-width: 300px;max-height: 100px;" alt="" @click="selectImage(idx)">
        </div>
        <div class="modal-footer">
          <input type="file" class="w-75 form-control" @input="newImage">
          <button class="btn btn-secondary text-light" @click="closeModal">Close</button>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import LayoutComponents from "@/components/LayoutComponents.vue";
import LayoutObject from "@/object/LayoutObject";
  export default {
    name:`App`,
    components:{LayoutComponents},
    data(){
      return{
        state: true,
        height:720,
        width:1280,
        bg:"#fff",
        mode:"pen",
        layouts:[],
        color:"#000",
        lineWidth: 50,
        images:[],
        history:[[]],
        historyIndex: 0,
        show_image:{
          x: 0,
          y: 0,
          url: null,
          state:false,
        }
      }
    },
    methods:{
      send(){
        if(this.height==="") this.height = 720
        if(this.width==="")this.width = 1280
        if(this.height<0||this.width<0)alert("請輸入小於0的數字")
        else{
          window.height = this.height
          window.width = this.width
          window.bg = this.bg
          this.state = true
        }
      },
      newprogram(){
        if(confirm("確定離開當前頁面？")) location.reload()
      },
      undo(){
        if(this.historyIndex===0) return;
        this.layouts = [...this.history[--this.historyIndex]]
      },
      redo(){
        console.log(this.history.length)
        if(this.historyIndex===this.history.length-1) return;
        this.layouts = [...this.history[++this.historyIndex]]
      },
      addHistory(){
        this.historyIndex++
        this.history[this.historyIndex] = []
        for(let layout of this.layouts) this.history[this.historyIndex].push(layout.clone())
        for(let i=this.historyIndex+1;i<this.history.length;i++) delete this.history[i]
      },
      openModal(){
        this.images.splice(0,this.images.length)
        // localStorage.removeItem("images")
        let data = localStorage.getItem("images")
        if(data)JSON.parse(data).forEach(e => this.images.push(e))
        document.getElementById("modal").style.display = "block"
      },
      closeModal(){
        document.getElementById("modal").style.display = "none"
      },
      selectLayout(idx){
        for(let obj of this.layouts){
          if(obj.id===idx) obj.select = true
          else obj.select = false
        }
      },
      createLayout(){
        let layout = new LayoutObject()
        layout.id = LayoutObject.lastId++
        this.layouts.push(layout)
        this.addHistory()
      },
      deleteLayout(){
        for(let layout of this.layouts) if(layout.select) layout.delete = true
      },
      selectImage(idx){
        this.closeModal()
        window.url = this.images[idx]
        this.mode = "image"
        this.show_image.url = this.images[idx]
        this.show_image.state = true
      },
      newImage(e){
        let canvas ,ctx;
        let reader = new FileReader()
        reader.onload = () => {
          let image = new Image()
          image.onload = () => {
            canvas = document.createElement("canvas")
            ctx = canvas.getContext("2d")
            document.body.appendChild(canvas)
            canvas.width = image.width
            canvas.height = image.height
            ctx.drawImage(image,0,0)
            console.log(canvas.toDataURL("image/jpeg",0.5))
            let data = localStorage.getItem("images")
            if(data)data = JSON.parse(data)
            else data = []
            data.push(canvas.toDataURL("image/jpeg",0.5))
            localStorage.setItem("images",JSON.stringify(data))
            this.openModal()
            canvas.parentNode.removeChild(canvas)
          }
          image.src = reader.result
        }
        reader.readAsDataURL(e.target.files[0])
      },
      saveImage(){
        let canvas = document.createElement("canvas")
        let ctx = canvas.getContext("2d")
        document.body.appendChild(canvas)
        canvas.width = this.width
        canvas.height = this.height
        ctx.fillStyle = this.bg
        ctx.fillRect(0,0,this.width,this.height)
        for(let layout of this.layouts)layout.render(canvas,false)
        let data = localStorage.getItem("images")
        if(data)data = JSON.parse(data)
        else data = []
        data.push(canvas.toDataURL("images/jpeg",0.5))
        localStorage.setItem("images",JSON.stringify(data))
        canvas.parentNode.removeChild(canvas)
      },
      download(){
        let canvas = document.createElement("canvas")
        let ctx = canvas.getContext("2d")
        document.body.appendChild(canvas)
        canvas.width = this.width
        canvas.height = this.height
        ctx.fillStyle = this.bg
        ctx.fillRect(0,0,this.width,this.height)
        for(let layout of this.layouts)layout.render(canvas,false)
        let a = document.createElement("a")
        a.href = canvas.toDataURL("image/jpeg",0.5)
        let date = new Date()
        let name = [date.getFullYear(),(date.getMonth()+1).toString().padStart(2,"0"),date.getDate().toString().padStart(2,"0"),date.getHours().toString().padStart(2,"0"),date.getMinutes().toString().padStart(2,"0"),date.getSeconds().toString().padStart(2,"0")]
        a.download = name.join("")
        a.click()
        canvas.parentNode.removeChild(canvas)
      },
      background(e){
        let reader = new FileReader()
        reader.onload = () => {
          window.url = reader.result
          let layout = new LayoutObject()
          layout.id = LayoutObject.lastId++
          layout.background()
          this.layouts.push(layout)
        }
        reader.readAsDataURL(e.target.files[0])
        this.addHistory()
      },
      move(e){
        if(!this.show_image.state)return
        let position = document.getElementById("bg").getBoundingClientRect()
        let img = new Image()
        img.src = this.show_image.url
        this.show_image.x = e.pageX - position.x - img.width/2
        this.show_image.y = e.pageY - position.y - img.height/2
      }
    },
    watch:{
      mode(){
        if(this.mode!=="image"){
          window.url = ""
          this.show_image.state = false
        }
        window.mode = this.mode
      },
      color(){
        window.color = this.color
      },
      lineWidth(){
        window.lineWidth = this.lineWidth/10+5
      }
    },
    mounted() {
      document.getElementById("bg").addEventListener("mousemove",this.move.bind(this))
      window.lineWidth = this.lineWidth/10+5
      window.color = this.color
      window.mode = this.mode
      window.addHistory = this.addHistory

      window.height = this.height
      window.width = this.width
      window.bg = this.bg
      this.state = true
    }
  }
</script>
<style>
*{
  margin:0;padding:0;
}
#app,body{
  background:#565656;
  width: 100vw;height: 100vh;
}
#bg{
  position: relative;
  overflow: hidden;
}
</style>