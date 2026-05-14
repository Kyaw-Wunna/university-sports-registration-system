<?php

    include("../login/connect.php");

    if(isset($_POST['Submit'])){
        $name = $_POST['name'];
        $sports = $_POST['sports'];
        $gender = $_POST['gender'];
        $placement = $_POST['placement'];
    
        $sql = "UPDATE records SET nachievement = '$placement' WHERE sports = '$sports' AND gender = '$gender' AND name = '$name' AND nselection = '1' AND nachievement IS NULL";    
            
            if(mysqli_query($conn, $sql)){
                $msg = "National Level Placement Updated!";
                header("Location: ./nplacement.php?msg=$msg");}
            }else{
                $msg = "Error!";
                header("Location: ./nplacement.php?msg=$msg");
            }
?>