<?php
require_once("sidebar.php");

if(isset($_GET['delete']))
{
		 $lid = $_GET['delete'];
		 $id = $_GET['id']; 
		$cat=mysql_fetch_assoc(mysql_query("select * from  cmp_credit where id=$id"));
		$tot_pay=mysql_fetch_assoc(mysql_query("SELECT * FROM transactions WHERE bill_no='$lid' AND type='entry'"));
			  $new_bal=$tot_pay['balance'] + $cat['discount'];
			
		 $up=mysql_query("UPDATE transactions SET  balance='$new_bal' WHERE bill_no='$lid' AND type='entry'");
		
	 $dquery = "DELETE FROM cmp_credit WHERE id =$id ";
	
	$dresult = mysql_query($dquery);
}
?>
        <!--END MENU SECTION -->


        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2> Company Credit </h2>
						</div>
                </div>

                <hr />
				

                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h3 class="text-center"><b>View Company Credit</b></h3>
                            
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th width="15%">Bill No</th>
                                            <th width="10%">Date</th>
                                            <th width="10%">Credit Id</th>
											<th width="25%">Supplier Name</th>
											<th style="text-align:right" width="20%">Discount&nbsp;&nbsp;</th>
											<th width="7%">Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $cat=mysql_query("select * from  cmp_credit ORDER BY `cmp_credit`.`id` DESC");
										$sr =1;
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td><a href="purchase_detail.php?tid=<?php echo $row['bill_no']; ?>" style="text-decoration:none"><?php echo $row['bill_no']; ; ?></a></td>
                                            <td><?php $selected_date=$row['date'];
														$selected_date=strtotime( $selected_date );
														$mysqldate = date( 'd-m-Y', $selected_date );
														echo $t_date=$mysqldate; ?></td>
										<td><?php echo $row['credit_id']; ?></td>
											
										<td><?php  $id=$row['supplier_id']; 
												$cat1=mysql_query("select * from supplier_details where id=$id");
												$cat2=mysql_fetch_assoc($cat1);
												echo $cat2['supplier_name'];
											?></td>
										<td align="right"><?php echo $row['discount']; ?>&nbsp;&nbsp;</td>
                                         	<td><a onclick="return confirm('Do You really want to delete?')" href="cmp_credit_view.php?id=<?php echo $row['id']; ?>&delete=<?php echo $row['bill_no']; ?>"><img src="assets/img/delete.png"  alt="delete"></a> | <a   href="cmp_credit_edit.php?id=<?php echo $row['id'];?>&id1=<?php echo $row['bill_no'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>   
                                        </tr>
									<?php $sr++ ; } ?>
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
