    
	<?php include 'header-link.php' ?>
    <?php

        $sql = "SELECT * FROM pay_salary
				LEFT JOIN staff_list ON staff_list.stuff_id =pay_salary.stuff_id
				
				LEFT JOIN year_list ON year_list.year_id=pay_salary.year
				LEFT JOIN month_list ON month_list.mnth_id=pay_salary.month
			    ORDER BY ps_id  DESC ";

        $result = $con->query($sql);

        $sl=0;

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
            $delete_id = $_POST['delete_id'];
            $delete_sql = "DELETE FROM pay_salary WHERE ps_id  = ?";
            $stmt = $con->prepare($delete_sql);
            $stmt->bind_param("i", $delete_id);
            $stmt->execute();
            header("Location: salary-pay-history"); 
            exit();
    }
    ?>
	
	<?php include 'nav-bar.php' ?>

	
	<?php include 'header-top-chat.php' ?>
	
	
	
<!-- [ Main Content ] start -->
<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <!-- [ breadcrumb ] start -->
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <div class="alret bg-primary w-50 mx-auto text-center p-2">
                                                <h5 class="m-b-10 text-light"> Salary Pay History-Regular & Advance </h5>
                                            </div>
                                        </div>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->
                        <!-- [ Main Content ] start -->

                      
                        <div class="row">
                           
                            <!-- Default ordering table start -->
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5> <a href="pay-staff-salary" class="btn btn-primary" ><span class="pcoded-micon"><i	class="feather icon-plus-square"></i></span> Add New </a> </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="dt-responsive table-responsive">
                                            <table id="order-table" class="table table-striped table-bordered nowrap text-center">
                                                <thead>
                                                    <tr>
														<th>#</th>
														<th> ID </th>
														<th> Name </th>
														<th> Role </th>
														<th> Month-Year </th>
														<th> Salary Amount </th>
														<th> Bonus </th>
														<th> Total Paid </th>
														<th> Type </th>
														<th> Date </th>
														<th> Action </th>
													</tr>
                                                </thead>
                                                <tbody>
													<?php if ($result->num_rows > 0): ?>
														<?php while($row = $result->fetch_assoc()): ?>
															<tr>
																<th scope="row"><?php  echo ++$sl ?></th>
																<td><?php echo $row['stuff_code']; ?></td>
																<td><?php echo $row['stuff_name']; ?></td>
																<td><?php echo $row['stuff_role']; ?></td>
																<td><?php echo $row['month_name']; ?> - <?php echo $row['year_name']; ?></td>
																<td><?php echo $row['init_salary']; ?></td>
																<td><?php echo $row['bonus_salary']; ?></td>
																<td><?php echo $row['total_pay_sal']; ?></td>
																<td><?php echo $row['ps_status']; ?></td>
																<td><?php echo $row['sal_entry_date']; ?></td>
																
																 <td>
																	<a class="btn-sm btn-success mx-3" href="#?id=<?php echo $row['ps_id'];?>"> 
																	<i class="feather icon-edit"></i> </a>
																	<!--<form action="" method="POST" style="display:inline;">
																		<input type="hidden" name="delete_id" value="<?php echo $row['ps_id'];?>">
																		<button type="submit" class="btn-sm btn-danger" onclick="return confirm('Do You Want To Delete ?')"> <i
                                                                        class="feather icon-trash-2"></i> </button>
																	</form>-->
																</td> 
															</tr>
														<?php endwhile; ?>
													<?php else: ?>
														<tr><td colspan="7">No records found.</td></tr>
													<?php endif; ?>
												</tbody>
                                                <thead>
                                                    <tr>
														<th>#</th>
														<th> ID </th>
														<th> Name </th>
														<th> Role </th>
														<th> Month-Year </th>
														<th> Salary Amount </th>
														<th> Bonus </th>
														<th> Total Paid </th>
														<th> Type </th>
														<th> Date </th>
														<th> Action </th>
													</tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Default ordering table end -->
                            
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- [ Main Content ] end -->
	
	
	<?php include 'footer.php' ?>

