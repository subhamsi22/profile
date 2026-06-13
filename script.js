var search_icon = document.getElementById("search_icon");
search_icon.addEventListener("mouseenter", () => {
    this.style.cursor = "pointer";
    this.style.fontSize = "24px";
});
search_icon.addEventListener("mouseleave", () => {
    this.style.fontSize = "20px";
})

var boxdetials = document.getElementById("boxdetials");
var icon = document.getElementById("icon");
boxdetials.style.display = "none";
icon.addEventListener("click", () => {
    if (boxdetials.style.display == "none") {
        gsap.to(boxdetials, {
            duration: 1,
            opacity: 1,
            y: 20,
            ease: "power2.out",
            strager: 0.1,
            display: "block"
        })
        window.addEventListener("click", () => {
            boxdetials.style.display = "none";
        })

    } else {
        boxdetials.style.display = "none";
    }
})


var img = document.querySelector(".img");
gsap.from(img, {
    scale: 1.1,
    y: 20,
    strager: 0.1,
    ease: "power2.out",
    duration: 1,
    strager: 1
})