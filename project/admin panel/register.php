<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Nuvia Premium Hard Wax - Registration Page</title>
	<link rel="stylesheet" type="text/css" href="../css/admin_style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>

	<div class="form-container">
		<form action="" method="post" enctype="multipart/form-data" class="register">
			<h2>Register Now</h2>
			<div class="flex">
				<div class="col">
					<div class="input-field">
						<p> Your Name <span>*</span></p>
						<input type="text" name="name" placeholder="Enter your name" maxlength="50" required class="box">
					</div>
					<div class="input-field">
						<p>Your Email <span>*</span></p>
						<input type="text" name="email" placeholder="Enter your email" maxlength="50" required class="box">
					</div>
				</div>

				<div class="col">
					<div class="input-field">
						<p> Your Password <span>*</span></p>
						<input type="Password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
					</div>
					<div class="input-field">
						<p>Confirm Password <span>*</span></p>
						<input type="Password" name="cpass" placeholder="Confirm your password" maxlength="50" required class="box">
					</div>
				</div>
			</div>
			<div class="input-field">
				<p> Your picture <span>*</span></p>
				<input type="file" name="image" accept="image/*" required class="box">
			</div>
			<p class="link">Already have an account? <a href="login.php>"> login now</a></p>

			<input type="submit" name="submit" value="register now" class="btn">
		</form>
	</div>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

</body>
</html>