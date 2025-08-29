	
	<?php include 'header-link.php' ?>

    <?php 
        // Check if the form is submitted
	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $Class = $_POST['Class'];
        $StuID = $_POST['StuID'];
        $StuRole = "Student";
        $Name = $_POST['Name'];
        $Father = $_POST['Father'];
        $Mother = $_POST['Mother'];
        $Address = $_POST['Address'];
        $Mobile = $_POST['Mobile'];
        $Email = $_POST['Email'];
        $Password = $_POST['Password'];
        $Date = $_POST['Date'];
        $Status = "1";
       
        
        // Initialize error flag
        $error_flag = false;
        $error_message = "";
        
        // Check for unique staff ID
        $query = "SELECT COUNT(stu_code) FROM student_list WHERE stu_code = '$StuID'";
        $result = mysqli_query($GLOBALS['con'], $query);
        $count = mysqli_fetch_array($result)[0];
        
        if ($count > 0) {
            $error_message .= " This Student ID Already Exists !";
            $error_flag = true;
        }
        
        // Check for unique mobile number
        $query = "SELECT COUNT(mobile_no) FROM student_list WHERE mobile_no = '$Mobile'";
        $result = mysqli_query($GLOBALS['con'], $query);
        $count = mysqli_fetch_array($result)[0];
        
        if ($count > 0) {
            $error_message .= " This Mobile No Already Exists !";
            $error_flag = true;
        }
        
        // Check for unique email
        $query = "SELECT COUNT(stu_email) FROM student_list WHERE stu_email = '$Email'";
        $result = mysqli_query($GLOBALS['con'], $query);
        $count = mysqli_fetch_array($result)[0];
        
        if ($count > 0) {
            $error_message .= " This Email Already Exists !";
            $error_flag = true;
        }
        
        // Only proceed with insertion if all checks passed
        if (!$error_flag) {
            // Insert the new offer data into the database
            $insertSql = "INSERT INTO student_list 
			(stu_code,stu_role,stu_class,stu_name,father_name,mother_name,address,mobile_no,stu_email,stu_pass,entry_date,stu_status) 
                                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
            
            $stmt = $con->prepare($insertSql);
            $stmt->bind_param("ssssssssssss", $StuID,$StuRole,$Class,$Name,$Father,$Mother,$Address,$Mobile,$Email,$Password,$Date,$Status);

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
                                                    <h5 class="m-b-10 text-light">  Add New Student   </h5>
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
                                        <h5> Student Official Info </h5>
                                        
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
                                                <label class="form-label"> Select Class & Section </label>
                                                <select class="form-control select-search" name="Class" id="Class" required>
                                                        <option value="#"> Select Class & Section </option>
                                                            <?php 
																$sql = "SELECT class_id,class_name FROM class_section";
																	$result = $con->query($sql);

																	while($row = $result->fetch_array()) {
																		echo "<option value='".$row[0]."'>".$row[1]."</option>";
																	} 
															?>
                                                </select>
                                            </div> 
											
											
											<div class="form-group">
                                                <label class="form-label"> ID </label>
                                                <input type="text" name="StuID" class="form-control" placeholder="Student ID" required>
                                            </div>
											
											<div class="form-group">
                                                <label class="form-label"> Student Name </label>
                                                <input type="text" name="Name" class="form-control" placeholder="Student Name" required>
                                            </div>
											
											<div class="form-group">
												<label class="form-label"> Father's Name </label>
												<input type="text" name="Father" class="form-control" placeholder="Father's Name"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Mother's Name </label>
												<input type="text" name="Mother" class="form-control" placeholder="Mother's Name"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Address </label>
												<input type="text" name="Address" class="form-control" placeholder="Address"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Mobile No </label>
												<input type="text" name="Mobile" class="form-control" placeholder="Mobile No"  required>
											</div>
											
										
											<div class="form-group">
												<label class="form-label"> Login Email </label>
												<input type="email" name="Email" class="form-control" placeholder="Login Email"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Login Password </label>
												<input type="text" name="Password" class="form-control" placeholder=" Login Password"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Admission Date </label>
												<input type="date" name="Date"  class="form-control" value="<?php echo date('Y-m-d')?>"  required>
											</div>
											
											
											
											<div class="card-footer">
												<button type="submit" class="btn btn-primary me-2">Submit</button>
												<a href="student-list" class="btn btn-light"> View </a>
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

