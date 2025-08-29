<?php include 'header-link.php' ?>

<?php 
    // Check if the form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $ExamID = $_POST['ExamID'];
        $ExamName = $_POST['ExamName'];
        $Class = $_POST['Class'];
       
        $Teacher = $_POST['Teacher'];
        $Subject = $_POST['Subject'];
        $Fees = $_POST['Fees'];
        $StartDate = $_POST['StartDate'];
        $EndDate = $_POST['EndDate'];
        $Status = "1";
        
        // Initialize error flag
        $error_flag = false;
        $error_message = "";
        
        // Check if fees already paid for this student, year and month
        $query = "SELECT COUNT(*) FROM exam_list WHERE exam_name_id = '$ExamID'";
        $result = mysqli_query($GLOBALS['con'], $query);
        $count = mysqli_fetch_array($result)[0];
        
        if ($count > 0) {
            $error_message .= " This Exam ID Already Exists!";
            $error_flag = true;
        }
        
        // Only proceed with insertion if all checks passed
        if (!$error_flag) {
            // Insert the new fees data into the database
            $insertSql = "INSERT INTO exam_list 
            (exam_name_id, exam_name, exam_class, exam_teacher, exam_subject, exam_fees, exam_start, exam_end, exam_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $con->prepare($insertSql);
            $stmt->bind_param("sssssssss", $ExamID, $ExamName, $Class, $Teacher, $Subject, $Fees, $StartDate, $EndDate, $Status);

            if ($stmt->execute()) {
               $_SESSION['success_message'] = "Exam Added Successfully. ";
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
                                                    <h5 class="m-b-10 text-light"> Exam Info Add </h5>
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
                                        <h5> Exam Info </h5>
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
                                                <label class="form-label">Exam ID</label>
                                                <input type="text" name="ExamID" id="ExamID" class="form-control" placeholder="Exam ID" required>
                                            </div> 
											
											<div class="form-group">
                                                <label class="form-label">Exam Name </label>
                                                <input type="text" name="ExamName" id="ExamName" class="form-control" placeholder="Exam Name" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label"> Select Class & Section </label>
                                                <select class="form-control" name="Class" id="Class" required>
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
                                                <label class="form-label">Exam Teacher </label>
                                                <select class="form-control" name="Teacher" id="Teacher" required>
                                                    <option value="">Select Teacher</option>
                                                    <?php 
                                                        $sql = "SELECT stuff_id, stuff_code, stuff_name FROM staff_list WHERE stuff_role='Teacher' ";
                                                        $result = $con->query($sql);
                                                        
                                                        while($row = $result->fetch_array()) {
                                                            echo "<option value='".$row[0]."'>".$row[1]." - ".$row[2]."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div> 
											
											<div class="form-group">
                                                <label class="form-label"> Exam Subject </label>
                                                <input type="text" name="Subject" id="Subject" class="form-control" placeholder="Subject" required>
                                            </div>
                                            
                                            
                                            <div class="form-group">
                                                <label class="form-label">Fees</label>
                                                <input type="text" name="Fees" id="Fees" class="form-control" placeholder="Exam Fees" required>
                                            </div>                              
                                            
                                            <div class="form-group">
                                                <label class="form-label">Start Date</label>
                                                <input type="date" name="StartDate" class="form-control" value="<?php echo date('Y-m-d')?>" required>
                                            </div>
											
											 <div class="form-group">
                                                <label class="form-label">End Date</label>
                                                <input type="date" name="EndDate" class="form-control" value="<?php echo date('Y-m-d')?>" required>
                                            </div>
											
											
                                            
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                                                <a href="exam-list" class="btn btn-light">View</a>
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


<?php include 'footer.php' ?>