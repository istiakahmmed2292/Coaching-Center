	
	<?php include 'header-link.php' ?>

    <?php 
        // Check if the form is submitted
	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $StaffName = $_POST['StaffName'];
        $StaffID = $_POST['StaffID'];
        $StaffRole = $_POST['StaffRole'];
        $Mobile = $_POST['Mobile'];
        $Salary = $_POST['Salary'];
        $Email = $_POST['Email'];
        $Password = $_POST['Password'];
        $Status = "1";
        $Date = date('Y-m-d');
        
        // Initialize error flag
        $error_flag = false;
        $error_message = "";
        
        // Check for unique staff ID
        $query = "SELECT COUNT(stuff_code) FROM staff_list WHERE stuff_code = '$StaffID'";
        $result = mysqli_query($GLOBALS['con'], $query);
        $count = mysqli_fetch_array($result)[0];
        
        if ($count > 0) {
            $error_message .= " This Staff ID Already Exists ";
            $error_flag = true;
        }
        
        // Check for unique mobile number
        $query = "SELECT COUNT(stuff_mobile) FROM staff_list WHERE stuff_mobile = '$Mobile'";
        $result = mysqli_query($GLOBALS['con'], $query);
        $count = mysqli_fetch_array($result)[0];
        
        if ($count > 0) {
            $error_message .= " This Mobile No Already Exists ";
            $error_flag = true;
        }
        
        // Check for unique email
        $query = "SELECT COUNT(stuff_email) FROM staff_list WHERE stuff_email = '$Email'";
        $result = mysqli_query($GLOBALS['con'], $query);
        $count = mysqli_fetch_array($result)[0];
        
        if ($count > 0) {
            $error_message .= " This Email Already Exists ";
            $error_flag = true;
        }
        
        // Only proceed with insertion if all checks passed
        if (!$error_flag) {
            // Insert the new offer data into the database
            $insertSql = "INSERT INTO staff_list (stuff_code,stuff_role,stuff_name,stuff_mobile,stuff_pass,stuff_email,stuff_salary,entry_date,st_status) 
                                                VALUES (?,?,?,?,?,?,?,?,?)";
            
            $stmt = $con->prepare($insertSql);
            $stmt->bind_param("sssssssss", $StaffID,$StaffRole,$StaffName,$Mobile,$Password,$Email,$Salary,$Date,$Status);

            if ($stmt->execute()) {
                $_SESSION['success_message'] = "New Info Added Successfully.";
				header("Location: ".$_SERVER['PHP_SELF']);
				exit();
            } else {
                $error_message = "Error: " . $stmt->error;
            }

            $stmt->close();
        }
    }
	
	$success_message = '';
	if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Clear the message after displaying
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
                                                    <h5 class="m-b-10 text-light">  Add New Staff   </h5>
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
                                    <div class="card-header">
                                        <h5> Staff Official Info </h5>
                                        
                                    </div>
                                    <div class="card-body">
									
									 <?php if (!empty($success_message)): ?>
                                            <div class="alert alert-success"><?php echo $success_message; ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($error_message)): ?>
                                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                                        <?php endif; ?>
									
                                        <form action="" method="POST">
										
                                            <div class="form-group">
                                                <label class="form-label"> Staff Name </label>
                                                <input type="text" name="StaffName" class="form-control" placeholder="Staff Name" required>
                                            </div>
											
											 <div class="form-group">
                                                <label class="form-label"> Staff ID </label>
                                                <input type="text" name="StaffID" class="form-control" placeholder="Staff ID" required>
                                            </div>
											
											<div class="form-group">
												<label class="form-label"> Staff Role </label>
												<!--<input type="text" name="StaffRole" class="form-control" placeholder="Staff Role"  required>-->
												<select class="form-control" name="StaffRole" id="StaffRole" required>
                                                        <option value="#"> Select Staff Role </option>
                                                        <option value="Teacher"> Teacher </option>
														<option value="Director"> Director </option>
                                                        <option value="Asst. Director"> Asst. Director </option>
                                                        <option value="Manager"> Manager </option>
                                                        <option value="Cleaner"> Cleaner </option>
                                                            
                                                </select>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Mobile No </label>
												<input type="text" name="Mobile" class="form-control" placeholder="Mobile No"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Total Salary </label>
												<input type="number" name="Salary" class="form-control" placeholder="Total Salary"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Login Email </label>
												<input type="email" name="Email" class="form-control" placeholder="Login Email"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Login Password </label>
												<input type="text" name="Password" class="form-control" minlength="8" placeholder="Login Password"  required>
											</div>
											
											
											
											<div class="card-footer">
												<button type="submit" class="btn btn-primary me-2">Submit</button>
												<a href="staff-list" class="btn btn-light"> View </a>
											</div>
											
                                        </form>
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

