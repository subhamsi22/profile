<?php
require("../connect.php");


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $jens_name = $_POST["jens_name"];
    $jens_discription = $_POST["jens_discription"];
    $jens_price = $_POST["jens_price"];
    $jens_quntity = $_POST["jens_quntity"];
    $jens_image = $_FILES["jens_image"]["name"];
    $jenstmp = $_FILES["jens_image"]["tmp_name"];
    move_uploaded_file($jenstmp, "upload/" . $jens_image);
    $sql = "INSERT INTO `jens` ( `name`, `discription`, `price`, `quenty`, `image`) VALUES ('$jens_name', '$jens_discription', '$jens_price', '$jens_quntity', '$jens_image')";
    if (mysqli_query($conn, $sql)) {
        echo "Added successfully";
        header("location: ../admin/admin.php");
        exit();

    } else {
        echo "Error";
    }

}



?>