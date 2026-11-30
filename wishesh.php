
<?php
require_once("sidebar.php");

		if(isset($_POST['add']))

            {
			
			$name=mysql_real_escape_string($_POST['name']);
			
			$count = $db->countOf("wishesh", "id");
		if($count==0)
			{
			if($db->query("insert into wishesh(wishesh) values('$name')"))
			$msg=" Wishesh Added !" ;
			else
			$error="Problem in Adding !" ;
			}
			else
			{
			$edit1=mysql_query("update  wishesh set wishesh='".$_POST['name']."' ");
			} }	
?>
        <!--PAGE CONTENT -->
        <div id="content">
             
            <div class="inner" style="min-height: 700px;">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Add Wishesh </h1>
                    </div>
                </div>
                  <hr />
				  
				  <?php if(isset($error)) { ?>
                    <p class="alert alert-danger text-center">
                    <?php echo $error; ?>
                </p>
                    <?php } ?>
					
					<?php if(isset($msg))  { ?>
                    <p class="text-center alert alert-success" >
                    <?php echo $msg;  ?>
                </p>
                    <?php } ?>
				  
				  
				  <form name="form1" method="post" id="form1" action="">
                  
                  <table width="600" align="center" cellspacing="0" cellpadding="2">
                    
                   
                    <tr height="40px">
                      <td ><label>Wishesh :-</label></td>
                      <td width="500px"><input name="name" type="text" value="<?php echo (isset($edit['name']))?$edit['name']:'';?>"
					  class="form-control" placeholder="Wishesh Update" /></td>
					 </tr>
					 <tr height="30px">
                      <td colspan="2" align="center">  
					 <input type="submit" name="add" value="Add"  class="btn btn-primary dropdown-toggle"/> </td>               
					</tr>
                  </table>
                </form>
				  
                 <br><br><hr><br>
              
                   <!-- CHART & CHAT  SECTION -->
                 

                
                 <!--TABLE, PANEL, ACCORDION AND MODAL  -->
                          <div class="row" width="300px" align="center">
                    <div class="col-lg-12">
                        <div class="box" >
                            <header>
                               <label class="text-center"> <h5 class="text-center">Current Wishesh</h5></label>
                                <div class="toolbar">
                                    <div class="btn-group">
                                        <a href="#sortableTable" data-toggle="collapse" class="btn btn-default btn-sm accordion-toggle minimize-box">
                                            <i class="icon-chevron-up"></i>
                                        </a>
                                    </div>
                                </div>
                            </header>
                            <div id="sortableTable" class="body collapse in">
                                <table class="table table-bordered sortableTable responsive-table table-striped table-hover" style="width:500px" align="center" >
                                    <thead>
                                        <tr>
                                            <th>Wishesh<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											
                                        </tr>
                                    </thead>
                                    <tbody>
										<?php $cat=mysql_query("select * from wishesh");
										
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td><?php echo $row['wishesh']; ?></td>
                                           
                                        </tr>
									<?php  } ?>
                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>
                       
                    </div>

                </div>
                 <!--TABLE, PANEL, ACCORDION AND MODAL  -->

                
            </div>

        </div>
        <!--END PAGE CONTENT -->

        
         <!-- END RIGHT STRIP  SECTION -->
    </div>

    <!--END MAIN WRAPPER -->

    <!-- FOOTER -->
    <?php require_once('footer.php'); ?>
    <!-- END PAGE LEVEL SCRIPTS -->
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

</body>

    <!-- END BODY -->
</html>
