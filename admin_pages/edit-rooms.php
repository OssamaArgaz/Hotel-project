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
        require_once( '../includes/database.php');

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
							<h4 class="card-title float-left mt-2">MODIFIER CHAMBRE</h4>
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
												<th>Image</th>
												<th>Chambre ID</th>
												<th>Chambre</th>
												<th>Chambre Type</th>
												<th>Prix/Nuit</th>
												<th>Capacité</th>
												<th>Description</th>
											</tr>
										</thead>

											<tbody>
												<?php 
													$roomId = $_GET['id'];
													try{
														$query = 'SELECT * FROM chambre WHERE id='. $roomId .'';
														$stmt = $conn->prepare($query);
														$stmt->execute();
														$data = $stmt->fetchAll(PDO::FETCH_OBJ);
														
													foreach($data as $chambre){
												?>
												<?php
													echo '<tr>';
														echo '<td id="clientId">';
															echo "<img src='../assets/img/rooms/$chambre->image' alt='' width='80px' height='80px'>";
														echo '</td>';
                                                        echo '<td id="clientId">';
															echo $chambre->id;
														echo '</td>';
														echo '<td>';
															echo '<h2 class="table-avatar">';
                                        		            	echo '<a href="profile.html">';
																	echo $chambre->nom_chambre;
																	echo '<span>';
																		echo $chambre->id;
																	echo '</span>';
																echo '</a>';
                                        		            echo '</h2>';
                                        		        echo '</td>';

														echo '<td>';
															echo $chambre->type;
														echo '</td>';
														echo '<td>';
															echo '<a href="">';
																echo $chambre->prix_nuit;
															echo '</a>';
														echo '</td>';
														echo '<td>';
															echo $chambre->capacite;
														echo '</td>';
														echo '<td>';
															echo $chambre->description;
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


								<form action="" method="post" enctype="multipart/form-data">
									<hr class="mt-4 mb-4">

									<div class="row w-100 formtype">
										<?php 
											if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])){
                                                $room = $_POST['room-name'];
                                                $prix_nuit = $_POST['prix-nuit'];
                                                $capacite = $_POST['capacite'];
                                                $type = $_POST['type'];
                                                $description = $_POST['description'];
                                                $photo_name = $_FILES['photo']['name'];
                                                $photo_tempname = $_FILES['photo']['tmp_name'];
                                                $photo_folder = '../assets/img/rooms/'.$photo_name;

												$valid = true;
												$error = [];

                                                if(empty($photo_name)){
                                                    $photo_name = $chambre->image;
                                                }

												if($valid){
													try{
														$query = "UPDATE chambre SET nom_chambre ='$room', 
																				prix_nuit ='$prix_nuit',
																				capacite ='$capacite',
																				type ='$type',
																				description ='$description',
																				image ='$photo_name'
																				WHERE id='$roomId'
														";
														$stmt = $conn->prepare($query);
														$stmt->execute();
														header('location:all-rooms.php');
													}catch(PDOException $e){
														echo $e->getMessage();
													}
												}			
											}
											ob_end_flush();
										?>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Room Name</label>
												<br>
												<input class="form-control" placeholder="Room Name" name="room-name" type="text" value="<?= $chambre->nom_chambre ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Prix Nuit</label>
												<br>
												<input class="form-control" placeholder="Last Name" name="prix-nuit" type="text" value="<?= $chambre->prix_nuit ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Room Capacite</label>
												<br>
												<input class="form-control" type="text" name="capacite" placeholder="capacite"  value="<?= $chambre->capacite ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Room Type</label>
												<br>
												<input class="form-control" type="text" name="type" placeholder="type"  value="<?= $chambre->type ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Room Description</label>
												<br>
												<input class="form-control" type="text" name="description" placeholder="description"  value="<?= $chambre->description ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-label">Room Image</label>	
												<br>
												<input class="form-control" type="file" name="photo">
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