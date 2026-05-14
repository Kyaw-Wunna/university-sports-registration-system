<?php
session_start();
include("./connect.php");

$homeL = "./homepage.php";
$eventL = "./homepage.php";
$recordL = "../records.php";
$nameL = "./homepage.php";
$logoutL = "./logout.php";
$titleL = "MU Sports Registration System";
$cssL = "../nav.css";
$jsL = "../js/app.js";

include_once "../unav.php";


function year(){
    $year = date("Y");
    $month = date("m");
    if( $month == 12 || $month <= 04){
        return $year."SEM1";
    }else {
        return $year."SEM2";
    }
}



?>

<!DOCTYPE html>
<html>
    <head>
        <!-- <link href = "style.css" rel = "stylesheet" type = "text/css"/> -->
        <link href = "sregistration.css" rel = "stylesheet" type = "text/css"/>
    </head>
    <body>
    <div class="container">
      <h1 class="form-title">Sports Registration Form</h1>
      <form method="post" action="">
        <div class="input-group">
           <i class="fas fa-user"></i>
           <input type="text" name="name" id="name" value = "<?php echo $name; ?>" required>
           <label for="name">Name</label>
        </div>

        <div class="input-group">
            <i class="fa-regular fa-id-badge"></i>
            <input type="text" name="SNo" id="SNo" placeholder="" value = "<?php echo $sno; ?>" required>
            <label for="SNo">Student Enrollment Number</label>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-book"></i>
            <input type="text" name="major" id="major" placeholder="" value = "<?php echo $major; ?>" required>
            <label for="major">Major</label>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-graduation-cap"></i>
            <input type="text" name="AcademicYear" id="AcademicYear" placeholder="" value = "<?php echo $acyear; ?>" required>
            <label for="AcademicYear">Academic Year</label>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-basketball"></i>
            <input type="text" name="sports" id="sports" placeholder="Sports Type" required>
            <label for="sports">Sports Type</label>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-people-group"></i>
            <input type="text" name="Tname" id="Tname" placeholder="" required>
            <label for="Tname">Team Name(If Individual, just type ' i ')</label>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-mars-and-venus"></i>
            <input type="text" name="gender" id="gender" placeholder="" required>
            <label for="gender">Gender (M or F)</label>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-calendar-days"></i>
            <input type="text" name="year" id="year" placeholder="" value = "<?php echo year(); ?>" required>
            <label for="year">Year</label>
        </div>
        
       <input type="submit" class="btn" value="Submit" name="register">
      </form>

      <?php 
        function alert($msg) {
            echo '<script type="text/javascript">alert("' . $msg . '");</script>';
            }

        if(isset($_POST['register'])){
            $name=$_POST['name'];
            $SNo=$_POST['SNo'];
            $major=$_POST['major'];
            $acyear=$_POST['AcademicYear'];
            $sports=$_POST['sports'];
            $Tname = $_POST['Tname'];
            $gender = $_POST['gender'];
            $year = $_POST['year'];
            $check="SELECT * From records where sports='$sports' and year='$year' and SNo='$SNo'";
             $result=$conn->query($check);
             if($result->num_rows>0){
                
                alert("You Have Already Registered!");

                
                
             }
             else{
                $insertQuery="INSERT INTO records(name,SNo,major,acyear,sports,Tname,gender,year)
                               VALUES ('$name','$SNo','$major','$acyear','$sports','$Tname','$gender','$year')";
                    if($conn->query($insertQuery)==TRUE){
                        alert("Registration Successful!");
                        echo "<script>location.href = './homepage.php'</script>";
                    }
                    else{
                        echo "Error:".$conn->error;
                    }
             }
           
        
        }

      ?>
      </div>
      <script src="sregistration.js" ></script>
    </body>
</html>