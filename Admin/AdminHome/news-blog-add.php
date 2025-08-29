	
	<?php include 'header-link.php' ?>

    <?php
        // Check if the form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $Title = $_POST['Title'];
            $Date = $_POST['Date'];
            $Details = $_POST['Details'];
            

            // Handle file upload
            $uploadDirectory = "../../uploads/";  // Set the upload directory
            $fileName = $_FILES['Photo']['name'];  // Get file name
            $fileTmpName = $_FILES['Photo']['tmp_name'];  // Get temporary file name
            $fileSize = $_FILES['Photo']['size'];  // Get file size
            $fileError = $_FILES['Photo']['error'];  // Get any error

            // Check for errors in the file upload
            if ($fileError === 0) {
                // Generate a unique name for the uploaded file
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));  // Get file extension
                $fileNewName = uniqid('', true) . "." . $fileExtension;  // Generate unique file name
                $fileDestination = $uploadDirectory . $fileNewName;  // Full file path

                // Check the file size (optional, e.g., max 5MB)
                if ($fileSize < 5000000) {  // 5MB limit
                    // Move the file to the upload directory
                    if (move_uploaded_file($fileTmpName, $fileDestination)) {
                        // Prepare the SQL statement
                        $insertSql = "INSERT INTO news_blog (news_title,news_img,date,news_details) 
                                    VALUES (?,?,?,?)";
                        $stmt = $con->prepare($insertSql);
                        $stmt->bind_param("ssss",$Title, $fileNewName,$Date,$Details);

                        if ($stmt->execute()) {
                            $success_message = "New Data Added Successfully.";
                        } else {
                            $error_message = "Error: " . $stmt->error;
                        }

                        $stmt->close();
                    } else {
                        $error_message = "There was an error uploading the image.";
                    }
                } else {
                    $error_message = "File size is too large. Max size allowed is 5MB.";
                }
            } else {
                $error_message = "There was an error uploading your file.";
            }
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
                                                    <h5 class="m-b-10 text-light">  Add New Probash Khobor   </h5>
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
                                        <h5> Probash Khobor </h5>
                                        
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
                                                    <label class="form-label"> News Title </label>
                                                    <input type="text" name="Title" class="form-control" placeholder="Enter  News Title" required>
                                                </div>


                                                <div class="form-group">
                                                    <label class="form-label"> Thumbnail </label>
                                                    <input type="file" name="Photo" class="form-control" required>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label"> Date </label>
                                                    <input type="date" name="Date" class="form-control" required>
                                                </div>

                                                <div class="form-group">
                                                <label class="form-label"> News Details </label>
                                                <textarea type="text" name="Details" class="form-control" row="5" value="Write here..." required></textarea>
                                                
                                            </div>

                                              

                                                <div class="card-footer">
                                                    <button type="submit" class="btn btn-primary me-2">Submit</button>
                                                    <a href="news-blog-list" class="btn btn-light"> View </a>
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

