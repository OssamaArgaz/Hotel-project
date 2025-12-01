<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Hotel Dashboard Template</title>
	<link rel="shortcut icon" type="image/x-icon" href="../assets/img/favicon.png">
	<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="../assets/plugins/fontawesome/css/all.min.css">
	<link rel="stylesheet" href="../assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="../assets/plugins/datatables/datatables.min.css">
	<link rel="stylesheet" href="../assets/css/feathericon.min.css">
	<link rel="stylesheet" href="../assets/plugins/morris/morris.css">
	<link rel="stylesheet" href="../assets/css/style.css"> 
</head>

<body>

    <?php 
      	ob_start();
        require_once('../includes/database.php');
		session_start();
		if(!isset($_SESSION['login_info']) || empty($_SESSION['login_info']) || $_SESSION['login_info']['role'] !== 'admin'){
			header('location:../client_pages/index.php');
		}else{
			include('../includes/navbar.php');
			include('../includes/sidebar.php');
		}
    ?>

	<div class="page-wrapper">
		<div class="content container-fluid">
			<div class="page-header">
				<div class="row align-items-center">
					<div class="col">
						<div class="mt-5">
							<h4 class="card-title float-left mt-2">MODIFIER</h4>
                        </div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-12">
					<div class="card card-table">
						<div class="card-body booking_card">
							<div class="table-responsive">
								<form action="" method="get">
									<table class="datatable table table-stripped table table-hover table-center mb-0">
										<thead>
											<tr>
												<th>User ID</th>
												<th>Name</th>
												<th>User Type</th>
												<th>Email</th>
												<th>Ph.Number</th>
											</tr>
										</thead>

											<tbody>
												<?php 
													$userId = $_GET['id'];
													try{
														$query = 'SELECT * FROM client WHERE id='. $userId .'';
														$stmt = $conn->prepare($query);
														$stmt->execute();
														$data = $stmt->fetchAll(PDO::FETCH_OBJ);
														
													foreach($data as $client){
												?>
												<?php
													echo '<tr>';
														echo '<td id="clientId">';
															echo $client->id;
														echo '</td>';
														echo '<td>';
															echo '<h2 class="table-avatar">';
                                	        		            echo '<a href="#">';
																	echo $client->nom . ' ' . $client->prenom ;
																	echo '<span>';
																		echo $client->id;
																	echo '</span>';
																echo '</a>';
                                	        		        echo '</h2>';
                                	        		    echo '</td>';
														echo '<td>';
															echo $client->role;
														echo '</td>';
														echo '<td>';
															echo '<a href="#">';
																echo $client->email;
															echo '</a>';
														echo '</td>';
														echo '<td>';
															echo $client->phone;
														echo '</td>';	
													echo '</tr>';
													}
													}catch(PDOException $e){
														echo $e->getMessage();
													}
												?>
											</tbody>
									</table>
								</form>


								<form action="" method="post">
									<hr class="mt-4 mb-4">

									<div class="row w-100 formtype">
										<?php 
											if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])){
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

												if(!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)){
													$valid = false;
													$error["email"] = 'please enter a valid email';
												}
											

												if($valid){
													try{
														$query = "UPDATE client SET nom ='$fName', 
																				prenom ='$lName',
																				email ='$email',
																				password ='$password',
																				cin ='$cin',
																				passeport ='$passeport',
																				phone ='$phone',
																				role ='$role'
																				WHERE id='$userId'
														";
														$stmt = $conn->prepare($query);
														$stmt->execute();
														header('location:index.php');
													}catch(PDOException $e){
														echo $e->getMessage();
													}
												}			
											}
											ob_end_flush();
										?>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">First Name</label>
												<br>
												<input class="form-control" placeholder="First Name" name="first-name" type="text" value="<?= $client->nom ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Last Name</label>
												<br>
												<input class="form-control" placeholder="Last Name" name="last-name" type="text" value="<?= $client->prenom ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Email</label>
												<br>
												<span class="text-danger"><?= $error['email'] ?? '' ?></span>
												<input class="form-control" type="email" name="email" placeholder="Email"  value="<?= $client->email ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Password</label>
												<br>
												<input class="form-control" type="password" name="password" placeholder="Password"  value="<?= $client->password ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Carte d'identité National</label>
												<br>
												<input class="form-control" type="text" name="cin" placeholder="Carte d'identité National"  value="<?= $client->cin ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Passeport</label>	
												<br>
												<input class="form-control" type="text" name="passeport" placeholder="Passeport"  value="<?= $client->passeport ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Phone</label>
												<br>
												<input class="form-control" type="text" name="phone" placeholder="Phone"  value="<?= $client->phone ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Role</label>
												<br>
												<select class="form-control" name="role" id="">
													<option <?= ($client->role === 'client') ? 'selected' : ''  ?> value="client">Client</option>
													<option <?= ($client->role === 'admin') ? 'selected' : ''  ?> value="admin">Admin</option>
												</select>
											</div>
										</div>		
									</div>
									<button type="submit" name="submit" class="btn btn-primary buttonedit1">Modifier User</button>
								</form>
							</div>
						</div>
					</div>
			</div>
		</div>
	</div>
		






	<script data-cfasync="false" src="../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
	<script src="../assets/js/jquery-3.5.1.min.js"></script>
	<script src="../assets/js/popper.min.js"></script>
	<script src="../assets/js/bootstrap.min.js"></script>
	<!-- <script src="../assets/plugins/datatables/jquery.dataTables.min.js"></script> -->
	<!-- <script src="../assets/plugins/datatables/datatables.min.js"></script> -->
	<script src="../assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
	<script src="../assets/plugins/raphael/raphael.min.js"></script>
	<script src="../assets/js/script.js"></script>
</body>

</html>