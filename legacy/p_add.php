<?php
require_once("db.php"); 

if(isset($_POST['submit']))

            {
				//print_r($_POST);
			$bill=mysql_real_escape_string($_POST['bill']);
			$supplier=mysql_real_escape_string($_POST['supplier']);
			$subtotal=mysql_real_escape_string($_POST['subtotal']);
			$vat=mysql_real_escape_string($_POST['vat']);
			$vat_amt=mysql_real_escape_string($_POST['vat_amt']);
			$balance=mysql_real_escape_string($_POST['balance']);
			 $discount=mysql_real_escape_string($_POST['vatamt']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$mode=mysql_real_escape_string($_POST['mode']);
			$ftotal=mysql_real_escape_string($_POST['ftotal']);
			$cq_no=mysql_real_escape_string($_POST['cq_no']);
			$c_amt1=mysql_real_escape_string($_POST['c_amt1']);
			$cq_no2=mysql_real_escape_string($_POST['cq_no2']);
			$c_amt2=mysql_real_escape_string($_POST['c_amt2']);
			$cq_no3=mysql_real_escape_string($_POST['cq_no3']);
			$c_amt3=mysql_real_escape_string($_POST['c_amt3']);
			$cq_no4=mysql_real_escape_string($_POST['cq_no4']);
			$c_amt4=mysql_real_escape_string($_POST['c_amt4']);
			
			$detail=mysql_real_escape_string($_POST['detail']);
			
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			
			 $selected_date=$_POST['d_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			 $d_date=$mysqldate;  
			 
			 $selected_date=$_POST['cq4_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			 $cq4_date=$mysqldate;
			 
			 $selected_date=$_POST['cq3_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			 $cq3_date=$mysqldate;
			 
			 $selected_date=$_POST['cq2_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			 $cq2_date=$mysqldate;
			 
			 $selected_date=$_POST['cq1_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			 $cq1_date=$mysqldate;
			
			 $sesquant=mysql_fetch_assoc(mysql_query("select * from bank_account"));
			$quant=$sesquant['f_amount'];
			$quant=$quant - $payment;
			$up=mysql_query("update bank_account set f_amount=$quant ");
			
			  $query="insert into transactions values(NULL,'$bill','entry','','$supplier','$subtotal','$vat','$vat_amt','$discount','$ftotal','$payment','$balance','$quant','$d_date','$mode','$t_date','$cq_no','','','','','','','','','','','','','','','','')" ; 
			if(mysql_query($query))
			{
				 $query1=mysql_query("insert into total_trans values(NULL,'$bill','entry','$ftotal','$payment','$quant','1','$supplier','','$t_date','$bill','$mode','$cq_no','$c_amt1','$cq_no2','$c_amt2','$cq_no3','$c_amt3','$cq_no4','$c_amt4','$detail','$cq1_date','$cq2_date','$cq3_date','$cq4_date')") ;
				//echo "<script>window.open('p_add.php?bid=$bill');</script>";
				//header("location:purchase_add.php?bill=$bill ");
				 
				if($cq_no!='')
				{ $ccc=mysql_query("insert into chequebook values(NULL,'$cq_no','$cq1_date','$c_amt1','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no2!='')
				{ $ccc1=mysql_query("insert into chequebook values(NULL,'$cq_no2','$cq2_date','$c_amt2','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no3!='')
				{ $ccc2=mysql_query("insert into chequebook values(NULL,'$cq_no3','$cq3_date','$c_amt3','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no4!='')
				{ $ccc3=mysql_query("insert into chequebook values(NULL,'$cq_no4','$cq3_date','$c_amt4','$supplier','0','$bill','mobile','','')") ;}
				 header("Location:purchase_incmp.php");
			 
			}
			else
			$error="Problem in Adding !" ;
		}

if(isset($_GET['bill']))
			{
				  $id=$_GET['bill'];
				$_post=mysql_fetch_assoc(mysql_query("select * from stock_entries where billnumber='$id'"));
				 $select1=mysql_fetch_row(mysql_query("select sum(total) from stock_entries where billnumber='$id'"));
				   $amt=$select1[0];
					//echo $_post['date'];
				 $sid=$_post['supplier_id'];
				 $POST1=mysql_fetch_assoc(mysql_query("select * from supplier_details where id='$sid'"));
				   $POST1['supplier_name'];
			}
			/*if($_GET['sql'])
			{
				echo $_GET['sql'];exit;
			}*/

?>

		<script src="js/jquery.min.js" type="text/javascript"></script>
		<script type="text/javascript" src="js/jquery.date_input.js"></script>
<link rel="stylesheet" href="js/date_input.css" type="text/css">
<link rel="stylesheet" href="js/chosen.css">
<link rel="stylesheet" href="jqueryui.css">
<script src="jquery.js"></script>
<script src="jqueryui.js"></script>
	<script>
	$("document").ready(function(){
	  $(function() {
					$( "#datepicker11" ).datepicker({
					  changeMonth: true,
					  changeYear: true,
					  numberOfMonths: 1,
					  showButtonPanel: true
					});
				});
				 
	 
});</script>
<script>
	
	function updateTotal()
	{ 
			//alert(1);
			var vatper = $(vat).val();
			//alert(vatper);
			if(vatper == 'no')
			{
					vatper = 0;
			}
			var subtot = parseFloat($("#subtotal").val());
			var fvatamt = parseFloat(subtot) * parseFloat(vatper) / 100;
			var ftotal = parseFloat(subtot) + parseFloat(fvatamt);
			fvat=fvatamt.toFixed(2);
			$("#vat_amt").val(fvat);
			ftotal=ftotal.toFixed(2);
			$("#ftotal").val(ftotal);
			 
			var ftotal1 = parseFloat(ftotal) - parseFloat($("#discount").val());
			ftotal1=ftotal1.toFixed(2);
			
			$("#ftotal").val(ftotal1);
			balanceCalc();
	}
	function balanceCalc()
	{		if(parseFloat($("#payment").val()) > parseFloat($("#ftotal").val()))
			$("#payment").val(parseFloat($("#ftotal").val()));
			
			var result= parseFloat($("#ftotal").val()) - parseFloat( $("#payment").val() );
			result=result.toFixed(2);
			$("#balance").val(result);
	}
	/*function balanceCalc1()
	{
			if(parseFloat($("#c_amt1").val()) > parseFloat($("#ftotal").val()))
			$("#c_amt1").val(parseFloat($("#ftotal").val()));
		
		//var result1= parseFloat($("#payment").val()) + parseFloat( $("#c_amt1").val() );
			//result1=result1.toFixed(2);
			//$("#payment").val(result);
			$("#payment").val(parseFloat($("#c_amt1").val()));
		
		var result= parseFloat($("#ftotal").val()) - parseFloat( $("#c_amt1").val());
			result=result.toFixed(2);
			$("#balance").val(result);
	}
	function balanceCalc2()
	{
			if(parseFloat($("#c_amt2").val()) > parseFloat($("#ftotal").val()))
			$("#c_amt2").val(parseFloat($("#ftotal").val()));
		
		var result1= parseFloat($("#payment").val()) + parseFloat( $("#c_amt1").val() + parseFloat( $("#c_amt2").val() );
			result1=result1.toFixed(2);
			$("#payment").val(result);
			//$("#payment").val(parseFloat($("#c_amt1").val()));
		
		var result= parseFloat($("#ftotal").val()) - parseFloat( $("#c_amt1").val() - parseFloat( $("#c_amt2").val());
			result=result.toFixed(2);
			$("#balance").val(result);
	}
function balanceCalc3()
	{
			if(parseFloat($("#c_amt3").val()) > parseFloat($("#ftotal").val()))
			$("#c_amt3").val(parseFloat($("#ftotal").val()));
		
		var result1= parseFloat($("#payment").val()) + parseFloat( $("#c_amt1").val() + parseFloat( $("#c_amt2").val() + parseFloat( $("#c_amt3").val());
			result1=result1.toFixed(2);
			$("#payment").val(result);
			//$("#payment").val(parseFloat($("#c_amt1").val()));
		
		var result= parseFloat($("#ftotal").val()) - parseFloat( $("#c_amt1").val() - parseFloat( $("#c_amt2").val() - parseFloat( $("#c_amt3").val());
			result=result.toFixed(2);
			$("#balance").val(result);
	}
function balanceCalc4()
	{
			if(parseFloat($("#c_amt4").val()) > parseFloat($("#ftotal").val()))
			$("#c_amt4").val(parseFloat($("#ftotal").val()));
		
		var result1= parseFloat($("#payment").val()) + parseFloat( $("#c_amt1").val() + parseFloat( $("#c_amt2").val() + parseFloat( $("#c_amt3").val() + parseFloat( $("#c_amt4").val() );
			result1=result1.toFixed(2);
			$("#payment").val(result);
			//$("#payment").val(parseFloat($("#c_amt1").val()));
		
		var result= parseFloat($("#ftotal").val()) - parseFloat( $("#c_amt1").val() - parseFloat( $("#c_amt2").val() -parseFloat( $("#c_amt3").val() -parseFloat( $("#c_amt4").val());
			result=result.toFixed(2);
			$("#balance").val(result);
	} */
	
		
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
			
			 });
	</script>	
	<?php require_once("sidebar.php");  ?>
			<div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Add Purchase</h1>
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
                  
                 <table width="80%"  border="0" align="center" cellspacing="2" cellpadding="10"  id="dynamictable">
                    
                   <tr height="30px">
                      <td >&nbsp;</td>
					  <td >&nbsp;</td>
                      <td><strong>Bill No :</strong>
                           
                      </td>
					  <td><input name="bill" type="text" id="bill" class="form-control" readonly="" value="<?php if(isset($_GET['bill'])) {echo $id;} ?>" style="width:80px;"></td>
					  <td><strong>Date :</strong></td>
					  <td> 
                            
                                
                                <input name="t_date" readonly="" class="form-control" type="text"  value="<?php if(isset($_GET['bill'])){
								$selected_date=$_post['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'm/d/Y', $selected_date );
								echo $dob=$mysqldate; } else { echo 1;}?>" />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            
                    </tr>
                     <tr>
                      
                     
                      <td><strong>Supplier :</strong></td>
					  <td><?php $select=mysql_query("select * from supplier_details"); ?>
                      	<select name="supplier" id="customer2" readonly="" class="chosen-select form-control" style="width:120px;"  >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($POST1['id'])){if($POST1['id']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['supplier_name']; ?></option>
                        <?php } ?>
                        </select></td>
                      
					  <td><div align="left"><strong> Address :</strong></div></td>
                      <td><textarea name="address1" id="address" readonly="" style="width:120px;" class="form-control"><?php if(isset($POST1['supplier_address'])) {echo $POST1['supplier_address'];} ?></textarea></td>
                      <td><div align="left"><strong>Vat Tin :</strong><br>
                              <br>
                       <strong> Contact :</strong></div></td>
                      <td><input name="vat_tin" type="text" id="vat_tin"  readonly="" style="width:120px;" class="form-control" value="<?php if(isset($POST1['vat'])) {echo $POST1['vat'];}?>"/>
                          <br>
                          <input name="contact1" type="text" id="contact1" readonly=""   style="width:120px;" class="form-control" value="<?php if(isset($POST1['supplier_contact1'])) {echo $POST1['supplier_contact1'];} ?>"/></td>
                    </tr>
					</table><br><br>
			<table width="90%" border="0" align="center" cellpadding="10" cellspacing="0"  id="duplicate" >
				 <tr style="height:30px">
						<td align="right"><strong>SubTotal :</strong></td>
						<td ><input name="subtotal" id="subtotal" type="text" value="<?php echo $amt; ?>" readonly="" class="form-control" style="width:100px; text-align:right;   font-weight:bold; "/></td>
						<td align="right"><strong></strong></td>
						<td><input name="vat" type="hidden" id="vat" class="form-control" value="no" style="width:100px; font-weight:bold;"   onKeyUp="updateTotal()"/></td>
						<td align="right"><strong></strong></td>
						<td><input name="vat_amt" type="hidden" id="vat_amt" class="form-control" style="width:100px; font-weight:bold;"/></td>
					  </tr>
                     <tr style="height:30px">
					 <td><div align="right"><strong>Discount :</strong></div></td>
						<td><input  type="text" name="vatamt" id="discount" value="0" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"class="form-control" onKeyUp="updateTotal()"/></td>
						<td><div align="right"><strong>Detail :</strong></div></td>
						<td><textarea  name="detail" style="width:180px;" class="form-control" ></textarea></td>
						
						 <td   align="center">
                              <align="right"><strong>Final Total :</strong></div></td>
						<td><input name="ftotal" id="ftotal" type="text"  value="<?php echo $amt; ?>"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control" onKeyUp="balanceCalc()"> 
                        </td>
						
						
						
						</tr>
					  <tr style="height:30px">
					    
						<td align="right"><strong>Payment :</strong></td>
						<td><input type="text" name="payment" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" id="payment" value="0" class="form-control"  onKeyUp="balanceCalc()"/></td>
						<td align="right"><strong>Balance :</strong></td>
						<td><input name="balance" type="text" id="balance" class="form-control" style="width:150px; " value="<?php echo $amt; ?>" readonly=""/></td>
						
						</tr>
					   <tr>
					   <td align="right"><strong>Due Date :</strong></td>
						<td width="200px"> <div class="input-group input-append date" id="dp1" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="d_date" class="form-control" id="datepicker11" type="text"  />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div>
						<!--<div  class="input-group input-append date" id="dp1" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="200px" class="form-control" type="text" readonly="" name="d_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>--></td>
						<td align="right"><strong>Mode :</strong></td>
						<td ><select name="mode" class="form-control" style="width:150px;">
						<option value="cash" selected>Cash</option>
						<option value="cheque">Cheque</option>
						<option value="credit">Credit Card</option>
						<option value="others">others</option>
						</select></td>
						</tr>
					   <tr>
						<td align="right" ><strong>Cheque No 1<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no" type="text" class="form-control" style="width:150px; font-weight:bold;"/></td>
						<td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp5" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq1_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 1 Amount :</strong></td>
						<td><input name="c_amt1" id="c_amt1" type="text" class="form-control" style="width:100px;" onKeyUp="balanceCalc1()" value="0.00"/></td>
					    
					    
					    </tr>
						<tr>
						<td align="right" ><strong>Cheque No 2<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no2" type="text"  class="form-control" style="width:150px; font-weight:bold;"/></td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq2_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 2 Amount :</strong></td>
						<td><input name="c_amt2" type="text" id="c_amt2" class="form-control" style="width:100px;" onKeyUp="balanceCalc2()" value="0.00"/></td>
					    </tr>
						<tr>
					   <td align="right" ><strong>Cheque No 3<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no3" type="text" class="form-control" style="width:150px; font-weight:bold;"/></td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq3_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 3 Amount :</strong></td>
						<td><input name="c_amt3" type="text" id="c_amt3" class="form-control" style="width:100px;" onKeyUp="balanceCalc3()" value="0.00"/></td>
					    </tr>
						<tr>
					  <td align="right" ><strong>Cheque No 4<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no4" type="text" class="form-control" style="width:150px; font-weight:bold;"/></td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp4" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq4_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 4 Amount :</strong></td>
						<td><input name="c_amt4" id="c_amt4" type="text" class="form-control" style="width:100px;" onKeyUp="balanceCalc4()"value="0.00"/></td>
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
