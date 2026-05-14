<?php
session_start();
include("../login/connect.php");

$admpanel = "./adashboard.php";
$recordL = "../records.php";
$nameL = "./adminpanel.php";
$logoutL = "./adminlogout.php";
$titleL = "MU Sports Registration System";
$cssL = "../nav.css";
$jsL = "../js/app.js";

include_once "./anav.php";

?>


<DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="./astyle.css">
        <title>Admin Panel</title>
    </head>
    <body>
    <div class = "container">
        <?php 
        if(isset($_GET['msg'])){
            $msg = $_GET['msg'];
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                '.$msg.'
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
        }
        ?>

        <a href = "createevents.php" class = "btn btn-dark mb-3" style = "font-size: 22px;">Create Events</a>
        <table class="table table-hover text-center">
            <thead class = "table-dark">
                <tr>
                    <th scope="col">Year</th>
                    <th scope="col">Sports</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Date</th>
                    <th scope="col">Time</th>
                    <th scope="col">Action</th>

                </tr>
            </thead>
            <tbody>
                    <?php
                    function year(){
                        $year = date("Y");
                        $month = date("m");
                        if( $month == 12 || $month <= 04){
                            return $year."SEM1";
                        }else {
                            return $year."SEM2";
                        }
                    }

                    $year = year();
                    
                    
                    $sql = "SELECT * FROM competitions WHERE year = '$year'";
                    $result = mysqli_query($conn, $sql);

                    function gender($g = ""){
                        if($g == "M"){
                            echo "Male";
                        }else if($g == "F"){
                            echo "Female";
                        }else if($g == "Both"){
                            echo "Male/Female";
                        }
                    }

                    
                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                            ?>

                            <tr class = 'text-center'>
                                <td><?php echo $row['year']; ?></td>
                                <td><?php echo $row['sports']; ?></td>
                                <td><?php gender($row['gender']) ?></td>
                                <td><?php echo $row['date']; ?></td>
                                <td><?php echo $row['time']; ?></td>
                                <td>
                                    <a href = "edit.php?id=<?php echo $row['Id'] ?>" class = "link-dark"><i class = "fa-solid fa-pen-to-square fs-5 me-3"></i></a>
                                    <a href = "delete.php?id=<?php echo $row['Id'] ?>" class = "link-dark"><i class = "fa-solid fa-trash fs-5"></i></a>
                                </td>
                            </tr>


                            
                            <?php
                        }
                    }
                    ?>
            </tbody>
        </table>

    </div>
      

    </body>
</html>