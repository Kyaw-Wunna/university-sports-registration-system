<?php
session_start();

if(isset($_SESSION['email'])){
    header("location: ./login/homepage.php");
} else {
    if(!isset($_SESSION['email'])){
        header("location: index.html");
    }
}


?>