// admin
var dashboardclick = document.getElementById("dashboardclick");
var addproductclick = document.getElementById("addproductclick");
var dashboard = document.getElementById("dashboard");
var addproduct = document.getElementById("addproduct");
addproduct.style.display = "none";

function showdashboard() {
    dashboard.style.display = "block";
    addproduct.style.display = "none";
}
function showaddproduct() {
    dashboard.style.display = "none";
    addproduct.style.display = "block";
}
dashboardclick.addEventListener("click", showdashboard);
addproductclick.addEventListener("click", showaddproduct);

// hide t shirt data 
var t_shirt = document.getElementById("t_shirt");
t_shirt.style.display = "none";
var jens = document.getElementById("jens");
jens.style.display = "none";
var trouser = document.getElementById("trauer");
trouser.style.display = "none";
var gym = document.getElementById("gym");
gym.style.display = "none";
var watches = document.getElementById("watches");
watches.style.display = "none";
var t_shirt_box = document.getElementById("t_shirt_box");
var jens_box = document.getElementById("jens_box");
var trouser_box = document.getElementById("trouser_box");
var gym_box = document.getElementById("gym_box");
var watches_box = document.getElementById("watches_box");
var shoes_box = document.getElementById("shoes_box");

function showt_shirt_box() {
    t_shirt.style.display = "block";
    jens.style.display = "none";
    trouser.style.display = "none";
    gym.style.display = "none";
    watches.style.display = "none";
    shoes.style.display = "none";
}
function showjens_box() {
    t_shirt.style.display = "none";
    jens.style.display = "block";
    trouser.style.display = "none";
    gym.style.display = "none";
    watches.style.display = "none";
    shoes.style.display = "none";
}
function showtrouser_box() {
    t_shirt.style.display = "none";
    jens.style.display = "none";
    trouser.style.display = "block";
    gym.style.display = "none";
    watches.style.display = "none";
    shoes.style.display = "none";
}
function showgym_box() {
    t_shirt.style.display = "none";
    jens.style.display = "none";
    trouser.style.display = "none";
    gym.style.display = "block";
    watches.style.display = "none";
    shoes.style.display = "none";
}
function showwatches_box() {
    t_shirt.style.display = "none";
    jens.style.display = "none";
    trouser.style.display = "none";
    gym.style.display = "none";
    watches.style.display = "block";
    shoes.style.display = "none";
}
function showshoes_box() {
    t_shirt.style.display = "none";
    jens.style.display = "none";
    trouser.style.display = "none";
    gym.style.display = "none";
    watches.style.display = "none";
    shoes.style.display = "block";
}
t_shirt_box.addEventListener("click", showt_shirt_box);
jens_box.addEventListener("click", showjens_box);
trouser_box.addEventListener("click", showtrouser_box);
gym_box.addEventListener("click", showgym_box);
watches_box.addEventListener("click", showwatches_box);
shoes_box.addEventListener("click", showshoes_box);