<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Hotel Dashboard Template</title>
	<link rel="shortcut icon" type="image/x-icon" href="../assets/img/favicon.png">
	<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="../assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="../assets/plugins/fontawesome/css/all.min.css">
	<link rel="stylesheet" href="../assets/css/feathericon.min.css">
	<link rel="stylesheet" href="../assets/plugins/morris/morris.css">
	<link rel="stylesheet" type="text/css" href="../assets/css/bootstrap-datetimepicker.min.css">
	<link rel="stylesheet" href="../assets/css/style.css"> 
</head>

<body>
	<div class="main-wrapper">
		<?php 
			require '../includes/database.php';
			session_start();
			if(isset($_SESSION['login_info']) && !empty($_SESSION['login_info']) && $_SESSION['login_info']['role'] === 'admin'){
				include '../includes/navbar.php';
				include '../includes/sidebar.php';

				if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])){
					$fName = $_POST['first-name'];
					$lName = $_POST['last-name'];
					$email = $_POST['email'];
					$password = $_POST['password'];
					$cin = $_POST['cin'];
					$passeport = $_POST['passeport'];
					$phone = $_POST['phone'];
					$role = $_POST['role'];

					$valid = true;
					$error = [];

					if(empty($fName)){
						$valid = false;
						$error['fname'] = 'please enter the first name.';
					}
					if(empty($lName)){
						$valid = false;
						$error['lname'] = 'please enter the last name.';
					}
					if(empty($email)){
						$valid = false;
						$error['email'] = 'please enter the email.';
					}elseif(!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)){
						$valid = false;
						$error["email"] = 'please enter a valid email';
					}

					if(empty($password)){
						$valid = false;
						$error['password'] = 'please enter the password.';
					}
					if(empty($cin)){
						$valid = false;
						$error['cin'] = 'please enter the cin.';
					}
					if(empty($passeport)){
						$valid = false;
						$error['passeport'] = 'please enter the passeport.';
					}
					if(empty($phone)){
						$valid = false;
						$error['phone'] = 'please enter the phone.';
					}
					if(empty($role)){
						$valid = false;
						$error['role'] = 'please choose the role.';
					}
					if($valid){
						try{
							$query = 'INSERT INTO client (nom, prenom, email, password, cin, passeport, phone, role) VALUES (:nom, :prenom, :email, :password, :cin, :passeport, :phone, :role)';
							$stmt = $conn->prepare($query);
							$stmt->execute(['nom'=>$fName, 'prenom'=>$lName, 'email'=>$email, 'password'=>$password, 'cin'=>$cin, 'passeport'=>$passeport, 'phone'=>$phone, 'role'=>$role]);
						}catch(PDOException $e){
							echo $e->getMessage();
						}
					}
				}
			}else{
				header('location:../client_pages/index.php');
				exit();
			}
		
		?>

		<div class="page-wrapper">
			<div class="content py-5 container-fluid">
				<div class="page-header">
					<div class="row align-items-center">
						<div class="col">
							<h3 class="page-title mt-5">Add Customer</h3> </div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-12">
						<form action="" method="post">
							<div class="row formtype">
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">First Name</label>
										<br>
										<span class="text-danger"><?= $error['fname'] ?? '' ?></span>
										<input class="form-control" placeholder="First Name" name="first-name" type="text" value="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Last Name</label>
										<br>
										<span class="text-danger"><?= $error['lname'] ?? '' ?></span>
										<input class="form-control" placeholder="Last Name" name="last-name" type="text" value="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Email</label>
										<br>
										<span class="text-danger"><?= $error['email'] ?? '' ?></span>
										<input class="form-control" type="email" name="email" placeholder="Email"  value="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Password</label>
										<br>
										<span class="text-danger"><?= $error['password'] ?? '' ?></span>
										<input class="form-control" type="password" name="password" placeholder="Password"  value="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Carte d'identité National</label>
										<br>
										<span class="text-danger"><?= $error['cin'] ?? '' ?></span>
										<input class="form-control" type="text" name="cin" placeholder="Carte d'identité National"  value="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Passeport</label>	
										<br>
										<span class="text-danger"><?= $error['passeport'] ?? '' ?></span>
										<input class="form-control" type="text" name="passeport" placeholder="Passeport"  value="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Phone</label>
										<br>
										<span class="text-danger"><?= $error['phone'] ?? '' ?></span>
										<input class="form-control" type="text" name="phone" placeholder="Phone"  value="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Role</label>
										<br>
										<span class="text-danger"><?= $error['role'] ?? '' ?></span>
										<select class="form-control" name="role" id="">
											<option value="client">Client</option>
											<option value="admin">Admin</option>
										</select>
									</div>
								</div>		
							</div>
							<button type="submit" name="submit" class="btn btn-primary buttonedit1">Create Customer</button>
						</form>
					</div>
				</div>
				
			</div>
		</div>
	</div>


	<script src="../assets/js/jquery-3.5.1.min.js"></script>
	<script src="../assets/js/popper.min.js"></script>
	<script src="../assets/js/bootstrap.min.js"></script>
	<script src="../assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
	<script src="../assets/plugins/raphael/raphael.min.js"></script>
	<script src="../assets/js/moment.min.js"></script>
	<script src="../assets/js/bootstrap-datetimepicker.min.js"></script>
	<script src="../assets/js/script.js"></script>
	<script>
	$(function() {
		$('#datetimepicker3').datetimepicker({
			format: 'LT'
		});
	});
	</script>
</body>

</html>