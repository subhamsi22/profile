<?php



require("../connect.php");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["gym_name"];
    $discription = $_POST["gym_discription"];
    $price = $_POST["gym_price"];
    $quntity = $_POST["gym_quntity"];
    $image = $_FILES["gym_image"]["name"];
    $tempimg = $_FILES["gym_image"]["tmp_name"];
    move_uploaded_file($tempimg, `upload/` . $image);
    $sql = "INSERT INTO `gyms` (`gym_name`, `gym_discription`, `gym_price`, `gym_quntity`, `gym_image`) VALUES ('$name', '$discription', '$price', '$quntity', '$image');";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "gym added successfully";
        header("location:../admin/admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }

}

?>