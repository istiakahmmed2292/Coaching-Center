	
	<?php include 'header-link.php' ?>

    <?php 
         
        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            // Fetch the record from the database based on the ID
            $selectSql = "SELECT * FROM admin_ac_info WHERE id = ?";
            $stmt = $con->prepare($selectSql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            // Check if the record exists
            if ($row) {
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $AcName = $_POST['AcName'];
                    
                    $AcNo = $_POST['AcNo'];

                    // Update the record in the database
                    $updateSql = "UPDATE admin_ac_info SET ac_name = ?, ac_no = ? WHERE id = ?";
                    $stmt = $con->prepare($updateSql);
                    $stmt->bind_param("ssi", $AcName,$AcNo, $id);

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
                                                    <h5 class="m-b-10 text-light"> Edit Account Info   </h5>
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
                                        <h5> Account Info </h5>
                                        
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
                                                <label class="form-label">  A/C Name </label>
                                                <input type="text" name="AcName" class="form-control" value="<?php echo htmlspecialchars($row['ac_name']); ?>" required>
                                            </div>

                                           
                                            
                                            <div class="form-group">
                                                <label class="form-label"> A/C No </label>
                                                <input type="text" name="AcNo" class="form-control" value="<?php echo htmlspecialchars($row['ac_no']); ?>" required>
                                            </div>
                                            
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2">Update</button>
                                                <a href="account-list" class="btn btn-light">View</a>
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

