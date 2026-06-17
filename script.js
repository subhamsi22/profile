var search_icon = document.getElementById("search_icon");
search_icon.addEventListener("mouseenter", () => {
    search_icon.style.cursor = "pointer";
    search_icon.style.fontSize = "24px";
});
search_icon.addEventListener("mouseleave", () => {
    search_icon.style.fontSize = "20px";
});

var boxdetials = document.getElementById("boxdetials");
var icon = document.getElementById("icon");
boxdetials.style.display = "none";

function showBox(e) {
    e.stopPropagation();
    if (boxdetials.style.display === "none" || boxdetials.style.display === "") {
        gsap.to(boxdetials, {
            duration: 1,
            opacity: 1,
            y: 20,
            ease: "power2.out",
            stagger: 0.1,
            display: "block"
        });
        window.addEventListener("click", hideBox);
    } else {
        hideBox();
    }
}

function hideBox() {
    boxdetials.style.display = "none";
    window.removeEventListener("click", hideBox);
}

icon.addEventListener("click", showBox);
boxdetials.addEventListener("click", (e) => {
    e.stopPropagation();
});

var img = document.querySelector(".img");
gsap.from(img, {
    scale: 1.1,
    y: 20,
    ease: "power2.out",
    duration: 1
});

// slider
var slide = document.querySelector(".slide");
var box = document.querySelectorAll(".box");
let interval;
let a = 0;

function autoslide() {
    if (box.length <= 4) return; 
    a++;
    if (a > box.length - 4) {
        a = 0;
    }
    const b = -a * (100 / box.length);
    slide.style.transform = `translateX(${b}%)`;
}

interval = setInterval(autoslide, 2000);

