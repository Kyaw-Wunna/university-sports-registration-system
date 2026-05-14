<?php 
include("../login/connect.php");
$id = $_GET['id'];
$sql = "DELETE FROM competitions WHERE Id = '$id'";
$result = mysqli_query($conn, $sql);


if($result){
    header("Location: adminpanel.php?msg=Record Deleted Successfully!");
}else{
    echo "Error:".$conn->error;
}

?>