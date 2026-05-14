<?php 
include("../login/connect.php");
$id = $_GET['id'];
$sql = "DELETE FROM messages WHERE Id = '$id'";
$result = mysqli_query($conn, $sql);


if($result){
    header("Location: adashboard.php?msg=Message Deleted Successfully!");
}else{
    echo "Error:".$conn->error;
}

?>