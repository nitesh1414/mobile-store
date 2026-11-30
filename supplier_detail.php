<?php
require_once("sidebar.php");
$id=$_GET['sid'];

?>
        <!--END MENU SECTION -->


        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2> Supplier Details </h2>
						</div>
                </div>

                <hr />


                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h3 class="text-center"><b>View Supplier Purchasing Details</b></h3>
                            
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover"  >
                                    <thead>
                                        <tr>
                                            <th width="8%">Bill No</th>
                                            <th width="11%">Date</th>
                                            <th>Supplier</th>
											<th width="10%" align="right">Total</th>
											<th width="10%" align="right">Payment</th>
											<th width="9%" align="right">Balance</th>
											<th width="9%">Add Payment</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $cat=mysql_query("select * from  transactions where type='entry' AND supplier='$id' order by date desc ");
										
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td align="center"><a href="purchase_detail.php?tid=<?php echo $row['bill_no']; ?>" style="text-decoration:none"><?php echo $row['bill_no']; ?></a></td>
                                            <td><?php $selected_date=$row['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></td>
											<td><?php $id1=$row['supplier']; 
												$p=mysql_query("select * from supplier_details where id=$id1");
												$p1=mysql_fetch_assoc($p);
												echo $p1['supplier_name']; ?></td>
											<td align="right"><?php echo $row['ftotal'];?></td>
											<td align="right"><?php echo $row['payment'];?></td>
											<td align="right"><?php echo $bal=$row['balance'];?></td>
											<?php if( $bal > 0) { ?>
								<td><a href="purchase_payments.php?eid=<?php echo $row['bill_no'];?>">Pay now</a></td>
							<?php } else { ?><td>Paid</td><?php } ?>
                                        </tr>
									<?php } ?>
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
