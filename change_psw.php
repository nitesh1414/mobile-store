<?php
require_once("sidebar.php");

if(isset($_POST['update']))

            {
			
			
			$old_pass=mysql_real_escape_string($_POST['old_pass']);
			$new_pass=mysql_real_escape_string($_POST['new_pass']);
			$confirm_pass=mysql_real_escape_string($_POST['confirm_pass']);
			
			$sql = mysql_fetch_assoc(mysql_query("select * from salesman_details where id = '".$_SESSION['auth']['id']."'"));
			//print_r($sql);exit;
			if($sql['password'] == ($_POST['old_pass']))
			{
				if($_POST['new_pass'] == $_POST['confirm_pass'])
				{
						//echo "update data";
					$update = "update salesman_details set password = '".($_POST['new_pass'])."' where id = '".$_SESSION['auth']['id']."'";
					//print_r($update);exit;
					if(mysql_query($update))
					{
						$msg="Password Change" ;
						//header("location:dashboard.php");
					}
				}
				
				else
				{
					$error="Both Password Not Match" ;

				}
			
			
			} 
			else
				{
					$error="Please Enter Correct old Password " ;

				}
			
			
			}

?>

        <!--PAGE CONTENT -->
        <div id="content">
           
                <div class="inner" width="100%">
                    <div class="row">
                    <div class="col-lg-12">
                            
                       <h2>Change Password</h2>        
                     </div>
                    </div>
                          <hr />
						  
						  <?php if(isset($error)) { ?>
                    <p class="alert alert-danger text-center">
                    <?php echo $error; ?>
                </p>
                    <?php } ?>
					
					<?php if(isset($msg)) { ?>
                    <p class="text-center alert alert-success" >
                    <?php echo $msg; ?>
                </p>
                    <?php } ?>
						  
						  				<form name="form1" method="post" id="form1" action="">
                  
                 
                  <table width="400" align="center" style="padding-left:70px;" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td width="200">&nbsp;</td>
                      <td width="200">&nbsp;</td>
                    </tr>
                    <tr>
                      <td width="200"><label>Old Password :</label></td>
                      <td width="200"><input name="old_pass" type="text" class="form-control" placeholder="Old Password"  ></td>
                    </tr>
                    <tr>
                      <td width="200">&nbsp;</td>
                      <td width="200">&nbsp;</td>
                    </tr>
                    <tr>
                       <td><label>New Password :</label></td>
                      <td width="150"><input name="new_pass" type="text" class="form-control" placeholder="New Password" ></td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                    </tr>
                    <tr>
                      <td><label>Confirm Password :</label></td>
                      <td><input name="confirm_pass" type="text" class="form-control" placeholder="Confirm New Password" ></td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                    </tr>
                    <tr>
               			<td colspan="2" align="center"> <input type="submit" name="update" value="Update"  class="btn btn-primary dropdown-toggle"/> </td>
                    </tr>

                  </table>
                </form>
                
				</div>
        </div>              
             <!--END PAGE CONTENT -->            
                 </div>    
    <!--END MAIN WRAPPER -->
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
</body>

    <!-- END BODY-->
</html>
