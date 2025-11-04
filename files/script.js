let menu = document.querySelector('#menu-btn')
let navbar = document.querySelector('nav')
// console.log("JS strādā!")

menu.onclick = () =>{
    navbar.classList.toggle('active')
    menu.classList.toggle('fa-times')
    // console.log("Nospiesta poga")
}

window.onscroll = () =>{
    navbar.classList.remove('active')
    menu.classList.remove('fa-times')
    // console.log("Nospiesta poga")
}

let closeButton = document.querySelector("#notif-close")
let notification = document.querySelector(".notification")

closeButton.onclick = () => {
    notification.style.display = "none";
}
