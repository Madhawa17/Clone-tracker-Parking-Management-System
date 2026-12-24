<?php
session_start();
if (isset($_SESSION["username"])) {
    $username = $_SESSION["username"];
    session_write_close();
} else {
    session_unset();
    session_write_close();
    $url = "./index.php";
    header("Location: $url");
}

?>
<HTML>
<HEAD>
<TITLE>Welcome</TITLE>
<meta name="viewport" content="with=device-width, initial-scale=1.0">
<link href="assets/css/phppot-style.css" type="text/css" rel="stylesheet" />
<link href="selecting.css" type="text/css" rel="stylesheet" />
<link href="assets/css/user-registration.css" type="text/css" rel="stylesheet" />
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&display=swap" rel="stylesheet">
<script src="https://kit.fontawesome.com/80cfc00d12.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link href="" rel="stylesheet" >
<link href="account.css" rel="stylesheet" >
</HEAD>
<BODY>
    
    <section class="header1">
        <div class="header1-text">
            <h1>Welcome <br>To The Clone Tracker <br> Dear <?php echo $username;?>!</h1>
            <p>The World Best and Secure Checking Devices Originality.<br> Hurry Up! Try Now <br>Seller Account</p>
            <a href="selling_info.html" class="check-device-btn" ">Update Details</a>
        </div>
    </section>

    <div class="wrapper">
        <nav class="nav">
            <div class="nav-logo">
            <a href="Home.html"><img src="logo/L1.png"></a>
            </div>
            <div class="nav-menu" id="navMenu">
                <ul>
                    <li><a href="#home" class="link active">Home</a></li>
                        <li><a href="#contact" class="link">Blog</a></li>
                        <li><a href="#download" class="link">Download</a></li>
                        <li><a href="#" class="link">Services</a></li>
                        <li><a href="#about" class="link">About</a></li>
                </ul>
            </div>
            <div class="nav-button">
                <button class="btn" id="registerBtn" onclick="register()"><a href="logout.php" >Log out</a></button>
            </div>
            <div class="nav-menu-btn">
                <i class="bx bx-menu" onclick="myMenuFunction()"></i>
            </div>
        </nav>
        <h4 class="card-text">Update Selling Details</h4>
        <p class="card-text2">Update selling details and other status.<br>Make a better world!<br><br>
         </p>
<div class="cards">
<div class="ui-card">
	<img src="images/img5.jpg">
	<div class="description">
		<h3>Mobile Phone</h3>
        <br>
		<a href="search.php">Check Now</a>
	</div>
</div>
<div class="ui-card">
	<img src="images/img4.jpg">
	<div class="description">
		<h3>Laptop</h3>
        <br><br>
		<a href="search.php">Check Now</a>
	</div>
</div>
<div class="ui-card">
	<img src="images/img6.jpeg">
	<div class="description">
		<h3>Tablet</h3>
        <br><br>
		<a href="search.php">Check Now</a>
	</div>
</div>
<div class="ui-card">
	<img src="images/img1.jpg">
	<div class="description">
		<h3>Apple Device</h3>
        <br>
		<a href="search.php">Check Now</a>
	</div>
</div>
</div>
</div>

    <script>
        function myMenuFunction() {
            var i = document.getElementById("navMenu");

            if (i.className === "nav-menu") {
                i.className += " responsive";
            } else {
                i.className = "nav-menu";
            }
        }
    </script>

</BODY>
</HTML>