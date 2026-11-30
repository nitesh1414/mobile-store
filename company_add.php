
<?php
require_once("sidebar.php");

		if(isset($_POST['add']))

            {
			
			$company=mysql_real_escape_string($_POST['company']);
			$details=mysql_real_escape_string($_POST['details']);
			$count = $db->countOf("company_details", "name='$company'");
		if($count==1)
			{
		$error="Duplicate Entry. Please Verify";
			}
			else
			{
				
			if($db->query("insert into company_details(name,details) values('$company','$details')"))
			$msg="[ $company ] company Added !" ;
			else
			$error="Problem in Adding !" ;
			
			}
			
			
			}
				if(isset($_POST['update']))
			{
				 $edit1=mysql_query("update  company_details set name='".$_POST['company']."',details='".$_POST['details']."'  where id='".$_GET['id1']."' ");
			  
				 
			}	
if(isset($_GET['id1']))
			 { 
			 $get=$_GET['id1'];
			//print_r($get); 
			$edit= mysql_fetch_assoc(mysql_query("select * from  company_details  where id='$get' "));
		//	print_r($edit); 
			  }			

?>
        <!--PAGE CONTENT -->
        <div id="content">
             
            <div class="inner" style="min-height: 700px;">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Add Accessories Company </h1>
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
                  
                  <table width="400" align="center" cellspacing="0" cellpadding="10">
                    
                   
                    <tr height="40px">
                      <td ><label>Company Name :-</label></td>
                      <td ><input name="company" type="text" value="<?php echo (isset($edit['name']))?$edit['name']:'';?>" class="form-control" placeholder="Company Name" /></td>
					 </tr>
					   <tr height="40px">
                      <td ><label>Company Detail :-</label></td>
                      <td ><input name="details" type="text" value="<?php echo (isset($edit['details']))?$edit['details']:'';?>" class="form-control" placeholder="Company Detail" /></td>
					 </tr>
					 <tr height="30px">
                      <td colspan="2" align="center"> 
					 <?php if(isset($_GET['id1'])) {?>
					  <input type="submit" name="update" value="Update"  class="btn btn-primary dropdown-toggle"/> 
					  <?php } else{?>
					  <input type="submit" name="add" value="Add"  class="btn btn-primary dropdown-toggle"/>  <?php }?>
					  </td>               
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
                               <label class="text-center"> <h5 class="text-center">View Company Details</h5></label>
                                <div class="toolbar">
                                    <div class="btn-group">
                                        <a href="#sortableTable" data-toggle="collapse" class="btn btn-default btn-sm accordion-toggle minimize-box">
                                            <i class="icon-chevron-up"></i>
                                        </a>
                                    </div>
                                </div>
                            </header>
                            <div id="sortableTable" class="body collapse in">
                                <table class="table table-bordered sortableTable responsive-table table-striped table-hover" style="width:550px" align="center" >
                                    <thead>
                                        <tr>
                                            <th width="10%">Sr No<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                            <th>Type<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th>Detail<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
                                            <th width="10%">Delete<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th width="10%">Edit<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th><?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
										<?php $cat=mysql_query("select * from company_details");
										$sr =1;
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td><?php echo $sr; ?></td>
                                            <td><?php echo $row['name']; ?></td>
											<td><?php echo $row['details']; ?></td>
											 <?php if($_SESSION['auth']['role']=='admin' ) { ?>
                                            <td><a onclick="return confirm('Do You really want to delete?')" href="delete.php?id=<?php echo $row['id']; ?>&table=company_details&return=company_add.php"><img src="assets/img/delete.png"  alt="delete"></a></td>
											
											  <td><a   href="category_add.php?id1=<?php echo $row['id'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>
											   <?php } ?>
                                        </tr>
									<?php $sr++ ; } ?>
                                       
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
