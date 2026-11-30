<?php
require_once("sidebar.php");

?>        <!--END MENU SECTION -->

       <!--PAGE CONTENT -->
        <div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Report</h1>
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
                 <table width="600" align="center" cellspacing="10px" cellpadding="10px">
					<tr>
						<th style="width:150px;text-align:center"></th>
						<th style="width:150px;text-align:center">From</th>
						<th style="width:150px;text-align:center">To</th>
					</tr>
					<tr>
						<td><b>Sales Report</b></td>
						<td><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('d-m-Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input class="form-control" type="text" value="<?php echo date('d-m-Y');?>" readonly="" name="dob" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></td>
						<td><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp2" data-date="<?php echo date('d-m-Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input class="form-control" type="text" value="<?php echo date('d-m-Y');?>" readonly="" name="dob" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></td>
					</tr>
					<tr>
						<td><b>Purchase Report</b></td>
						<td><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp4" data-date="<?php echo date('d-m-Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input class="form-control" type="text" value="<?php echo date('d-m-Y');?>" readonly="" name="dob" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></td>
						<td><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp5" data-date="<?php echo date('d-m-Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input class="form-control" type="text" value="<?php echo date('d-m-Y');?>" readonly="" name="dob" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></td>
					</tr>
					<tr>
						<td><b>Salesman Report</b></td>
						<td><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp" data-date="<?php echo date('d-m-Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input class="form-control" type="text" value="<?php echo date('d-m-Y');?>" readonly="" name="dob" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></td>
						<td><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp7" data-date="<?php echo date('d-m-Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input class="form-control" type="text" value="<?php echo date('d-m-Y');?>" readonly="" name="dob" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></td>
					</tr>
				</table>				 
                  
				 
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
