<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>profile</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div id="banner" class=" width-[100%] h-[100vh] bg-black">
        <nav class=" flex border-b border-white w-343 h-20 bg-black">
            <h1 class="text-white bold text-2xl capitalize p-4 m-3">profile <i class="fa fa-shopping-bag"
                    aria-hidden="true"></i></h1>
            <h2
                class="text-white bold  capitalize pt-7 relative left-40 ml-20 hover:text-xl hover:text-blue-200 transation duration-300">
                collections</h2>
            <h2
                class="text-white bold  capitalize pt-7 relative left-40 ml-20 hover:text-xl hover:text-blue-200 transation duration-300">
                trends</h2>
            <h2
                class="text-white bold  capitalize pt-7 relative left-40 ml-20 hover:text-xl hover:text-blue-200 transation duration-300">
                discover</h2>
            <h2
                class="text-white bold  capitalize pt-7 relative left-40 ml-20 hover:text-xl hover:text-blue-200 transation duration-300">
                studios</h2>

            <!-- input for search  -->
            <input
                class="w-40 h-10 border border-gray-300 rounded-full pl-6 mt-4 text-white relative left-60 hover:border-blue-300 "
                type="text" name="search" id="search" placeholder="search">
            <i id="search_icon" class="fa fa-search relative left-50 pt-5 mt-2 text-white" aria-hidden="true"></i>
            <i id="icon" class="fa fa-user text-white relative left-70 pt-2 mt-4 text-2xl " aria-hidden="true"></i>
            <div class="w-50 h-80 z-2 bg-black relative left-20 top-15 border-blue-300  transation duration-300 "
                id="boxdetials">
                <a href="login/login.php">
                    <h1
                        class="text-white bold cursor-pointer text-xl border-b border-gray-300 hover:border-b hover:border-blue-400 capitalize p-4 m-3 hover:text-blue-200 transation duration-300">
                        login</h1>
                </a>
                <a href="login/singup.php">
                    <h1
                        class="text-white bold cursor-pointer text-xl border-b border-gray-300 hover:border-b hover:border-blue-500 capitalize p-4 m-3 hover:text-blue-200 transation duration-300">
                        singup</h1>
                </a>

                <h1
                    class="text-white bold cursor-pointer text-xl  border-b border-gray-300 hover:border-b hover:border-blue-500 capitalize p-4 m-3 hover:text-blue-200 transation duration-300">
                    profile</h1>
                <h1
                    class="text-white bold cursor-pointer text-xl capitalize p-4 m-3 hover:text-blue-200 transation duration-300 border-b border-gray-300 hover:border-b hover:border-blue-500 ">
                    logout</h1>


            </div>

        </nav>
        <h1 class=" m-35 font-serif text-white bold text-7xl capitalize p-4 m-3">define <br> your <span
                class="text-blue-400"> profile</span></h1>
        <div class="img">
            <img class="w-70 h-70 relative hover:scale-110 hover:transation hover:duration-300 hover:shadow-[2px_2px_2px_2px_blue] shadow-[-11px_19px_30px_4px_#ffff] left-190  top-[-300px]"
                src="pics/main-shirt.jpg" alt="">
            <img class="w-70 h-70 relative hover:scale-110 hover:transation hover:duration-300 hover:shadow-[2px_2px_2px_2px_blue] shadow-[-11px_19px_30px_4px_#ffff] left-250  top-[-670px]"
                src="pics/main-shoes.jpg" alt="">
        </div>
        <div class="relative  capitalize  top-[-700px] left-40 text-white ">


            <p class="text-white text-2xl bold  ">Graduate in style </p>
            <p class="text-white text-xl bold">make your <span class="text-blue-400"> style</span> statement this
                year</p>
            <button
                class="w-50 h-10 border shadow-[6px_7px_40px_4px_#816ce3] hover:transation hover:duration-300 border-gray-300 bg-blue-500  hover:scale-110 hover:cursor-pointer pl-6 mt-6 text-white ">explore
                now</button>
        </div>
    </div>
    <div class="banner2">
        <h1 class="text-3xl bold  text-black bold capitalize relative left-[40%] p-4 m-3">collections</h1>
        <div id="container">
            <div id="frame">
                <div class="slide">
                    <div class="box">
                        <a href="">
                            <div class="w-70 h-60 relative border rounded-3xl left-7 top-3  bg-white">
                                <?php

                                require("connect.php");
                                $sql = "SELECT * FROM `t_shirt`";
                                $result = mysqli_query($conn, $sql);
                                $res = mysqli_fetch_assoc($result);


                                ?>
                                <img class="w-full rounded-3xl h-full"
                                    src="databasequery/upload/<?php echo $res['image'] ?>" alt="">


                            </div>
                        </a>
                        <h1 class="capitalize relative left-31 top-6 text-black">t-shirt</h1>
                    </div>
                    <div class="box">
                        <div class="w-70 h-60 relative border rounded-3xl left-7 top-3  bg-white">

                            <?php
                            $sql2 = "SELECT * FROM `jens` ";
                            $res2 = mysqli_query($conn, $sql2);
                            $row2 = mysqli_fetch_assoc($res2);

                            ?>
                            <img class="w-full rounded-3xl h-full"
                                src="databasequery/upload/<?php echo $row2['image'] ?>" alt="">

                        </div>
                        <h1 class="capitalize relative left-31 top-6 text-black">jens</h1>
                    </div>
                    <div class="box">
                        <div class="w-70 h-60 relative border rounded-3xl left-7 top-3  bg-white">


                            <?php
                            $sql3 = "SELECT * FROM `trauser` ";
                            $res3 = mysqli_query($conn, $sql3);
                            $row3 = mysqli_fetch_assoc($res3);

                            ?>
                            <img class="w-full rounded-3xl h-full"
                                src="databasequery/upload/<?php echo $row3['image'] ?>" alt="">


                        </div>
                        <h1 class="capitalize relative left-31 top-6 text-black">trauser</h1>
                    </div>
                    <div class="box">
                        <div class="w-70 h-60 relative border rounded-3xl left-7 top-3  bg-white">




                        </div>
                        <h1 class="capitalize relative left-31 top-6 text-black">gyms</h1>
                    </div>
                    <div class="box">
                        <div class="w-70 h-60 relative border rounded-3xl left-7 top-3  bg-white"></div>
                        <h1 class="capitalize relative left-31 top-6 text-black">shoes</h1>
                    </div>
                    <div class="box">
                        <div class="w-70 h-60 relative border rounded-3xl left-7 top-3  bg-white"></div>
                        <h1 class="capitalize relative left-31 top-6 text-black">watches</h1>
                    </div>
                    <div class="box">
                        <div class="w-70 h-60 relative border rounded-3xl left-7 top-3  bg-white"></div>
                        <h1 class="capitalize relative left-31 top-6 text-black">bags</h1>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="banner3">
        <div class="category-grid">
            <div class="category-column">
                <h3>men's wear</h3>
                <ul>
                    <li><a href="#">t-shirts</a></li>
                    <li><a href="#">jeans</a></li>
                    <li><a href="#">trousers</a></li>
                    <li><a href="#">shirts</a></li>
                    <li><a href="#">jackets</a></li>
                </ul>
            </div>
            <div class="category-column">
                <h3>women's wear</h3>
                <ul>
                    <li><a href="#">tops & tees</a></li>
                    <li><a href="#">dresses</a></li>
                    <li><a href="#">jeans & pants</a></li>
                    <li><a href="#">skirts</a></li>
                    <li><a href="#">ethnic wear</a></li>
                </ul>
            </div>
            <div class="category-column">
                <h3>kids' wear</h3>
                <ul>
                    <li><a href="#">t-shirts</a></li>
                    <li><a href="#">jeans</a></li>
                    <li><a href="#">shorts</a></li>
                    <li><a href="#">dresses</a></li>
                    <li><a href="#">toys</a></li>
                </ul>
            </div>
            <div class="category-column">
                <h3>gym equipment</h3>
                <ul>
                    <li><a href="#">activewear</a></li>
                    <li><a href="#">dumbbells</a></li>
                    <li><a href="#">yoga mats</a></li>
                    <li><a href="#">running shoes</a></li>
                    <li><a href="#">accessories</a></li>
                </ul>
            </div>
            <div class="category-column">
                <h3>styles & accessories</h3>
                <ul>
                    <li><a href="#">shoes & sneakers</a></li>
                    <li><a href="#">watches</a></li>
                    <li><a href="#">bags & backpacks</a></li>
                    <li><a href="#">sunglasses</a></li>
                </ul>
            </div>
        </div>
    </div>

    <footer class="main-footer">
        <div class="footer-content">
            <p>Developed by <strong>Subham Singh</strong></p>
            <p><i class="fa-solid fa-phone" aria-hidden="true"></i> Contact: <a href="tel:+917319522543">7319522543</a>
            </p>
            <p><i class="fa-solid fa-globe" aria-hidden="true"></i> Portfolio: <a
                    href="https://subhamcv-beta.vercel.app" target="_blank"
                    rel="noopener noreferrer">subhamcv-beta.vercel.app</a></p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"
        integrity="sha512-NcZdtrT77bJr4STcmsGAESr06BYGE8woZdSdEgqnpyqac7sugNO+Tr4bGwGF3MsnEkGKhU2KL2xh6Ec+BqsaHA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="script.js"></script>
</body>

</html>