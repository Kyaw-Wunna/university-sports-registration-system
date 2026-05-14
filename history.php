<?php
session_start();
include("login/connect.php");

?>

<!DOCTYPE html>
<html>
    <head>
        <title>History</title>
        <!-- bootstrap css1 js2 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEAg3QhqLMpG8r+8fhAXLRk2vvoC2f3B09zVXn8CA5QIVfZOJ3BCsw2P0p/We" crossorigin="anonymous">
        <!-- fontawesome css1 -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="css/history.css">
    </head>
    <body>

        <!-- Start Header  -->
        <header id = "home">
            <!-- Start Navbar  -->
            <nav class="navbar navbar-expand-lg fixed-top">
                <a href="index.html" class="navbar-brand text-light mx-3">
                    <span class="text-uppercase fw-bold h1 mx-2">MU<span class="h3">Sports Registration System</span></span>
                </a>

                <button class="navbar-toggler navbuttons" data-bs-toggle="collapse" data-bs-target="#nav">
                    <div class="bg-light lines1"></div>
                    <div class="bg-light lines2"></div>
                    <div class="bg-light lines3"></div>
                </button>

                <div class="navbar-collapse collapse justify-content-end text-uppercase fw-bolder" id="nav">
                    <ul class="navbar-nav">
                        <li class="navbar-item"><a href="#home" class="nav-link m-2 menuitems">Home</a></li>
                        <li class="navbar-item"><a href="#about" class="nav-link m-2 menuitems">About</a></li>
                        <li class="navbar-item"><a href="#events" class="nav-link m-2 menuitems">Events</a></li>
                        <li class="navbar-item"><a href="#history" class="nav-link m-2 menuitems">History</a></li>
                        <li class="navbar-item"><a href="#contact" class="nav-link m-2 menuitems">Contact</a></li>
                        <li class="navbar-item"><a href="./login/index.php" class="nav-link m-2 menuitems">Login</a></li>
                    </ul>
                </div>
            </nav>
            <!-- End Navbar -->



    </body>
    
</html>
