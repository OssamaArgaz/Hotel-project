<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Hotel Dashboard Template</title>
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="assets/css/feathericon.min.css">
	<link rel="stylesheet" href="assets/plugins/morris/morris.css">
	<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

	<?php 
		require 'includes/database.php';
		session_start();
	?>

	<?php 
		if(empty($_SESSION['login_info'])){
			if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])){
				$fname = htmlspecialchars($_POST['f-name']);
				$lname = htmlspecialchars($_POST['l-name']);
				$cin = htmlspecialchars($_POST['cin']);
				$passeport = htmlspecialchars($_POST['passeport']);
				$phone = htmlspecialchars($_POST['phone']);
				$email = htmlspecialchars($_POST['email']);
				$password = htmlspecialchars($_POST['password']);
				$passwordHash = password_hash($password, PASSWORD_DEFAULT);
				$confirmPassword = htmlspecialchars($_POST['confirm-password']);
				$role = "client";


				$valid = true;
				if(empty($fname)){
					$valid = false;
					$errore['fname'] = 'please enter your first name';
				}

				if(empty($lname)){
					$valid = false;
					$errore['lname'] = 'please enter your last name';
				}

				if(empty($cin)){
					$valid = false;
					$errore['cin'] = 'please enter your cin';
				}

				if(empty($passeport)){
					$valid = false;
					$errore['passeport'] = 'please enter your passeport';
				}

				if(empty($phone)){
					$valid = false;
					$errore['phone'] = 'please enter your phone';
				}

				if(empty($email)){
					$valid = false;
					$errore['email'] = 'please enter your email';
				}elseif(!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/",$email)){
					$valid = false;
					$errore["email"] = "please enter a valid email.";
				}
				
				if(empty($password)){
					$valid = false;
					$errore['password'] = 'please enter your password';
				}

				if(empty($confirmPassword)){
					$valid = false;
					$errore['confirmPassword'] = 'please confirm your password';
				}elseif(!password_verify($confirmPassword, $passwordHash)){
					$valid = false;
					$errore['confirmPassword'] = 'the confirm password dont match with the password';
				}

				if($valid){
					try{
						$_SESSION['login_info'] = ["fname" => $fname, "lname" => $lname, "cin" => $cin, "passeport" => $passeport, "phone" => $phone, "email" => $email, "password" => $passwordHash, "role" => $role];

						$query = 'INSERT INTO client (nom, prenom, email, password, cin, passeport, phone, role) VALUES (:nom, :prenom, :email, :password, :cin, :passeport, :phone, :role)';
						$stmt = $conn->prepare($query);
						$stmt->execute(["prenom" => $fname, "nom" => $lname, "email" => $email, "password" => $passwordHash, "cin" => $cin, "passeport" => $passeport, "phone" => $phone, "role" => $role]);

						header('location:client_pages/index.php');
						exit();
					}catch(PDOException $e){
						echo $e->getMessage();
					}
				}
			}
		}else{
			if($_SESSION['login_info']['role'] == 'client'){
				header('location:client_pages/index.php');
				exit();
			}else{
				header('location:admin_pages/index.php');
				exit();
			}
		}
	?>


	<div class="main-wrapper login-body">
		<div class="login-wrapper">
			<div class="container">
				<div class="loginbox">
					<div class="login-left"> 
						<img class="w-75 h-50 img-fluid rounded-circle" src="assets/img/2422544_337497-PAAWGA-808.jpg" alt="Logo"> 
					</div>
					<div class="login-right">
						<div class="login-right-wrap">
							<h1 class="mb-3">Register</h1>
							<form class="row" method="post" action="">
								<div class="form-group col-6">
									<span class="text-danger"><?= $errore['fname'] ?? '' ?></span>
									<input class="form-control" type="text" name="f-name" placeholder="First Name" required> 
								</div>
								<div class="form-group col-6">
									<span class="text-danger"><?= $errore['lname'] ?? '' ?></span>
									<input class="form-control" type="text" name="l-name" placeholder="Last Name" required> 
								</div>
								<div class="form-group col-6">
									<span class="text-danger"><?= $errore['cin'] ?? '' ?></span>
									<input class="form-control" type="text" name="cin" placeholder="N° CIN" required> 
								</div>
								<div class="form-group col-6">
									<span class="text-danger"><?= $errore['passeport'] ?? '' ?></span>
									<input class="form-control" type="text" name="passeport" placeholder="N° Passeport" required> 
								</div>
								<div class="form-group col-6">
									<span class="text-danger"><?= $errore['phone'] ?? '' ?></span>
									<input class="form-control" type="tel" name="phone" placeholder="phone" required> 
								</div>
								<div class="form-group col-6">
									<span class="text-danger"><?= $errore['email'] ?? '' ?></span>
									<input class="form-control" type="email" name="email" placeholder="Email" required> 
								</div>
								<div class="form-group col-6">
									<span class="text-danger"><?= $errore['password'] ?? '' ?></span>
									<input class="form-control" type="password" name="password" placeholder="Password" required> 
								</div>
								<div class="form-group col-6">
									<span class="text-danger"><?= $errore['confirmPassword'] ?? '' ?></span>
									<input class="form-control" type="password" name="confirm-password" placeholder="Confirm Password" required> 
								</div>
								<div class="form-group col-12 mb-0">
									<button class="btn btn-primary btn-block" type="submit" name="submit">Register</button>
								</div>
							</form>
							<div class="login-or"> <span class="or-line"></span> <span class="span-or">or</span> </div>
							<div class="social-login"> <span>Register with</span> <a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a><a href="#" class="google"><i class="fab fa-google"></i></a> </div>
							<div class="text-center dont-have">Already have an account? <a href="login.php">Login</a> </div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script src="assets/js/jquery-3.5.1.min.js"></script>
	<script src="assets/js/popper.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>
	<script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
	<script src="assets/js/script.js"></script>
</body>

</html>