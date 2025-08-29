    
	<?php include 'header-link.php' ?>
    <?php

        $sql = "SELECT * FROM exam_fees_collect
				LEFT JOIN student_list ON student_list.stu_id =exam_fees_collect.stu_id
				LEFT JOIN class_section ON class_section.class_id=exam_fees_collect.class
				LEFT JOIN year_list ON year_list.year_id=exam_fees_collect.year
				LEFT JOIN month_list ON month_list.mnth_id=exam_fees_collect.month
				LEFT JOIN exam_list ON exam_list.exam_id=exam_fees_collect.exam_id
				
			    ORDER BY exam_fc_id  DESC ";

        $result = $con->query($sql);

        $sl=0;

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
            $delete_id = $_POST['delete_id'];
            $delete_sql = "DELETE FROM exam_fees_collect WHERE exam_fc_id  = ?";
            $stmt = $con->prepare($delete_sql);
            $stmt->bind_param("i", $delete_id);
            $stmt->execute();
            header("Location: session-fees-collection-list"); 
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
                                                <h5 class="m-b-10 text-light"> Exam Fees Collection List </h5>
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
                                        <h5> <a href="collect-exam-fees" class="btn btn-primary" ><span class="pcoded-micon"><i	class="feather icon-plus-square"></i></span> Add New </a> </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="dt-responsive table-responsive">
                                            <table id="order-table" class="table table-striped table-bordered nowrap text-center">
                                                <thead>
                                                    <tr>
														<th>#</th>
														<th> ID </th>
														<th> Name </th>
														<th> Class & Section </th>
														<th> Exam ID </th>
														<th> Month - Year </th>
														<th> Fees Amount </th>
														<th> Wavier/Discount </th>
														<th> Total Paid </th>
														<th> Date </th>
														<th> Action </th>
													</tr>
                                                </thead>
                                                <tbody>
													<?php if ($result->num_rows > 0): ?>
														<?php while($row = $result->fetch_assoc()): ?>
															<tr>
																<th scope="row"><?php  echo ++$sl ?></th>
																<td><?php echo $row['stu_code']; ?></td>
																<td><?php echo $row['stu_name']; ?></td>
																<td><?php echo $row['class_name']; ?></td>
																<td><?php echo $row['exam_name_id']; ?></td>
																<td><?php echo $row['month_name']; ?> - <?php echo $row['year_name']; ?></td>
																<td><?php echo $row['init_exam_fees']; ?></td>
																<td><?php echo $row['exam_fee_discount']; ?></td>
																<td><?php echo $row['total_exam_fees']; ?></td>
																<td><?php echo $row['exam_fees_entry_date']; ?></td>
																
																 <td>
																	<a class="btn-sm btn-success mx-3" href="#?id=<?php echo $row['exam_fc_id']; ?>"> <i
                                                                    class="feather icon-edit"></i> </a>
																	<!--<form action="" method="POST" style="display:inline;">
																		<input type="hidden" name="delete_id" value="<?php echo $row['exam_fc_id']; ?>">
																		<button type="submit" class="btn-sm btn-danger" onclick="return confirm('Do You Want To Delete ?')"> <i
                                                                        class="feather icon-trash-2"></i> </button>
																	</form>-->
																</td> 
															</tr>
														<?php endwhile; ?>
													<?php else: ?>
														<tr><td colspan="11">No records found.</td></tr>
													<?php endif; ?>
												</tbody>
                                                <thead>
                                                    <tr>
														<th>#</th>
														<th> ID </th>
														<th> Name </th>
														<th> Class & Section </th>
														<th> Exam ID </th>
														<th> Month-Year </th>
														<th> Fees Amount </th>
														<th> Wavier/Discount </th>
														<th> Total Paid </th>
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

