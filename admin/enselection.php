<?php

    include("../login/connect.php");

    if(isset($_POST['Submit'])){
       
        $name = $_POST['name'];
        $sports = $_POST['sports'];
        $gender = $_POST['gender'];
        $selection = $_POST['selection'];
    
        $sql = "UPDATE records SET nselection = '$selection' WHERE name = '$name' 
                AND sports = '$sports' AND gender = '$gender' AND dselection = '1' AND nachievement IS NULL";    
                
            
            if(mysqli_query($conn, $sql)){
                $msg = "National Level Selection Updated!";
                header("Location: ./nselection.php?msg=$msg");}
            }else{
                $msg = "Error!";
                header("Location: ./nselection.php?msg=$msg");
            }
?>