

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
    <title>please login to admin pannel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<div class="w-full bg-black h-[120vh] flex items-center justify-center">
    <fieldset class="w-120 rounded-xl h-180 bg-white text-blue border-2 border-gray-300  p-4 m-3 ">
        <form action="singupdb.php" method="POST">
            <h1 class="text-center capitalize text-xl bold   ">welcome to your profile <br> please create a profile
            </h1>
            <label for="enter the detal" class="text-xl relative top-2  text-gray-700 capitalize mt-20 ml-6">
                name
            </label>


            <input
                class="w-100 h-10 capitalize border  border-gray-300 rounded-xl hover:border-blue-300 align-center hover:transation hover:duration-300 pl-6 mt-6 "
                type="text" name="name" id="name" placeholder="enter your name" required>

            <br>
            <label for="mobile" class="text-xl relative top-2  text-gray-700 capitalize mt-20 ml-6"">phone number</label>
            <input class=" w-100 h-10 capitalize border border-gray-300 rounded-xl hover:border-blue-300 align-center
                hover:transation hover:duration-300 pl-6 mt-6 "
                type=" text" placeholder="enter your numebr " name="number" required>
                <br>
                <label for="address" class="text-xl relative top-2  text-gray-700 capitalize mt-20 ml-6">address</label>
                <input type="text" name="address" id="address" placeholder="enter your address" required
                    class="w-100 h-10 capitalize border border-gray-300 rounded-xl hover:border-blue-300 align-center hover:transation hover:duration-300 pl-6 mt-6 "
                    required>
                <br>
                <label for="" class="text-xl relative top-2  text-gray-700 capitalize mt-20 ml-6">state</label>
                <select name="state" id="state"   required
                    class="w-100 h-10 capitalize border border-gray-300 rounded-xl hover:border-blue-300 align-center hover:transation hover:duration-300 pl-6 mt-6 ">
                    <option value="">telangana</option>
                    <option value="">maharastra</option>
                    <option value="">karnataka</option>
                    <option value="">kerala</option>
                    <option value="">tamil nadu</option>
                    <option value="">andhra pradesh</option>
                    <option value="">punjab</option>
                    <option value="">haryana</option>
                    <option value="">uttar pradesh</option>
                    <option value="">bihar</option>
                    <option value="">west bengal</option>
                    <option value="">odisha</option>
                    <option value="">chattisgarh</option>
                    <option value="">jharkhand</option>
                    <option value="">madhya pradesh</option>
                    <option value="">gujarat</option>
                    <option value="">rajasthan</option>
                    <option value="">himachal pradesh</option>
                    <option value="">jammu and kashmir</option>
                    <option value="">uttarakhand</option>
                    <option value="">sikkim</option>
                    <option value="">arunachal pradesh</option>
                    <option value="">nagaland</option>
                    <option value="">manipur</option>
                    <option value="">mizoram</option>
                    <option value="">tripura</option>
                    <option value="">meghalaya</option>
                    <option value="">assam</option>
                    <option value="">west bengal</option>
                </select>
                <br>
                <label for="" class="text-xl relative top-2  text-gray-700 capitalize mt-20 ml-6">gender</label>
                <select name="gender" id="gender"
                    class="w-100 h-10 capitalize border border-gray-300 rounded-xl hover:border-blue-300 align-center hover:transation hover:duration-300 pl-6 mt-6 ">
                    <option value="">male</option>
                    <option value="">female</option>
                    <option value="">other</option>
                </select>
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