<?php

    include("../login/connect.php");

    if(isset($_POST['Submit'])){
       
        $name = $_POST['name'];
        $sports = $_POST['sports'];
        $gender = $_POST['gender'];
        $selection = $_POST['selection'];
    
        $sql = "UPDATE records SET selection = '$selection' WHERE name = '$name' 
                AND sports = '$sports' AND gender = '$gender' AND sachievement IS NULL";    
                
            
            if(mysqli_query($conn, $sql)){
                $msg = "Selection Updated!";
                header("Location: ./mselection.php?msg=$msg");}
            }else{
                $msg = "Error!";
                header("Location: ./mselection.php?msg=$msg");
            }
?>