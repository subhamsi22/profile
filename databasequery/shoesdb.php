<?php
require("../connect.php");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["shoes_name"];
    $discription = $_POST["shoes_discription"];
    $price = $_POST["shoes_price"];
    $quntity = $_POST["shoes_quntity"];
    $image = $_FILES["shoes_image"]["name"];
    $tempimg = $_FILES["shoes_image"]["tmp_name"];
    move_uploaded_file($tempimg, "upload/" . $image);
    $sql = "INSERT INTO `shoes` (`shoes_name`, `shoes_discription`, `shoes_price`, `shoes_quntity`, `shoes_image`) VALUES ('$name', '$discription', '$price', '$quntity', '$image');";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "shoes added successfully";
        header("location:../admin/admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }

}

?>