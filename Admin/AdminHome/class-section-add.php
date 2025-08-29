	
	<?php include 'header-link.php' ?>

    <?php 
        // Check if the form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $ClassName = $_POST['ClassName'];
            $StudentCapacity = $_POST['StudentCapacity'];
            $StudentFees = $_POST['StudentFees'];
            $TotalFees = $_POST['TotalFees'];
            $SessionFees = $_POST['SessionFees'];
            
            


            // Insert the new offer data into the database
            $insertSql = "INSERT INTO class_section (class_name,student_capacity,student_fee,total_fees,session_fee) 
                                                VALUES (?,?,?,?,?)";
            
            $stmt = $con->prepare($insertSql);
            $stmt->bind_param("sssss", $ClassName,$StudentCapacity,$StudentFees,$TotalFees,$SessionFees);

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
                                                    <h5 class="m-b-10 text-light">  Add New Class & Section   </h5>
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
                                        <h5> Class & Section Info </h5>
                                        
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
                                                <label class="form-label"> Class Name With Section </label>
                                                <input type="text" name="ClassName" class="form-control" placeholder="Class Name With Section" required>
                                            </div>
											
											<div class="form-group">
												<label class="form-label"> Total Student Capacity </label>
												<input type="text" name="StudentCapacity" id="StudentCapacity" class="form-control" placeholder="Total Student Capacity" oninput="calculateTotalFees()"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Per Student Session Fees </label>
												<input type="text" name="SessionFees" id="SessionFees" class="form-control" placeholder="Per Student Session Fees" required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Per Student Monthly Fees </label>
												<input type="text" name="StudentFees" id="StudentFees" class="form-control" placeholder="Per Student Fees" oninput="calculateTotalFees()"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Total Monthly Fees </label>
												<input type="text" name="TotalFees" id="TotalFees" value="" class="form-control"  readonly>
											</div>
											
											<div class="card-footer">
												<button type="submit" class="btn btn-primary me-2">Submit</button>
												<a href="class-section-list" class="btn btn-light"> View </a>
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
 <script>
        function calculateTotalFees() {
            // Get the input values
            const capacity = document.getElementById('StudentCapacity').value;
            const fees = document.getElementById('StudentFees').value;
            
            // Convert to numbers and multiply
            const total = parseFloat(capacity) * parseFloat(fees);
            
            // Display the result (check if it's a valid number)
            document.getElementById('TotalFees').value = isNaN(total) ? '' : total;
        }
    </script>
	
	
	<?php include 'footer.php' ?>

