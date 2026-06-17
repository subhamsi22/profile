<?php
// session_start();

// if(!isset($_SESSION["name"])){
//     header("Location: admin.php");

// }

// echo "Welcome " . $_SESSION["name"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin for profile</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <div id="banneradmin" class=" flex w-100 h-100 bg-black">
        <div class="sidebanner w-100 h-170 bg-white">
            <!-- dashboard start -->
            <h1 id="dashboardclick"
                class="m-10 relative top-30 h-15 text-center capitalize bg-blue-300 text-white font-bold mx-auto  border  hover:border-2 hover:border-blue-400 p-30  text-3xl">
                dashboard</h1>
            <h1 id="addproductclick"
                class="m-10 relative top-30 h-15 text-center capitalize bg-blue-300 text-white font-bold mx-auto  border  hover:border-2 hover:border-blue-400 p-30  text-3xl">
                add products</h1>

        </div>
        <!-- dashboard details -->
        <div id="dashboard" class="hidden">
            <h1 class="text-3xl text-center text-white capitalize text-center relative left-40">welcome to profile admin
                pannel</h1>
            <div id="databox" class="w-40 h-20 relative left-[30%] top-[10%] bg-white rounded-xl ">
                <h1 class="text-xl capitalize p-5 text-center border-2 border-blue-300">total revenue </h1>

                <p><?php



                ?></p>

            </div>



        </div>
        <!-- dashboard end -->
        <div id="addproduct" class="flex">
            <div id="t_shirt_box" class="w-40 h-20 bg-white border rounded-xl relative left-[10%] top-[10%]">t_shirt
            </div>
            <div id="jens_box" class="w-40 h-20 bg-white border rounded-xl relative left-[10%] top-[10%]">jens</div>
            <div id="trouser_box" class="w-40 h-20 bg-white border rounded-xl relative left-[10%] top-[10%]">trouser
            </div>
            <div id="gym_box" class="w-40 h-20 bg-white border rounded-xl relative left-[10%] top-[10%]">gym</div>
            <div id="watches_box" class="w-40 h-20 bg-white border rounded-xl relative left-[10%] top-[10%]">watches
            </div>
            <div id="shoes_box" class="w-40 h-20 bg-white border rounded-xl relative left-[10%] top-[10%]">shoes</div>


            <div id="t_shirt">

                <fieldset class="w-40 h-90 bg-black border rounded-xl absolute left-[50%] top-[10%]">
                    <legend class="text-white relative capitalize left-20 top-2">t shirt</legend>
                    <h1 class="text-white text-1xl cursor-pointer hover:text-red-500">x</h1>
                    <form class="relative top-10" action="../databasequery/adtshirtdb.php" method="POST"
                        enctype="multipart/form-data">
                        <label class="text-white relative capitalize" for="">t-shirt name</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="t_shirt_name">
                        <label class="text-white relative capitalize" for="">discription</label>
                        <input type="text" class="border border-white bg-black text-white w-60"
                            name="t_shirt_discription">
                        <label class="text-white relative capitalize" for="">price</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="t_shirt_price">
                        <label class="text-white relative capitalize" for="">quntity</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="t_shirt_quntity">
                        <label class="text-white relative capitalize" for="">image</label>
                        <input type="file" class="border border-white text-white w-60" name="t_shirt_image">
                        <input type="submit" value="add"
                            class="text-black w-60 relative  capitalize font-bold bg-white border-2 border-blue-300">
                    </form>
                </fieldset>

            </div>
            <div id="jens">

                <fieldset class="w-40 h-90 bg-black border rounded-xl absolute left-[50%] top-[10%]">

                    <legend class="text-white relative capitalize left-20 top-2">jens</legend>
                    <h1 class="text-white text-1xl cursor-pointer hover:text-red-500">x</h1>

                    <form class="relative top-10" action="../databasequery/jensdb.php" method="POST"
                        enctype="multipart/form-data">
                        <label class="text-white relative capitalize" for="">jens name</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="jens_name">
                        <label class="text-white relative capitalize" for="">discription</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="jens_discription">
                        <label class="text-white relative capitalize" for="">price</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="jens_price">
                        <label class="text-white relative capitalize" for="">quntity</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="jens_quntity">
                        <label class="text-white relative capitalize" for="">image</label>
                        <input type="file" class="border border-white text-white w-60" name="jens_image">
                        <input type="submit" value="add"
                            class="text-black w-60 relative  capitalize font-bold bg-white border-2 border-blue-300">
                    </form>
                </fieldset>


            </div>
            <div id="trauer">


                <fieldset class="w-40 h-90 bg-black border rounded-xl absolute left-[50%] top-[10%]">
                    <legend class="text-white relative capitalize left-20 top-2">trouser</legend>
                    <h1 class="text-white text-1xl cursor-pointer hover:text-red-500">x</h1>

                    <form class="relative top-10" action="../databasequery/trouserdb.php" method="POST"
                        enctype="multipart/form-data">
                        <label class="text-white relative capitalize" for="">trouser name</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="trouser_name">
                        <label class="text-white relative capitalize" for="">discription</label>
                        <input type="text" class="border border-white bg-black text-white w-60"
                            name="trouser_discription">
                        <label class="text-white relative capitalize" for="">price</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="trouser_price">
                        <label class="text-white relative capitalize" for="">quntity</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="trouser_quntity">
                        <label class="text-white relative capitalize" for="">image</label>
                        <input type="file" class="border border-white text-white w-60" name="trouser_image">
                        <input type="submit" value="add"
                            class="text-black w-60 relative  capitalize font-bold bg-white border-2 border-blue-300">
                    </form>
                </fieldset>


            </div>
            <div id="gym">


                <fieldset class="w-40 h-90 bg-black border rounded-xl absolute left-[50%] top-[10%]">
                    <legend class="text-white relative capitalize left-20 top-2">gyms</legend>
                    <h1 class="text-white text-1xl cursor-pointer hover:text-red-500">x</h1>

                    <form class="relative top-10" action="../databasequery/gymsdb.php" method="POST"
                        enctype="multipart/form-data">
                        <label class="text-white relative capitalize" for="">gyms name</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="gyms_name">
                        <label class="text-white relative capitalize" for="">discription</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="gyms_discription">
                        <label class="text-white relative capitalize" for="">price</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="gyms_price">
                        <label class="text-white relative capitalize" for="">quntity</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="gyms_quntity">
                        <label class="text-white relative capitalize" for="">image</label>
                        <input type="file" class="border border-white text-white w-60" name="gyms_image">
                        <input type="submit" value="add"
                            class="text-black w-60 relative  capitalize font-bold bg-white border-2 border-blue-300">
                    </form>
                </fieldset>


            </div>
            <div id="shoes">

                <fieldset class="w-40 h-90 bg-black border rounded-xl absolute left-[50%] top-[10%]">
                    <legend class="text-white relative capitalize left-20 top-2">shoes</legend>
                    <h1 class="text-white text-1xl cursor-pointer hover:text-red-500">x</h1>

                    <form class="relative top-10" action="../databasequery/shoesdb.php" method="POST"
                        enctype="multipart/form-data">
                        <label class="text-white relative capitalize" for="">shoes name</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="shoes_name">
                        <label class="text-white relative capitalize" for="">discription</label>
                        <input type="text" class="border border-white bg-black text-white w-60"
                            name="shoes_discription">
                        <label class="text-white relative capitalize" for="">price</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="shoes_price">
                        <label class="text-white relative capitalize" for="">quntity</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="shoes_quntity">
                        <label class="text-white relative capitalize" for="">image</label>
                        <input type="file" class="border border-white text-white w-60" name="shoes_image">
                        <input type="submit" value="add"
                            class="text-black w-60 relative  capitalize font-bold bg-white border-2 border-blue-300">
                    </form>
                </fieldset>
            </div>
            <div id="watches">

                <fieldset class="w-40 h-90 bg-black border rounded-xl absolute left-[50%] top-[10%]">
                    <legend class="text-white relative capitalize left-20 top-2">watches</legend>
                    <h1 class="text-white text-1xl cursor-pointer hover:text-red-500">x</h1>

                    <form class="relative top-10" action="../databasequery/watchesdb.php" method="POST"
                        enctype="multipart/form-data">
                        <label class="text-white relative capitalize" for="">watches name</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="watches_name">
                        <label class="text-white relative capitalize" for="">discription</label>
                        <input type="text" class="border border-white bg-black text-white w-60"
                            name="watches_discription">
                        <label class="text-white relative capitalize" for="">price</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="watches_price">
                        <label class="text-white relative capitalize" for="">quntity</label>
                        <input type="text" class="border border-white bg-black text-white w-60" name="watches_quntity">
                        <label class="text-white relative capitalize" for="">image</label>
                        <input type="file" class="border border-white text-white w-60" name="watches_image">
                        <input type="submit" value="add"
                            class="text-black w-60 relative  capitalize font-bold bg-white border-2 border-blue-300">
                    </form>
                </fieldset>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>