<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$database = 'clone_tracker';


$conn = new mysqli($servername, $username, $password, $database);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$serialNumber = isset($_POST['serialNumber']) ? $_POST['serialNumber'] : '';
$resultMessage = '';

if (!empty($serialNumber)) {
    
    $sql = "SELECT Sold_States FROM products WHERE SerialNO = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $serialNumber);
    $stmt->execute();
    $stmt->bind_result($soldStatus);

    if ($stmt->fetch()) {
        if ($soldStatus == 'YES') {
            $resultMessage = 'Congrats! Your Device is Original Device.';
        } else {
            $resultMessage = 'Bad News! Your Device is Fake Device.';
        }
    } else {
        $resultMessage = 'Serial Number not found';
    }
    
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="with=device-width, initial-scale=1.0">
    <TITLE>Login</TITLE>
    <link href="assets/css/phppot-style.css" type="text/css" rel="stylesheet" />
    <link href="selg.css" type="text/css" rel="stylesheet" />
    <link href="assets/css/user-registration.css" type="text/css" rel="stylesheet" />
    <script src="vendor/jquery/jquery-3.3.1.js" type="text/javascript"></script>
    <script src="https://kit.fontawesome.com/80cfc00d12.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" 
    integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<style>
    
    .container{
        min-height: 100vh;
        width: 100%;
        background-image: linear-gradient(rgba(4,9,30,0.7),rgba(4,9,30,0.7)),
        url(images/Home1.jpg);
        background-position: center;
        background-size: cover;
        position: relative;
    }
    .nav-link {
    	color: #fff;
    	font-size: 35px;
    	list-style: none;
    	display: inline-block;
    	padding: 50px 60px;
    	position: relative;
    	cursor: pointer;
	}
	.nav-link i{
    	color: #fff;
	}
    .box{
        width: 90%;
        max-width: 60%;
        text-align: center;
        position: absolute;
        background-image: linear-gradient(to right, #ff0030 , #790975);
        border-radius: 20px;
        margin-bottom: 5%;
        padding: 20px 12px;
        top: 25%;
        left: 20%;
        box-sizing: border-box;
        color:darkblack;
        font-size:18px;
    }
    .box:hover{
        box-shadow: 0 0 20px 0px rgba(59, 19, 236, 0.8);
    }
    .hero-btn{
        display: flex;
        width: 180px;
        height: 50px;
        text-decoration: none;
        color: #fff;
        font-size: 18px;
        font-weight: 500;
        left: 38%;
        border: 1px solid #6A5EB7;
        border-radius: 10px 10px ;
        padding: 12px 34px;
        margin-top: 5%;
        margin-bottom: 5%;
        font-size: 18px;
        background: #148296;
        position: relative;
        cursor: pointer;
    }
    .hero-btn:hover{
        border: 1px solid #c4b920;
        background: #c4b920;
        color: #fff;
        transition: 0.5s;
    }
    @media(max-width: 700px){
		.nav-link{
        	padding: 30px 30px;
    	}
        .box h1{
            font-size: 25px;
        }
        .box{
            width:90%;
            max-width: 80%;
            min-height:50%;
            text-align: center;
            position: absolute;
            border-radius: 20px;
            margin-bottom: 5%;
            top: 15%;
            left: 10%;
            font-size:18px;
        }
        .hero-btn{
            width: 180px;
            height: 50px;
            left:15%;
        }
		
	}

    
</style>
</head>
<body>
<div class="container" >
            <nav class="nav-link">
                <a href="account.php"><i class="fa-solid fa-arrow-left"></i></a>
            </nav>
    <div class="box" >
        <h1 style="font-size:45px; color:gold; margin: bottom 50px;">Chek device Originality Status</h1>
        <form method="POST">
            <label for="serialNumber">Enter Serial Number:</label>
            <input type="text" id="serialNumber" name="serialNumber" value="<?php echo htmlspecialchars($serialNumber); ?>">
            <input type="submit" value="Check Status" class="hero-btn">
        </form>

        <?php
        if (!empty($resultMessage)) {
            echo "<h2>Status:</h2>";
            echo "<p>" . htmlspecialchars($resultMessage) . "</p>";
        }
        ?>
    </div>
</div>
</body>
</html>
