<?php
require_once("sidebar.php");

?>        <!--END MENU SECTION -->

       <!--PAGE CONTENT -->
        <div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Add Sales</h1>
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
                     
          <form name="form1" method="post" id="form1" action="" >
                  <table align="center" cellspacing="10" cellpadding="10">
					<tr>
						<td><b>Bill No :-</b></td>
						<td>
						<?php
					  $max = $db->maxOfAll("billnumber","stock_sales");
					  $max=$max+1;
					  $autobid=$max;
					  ?>
						<input name="bill_no" type="text" class="form-control" value="<?php echo $autobid;?>" style="width:80px;"/></td>
						<td><b>Date :-</b></td>
						<td><label class="input-group input-append date" id="dp3" data-date="<?php echo date('d-m-Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input class="form-control" type="text" value="<?php echo date('d-m-Y');?>" readonly="" name="dob"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </label>
						</td>
					</tr>
					<tr>
						<td><b>Customer Name :-<b></td>
						<td><input name="customer_name" type="text" class="form-control" /></td>
						<td><b>Address :-<b></td>
						<td><textarea name="customer_address" class="form-control" ></textarea></td>
						<td><b>Contact No :-<b></td>
						<td><input name="ph_no" type="text" class="form-control" /></td>
					</tr>
				  </table>
				  
					<table width="90%" border="0" align="center" cellspacing="0" cellpadding="0"  id="duplicate" >
  						<tr>
                     
                       <td><strong> &nbsp;Bar Code : </strong></div>
                      </td>
                     <td><input name="bar" id="0000000" class="form-control" style="width:120px; "/></td>
					<!-- <input name="vat[]" type="text"class="form-control" style="width:100px;"  onBlur ="alert('100')" >
					 </td>-->
					  <td ><strong>Product :</strong></td>
                      <td >
                      	<input type="text" name="product" id="0" class="form-control" style="width:120px;"/></td>
                       <td ><strong>&nbsp;Category : </strong></td>
                      <td >
                      	<input type="text" name="cat" id="0" class="form-control" style="width:120px;"/></td>
                        
					  <td><strong> &nbsp;Model No :</strong></td>
                     <td><input name="model" type="text" id="0000000" class="form-control" placeholder="" style="width:120px;" ></td>
                     </tr>
					 <tr style="height:70px;">
					 <td><div align="left"><strong>IMEI No :</strong></div></td>
                      <td><input name="imei1" type="text" placeholder="IMEI No 1" id="00" class="form-control"  style="width:120px;" ><br>
					  <input name="imei2" type="text" id="00" placeholder="IMEI No 2" class="form-control"  style="width:120px;" ></td>
                      
					  
					 <td><strong>Battery No :</strong></td>
                      <td><input name="battery" type="text" id="000" class="form-control"  style="width:120px;"  ></td>
					 <td><strong>Charger No :</strong></td>
						<td><input name="charge" type="text" id="0000" class="form-control" style="width:120px;"  value="" ></td>
					<td  align="center"><strong>Total :</strong></td>
                      <td><input name="total" type="text" id="00000" class="form-control" value="" style="width:120px;" > 
					  <!--<td width="50"><p><span><a id="minus" href=""  >[-]</a> <a id="plus" href="">[+]</a></span></p>
					 </td>-->
						</tr>
						
					 
					   <tr style="height:100px">
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    
					    <td><div align="center">
                            <input type="submit" name="add" value="Submit" class="form-control" style="background-color:#3399FF; color:white">
                        </div></td>
						<td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td><input type="submit" name="add_new" value="Add New Product" class="form-control" style="background-color:#3399FF;color:white"  ></td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    </tr>
					  </table>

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


    
    <!-- END GLOBAL SCRIPTS -->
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
		
		<script src="assets/plugins/flot/jquery.flot.js"></script>
    <script src="assets/plugins/flot/jquery.flot.resize.js"></script>
    <script src="assets/plugins/flot/jquery.flot.time.js"></script>
     <script  src="assets/plugins/flot/jquery.flot.stack.js"></script>
    <script src="assets/js/for_index.js"></script>
        
     <!--END PAGE LEVEL SCRIPT-->
     
</body>
     <!-- END BODY -->
</html>
