<?php

    include("../login/connect.php");

    if(isset($_POST['Submit'])){
        $name = $_POST['name'];
        $sports = $_POST['sports'];
        $gender = $_POST['gender'];
        $placement = $_POST['placement'];
    
        $sql = "UPDATE records SET achievement = '$placement' WHERE sports = '$sports' 
                AND gender = '$gender' AND name = '$name' AND achievement IS NULL";    
                
            
            if(mysqli_query($conn, $sql)){
                $msg = "Individual Sports Placement Updated!";
                header("Location: ./individual.php?msg=$msg");}
            }else{
                $msg = "Error!";
                header("Location: ./individual.php?msg=$msg");
            }
?>