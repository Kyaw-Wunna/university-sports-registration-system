<?php

    include("../login/connect.php");

    if(isset($_POST['Submit'])){
        $name = $_POST['name'];
        $sports = $_POST['sports'];
        $gender = $_POST['gender'];
        $placement = $_POST['placement'];
    
        $sql = "UPDATE records SET sachievement = '$placement' WHERE sports = '$sports' AND gender = '$gender' AND name = '$name' AND selection = '1' AND sachievement IS NULL";    
                
            
            if(mysqli_query($conn, $sql)){
                $msg = "University Level Placement Updated!";
                header("Location: ./ulplacement.php?msg=$msg");}
            }else{
                $msg = "Error!";
                header("Location: ./ulplacement.php?msg=$msg");
            }
?>