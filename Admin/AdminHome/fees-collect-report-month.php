<?php include 'header-link.php' ?>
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
                                                <h5 class="m-b-10 text-light"> Fees Collection Report</h5>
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
                                        <h5>Fees Collection Report - Class/Month </h5>
                                    </div>
                                    <div class="card-body">
                                        <form action="fees-collect-report-month-result.php" method="POST">
										
                                            <div class="form-group">
                                                <label class="form-label"> Select Class & Section </label>
                                                <select class="form-control" name="Class" id="exampleFormControlSelect1" required>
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
                                                <label class="form-label">Select Year</label>
                                                <select class="form-control" name="Year" id="Year" required>
                                                    <option value="#">Select Year</option>
                                                    <?php 
                                                        $sql = "SELECT year_id, year_name FROM year_list ORDER BY year_id DESC";
                                                        $result = $con->query($sql);
                                                        while($row = $result->fetch_array()) {
                                                            echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Select Month</label>
                                                <select class="form-control" name="Month" id="Month" required>
                                                    <option value="#">Select Month</option>
                                                    <?php 
                                                        $sql = "SELECT mnth_id, month_name FROM month_list";
                                                        $result = $con->query($sql);
                                                        while($row = $result->fetch_array()) {
                                                            echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div>
											
											
                                            <div class="card-footer">
                                                <button type="submit" name="getCollReport" class="btn btn-primary me-2">Generate Report</button>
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