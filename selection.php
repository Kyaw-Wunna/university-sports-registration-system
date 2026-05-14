<?php 
session_start();
include("./login/connect.php");


$titleL = "MU Sports Registration System";
$page = "home";

$jsL = "./js/app.js";

$recordL = "./records.php";
$eventL = "./login/homepage.php";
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
    include_once "./nav.php";
}


?>
<!DOCTYPE html>
<html>
    <head>
        <link href="./selection.css" rel="stylesheet" type="text/css"/>
    </head>
    <body>
        <div>
            <!-- Start Selection Container -->
                
            
            <div class="text-capitalize fw-bold h1 mx-2 stitle">
                <p>Selections</p>

            </div>
            <!-- Start Form -->
            
            <div class = "form2">
                    <div class = "col-md-8">
                        <form method = "GET" action = "">
                            <div class="row g-2">
                                <div class="col-md-2">
                                    <div class="form-floating">
                                    <input type="text" name = "syear" class="form-control" id="floatingInputGrid" placeholder="Year" value="<?php if(isset($_GET['syear'])){echo $_GET['syear'];} ?>" required>
                                    <label for="floatingInputGrid">Year</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-floating">
                                    <input type="text" name = "ssports" class="form-control" id="floatingInputGrid" placeholder="Sports" value="<?php if(isset($_GET['ssports'])){echo $_GET['ssports'];} ?>" required>
                                    <label for="floatingInputGrid">Sports</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-floating">
                                    <input type="text" name = "smajor" class="form-control" id="floatingInputGrid" placeholder="Major" value="<?php if(isset($_GET['smajor'])){echo $_GET['smajor'];} ?>" >
                                    <label for="floatingInputGrid">Major</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-floating">
                                    <select name = "sgender" class="form-select" id="floatingSelectGrid" value = "" required>
                                        <option selected>Select Gender</option>
                                        <option value="M">Male</option>
                                        <option value="F">Female</option>
                        
                                    </select>
                                    <label for="floatingSelectGrid">Gender</label>
                                    </div>
                                </div>
                                <button name = "ssubmit" type="submit" class="btn btn-primary col-md-3">Search</button>
                                
                            </div>
                        </form>
                    </div>
                    
                <!-- <div class = "col-md-2"></div> -->
            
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
                                    <th>University Level</th>
                                    <th>District Selection</th>
                                    <th>District Level</th>
                                    <th>National Selection</th>
                                    <th>National Level</th>
                                    <th>Year</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php 


                                    if(isset($_GET['syear'])){
                                        $sgender = $_GET['sgender'];
                                        $ssports = $_GET['ssports'];
                                        $syear = $_GET['syear'];
                                        $smajor = $_GET['smajor'];
                                        $sachievement = $_GET['sachievement'];

                                        if($smajor != null){
                                            $squery = "SELECT * FROM records WHERE year = '$syear' AND sports = '$ssports' AND major = '$smajor' AND gender = '$sgender' AND selection = '1' ORDER BY achievement, name";
                                        }else if($smajor == ''){                    
                                            $squery = "SELECT * FROM records WHERE year = '$syear' AND sports = '$ssports' AND gender = '$sgender' AND selection = '1' ORDER BY achievement, name";
                                        }
                                        
                                        $query_run = mysqli_query($conn,$squery);
                                        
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
                                                echo "";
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
                                        

                                        if(mysqli_num_rows($query_run)>0){
                                            foreach($query_run as $srow){
                                                ?>
                                                <tr>
                                                    <td><?php echo $srow['name']; ?></td>
                                                    <td><?php echo $srow['acyear']; ?></td>
                                                    <td><?php echo $srow['sports']; ?></td>
                                                    <td><?php echo $srow['major']; ?></td>
                                                    <td><?php achievement($srow['sachievement']); ?></td>
                                                    <td><?php selection($srow['dselection']); ?></td>
                                                    <td><?php achievement($srow['dachievement']); ?></td>
                                                    <td><?php selection($srow['nselection']); ?></td>
                                                    <td><?php achievement($srow['nachievement']); ?></td>
                                                    <td><?php echo $srow['year']; ?></td>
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

            

            <!-- End Selection Container -->
        </div>
    </body> 
</html>

