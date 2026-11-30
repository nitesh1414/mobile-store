<?php 
require_once("db.php");


if(isset($_POST['update']))
			{
			  
			// $query=mysql_query("INSERT INTO acc_entries(billnumber,supplier, acc,company,quantity,b_rate, mrp, total, date, due,vat,vat_amt, subtotal ,discount,payment, balance,ftotal, mode,count) VALUES ( '$bill','$supplier','$name','$company','$quantity','$brate', '$mrp','$total','$t_date','$due','$vat', '$v_amt', '$subtotal','$discount','$payment', '$balance','$ftotal','$mode',$j)");

				$acc=mysql_real_escape_string($_POST['acc']);
				$company=mysql_real_escape_string($_POST['company']);
				 $qq=($_POST['qq']);
				$quantity=mysql_real_escape_string($_POST['quantity']);
				$q= mysql_fetch_assoc(mysql_query("select * from  acc_avail  where acc_id=$acc AND cmp_id=$company "));
				 $q1=$q['quantity'] + $qq ;
				 $q2=$q1 - $quantity ; 
				$up=mysql_query("update acc_avail set quantity=$q2 where acc_id=$acc AND cmp_id=$company");

			
			     $edit1=   ("update  acc_sales set   acc='".$_POST['acc']."',company='".$_POST['company']."' ,quantity='".$_POST['quantity']."',s_rate='".$_POST['brate']."', mrp='".$_POST['mrp']."', total='".$_POST['total']."'  where id='".$_POST['id']."'  ");
			  
			 
			//$query1=mysql_query("insert into acc_transactions values(NULL,'$bill','entry','$ftotal','$payment','1','$supplier','','$t_date','$mode','$cq_no','$detail','$discount')") ;
				 
			   // $edit2=  ("update  acc_transactions set subtotal='".$_POST['total']."'  where bill_no='".$_POST['bill']."' && type='entry' ");
		 	  

			 if(mysql_query($edit1))
			{
				 header("Location:acc_sales_edit.php?id1=".$_POST['bill'] );
			}
				 
			}	
if(isset($_GET['id1']))
			 { 
			 $get=$_GET['id1'];
			//print_r($get); 
			$edit= mysql_fetch_assoc(mysql_query("select * from  acc_sales  where billnumber='$get' "));
		//	print_r($edit); 
			  }						
  
			if(isset($_POST['back']))
			{
				header("Location:acc_sales_edit.php?id1=".$_POST['bill'] );
			}
			 

?>
	 <script type="text/javascript" src="js/jquery.date_input.js"></script>
<link rel="stylesheet" href="js/date_input.css" type="text/css">
<link rel="stylesheet" href="js/chosen.css">
<script type="text/javascript">$(function() {
  $("#datefield").date_input();
   $("#due").date_input();
    $("#order_date").date_input();
	 $("#challan_date").date_input();
});</script>
<link rel="stylesheet" href="jqueryui.css">
<script src="jquery.js"></script>
<script src="jqueryui.js"></script>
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
	</script><?php require_once("sidebar.php");  ?>	
			<div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Edit Accessories Sales</h1>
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
					
                <form name="salesform" method="post" >
                  
                 <table width="80%"  border="0" align="center" cellspacing="2" cellpadding="10"  id="dynamictable">
                    
                    <tr height="30px">
                      <td align="right"><strong>Bill No :</strong>
                               </td>
					  <td align="left"><input name="bill" type="text" id="bill" class="form-control"readonly="" value="<?php echo $_GET['id'];?>" style="width:80px;">
					  </td>
				<!--	  <td><strong>Date :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dp3"  data-date="<?php echo date('d-m-Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input name="t_date" class="form-control" readonly="" id="datepicker11" type="text"  value=" <?php $selected_date=$edit['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?>" />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                 <!--           </div>
                       
					  </td>
					  <td><strong>Salesman :</strong></td>
					  <td><?php $select=mysql_query("select * from salesman_details"); ?>
                      	<select name="salesman" id="salesman" class="chosen-select form-control" style="width:120px;"  >
                       
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($edit['salesman'])){if($edit['salesman']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } ?>
                        </select></td>-->
					 </tr>
				<!--	 <tr>
					 
                     <td><strong>Customer Name :</strong></td>
					  <td><input name="customer" type="text"  class="form-control" readonly="" value="<?php echo $edit['customer_name'];?>" style="width:100px;"></td>
                      <td><strong>Address :</strong></td>
					  <td><textarea name="address"  class="form-control" style="width:150px;"><?php echo $edit['address'];?></textarea></td>
                      <td><strong>Contact :</strong></td>
					  <td><input name="contact" type="text"  class="form-control" value="<?php echo $edit['contact'];?>" style="width:150px;"></td>
					  
                    </tr>-->
                   
                   </table>
                  <br>
   <?php   $row= mysql_fetch_array(mysql_query("select * from acc_sales where id='".$_GET['id1']."'  ")); 
  
  ?>
				<input name="id" type="hidden" id="id" class="form-control" value="<?php echo $row['id'];?>" style="width:80px;">
				<div class="panel-body">
                            <div class="table-responsive">
                                 <table width="90%" border="0" align="center" cellspacing="0" cellpadding="0"  id="duplicate" >
  						<tr>
                      <td ><strong>Accessories:</strong></td>
                      <td ><?php $select=mysql_query("select * from category_details"); ?>
                      		<select name="acc" id="0"  class=" form-control" style="width:120px;"  >
						<?php $sel =mysql_fetch_assoc(mysql_query("select * from category_details where id='".$row['acc']."'"));
								  if(isset($sel['category_name'])) {  ?> 
                        <option <?php if(isset($sel['category_name'])) {echo "selected";}  ?> value="<?php echo $sel['id'] ?>"><?php echo $a=$sel['category_name']; ?></option>
						<?php }?>
						
						
                        <?php while($row1=mysql_fetch_array($select)) { ?>
                        	<option value="<?php echo $row1['id'] ?>"><?php echo $a=$row1['category_name']; ?></option>
                        <?php } ?>
                        </select>
						<td ><strong>&nbsp;Company : </strong></td>
                      <td >
                      		<select name="company" id="cmp" class=" form-control" style="width:120px;"  >
						<?php $sel =mysql_fetch_assoc(mysql_query("select * from company_details where id='".$row['company']."'"));
								  if(isset($sel['name'])) {  ?> 
                        <option <?php if(isset($sel['name'])) {echo "selected";}  ?> value="<?php echo $sel['id'] ?>"><?php echo $a=$sel['name']; ?></option>
						<?php }?>
						
						
                        <?php  $select=mysql_query("select * from company_details"); while($row1=mysql_fetch_array($select)) { ?>
                        	<option value="<?php echo $row1['id'] ?>"><?php echo $a=$row1['name']; ?></option>
                        <?php } ?>
                        </select>
						 </td>
                       <td><strong> &nbsp;Qty : </strong></div></td>
                     <td><input name="quantity" type="text" id="00" class="form-control" style="width:70px; " onKeyUp="callQKeyUp(this.id)" value="<?php echo (isset($row['quantity']))?$row['quantity']:'';?>"  />
					 <input name="qq" type="hidden" class="form-control" style="width:50px; " value="<?php echo (isset($row['quantity']))?$row['quantity']:'';?>" /></td>
					 
					  <td><strong> &nbsp;Buy Rate :</strong></td>
                     <td><input  name="brate" type="text" id="000"  class="form-control" style="width:70px;" onKeyUp="callRKeyUp(this.id)" value="<?php echo (isset($row['s_rate']))?$row['s_rate']:'';?>"></td>
                     </tr>
					 <tr style="height:70px;">
					  
                      
					  
					 <td><strong>MRP rate :</strong></td>
                      <td><input name="mrp" type="text" id="0000"  class="form-control" style="width:70px;"  value="<?php echo (isset($row['mrp']))?$row['mrp']:'';?>"></td>
					  
					<td  align="center"><strong>Total :</strong></td>
                      <td><input name="total" type="text" id="000000" class="form-control" readonly=""style="width:150px;text-align:right;" value="<?php echo (isset($row['total']))?$row['total']:'';?>"> 
					  	</tr>
						
					 
					   <tr style="height:100px">
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    
					    <td><div align="center">
                            <input type="submit" name="update" value="Update" class="form-control" style="background-color:#3399FF; color:white">
                        </div></td>
						<td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td><input type="submit" name="back" value="Back" class="form-control" style="background-color:#3399FF; color:white">   </td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    </tr>
					  </table>
					  
									 
                                   
                            </div>
                           
                        </div>
					 
					  
					  <table width="90%" border="0" align="center" cellpadding="10" cellspacing="0"  id="duplicate" style="display:none">
					  
					  <tr style="height:30px">
						<td><strong>Payment</strong></td>
						<td><input type="text" name="payment" style="width:100px; " id="payment"class="form-control"  onKeyUp="balanceCalc()"></td>
						<td><div align="left"><strong>Description</strong></div></td>
						<td rowspan="2"><textarea name="description" class="form-control" style="width:150px; height:40px; "></textarea></td>
						<td>&nbsp;</td>
						<td><div align="center"><strong>Sub Total</strong></div></td>
						<td colspan="3"><input name="subtotal" id="subtotal" type="text" readonly="" class="form-control" style="width:100px; text-align:right; color:#333333;  font-weight:bold; font-size:16px;"><!--<img src="assets/img/refresh.png" alt="Refresh"  align="left" onClick="updateSubtotal()">--></td>
						
					  </tr>
                     <!-- <tr style="height:30px">
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td><div align="center"><strong>Vat %</strong></div></td>
						<td><input name="vat" type="text" id="vat" value="no" style="width:100px; font-weight:bold;" autocomplete="off"  onKeyUp="updateTotal()"></td>
						<td>&nbsp;</td>
						<td><strong>Vat Amount</strong></td>
						<td><input name="vat_amt" type="text" id="vat_amt" style="width:100px; font-weight:bold;"></td>
					  </tr>-->
                      
					  <tr style="height:30px">
						<td>Balance:</td>
						<td><input name="balance" type="text" id="balance" class="form-control" style="width:100px; " value="0.00" readonly=""></td>
						<td>&nbsp;</td>
                        <td>&nbsp;</td>
						<td><div align="center"><strong>Discount</strong></div></td>
						<td><input name="vatamt" id="vatamt" type="text" value="0" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"class="form-control" onKeyUp="updateTotal()"></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr style="height:30px">
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					   <td><div align="center"><strong>Final Total </strong></div></td>
						<td><input name="ftotal" id="ftotal" type="text" readonly="" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control" onKeyUp="balanceCalc()"></td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    </tr>
					  <tr>
						<td width="55">Mode:</td>
						<td width="125"><select name="mode" class="form-control">
						<option value="cheque">Cheque</option>
						<option value="cash" selected>Cash</option>
						<option value="others">others</option>
						
						  </select></td>
						<td width="77">Due Date </td>
						<td width="195"><input type="text" id="due" name="due" class="form-control" class="date_input" value="<?php echo date('d-m-Y');?>" style="width:100px;"></td>
						<td width="77">&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    <td><div align="center">
                            <input type="submit" name="submit" value="Submit" class="form-control" style="background-color:#3399FF; color:white">
                        </div></td>
					    <td><input type="submit" name="add_new" value="Add New Product" class="form-control" style="background-color:#3399FF;color:white"  ></td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    </tr>
					</table>
				<table width="90%" border="0" align="center" cellpadding="10" cellspacing="0"  id="duplicate" style="display:none">
				 <tr style="height:30px">
						<td><strong>SubTotal :</strong></td>
						<td ><input name="subtotal" id="subtotal" type="text" value="<?php echo $amt; ?>" readonly="" class="form-control" style="width:100px; text-align:right;   font-weight:bold; "/></td>
						<td><strong>Vat% :</strong></td>
						<td><input name="vat" type="text" id="vat" class="form-control" value="no" style="width:100px; font-weight:bold;"   onKeyUp="updateTotal()"/></td>
						<td><strong>Vat Amount :</strong></td>
						<td><input name="vat_amt" type="text" id="vat_amt" class="form-control" style="width:100px; font-weight:bold;"/></td>
					  </tr>
                     <tr style="height:30px">
						<td><strong>Payment :</strong></td>
						<td><input type="text" name="payment" style="width:100px; " id="payment"class="form-control"  onKeyUp="balanceCalc()"/></td>
						
						<td><div align="center"><strong>Discount :</strong></div></td>
						<td><input  type="text" name="vatamt" id="discount" value="0" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"class="form-control" onKeyUp="updateTotal()"/></td>
						<td><strong>Balance :</strong></td>
						<td><input name="balance" type="text" id="balance" class="form-control" style="width:100px; " value="0.00" readonly=""/></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr style="height:30px">
					    <td ><strong>Mode :</strong></td>
						<td ><select name="mode" class="form-control">
						<option value="cash" selected>Cash</option>
						<option value="cheque">Cheque</option>
						<option value="credit">Credit Card</option>
						<option value="others">others</option>
						
						  </select></td>
						  							<td ><strong>Cheque No <br>(if Cheque) :</strong></td>
						<td ><input name="cq_no" type="text" id="cq_no" class="form-control" style="width:100px; font-weight:bold;"/></td>
						<td ><strong>Due Date :</strong></td>
						<td width="200px"><div  class="input-group input-append date" id="dp3" data-date="<?php echo date('d-m-Y');?>" data-date-format="dd-mm-yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="d_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>

					  
					    
					    </tr>
					   <tr>
					    <td >&nbsp;</td>
					  <td >&nbsp;</td><td >&nbsp;</td>
					  <td >&nbsp;</td>
					    <td   align="center">
                              <div align="center"><strong>Final Total :</strong></div></td>
						<td><input name="ftotal" id="ftotal" type="text" readonly="" value="<?php echo $amt; ?>"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control" onKeyUp="balanceCalc()"> 
                        </td>
					    
					    
					    </tr>
					  <tr>
					    
					    <td colspan="6" align="center">
                            <input type="submit" name="submit" value="Submit" class="form-control" style="background-color:#3399FF; color:white; width:100px; ">
                        </td>
					    
					    
					    </tr>
					</table>
                </form></td>
              </tr>
            </table>
			
		</td>
        
    </table></td>
  </tr>
</table>
</div>  
     </div></div>
        
    <?php require_once('footer.php'); ?>
	<!--<script src="assets/plugins/jquery-2.0.3.min.js"></script>-->
     <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/plugins/datepicker/js/bootstrap-datepicker.js"></script>
    <!--<script src="assets/plugins/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    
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
   <!-- GLOBAL SCRIPTS 
    <script src="assets/plugins/jquery-2.0.3.min.js"></script>
     <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    <!-- END GLOBAL SCRIPTS 


      <!-- PAGE LEVEL SCRIPT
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
