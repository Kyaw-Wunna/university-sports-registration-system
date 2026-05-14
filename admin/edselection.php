<?php

    include("../login/connect.php");

    if(isset($_POST['Submit'])){
       
        $name = $_POST['name'];
        $sports = $_POST['sports'];
        $gender = $_POST['gender'];
        $selection = $_POST['selection'];
    
        $sql = "UPDATE records SET dselection = '$selection' WHERE name = '$name' 
                AND sports = '$sports' AND gender = '$gender' AND selection = '1' AND dachievement IS NULL";    
                
            
            if(mysqli_query($conn, $sql)){
                $msg = "District Level Selection Updated!";
                header("Location: ./dselection.php?msg=$msg");}
            }else{
                $msg = "Error!";
                header("Location: ./dselection.php?msg=$msg");
            }
?>