
<?php
// session_start();

// if(isset($_SESSION["user_id"])){
//     header("Location: admin.php");
//     exit();
// }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome to login page</title>
</head>

<body>
    <div class="bannerlogin">
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>please login to admin pannel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<div class="w-full bg-black h-[120vh] flex items-center justify-center">
    <fieldset class="w-120 rounded-xl h-180 bg-white text-blue border-2 border-gray-300  p-4 m-3 ">
        <form action="logindb.php" method="POST">
            <label for="mobile" class="text-xl relative top-2  text-gray-700 capitalize mt-20 ml-6"">phone number</label>
            <input class=" w-100 h-10 capitalize border border-gray-300 rounded-xl hover:border-blue-300 align-center
                hover:transation hover:duration-300 pl-6 mt-6 "
                type=" text" placeholder="enter your numebr " name="number" required>
                <br>
               
               <br>
               
                <label for="password"
                    class="text-xl relative top-2  text-gray-700 capitalize mt-20 ml-6">password</label>
                <input type="password" name="password" id="password" placeholder="enter your password" required
                    class="w-100 h-10 capitalize border border-gray-300 rounded-xl hover:border-blue-300 align-center hover:transation hover:duration-300 pl-6 mt-6 ">
                <button class="w-100 h-10 border border-gray-300 rounded-xl pl-6 mt-12 text-black ">submit</button>
        </form>
    </fieldset>


</div>

<body>

</body>

</html>
    </div>

</body>

</html>