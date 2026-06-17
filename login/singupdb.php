<?php

require("../connect.php");
if ($_SERVER["REQUEST_METHOD"] === "POST") {


    


    $name = $_POST["name"];
    $number = $_POST["number"];
    $address = $_POST["address"];
    $state = $_POST["state"];
    $gender = $_POST["gender"];
    $password = $_POST["password"];
    $hashpass = password_hash($password, PASSWORD_DEFAULT);

$checkphp = "SELECT * FROM userprofile WHERE name = '$name'";
    $res = mysqli_query($conn, $checkphp);
    if (mysqli_num_rows($res)>0) {
        
       
echo "<script>
alert('useer exist');
window.location.href=`login.php`;
</script>";
    exit();

    }
    else{
    $sql = "INSERT INTO userprofile (name,number,address,state,gender,password) VALUES('$name','$number','$address','$state','$gender','$hashpass')";


    if (mysqli_query($conn, $sql)) {
        echo "<script>
    alert('succesfully singup redirecting to login page');
    
    </script>";
        header(`location:login.php`);

    }
    }

}
?>