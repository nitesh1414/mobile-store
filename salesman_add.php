<?php
require_once("sidebar.php");

if(isset($_POST['add']))

            {
				if($_FILES['image']['error']==0)
			{
			$sr = rand();
			$src = $_FILES['image']['tmp_name'];
			$dest = "assets/img/".$sr."_".$_FILES['image']['name'];
			//print_r($dest);exit();
			if(move_uploaded_file($src,$dest))
			{
				$_POST['image'] = $sr."_".$_FILES['image']['name'];
			}
			}
			$name=mysql_real_escape_string($_POST['s_name']);
			$address=mysql_real_escape_string($_POST['address']);
			$ph_no1=mysql_real_escape_string($_POST['ph_no1']);
			$ph_no2=mysql_real_escape_string($_POST['ph_no2']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$u_name=mysql_real_escape_string($_POST['u_name']);
			$role=mysql_real_escape_string($_POST['role']);
			$password=mysql_real_escape_string($_POST['password']);
			$image=mysql_real_escape_string($_POST['image']);
			
			$selected_date=$_POST['dob'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$dob=$mysqldate;
			
			$selected_date=$_POST['date_join'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$dob1=$mysqldate;
			
			$count = $db->countOf("salesman_details", "name='$name'");
		if($count==1)
			{
		$error="Dublicat Entry. Please Verify";
			}
			else
			{
				
			   $query="insert into salesman_details values(NULL,'$name','$address','$ph_no1','$ph_no2','$dob','$dob1','$payment','$u_name','$password','$role','$image')" ;
			if(mysql_query($query))
			$msg="[ $name ] salesman Details Added !" ;
			else
			$error="Problem in Adding !" ;
			} }
?>        <!--END MENU SECTION -->

       <!--PAGE CONTENT -->
        <div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Add Salesman Details</h1>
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
                     
          <form  method="post" enctype="multipart/form-data">
                  
                  <div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Salesman Name :-</label>

                    <div class="col-lg-5">
                        <input name="s_name" type="text" class="form-control" placeholder="Salesman Full Name" />
                    </div>
                </div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Salesman Address :-</label>

                    <div class="col-lg-5">
					<textarea name="address" class="form-control"></textarea>   
					</div>
                </div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Salesman Contact No 1 :-</label>

                    <div class="col-lg-5">
                        <input name="ph_no1" type="text" class="form-control" placeholder="Salesman Contact No 1" />
                    </div>
                </div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Salesman Contact No 2:-</label>

                    <div class="col-lg-5">
                        <input name="ph_no2" type="text" class="form-control" placeholder="Salesman Contact No 2" />
                    </div>
                </div><br><br><br>
				 <div class="form-group">
                        <label style="padding-left:150px" class="control-label col-lg-4" >Date Of Birth :-</label>
						<div class="col-lg-5">
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="dob"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
				</div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Salesman Payment:-</label>

                    <div class="col-lg-5">
                        <input name="payment" type="text" class="form-control" placeholder="Salesman Payment" />
                    </div>
                </div><br><br><br>
				<div class="form-group">
                        <label style="padding-left:150px" class="control-label col-lg-4" >Date Of Join :-</label>
						<div class="col-lg-5">
                            <div class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="date_join"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
				</div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">User Name :-</label>

                    <div class="col-lg-5">
                       <input name="u_name" type="text" class="form-control"  placeholder="username"  />
                    </div>
                </div><br><br><br>
				
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Password:-</label>

                    <div class="col-lg-5">
                       <input name="password" type="password" class="form-control" placeholder="Password"   />
                    </div>
                </div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Role:-</label>

                    <div class="col-lg-5">
                      <input name="role" value="admin" type="radio" class="  "  />Admin
					  <input name="role" value="user" type="radio" checked class=" "  />User
                    </div>
                </div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Image:-</label>

                    <div class="col-lg-5">
                      <input  type="file" name="image" alt="img"/>
                    </div>
                </div><br><br><br>
					<div class="form-group">

                    <div class="col-lg-8" align="center">
					<input type="submit" name="add" value="Add"  class="btn btn-primary dropdown-toggle"/> </div>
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
