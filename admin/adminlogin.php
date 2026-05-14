<?php
include("../login/connect.php");
?>


<DOCTYPE html>
<html>
    <head>
        <title>Admin Login</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="createevents.css">
        <link rel="stylesheet" href="adminlogin.css">
    </head>
    <body>
    <div class="container" id="admsignIn">
        <h1 class="form-title">Sign In Admin</h1>
        <form method="POST" action="">
          <div class="input-group">
              <i class="fas fa-envelope"></i>
              <input type="text" name="name" id="name" placeholder="Name" required>
              <label for="name">Name</label>
          </div>
          <div class="input-group">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" id="password" placeholder="Password" required>
              <label for="password">Password</label>
          </div>
         
         <input type="submit" class="btn" value="Sign In" name="admsignIn">
        </form>
        
        <?php 
        function alert($msg) {
            echo '<script type="text/javascript">alert("' . $msg . '");</script>';
        }

        if(isset($_POST['admsignIn'])){
            $name=$_POST['name'];
            $password=$_POST['password'];
            $password=md5($password) ;
            
            $sql="SELECT * FROM admins WHERE name='$name' and password='$password'";
            $result=$conn->query($sql);
            if($result->num_rows>0){
             session_start();
             $row=$result->fetch_assoc();
             $_SESSION['name']=$row['name'];
             header("Location: adashboard.php");
             exit();
            }
            else{
                alert("Invalid Username or Password");
            //  header("Location: adminlogin.php?msg=Invalid Username or Password");
            }
         
         }
        
        
        ?>
       
      </div>

    </body>
</html>