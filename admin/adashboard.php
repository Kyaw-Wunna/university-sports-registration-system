<?php
session_start();

$conn = null;
include_once __DIR__ . "/../login/connect.php";

if (!isset($conn) || $conn === null) {
    if (isset($con)) {
        $conn = $con;
    } elseif (isset($mysqli)) {
        $conn = $mysqli;
    } elseif (isset($link)) {
        $conn = $link;
    } else {
        $conn = new mysqli("localhost", "root", "", "SportsRegistration");
        if ($conn->connect_error) {
            die("Failed to connect DB" . $conn->connect_error);
        }
    }
}

$admpanel = "./adashboard.php";
$recordL = "../records.php";
$nameL = "./adminpanel.php";
$logoutL = "./adminlogout.php";
$titleL = "Admin Dashboard";
$cssL = "../nav.css";
$jsL = "../js/app.js";

include_once "./anav.php";

?>

<DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="./astyle.css">
        <link rel="stylesheet" href="./dashboard.css">
        <link rel="stylesheet" href="./print.css" media = "print">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script>
            function searchTable($searchBox, $table) {
                let input = document.getElementById($searchBox).value.toUpperCase();
                let table = document.getElementById($table);
                let tr = table.getElementsByTagName("tr");

                for (let i = 1; i < tr.length; i++) { // Skip the header row
                    let tdArray = tr[i].getElementsByTagName("td");
                    let match = false;
                    
                    // Loop through all table cells to see if there's a match
                    for (let j = 0; j < tdArray.length; j++) {
                        if (tdArray[j]) {
                            let textValue = tdArray[j].textContent || tdArray[j].innerText;
                            if (textValue.toUpperCase().indexOf(input) > -1) {
                                match = true;
                                break;
                            }
                        }
                    }

                    tr[i].style.display = match ? "" : "none";
                }
            }
        </script>
        <title>Admin Panel</title>
    </head>
    <body>
        <main class = "mt-5 p-3">
            <div class = "container-fluid">
            
                <div class = "analysisCharts" id = "charts">
                <div class = "row mt-5 mb-5 dashboard">
                    <div class = "col-md-12 mt-3 text-center fw-bold fs-1">Admin Dashboard</div>
                </div>
                <?php 
                    if(isset($_GET['msg'])){
                        $msg = $_GET['msg'];
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            '.$msg.'
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';
                    }
                ?>
                <div id = "allCharts">
                    <div class = "row">
                        <div class = "col-md-6 graph" id = "graph6">
                            <div class = "card">
                                <div class = "card-header fs-4 text-center">
                                    Analysis of Previous Competition(2024SEM1)
                                </div>
                                <div class = "card-body" id = "card">
                                    <canvas id = "bar" class = "chart" width = "480" height =  "320"></canvas>
                                </div>
                                
                                
                                 <button class = "btn btn-primary col-3 fs-5" id = "print6">Print</button>
                                
                            </div>
                            
                        </div>
                        <div class = "col-md-6 graph" id = "graph7">
                            <div class = "card">
                                <div class = "card-header fs-4 text-center">
                                    Overall Participants Students Analysis By Recent Years
                                </div>
                                <div class = "card-body">
                                    <div>
                                        <canvas id = "line" class = "chart" width = "480" height =  "320"></canvas>
                                    </div>
                                </div>
                                
                                <button class = "btn btn-primary col-3 fs-5" id = "print7">Print</button>
                                
                            </div>
                            
                        </div>
                    </div>
                    <div class = "row mt-5">
                        <div class = "col-md-6 graph" id = "graph8">
                            <div class = "card">
                                <div class = "card-header fs-4 text-center">
                                    Analysis Chart Of Most Interested Sports By 200 Students </br> (Male-100/Female-100)
                                </div>
                                <div class = "card-body">
                                    <canvas id = "radar" class = "chart" width = "580" height =  "300"></canvas>
                                </div>
                                
                                <button class = "btn btn-primary col-3 fs-5" id = "print8">Print</button>
                                
                            </div>
                            
                        </div>
                        <div class = "col-md-6 graph" id = "graph9">
                            <div class = "card">
                                <div class = "card-header fs-4 text-center">
                                    Overall Students Analysis
                                </div>
                                <div class = "card-body">
                                    <div style = "height: 700px;" >
                                        <canvas id = "doughnut" class = "chart" width = "580" height =  "300"></canvas>
                                    </div>
                                </div>
                               
                                <button class = "btn btn-primary col-3 fs-5" id = "print9">Print</button>
                                
                               
                            </div>
                        </div>
                    </div>
                    </div>
                   
                </div>
                <div class = "row mt-5">
                    <div style = "width: 1300px; margin-left: auto; margin-right: auto;" class = "message">
                        <div class = "text-center fw-bold fs-2">Messages</div>
                        <table class = "table table-hover text-center mt-4">
                            <thead class = "" id = "thead4" style = "background: #D3D3D3; color: black;">
                                <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Subject</th>
                                    <th scope="col">Message</th>
                                    <th scope="col">Action</th>
                                <tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $sql = "SELECT * FROM messages";
                                    $result = mysqli_query($conn, $sql);
                                    
                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                ?>
                                <tr class = "text-center">
                                    <td><?php echo $row['name'] ?></td>
                                    <td><?php echo $row['email'] ?></td>
                                    <td><?php echo $row['subject'] ?></td>
                                    <td><?php echo $row['message'] ?></td>
                                    <td>
                                        <a href = "mailto:<?php echo $row['email'] ?>" class = "btn btn-primary"><i class="fa-solid fa-reply"></i> Reply</a>
                                        <a href = "deletemessage.php?id=<?php echo $row['id'] ?>" class = "btn btn-danger"><i class="fa-solid fa-trash"></i> Delete</a>
                                    </td>
                                </tr>
                                <?php
                                        }
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class = "row mt-5">
                    <div class = "col-md-12" >
                        <div class = "Alltable" id = "table1" style = "width: 1000px; margin-left: auto; margin-right: auto;">
                            <div class = "text-center fw-bold fs-2">Registered Teams(<?php echo year(); ?>)</div>
                            <div style ="display: flex; align-items: center;">
                            
                                <input type="text" id="searchBox2" onkeyup="searchTable('searchBox2','sports')" placeholder="Search anything here..." class = "mt-4 fs-5" style = "padding:  14px; width: 100%">
                                <i class="fa-solid fa-magnifying-glass glass" style = "font-size: 40px; margin-top:30px; margin-left: 20px;"></i>
                                   
                            </div>
                            <table class = "table table-hover text-center mt-4" id = "sports">
                                <thead class = "" id = "thead1" style = "background: #D3D3D3; color: black;">
                                    <tr>
                                        <th scope="col">Sports Type</th>
                                        <th scope="col">Team Name</th>
                                        <th scope="col">Gender</th>
                                    <tr>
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

                                        $sql = "SELECT sports,Tname,gender FROM records WHERE year = '$year'
                                                GROUP BY Tname,gender,sports ORDER BY sports,gender,Tname";
                                        $result = mysqli_query($conn, $sql);

                                        function gender($g = ""){
                                            if($g == "M"){
                                                echo "Male";
                                            }else if($g == "F"){
                                                echo "Female";
                                            }
                                        }

                                        function individual($i = ""){
                                            if($i == "i"){
                                                echo "Individual";
                                            }else {
                                                echo $i;
                                            }

                                        }
                                                    
                                        if(mysqli_num_rows($result) > 0){
                                            while($row = mysqli_fetch_assoc($result)){
                                    
                                    ?>
                                    <tr class = "text-center">
                                        <td><?php echo $row['sports'] ?></td>
                                        <td><?php individual($row['Tname']) ?></td>
                                        <td><?php gender($row['gender']) ?></td>
                                    </tr>

                                    <?php 
                                            }
                                        }
                                    ?>
                                </tbody>
                            </table>
                            <div>
                                <button class = "btn btn-primary col-3 fs-5" id = "print1">Print</button>
                                <!-- <a href = "printtable1.php" class = "btn btn-primary">Print</a> -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class = "row mt-5">
                    <div class = "Alltable col-md-12 mt-5" id = "table3" style = "width: 800px; margin-left: auto; margin-right: auto;">
                        <div class = "text-center fw-bold fs-2">Participation Summary by Sports Type and Gender(<?php echo year(); ?>)</div>
                        <table class = "table table-hover text-center mt-4">
                            <thead class = "" id = "thead3" style = "background: #D3D3D3; color: black;">
                                <tr>
                                    <th scope="col">Sports Type</th>
                                    <th scope="col">Male</th>
                                    <th scope="col">Female</th>
                                <tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $sql = "SELECT sports,
                                            COUNT(CASE WHEN gender = 'M' THEN 1 END) AS Males,
                                            COUNT(CASE WHEN gender = 'F' THEN 1 END) AS Females
                                            FROM 
                                                records
                                            WHERE 
                                                year = '$year'
                                            GROUP BY 
                                                sports;";
                                    $result = mysqli_query($conn, $sql);
        
                                    $totalM = 0;
                                    $totalF = 0;

                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                
                                
                                
                                
                                ?>
                                <tr class = "text-center">
                                    <td><?php echo $row['sports'] ?></td>
                                    <td><?php echo $row['Males'] ?></td>
                                    <td><?php echo $row['Females'] ?></td>
                                </tr>
                                <?php
                                    $totalM += $row['Males'];
                                    $totalF += $row['Females'];
                                
                                        }

                                    }
                                ?>
                                <tr class = "text-center" style = "background: #F5FFFA;">
                                    <td>Total Participaints</td>
                                    <td><?php echo $totalM ?></td>
                                    <td><?php echo $totalF ?></td>
                                </tr>
                            </tbody>
                        </table>
                            <p style="margin-top: 10px; font-style: italic; color: #555; font-size: 20px;">
                                <strong>Note:</strong> The "Total Participants" field represents the sum of participants in each sport. 
                                However, since some individuals may participate in more than one sport, this total does not necessarily represent unique participants. 
                                A single student could be counted multiple times if they are involved in multiple sports.
                            </p>

                            <div>
                                <button class = "btn btn-primary col-3 fs-5" id = "print3">Print</button>
                            </div>
                        </div>
                </div>
                <div class = "row mt-5">
                    <div class = "Alltable col-md-12 mt-5 table2" id = "table2" style = "width: 1000px; margin-left: auto; margin-right: auto;">
                        <div class = "text-center fw-bold fs-2">Registered Students for This Semester(<?php echo year(); ?>)</div>
                        <div style ="display: flex; align-items: center;">
                            <input type="text" id="searchBox" onkeyup="searchTable('searchBox','studentsTable')" placeholder="Search anything here..." class = "mt-4 fs-5" style = "padding:  14px; width: 100%">
                            <i class="fa-solid fa-magnifying-glass glass" style = "font-size: 40px; margin-top:30px; margin-left: 15px;"></i>
                        </div>
                        <table class = "table table-hover text-center mt-4" id = "studentsTable">
                                <thead class = "" id = "thead2" style = "background: #D3D3D3; color: black;">
                                    <tr>
                                        <th scope="col">Name</th>
                                        <th scope="col">Major</th>
                                        <th scope="col">Sports Type</th>
                                        <th scope="col">Team Name</th>
                                        <th scope="col">Gender</th>
                                    <tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $sql = "SELECT name,major,sports,Tname,gender FROM records WHERE year = '$year'
                                                ORDER BY sports,gender,Tname";
                                        $result = mysqli_query($conn, $sql);
          
                                        if(mysqli_num_rows($result) > 0){
                                            while($row = mysqli_fetch_assoc($result)){
                                    
                                    
                                    
                                    
                                    ?>
                                    <tr class = "text-center">
                                        <td><?php echo $row['name'] ?></td>
                                        <td><?php echo $row['major'] ?></td>
                                        <td><?php echo $row['sports'] ?></td>
                                        <td><?php individual($row['Tname']) ?></td>
                                        <td><?php gender($row['gender']) ?></td>
                                    </tr>
                                    <?php 
                                            }
                                        } else{
                                            echo "No records found";
                                        }
                                    ?>
                                </tbody>
                        </table>
                        <div>
                            <button class = "btn btn-primary col-3 fs-5" id = "print2">Print</button>
                             <!-- <a href = "printtable1.php" class = "btn btn-primary">Print</a> -->
                        </div>

                        <script>
                            
                                var print1 = document.getElementById('print1');
                                var print2 = document.getElementById('print2');
                                var print3 = document.getElementById('print3');
                                // var print5 = document.getElementById('print5');
                                var print6 = document.getElementById('print6');
                                var print7 = document.getElementById('print7');
                                var print8 = document.getElementById('print8');
                                var print9 = document.getElementById('print9');
                                var graph6 = document.getElementById('graph6');
                                var graph7 = document.getElementById('graph7');
                                var graph8 = document.getElementById('graph8');
                                var graph9 = document.getElementById('graph9');
                                var table1 = document.getElementById('table1');
                                var table2 = document.getElementById('table2');
                                var table3 = document.getElementById('table3');
                                // var allCharts = document.getElementById('allCharts');
                                var searchBox = document.getElementById('searchBox2');
                                // var row = document.getElementbyclass('row');
                                
                                function printElement(elementId) {
                                    document.querySelectorAll('.graph, .Alltable').forEach(function(element) {
                                        element.classList.remove('print');
                                        element.classList.add('no-print');
                                    });

                                    var elementToPrint = document.getElementById(elementId);
                                    elementToPrint.classList.add('print');
                                    elementToPrint.classList.remove('no-print');
                                    
                                    window.print();
                                }

                                


                                
                                print1.addEventListener('click', function(){
                                   
                                    printElement('table1');
                                });

                                print2.addEventListener('click', function(){
                                   
                                    printElement('table2');
                                });

                                print3.addEventListener('click', function(){
                                    
                                    printElement('table3');
                                });

                              

                                print6.addEventListener('click', function(){
                                    printElement('graph6');
                                });

                                print7.addEventListener('click', function(){
                                    printElement('graph7');
                                });

                                print8.addEventListener('click', function(){
                                    printElement('graph8');
                                });

                                print9.addEventListener('click', function(){
                                    printElement('graph9');
                                });

                               
                            
                        </script>

                    </div>
                </div>
                

            </div>
        </main>

        <!-- chart -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>

                Chart.defaults.font.size = 20;
                const ctx = document.getElementById('bar');

                new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Basketball', 'Table Tennis', 'Badminton', 'Volleyball', 'Football', 'Petanque'],
                    datasets: [{
                    label: 'Participants',
                    data: [28, 12, 15, 32, 26, 21],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 206, 86)',
                        'rgb(75, 192, 192)',
                        'rgb(153, 102, 255)',
                        'rgb(255, 159, 64)'
                    ],
                    borderWidth: 1
                    }]
                },
                options: {
                    responsive: false,
                    scales: {
                    y: {
                        beginAtZero: true
                    }
                    }
                }
                });

                Chart.defaults.font.size = 20;
                const ctx2 = document.getElementById('doughnut');

                new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Overall Students', 'Male', 'Female', 'Participant Male', 'Participant Female', 'Male Selection','Female Selection'],
                    datasets: [{
                    label: 'Participants',
                    data: [1467, 280, 1187, 52, 32, 11, 15],
                    borderWidth: 1
                    }]
                },
                options: {
                    responsive: false
                }
                });

                Chart.defaults.font.size = 20;
                const ctx3 = document.getElementById('line');

                new Chart(ctx3, {
                type: 'line',
                data: {
                    labels: ['2022SEM1', '2022SEM2', '2023SEM1', '2023SEM2', '2024SEM1', '2024SEM2'],
                    datasets: [{
                    label: 'Participants',
                    data: [54, 63, 35, 59, 73, 84],
                    borderWidth: 1
                    }]
                },
                options: {
                    responsive: false,
                    scales: {
                    y: {
                        beginAtZero: true
                    }
                    }
                }
                });

                Chart.defaults.font.size = 20;
                const ctx4 = document.getElementById('radar');

                new Chart(ctx4, {
                type: 'radar',
                data: {
                    labels: ['Basketball', 'Table Tennis', 'Badminton', 'Volleyball', 'Football', 'Petanque', 'Swimming', 'Esports', 'Chess', 'Futsal'],
                    // labels.font.size = 20,
                    datasets: [{
                    label: 'Male',
                    fill: true,
                    data: [15, 5, 11, 8, 20, 6, 5, 15, 6, 8],
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgb(54, 162, 235)',
                    pointBackgroundColor: 'rgb(54, 162, 235)',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: 'rgb(54, 162, 235)'
                    }, {
                        label: 'Female',
                        data: [9, 15, 8, 22, 7, 13, 7, 6, 8, 5],
                        fill: true,
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        borderColor: 'rgb(255, 99, 132)',
                        pointBackgroundColor: 'rgb(255, 99, 132)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgb(255, 99, 132)'
                    }
                ]
                },
                options: {
                    responsive: false,
                    scales: {
                            r: {
                                pointLabels: {
                                    font: {
                                        size: 18 // Change this value to your desired font size
                                    }
                                }
                            }
                        }
                    }
                
                
                });



                

            </script>
    </body>
</html>