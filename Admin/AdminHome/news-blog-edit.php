	
	<?php include 'header-link.php' ?>

    <?php 
        // Check if 'id' is passed via GET
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $reviewId = $_GET['id'];

            // Fetch the current data from the database
            $selectSql = "SELECT * FROM news_blog WHERE id = ?";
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
            $Date = $_POST['Date'];
            $Details = $_POST['Details'];
            
            $existingPhoto = $reviewData['news_img']; // Existing photo path (if not updated)

            // Handle file upload if a new photo is provided
            if ($_FILES['Photo']['error'] == 0) {
                $uploadDirectory = "../../uploads/";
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
            $updateSql = "UPDATE news_blog SET news_title = ?,news_img = ?, date = ?, news_details = ? WHERE id = ?";
            $stmt = $con->prepare($updateSql);
            $stmt->bind_param("ssssi", $Title,$existingPhoto, $Date, $Details, $reviewId);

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
                                                    <h5 class="m-b-10 text-light">  Edit Probash Khobor   </h5>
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
                                        <h5>  Probash Khobor  </h5>
                                        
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
                                                <label class="form-label"> Title </label>
                                                <input type="text" name="Title" class="form-control" value="<?php echo htmlspecialchars($reviewData['news_title']); ?>" required>
                                            </div>


                                            <div class="form-group">
                                                <label class="form-label"> Thumbnail </label>
                                                <input type="file" name="Photo" class="form-control">
                                                <small>Current photo: <img src="../../uploads/<?php echo $reviewData['news_img']; ?>" width="90" height="45" alt="Current Photo" class="my-2"></small>
                                            </div>

                                            

                                            <div class="form-group">
                                                <label class="form-label">Date</label>
                                                <input type="date" name="Date" class="form-control" value="<?php echo $reviewData['date']; ?>" required>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label"> Details </label>
                                                <textarea name="Details" class="form-control" rows="5" required><?php echo htmlspecialchars($reviewData['news_details']); ?></textarea>
                                            </div>

                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                                                <a href="news-blog-list" class="btn btn-light"> View</a>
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

