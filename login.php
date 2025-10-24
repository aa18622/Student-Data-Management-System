<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Login Form</title>
	<link rel="stylesheet" href="formstyle.css">
</head>
<body>
	<div class="box">
		<form action="login_check.php" method="POST" autocomplete="off">
			<h2>Sign in</h2>
            <p style="color: red";>
					<?php 

					error_reporting(0);
					session_start();
					session_destroy();
			
				echo $_SESSION['loginMessage'];
			

					?>
             </p>
			<div class="inputBox">
				<input type="text" name="username" required="required">
				<span>Username</span>
				<i></i>
			</div>
			<div class="inputBox">
				<input type="password" name="password" required="required">
				<span>Password</span>
				<i></i>
			</div>
			<div class="buttonContainer">
            <input type="submit" value="Login">
            <a href="Homepage.php"><input type="button" value="Cancel"></a>
            </div>
		</form>
	</div>
</body>
</html>