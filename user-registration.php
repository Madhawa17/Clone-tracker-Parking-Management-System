 <?php
use Phppot\Member;
if (! empty($_POST["signup-btn"])) {
    require_once './Model/Member.php';
    $member = new Member();
    $registrationResponse = $member->registerMember();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="with=device-width, initial-scale=1.0">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<link href="assets/css/phppot-style.css" type="text/css" rel="stylesheet" />
<link href="assets/css/user-registration.css" type="text/css" rel="stylesheet" />
<script src="vendor/jquery/jquery-3.3.1.js" type="text/javascript"></script>
<script src="https://kit.fontawesome.com/80cfc00d12.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link rel="stylesheet" href="assets/css/login.css">

<title>User Registration</title>
</head>
<body>
	
<div class="wrapper">
	<nav class="nav">
            <a href="Home.html"><img src="logo/L1.png"></a>
        
        <div class="nav-menu" id="navMenu">
            <ul>
                <li><a href="#" class="link active">Home</a></li>
                <li><a href="#" class="link">Blog</a></li>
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
		<div class="register-container">
			<form name="sign-up" action="" method="post"
				onsubmit="return signupValidation()">
				<div class="top" style="padding-bottom:0;"><header>Registration</header></div>
			<!-- PHP -->
			<?php
    if (! empty($registrationResponse["status"])) {
        ?>
                    <?php
        if ($registrationResponse["status"] == "error") {
            ?>
				    <div class="server-response error-msg"><?php echo $registrationResponse["message"]; ?></div>
                    <?php
        } else if ($registrationResponse["status"] == "success") {
            ?>
                    <div class="server-response success-msg"><?php echo $registrationResponse["message"]; ?></div>
                    <?php
        }
        ?>
				<?php
    }
    ?>	<div class="error-msg" id="error-msg"></div>

				<div class="input-box">
					<span class="required error" id="username-info"></span>
					<input class="input-field" type="text" name="username"
					id="username" placeholder="Username">
					<i class="bx bx-user"></i>
				</div>

				<div class="input-box">
					<span class="required error" id="email-info"></span>
					<input class="input-field" type="email" name="email" 
					id="email" placeholder="Email">
					<i class="bx bx-envelope"></i>
				</div>

				<div class="input-box">
					<span class="required error" id="signup-password-info"></span>
					<input class="input-field" type="password" name="signup-password" 
					id="signup-password" placeholder="Password">
					<i class="bx bx-lock-alt"></i>
				</div>

				<div class="input-box">
					<span class="required error" id="confirm-password-info"></span>
					<input class="input-field" type="password" name="confirm-password" 
					id="confirm-password" placeholder="Confirm Password">
					<i class="bx bx-lock-alt"></i>
				</div>

				<div class="input-box">
					<input class="submit" type="submit" name="signup-btn"
					id="signup-btn" value="Sign up">
				</div>

				<div class="two-col">
                	<div class="one">
                    	<input type="checkbox" id="register-check">
                    	<label for="register-check"> Remember Me</label>
                	</div>
                	<div class="two">
                    	<label><a href="#">Terms & conditions</a></label>
                	</div>
            	</div>
			</form>
		</div>
	</div>
</div>
<script>
function signupValidation() {
	var valid = true;
	$("#username").removeClass("error-field");
	$("#email").removeClass("error-field");
	$("#password").removeClass("error-field");
	$("#confirm-password").removeClass("error-field");
	var UserName = $("#username").val();
	var email = $("#email").val();
	var Password = $('#signup-password').val();
    var ConfirmPassword = $('#confirm-password').val();
	var emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;
	$("#username-info").html("").hide();
	$("#email-info").html("").hide();
	if (UserName.trim() == "") {
		$("#username-info").html("required.").css("color", "#ee0000").show();
		$("#username").addClass("error-field");
		valid = false;
	}
	if (email == "") {
		$("#email-info").html("required").css("color", "#ee0000").show();
		$("#email").addClass("error-field");
		valid = false;
	} else if (email.trim() == "") {
		$("#email-info").html("Invalid email address.").css("color", "#ee0000").show();
		$("#email").addClass("error-field");
		valid = false;
	} else if (!emailRegex.test(email)) {
		$("#email-info").html("Invalid email address.").css("color", "#ee0000")
				.show();
		$("#email").addClass("error-field");
		valid = false;
	}
	if (Password.trim() == "") {
		$("#signup-password-info").html("required.").css("color", "#ee0000").show();
		$("#signup-password").addClass("error-field");
		valid = false;
	}
	if (ConfirmPassword.trim() == "") {
		$("#confirm-password-info").html("required.").css("color", "#ee0000").show();
		$("#confirm-password").addClass("error-field");
		valid = false;
	}
	if(Password != ConfirmPassword){
        $("#error-msg").html("Both passwords must be same.").show();
        valid=false;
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
