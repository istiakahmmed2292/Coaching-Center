	
	<?php include 'header-link.php' ?>

    <?php 
        // Check if 'id' is passed via GET
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $reviewId = $_GET['id'];

            // Fetch the current data from the database
            $selectSql = "SELECT * FROM invoice_info WHERE org_id  = ?";
            $stmt = $con->prepare($selectSql);
            $stmt->bind_param("i", $reviewId);
            $stmt->execute();
            $result = $stmt->get_result();
            $reviewData = $result->fetch_assoc();

            // Check if data exists
            if (!$reviewData) {
                echo "Data not found!";
                exit;
            }
        } else {
            echo "No ID specified!";
            exit;
        }

        // Handle form submission for updating the review
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $Title = $_POST['Title'];
            $Address = $_POST['Address'];
            $Mobile = $_POST['Mobile'];
            $Email = $_POST['Email'];
            $ReceiptTitle = $_POST['ReceiptTitle'];
            $Remarks = $_POST['Remarks'];
            $Sign = "Not Required";
            
            $existingPhoto = $reviewData['org_logo']; // Existing photo path (if not updated)

            // Handle file upload if a new photo is provided
            if ($_FILES['Photo']['error'] == 0) {
                $uploadDirectory = "../uploads/";
                $fileName = $_FILES['Photo']['name'];
                $fileTmpName = $_FILES['Photo']['tmp_name'];
                $fileSize = $_FILES['Photo']['size'];
                $fileError = $_FILES['Photo']['error'];

                if ($fileError === 0) {
                    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $fileNewName = uniqid('', true) . "." . $fileExtension;
                    $fileDestination = $uploadDirectory . $fileNewName;

                    // Move the uploaded file to the server
                    if (move_uploaded_file($fileTmpName, $fileDestination)) {
                        $existingPhoto = $fileNewName; // Update the photo to new file name
                    } else {
                        $error_message = "Error uploading the image!";
                    }
                }
            }

            // Update the data in the database
            $updateSql = "UPDATE invoice_info SET org_name = ?,org_address = ?,org_mobile = ?,org_email = ?,org_inv_name = ?,org_sign = ?,org_logo = ?, org_remarks = ? WHERE org_id  = ?";
            $stmt = $con->prepare($updateSql);
            $stmt->bind_param("ssssssssi", $Title,$Address,$Mobile,$Email,$ReceiptTitle,$Sign,$existingPhoto,$Remarks, $reviewId);

            if ($stmt->execute()) {
                $success_message = "Data Updated successfully!";
            } else {
                $error_message = "Error updating the review: " . $stmt->error;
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
                                                    <h5 class="m-b-10 text-light">  Edit Invoice Info   </h5>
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
                                        <h5>  Invoice Info Details  </h5>
                                        
                                    </div>
                                    <div class="card-body">
									 <?php if (!empty($success_message)): ?>
                                            <div class="alert alert-success"><?php echo $success_message; ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($error_message)): ?>
                                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                                        <?php endif; ?>
									
                                        <form action="" method="POST" enctype="multipart/form-data">
                                            <div class="form-group">
                                                <label class="form-label"> Title / Name </label>
                                                <input type="text" name="Title" class="form-control" value="<?php echo htmlspecialchars($reviewData['org_name']); ?>" required>
                                            </div>
											
											<div class="form-group">
                                                <label class="form-label"> Address </label>
                                                <input type="text" name="Address" class="form-control" value="<?php echo htmlspecialchars($reviewData['org_address']); ?>" required>
                                            </div>
											
											<div class="form-group">
                                                <label class="form-label"> Mobile </label>
                                                <input type="text" name="Mobile" class="form-control" value="<?php echo htmlspecialchars($reviewData['org_mobile']); ?>" required>
                                            </div>
											
											<div class="form-group">
                                                <label class="form-label"> Email </label>
                                                <input type="email" name="Email" class="form-control" value="<?php echo htmlspecialchars($reviewData['org_email']); ?>" required>
                                            </div>
											
											<div class="form-group">
                                                <label class="form-label"> Receipt Title  </label>
                                                <input type="text" name="ReceiptTitle" class="form-control" value="<?php echo htmlspecialchars($reviewData['org_inv_name']); ?>" required>
                                            </div>


                                            <div class="form-group">
                                                <label class="form-label"> Org Logo </label>
                                                <input type="file" name="Photo" class="form-control">
                                                <small>Current photo: <img src="../../uploads/<?php echo $reviewData['org_logo']; ?>" width="90" height="90" alt="Current Photo" class="my-2"></small>
                                            </div>

                                           
                                            <div class="form-group">
                                                <label class="form-label"> Invoice Remarks </label>
                                                <textarea name="Remarks" class="form-control" rows="5" required><?php echo htmlspecialchars($reviewData['org_remarks']); ?></textarea>
                                            </div>

                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                                                <a href="invoice-info" class="btn btn-light"> View</a>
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

