<?php  
require_once("db.php");

if(isset($_POST['update']))

            {
				//print_r($_POST);
			$vat=mysql_real_escape_string($_POST['vat']);
			$v_amt=mysql_real_escape_string($_POST['v_amt']);
			$mode=mysql_real_escape_string($_POST['mode']);
			$subtotal=mysql_real_escape_string($_POST['subtotal']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$discount=mysql_real_escape_string($_POST['discount']);
			$detail=mysql_real_escape_string($_POST['detail']);
			$balance=mysql_real_escape_string($_POST['balance']);
			$ftotal=mysql_real_escape_string($_POST['ftotal']);
			$cq_no=mysql_real_escape_string($_POST['cq_no']);
			
			
			$selected_date=$_POST['due'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$due=$mysqldate;
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			
			
			// $query=mysql_query("INSERT INTO acc_entries(billnumber,supplier, acc,company,quantity,b_rate, mrp, total, date, due,vat,vat_amt, subtotal ,discount,payment, balance,ftotal, mode,count) VALUES ( '$bill','$supplier','$name','$company','$quantity','$brate', '$mrp','$total','$t_date','$due','$vat', '$v_amt', '$subtotal','$discount','$payment', '$balance','$ftotal','$mode',$j)"); 
		  	 $edit1=    mysql_query("update  acc_entries set subtotal='$subtotal',vat='$vat',vat_amt='$v_amt',discount='$discount',ftotal='$ftotal',payment='$payment',balance='$balance' ,due='$due',mode='$mode'  where billnumber='".$_POST['bill']."'  ");
			 //$query1=("insert into acc_transactions values(NULL,'$bill','entry','$ftotal','$payment','1','$supplier','','$t_date','$mode','$cq_no','$detail','$discount')") ;
		 	   $edit2=  ("update  acc_transactions set subtotal='$ftotal', payment='$payment'  , cq_no='$cq_no' ,detail='$detail',discount='$discount',mode='$mode'   where bill_no='".$_POST['bill']."' && type='entry' "); 
 
 
			 if(mysql_query($edit2))
			{
				if($cq_no!='')
						{  $ccc=mysql_query("update chequebook set cq_no='$cq_no', date='$due', amount='$payment'  where bill_no='".$_POST['bill']."' AND type='acc' ");}
				 header("Location:acc_purchase_view.php");
			}
			 // $query1=mysql_query("insert into total_trans values(NULL,'$bill','entry','$ftotal','$payment','$quant','1','$supplier','','$t_date','$bill','$cq_no')") ;
				 
				 
		}

if(isset($_GET['id1']))
			{
				  $id=$_GET['id1'];
				$_post=mysql_fetch_assoc(mysql_query("select * from acc_entries where billnumber='$id' "));
				 $select1=mysql_fetch_row(mysql_query("select sum(total) from acc_entries where billnumber='$id' "));
				   $amt=$select1[0];
					//echo $_post['date'];
				  
				   $edit= mysql_fetch_assoc(mysql_query("select * from acc_entries  where billnumber='$id'"));
			}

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
				
				$(function() {
					$( "#datepicker2" ).datepicker({
					  changeMonth: true,
					  changeYear: true,
					  numberOfMonths: 1,
					  showButtonPanel: true
					});
				});
				 
	 
});</script>

	<script>	
	
	function callQKeyUp(Qidname)
	{		
			var quantity = parseInt(Qidname,10);
			 var cmp = quantity - 1;
			 var brate =  quantity+1;
			 var srate =  brate+1;
			 var vat_amt = srate + 1;
			 var avail = vat_amt+1;
			  var total = avail+1;
			 var rowcount = parseInt((total+1)/5);
			 if(rowcount==0)
			 rowcount=1;
			
			 if(parseInt(Qidname)>0)
			 {
			 quantity="00"+quantity;
			 cmp="cmp"+cmp;
			 brate="000"+brate;
			 srate="0000"+srate;
			 vat_amt="vat_amt"+vat_amt;
			 avail="00000"+avail;
			 total="000000"+total
			 }
			 else
			 {
			  quantity="00";
			  cmp="cmp";
			  brate="000";
			  srate="0000";
			   vat_amt="vat_amt";
			  avail="00000";
			  total="000000";
			 }
						
			var result= parseFloat($("#"+quantity).val()) * parseFloat( $("#"+brate).val() );
			//alert(result);
			result=result.toFixed(2);
			$("#"+total).val(result);
			
			updateSubtotal();
	}
	function updateTotal()
	{ 
			//alert(1);
			var vatper = $(vatt).val();
			//alert(vatper);
			if(vatper == 'no')
			{
					vatper = 0;
			}
			var subtot = parseFloat($("#subtotal").val());
			var fvatamt = parseFloat(subtot) * parseFloat(vatper) / 100;
			var ftotal1 = parseFloat(subtot) + parseFloat(fvatamt);
			fvat=fvatamt.toFixed(2);
			$("#v_amt").val(fvat);
			ftotal1=ftotal1.toFixed(2);
			$("#ftotal").val(ftotal1);
			 
			var ftotal2 = parseFloat(ftotal1) - parseFloat($("#dis").val());
			ftotal2=ftotal2.toFixed(2);
			
			$("#ftotal").val(ftotal2);
			balanceCalc();
	}
	function balanceCalc()
	{		if(parseFloat($("#payment").val()) > parseFloat($("#ftotal").val()))
			$("#payment").val(parseFloat($("#ftotal").val()));
			
			var result= parseFloat($("#ftotal").val()) - parseFloat( $("#payment").val() );
			result=result.toFixed(2);
			$("#balance").val(result);
	}
	function updateSubtotal()
	{					
					var temp=0;
					for (i=7;i<=400;i=i+8)
					{
					if($("#000000"+i).length>0)
					{
					 temp=parseFloat(temp)+parseFloat($("#000000"+i).val());
				 	 
					}
					}
				
			
			var subtotal=parseFloat(temp);
			
			if($("#000000").length>0)
			{
			var firstrowvalue=$("#000000").val();
			
			subtotal=parseFloat(subtotal)+parseFloat(firstrowvalue);
			}
			subtotal=subtotal.toFixed(2);
			$("#subtotal").val(subtotal);
			$("#ftotal").val(subtotal);
			
			
}
	function callRKeyUp(Ridname)
	{
			 var brate = parseInt(Ridname,10);
			 var quantity =  brate-1;
			 var srate =  brate+1;
			  var vat_amt = srate+1;
			  var avail = vat_amt+1;
			
			 var total = avail+1;
			 
			 
			 callQKeyUp(brate-1)
			
	}
		$(document).ready(function() {
			// SUCCESS AJAX CALL, replace "success: false," by:     success : function() { callSuccessFunction() }, 
			 $("#billnumber").focus();
			
			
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
		
<?php require_once("sidebar.php");  ?>		<div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Edit Accessories Purchase</h1>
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
					  <td align="right"><strong>Bill No :</strong>
                              </td>
							  <input name="customer_name" type="hidden" class="form-control"  value="<?php echo (isset($edit['custmer_name']))?$edit['custmer_name']:'';?>"/>
					  <td align="left"><input name="bill" type="text" id="bill" Readonly="" class="form-control" value="<?php echo $_GET['id1'];?>" style="width:80px;"></td><td></td>
					<!--  <td><strong>Date :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('d-m-Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input name="t_date" class="form-control" id="datepicker11" type="text"  value="<?php echo date('d-m-Y');?>" />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                       
					  </td>
                            
                     
                     
                      <td><strong>Supplier :</strong></td>
					  <td><?php $select=mysql_query("select * from supplier_details"); ?>
                      	<select name="supplier" id="customer2" readonly="" class="chosen-select form-control" style="width:120px;"  >
                       
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($POST1['id'])){if($POST1['id']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['supplier_name']; ?></option>
                        <?php } ?>
                        </select></td>-->
                      
					   
                    </tr>
					</table><br><br>
			<table width="90%" style="margin-top:30px" border="0" align="center" cellpadding="0" cellspacing="0"  id="duplicate" >
			 <?php   $POST2=mysql_fetch_assoc(mysql_query("select * from acc_transactions where bill_no='".$edit['billnumber']."' && type='entry'")); ?>
					  <tr style="height:40px;">
					  <td align="center"><div ><strong>Sub Total</strong></div></td>
						<td ><input name="subtotal" id="subtotal" type="text" readonly="" value="<?php echo $amt; ?>" class="form-control" style="width:120px; text-align:right;"><!--<img src="assets/img/refresh.png" alt="Refresh"  align="left" onClick="updateSubtotal()">--></td>
						<td align="center"><div align="center"><strong>Vat %</strong></div></td>
						<td><input name="vat" type="text" id="vatt" value="no" class="form-control" style="width:100px; font-weight:bold;" autocomplete="off" value="<?php echo (isset($edit['vat']))?$edit['vat']:'';?>" onKeyUp="updateTotal()"></td>
						<td align="center"><strong>Vat Amount</strong></td>
						<td><input name="v_amt" class="form-control" type="text" id="v_amt" style="width:100px; font-weight:bold;" value="<?php echo (isset($edit['vat_amt']))?$edit['vat_amt']:'';?>"></td>
						
					</tr>
                     <tr style="height:60px">
						<td style="width:120px;"><strong>Payment</strong></td>
						<td><input type="text" name="payment" style="width:100px;"   id="payment"class="form-control"  onKeyUp="balanceCalc()" value="<?php echo (isset($edit['payment']))?$edit['payment']:'';?>"></td>
						<td><div align="center"><strong>Discount</strong></div></td>
						<td><input name="discount" id="dis" type="text" value="0" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"class="form-control" onKeyUp="updateTotal()" value="<?php echo (isset($edit['discount']))?$edit['discount']:'';?>"></td>
						<td style="width:120px;"><div ><strong>Description</strong></div></td>
						<td><textarea name="detail" class="form-control" style="width:150px; height:50px; "><?php echo (isset($POST2['detail']))?$POST2['detail']:'';?></textarea></td>
						
						
					  </tr>
                      
					  <tr style="height:50px">
						<td><strong>Balance</strong></td>
						<td><input name="balance" type="text" id="balance" class="form-control" style="width:100px; " value="<?php echo (isset($edit['balance']))?$edit['balance']:'';?>" readonly=""></td>
						<td><div align="center"><strong>Final Total </strong></div></td>
						<td><input name="ftotal" id="ftotal" type="text" readonly="" style="width:150px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control" onKeyUp="balanceCalc()" value="<?php echo $amt; ?>"></td>
					  </tr>
					  
					   <tr style="height:50px">
						<td align="center"><strong>Mode:</strong></td>
						<td><select name="mode" class="form-control"style="width:130px;">
						<?php if(isset($edit['mode'])) {  ?><option <?php if(isset($edit['mode'])) {echo "selected";}  ?> value="<?php echo $edit['mode'] ?>"><?php echo  $a=$edit['mode']; ?></option>
							<?php }?>
							<option value="cash" >Cash</option>
						<option value="cheque">Cheque</option>
						<option value="credit">Credit Card</option>
						<option value="others">others</option>
						</select></td>
						
						<td ><strong>Cheque Date </strong></td>
						<td > <div class="input-group input-append date" id="dp1" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="due" class="form-control" id="datepicker2" type="text"  style="width:100px; " value="<?php if($POST2['cq_no']!=''){ $selected_date= $edit['due'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'm/d/Y', $selected_date );
						 echo $dob=$mysqldate; }?>"/>
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div></td>
						<td  ><strong>Cheque No <br>(if Cheque) </strong></td>
						<td ><input name="cq_no" type="text" id="cq_no" class="form-control" style="width:150px; font-weight:bold;" value="<?php echo (isset($POST2['cq_no']))?$POST2['cq_no']:'';?>"/></td>
					  </tr>
					  
						
					  <tr style="height:50px">
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td><div align="center">
                             
                        </div></td>
					   <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    </tr>
					 <tr>
					    <td colspan="6" align="center">
                            <input type="submit" name="update" value="Update" class="form-control" style="background-color:#3399FF; color:white; width:100px; ">
                        </td>
					    
					    
					    </tr>
					</table>
				
                </form>
</div>  
     </div></div>
        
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
