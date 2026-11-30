
<?php
require_once("sidebar.php");

		if(isset($_POST['add']))

            {
			
			$gst=mysql_real_escape_string($_POST['gst']);
			 
				
			if($db->query("insert into mobile_gst(gst ) values('$gst' )"))
			$msg="[ $gst ] GST % Added !" ;
			else
			$error="Problem in Adding !" ;
			
			 
			
			}
	if(isset($_POST['update']))
			{
				 $edit1=mysql_query("update mobile_gst set gst='".$_POST['gst']."' where id='".$_GET['id1']."' ");
			  
				 
			}	
if(isset($_GET['id1']))
			 { 
			 $get=$_GET['id1'];
			//print_r($get); 
			$edit= mysql_fetch_assoc(mysql_query("select * from  mobile_gst where id='$get' "));
		//	print_r($edit); 
			  }						
?>
        <!--PAGE CONTENT -->
        <div id="content">
             
            <div class="inner" style="min-height: 700px;">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Add Mobile GST </h1>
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
                      <td ><label>GST % :-</label></td>
                      <td ><input name="gst" value="<?php echo (isset($edit['gst']))?$edit['gst']:'';?>" type="text" class="form-control" placeholder="GST" /></td>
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
                               <label class="text-center"> <h5 class="text-center">View Mobile GST</h5></label>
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
                                            <th>GST<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											 
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
                                            <th width="8%">Delete<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th width="8%">Edit<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th><?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
										<?php $cat=mysql_query("select * from mobile_gst");
										$sr =1;
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td><?php echo $sr; ?></td>
                                            <td><?php echo $row['gst']; ?></td>
											 
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
                                            <td><a onclick="return confirm('Do You really want to delete?')" href="delete.php?id=<?php echo $row['id']; ?>&table=mobile_gst&return=gst_mobile.php"><img src="assets/img/delete.png"  alt="delete"></a></td>
											
											  <td><a   href="gst_mobile.php?id1=<?php echo $row['id'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>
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
