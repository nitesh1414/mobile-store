<?php
require_once("sidebar.php");
$s=mysql_query("UPDATE stock_entries, stock_sales SET stock_entries.status =1 WHERE stock_entries.imei_1 = stock_sales.imei1");
?>
        <!--END MENU SECTION -->


        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2>Mobile Products </h2>
						</div>
                </div>

                <hr />
				

                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h3 class="text-center"><b>View Available Mobile Products</b></h3>
                            
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th width="10%">Sr No</th>
                                            <th>Name</th>
                                            <th>Category</th>
											<th width="10%">Quantity</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $cat=mysql_query("select * from stock_avail");
										$sr =1;
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td><?php echo $sr; ?></td>
                                            <td><a href="model_detail.php?p_id=<?php echo $row['product_id'];  ?>"><?php $id1=$row['product_id']; 
												$p=mysql_query("select * from product_details where id=$id1");
												$p1=mysql_fetch_assoc($p);
												echo $p1['name']; ?></a></td>
											<td><?php echo $id=$row['cat_id']; 
												/*$cat1=mysql_query("select * from category_details where id=$id");
												$cat2=mysql_fetch_assoc($cat1);
												echo $cat2['category_name']; */
											?></td>
											<td><?php 
											echo $count=mysql_result(mysql_query("Select count(*) from stock_entries where product_id='$id1' and status='0' "),0); ?></td>
                                            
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
