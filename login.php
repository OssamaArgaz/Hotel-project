<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Hotel Dashboard Template</title>
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" type="text/css" href="assets/plugins/fontawesome/css/all.min.css">
	<link rel="stylesheet" href="assets/css/feathericon.min.css">
	<link rel="stylesheet" href="assets/plugins/morris/morris.css">
	<link rel="stylesheet" href="assets/css/style.css"> 
</head>

<body>

	<?php
		include 'includes/database.php';
		session_start();
	?>

	<?php 

		if(empty($_SESSION['login_info'])){
			if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])){
				$email = htmlspecialchars($_POST['email']);
				$password = htmlspecialchars($_POST['password']);

				$valid = true;
				if(empty($email)){
					$valid = false;
					$errore['email'] = 'please enter your email';
				}elseif(!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)){
					$valid = false;
					$errore['email'] = 'please enter a valid email';
				}
				
				if(empty($password)){
					$valid = false;
					$errore['password'] = 'please enter your password';
				}

				if($valid){
					try{
						$query = 'SELECT * FROM client WHERE email=:email';
						$stmt = $conn->prepare($query);
						$stmt->execute(['email'=>$email]);
						$data = $stmt->fetch(PDO::FETCH_OBJ);

						if($data && password_verify($password, $data->password)){
							$_SESSION['login_info'] = ["fname"=>$data->prenom, "lname"=>$data->nom, "email"=>$data->email, "cin"=>$data->cin, "passeport"=>$data->passeport, "phone"=>$data->phone, "role"=>$data->role];

							if($_SESSION['login_info']['role'] === 'client'){
								header('location:client_pages/index.php');
								exit();
							}elseif($_SESSION['login_info']['role'] === 'admin'){
								header('location:admin_pages/index.php');
								exit();
							}

						}elseif($password === $data->password){
							$passwordHash = password_hash($password, PASSWORD_DEFAULT);
							$userId = $data->id;
							$query = 'UPDATE client SET password=? WHERE id=?';
							$stmt = $conn->prepare($query);
							$stmt->execute([$passwordHash,$userId]);

							$_SESSION['login_info'] = ["fname"=>$data->prenom, "lname"=>$data->nom, "email"=>$data->email, "cin"=>$data->cin, "passeport"=>$data->passeport, "phone"=>$data->phone, "role"=>$data->role];

							if($_SESSION['login_info']['role'] === 'client'){
								header('location:client_pages/index.php');
								exit();
							}elseif($_SESSION['login_info']['role'] === 'admin'){
								header('location:admin_pages/index.php');
								exit();
							}
						}else{
							$valid = false;
							$errore['data'] = 'email ou mot de passe incorrect';
						}
					}catch(PDOException $e){
						echo $e->getMessage();
					}
				}
			}
		}else{
			if($_SESSION['login_info']['role'] == 'client'){
				header('location:client_pages/index.php');
				exit();
			}elseif($_SESSION['login_info']['role'] == 'admin'){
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
							<h1>Login</h1>
							<p class="account-subtitle">Access to our dashboard</p>
							<form method="post" action="">
								<span class="text-danger"><?= $errore['data'] ?? '' ?></span>
								<div class="form-group">
									<span class="text-danger"><?= $errore['email'] ?? '' ?></span>
									<input class="form-control" type="email" name="email" placeholder="Email">
								</div>
								<div class="form-group">
									<span class="text-danger"><?= $errore['password'] ?? '' ?></span>
									<input class="form-control" type="password" name="password" placeholder="Password"> 
								</div>
								<div class="form-group">
									<button class="btn btn-primary btn-block" name="submit" type="submit">Login</button>
								</div>
							</form>
							<div class="text-center forgotpass"><a href="forgot-password.html">Forgot Password?</a> </div>
							<div class="login-or"> <span class="or-line"></span> <span class="span-or">or</span> </div>
							<div class="social-login"> <span>Login with</span> <a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a><a href="#" class="google"><i class="fab fa-google"></i></a> </div>
							<div class="text-center dont-have">Don’t have an account? <a href="register.php">Register</a></div>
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