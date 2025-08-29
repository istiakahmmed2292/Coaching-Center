<?php include 'header-link.php' ?>

<?php 
// Initialize variables
$error_message = "";
$success_message = "";

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if this is a resubmission
    if (isset($_SESSION['last_form_submission']) && (time() - $_SESSION['last_form_submission'] < 5)) {
        // Less than 5 seconds since last submission - likely a page refresh
        $success_message = "Task already assigned successfully!";
    } else {
        // Process the form submission
        $Staff = $_POST['Staff'];
        $TaskName = $_POST['TaskName'];
        $Details = $_POST['Details'];
        $AssignDate = $_POST['AssignDate'];
        $LastDate = $_POST['LastDate'];
        $Date = date('Y-m-d');
        $Status = "Pending";

        // Validate dates
        if (strtotime($LastDate) < strtotime($AssignDate)) {
            $error_message = "Deadline date cannot be before assign date!";
        } else {
            // Insert the new task data into the database
            $insertSql = "INSERT INTO staff_task (stuff_id,task_name,task_details,assign_date,last_date,entry_date,task_status) 
                                                VALUES (?,?,?,?,?,?,?)";
            
            $stmt = $con->prepare($insertSql);
            $stmt->bind_param("sssssss", $Staff,$TaskName,$Details,$AssignDate,$LastDate,$Date,$Status);

            if ($stmt->execute()) {
                $_SESSION['last_form_submission'] = time(); // Store submission time
                $_SESSION['form_success'] = "Task assigned successfully!";
                header("Location: ".$_SERVER['PHP_SELF']);
                exit();
            } else {
                $error_message = "Error: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}

// Check for success message from session
if (isset($_SESSION['form_success'])) {
    $success_message = $_SESSION['form_success'];
    unset($_SESSION['form_success']); // Clear the message after displaying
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
                                                    <h5 class="m-b-10 text-light">Assign Task To Staff</h5>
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
                                        <h5>Task Details</h5>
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
                                        
                                        <form action="" method="POST" id="taskForm">
                                            <div class="form-group">
                                                <label class="form-label">Select Staff</label>
                                                <select class="form-control" name="Staff" required>
                                                    <option value="">Select Staff</option>
                                                    <?php 
                                                        $sql = "SELECT stuff_id, stuff_code, stuff_name FROM staff_list";
                                                        $result = $con->query($sql);
                                                        
                                                        while($row = $result->fetch_array()) {
                                                            echo "<option value='".$row[0]."'>".$row[1]." - ".$row[2]."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div> 
                                            
                                            <div class="form-group">
                                                <label class="form-label">Task Name</label>
                                                <input type="text" name="TaskName" class="form-control" placeholder="Task Name" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Short Details</label>
                                                <textarea name="Details" class="form-control" placeholder="Type Here..."></textarea>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Assign Date</label>
                                                <input type="date" name="AssignDate" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Deadline/Last Date</label>
                                                <input type="date" name="LastDate" class="form-control" required>
                                            </div>
                                            
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2" id="submitBtn">Submit</button>
                                                <a href="assign-task-list" class="btn btn-light">View</a>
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
// Prevent form resubmission
document.getElementById('taskForm').addEventListener('submit', function() {
    document.getElementById('submitBtn').disabled = true;
});
</script>

<?php include 'footer.php' ?>