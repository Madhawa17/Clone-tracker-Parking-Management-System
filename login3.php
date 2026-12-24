<?php
use Phppot\Member;

if (! empty($_POST["login-btn"])) {
    require_once __DIR__ . '/Model/Member3.php';
    $member = new Member();
    $loginResult = $member->loginMember();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="with=device-width, initial-scale=1.0">
<link href="assets/css/phppot-style.css" type="text/css" rel="stylesheet" />
<link href="assets/css/user-registration.css" type="text/css" rel="stylesheet" />
<link href="assets/css/login.css" type="text/css" rel="stylesheet" />
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<script src="vendor/jquery/jquery-3.3.1.js" type="text/javascript"></script>
<script src="https://kit.fontawesome.com/80cfc00d12.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" 
integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

<title>Login</title>
</head>
<body>
<div class="wrapper">
	<nav class="nav">
            <a href="Home.html"><img src="logo/L1.png"></a>
        
        <div class="nav-menu" id="navMenu">
            <ul>
                <li><a href="#" class="link active">Home</a></li>
                <li><a href="#" class="link">Blog</a></li>
                <li><a href="#" class="link">Download</a></li>
                <li><a href="#" class="link">Services</a></li>
                <li><a href="#" class="link">About</a></li>
            </ul>
        </div>
        <div class="nav-button">
            <a href="login.php"><button class="btn white-btn" id="loginBtn" >Sign In</button></a>
            <a href="user-registration.php"><button class="btn" id="registerBtn" >Sign Up</button></a>
        </div>
        <div class="nav-menu-btn">
            <i class="bx bx-menu" onclick="myMenuFunction()"></i>
        </div>
    </nav>

	<!----------------------------- Form box ----------------------------------->

	<div class="form-box">		
		<div class="login-container">
			<form name="login" action="" method="post"
					onsubmit="return loginValidation()">
					<div class="top"><header>Sign In</header></div>
				<!-- PHP -->
				<?php if(!empty($loginResult)){?>
				<div class="error-msg"><?php echo $loginResult;?></div>
				<?php }?>

					<div class="input-box"> 
						&#160;&#160;&#160;<span class="required error" id="username-info"></span>
						<input class="input-field" type="text" name="username"
						id="username" placeholder="Username">
						<i class="bx bx-user"></i>
					</div>

					<div class="input-box">
						<span class="required error" id="login-password-info"></span>
						<input class="input-field" type="password" name="login-password" 
						id="login-password" placeholder="Password">
						<i class="bx bx-lock-alt"></i>
					</div>

					<div class="input-box">
						<input class="submit" type="submit" name="login-btn"
						id="login-btn" value="Login Now">
					</div>

					<div class="two-col">
                		<div class="one">
                    		<input type="checkbox" id="login-check">
                    		<label for="login-check"> Remember Me</label>
                		</div>
                		<div class="two">
                    		<label><a href="#">Forgot password?</a></label>
                		</div>
            		</div>
			</form>
		</div>
	</div>
</div>

<script>
function loginValidation() {
	var valid = true;
	$("#username").removeClass("error-field");
	$("#password").removeClass("error-field");

	var UserName = $("#username").val();
	var Password = $('#login-password').val();

	$("#username-info").html("").hide();

	if (UserName.trim() == "") {
		$("#username-info").html("required.").css("color", "#ee0000").show();
		$("#username").addClass("error-field");
		valid = false;
	}
	if (Password.trim() == "") {
		$("#login-password-info").html("required.").css("color", "#ee0000").show();
		$("#login-password").addClass("error-field");
		valid = false;
	}
	if (valid == false) {
		$('.error-field').first().focus();
		valid = false;
	}
	return valid;
}
</script>
</body>
</html>
