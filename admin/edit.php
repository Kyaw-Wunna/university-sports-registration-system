<?php
include("../login/connect.php");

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


<DOCTYPE html>
<html>
    <head>
        <!-- fontawesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
        <link rel="stylesheet" href="createevents.css">
        <title>Edit Events</title>
    </head>
    <body>
    <div class="container">
      <h1 class="form-title">Edit Events</h1>
      <?php
        $id = $_GET['id'];
        $sql = "SELECT * FROM competitions WHERE Id = '$id' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);   
        
      ?>
      <form method="post" action="">
        <div class="input-group">
            <i class="fa-solid fa-calendar-days"></i>
            <input type="text" name="year" id="year" placeholder="" value = "<?php echo $row['year']; ?>" required>
            <label for="year">Year</label>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-basketball"></i>
            <input type="text" name="sports" id="sports" placeholder="Sports Type" value = "<?php echo $row['sports']; ?>" required>
            <label for="sports">Sports Type</label>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-mars-and-venus"></i>
            <input type="text" name="gender" id="gender" placeholder="" value = "<?php echo $row['gender']; ?>" required>
            <label for="gender">Gender (M or F or Both)</label>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-calendar-days"></i>
            <input type="text" name="date" id="date" placeholder="Date" value = "<?php echo $row['date']; ?>" required>
            <label for="date">Date eg.(25JUNE2024)</label>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-clock"></i>
            <input type="text" name="time" id="time" placeholder="Time" value = "<?php echo $row['time']; ?>" required>
            <label for="time">Time eg.(10:00AM)</label>
        </div>

        
        
       <input type="submit" class="btn" value="Update" name="update">
      </form>

      <?php 
        function alert($msg) {
            echo '<script type="text/javascript">alert("' . $msg . '");</script>';
            }

        if(isset($_POST['update'])){
            $year=$_POST['year'];
            $sports=$_POST['sports'];
            $gender=$_POST['gender'];
            $date=$_POST['date'];
            $time=$_POST['time'];
            
            $check="SELECT * From competitions where year='$year' and sports='$sports' and gender='$gender' and date='$date' and time='$time'";
             $result=$conn->query($check);
             if($result->num_rows>0){
                
                alert("Update Event Exists!");

                
                
             }
             else{
                $insertQuery="UPDATE `competitions` SET `year`='$year',`sports`='$sports',
                            `gender`='$gender',`date`='$date',`time`='$time' WHERE Id = '$id'";
                    if($conn->query($insertQuery)==TRUE){
                        header("Location: adminpanel.php?msg=Event Updated Successfully!");
                    }
                    else{
                        echo "Error:".$conn->error;
                    }
             }
           
        
        }

      ?>
      </div>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    </body>
</html>