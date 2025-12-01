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




    



<div class="page-wrapper">
			<div class="content container-fluid">
				<div class="page-header">
					<div class="row align-items-center">
						<div class="col">
							<div class="mt-5">
								<h4 class="card-title float-left mt-2">USERS</h4>
                                <a href="add-users.php" class="btn btn-primary float-right veiwbutton ">Add Users</a>
                            </div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12">
						<div class="card card-table">
							<div class="card-body booking_card">
								<div class="table-responsive">
									
									<?php
										if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn-delete'])){
											$roomId = $_POST['roomIdInput'];
											try{
												$query = "DELETE FROM chambre WHERE id='$roomId'";
												$stmt = $conn->prepare($query);
												$stmt->execute();
											}catch(PDOException $e){
												echo $e->getMessage();
											}
										}
									?>


									<table class="datatable table table-stripped table-bordered table table-hover table-center mb-0">
										<thead>
											<tr>
												<th></th>
												<th>Chambre ID</th>
												<th>Chambre</th>
												<th>Chambre Type</th>
												<th>Prix/Nuit</th>
												<th>Capacité</th>
												<th>Description</th>
												<th class="text-right">Actions</th>
											</tr>
										</thead>
											<form action="" method="get">	
										<tbody>
												<?php 

													try{
														$query = 'SELECT * FROM chambre';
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

														echo '<td class="text-right">';
																echo '<div class="dropdown dropdown-action" id="actionIcon"> ';
																	echo '<a class="action-icon dropdown-toggle" name="actionIcon" data-toggle="dropdown" aria-expanded="false"><i class="fas fa-ellipsis-v ellipse_color"></i></a>';
																	echo '<div class="dropdown-menu dropdown-menu-right">';
																			echo '<a type="submit" class="dropdown-item" name="edit-btn" href="edit-rooms.php?id='.$chambre->id.'" ><i class="fas fa-pencil-alt m-r-5"></i> Edit</a>';
																			echo '<a class="dropdown-item" name="delete-btn" href="#" data-toggle="modal" data-target="#delete_asset"><i class="fas fa-trash-alt m-r-5"></i> Delete</a>';
																	echo '</div>';
																echo '</div>';
														echo '</td>';
													echo '</tr>';
													}
													}catch(PDOException $e){
														echo $e->getMessage();
													}
												?>
										</tbody>
											</form>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<form action="" method="post">
				<input type="hidden" name="roomIdInput" id="roomIdInput">
				<div id="delete_asset" class="modal fade delete-modal" role="dialog">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-body text-center"> <img src="../assets/img/sent.png" alt="" width="50" height="46">
								<h3 class="delete_class">Are you sure want to delete this Asset?</h3>
								<div class="m-t-20"> <a href="#" class="btn btn-white" data-dismiss="modal">Close</a>
									<button type="submit" name="btn-delete" class="btn btn-danger">Delete</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>





    <script>
        document.querySelectorAll('#actionIcon').forEach((icon) =>{
            icon.addEventListener('click', function(){
                var roomIdInput = document.getElementById('roomIdInput');
                var roomId = this.parentElement.previousElementSibling.previousElementSibling.previousElementSibling.previousElementSibling.previousElementSibling.previousElementSibling;

                roomIdInput.value = roomId.textContent;
            });
        });
    </script>




	<script data-cfasync="false" src="../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
	<script src="../assets/js/jquery-3.5.1.min.js"></script>
	<script src="../assets/js/popper.min.js"></script>
	<script src="../assets/js/bootstrap.min.js"></script>
	<script src="../assets/plugins/datatables/jquery.dataTables.min.js"></script>
	<script src="../assets/plugins/datatables/datatables.min.js"></script>
	<script src="../assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
	<script src="../assets/plugins/raphael/raphael.min.js"></script>
	<script src="../assets/js/script.js"></script>
</body>

</html>