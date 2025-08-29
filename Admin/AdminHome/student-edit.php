<?php include 'header-link.php' ?>

<?php 
// Initialize variables
$error_flag = false;
$error_message = "";
$success_message = '';

// Get student ID from URL
$student_id = isset($_GET['id']) ? $_GET['id'] : null;

// Fetch existing student data
$student_data = null;
if ($student_id) {
    $query = "SELECT * FROM student_list WHERE stu_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student_data = $result->fetch_assoc();
    $stmt->close();
    
    if (!$student_data) {
        header("Location: student-list");
        exit();
    }
} else {
    header("Location: student-list");
    exit();
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Class = $_POST['Class'];
    $StuID = $_POST['StuID'];
    $Name = $_POST['Name'];
    $Father = $_POST['Father'];
    $Mother = $_POST['Mother'];
    $Address = $_POST['Address'];
    $Mobile = $_POST['Mobile'];
    $Email = $_POST['Email'];
    $Password = $_POST['Password'];
    $Date = $_POST['Date'];
    
    // Check for unique student ID (excluding current student)
    $query = "SELECT COUNT(stu_code) FROM student_list WHERE stu_code = ? AND stu_id != ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("si", $StuID, $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_array()[0];
    $stmt->close();
    
    if ($count > 0) {
        $error_message .= " This Student ID Already Exists! ";
        $error_flag = true;
    }
    
    // Check for unique mobile number (excluding current student)
    $query = "SELECT COUNT(mobile_no) FROM student_list WHERE mobile_no = ? AND stu_id != ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("si", $Mobile, $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_array()[0];
    $stmt->close();
    
    if ($count > 0) {
        $error_message .= " This Mobile No Already Exists! ";
        $error_flag = true;
    }
    
    // Check for unique email (excluding current student)
    $query = "SELECT COUNT(stu_email) FROM student_list WHERE stu_email = ? AND stu_id != ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("si", $Email, $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_array()[0];
    $stmt->close();
    
    if ($count > 0) {
        $error_message .= " This Email Already Exists! ";
        $error_flag = true;
    }
    
    // Only proceed with update if all checks passed
    if (!$error_flag) {
        // Update the student data in the database
        $updateSql = "UPDATE student_list SET 
                        stu_code = ?,
                        stu_class = ?,
                        stu_name = ?,
                        father_name = ?,
                        mother_name = ?,
                        address = ?,
                        mobile_no = ?,
                        stu_email = ?,
                        stu_pass = ?,
                        entry_date = ?
                      WHERE stu_id = ?";
        
        $stmt = $con->prepare($updateSql);
        $stmt->bind_param("ssssssssssi", $StuID, $Class, $Name, $Father, $Mother, $Address, $Mobile, $Email, $Password, $Date, $student_id);

        if ($stmt->execute()) {
            $success_message = "Student Info Updated Successfully.";
            // Refresh the student data after update
            $query = "SELECT * FROM student_list WHERE stu_id = ?";
            $stmt = $con->prepare($query);
            $stmt->bind_param("i", $student_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $student_data = $result->fetch_assoc();
            $stmt->close();
        } else {
            $error_message = "Error: " . $stmt->error;
        }

        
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
                                                <h5 class="m-b-10 text-light">Edit Student Information</h5>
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
                                        <h5>Student Official Info</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php if (!empty($success_message)): ?>
                                            <div class="alert alert-success">
                                                <?php echo $success_message; ?>
                                                
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($error_message)): ?>
                                            <div class="alert alert-danger">
                                                <?php echo $error_message; ?>
                                                
                                            </div>
                                        <?php endif; ?>
                                        
                                        <form action="" method="POST">
                                            <div class="form-group">
                                                <label class="form-label">Select Class & Section</label>
                                                <select class="form-control" name="Class" id="exampleFormControlSelect1" required>
                                                    <option value="">Select Class & Section</option>
                                                    <?php 
                                                        $sql = "SELECT class_id, class_name FROM class_section";
                                                        $result = $con->query($sql);
                                                        
                                                        while($row = $result->fetch_array()) {
                                                            $selected = ($row['class_id'] == $student_data['stu_class']) ? 'selected' : '';
                                                            echo "<option value='".$row['class_id']."' $selected>".$row['class_name']."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div> 
                                            
                                            <div class="form-group">
                                                <label class="form-label">ID</label>
                                                <input type="text" name="StuID" class="form-control" placeholder="Student ID" value="<?php echo htmlspecialchars($student_data['stu_code']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Student Name</label>
                                                <input type="text" name="Name" class="form-control" placeholder="Student Name" value="<?php echo htmlspecialchars($student_data['stu_name']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Father's Name</label>
                                                <input type="text" name="Father" class="form-control" placeholder="Father's Name" value="<?php echo htmlspecialchars($student_data['father_name']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Mother's Name</label>
                                                <input type="text" name="Mother" class="form-control" placeholder="Mother's Name" value="<?php echo htmlspecialchars($student_data['mother_name']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Address</label>
                                                <input type="text" name="Address" class="form-control" placeholder="Address" value="<?php echo htmlspecialchars($student_data['address']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Mobile No</label>
                                                <input type="text" name="Mobile" class="form-control" placeholder="Mobile No" value="<?php echo htmlspecialchars($student_data['mobile_no']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Login Email</label>
                                                <input type="email" name="Email" class="form-control" placeholder="Login Email" value="<?php echo htmlspecialchars($student_data['stu_email']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Login Password</label>
                                                <input type="text" name="Password" class="form-control" placeholder="Login Password" value="<?php echo htmlspecialchars($student_data['stu_pass']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Admission Date</label>
                                                <input type="date" name="Date" class="form-control" value="<?php echo htmlspecialchars($student_data['entry_date']); ?>" required>
                                            </div>
                                            
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2">Update</button>
                                                <a href="student-list" class="btn btn-light">Back to List</a>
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