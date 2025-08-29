    
	<?php include 'header-link.php' ?>
    <?php

        $sql = "SELECT * FROM invoice_info ORDER BY org_id DESC ";
        $result = $con->query($sql);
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
                                                <h5 class="m-b-10 text-light"> Invoice Info </h5>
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
                                       
                                    </div>
                                    <div class="card-body">
                                        <div class="dt-responsive table-responsive">
                                            <table id="order-table" class="table table-striped table-bordered nowrap text-center">
                                                <thead>
                                                    <tr>
														<th>#</th>
														<th>Title/Name</th>
                                                        <th>Address</th>
                                                        <th>Mobile</th>
														<th>Email</th>
														<th>Receipt Title</th>
														<th>Logo</th>
														<th>Remarks</th>
														<th> Action </th>
													</tr>
                                                </thead>
                                                <tbody>
													<?php if ($result->num_rows > 0): ?>
														<?php while($row = $result->fetch_assoc()): ?>
															<tr>
																<th scope="row"><?php  echo ++$sl ?></th>
																
                                                                <td><?php echo $row['org_name']; ?></td>
                                                                <td><?php echo $row['org_address']; ?></td>
                                                                <td><?php echo $row['org_mobile']; ?></td>
                                                                <td><?php echo $row['org_email']; ?></td>
                                                                <td><?php echo $row['org_inv_name']; ?></td>

                                                                <td><img src="../uploads/<?php echo $row['org_logo']; ?>" alt="Org Logo" height="50px" width="90px"></td>


                                                                <td><textarea id="" cols="40" rows="1"><?php echo $row['org_remarks']; ?></textarea>
																</td>

																
																<td>
																	<a class="btn-sm btn-success mx-3" href="invoice-info-edit?id=<?php echo $row['org_id']; ?>"> <i
                                                                    class="feather icon-edit"></i> </a>
																	
																</td> 
															</tr>
														<?php endwhile; ?>
													<?php else: ?>
														<tr><td colspan="8">No records found.</td></tr>
													<?php endif; ?>
												</tbody>
                                                <thead>
                                                    <tr>
														<th>#</th>
														<th>Title/Name</th>
                                                        <th>Address</th>
                                                        <th>Mobile</th>
														<th>Email</th>
														<th>Receipt Title</th>
														<th>Logo</th>
														<th>Remarks</th>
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

