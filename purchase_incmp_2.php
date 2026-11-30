<?php
require_once("sidebar.php");

if(isset($_GET['delete']))
{
		$lid = $_GET['delete'];
		$s1 =mysql_query("select * FROM stock_entries WHERE billnumber ='$lid'");
			while($s3=mysql_fetch_array($s1))
			{
				$s2=$s3['total'];
				 $p_id=$s3['product_id'];
				 $cat=$s3['cat_id']; 
				$sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$p_id AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				  $quant=$quant - 1; 
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$p_id AND cat_id='$cat'");
				
			}
	 $dquery = "DELETE FROM stock_entries WHERE billnumber ='$lid'";
	
	$dresult = mysql_query($dquery);
	if($dresult)
	{
		$msg = "Deleted!";
	}
	else
	{
		$error = "Sorry Try Again!";
	}
	
}


$rpp=15;
	
	if(isset($_GET['page']))
	{
		$page=$_GET['page'];
	}
	else
	{
		$page=1;
	}
	 $from=$page * $rpp - $rpp ;
	$cat=mysql_query("select distinct(billnumber) from  stock_entries ORDER BY id DESC limit $from , $rpp  ");
	//$result=mysql_query("SELECT * FROM voucher limit $from , $rpp  ");
	  $total_record1=(mysql_query("select distinct(billnumber) from  stock_entries"));
	// $total_pages=$total_record1[0];
	$total_pages=ceil($total_record1/$rpp);

?>
        <!--END MENU SECTION -->


        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2> Purchase </h2>
						</div>
                </div>

                <hr />


                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h3 class="text-center"><b>Purchase Details</b></h3>
                            
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="">
                                    <thead>
                                        <tr>
											<th width="8%">Bill No</th>
                                            <th width="9%">Date</th>
                                            <th width="9%" style="text-align:right">Total</th>
											<th width="9%" style="text-align:right">Payment</th>
											<th width="9%" style="text-align:right">Balance</th>
											<th width="9%" style="text-align:right">Delete</th>
											<th width="9%" style="text-align:right">Add New Product</th>
											<th width="9%" style="text-align:center">Proceed for <br>Payment</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($rr=mysql_fetch_assoc($cat)) { 
										 $p_id=$rr['billnumber'];
										$row=mysql_fetch_assoc(mysql_query("select * from  stock_entries where billnumber='$p_id'"));
										$p_t=mysql_fetch_assoc(mysql_query("select * from  transactions where type='entry' AND bill_no='$p_id' "));
										 $total_record=mysql_result(mysql_query("select count(*) from transactions where type='entry' AND bill_no='$p_id'"),0);
										
										?>

                                      <tr>
										<td align="center"><a href="purchase_detail.php?tid=<?php echo $row['billnumber']; ?>" style="text-decoration:none"><?php echo $row['billnumber']; ?></a></td>
                                            <td><?php  $selected_date=$row['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></td>
											
											<td align="right"><?php if($total_record > 0){echo $p_t['ftotal'];}else{echo "--";}?></td>
											<td align="right"><?php  if($total_record > 0){echo $p_t['payment'];}else{echo "--";} ?></td>
											<td align="right"><?php  if($total_record > 0){echo $p_t['balance'];}else{echo "--";}?>
											<td align="right"><?php  if($total_record > 0){echo "--" ;}else{?> 
											<a onclick="return confirm('Do You really want to delete?')" href="purchase_incmp.php?delete=<?php echo $row['billnumber']; ?>"><img src="assets/img/delete.png"  alt="delete"></a>
											<?php }?> </td>
											<td align="right"><?php  if($total_record > 0){echo "--" ;}else{?> 
											<a href="purchase_add.php?bill=<?php echo $row['billnumber']; ?>"> Add New Product</a>
											<?php }?></td>
											<td align="right"><?php  if($total_record > 0){echo "--" ;}else{?> 
											<a href="p_add.php?bill=<?php echo $row['billnumber']; ?>"> payment</a>
											<?php }?></td>
											
                                        </tr>
									<?php  } ?>
									<tr style="height:30px">
				<td colspan="8" align="right">
					<?php 
						for($i=1; $i<=$total_pages; $i++)
						{
							if($i==$page)
							{
								echo $i."&nbsp;";
							}
							else
							{
								echo "<a href='purchase_incmp.php?page=$i'>" .$i. " </a>&nbsp; " ;
							}
							
						}
					?>
				</td>
			</tr>
                                    </tbody>
                                </table>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
           
       <!--END PAGE CONTENT -->


    </div></div></div>

     <!--END MAIN WRAPPER -->

   <!-- FOOTER -->
    <?php require_once('footer.php'); ?>
	<script src="assets/plugins/jquery-2.0.3.min.js"></script>
     <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    
    <script src="assets/plugins/dataTables/jquery.dataTables.js"></script>
    <script src="assets/plugins/dataTables/dataTables.bootstrap.js"></script>
     <script>
         $(document).ready(function () {
             $('#dataTables-example').dataTable();
         });
    </script>
    
   
    <script src="assets/plugins/flot/jquery.flot.js"></script>
    <script src="assets/plugins/flot/jquery.flot.resize.js"></script>
    <script src="assets/plugins/flot/jquery.flot.time.js"></script>
     <script  src="assets/plugins/flot/jquery.flot.stack.js"></script>
    <script src="assets/js/for_index.js"></script>
     <!-- END PAGE LEVEL SCRIPTS -->
</body>
     <!-- END BODY -->
</html>
