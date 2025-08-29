<?php include 'header-link.php' ?>

<?php 
// Initialize variables
$error_message = "";
$success_message = '';

// Get task ID from URL
$task_id = isset($_GET['id']) ? $_GET['id'] : null;

// Fetch existing task data
$task_data = null;
if ($task_id) {
    $query = "SELECT * FROM staff_task WHERE task_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $task_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $task_data = $result->fetch_assoc();
    $stmt->close();
    
    if (!$task_data) {
        header("Location: assign-task-list");
        exit();
    }
} else {
    header("Location: assign-task-list");
    exit();
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Staff = $_POST['Staff'];
    $TaskName = $_POST['TaskName'];
    $Details = $_POST['Details'];
    $AssignDate = $_POST['AssignDate'];
    $LastDate = $_POST['LastDate'];
    
    // Validate dates
    if (strtotime($LastDate) < strtotime($AssignDate)) {
        $error_message = "Deadline date cannot be before assign date!";
    } else {
        // Update the task data in the database
        $updateSql = "UPDATE staff_task SET 
                        stuff_id = ?,
                        task_name = ?,
                        task_details = ?,
                        assign_date = ?,
                        last_date = ?
                      WHERE task_id = ?";
        
        $stmt = $con->prepare($updateSql);
        $stmt->bind_param("sssssi", $Staff, $TaskName, $Details, $AssignDate, $LastDate, $task_id);

        if ($stmt->execute()) {
            $success_message = "Task Updated Successfully.";
            // Refresh the task data after update
            $query = "SELECT * FROM staff_task WHERE task_id = ?";
            $stmt = $con->prepare($query);
            $stmt->bind_param("i", $task_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $task_data = $result->fetch_assoc();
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
                                                <h5 class="m-b-10 text-light">Edit Assigned Task</h5>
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
                                        
                                        <form action="" method="POST">
                                            <div class="form-group">
                                                <label class="form-label">Select Staff</label>
                                                <select class="form-control" name="Staff" required>
                                                    <option value="">Select Staff</option>
                                                    <?php 
                                                        $sql = "SELECT stuff_id, stuff_code, stuff_name FROM staff_list";
                                                        $result = $con->query($sql);
                                                        
                                                        while($row = $result->fetch_array()) {
                                                            $selected = ($row['stuff_id'] == $task_data['stuff_id']) ? 'selected' : '';
                                                            echo "<option value='".$row['stuff_id']."' $selected>".$row['stuff_code']." - ".$row['stuff_name']."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div> 
                                            
                                            <div class="form-group">
                                                <label class="form-label">Task Name</label>
                                                <input type="text" name="TaskName" class="form-control" 
                                                    placeholder="Task Name" 
                                                    value="<?php echo htmlspecialchars($task_data['task_name']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Short Details</label>
                                                <textarea name="Details" class="form-control" 
                                                    placeholder="Type Here..."><?php 
                                                    echo htmlspecialchars($task_data['task_details']); 
                                                ?></textarea>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Assign Date</label>
                                                <input type="date" name="AssignDate" class="form-control" 
                                                    value="<?php echo htmlspecialchars($task_data['assign_date']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Deadline/Last Date</label>
                                                <input type="date" name="LastDate" class="form-control" 
                                                    value="<?php echo htmlspecialchars($task_data['last_date']); ?>" required>
                                            </div>
                                            
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2">Update</button>
                                                <a href="assign-task-list" class="btn btn-light">Back to List</a>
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