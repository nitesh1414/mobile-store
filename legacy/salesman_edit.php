<?php

 require_once("db.php");
if(isset($_POST['update']))
			{
				$get=$_GET['id1'];
				 $name=mysql_real_escape_string($_POST['name']);
			$address=mysql_real_escape_string($_POST['address']);
			$ph_no1=mysql_real_escape_string($_POST['ph_no1']);
			$ph_no2=mysql_real_escape_string($_POST['ph_no2']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$role=mysql_real_escape_string($_POST['role']);
			
			$selected_date=$_POST['dob'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$dob=$mysqldate;
			
			$selected_date=$_POST['date_join'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$dob1=$mysqldate;
			  
			echo $edit1= ("update  salesman_details set name='$name', address='$address', contact1=$ph_no1, contact2=$ph_no2, dob='$dob',date_join='$dob1',payment=$payment ,role='$role'   where id=$get ");
			  if(mysql_query($edit1))
			{
				header("Location:salesman_view.php");
			}
				 
			}	
if(isset($_GET['id1']))
			 { 
			 $get=$_GET['id1'];
			//print_r($get); 
			$edit= mysql_fetch_assoc(mysql_query("select * from  salesman_details  where id='$get' "));
		//	print_r($edit); 
			  }						
?>        <!--END MENU SECTION -->
<?php require_once("sidebar.php");  ?>	
			
			
			
				
			     <!--END MENU SECTION -->

       <!--PAGE CONTENT -->
        <div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Edit Salesman Details</h1>
                </div>
            </div>
			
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
                  
                  <div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Salesman Name :-</label>

                    <div class="col-lg-5">
                        <input name="name" type="text" value="<?php echo (isset($edit['name']))?$edit['name']:'';?>" class="form-control" placeholder="Salesman Full Name" />
                    </div>
                </div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Salesman Address :-</label>

                    <div class="col-lg-5">
					<textarea name="address" class="form-control"><?php echo (isset($edit['address']))?$edit['address']:'';?></textarea>   
					</div>
                </div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Salesman Contact No 1 :-</label>

                    <div class="col-lg-5">
                        <input name="ph_no1" type="text" value="<?php echo (isset($edit['contact1']))?$edit['contact1']:'';?>" class="form-control"  />
                    </div>
                </div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Salesman Contact No 2:-</label>

                    <div class="col-lg-5">
                        <input name="ph_no2" type="text" value="<?php echo (isset($edit['contact2']))?$edit['contact2']:'';?>" class="form-control"  />
                    </div>
                </div><br><br><br>
				 <div class="form-group">
                        <label style="padding-left:150px" class="control-label col-lg-4" >Date Of Birth :-</label>
						<div class="col-lg-5">
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php $selected_date=$edit['dob'];
								$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'm/d/Y', $selected_date );
								echo $dob=$mysqldate;?>" readonly="" name="dob"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
				</div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Salesman Payment:-</label>

                    <div class="col-lg-5">
                        <input name="payment" type="text" value="<?php echo (isset($edit['payment']))?$edit['payment']:'';?>" class="form-control" placeholder="Salesman Payment" />
                    </div>
                </div><br><br><br>
				<div class="form-group">
                        <label style="padding-left:150px" class="control-label col-lg-4" >Date Of Join :-</label>
						<div class="col-lg-5">
                            <div class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php $selected_date=$edit['date_join'];
								$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'm/d/Y', $selected_date );
								echo $dob=$mysqldate;?>" readonly="" name="date_join"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
				</div><br><br><br>
				<?php if($edit['role']!='admin' ) { ?>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Role:-</label>

                    <div class="col-lg-5">
					<input type="radio" name="role" value="admin" <?php echo isset($edit['role']) && $edit['role']=='admin'?'checked':'';?>/>Admin
					  <input type="radio" name="role" value="user" <?php echo isset($edit['role']) && $edit['role']=='user'?'checked':'';?>/>User
                    </div>
                </div><br><br><br>
				<?php } ?>
					<div class="form-group">

                    <div class="col-lg-8" align="center">
					<input type="submit" name="update" value="Update"  class="btn btn-primary dropdown-toggle"/> </div>
                </div>
				 </form>
<!-- END DATE PICKER -->



                    
                    </div>
                    
                    
                  </div>  
        <!-- END PAGE CONTENT -->

                </div>
        
    
       <!--END MAIN WRAPPER -->

   <!-- FOOTER -->
       <?php require_once('footer.php'); ?>
    <!--END FOOTER -->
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

     <!-- GLOBAL SCRIPTS -->
    <script src="assets/plugins/jquery-2.0.3.min.js"></script>
     <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    <!-- END GLOBAL SCRIPTS -->


      <!-- PAGE LEVEL SCRIPT-->
 <script src="assets/js/jquery-ui.min.js"></script>
 <script src="assets/plugins/uniform/jquery.uniform.min.js"></script>
<script src="assets/plugins/inputlimiter/jquery.inputlimiter.1.3.1.min.js"></script>
<script src="assets/plugins/chosen/chosen.jquery.min.js"></script>
<script src="assets/plugins/colorpicker/js/bootstrap-colorpicker.js"></script>
<script src="assets/plugins/tagsinput/jquery.tagsinput.min.js"></script>
<script src="assets/plugins/validVal/js/jquery.validVal.min.js"></script>
<script src="assets/plugins/daterangepicker/daterangepicker.js"></script>
<script src="assets/plugins/daterangepicker/moment.min.js"></script>
<script src="assets/plugins/datepicker/js/bootstrap-datepicker.js"></script>
<script src="assets/plugins/timepicker/js/bootstrap-timepicker.min.js"></script>
<script src="assets/plugins/switch/static/js/bootstrap-switch.min.js"></script>
<script src="assets/plugins/jquery.dualListbox-1.3/jquery.dualListBox-1.3.min.js"></script>
<script src="assets/plugins/autosize/jquery.autosize.min.js"></script>
<script src="assets/plugins/jasny/js/bootstrap-inputmask.js"></script>
       <script src="assets/js/formsInit.js"></script>
        <script>
            $(function () { formInit(); });
        </script>
        
     <!--END PAGE LEVEL SCRIPT-->
     
</body>
     <!-- END BODY -->
</html>
