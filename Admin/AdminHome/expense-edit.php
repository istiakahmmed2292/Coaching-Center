<?php include 'header-link.php' ?>

<?php 
// Initialize variables
$error_message = "";
$success_message = '';

// Get expense ID from URL
$expense_id = isset($_GET['id']) ? $_GET['id'] : null;

// Fetch existing expense data
$expense_data = null;
if ($expense_id) {
    $query = "SELECT * FROM expense WHERE exp_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $expense_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $expense_data = $result->fetch_assoc();
    $stmt->close();
    
    if (!$expense_data) {
        header("Location: expense-list");
        exit();
    }
} else {
    header("Location: expense-list");
    exit();
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Category = $_POST['Category'];
    $Memo = $_POST['Memo'];
    $Expenditure = $_POST['Expenditure'];
    $Details = $_POST['Details'];
    $Amount = $_POST['Amount'];
    $Reference = $_POST['Reference'];
    $Date = $_POST['Date'];
    
    // Validate amount is numeric
    if (!is_numeric($Amount)) {
        $error_message = "Amount must be a numeric value!";
    } else {
        // Update the expense data in the database
        $updateSql = "UPDATE expense SET 
                        cat_id = ?,
                        memo_no = ?,
                        exp_name = ?,
                        exp_details = ?,
                        exp_amount = ?,
                        exp_reference = ?,
                        exp_date = ?
                      WHERE exp_id = ?";
        
        $stmt = $con->prepare($updateSql);
        $stmt->bind_param("sssssssi", $Category, $Memo, $Expenditure, $Details, $Amount, $Reference, $Date, $expense_id);

        if ($stmt->execute()) {
            $success_message = "Expense Updated Successfully.";
            // Refresh the expense data after update
            $query = "SELECT * FROM expense WHERE exp_id = ?";
            $stmt = $con->prepare($query);
            $stmt->bind_param("i", $expense_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $expense_data = $result->fetch_assoc();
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
                                                <h5 class="m-b-10 text-light">Edit Expense/Cost</h5>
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
                                        <h5>Expense Details</h5>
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
                                                <label class="form-label">Select Category</label>
                                                <select class="form-control" name="Category" required>
                                                    <option value="">Select Expense Category</option>
                                                    <?php 
                                                        $sql = "SELECT exp_cat_id, exp_cat_name FROM exp_category";
                                                        $result = $con->query($sql);
                                                        
                                                        while($row = $result->fetch_array()) {
                                                            $selected = ($row['exp_cat_id'] == $expense_data['cat_id']) ? 'selected' : '';
                                                            echo "<option value='".$row['exp_cat_id']."' $selected>".$row['exp_cat_name']."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div> 
                                            
                                            <div class="form-group">
                                                <label class="form-label">Cash Memo/ Money Receipt No</label>
                                                <input type="text" name="Memo" id="Memo" class="form-control" 
                                                    placeholder="Cash Memo/ Money Receipt No" 
                                                    value="<?php echo htmlspecialchars($expense_data['memo_no']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Expenditure</label>
                                                <input type="text" name="Expenditure" id="Expenditure" class="form-control" 
                                                    placeholder="Expenditure" 
                                                    value="<?php echo htmlspecialchars($expense_data['exp_name']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Short Details</label>
                                                <textarea name="Details" id="Details" class="form-control"><?php 
                                                    echo htmlspecialchars($expense_data['exp_details']); 
                                                ?></textarea>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Total Amount</label>
                                                <input type="text" name="Amount" id="Amount" class="form-control" 
                                                    placeholder="Total Amount" 
                                                    value="<?php echo htmlspecialchars($expense_data['exp_amount']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Reference</label>
                                                <input type="text" name="Reference" id="Reference" class="form-control" 
                                                    placeholder="Reference" 
                                                    value="<?php echo htmlspecialchars($expense_data['exp_reference']); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Entry Date</label>
                                                <input type="date" name="Date" id="Date" class="form-control" 
                                                    value="<?php echo htmlspecialchars($expense_data['exp_date']); ?>" required>
                                            </div>
                                            
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2">Update</button>
                                                <a href="expense-list" class="btn btn-light">Back to List</a>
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