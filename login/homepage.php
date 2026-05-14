<?php
session_start();
include("./connect.php");

$homeL = "./homepage.php";
$recordL = "../records.php";
$nameL = "./homepage.php";
$logoutL = "./logout.php";
$titleL = "MU Sports Registration System";

$jsL = "../js/app.js";

// include_once "../unav.php";

$user = (isset($_SESSION['email']) ? $_SESSION['email'] : null);
if($user != null){
    $homeL = "./homepage.php";
    $nameL = "./homepage.php";

    $logoutL = "./logout.php";
    $cssL = "../nav.css";
    $eventL = "./homepage.php";
    $contactL = "./contact.php";
    include_once "../unav.php";
    
}else if(!isset($_SESSION['email'])){
    
    $homeL = "../index.html";
    $loginL = "./index.php";
    $AloginL = "../admin/adminlogin.php";
    $ncssL = "../nav.css";
    $eventL = "./homepage.php";
    $contactL = "./contact.php";
    include_once "../nav.php";
    
}



?>
<!DOCTYPE html>
<html>
    <head>
        <title></title>
        <link href = "homepage.css" rel = "stylesheet" type = "text/css"/>
    </head>
    <body>
            <div class="text-capitalize fw-bold h1 mx-2 title">
                <p id = "user" class = "text-center">Welcome! <?php echo $name?></p>
                <p class = "text-center">Join the Competition For <?php echo year();?>!</p>
                <div class="text-capitalize fw-bold h1 mx-2 title2">
                    <p>These events are available for registration.</p>

                </div>

            </div>
            
            <div class = "t">
                <div class = "col-md-10">
                    <div class = "card mt-4">
                        <div class = "card=-body">
                            <table class = "table table-bordered table-responsive">
                                <thead class = "text-center">
                                    <tr>
                                        <th>Year</th>
                                        <th>Sports</th>
                                        <th>Gender</th>
                                        <th>Date</th>
                                        <th>Time</th>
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

                                            <tr class = 'text-center fs-5'>
                                                <td><?php echo $row['year']; ?></td>
                                                <td><?php echo $row['sports']; ?></td>
                                                <td><?php gender($row['gender']) ?></td>
                                                <td><?php echo $row['date']; ?></td>
                                                <td><?php echo $row['time']; ?></td>
                                            </tr>


                                           
                                            <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id = "userbtn" class = "rbtn">
                    <a href = "sregistration.php"><button name = "submit" type="submit" class="btn btn-primary col-md-2 fs-4">Register Now</button></a>
                </div>

                <div id = "notuser" class = "rbtn">
                    <a href = "index.php"><button name = "submit" type="submit" class="btn btn-primary col-md-2 fs-4">Login To Register</button></a>
                </div>
            </div>

            <!-- Dynamic -->
            <?php
                if($user != null){
                    // session_start();
                    $email=$_SESSION['email'];
                    $query=mysqli_query($conn, "SELECT users.* FROM `users` WHERE users.email='$email'");
                    while($row=mysqli_fetch_array($query)){
                        $name = $row['firstName'].' '.$row['lastName'];
                    }
            
            ?>
                <script type = "text/javascript">
                    
                    const user=document.getElementById('user');
                    const userbtn=document.getElementById('userbtn');
                    const notuser=document.getElementById('notuser');
                    
                    
                    notuser.style.display = "none";
                    user.style.display = "block";
                    userbtn.style.display = "block";
                    
                </script>
            <?php
                }else{
                    if(!isset($_SESSION['email'])){

                    
            ?>
                <script type = "text/javascript">
                    
                    const user=document.getElementById('user');
                    const userbtn=document.getElementById('userbtn');
                    const notuser=document.getElementById('notuser');
                    
                    user.style.display = "none";
                    notuser.style.display = "block";
                    userbtn.style.display = "none";
                    
                </script>
            <?php
                }
            }
            ?>
    </body>
</html>