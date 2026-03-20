let a
const set = () => {
    a = document.querySelectorAll("a")
    a.forEach(e => {
        e.onclick = (event) => {
            event.preventDefault()
            change(e.href)
        }
    })
}
const change = async (url) => {
    window.history.pushState({},"",url)
    let request = await fetch(url)
    let html = await request.text()
    let dom = new DOMParser().parseFromString(html,"text/html")
    document.querySelector("main").innerHTML = dom.querySelector("main").innerHTML
    set()
}
set()