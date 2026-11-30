<?php
require_once("sidebar.php");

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
	$cat=mysql_query("select * from  total_trans ORDER BY id DESC limit $from , $rpp  ");
	//$result=mysql_query("SELECT * FROM voucher limit $from , $rpp  ");
	$total_record=mysql_result(mysql_query("select count(*) from total_trans"),0);
	//echo $total_record;
	$total_pages=ceil($total_record/$rpp);

?>
        <!--END MENU SECTION -->


        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2> Total Transaction </h2>
						</div>
                </div>

                <hr />


                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h3 class="text-center"><b>Transaction Details</b></h3>
                            
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="">
                                    <thead>
                                        <tr>
											<th width="8%">Bill No</th>
                                            <th width="14%">Date</th>
                                            <th width="10%" style="text-align:right">Credit&nbsp;&nbsp;</th>
											<th width="10%" style="text-align:right">Debit&nbsp;&nbsp;</th>
											<th width="12%" style="text-align:right">A/C Balance&nbsp;&nbsp;</th>
											<th>Narration</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row=mysql_fetch_assoc($cat)) { ?>

                                      <tr>
										<td align="center"><?php  if($row['type']=='entry') { ?><a href="purchase_detail.php?tid=<?php echo $row['bill_no']; ?>" style="text-decoration:none"><?php echo $row['bill_no']; ?></a><?php } ?>
									<?php if($row['type']=='sales') { ?><a href="sales_detail.php?tid=<?php echo $row['bill_no']; ?>" style="text-decoration:none"><?php echo $row['bill_no']; ?></a><?php } ?>
					
										</td>
											<td><?php $selected_date=$row['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></td>
								
										<td style="text-align:right"><?php if($row['type']=='sales' ) { echo $row['payment']; } else {  } ?></td>
										<td style="text-align:right"><?php if($row['type']=='entry' ) { echo $row['payment']; } else {  } ?></td>
										<td style="text-align:right"><?php echo $row['bank_balance'];?></td>
								
											<td><?php if($row['type']=='entry') { echo "Cash Paid To  ";
				$id1=$row['supplier']; 
												$p=mysql_query("select * from supplier_details where id=$id1");
												$p1=mysql_fetch_assoc($p);
												echo $p1['supplier_name'];} 
									if($row['type']=='sales') { echo "Cash Deposit By ";
				echo $row['customer'];} if($row['cq_no']!=''){echo "<br>Cheque No-"." ".$row['cq_no'];}
				if($row['mode']=='credit'){echo "<br>Payment By Credit Card";} 
				if($row['detail']!=''){ echo "<br>".$row['detail'];} ?></td>
											
											
                                        </tr>
									<?php  } ?>
									<tr style="height:30px">
				<td colspan="6" align="right">
					<?php 
						for($i=1; $i<=$total_pages; $i++)
						{
							if($i==$page)
							{
								echo $i."&nbsp;";
							}
							else
							{
								echo "<a href='all_transaction.php?page=$i'>" .$i. " </a>&nbsp; " ;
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
