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
	<?php
		require_once '../includes/database.php';
		session_start();
		if(!isset($_SESSION['login_info']) || empty($_SESSION['login_info']) || $_SESSION['login_info']['role'] !== 'admin'){
			header('location:../client_pages/index.php');
			exit();
		}else{
			include '../includes/navbar.php';
			include '../includes/sidebar.php';
		}
	?>



<div class="main-wrapper">
		<?php 
				if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])){
					$chambre = $_POST['chambre'];
					$prix_nuit = $_POST['prix-nuit'];
					$capacite = $_POST['capacite'];
					$type = $_POST['type'];
					$description = $_POST['description'];
					$photo_name = $_FILES['photo']['name'];
					$photo_tempname = $_FILES['photo']['tmp_name'];
					$photo_folder = '../assets/img/rooms/'.$photo_name;

					$valid = true;
					$error = [];

					if(empty($chambre)){
						$valid = false;
						$error['chambre'] = 'please enter the name of room.';
					}
					if(empty($prix_nuit)){
						$valid = false;
						$error['prix_nuit'] = 'please enter the Room price.';
					}
					if(empty($capacite)){
						$valid = false;
						$error['capacite'] = 'please enter the Room Capacite.';
					}

					if(empty($type)){
						$valid = false;
						$error['type'] = 'please Choose the Room type.';
					}
					if(empty($description)){
						$valid = false;
						$error['description'] = 'please enter the description.';
					}
					if(empty($photo_name) || empty($photo_tempname) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK || !move_uploaded_file($photo_tempname, $photo_folder)){
						$valid = false;
						$error['photo'] = 'please Choose the Room photo File.';
					}
					
					if($valid){
						try{
							$query = 'INSERT INTO chambre (nom_chambre, prix_nuit, capacite, type, description, image) VALUES (:chambre, :prix_nuit, :capacite, :type, :description, :photo_name)';
							$stmt = $conn->prepare($query);
							$stmt->execute(['chambre'=>$chambre, 'prix_nuit'=>$prix_nuit, 'capacite'=>$capacite, 'type'=>$type, 'description'=>$description, 'photo_name'=>$photo_name]);
						}catch(PDOException $e){
							echo $e->getMessage();
						}
					}
				}
		
		?>

		<div class="page-wrapper">
			<div class="content py-5 container-fluid">
				<div class="page-header">
					<div class="row align-items-center">
						<div class="col">
							<h3 class="page-title mt-5">Add Room</h3> 
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-12">
						<form action="" method="post" enctype="multipart/form-data">
							<div class="row formtype">
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Nom de chambre:</label>
										<br>
										<span class="text-danger"><?= $error['chambre'] ?? '' ?></span>
										<input class="form-control" placeholder="Nom de chambre" name="chambre" type="text" value="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Prix par Nuit:</label>
										<br>
										<span class="text-danger"><?= $error['prix_nuit'] ?? '' ?></span>
										<input class="form-control" placeholder="Prix par Nuit" name="prix-nuit" type="number" value="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Chambre Capacité:</label>
										<br>
										<span class="text-danger"><?= $error['capacite'] ?? '' ?></span>
										<input class="form-control" type="number" name="capacite" placeholder="Capacité"  value="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">type de Chmabre:</label>
										<br>
										<span class="text-danger"><?= $error['type'] ?? '' ?></span>
										<select class="form-control" name="type" id="">
											<option value="simple">Chambre simple</option>
											<option value="double">Chambre double</option>
											<option value="triple">Chambre triple</option>
											<option value="quadruple">Chambre quadruple</option>
											<option value="junior">Suite junior</option>
											<option value="suite">Suite</option>
											<option value="executive">Suite Executive</option>
											<option value="présidentielle">Suite présidentielle</option>
											<option value="familiale">Chambre familiale</option>
											<option value="standard">Chambre standard</option>
											<option value="PMR">Chambre PMR</option>
											<option value="vue_mer">Chambre avec vue sur la mer</option>
											<option value="vue_montagne">Chambre avec vue sur la montagne</option>
											<option value="vue_jardin">Chambre avec vue sur jardin</option>
											<option value="Luxury">Chambre Luxury</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Chmabre Description:</label>
										<br>
										<span class="text-danger"><?= $error['description'] ?? '' ?></span>
										<textarea class="form-control" name="description" placeholder="Chmabre Description"  value=""></textarea>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Chambre Photo:</label>	
										<br>
										<span class="text-danger"><?= $error['photo'] ?? '' ?></span>
										<input class="form-control" type="file" name="photo" value="">
									</div>
								</div>
							</div>
							<button type="submit" name="submit" class="btn btn-primary buttonedit1">Create Room</button>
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
	<script src="../assets/plugins/raphéael/raphael.min.js"></script>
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