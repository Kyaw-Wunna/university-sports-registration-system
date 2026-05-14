<?php   
    

    if(isset($_SESSION['name'])){
        $name=$_SESSION['name'];
        $query=mysqli_query($conn, "SELECT * FROM `admins` WHERE admins.name='$name'");
        while($row=mysqli_fetch_array($query)){
            $admname = $row['name'];
           
        }
    }
 
 
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $titleL; ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEAg3QhqLMpG8r+8fhAXLRk2vvoC2f3B09zVXn8CA5QIVfZOJ3BCsw2P0p/We" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- fontawesome css1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="<?php echo $cssL ?>" rel="stylesheet" type="text/css"/>

    <header id = "home">
            <!-- Start Navbar  -->
            <nav class="navbar navbar-expand-lg fixed-top">
                <a href="<?php echo $admpanel; ?>" class="navbar-brand text-light mx-3">
                    <span class="text-uppercase fw-bold h1 mx-2">MU<span class="h3">Sports Registration System</span></span>
                </a>

                <button class="navbar-toggler navbuttons" data-bs-toggle="collapse" data-bs-target="#nav">
                    <div class="bg-light lines1"></div>
                    <div class="bg-light lines2"></div>
                    <div class="bg-light lines3"></div>
                </button>

                <div class="navbar-collapse collapse justify-content-end text-uppercase fw-bolder" id="nav">
                    <ul class="navbar-nav">
                    <!-- <li class="navbar-item"><a href="./adashboard.php" style = "font-size: 22px;" class="nav-link m-2 menuitems">Dashbboard</a></li> -->
                        <li class="navbar-item"><a href="./adminpanel.php" style = "font-size: 22px;" class="nav-link m-2 menuitems">Manage Events</a></li>
                        <li class="navbar-item"><a href="./placement.php" style = "font-size: 22px;" class="nav-link m-2 menuitems">Manage Placement</a></li>
                        <li class="navbar-item"><a href="./mselection.php" style = "font-size: 22px;" class="nav-link m-2 menuitems">Manage Selections</a></li>
                        <!-- <li class="navbar-item"><a href="<?php echo $recordL; ?>" class="nav-link m-2 menuitems">Records</a></li> -->
                        <li class="navbar-item" id = "name"><a href="<?php echo $nameL; ?>" style = "font-size: 22px;" class="nav-link m-2 menuitems"><?php echo $admname;  ?></a></li>
                        <li class="navbar-item" id = "logout"><a href="<?php echo $logoutL; ?>" style = "font-size: 22px;" class="nav-link m-2 menuitems">LogOut</a></li>
                    </ul>
                </div>
            </nav>
            <!-- End Navbar -->
        </header>
    
</head>
<body>



    <!-- bootstrap css1 js2 -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js" integrity="sha384-eMNCOe7tC1doHpGoWe/6oMVemdAVTMs2xqW4mwXrXsW0L84Iytr2wi5v2QjrP/xp" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js" integrity="sha384-cn7l7gDp0eyniUwwAZgrzD06kc/tftFf19TOAs2zVinnD/C7E91j9yyk5//jjpt/" crossorigin="anonymous"></script>
    <!-- jquery js1  -->
    <script src = "https://code.jquery.com/jquery-3.6.0.min.js
    " type = "text/javascript"></script>
    <!-- custom javascript -->
    <script src="<?php echo $jsL ?>" type="text/javascript"></script>
    
</body>
</html>