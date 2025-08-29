	<?php include 'header-link.php' ?>

    <?php 
        // Check if the form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $Category = $_POST['Category'];
            $Memo = $_POST['Memo'];
            $Expenditure = $_POST['Expenditure'];
            $Details = $_POST['Details'];
            $Ammount = $_POST['Ammount'];
            $Reference = $_POST['Reference'];
            $Date = $_POST['Date'];
           
            


            // Insert the new offer data into the database
            $insertSql = "INSERT INTO expense (cat_id,memo_no,exp_name,exp_details,exp_amount,exp_reference,exp_date) 
                                                VALUES (?,?,?,?,?,?,?)";
            
            $stmt = $con->prepare($insertSql);
            $stmt->bind_param("sssssss", $Category,$Memo,$Expenditure,$Details,$Ammount,$Reference,$Date);

            if ($stmt->execute()) {
                $success_message = "New Info Added Successfully.";
            } else {
                $error_message = "Error: " . $stmt->error;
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
                                                    <h5 class="m-b-10 text-light">  Add New Expense/Cost   </h5>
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
                                        <h5> Expense Details </h5>
                                        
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
                                                <label class="form-label"> Select Category </label>
                                                <select class="form-control select-search" name="Category" required>
                                                        <option value="#"> Select Expense Category </option>
                                                            <?php 
																$sql = "SELECT exp_cat_id ,exp_cat_name FROM exp_category";
																	$result = $con->query($sql);

																	while($row = $result->fetch_array()) {
																		echo "<option value='".$row[0]."'>".$row[1]."</option>";
																	} 
															?>
                                                </select>
                                            </div> 
											
											<div class="form-group">
												<label class="form-label"> Cash Memo/ Money Recipt No </label>
												<input type="text" name="Memo" id="Memo" class="form-control" placeholder="Cash Memo/ Money Recipt No" required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Expenditure </label>
												<input type="text" name="Expenditure" id="Expenditure" class="form-control" placeholder="Expenditure"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Short Details </label>
												<textarea type="text" name="Details" id="Details" class="form-control"> Type Here... </textarea>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Total Amount </label>
												<input type="text" name="Ammount" id="Ammount" class="form-control" placeholder="Total Ammount"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Reference </label>
												<input type="text" name="Reference" id="Reference" class="form-control" placeholder="Reference"  required>
											</div>
											
											<div class="form-group">
												<label class="form-label"> Entry Date </label>
												<input type="date" name="Date" id="Date" value="<?php echo date('Y-m-d')?>" class="form-control" required>
											</div>
											
											<div class="card-footer">
												<button type="submit" class="btn btn-primary me-2">Submit</button>
												<a href="expense-list" class="btn btn-light"> View </a>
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
