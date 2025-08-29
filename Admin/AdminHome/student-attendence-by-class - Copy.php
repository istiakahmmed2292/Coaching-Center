    
	<?php include 'header-link.php' ?>
    <?php

		if (isset($_GET['id'])) {
            $id = $_GET['id'];
			$sql = "SELECT * FROM student_list
				LEFT JOIN class_section on class_section.class_id=student_list.stu_class
			    WHERE student_list.stu_class=$id ORDER BY stu_id DESC ";
		
			$result = $con->query($sql);
		} else {
            $error_message = "Invalid ID.";
        }
		
        $sl=0;

        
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
                                                <h5 class="m-b-10 text-light"> Student Attendence </h5>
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
                                        <h5> <a href="attendance-report" class="btn btn-primary" ><span class="pcoded-micon"><i	class="feather icon-file-text"></i></span> Report </a> </h5>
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
																
																
																 <td>
																	<checkbox></checkbox>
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
														<th> Class & Section </th>
														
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

i have created a db table name 'daily_attendance' which have following columns or fields (da_id(auto increment id),stu_id(storing student id),attend_date(storing current date/attendance date),attend_status(attendance status "Present"/"Absent"),class(storing class id of the student),absense_note(if any student absent, then put note here) )

but i can't figure out how to transform this page for taking attendance. like, teacher will just click the button