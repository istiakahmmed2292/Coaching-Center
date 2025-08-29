<?php include 'header-link-report.php';?>

<center> <?php
				/*  
				   $pq=mysqli_query($con,"select * from stuff left join `user` on user.userid=stuff.userid where stuff.userid='".$_SESSION['id']."'");
				   while($pqrow=mysqli_fetch_array($pq)){
				?>
				 <span style="font-size:21;font-weight:bold;">
			  <?php echo $pqrow['business_name']; ?>
				 </span> 
	<?php } */?> <br>
	
	
	<span style="font-size:19;">
   <b>  Fees Collection Class/Month </b><br>
  
 
				   <?php /*
				   $CatId = $_POST['CatId'];
				   $pq=mysqli_query($con,"select distinct ast_id,ast_name from asset_cat  where ast_id = '$CatId' ");
				   while($pqrow=mysqli_fetch_array($pq)){*/
				?>
			    <b> Category Name : </b> <?php //echo $pqrow['ast_name']; ?>
				  
				   <?php /* }*/?>
	 </span> 			   
				   <br>
	<span style="font-size:18;">
Date : <?php echo date("d-F-Y") ;?> |
Time : <?php date_default_timezone_set("Asia/Dhaka"); echo  date("h:i:sa");?>
 </span> 
 </center> 
<br>  

<?php 
 
if (isset($_POST['getCollReport'])) {
    
	 $Class = $_POST['Class'];
	 $Year = $_POST['Year'];
	 $Month = $_POST['Month'];

	$sql = "SELECT * from fees_collect                             
 		  left join student_list on student_list.stu_id=fees_collect.stu_id
 		  left join payment_method on payment_method.mtd_id=fees_collect.paym_method
	      where  class='$Class' AND  year='$Year' AND month='$Month'";
	$query = $con->query($sql);

	$table = '
	<table border="1" cellspacing="0" cellpadding="0" class="table-bordered text-center" style="width:100%;">
		<tr>
							<th>SL</th>
							<th>Student ID</th>
							<th>Student Name</th>
							<th>Guardian</th>
							<th>Contact/SMS No.</th>
							<th>Monthly Fees</th>
							<th>Stipend/Discount</th>
							<th>Total Paid</th>
							<th>Payment Date</th>
							<th>Payment Type</th>
							
							
		</tr>

		<tr>';
		
		$sl=0;	
		$MonthlyFees=0;	
		$Discount=0;	
		$TotalPaid=0;	
		
		while ($result = $query->fetch_assoc()) {
			$table .= '<tr>
				<td><center>'.++$sl.'</center></td>				
				<td><center>'.$result['stu_code'].'</center></td>
				<td><center>'.$result['stu_name'].'</center></td>
				<td><center>'.$result['father_name'].'</center></td>
				<td><center>'.$result['mobile_no'].'</center></td>
				<td><center>'.$result['init_fees'].'</center></td> 
				<td><center>'.$result['fee_discount'].'</center></td> 
				<td><center>'.$result['total_collc_fees'].'</center></td> 
				<td><center>'.date("d-M-Y", strtotime($result['fees_entry_date'])).'</center></td>
				<td><center>'.$result['mtd_name'].'</center></td> 
			</tr>';	
			
			$MonthlyFees+= $result['init_fees'];
			$Discount+= $result['fee_discount'];
			$TotalPaid+= $result['total_collc_fees'];
		}
		$table .= '
		</tr>
		
        <tr>
			<td colspan="5" style="text-align:right; "><b> Total = </b></td>
			<td><center><b> '.$MonthlyFees.'</b></center></td>
			
			<td><center><b> '.$Discount.'</b></center></td>
			<td><center><b> '.$TotalPaid.'</b></center></td>
			<td></td>
			<td></td>
		</tr>
		
	</table>
	';	

	echo $table;
}
?>


</button>
 
</body>
</html>
