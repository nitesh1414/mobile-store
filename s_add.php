<?php require_once("db.php"); 

if(isset($_POST['submit']))

            {
			  
			$bill=mysql_real_escape_string($_POST['bill']);
			$customer_name=mysql_real_escape_string($_POST['customer_name']);
			 $salesman=$_SESSION['auth']['id']; 
			//$salesman=mysql_real_escape_string($_POST['salesman']);
			$subtotal=mysql_real_escape_string($_POST['ftotal']);
			$finance=mysql_real_escape_string($_POST['finance']);
			$dp=mysql_real_escape_string($_POST['dp']);
			$emi=mysql_real_escape_string($_POST['emi']);
			$noemi=mysql_real_escape_string($_POST['noemi']);
			$insurance=mysql_real_escape_string($_POST['insurance']);
			$balance=mysql_real_escape_string($_POST['balance']);
			 $discount=mysql_real_escape_string($_POST['discount']);
			$payment=mysql_real_escape_string($_POST['payment']);
		 	$mode='';
			$cq_no=mysql_real_escape_string($_POST['cq_no']);
			$ftotal=mysql_real_escape_string($_POST['ftotal']);
			$wishesh=mysql_real_escape_string($_POST['wishesh']);
			$cq_amt=mysql_real_escape_string($_POST['cq_amt']);
			$card_amt=mysql_real_escape_string($_POST['card_amt']);
			$card_no=mysql_real_escape_string($_POST['card_no']);
			$c_holder=mysql_real_escape_string($_POST['c_holder']);
			$vat='';
			$vat_amt='';
			$scost='';
			$cash=mysql_real_escape_string($_POST['cash']);
			$f_amount=mysql_real_escape_string($_POST['total']);
			$emi_payment=mysql_real_escape_string($_POST['emi_payment']);
			$description=mysql_real_escape_string($_POST['description']);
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
			
			    $q1="insert into transactions values(NULL,'$bill','sales','$customer_name','','$ftotal','','','$discount','$f_amount','$payment','$balance','$quant','$d_date','','$t_date','$cq_no','$finance','$dp','$emi','$noemi','$insurance','$salesman','$wishesh','$card_no','$card_amt','$c_holder','$cash','$vat','$vat_amt','$scost','$emi_payment','$description')"; 
		  
			if(mysql_query($q1))
			{
				$query1=mysql_query("insert into total_trans values(NULL,'$bill','sales','$f_amount','$payment','$quant','1','','$customer_name','$t_date','$bill','$mode','$cq_no','','','','', '','', '','' ,'','','','')") ;
						$total=mysql_real_escape_string($_POST['total']);
						$cgst_amt=mysql_real_escape_string($_POST['cgst_amt']);
						$sgst_amt=mysql_real_escape_string($_POST['sgst_amt']);
						$tax_value=mysql_real_escape_string($_POST['tax_value']);
				$gst=mysql_query("insert into gst_transaction values(NULL,'$bill','$ftotal','$cgst_amt','$sgst_amt','$total', '$tax_value','$payment','$balance','$customer_name')") ;
				
					if($cq_no!='')
				{ $ccc=mysql_query("insert into cus_chequebook values(NULL,'$cq_no','$t_date','$cq_amt','$customer_name','0','$bill','mobile')") ;}
				echo "<script>window.open('add_sales_print.php?bid=$bill');</script>";
				//header("location:sales_view.php");
				$msg="Sales Details Added !" ;
			}
			else
			{
			$error="Problem in Adding !" ;
			}
		}

if(isset($_GET['bill']))
			{
				  $id=$_GET['bill'];
				$_POST=mysql_fetch_assoc(mysql_query("select * from stock_sales where billnumber='$id'"));
				 $select1=mysql_fetch_row(mysql_query("select sum(total) from stock_sales where billnumber='$id'"));
				   $amt=$select1[0];
					//echo $_post['date'];
				  $sid=$_POST['salesman'];
				 $POST1=mysql_fetch_assoc(mysql_query("select * from salesman_details where id=$sid"));
				   $POST1['name'];
			}

?>


		<script src="js/jquery.min.js" type="text/javascript"></script>
		<script type="text/javascript" src="js/jquery.date_input.js"></script>
<link rel="stylesheet" href="js/date_input.css" type="text/css">
<link rel="stylesheet" href="js/chosen.css">
	
<script>
	
	function updateTotal()
	{ 
			/*alert(1);
			var vatper = $(vat).val();
			//alert(vatper);
			if(vatper == 'no')
			{
					vatper = 0;
			}
			var fvatamt = parseFloat(subtot) * parseFloat(vatper) / 100;
			var ftotal = parseFloat(subtot) + parseFloat(fvatamt);
			fvat=fvatamt.toFixed(2); 
			$("#vat_amt").val(fvat);
			
			var ftotal=subtot.toFixed(2);
			$("#ftotal").val(ftotal);*/
			var ftotal1 = parseFloat($("#ftotal").val()) - parseFloat($("#discount").val());
			//alert(ftotal1);
			ftotal1=ftotal1.toFixed(2);
			
			$("#ftotal").val(ftotal1);
			balanceCalc();
	}
	function final_total()
	{ 
			var ftotal1 = parseFloat($("#emi_payment").val()) + parseFloat($("#ftotal").val());
			//alert(ftotal1);
			ftotal1=ftotal1.toFixed(2);
			
			$("#total").val(ftotal1);
			balanceCalc();
	}
	function balanceCalc()
	{		if(parseFloat($("#payment").val()) > parseFloat($("#total").val()))
			$("#payment").val(parseFloat($("#total").val()));
		
		var ftotal1 = parseFloat($("#total").val()) - parseFloat($("#discount").val());
			//alert(ftotal1);
			ftotal1=ftotal1.toFixed(2);
			
			var result= parseFloat($("#total").val()) - parseFloat( $("#payment").val() );
			result=result.toFixed(2);
			$("#balance").val(result);
			
	}
	
	function totalpayment()
	{		
		var cq_amt = parseFloat($("#cq_amt").val());
		var cash = parseFloat($("#cash").val());
		var card_amt = parseFloat($("#card_amt").val());
		
		var result= parseFloat(cq_amt) + parseFloat(cash) + parseFloat(card_amt);
			ftotal=result.toFixed(2);
			
			$("#payment").val(ftotal);
			
	}
	
		
		$(document).ready(function() {
			
			 $("#customer2").change(function()
			{
				
				 $.post('check_customer_details.php', {stock_name1: $(this).val() },
				function(data){
				
								$("#address").val(data.address);
								$("#contact1").val(data.contact1);
								$("#vat_tin").val(data.vat_tin);
								
								//if(data.address!=undefined)
								//$("#0").focus();
								
							}, 'json');
			});
			
			 
			//	var vatper= parseFloat($("#vat").val());
			//	var fvatamt = parseFloat(ftotal) / (1 +( parseFloat(vatper) / 100 ));
		//	var ftotal1 = parseFloat(ftotal) - parseFloat(fvatamt);
			//alert(ftotal1);
			$("#total").val(ftotal);
			 $("#discount").change(function()
			{ 
				var discount = parseFloat($("#discount").val());
				var ftotal = parseFloat($("#total").val());
				var tot=parseFloat(ftotal) - parseFloat(discount);
				$("#total").val(tot);
				$("#tax_value").val(tot);
			 
			//$("#vat_amt").val(ftotal2);
			
			//var scost = parseFloat(ftotal) -  parseFloat(ftotal1);
		//	scost1=scost.toFixed(2);
			
		//	$("#scost").val(scost1);
			});
			 
				var cgst_r = parseFloat($("#cgst_r").val());
				var ftotal = parseFloat($("#ftotal").val());
				
				var temp = parseFloat(ftotal) / (1+(parseFloat((cgst_r*2)/100)));
				
				var sc = ftotal - temp;
				
				var cgst_amt = parseFloat( sc )/ 2;
				
				//var tot=(parseFloat(ftotal)* parseFloat(cgst_r)*2)/100;
				cgst_amt=Math.round(cgst_amt * 100) / 100;
				temp=Math.round(temp * 100) / 100; 
				$("#cgst_amt").val(cgst_amt); 
				$("#sgst_amt").val(cgst_amt);
				//var tot1=(parseFloat(ftotal)+parseFloat(tot)+parseFloat(tot) ) ;
				
				$("#total").val(ftotal); 
				$("#tax_value").val(temp);
			 
			 
			 });
	</script>	
	<?php require_once("sidebar.php");  ?>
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
					
                <form  method="post" >
                  
                 <table width="95%"  border="0" align="center" cellspacing="2" cellpadding="10"  id="dynamictable">
                    
                   <tr height="30px">
                      
                      <td><strong>Bill No :</strong>
                           
                      </td>
					  <td><input name="bill" type="text" id="bill" class="form-control" readonly="" value="<?php if(isset($_GET['bill'])) {echo $id;} ?>" style="width:80px;"></td>
					  <td><strong>Date :</strong></td>
					  <td> 
                            <input name="t_date" readonly="" style="width:150px;" class="form-control" type="text"  value="<?php if(isset($_GET['bill'])){
								$selected_date=$_POST['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'm/d/Y', $selected_date );
								echo $dob=$mysqldate; } else { echo 1;}?>" /></td>
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                       <td style="width:120px;"><b>Customer Name : <b></td>
						<td><input name="customer_name" type="text" class="form-control" style="width:150px;" value="<?php if(isset($_POST['custmer_name'])) {echo $_POST['custmer_name'];}?>"/></td>     
                    </tr>
                    <!--  <tr>
						<td style="width:120px;"><b>Customer Name <b></td>
						<td><input name="customer_name" type="text" class="form-control" style="width:150px;" value="<?php if(isset($_POST['custmer_name'])) {echo $_POST['custmer_name'];}?>"/></td>
						<td><b>Address <b></td>
						<td><textarea name="customer_address" class="form-control" style="width:120px;"><?php if(isset($_POST['address'])) {echo $_POST['address'];} ?></textarea></td>
						<td><b>Contact No <b></td>
						<td><input name="ph_no" type="text" class="form-control" style="width:120px;" value="<?php if(isset($_POST['contact'])) {echo $_POST['contact'];}?>"/></td>
					</tr>
					 
                   <tr>
                      <td><div align="left"><strong>Sale Man</strong></div></td>
                      <td><?php $select=mysql_query("select * from salesman_details"); ?>
                      	<select name="salesman" id="salesman" class="chosen-select form-control" >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($POST1['id'])){if($POST1['id']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } ?>
                        </select></td>
                      <td><div align="left"><b>Address</b></div></td>
                      <td><textarea name="eaddress1" id="address" style="width:120px;" class="form-control"><?php if(isset($POST1['address'])) {echo $POST1['address'];} ?></textarea></td>
                      <td><div align="left"><b>Contact</b></td>
                      <td><input name="econtact1" type="text" id="contact1"  style="width:120px;" class="form-control" value="<?php if(isset($POST1['contact1'])) {echo $POST1['contact1'];}?>">
                          </td>
                    </tr>-->
                   
					</table><br><hr>
			<table width="95%" border="0" align="center" cellpadding="10" cellspacing="0"  id="duplicate" >
				 <tr>
					
							
							<!----<td ><strong>Sales Cost :</strong></td>
						<td><input name="scost" type="text" id="scost" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"   readonly=""/></td>
					
						
						<td><strong>VAT Amount :</strong></td>
						<td><input name="vat_amt" type="text" id="vat_amt" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"   readonly=""/></td>
						--->
						<!--<td><strong>SubTotal :</strong></td>
						<td ><input name="subtotal" id="subtotal" type="text" value="<?php echo $amt; ?>" readonly="" class="form-control" style="width:100px; text-align:right;   font-weight:bold; "/></td>
						<td><div align="center"><strong>Discount :</strong></div></td>-->
						
						<td><strong>Subtotal :</strong></td>
						<td><input name="ftotal" id="ftotal" type="text"  value="<?php echo $amt; ?>"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control" readonly="" ></td>
						 
						
						<td><strong>Discount:</strong></td>
						<td><input name="discount" type="text" id="discount" value="0" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" /></td>
						
						
					</tr> 
					<tr>
						<td><strong>CGST Rate:</strong></td>
						<?php $gst=mysql_fetch_assoc(mysql_query("select * from mobile_gst"));?>
						<td><input name="cgst_r" type="text" id="cgst_r" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" value="<?php echo $gst['gst'];?>"  readonly=""/></td>
						
						<td><strong>CGST Amount:</strong></td>
						<td><input name="cgst_amt" type="text" id="cgst_amt" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"  /></td>
					
					</tr>
					<tr>
						<td><strong>SGST Rate:</strong></td>
						<td><input name="sgst_r" type="text" id="sgst_r" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" value="<?php echo $gst['gst'];?>"  readonly=""/></td>
						
						<td><strong>SGST Amount:</strong></td>
						<td><input name="sgst_amt" type="text" id="sgst_amt" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"    /></td> 
					</tr>
					<tr>
						
					
					<td><strong>Total:</strong></td>
						<td><input name="total" type="text" id="total" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"   readonly=""/></td>
						<td><strong>Taxable Value:</strong></td>
						<td><input name="tax_value" type="text" id="tax_value" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"   readonly=""/></td>
					</tr>
					</table><br><hr>
					<table width="95%" border="0" align="center" cellpadding="10" cellspacing="0"  id="duplicate" >
					<tr style="height:30px">	
						<td><strong>Finance</strong></td>
						<td><?php $select=mysql_query("select * from  finance"); ?>
                      	<select name="finance" id="finance" class="chosen-select form-control" style="width:140px;"  >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option  value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } ?>
                        </select></td>
						
						<td><strong>Down Payment:</strong></td>
						<td><input name="dp" type="text" id="dp" class="form-control" style="width:100px; font-weight:bold;"/></td>
					</tr>
					<tr style="height:30px">	
						
						<!--<td><strong>Insurance No :</strong></td>-->
						
						<td><strong>EMI :</strong></td>
						<td><input name="emi" type="text" id="emi" class="form-control" style="width:100px; font-weight:bold;"/></td>
						<td><strong>No Of EMI :</strong></td>
						<td><input name="noemi" type="text" id="noemi" class="form-control" style="width:100px; font-weight:bold;"/></td>
						<td><input name="insurance" type="hidden" id="insurance" class="form-control" style="width:100px; font-weight:bold;"/></td>
					</tr>
					<tr style="height:30px">	
						<td><strong>EMI Card Payment:</strong></td>
						<td><input name="emi_payment" type="text" id="emi_payment" class="form-control" style="width:100px; font-weight:bold;text-align:right;" value="0.00"  /><//></td>
						<!--<td><strong>Insurance No :</strong></td>-->
						
						<!--<td><strong>Final Amount :</strong></td>-->
						<td><input name="f_amount" type="hidden" id="f_amount" class="form-control" style="width:100px; font-weight:bold;text-align:right;" /></td>
					</tr>
					<tr style="height:30px">	
						<td></td>
					</tr>
					  <tr>
						<td ><strong>Cash Amount<br>(if Cash) :</strong></td>
						<td ><input name="cash" type="text" id="cash" class="form-control" value="0" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" onKeyUp="totalpayment()"/></td>
						<td ><strong>Cheque No <br>(if Cheque) :</strong></td>
						<td ><input name="cq_no" type="text" id="cq_no" class="form-control" style="width:100px; font-weight:bold;"/></td>
						
						 <td><div align="center"><strong>Cheque Amount <br>(if Cheque) :</strong></div></td>
						<td><input name="cq_amt" id="cq_amt" type="text"  value="0" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control"  onKeyUp="totalpayment()"></td>
						
						
					  </tr>
					   
					  <tr>
						<td ><strong>Card No <br>(if Card) :</strong></td>
						<td ><input name="card_no" type="text" id="card_no" class="form-control" style="width:100px; font-weight:bold;" ><//></td>
						
						 <td><div align="center"><strong>Card Amount <br>(if Card) :</strong></div></td>
						<td><input name="card_amt" id="card_amt" type="text"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" value="0" class="form-control" onKeyUp="totalpayment()"></></td>
						<td><div align="center"><strong>Card Holder<br> Name :</strong></div></td>
						<td><input name="c_holder" id="c_holder" type="text"  style="width:200px;  color:#333333; font-weight:bold; font-size:16px;" class="form-control" ></td>
					  </tr>
					  <tr style="height:40px">	
						<td></td>
					</tr>
                     <tr style="height:30px">
						<td><strong>Total Payment :</strong></td>
						<td><input type="text" name="payment" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" id="payment"value="0" class="form-control"  onKeyUp="balanceCalc()"/></td>
						
						<td><strong>Balance :</strong></td>
						<td><input name="balance" type="text" id="balance" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" value="<?php echo $amt; ?>" readonly=""/></td>
						<td ><strong>Due Date :</strong></td>
						<td ><div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy" style="width:200px;">
                                <input class="form-control" type="text" readonly=""  name="d_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr>
					    
						<td><strong>Description :</strong></td>
						<td><textarea  name="description"  id="description"  class="form-control" ></textarea></td>
						
							<td colspan="4" align="right">
						<?php  $wish=mysql_fetch_assoc(mysql_query("select * from wishesh")); ?>
                            <input type="text" name="wishesh" class="form-control" style="width:400px;" placeholder="Write Any Special Wishesh Here" Value="<?php echo $wish['wishesh']; ?>">
                        </td>
						
					
						
						
					    </tr>
						
					  <tr>
					    <td colspan="6" align="center">
                            <input type="submit" name="submit" value="Submit" class="form-control" style="background-color:#3399FF; color:white; width:100px; ">
                        </td>
					    </tr>
						
					</table>
				
                </form>
</div>  
     </div></div>
        
    <?php require_once('footer.php'); ?>
	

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
     <!-- END PAGE LEVEL SCRIPTS -->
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
</html>
