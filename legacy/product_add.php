
<?php
require_once("sidebar.php");

		if(isset($_POST['add']))

            {
			
			$product=mysql_real_escape_string($_POST['product']);
			//$category=mysql_real_escape_string($_POST['category']);
			$description=mysql_real_escape_string($_POST['description']);
			$s_address=mysql_real_escape_string($_POST['s_address']);
			$s_no1=mysql_real_escape_string($_POST['s_no1']);
			$s_no2=mysql_real_escape_string($_POST['s_no2']);

			
			$count = $db->countOf("product_details", "name='$product'");
		if($count==1)
			{
		$error="Dublicat Entry. Please Verify";
			}
			else
			{
				
			if($db->query("insert into product_details(name,description,s_address,s_no1,s_no2) values('$product','$description','$s_address','$s_no1','$s_no2')"))
			$msg="[ $product ] Product Added !" ;
			else
			$error="Problem in Adding !" ;
			
			}
			
			
			}
	if(isset($_POST['update']))
			{
				 $edit1=mysql_query("update  product_details set name='".$_POST['product']."',description='".$_POST['description']."',s_address='".$_POST['s_address']."',s_no1='".$_POST['s_no1']."',s_no2='".$_POST['s_no2']."'  where id='".$_GET['id1']."' ");
			  
				 
			}	
if(isset($_GET['id1']))
			 { 
			 $get=$_GET['id1'];
			//print_r($get); 
			$edit= mysql_fetch_assoc(mysql_query("select * from  product_details  where id='$get' "));
		//	print_r($edit); 
			  }						
?>
        <!--PAGE CONTENT -->
        <div id="content">
             
            <div class="inner" style="min-height: 700px;">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Add Mobile Company </h1>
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
                  
                  <table width="500" align="center" cellspacing="0" cellpadding="5">
                     
					 <tr >
                      <td ><label>Company Name :-</label></td>
                      <td ><input name="product" value="<?php echo (isset($edit['name']))?$edit['name']:'';?>" type="text" class="form-control" placeholder="Company Name" /></td>
					 </tr>
					 <tr >
                      <td ><label>Service Center Address :-</label></td>
                      <td ><textarea name="s_address"  type="text" class="form-control" ><?php echo (isset($edit['s_address']))?$edit['s_address']:'';?></textarea></td>
					 </tr>
					 <tr>
                      <td ><label>Service Center Contact 1 :-</label></td>
                      <td ><input name="s_no1" value="<?php echo (isset($edit['s_no1']))?$edit['s_no1']:'';?>" type="text" class="form-control" placeholder="Service Center Contact 1" /></td>
					 </tr>
					 <tr >
                      <td ><label>Service Center Contact 2 :-</label></td>
                      <td ><input name="s_no2" value="<?php echo (isset($edit['s_no2']))?$edit['s_no2']:'';?>" type="text" class="form-control" placeholder="Service Center Contact 2" /></td>
					 </tr>
                    <tr >
                      <td ><label>Description :-</label></td>
                      <td ><textarea name="description"    class="form-control"><?php echo (isset($edit['description']))?$edit['description']:'';?></textarea></td>
					 </tr>
					 <tr height="30px">
                      <td colspan="2" align="center"> 
					<?php if(isset($_GET['id1'])) {?>
					  <input type="submit" name="update" value="Update"  class="btn btn-primary dropdown-toggle"/> 
					  <?php } else{?><input type="submit" name="add" value="Add"  class="btn btn-primary dropdown-toggle"/>  <?php }?> </td>               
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
                               <label class="text-center"> <h5 class="text-center">View Mobile Company  Details</h5></label>
                                <div class="toolbar">
                                    <div class="btn-group">
                                        <a href="#sortableTable" data-toggle="collapse" class="btn btn-default btn-sm accordion-toggle minimize-box">
                                            <i class="icon-chevron-up"></i>
                                        </a>
                                    </div>
                                </div>
                            </header>
                            <div id="sortableTable" class="body collapse in">
                                <table class="table table-bordered sortableTable responsive-table table-striped table-hover" align="center" >
                                    <thead>
                                        <tr>
                                            <th width="8%">Sr No<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                            <th>Name<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th>Service Center Address<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th>Contact No<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th>Details<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
                                            <th width="8%">Delete<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th width="8%">Edit<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th><?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
										<?php $cat=mysql_query("select * from product_details");
										$sr =1;
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td><?php echo $sr; ?></td>
                                            <td><?php echo $row['name']; ?></td>
											<td><?php echo $row['s_address']; ?></td>
											<td><?php echo $row['s_no1']; if($row['s_no1']!=''){echo "<br>".$row['s_no2'];}?></td>
											<td><?php echo $row['description']; ?></td>
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
                                            <td><a onclick="return confirm('Do You really want to delete?')" href="delete.php?id=<?php echo $row['id']; ?>&table=product_details&return=product_add.php"><img src="assets/img/delete.png"  alt="delete"></a></td>
											
											  <td><a   href="product_add.php?id1=<?php echo $row['id'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>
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
         <!-- END RIGHT STRIP  SECTION -->
    </div> </div>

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
<script src="js/jquery.min.js" type="text/javascript"></script>
  <script src="js/chosen.jquery.js" type="text/javascript"></script>
  <script type="text/javascript">
    var config = {
      '.chosen-select'           : {},
      '.chosen-select-deselect'  : {allow_single_deselect:true},
      '.chosen-select-no-single' : {disable_search_threshold:10},
      '.chosen-select-no-results': {no_results_text:'Oops, nothing found!'},
      '.chosen-select-width'     : {width:"95%"}
    }
    for (var selector in config) {
      $(selector).chosen(config[selector]);
    }
  </script>
  
</body>

    <!-- END BODY -->
</html>
