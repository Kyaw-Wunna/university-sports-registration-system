<?php

    include("../login/connect.php");

    if(isset($_POST['Submit'])){
        $name = $_POST['name'];
        $sports = $_POST['sports'];
        $gender = $_POST['gender'];
        $placement = $_POST['placement'];
    
        $sql = "UPDATE records SET dachievement = '$placement' WHERE sports = '$sports' AND gender = '$gender' AND name = '$name' AND dselection = '1' AND dachievement IS NULL";    
            
            if(mysqli_query($conn, $sql)){
                $msg = "District Level Placement Updated!";
                header("Location: ./dplacement.php?msg=$msg");}
            }else{
                $msg = "Error!";
                header("Location: ./dplacement.php?msg=$msg");
            }
?>