<?php   
    session_start();
    include("./login/connect.php");
    
    // $user = (isset($_SESSION['email']) ? $_SESSION['email'] : null);
    // if($user != null){
    //     $email=$_SESSION['email'];
    //     $query=mysqli_query($conn, "SELECT users.* FROM `users` WHERE users.email='$email'");
    //     while($row=mysqli_fetch_array($query)){
    //         $name = $row['firstName'].' '.$row['lastName'];
            
    //     }
    // }
    // else{


    // if(isset($_SESSION['email'])){
    //     $email=$_SESSION['email'];
    //     $query=mysqli_query($conn, "SELECT users.* FROM `users` WHERE users.email='$email'");
    //     while($row=mysqli_fetch_array($query)){
    //         $name = $row['firstName'].' '.$row['lastName'];
    //     }
    // }
    
$titleL = "MU Sports Registration System";
$page = "home";

$jsL = "./js/app.js";

$recordL = "./records.php";
$eventL = "./login/homepage.php";
$contactL = "./login/contact.php";

$user = (isset($_SESSION['email']) ? $_SESSION['email'] : null);
if($user != null){
    $homeL = "./login/homepage.php";
    $nameL = "./login/homepage.php";

    $logoutL = "./login/logout.php";
    $cssL = "./nav.css";
    
    include_once "./unav.php";

}else if(!isset($_SESSION['email'])){
    
    $homeL = "./index.html";
    $loginL = "./login/index.php";
    $AloginL = "./admin/adminlogin.php";
    $ncssL = "./nav.css";
    include_once "./nav.php";}

    // }
?>



<!DOCTYPE html>
<html>
    <head>
        <title>Records</title>
        <!-- bootstrap css1 js2 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEAg3QhqLMpG8r+8fhAXLRk2vvoC2f3B09zVXn8CA5QIVfZOJ3BCsw2P0p/We" crossorigin="anonymous">
        <!-- fontawesome css1 -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="./css/records.css" rel="stylesheet" type="text/css"/>
    </head>
    
    <body>
        <!-- Start Header  -->
        
        
        <header id = "home">
            <!-- Start Navbar  -->
            

            <!--Start Records -->
            <div class="text-capitalize fw-bold h1 mx-2 title">
                <p>Participants Records</p>

            </div>

            

            
            <!-- Start Form -->
            
            <div class = "form">
                    <div class = "col-md-8">
                        <form method = "GET" action = "">
                            <div class="row g-2">
                                <div class="col-md-2">
                                    <div class="form-floating">
                                    <input type="text" name = "year" class="form-control" id="floatingInputGrid" placeholder="Year" value="<?php if(isset($_GET['year'])){echo $_GET['year'];} ?>" required>
                                    <label for="floatingInputGrid">Year</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-floating">
                                    <input type="text" name = "sports" class="form-control" id="floatingInputGrid" placeholder="Sports" value="<?php if(isset($_GET['sports'])){echo $_GET['sports'];} ?>" required>
                                    <label for="floatingInputGrid">Sports</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-floating">
                                    <input type="text" name = "major" class="form-control" id="floatingInputGrid" placeholder="Major" value="<?php if(isset($_GET['major'])){echo $_GET['major'];} ?>" >
                                    <label for="floatingInputGrid">Major</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-floating">
                                    <select name = "gender" class="form-select" id="floatingSelectGrid" value = "" required>
                                        <option selected>Select Gender</option>
                                        <option value="M">Male</option>
                                        <option value="F">Female</option>
                        
                                    </select>
                                    <label for="floatingSelectGrid">Gender</label>
                                    </div>
                                </div>
                                <button name = "submit" type="submit" class="btn btn-primary col-md-3">Search</button>
                                
                            </div>
                        </form>
                    </div>
                    
                <!-- <div class = "col-md-2"></div> -->
            <div>
            <!-- End Form -->
            
            <!-- Start Container -->
                
                <table class = "table">
                    
                    <?php  
                        $conn= mysqli_connect("localhost","root","","SportsRegistration");
                        if($conn->connect_error){
                            echo "Failed to connect DB".$conn->connect_error;
                        }

                        // if(mysqli_connect_errno()){
                        //     echo "Failed to connect!";
                        //     exit();
                        // }
                        // echo "Connected successfully";

                    // $sql = "SELECT * FROM records";
                    // $result = mysqli_query($conn,$sql);
                    // if($result){
                    //     $num = mysqli_num_rows($result);
                    //     echo $num;}

                    ?>
                    
                    
                </table> 
                
            </div> 

            <div class = "col-md-12">
                <div class = "card mt-4">
                    <div class = "card=-body">
                        <table class = "table table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Academic Year</th>
                                    <th>Sports</th>
                                    <th>Major</th>
                                    <th>Team Name</th>
                                    <th>Achievements</th>
                                    <th>University Selection</th>
                                    <th>Year</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    if(isset($_GET['year'])){
                                        $gender = $_GET['gender'];
                                        $sports = $_GET['sports'];
                                        $year = $_GET['year'];
                                        $major = $_GET['major'];

                                        if($major != null){
                                            $query = "SELECT * FROM records WHERE year = '$year' AND sports = '$sports' AND major = '$major' AND gender = '$gender' ORDER BY achievement, name";
                                        }else if($major == ''){                    
                                            $query = "SELECT * FROM records WHERE year = '$year' AND sports = '$sports' AND gender = '$gender'  ORDER BY achievement,Tname, name";
                                        }
                                        
                                        $query_run = mysqli_query($conn,$query);
                                        
                                        function achievement($a = ""){
                                            if($a == 1){
                                                echo "First Place";
                                            }
                                            else if($a == 2){
                                                echo "Second Place";
                                            }
                                            else if($a == 3){
                                                echo "Third Place";
                                            }
                                            else if($a == Null){
                                                echo "In Progress!";
                                            }
                                            else if($a == 0){
                                                echo "Unplaced";
                                            }
                                            
                                        }

                                        function selection($s = ""){
                                            if($s == 1){
                                                echo "Selected";
                                            }
                                            else if($s == Null){
                                                echo "";
                                            }
                                            else if($s == 0){
                                                echo "Not Selected";
                                            }
                                        }

                                        function individual($b = ""){
                                            if($b == 'i'){
                                                echo "Individual";
                                            }else {
                                                echo $b;
                                            }
                                            
                                        }

                                        if(mysqli_num_rows($query_run)>0){
                                            foreach($query_run as $row){
                                                ?>
                                                <tr>
                                                    <td><?php echo $row['name']; ?></td>
                                                    <td><?php echo $row['acyear']; ?></td>
                                                    <td><?php echo $row['sports']; ?></td>
                                                    <td><?php echo $row['major']; ?></td>
                                                    <td><?php individual($row['Tname']) ?></td>
                                                    <td><?php achievement($row['achievement']) ?></td>
                                                    <td><?php selection($row['selection']) ?></td>
                                                    <td><?php echo $row['year']; ?></td>
                                                </tr>
                                                <?php

                                            }

                                        }
                                        else{
                                            ?>
                                                <tr>
                                                    <td colspan = "7">No Record Found</td>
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

            <!-- End Container -->
            <!-- End Records -->

            <div class = "sbtn">
                <a href = "selection.php"><button name = "submit" type="submit" class="btn btn-primary col-md-2 cbtn">Search For Selections</button></a>
            </div>

            

    </body>
</html>