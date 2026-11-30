<?php
require_once("sidebar.php");

if($_GET['p_id'])
{  $id=$_GET['p_id'];
	$p=mysql_query("select * from product_details where id=$id");
	$p1=mysql_fetch_assoc($p);
	$p_name= $p1['name']; 
	
}
?>
        <!--END MENU SECTION -->


        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2>Mobile Products Quantity Detail </h2>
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
                                <table class="table table-striped table-bordered table-hover" >
                                    <thead>
                                        <tr>
                                            <th >Model No</th>
                                             <th >Quantity</th>
											<th >Mrp</th>
											<th >Purchase Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
						  $c= mysql_query("Select distinct(model_no) from stock_entries where product_id='$id' and status='0' ")  ;
						while($row1=mysql_fetch_assoc($c)) {
						//print_r($row1);
						
							 $row=mysql_fetch_array(mysql_query("Select * from stock_entries where model_no='".$row1['model_no']."' and mrp!='' and status='0'")) ; ?>

                                        <tr>
											<td><a href="quantity_detail.php?model_no=<?php echo $row['model_no'];  ?>&p_id=<?php echo $id;  ?>"><?php 
											 $row2=mysql_fetch_assoc(mysql_query("Select * from company_model where id ='".$row1['model_no']."' ")) ;
											echo $row2['model']; ?></a></td> 
											<td><?php   $quant=mysql_result(mysql_query("Select count(id) from stock_entries where model_no='".$row1['model_no']."' and status='0'"),0) ;
											
											echo $quant ; ?></td>
											<td><?php  
											 echo $row['mrp']; ?></td>
											<td><?php echo $row['total']; ?> </td>
								 </tr>
									<?php    }?>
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
