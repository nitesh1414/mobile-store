<?php
require_once("sidebar.php");
$id=$_GET['id'];
$id1=$_GET['id1'];
if(isset($_POST['add']))

            {
				//print_r($_POST);
			$bill=mysql_real_escape_string($_POST['bill']);
			$c_id=mysql_real_escape_string($_POST['c_id']);
			$supplier=mysql_real_escape_string($_POST['supplier1']);
			$balance=mysql_real_escape_string($_POST['balance']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$new_bal=mysql_real_escape_string($_POST['new_bal']);
			$remark=mysql_real_escape_string($_POST['remark']);
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			
			$tot_pay=mysql_fetch_assoc(mysql_query("SELECT * FROM cmp_credit WHERE id=$id"));
				// $fpay=$tot_pay['payment'] + $payment ;
				// $dis=$tot_pay['discount'] + $payment ; 
			$up=("UPDATE cmp_credit SET  credit_id='$c_id',discount='$payment',remark='$remark',date='$t_date' WHERE id=$id");
				 
			if(mysql_query($up))
			{
				$up=mysql_query("UPDATE transactions SET  balance='$new_bal' WHERE bill_no='$id1' AND type='entry'"); 
				//echo "<script>window.open('p_add.php?bid=$bill');</script>";
				//header("location:cmp_credit_view.php");
				$msg="Company Credit Updated !" ;
			}
			else
			$error="Problem in Adding !" ;
		}
		
			 $result= mysql_query("SELECT * FROM cmp_credit WHERE id=$id ");
				 $row=mysql_fetch_assoc($result);
				 
				  $result1= mysql_query("SELECT * FROM transactions WHERE bill_no='$id1' AND type='entry'");
				 $row1=mysql_fetch_assoc($result1);
?>        <!--END MENU SECTION -->

	<script>	
	function balanceCalc()
	{		if(parseFloat($("#payment").val()) > parseFloat($("#balance").val()))
			$("#payment").val(parseFloat($("#balance").val()));
			
			var result= parseFloat($("#balance").val()) + parseFloat($("#payment1").val()) - parseFloat( $("#payment").val() );
			//alert(result);
			result=result.toFixed(2);
			$("#new_bal").val(result);
			
	}
	</script>
       <!--PAGE CONTENT -->
        <div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Edit Company Credit</h1>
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
                    <label style="padding-left:150px" class="control-label col-lg-4">Bill No :</label>

                    <div class="col-lg-3">
                        <input name="bill" type="text" readonly class="form-control" value="<?php echo $row['bill_no'];?>"/>
                    </div>
                </div><br><br><br>
				
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Supplier Name :-</label>

                    <div class="col-lg-3">
					<input name="supplier1" type="hidden" id="supplier1" value="<?php echo $row['supplier_id'];?>" readonly="">
					<input name="supplier" type="text" class="form-control" value="<?php $s=$row['supplier_id']; 
					  $sql1=mysql_fetch_assoc(mysql_query("SELECT * FROM  supplier_details where id='$s'"));
						echo $sql1['supplier_name']; 
					  ?>"/>   
					</div>
                </div><br><br>
				 <div class="form-group">
                        <label style="padding-left:150px" class="control-label col-lg-4" >Date :-</label>
						<div class="col-lg-3">
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php $selected_date=$row['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'm/d/Y', $selected_date );
								echo $dob=$mysqldate;?>" readonly="" name="t_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
				</div><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Credit Id :</label>

                    <div class="col-lg-3">
                        <input name="c_id" type="text" class="form-control" value="<?php echo $row['credit_id']; ?>" />
                    </div>
                </div><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Total Balance :-</label>

                    <div class="col-lg-3">
                        <input name="balance" id="balance" type="text" readonly class="form-control" value="<?php echo $row1['balance']; ?>"/>
                    </div>
                </div><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Discount Amount :-</label>

                    <div class="col-lg-3">
                        <input name="payment" type="text" class="form-control" id="payment"   value="<?php echo $row['discount']; ?>" onKeyUp="balanceCalc()"/>
                    </div>
                </div><br><br>
				
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">New Balance:-</label>

                    <div class="col-lg-3">
                        <input name="new_bal" id="new_bal" type="text" class="form-control" readonly="" value="<?php echo $row1['balance']; ?>" />
                    </div>
                </div><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Remark :-</label>

                    <div class="col-lg-3">
                        <textarea name="remark" class="form-control"><?php echo $row['remark']; ?></textarea>
                    </div>
                </div><br><br><br>
				<div class="form-group">
                    <div class="col-lg-3">
                        <input name="payment1" type="hidden" class="form-control"  id="payment1"   value="<?php echo $row['discount']; ?>" onKeyUp="balanceCalc()"/>
                    </div>
                </div>
				
					<div class="form-group">

                    <div class="col-lg-8" align="center">
					<input type="submit" name="add" value="Update"  class="btn btn-primary dropdown-toggle"/> </div>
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
