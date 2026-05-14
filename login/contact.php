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
        <link href = "contact.css" rel = "stylesheet" type = "text/css"/>
    </head>
    <body>
        <main class = "mt-5 p-3">
            <div class = "container-fluid mt-5">
                <h1 class = "text-center mt-5">Contact Us</h1>

                <div class = "row">
                    <div class = "col-md-6">
                        <div class = "card" style = "background-color: light;">
                            <div class = "card-header">
                                <h2 class = "text-center">Contact Information</h2>
                            </div>
                            <div class = "card-body">
                                <table class = "table table-borderless">
                                    <tr>
                                        <td><i class = "fas fa-phone"></td>
                                        <td>Phone:</td>
                                        <td>+959401519820</td>
                                    </tr>  
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td>+959652357928</td>
                                    </tr> 
                                    <tr>
                                        <td><i class = "fas fa-envelope"></td>
                                        <td>Email:</td>
                                        <td><a href = "mailto:mandalayuniversity@gmail.com">mandalayuniversity@gmail.com</a></td>
                                    </tr>  
                                    <tr>
                                        <td><i class = "fas fa-globe"></i></td>
                                        <td>Website:</td>
                                        <td> <a href = "http://www.mu.edu.mm/">www.mu.edu.mm</a></td>
                                    </tr> 
                                    <tr>
                                        <td><i class = "fas fa-map-marker-alt"></i></td>
                                        <td>Address:</td>
                                        <td> 73 Street, 41st St, Mandalay</td>
                                    </tr>  
                                </table>


                               
                            </div>
                        </div>
                    </div>
                    <div class = "col-md-6">
                        <div class = "card">
                            <div class = "card-header">
                                <h2 class = "text-center">Contact Now</h2>
                            </div>
                            
                            <div class = "card-body">
                                <form action="contact.php" method="post" onsubmit="return validateForm()">
                                    <div class="form-group">
                                        <label for="name">Name:</label>
                                        <input type="text" class="form-control" id="cname" name="name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email:</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="subject">Subject:</label>
                                        <input type="text" class="form-control" id="subject" name="subject" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="message">Message:</label>
                                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                                </form>

                                <?php
                                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                                    $name = htmlspecialchars($_POST['name']);
                                    $email = htmlspecialchars($_POST['email']);
                                    $subject = htmlspecialchars($_POST['subject']);
                                    $message = htmlspecialchars($_POST['message']);

                                    $insertQuery = "INSERT INTO messages(name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
                                    if($conn->query($insertQuery)==TRUE){
                                        //header("location: contact.php");
                                        echo "<div class='alert alert-success mt-4'>Thank you, $name! Your message has been received.</div>";
                                    }
                                    else{
                                        echo "Error:".$conn->error;
                                    }
                                   
                                }
                                ?>

                                <script>
                                    function validateForm() {
                                        let name = document.getElementById('cname').value;
                                        let email = document.getElementById('email').value;
                                        let subject = document.getElementById('subject').value;
                                        let message = document.getElementById('message').value;

                                        if (name == "" || email == "" || subject == "" || message == "") {
                                            alert("All fields must be filled out");
                                            return false;
                                        }

                                        let emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
                                        if (!emailPattern.test(email)) {
                                            alert("Please enter a valid email address");
                                            return false;
                                        }

                                        return true;
                                    }

                                </script>
                            </div>
                        

                            </div>
                        </div>
                    </div>
            </div>
        </main>

        
            
    </body>
</html>