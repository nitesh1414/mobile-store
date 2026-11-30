
<?php
require_once("sidebar.php");
if(isset($_GET['delete']))
{
		  
	 $dquery = "DELETE FROM scheme WHERE  id='".$_GET['delete']."'";
	
	$dresult = mysql_query($dquery);
	 
	
}

		if(isset($_POST['add']))

            {
			
			$selected_date=$_POST['date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$date=$mysqldate;
			  $details=mysql_real_escape_string($_POST['details']);
			 
				 
			if($db->query("insert into scheme(date,details) values('$date','$details')"))
			$msg="  Scheme Added !" ;
			else
			$error="Problem in Adding !" ;
			
			 
			
			}
			
if(isset($_POST['update']))
			{
				 $selected_date=$_POST['date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$date=$mysqldate;
			$edit1=mysql_query("update  scheme set date='$date',details='".$_POST['details']."'  where id='".$_GET['id1']."' ");
			  
				 
			}	
if(isset($_GET['id1']))
			 { 
			 $get=$_GET['id1'];
			//print_r($get); 
			   $POST1= mysql_fetch_assoc(mysql_query("select * from  scheme  where id='$get' "));
		 
			  }			
				
?>
       <link rel="stylesheet" href="jqueryui.css">
<script src="jquery.js"></script>
<script src="jqueryui.js"></script>
	<script>
	$("document").ready(function(){
	  $(function() {
					$( "#datepicker12" ).datepicker({
					  changeMonth: true,
					  changeYear: true,
					  numberOfMonths: 1,
					  showButtonPanel: true
					});
				});
				 
	 
});</script>

 <!--PAGE CONTENT -->
        <div id="content">
             
            <div class="inner" style="min-height: 700px;">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Add Scheme </h1>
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
                      <td ><label>  Date :-</label></td>
                      <td > <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="date" class="form-control" id="datepicker12" type="text"     value="<?php echo isset($POST1['date'])?$POST1['date']:date('m/d/Y'); ?>"/>
                             
                            </div></td>
					 </tr>
					 <tr> <td><div align="left"><strong> Details :</strong></div></td>
                      <td><textarea name="details" id="details" style="width:220px;height:50px" class="form-control"><?php   if(isset($POST1['details'])) { echo $POST1['details']; } ?></textarea></td>
					  </tr>
					 <tr height="30px">
                      <td colspan="2" align="center"> 
					 <?php if(isset($_GET['id1'])) {?>
					  <input type="submit" name="update" value="Update"  class="btn btn-primary dropdown-toggle"/> 
					  <?php } else{?>
					  <input type="submit" name="add" value="Add"  class="btn btn-primary dropdown-toggle"/> 
  <?php }?>					  </td>               
					</tr>
                  </table>
                </form>
				  
                 <hr> 
              
                   <!-- CHART & CHAT  SECTION -->
                 

                
                 <!--TABLE, PANEL, ACCORDION AND MODAL  -->
                       
				

                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h5 class="text-center"><b>  Scheme Details</b></h5>
                            
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th width="10%">Sr No</th>
                                            <th width="10%">Date</th>
                                            <th  >Details</th>
											 <th width="10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $cat=mysql_query("select * from scheme");
										$sr =1;
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td><?php echo $sr; ?></td>
                                            <td><?php  $selected_date=$row['date'];
											$selected_date=strtotime( $selected_date );
											$mysqldate = date( 'd-m-Y', $selected_date );
											echo $date=$mysqldate;  ?></td>
											<td><?php echo  $row['details'];  ?></td>
												<?php if($_SESSION['auth']['role']=='admin' ) { ?>
							<td><a onclick="return confirm('Do You really want to delete?')" href="scheme.php?delete=<?php echo $row['id']; ?>"><img src="assets/img/delete.png"  alt="delete"></a> | <a   href="scheme.php?id1=<?php echo $row['id'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>
							<?php } ?>
											  </tr>
									<?php $sr++ ; } ?>
                                    </tbody>
                                </table>
                            </div>
                           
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

      <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
	 <script src="assets/plugins/datepicker/js/bootstrap-datepicker.js"></script>

    <script src="assets/plugins/dataTables/jquery.dataTables.js"></script>
    <script src="assets/plugins/dataTables/dataTables.bootstrap.js"></script>
     <script>
         $(document).ready(function () {
             $('#dataTables-example').dataTable();
         });
    </script>
    
   
    
</body>

    <!-- END BODY -->
</html>
