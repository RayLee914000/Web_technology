let img,num
document.addEventListener("DOMContentLoaded",() => {
    img = document.querySelectorAll("img")
    for(let i=0;i<img.length;i++){
        img[i].onclick = () => {
            num = i
            show()
        }
    }
})
const show = () => {
    let dom = document.createElement("div")
    console.log(img[num].src)
    dom.innerHTML = `<div id="my_script" style="width: 100vw;height: 100vh;display: flex;align-items: center;justify-content: center;position: fixed;top: 0;left:0">
                        <div id="bg" style="width: 100vw;height: 100vh;background:rgb(0,0,0,0.5);"></div>
                        <div id="lightbox" style="width: 1200px;height: 800px; display: flex;flex-direction: column;align-items: center;justify-content: center;background: white;position: absolute;">
                            <img src="${img[num].src}" style="max-height: 600px;max-width: 800px;" alt="">
                            <div>
                                <button style="margin: 10px;" id="unnext">前一張</button>
                                <button style="margin: 10px;" id="close">關閉按鈕</button>
                                <button style="margin: 10px;" id="next">後一張</button>
                            </div>
                        </div>
                    </div>`
    document.body.appendChild(dom)
    set()
}
const close = () => {
    let dom = document.getElementById("my_script")
    dom.parentNode.removeChild(dom)
}
const set = () => {
    document.getElementById("bg").onclick = () => {close()}
    document.getElementById("close").onclick = () => {close()}
    document.getElementById("unnext").onclick = () => {
        if(num===0) num = img.length - 1
        else num--
        close()
        show()
    }
    document.getElementById("next").onclick = () => {
        if(num===img.length-1) num = 0
        else num++
        close()
        show()
    }
}