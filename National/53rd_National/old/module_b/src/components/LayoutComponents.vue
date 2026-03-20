<template>
  <div class="layout">
    <canvas ref="canvas" :height="this.layout.height" :width="this.layout.width"></canvas>
  </div>
</template>
<script>
import LayoutObject  from "@/object/LayoutObject";
export default {
  name: `LayoutComponents`,
  props:{layout: LayoutObject},
  data(){ return { timeId:0 } },
  methods:{
    getPosition(_x,_y){
      if(!this.$refs['canvas'])return{x:0,y:0}
      let canvas = this.$refs['canvas'].getBoundingClientRect()
      return { x: _x - canvas.x, y: _y - canvas.y }
    },
    Down(e){
      if(!this.layout.select) return ;
      this.layout.mousedown(this.getPosition(e.pageX,e.pageY))
    },
    Move(e){
      if(!this.layout.select) return ;
      this.layout.mousemove(this.getPosition(e.pageX,e.pageY))
    },
    Up(e){
      if(!this.layout.select) return ;
      this.layout.mouseup(this.getPosition(e.pageX,e.pageY))
    },
    render(){
      let canvas = this.$refs['canvas']
      this.layout.render(canvas)
    }
  },
  mounted() {
    document.addEventListener("mousedown",this.Down.bind(this))
    document.addEventListener("mousemove",this.Move.bind(this))
    document.addEventListener("mouseup",this.Up.bind(this))
    this.timeId = setInterval(this.render,20)
  },
  unmounted() {
    document.addEventListener("mousedown",this.Down.bind(this))
    document.addEventListener("mousemove",this.Move.bind(this))
    document.addEventListener("mouseup",this.Up.bind(this))
    clearInterval(this.timeId)
  }
}
</script>
<style>
.layout{
  position: absolute;
}
</style>