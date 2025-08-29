<?php 
        include 'header-link.php';

	// Retrieve user data and balance
	$userid = $_SESSION['user_id'];
	$sql = "SELECT * FROM admin_login WHERE user_id = ?";
	$stmt = $con->prepare($sql);

	if (!$stmt) {
		die("Query preparation failed: " . $con->error);
	}

	$stmt->bind_param("i", $userid);
	$stmt->execute();
	$result = $stmt->get_result();

	// Fetch user data and balance
	if ($row = $result->fetch_assoc()) {
		$username = htmlspecialchars($row['admin_name']); // Sanitize output
		$email = htmlspecialchars($row['admin_email']);     // Sanitize output
	
	} else {
		// Since we are using LEFT JOIN, this block should not execute anymore.
		echo "User data not found.";
		exit();
	}
    ?>
	
	<?php include 'nav-bar.php' ?>

	
	<?php include 'header-top-chat.php' ?>
	
	
	<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <!-- [ breadcrumb ] start -->
                        <div class="page-header text-center">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <div class="alret bg-primary w-50 mx-auto text-center p-2">
                                                    <h5 class="m-b-10 text-light">  Profile Information   </h5>
                                            </div>
                                        </div>
                                      
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ Main Content ] start -->
                        <div class="row justify-content-center">
                            <!-- [ form-element ] start -->
                            <div class="col-lg-6">
								<div class="card">
									<div class="card-body text-center">
										<h5 class="mb-4">Profile Settings</h5>
										<img src="assets/images/user/cc-logo.png" class="img-radius mb-4" alt="User-Profile-Image">
										<div class="form-group mb-2 text-start">
											<label class="form-label">User Name</label>
											<input type="text" class="form-control" placeholder="Name" value="<?php echo htmlspecialchars($username); ?>" readonly>
										</div>
										<div class="form-group mb-3 text-start">
											<label class="form-label">Email</label>
											<input type="text" class="form-control" placeholder="User Name" value="<?php echo htmlspecialchars($email); ?>" readonly>
										</div>
										
										<div class="form-group mb-3 text-start">
											<label class="form-label">Password</label>
											<input type="password" class="form-control" placeholder="User Password" value="....." readonly>
										</div>
										
										
										<button class="btn btn-primary mb-4">Update </button>
									
									</div>
								</div>
                               
                               
                            </div>

                           
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- [ Main Content ] end -->
 
	
	
	<?php include 'footer.php' ?>

