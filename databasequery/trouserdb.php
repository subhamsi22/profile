<?php
require("../connect.php");
$trouser_name = $_POST['trouser_name'];
$trouser_discription = $_POST['trouser_discription'];
$trouser_price = $_POST['trouser_price'];
$trouser_quntity = $_POST['trouser_quntity'];
$trouser_image = $_FILES['trouser_image']['name'];
$trousertemp = $_FILES['trouser_image']['tmp_name'];
move_uploaded_file($trousertemp, "upload/" . $trouser_image);

$sql = "INSERT INTO `trauser` (`name`, `discription`, `price`, `quntity`, `image`) VALUES ('$trouser_name', '$trouser_discription', '$trouser_price', '$trouser_quntity', '$trouser_image')";
$res = mysqli_query($conn, $sql);
if ($res) {
    echo "added successfully";
    header("Location: ../admin/admin.php");
} else {
    echo "error";
}



?>