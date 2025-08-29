	<?php include 'header-link.php' ?>

    <?php 
        // Check if the form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $Class = $_POST['Class'];
            $Subject = $_POST['Subject'];
            $Teacher = $_POST['Teacher'];
            $Time = $_POST['Time'];
            $Day = $_POST['Day'];
           
           
            


            // Insert the new offer data into the database
            $insertSql = "INSERT INTO daily_class_routine (class,subject,teacher,period_time,day) 
                                                VALUES (?,?,?,?,?)";
            
            $stmt = $con->prepare($insertSql);
            $stmt->bind_param("sssss", $Class,$Subject,$Teacher,$Time,$Day);

            if ($stmt->execute()) {
                $success_message = "New Info Added Successfully.";
            } else {
                $error_message = "Error: " . $stmt->error;
            }

            $stmt->close();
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
                                                    <h5 class="m-b-10 text-light">  Add New Class Routine   </h5>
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
                                        <h5> Class Routine Details </h5>
                                        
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
                                                <select class="form-control" name="Class" required>
                                                        <option value="#"> Select Class & Section </option>
                                                            <?php 
																$sql = "SELECT class_id, class_name FROM class_section";
																	$result = $con->query($sql);

																	while($row = $result->fetch_array()) {
																		echo "<option value='".$row[0]."'>".$row[1]."</option>";
																	} 
															?>
                                                </select>
                                            </div> 
											
											<div class="form-group">
												<label class="form-label"> Subject </label>
												<input type="text" name="Subject" id="Subject" class="form-control" placeholder="Subject" required>
											</div>
											
											<div class="form-group">
                                                <label class="form-label"> Select Teacher </label>
                                                <select class="form-control" name="Teacher" required>
                                                        <option value="#"> Select Teacher </option>
                                                            <?php 
																$sql = "SELECT stuff_id, stuff_name FROM staff_list WHERE stuff_role='Teacher'";
																	$result = $con->query($sql);

																	while($row = $result->fetch_array()) {
																		echo "<option value='".$row[0]."'>".$row[1]."</option>";
																	} 
															?>
                                                </select>
                                            </div> 
											
											
											
											<div class="form-group">
												<label class="form-label"> Class Time </label>
												<input type="text" name="Time" id="Time" class="form-control" placeholder="Class Time"  required>
											</div>
											
											<div class="form-group">
                                                <label class="form-label"> Select Day </label>
                                                <select class="form-control" name="Day" required>
                                                        <option value="#"> Select Day </option>
                                                            <?php 
																$sql = "SELECT day_id,day_name FROM week_days";
																	$result = $con->query($sql);

																	while($row = $result->fetch_array()) {
																		echo "<option value='".$row[0]."'>".$row[1]."</option>";
																	} 
															?>
                                                </select>
                                            </div>
											
											<div class="card-footer">
												<button type="submit" class="btn btn-primary me-2">Submit</button>
												<a href="class-routine-list" class="btn btn-light"> View </a>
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

