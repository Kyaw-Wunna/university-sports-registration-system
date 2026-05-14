<?php

    include("../login/connect.php");

    if(isset($_POST['Submit'])){
        $Tname = $_POST['Tname'];
        $sports = $_POST['sports'];
        $gender = $_POST['gender'];
        $placement = $_POST['placement'];
    
        $sql = "UPDATE records SET achievement = '$placement' WHERE Tname = '$Tname' 
                AND sports = '$sports' AND gender = '$gender' AND achievement IS NULL";    
                
            
            if(mysqli_query($conn, $sql)){
                $msg = "Placement Updated!";
                header("Location: ./placement.php?msg=$msg");}
            }else{
                $msg = "Error!";
                header("Location: ./placement.php?msg=$msg");
            }
?>