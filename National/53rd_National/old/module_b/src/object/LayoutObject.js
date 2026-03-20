import LineObject from "@/object/LineObject";
import ImageObject from "@/object/ImageObject";
export default class LayoutObject{
    static lastId  = 0;
    constructor() {
        this.id = 0
        this.select = false
        this.delete = false
        this.width = window.width
        this.height = window.height
        this.objs = []
        this.down = false
        this.last = {
            x: 0,
            y: 0
        }
    }
    render(canvas, clear = true){
        let ctx = canvas.getContext("2d")
        if(clear) ctx.clearRect(0,0,this.width,this.height)
        if(!this.delete) for(let obj of this.objs) obj.render(ctx)
    }
    clone(){
        let layout = new LayoutObject()
        layout.id = this.id
        layout.select = this.select
        layout.delete = this.delete
        layout.width = this.width
        layout.height = this.height
        layout.down = this.down
        layout.last = this.last
        for(let obj of this.objs)layout.objs.push(obj.clone())
        return layout
    }
    isInside(position){
        return position.x > 0 && position.x < this.width && position.y > 0 && position.y < this.height
    }
    getSelectObject(){
        for(let obj of this.objs) if(obj.select) return {obj}
    }
    mousedown(position){
        if(!this.isInside(position)) return
        let obj
        if(window.mode==="pen")obj = new LineObject()
        else if(window.mode==="image") obj = new ImageObject()
        else return
        obj.select = true
        obj.create(position)
        this.objs.push(obj)
        this.down = true
        this.last.x = position.x
        this.last.y = position.y
    }
    mousemove(position){
        if(!this.isInside(position)){
            this.down = false
            for(let obj of this.objs) obj.select = false
            return
        }
        if(!this.down) return
        if(window.mode==="pen"){
            let obj = this.getSelectObject()
            if(obj) obj.obj.create(position)
        }else if(window.mode==="image"){
            let dx = position.x - this.last.x
            let dy = position.y - this.last.y
            if(Math.sqrt(dx*dx+dy*dy) < 50) return
            this.mousedown(position)
            window.addHistory()
        }
    }
    mouseup(){
        for(let obj of this.objs) obj.select = false
        if(window.mode==="pen"&&this.down) window.addHistory()
        this.down = false
    }
    background(){
        let obj = new ImageObject()
        obj.create({x:window.width / 2, y:window.height / 2})
        this.objs.push(obj)
    }
}