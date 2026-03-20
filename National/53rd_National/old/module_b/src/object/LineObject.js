export default class LineObject{
    constructor() {
        this.select = false
        this.color = window.color
        this.lineWidth = window.lineWidth
        this.points = []
    }
    render(ctx){
        ctx.beginPath()
        ctx.strokeStyle = this.color
        ctx.lineWidth = this.lineWidth
        ctx.moveTo(this.points[0].x,this.points[0].y)
        for(let point of this.points) ctx.lineTo(point.x,point.y)
        ctx.stroke()
        ctx.closePath()
    }
    clone(){
        let line = new LineObject()
        line.select = this.select
        line.color = this.color
        line.lineWidth = this.lineWidth
        for(let point of this.points) line.points.push(point)
        return line
    }
    create(position){
        this.points.push(position)
    }
}