<?php include 'header-link.php' ?>

<?php 
// Initialize variables
$error_flag = false;
$error_message = "";
$success_message = '';

// Get staff ID from URL
$staff_id = isset($_GET['id']) ? $_GET['id'] : null;

// Fetch existing staff data
$staff_data = null;
if ($staff_id) {
    $query = "SELECT * FROM staff_list WHERE stuff_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $staff_data = $result->fetch_assoc();
    $stmt->close();
    
    if (!$staff_data) {
        header("Location: staff-list");
        exit();
    }
} else {
    header("Location: staff-list");
    exit();
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $StaffName = $_POST['StaffName'];
    $StaffID = $_POST['StaffID'];
    $StaffRole = $_POST['StaffRole'];
    $Mobile = $_POST['Mobile'];
    $Salary = $_POST['Salary'];
    $Email = $_POST['Email'];
    $Password = $_POST['Password'];
    
    // Validate phone number format
    if (!preg_match('/^[0-9]{10,15}$/', $Mobile)) {
        $error_message .= " Invalid mobile number format (10-15 digits required)! ";
        $error_flag = true;
    }
    
    // Check for unique staff ID (excluding current staff)
    $query = "SELECT COUNT(stuff_code) FROM staff_list WHERE stuff_code = ? AND stuff_id != ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("si", $StaffID, $staff_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_array()[0];
    $stmt->close();
    
    if ($count > 0) {
        $error_message .= " This Staff ID Already Exists! ";
        $error_flag = true;
    }
    
    // Check for unique mobile number (excluding current staff)
    $query = "SELECT COUNT(stuff_mobile) FROM staff_list WHERE stuff_mobile = ? AND stuff_id != ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("si", $Mobile, $staff_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_array()[0];
    $stmt->close();
    
    if ($count > 0) {
        $error_message .= " This Mobile No Already Exists! ";
        $error_flag = true;
    }
    
    // Check for unique email (excluding current staff)
    $query = "SELECT COUNT(stuff_email) FROM staff_list WHERE stuff_email = ? AND stuff_id != ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("si", $Email, $staff_id);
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
        // Update the staff data in the database
        $updateSql = "UPDATE staff_list SET 
                        stuff_code = ?,
                        stuff_role = ?,
                        stuff_name = ?,
                        stuff_mobile = ?,
                        stuff_pass = ?,
                        stuff_email = ?,
                        stuff_salary = ?
                      WHERE stuff_id = ?";
        
        $stmt = $con->prepare($updateSql);
        $stmt->bind_param("sssssssi", $StaffID, $StaffRole, $StaffName, $Mobile, $Password, $Email, $Salary, $staff_id);

        if ($stmt->execute()) {
            $success_message = "Staff Info Updated Successfully.";
            // Refresh the staff data after update
            $query = "SELECT * FROM staff_list WHERE stuff_id = ?";
            $stmt = $con->prepare($query);
            $stmt->bind_param("i", $staff_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $staff_data = $result->fetch_assoc();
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
                                                <h5 class="m-b-10 text-light">Edit Staff Information</h5>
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
                                        <h5>Staff Official Info</h5>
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
                                                <label class="form-label">Staff Name</label>
                                                <input type="text" name="StaffName" class="form-control" placeholder="Staff Name" value="<?php echo htmlspecialchars($staff_data['stuff_name']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Staff ID</label>
                                                <input type="text" name="StaffID" class="form-control" placeholder="Staff ID" value="<?php echo htmlspecialchars($staff_data['stuff_code']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Staff Role</label>
                                                <!--<input type="text" name="StaffRole" class="form-control" placeholder="Staff Role" value="<?php //echo htmlspecialchars($staff_data['stuff_role']); ?>" required>-->
												<select class="form-control" name="StaffRole" id="StaffRole" required>
													<option value="">Select Staff Role</option>
													<option value="Teacher" <?php echo ($staff_data['stuff_role'] == 'Teacher') ? 'selected' : ''; ?>>Teacher</option>
													<option value="Director" <?php echo ($staff_data['stuff_role'] == 'Director') ? 'selected' : ''; ?>>Director</option>
													<option value="Asst. Director" <?php echo ($staff_data['stuff_role'] == 'Asst. Director') ? 'selected' : ''; ?>>Asst. Director</option>
													<option value="Manager" <?php echo ($staff_data['stuff_role'] == 'Manager') ? 'selected' : ''; ?>>Manager</option>
													<option value="Cleaner" <?php echo ($staff_data['stuff_role'] == 'Cleaner') ? 'selected' : ''; ?>>Cleaner</option>
												</select>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Mobile No</label>
                                                <input type="text" name="Mobile" class="form-control" placeholder="Mobile No (11 digits)" value="<?php echo htmlspecialchars($staff_data['stuff_mobile']); ?>" required>
                                                <small class="text-muted">Format: 01xxxxxxxxx (11 Digits) </small>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Total Salary</label>
                                                <input type="number" name="Salary" class="form-control" placeholder="Total Salary" value="<?php echo htmlspecialchars($staff_data['stuff_salary']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Login Email</label>
                                                <input type="email" name="Email" class="form-control" placeholder="Login Email" value="<?php echo htmlspecialchars($staff_data['stuff_email']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Login Password</label>
                                                <input type="text" name="Password" class="form-control" minlength="8" placeholder="Login Password" value="<?php echo htmlspecialchars($staff_data['stuff_pass']); ?>" required>
                                            </div>
                                            
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2">Update</button>
                                                <a href="staff-list" class="btn btn-light">Back to List</a>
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