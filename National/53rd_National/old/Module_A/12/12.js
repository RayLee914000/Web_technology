let img,num
document.addEventListener("DOMContentLoaded",()=>{
    img = document.querySelectorAll("img")
    for(let i=0;i<img.length;i++){
        img[i].onclick = () => {
            num = i;
            show()
        }
    }
})
const show = () => {
    console.log("asdf")
    let dom = document.createElement("div")
    dom.innerHTML = `<div id="my_lightbox" style="display: flex;align-items: center;justify-content: center;position: fixed;top: 0;left: 0;">
                        <div id="my_bg" style="width: 100vw;height: 100vh;background: rgb(0,0,0,0.8)"></div>
                        <div style="width: 1200px;height:800px;background:white;position: absolute;display: flex;flex-direction: column;align-items: center;justify-content: center">
                            <img src="${img[num].src}" style="max-width: 1000px;max-height: 600px" alt="">
                            <div>
                                <button style="margin: 10px;" id="unnext">前一張</button>
                                <button style="margin: 10px;" id="close">關閉按鈕</button>
                                <button style="margin: 10px;" id="next">後一張</button>
                            </div>
                        </div>
                    </div>`
    console.log(dom)
    document.body.appendChild(dom)
    set()
}
const close = () => {
    let dom = document.getElementById("my_lightbox")
    dom.parentNode.removeChild(dom)
}
const set = () => {
    document.getElementById("close").onclick = () => { close() }
    document.getElementById("my_bg").onclick = () => { close() }
    document.getElementById("unnext").onclick = () => {
        num--
        if(num<0)num=img.length-1
        close()
        show()
    }
    document.getElementById("next").onclick = () => {
        num++
        if(num===img.length)num=0
        close()
        show()
    }
}