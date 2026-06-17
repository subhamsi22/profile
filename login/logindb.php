<?php
require("../connect.php");
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $checkname =  $_POST['name'];
    $checkpass =  $_POST['password'];
    $sqlcheck2 =  "SELECT *FROM userprofile WHERE '$checkname'= name and '$checkpass' = password" ;
    $res =  mysqli_query($conn ,  $sqlcheck2);
    if($res){
        header("location: ../admin/admin.php");
    }
    else{
        echo "this is not work";
    }
}



?>