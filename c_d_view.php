<?php
require_once("sidebar.php");
?>
        <!--END MENU SECTION -->


        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2>Credit Debit Note </h2>
						</div>
                </div>

                <hr />
				

                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h3 class="text-center"><b>View Credit Debit Note</b></h3>
                            
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th width="10%">Sr No</th>
                                            <th>Date</th>
                                            <th>Person/Shop Name</th>
											<th>Contct No</th>
											<th >Product</th>
											<!--<th >Serial No</th>-->
											<th >Model No </th>
											<th >Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $cat=mysql_query("select * from c_d_note");
										$sr =1;
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td><?php echo $sr; ?></td>
											 <td><?php $selected_date=$row['date'];
												$selected_date=strtotime( $selected_date );
												$mysqldate = date( 'd-m-Y', $selected_date );
												echo $t_date=$mysqldate; ?></td>
                                            <td><?php echo $row['p_name'];?></td>
											<td><?php echo $row['contact'];?></td>
											<td><?php echo $product= $row['product_id']; 
											//$p=mysql_fetch_assoc(mysql_query("select * from product_details where name='$product'")); $p_id=$p['id']; ?></td>
											<!--<td><?php echo $row['serial_no']; ?></td>-->
											<td><?php echo $row['model_no']; ?></td>
											<td><?php if($row['status']!='balance'){ ?>Return <?php  
											$selected_date=$row['return_date'];
												$selected_date=strtotime( $selected_date );
												$mysqldate = date( 'd-m-Y', $selected_date );
												echo "<br>". $r_date=$mysqldate;} else { ?> <a href="c_d_return.php?id=<?php echo $row['id'];?>"> Balance </a><?php } ?></td> 
											
                                            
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
