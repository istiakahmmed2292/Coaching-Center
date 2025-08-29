	
	<?php include 'header-link.php' ?>

        <?php 
         
        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            // Fetch the record from the database based on the ID
            $selectSql = "SELECT * FROM class_section WHERE class_id  = ?";
            $stmt = $con->prepare($selectSql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            // Check if the record exists
            if ($row) {
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $ClassName = $_POST['ClassName'];
					$StudentCapacity = $_POST['StudentCapacity'];
					$StudentFees = $_POST['StudentFees'];
					$TotalFees = $_POST['TotalFees'];
					

                    // Update the record in the database
                    $updateSql = "UPDATE class_section SET class_name = ?, student_capacity = ?, student_fee = ?, total_fees = ? WHERE class_id  = ?";
                    $stmt = $con->prepare($updateSql);
                    $stmt->bind_param("ssssi", $ClassName,$StudentCapacity,$StudentFees,$TotalFees,$id);

                    if ($stmt->execute()) {
                        $success_message = " Info Updated Successfully.";
                    } else {
                        $error_message = "Error: " . $stmt->error;
                    }

                    $stmt->close();
                }
            } else {
                $error_message = "No record found with the provided ID.";
            }
        } else {
            $error_message = "Invalid ID.";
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
                                                    <h5 class="m-b-10 text-light">  Edit Class & Section   </h5>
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
                                                <input type="text" name="ClassName" class="form-control" value="<?php echo htmlspecialchars($row['class_name']); ?>" placeholder="Class Name With Section" required>
                                            </div>
											
											<div class="form-group">
												<label class="form-label"> Total Student Capacity </label>
												<input type="text" name="StudentCapacity" id="StudentCapacity" class="form-control" value="<?php echo htmlspecialchars($row['student_capacity']); ?>" placeholder="Total Student Capacity" oninput="calculateTotalFees()"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Per Student Fees </label>
												<input type="text" name="StudentFees" id="StudentFees" class="form-control" value="<?php echo htmlspecialchars($row['student_fee']); ?>" placeholder="Per Student Fees" oninput="calculateTotalFees()"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Total Fees </label>
												<input type="text" name="TotalFees" id="TotalFees" value="<?php echo htmlspecialchars($row['total_fees']); ?>" class="form-control"  readonly>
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

