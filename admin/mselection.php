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
        <title>Manage Selection</title>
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
         <div class = "row justify-content-center">
            <a href = "dselection.php" class = "col-3 btn btn-dark mb-3 m-3" style = "font-size: 22px;">Manage District Level Selection</a>
            <a href = "nselection.php" class = "col-3 btn btn-dark mb-3 m-3" style = "font-size: 22px;">Manage National Level Selection</a>
        </div>
        <div class="text-capitalize fw-bold h1 mx-2 title m-5">
                <p>Select For University Selections</p>

            </div>
        
        <table class="table table-hover text-center mt-4">
            <thead class = "table-dark">
                <tr>
                    <th scope="col">Year</th>
                    <th scope="col">Name</th>
                    <th scope="col">Sports</th>
                    <th scope="col">Team Name</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Select Selection</th>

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
                    
                    
                    $sql = "SELECT year,name,sports,Tname,gender FROM records WHERE selection IS NULL AND sachievement IS NULL AND year = '$year'
                            ORDER BY sports,gender,Tname";
                    $result = mysqli_query($conn, $sql);

                    function gender($g = ""){
                        if($g == "M"){
                            echo "Male";
                        }else if($g == "F"){
                            echo "Female";
                        }
                    }

                    
                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                            ?>

                            <tr class = 'text-center'>
                                <td><?php echo $row['year']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['sports']; ?></td>
                                <td><?php echo $row['Tname']; ?></td>
                                <td><?php gender($row['gender']) ?></td>
                               
                                <td>
                                    <!-- <a href = "editplacement.php?Tname=<?php //echo $row['Tname']; ?>
                                    &sports=<?php //echo $row['sports']; ?>&gender=<?php //echo $row['gender']; ?>" class = "link-dark">
                                    <i class = "fa-solid fa-pen-to-square fs-5 me-3"></i></a> -->
                                    <form id = "placementform" method = "post" action = "manageselection.php"> 
                                        <table class = "table table-borderless">
                                            <tbody style = "">
                                                <tr style = "">
                                                    
                                                    <th class = "mt-0 pt-0 pb-0 mb-0">
                                                        <!-- <select class="form-select" name = "placement" aria-label="Small select example">
                                                            <option selected>Placement</option>
                                                            <option value="1">First</option>
                                                            <option value="2">Second</option>
                                                            <option value="3">Third</option>
                                                            <option value="0">Unplaced</option>
                                                        </select> -->
                                                        <input class="form-check-input" style = "height: 24px; width: 24px;" type = "radio" name = "selection" id = "selection1" value = "1">
                                                        <label class="form-check-label" style = "font-size: 20px;">Select</label>
                                                        <input class="form-check-input" style = "height: 24px; width: 24px;" type = "radio" name = "selection" id = "selection2" value = "0">
                                                        <label class="form-check-label" style = "font-size: 20px;">Not Select</label>

                                                    </th>
                                                    <th class = "mt-1 pt-0 pb-0 mb-0">
                                                        <input type = "hidden" name = "name" value = "<?php echo $row['name']; ?>">
                                                        <input type = "hidden" name = "sports" value = "<?php echo $row['sports']; ?>">
                                                        <input type = "hidden" name = "gender" value = "<?php echo $row['gender']; ?>">
                                                        <input type="submit" class="btn btn-primary" value="Submit" name="Submit">
                                                    </th> 
                                                    
                                                </tr>
                                                 
                                            </tbody>
                                        </table>

                                        
                                        
                                    </form>


                                </td>
                            </tr>


                            
                            <?php
                        }
                    }
                    ?>
            </tbody>
        </table>

    </div>
      
            

    <script src="./placement.js" type="text/javascript"></script>
    </body>
</html>