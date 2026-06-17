<?php
require("../connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $t_shirt_name = $_POST["t_shirt_name"];
    $t_shirt_discription = $_POST["t_shirt_discription"];
    $t_shirt_price = $_POST["t_shirt_price"];
    $t_shirt_quntity = $_POST["t_shirt_quntity"];
    $t_shirt_image = $_FILES["t_shirt_image"]["name"];

    $tshirttemp = $_FILES["t_shirt_image"]["tmp_name"];
    move_uploaded_file($tshirttemp, "upload/" . $t_shirt_image);
    $sql = "INSERT INTO `t_shirt` ( `name`, `discription`, `price`, `qunty`, `image`) VALUES ('$t_shirt_name', '$t_shirt_discription', '$t_shirt_price', '$t_shirt_quntity', '$t_shirt_image');";
    if (mysqli_query($conn, $sql)) {
        echo "add";
        header("location: ../admin/admin.php");
        exit();


    }
}


?>