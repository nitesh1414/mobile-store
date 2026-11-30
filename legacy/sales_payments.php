<?php
require_once("sidebar.php");
$id=$_GET['eid'];
if(isset($_POST['add']))

            {
				//print_r($_POST);
			$bill=mysql_real_escape_string($_POST['bill']);
			$customer=mysql_real_escape_string($_POST['customer']);
			$balance=mysql_real_escape_string($_POST['balance']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$new_bal=mysql_real_escape_string($_POST['new_bal']);
			$mode=mysql_real_escape_string($_POST['mode']);
			$cq_no=mysql_real_escape_string($_POST['cq_no']);
			
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			
			$selected_date=$_POST['d_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			 $d_date=$mysqldate; 
			
			$sesquant=mysql_fetch_assoc(mysql_query("select * from bank_account"));
			$quant=$sesquant['f_amount'];
			$quant=$quant + $payment;
			$up=mysql_query("update bank_account set f_amount=$quant ");
			
			$tot_pay=mysql_fetch_assoc(mysql_query("SELECT * FROM transactions WHERE bill_no='$id' AND type='sales'"));
				 $fpay=$tot_pay['payment'] + $payment ;
			 	 
				 $up=("UPDATE transactions SET payment='$fpay', balance='$new_bal',due='$d_date' ,bank_balance='$quant' WHERE bill_no='$id' AND type='sales'");
				 
			 
			if(mysql_query($up))
			{
				 $query1=mysql_query("insert into total_trans values(NULL,'$bill','sales','','$payment','$quant','2','','$customer','$t_date','$bill','$mode','$cq_no','','','','','','','','','','','','')") ;
				 
				 if($cq_no!='')
				{ $ccc=mysql_query("insert into cus_chequebook values(NULL,'$cq_no','$t_date','$payment','$customer','0','$bill','mobile')") ;}
				//echo "<script>window.open('p_add.php?bid=$bill');</script>";
				//header("location:purchase_add.php?bill=$bill ");
				$msg="Sales Payment Added !" ;
			}
			else
			$error="Problem in Adding !" ;
		}
			 $result= mysql_query("SELECT * FROM transactions WHERE bill_no='$id' AND type='sales'");
				 $row=mysql_fetch_assoc($result);
?>        <!--END MENU SECTION -->

	<script>	
	function balanceCalc()
	{		if(parseFloat($("#payment").val()) > parseFloat($("#balance").val()))
			$("#payment").val(parseFloat($("#balance").val()));
			
			var result= parseFloat($("#balance").val()) - parseFloat( $("#payment").val() );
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
                    <h1 class="page-header">Add Sales Payment</h1>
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
                        <input name="bill" type="text" class="form-control" value="<?php echo $row['bill_no'];?>"/>
                    </div>
                </div><br><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Customer Name :-</label>

                    <div class="col-lg-3">
					<input name="customer" type="text" class="form-control" value="<?php echo $row['customer'];?>"/>   
					</div>
                </div><br><br>
				 <div class="form-group">
                        <label style="padding-left:150px" class="control-label col-lg-4" >Date :-</label>
						<div class="col-lg-3">
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="t_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
				</div><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Total Balance :-</label>

                    <div class="col-lg-3">
                        <input name="balance" id="balance" type="text" class="form-control" value="<?php echo $row['balance']; ?>"/>
                    </div>
                </div><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Pay Now :-</label>

                    <div class="col-lg-3">
                        <input name="payment" type="text" class="form-control" id="payment"   value="0"  onKeyUp="balanceCalc()"/>
                    </div>
                </div><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">New Balance:-</label>

                    <div class="col-lg-3">
                        <input name="new_bal" id="new_bal" type="text" class="form-control" readonly="" />
                    </div>
                </div><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Due Date :-</label>

                    <div class="col-lg-3">
                        <div class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" readonly="" name="d_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                    </div>
                </div><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Mode :-</label>

                    <div class="col-lg-3">
                       <select name="mode" class="form-control">
						
						<option value="cash" selected>Cash</option>
						<option value="cheque">Cheque</option>
						<option value="credit">Credit Card</option>
						<option value="others">others</option>
						
						  </select>
                    </div>
                </div><br><br>
				<div class="form-group">
                    <label style="padding-left:150px" class="control-label col-lg-4">Cheque No(If Cheque) :-</label>
					 <div class="col-lg-3">
							<input name="cq_no" type="text" class="form-control"  />
                    
                    </div>
                </div><br><br>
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
