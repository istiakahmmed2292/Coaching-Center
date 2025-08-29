<?php include 'header-link.php' ?>

<?php 
// Initialize variables
$error_message = "";
$success_message = '';

// Get category ID from URL
$category_id = isset($_GET['id']) ? $_GET['id'] : null;

// Fetch existing category data
$category_data = null;
if ($category_id) {
    $query = "SELECT * FROM exp_category WHERE exp_cat_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $category_data = $result->fetch_assoc();
    $stmt->close();
    
    if (!$category_data) {
        header("Location: expense-category-list");
        exit();
    }
} else {
    header("Location: expense-category-list");
    exit();
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $CatTitle = $_POST['CatTitle'];
    
    // Check if category title is not empty
    if (empty($CatTitle)) {
        $error_message = "Category title cannot be empty!";
    } else {
        // Update the category data in the database
        $updateSql = "UPDATE exp_category SET exp_cat_name = ? WHERE exp_cat_id = ?";
        
        $stmt = $con->prepare($updateSql);
        $stmt->bind_param("si", $CatTitle, $category_id);

        if ($stmt->execute()) {
            $success_message = "Category Updated Successfully.";
            // Refresh the category data after update
            $query = "SELECT * FROM exp_category WHERE exp_cat_id = ?";
            $stmt = $con->prepare($query);
            $stmt->bind_param("i", $category_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $category_data = $result->fetch_assoc();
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
                                                <h5 class="m-b-10 text-light">Edit Expense Category</h5>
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
                                        <h5>Category Details</h5>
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
                                                <label class="form-label">Category Title</label>
                                                <input type="text" name="CatTitle" id="CatTitle" class="form-control" 
                                                    placeholder="Category Title" value="<?php echo htmlspecialchars($category_data['exp_cat_name']); ?>" required>
                                            </div>
                                            
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2">Update</button>
                                                <a href="expense-category-list" class="btn btn-light">Back to List</a>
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