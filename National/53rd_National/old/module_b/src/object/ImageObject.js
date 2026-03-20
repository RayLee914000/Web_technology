export default class ImageObject{
    constructor() {
        this.select = false
        this.img = null
        this.x = 0
        this.y = 0
        this.width = 0
        this.height = 0
    }
    render(ctx){
        ctx.drawImage(this.img,this.x,this.y,this.width,this.height)
    }
    clone(){
        let image = new ImageObject()
        image.select = this.select
        image.img = this.img
        image.x = this.x
        image.y = this.y
        image.width = this.width
        image.height = this.height
        return image
    }
    create(position){
        let image = new Image()
        image.onload = () => {
            this.width = image.width
            this.height = image.height
            this.x = position.x - image.width/2
            this.y = position.y - image.height/2
        }
        image.src = window.url
        this.img = image
    }
}