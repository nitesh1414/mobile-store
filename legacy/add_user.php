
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
			 
				 
			$name=mysql_real_escape_string($_POST['name']);
			$role=mysql_real_escape_string($_POST['role']);
			$password=mysql_real_escape_string($_POST['password']);
			$image=mysql_real_escape_string($_POST['image']);
			$count = $db->countOf("user", "username='$name'");
		if($count==1)
			{
		$error="Dublicat Entry. Please Verify";
			}
			else
			{
				
			if($db->query("insert into user(username,role,password,img) values('$name','$role','$password','$image')"))
			$msg="[ $name ] user Added !" ;
			else
			$error="Problem in Adding !" ;
			
			}
			
			
			}
				
?>
        <!--PAGE CONTENT -->
        <div id="content">
             
            <div class="inner" style="min-height: 700px;">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Add User </h1>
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
				  
				  
				  <form name="form1" method="post" id="form1"  enctype="multipart/form-data">
                  
                  <table width="400" align="center" cellspacing="0" cellpadding="10">
                    
                   
                    <tr height="40px">
                      <td ><label> User Name :-</label></td>
                      <td ><input name="name" type="text" class="form-control"   /></td>
					 </tr>
					   <tr height="40px">
                      <td ><label>Role:-</label></td>
                      <td ><input name="role" value="Admin" type="radio" class="  "  />Admin
					  <input name="role" value="User" type="radio" checked class=" "  />User</td>
					 </tr>
					  <tr height="40px">
                      <td ><label>Password:-</label></td>
                      <td ><input name="password" type="password" class="form-control"   /></td>
					 </tr>
					  
					  <tr height="40px">
                      <td ><label>Image:-</label></td>
                      <td > <input  type="file" name="image" alt="img"/></td>
					 </tr>
					 <tr height="30px">
                      <td colspan="2" align="center"> 
					<input type="submit" name="add" value="Add"  class="btn btn-primary dropdown-toggle"/>   </td>               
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
                               <label class="text-center"> <h5 class="text-center">View User Details</h5></label>
                                <div class="toolbar">
                                    <div class="btn-group">
                                        <a href="#sortableTable" data-toggle="collapse" class="btn btn-default btn-sm accordion-toggle minimize-box">
                                            <i class="icon-chevron-up"></i>
                                        </a>
                                    </div>
                                </div>
                            </header>
                            <div id="sortableTable" class="body collapse in">
                                <table class="table table-bordered sortableTable responsive-table table-striped table-hover" style="width:450px" align="center" >
                                    <thead>
                                        <tr>
                                            <th width="20%">Sr No<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                            <th>Name<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											 <th>Password<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                            <th width="20%">Role<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th width="20%">Delete<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
										<?php $cat=mysql_query("select * from user");
										$sr =1;
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td><?php echo $sr; ?></td>
                                            <td><?php echo $row['username']; ?></td>
											 <td><?php echo $row['password']; ?></td>
											<td><?php echo $row['role']; ?></td>
                                            <td><a onclick="return confirmSubmit()" href="delete.php?id=<?php echo $row['id']; ?>&table=user&return=add_user.php"><img src="assets/img/delete.png"  alt="delete"></a></td>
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
