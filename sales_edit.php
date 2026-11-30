<?php 
require_once("db.php");


if(isset($_POST['update']))
			{
				 $bill=mysql_real_escape_string($_POST['bill']);
			$customer_name=mysql_real_escape_string($_POST['customer_name']);
			$customer_address=mysql_real_escape_string($_POST['customer_address']);
			 $ph_no=mysql_real_escape_string($_POST['ph_no']);
			 $salesman=$_SESSION['auth']['id'];
			//$salesman=mysql_real_escape_string($_POST['salesman']);
			$product=mysql_real_escape_string($_POST['product']);
			$cat=mysql_real_escape_string($_POST['cat']);
			$bar=mysql_real_escape_string($_POST['bar']);
			$m = mysql_fetch_array(mysql_query("SELECT * FROM company_model WHERE model='".$_POST['model']."'"));
			$model=mysql_real_escape_string($m['id']);
			$imei1=mysql_real_escape_string($_POST['imei1']);
			$imei2=mysql_real_escape_string($_POST['imei2']);
			$battery=mysql_real_escape_string($_POST['battery']);
			$charger=mysql_real_escape_string($_POST['charger']);
			$total=mysql_real_escape_string($_POST['ftotal']);
			//$price=mysql_real_escape_string($_POST['price']);
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			$selected_date1=$_POST['t_date1'];
		  	$selected_date1=strtotime( $selected_date1 );
			$mysqldate1 = date( 'Y-m-d', $selected_date1 );
			$t_date1=$mysqldate1;
			 $subtotal=mysql_real_escape_string($_POST['subtotal']);
			$finance=mysql_real_escape_string($_POST['finance']);
			$dp=mysql_real_escape_string($_POST['dp']);
			$emi=mysql_real_escape_string($_POST['emi']);
			$noemi=mysql_real_escape_string($_POST['noemi']);
			
			$insurance=mysql_real_escape_string($_POST['insurance']);
			$balance=mysql_real_escape_string($_POST['balance']);
			 $discount=mysql_real_escape_string($_POST['discount']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$p_payment=mysql_real_escape_string($_POST['p_payment']);
			$mode=mysql_real_escape_string($_POST['mode']);
			$cq_no=mysql_real_escape_string($_POST['cq_no']);
			$ftotal=mysql_real_escape_string($_POST['ftotal']);
			$color1=mysql_real_escape_string($_POST['color1']);
			$cq_amt=mysql_real_escape_string($_POST['cq_amt']);
			$cq_old=mysql_real_escape_string($_POST['cq_old']);
			$card_amt=mysql_real_escape_string($_POST['card_amt']);
			$card_no=mysql_real_escape_string($_POST['card_no']);
			$c_holder=mysql_real_escape_string($_POST['c_holder']);
			$vat='';
			$vat_amt='';
			$scost=mysql_real_escape_string($_POST['ftotal']);
			$cash=mysql_real_escape_string($_POST['cash']);
			$f_amount=mysql_real_escape_string($_POST['ftotal']);
			$emi_payment=mysql_real_escape_string($_POST['emi_payment']); 
			$cgst_amt=mysql_real_escape_string($_POST['cgst_amt']);
			$sgst_amt=mysql_real_escape_string($_POST['sgst_amt']);
			$tax_value=mysql_real_escape_string($_POST['tax_value']);
			
			 $selected_date1=$_POST['d_date'];
		  	$selected_date1=strtotime( $selected_date1 );
			$mysqldate1 = date( 'Y-m-d', $selected_date1 );
			$d_date =$mysqldate1;
			
			 $sesquant=mysql_fetch_assoc(mysql_query("select * from bank_account"));
			$quant=$sesquant['f_amount'];
			$p=$quant-$p_payment;
			
			$quant=$p + $payment;
			$up=mysql_query("update bank_account set f_amount=$quant ");
			
			  //$query="insert into stock_sales values(NULL,'$bill','$bar','$model','$product','$cat','$imei1','$imei2','$charger','$battery','$total','$price','$salesman','$customer_name','$customer_address','$ph_no','$t_date','$t_date')" ;
			   $edit1=  mysql_query("update  stock_sales set bar= '$bar', model_no='$model',product='$product',category='$cat',imei1='$imei1',imei2='$imei2',charger='$charger',battery='$battery',total='$subtotal',price ='$subtotal', salesman='$salesman',custmer_name='$customer_name',address='$customer_address',contact='$ph_no',date='$t_date',dob='$t_date1',colour='$color1'   where billnumber='$bill'  ");
			   
			  $count = $db->countOf("transactions", "bill_no='$bill' AND type='sales' ");
		if($count!=0)
			{ 
		 	
			 
			 //$query="insert into transactions values(NULL,'$bill','sales','$customer_name','','$subtotal','','','$discount','$ftotal','$payment','$balance','$quant','$d_date','$mode','$t_date','$cq_no','$finance','$dp','$emi','$insurance','$salesman')" ;
			//				$query1=mysql_query("insert into total_trans values(NULL,'$bill','sales','$ftotal','$payment','$quant','1','','$customer_name','$t_date','$bill','$cq_no')") ;
				    $edit2=  mysql_query("update  transactions set subtotal='$subtotal',discount='$discount',ftotal='$ftotal',payment='$payment',balance='$balance',bank_balance='$quant',due='$d_date',mode='$mode',cq_no='$cq_no',finance='$finance',dp='$dp',emi='$emi',noemi='$noemi',insurance='$insurance',salesman='$salesman',customer='$customer_name',date='$t_date',card_no='$card_no',card_amt='$card_amt',card_holder='$c_holder', cash='$cash', vat1='$vat',vat_amount='$vat_amt',sales_cost='$scost',emi_payment='$emi_payment'  where bill_no='$bill' && type='sales' "); 
				  
				  $gst=mysql_query("update gst_transaction set  subtotal='$subtotal',cgst_amt='$cgst_amt',sgst_amt='$sgst_amt',total='$ftotal', tax_value='$tax_value',payment='$payment', balance='$balance'  where  cust_name='$customer_name' and billno='$bill' ") ;
				  
				  
				  if($cq_no!='')
						{  
						$count = $db->countOf("cus_chequebook", "cq_no='$cq_no' AND bill_no='$bill' AND type='mobile' ");
						if($count==0){
						 $ccc=mysql_query("insert into cus_chequebook values(NULL,'$cq_no','$t_date','$cq_amt','$customer_name','0','$bill','mobile')") ;
						}
			 }
				  $edit2=  ("update  total_trans set subtotal='$subtotal' ,payment='$payment' ,bank_balance='$quant', cq_no='$cq_no',customer='$customer_name'  where bill_no='$bill' && type='sales' "); 
				  if(mysql_query($edit2))
			{
				header("Location:sales_view.php");
			}
			}
			else
			{
				
				$query="insert into transactions values(NULL,'$bill','sales','$customer_name','','$ftotal','','','$discount','$f_amount','$payment','$balance','$quant','$d_date','$mode','$t_date','$cq_no','$finance','$dp','$emi','$noemi','$insurance','$salesman','','$card_no','$card_amt','$c_holder','$cash','$vat','$vat_amt','$scost','$emi_payment')" ;
			if(mysql_query($query))
			{
				$query1=mysql_query("insert into total_trans values(NULL,'$bill','sales','$f_amount','$payment','$quant','1','','$customer_name','$t_date','$bill','$mode','$cq_no','','','','', '','', '','' ,'','','','')") ;
				
				 $gst=mysql_query("insert into gst_transaction values(NULL,'$bill','$subtotal','$cgst_amt','$sgst_amt','$ftotal', '$tax_value','$payment','$balance','$customer_name')") ;
				
					if($cq_no!='')
				{ $ccc=("insert into cus_chequebook values(NULL,'$cq_no','$t_date','$cq_amt','$customer_name','0','$bill','mobile')") ;}
			
			if(mysql_query($ccc))
			{
				header("Location:sales_view.php");
			}
				//echo "<script>window.open('add_sales_print.php?bid=$bill');</script>";
				//header("location:sales_view.php");
				//$msg="Sales Details Added !" ;
			}
				
			}

		}	
if(isset($_GET['id1']))
			 { 
			 $get=$_GET['id1'];
			//print_r($get); 
			$edit= mysql_fetch_assoc(mysql_query("select * from  stock_sales  where billnumber='$get' "));
			//	print_r($edit); 
			 					
   $POST2=mysql_fetch_assoc(mysql_query("select * from transactions where bill_no='".$edit['billnumber']."' && type='sales'")); 
					$POST3=mysql_fetch_assoc(mysql_query("select * from gst_transaction where billno='".$edit['billnumber']."' ")); 
			 }	
 ?>

		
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
					$( "#datepicker12" ).datepicker({
					  changeMonth: true,
					  changeYear: true,
					  numberOfMonths: 1,
					  showButtonPanel: true
					});
				 });
});</script>

		
		<script type="text/javascript" src="js/jquery-dynamic-form.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){	
				$("#duplicate").dynamicForm("#plus", "#minus", {limit:50, createColor: 'yellow',removeColor: 'red'});
				
			});
		</script>
		
		
	
		<!-- AJAX SUCCESS TEST FONCTION	
			<script>function callSuccessFunction(){alert("success executed")}
					function callFailFunction(){alert("fail executed")}
			</script>
		-->
		
		<script>	
	
		
		
		$(document).ready(function() {
			// SUCCESS AJAX CALL, replace "success: false," by:     success : function() { callSuccessFunction() }, 
			 $("#billnumber").focus();
			
			/*$("#"+quantity).keyup(function (e) {
			
			$("#"+total).val( parseInt( $("#"+qunatity).val()) * parseInt( $("#"+rate).val() ));
			if(parseInt($("#"+quantity).val()) > parseInt($("#"+avail).val()))
			$("#"+quantity).val(parseInt($("#"+avail).val()));
			
			});
			
			$("#"+rate).keyup(function (e) {
			
			$("#"+total).val( parseInt($("#"+quantity).val()) * parseInt($("#"+rate).val()) );
			if(parseInt($("#"+quantity).val()) > parseInt($("#"+avail).val()))
			$("#"+quatity).val(parseInt($("#"+avail).val()));
			
			});*/
			
			 $("#bar_code").blur(function()
			{
				
				 $.post('check_product_details.php', {stock_name: $(this).val() },
				function(data){
								$("#model_no").val(data.model_no);
								$("#imei_1").val(data.imei_1);
								$("#imei_2").val(data.imei_2);
								$("#battery_no").val(data.battery_no);
								$("#charger_no").val(data.charger_no);
								$("#total").val(data.total);
								$("#price").val(data.total);
								$("#product_name").val(data.product_name);
								$("#cat_name").val(data.cat_name);
								
							}, 'json');
			});
			
			$("#salesman").change(function()
			{
				 $.post('check_emp_details.php', {stock_name1: $(this).val() },
				function(data){
				
								$("#address").val(data.address);
								$("#contact1").val(data.contact1);
								//if(data.address!=undefined)
								//$("#0").focus();
								
							}, 'json');
			});
			
			$(document).ready(function() {
				var ftotal = parseFloat($("#total").val());
				var vatper= parseFloat($("#vat").val());
				var fvatamt = parseFloat(ftotal) / (1 +( parseFloat(vatper) / 100 ));
			var ftotal1 = parseFloat(ftotal) - parseFloat(fvatamt);
			//alert(ftotal1);
			ftotal2=ftotal1.toFixed(2);
			
			$("#vat_amt").val(ftotal2);
			
			var scost = parseFloat(ftotal) -  parseFloat(ftotal1);
			scost1=scost.toFixed(2);
			
			$("#scost").val(scost1);
			});
			
			
		});
	</script>
		
<script>
	
	function updateTotal()
	{ 
		var cgst_r = parseFloat($("#cgst_r").val());
				var ftotal = parseFloat($("#subtotal").val());
				
				var temp = parseFloat(ftotal) / (1+(parseFloat((cgst_r*2)/100)));
				
				var sc = ftotal - temp;
				
				var cgst_amt = parseFloat( sc )/ 2;
				
				//var tot=(parseFloat(ftotal)* parseFloat(cgst_r)*2)/100;
				cgst_amt=Math.round(cgst_amt * 100) / 100;
				temp=Math.round(temp * 100) / 100; 
				$("#cgst_amt").val(cgst_amt); 
				$("#sgst_amt").val(cgst_amt);
				//var tot1=(parseFloat(ftotal)+parseFloat(tot)+parseFloat(tot) ) ;
				
				$("#ftotal").val(ftotal); 
				$("#tax_value").val(temp);
	 	 
			 
			var ftotal1 = parseFloat($("#ftotal").val())  - parseFloat($("#discount").val());
			ftotal1=ftotal1.toFixed(2);
			
			$("#ftotal").val(ftotal1);
			 
			$("#f_amount").val(ftotal1);
			
			var ftotal = parseFloat($("#total").val());
			//	var vatper= parseFloat($("#vat").val());
			//	var fvatamt = parseFloat(ftotal) / (1 +( parseFloat(vatper) / 100 ));
			//var ftotal1 = parseFloat(ftotal) - parseFloat(fvatamt);
			//alert(ftotal1);
			//ftotal2=ftotal1.toFixed(2);
			
			//$("#vat_amt").val(ftotal2);
			
			//var scost = parseFloat(ftotal) -  parseFloat(ftotal1);
			//scost1=scost.toFixed(2);
			
			//$("#scost").val(scost1);
			
		 
			 
			//$("#vat_amt").val(ftotal2);
			
			//var scost = parseFloat(ftotal) -  parseFloat(ftotal1);
		//	scost1=scost.toFixed(2);
			
		//	$("#scost").val(scost1);
			 
			 
				
			
			balanceCalc();
			
			
			
			
	}
	function final_total()
	{ 
				var emi_payment = parseFloat($("#emi_payment").val());
				var total= parseFloat($("#ftotal").val());
				var ftotal1 = parseFloat(emi_payment) + parseFloat(total);
			//var ftotal1 = parseFloat($("#emi_payment").val()) + parseFloat($("#total").val());
			// alert(ftotal1);
			ftotal1=ftotal1.toFixed(2);
			
			$("#f_amount").val(ftotal1);
			$("#ftotal").val(ftotal1);
			$("#tax_value").val(ftotal1);
			balanceCalc();
	}
	function balanceCalc()
	{		
	if(parseFloat($("#payment").val()) > parseFloat($("#ftotal").val())){
			$("#payment").val(parseFloat($("#ftotal").val())); 
			var result= parseFloat($("#ftotal").val()) - parseFloat( $("#payment").val() );
			result=result.toFixed(2);
			$("#balance").val(result);
	}
	else 
	{
		
			var result= parseFloat($("#ftotal").val()) - parseFloat( $("#payment").val() );
			 
			result=result.toFixed(2);
			$("#balance").val(result);	
	}	
			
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
			
			});
	function totalpayment()
	{		
		var cq_amt = parseFloat($("#cq_amt").val());
		var cash = parseFloat($("#cash").val());
		var card_amt = parseFloat($("#card_amt").val());
		// alert(cq_amt);
	 
		var result= parseFloat(cq_amt) + parseFloat(cash) + parseFloat(card_amt);
			ftotal=result.toFixed(2);
			
			$("#payment").val(ftotal);
			 final_total();
		 
	}
	</script>	
<?php require_once("sidebar.php");  ?>	
			<div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Edit Sales</h1>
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
                      
                      <td><strong>Bill No :</strong>
                              <?php
					  $max = $db->maxOfAll("billnumber","stock_sales");
					  $max=$max+1;
					  $autobid=$max;
					  ?></td>
						<td><input name="bill" type="text" class="form-control"value="<?php echo (isset($edit['billnumber']))?$edit['billnumber']:'';?>" style="width:80px;" readonly /></td>
						 
					  <td><strong>Date :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="t_date"  id="datepicker12" class="form-control" style="width:100px;" type="text"  value="<?php $selected_date1=$edit['date'];
		  	$selected_date1=strtotime( $selected_date1 );
			$mysqldate1 = date( 'm/d/Y', $selected_date1 );
			echo $d_date =$mysqldate1;?>" />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div>
                       
					  </td> 
					  <td><b>  <b></td>
						<td> </td>
					    
                    </tr>
					
                     <tr>
						<td style="width:120px;"><b>Customer Name <b></td>
						<td><input name="customer_name" type="text" class="form-control" style="width:130px;" value="<?php echo (isset($edit['custmer_name']))?$edit['custmer_name']:'';?>"/></td>
						<td><b>Address <b></td>
						<td><textarea name="customer_address" class="form-control" style="width:120px;"> <?php echo (isset($edit['address']))?$edit['address']:'';?> </textarea></td>
						<td><b>Contact No <b></td>
						<td><input name="ph_no" type="text" class="form-control" style="width:120px;" value="<?php echo (isset($edit['contact']))?$edit['contact']:'';?>"/></td>
					</tr>
					
					<tr>
						<td align="right"><strong>Customer GST :</strong></td>
					  <td> 
                            <input name="bar"  id="gst" value="<?php echo (isset($edit['bar']))?$edit['bar']:'';?>" class="form-control" style="width:100px;" type="text"    /> 
					  </td> 
						<td><strong>D.O.B. :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dp1" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="t_date1"  id="datepicker11"  class="form-control" style="width:100px;" type="text"  value="<?php $selected_date1=$edit['dob'];
		  	$selected_date1=strtotime( $selected_date1 );
			$mysqldate1 = date( 'm/d/Y', $selected_date1 );
			echo $d_date =$mysqldate1;?>" />
                               
                            </div>
                       
					  </td> 
						<td><b>  <b></td>
						<td> </td>
					</tr>
					
					
					 <tr style="height:30px">	
						<td></td>
					</tr>
                   <!-- <tr>
                      <td><div align="left"><strong>Sale Man</strong></div></td>
                      <td><?php $select=mysql_query("select * from salesman_details"); ?>
                      	<select name="salesman" id="salesman" class="chosen-select form-control" >
                         <?php $P1=mysql_fetch_assoc(mysql_query("select * from salesman_details where id='".$edit['salesman']."'"));  ?>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<?php if(isset($edit['salesman'])) {  ?><option <?php if(isset($edit['salesman'])) {echo "selected";}  ?> value="<?php echo $edit['salesman'] ?>"><?php echo  $a=$P1['name']; ?></option>
							<?php } ?>
							<option   value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } ?>
                        </select></td>
                      <td><div align="left"><b>Address</b></div></td>
					  
                      <td><textarea name="eaddress1" id="address" style="width:120px;" class="form-control"><?php if(isset($P1['address'])) {echo $P1['address'];} ?></textarea></td>
                      <td><div align="left"><b>Contact</b></td>
                      <td><input name="econtact1" type="text" id="contact1"  style="width:120px;" class="form-control" value="<?php if(isset($P1['contact1'])) {echo $P1['contact1'];}?>">
                          </td>
                    </tr>-->
                   </table>
                  <br>

					<table width="95%" border="0" align="center" cellspacing="0" cellpadding="10"  id="duplicate" >
  						<tr>
                      
                    <!-- <td><input name="bar" type="hidden"  id="bar_code" class="form-control" value="<?php echo (isset($edit['bar']))?$edit['bar']:'';?>" style="width:120px; "/></td>
					<!-- <input name="vat[]" type="text"class="form-control" style="width:100px;"  onBlur ="alert('100')" >
					 </td>-->
					  <td ><strong>Product :</strong></td>
                      <td >
                      	<input type="text" name="product" id="product_name" value="<?php echo (isset($edit['product']))?$edit['product']:'';?>" class="form-control" style="width:120px;"/></td>
                       <td ><strong>Category : </strong></td>
                      <td >
                      	<input type="text" name="cat" id="cat_name" value="<?php echo (isset($edit['category']))?$edit['category']:'';?>" class="form-control" style="width:120px;"/></td>
                        
					  <td><strong> Model No :</strong></td>
                     <td>
					 <!---<input name="model" type="text" id="model_no" class="form-control" placeholder="" style="width:120px;" value="<?php 
					 $m = mysql_fetch_array(mysql_query("SELECT * FROM company_model WHERE id='".$edit['model_no']."'"));
					 echo (isset($m['model']))?$m['model']:'';?>">
					 --->
					 <select  name="model" id="model_no" class="chosen-select form-control" style="width:120px;"  >
                      
                         <?php $select1=mysql_query("select * from company_model"); 
						  while($row1=mysql_fetch_array($select1)) 
						{ ?>
						 <option <?php if($row1['id']==$edit['model_no']){ echo "selected" ; } ?> value="<?php echo $row1['model'] ?>"><?php echo  $row1['model']; ?></option>
                        <?php } ?>
                        </select>
					 
					 </td>
					 <td><strong> Colour :</strong></td>
                     <td><input name="color1" type="text" id="color1" class="form-control" placeholder="" style="width:120px;" value="<?php echo (isset($edit['colour']))?$edit['colour']:'';?>"></td>
                     </tr>
					 <tr style="height:70px;">
					 <td><div align="left"><strong>IMEI No :</strong></div></td>
                      <td><input name="imei1" type="text" placeholder="IMEI No 1" id="imei_1" class="form-control"  style="width:120px;" value="<?php echo (isset($edit['imei1']))?$edit['imei1']:'';?>"><br>
					  <input name="imei2" type="text" id="imei_2" placeholder="IMEI No 2" class="form-control"  style="width:120px;" value="<?php echo (isset($edit['imei2']))?$edit['imei2']:'';?>"></td>
                      
					  
					 <td><strong>Battery No :</strong></td>
                      <td><input name="battery" type="text" id="battery_no" class="form-control"  style="width:120px;"  value="<?php echo (isset($edit['battery']))?$edit['battery']:'';?>"></td>
					 <td><strong>Charger No :</strong></td>
						<td><input name="charger" type="text" id="charger_no" class="form-control" style="width:120px;"  value="<?php echo (isset($edit['charger']))?$edit['charger']:'';?>" ></td>
					<td  align="center"><strong>Subtotal :</strong></td>
                      <td> 
					  <input name="subtotal" type="text" id="subtotal" value="<?php echo (isset($POST2['subtotal']))?$POST2['subtotal']:'';?>" class="form-control" style="width:100px; text-align:right;   font-weight:bold; " onKeyUp="updateTotal()" > 
					  <!--<td width="50"><p><span><a id="minus" href=""  >[-]</a> <a id="plus" href="">[+]</a></span></p>
					 </td>-->
						</tr>
						
					 <tr style="height:50px">	
						<td></td>
					</tr>
					
					<tr>
					<td><strong>Discount:</strong></td>
					    <td  align="left">
					
                            <input type="text" name="discount" id="discount" class="form-control" style="width:100px; text-align:right;   font-weight:bold; "  value="<?php if($POST2['discount']!='') { echo (isset($POST2['discount']))?$POST2['discount']:'';}  ?>"   onKeyUp="updateTotal()"></td>	
					
						<td><strong>CGST Amount:</strong></td>
						<td>
						<input name="cgst_r" type="hidden" id="cgst_r" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"   
						value="<?php  $POST5=mysql_fetch_assoc(mysql_query("select gst from mobile_gst   ")); 
						echo $POST5['gst']; ?>" readonly="" />
						
						<input name="cgst_amt" type="text" id="cgst_amt" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"   value="<?php echo (isset($POST3['cgst_amt']))?$POST3['cgst_amt']:'';?>" readonly="" /></td>
						<td><strong>SGST Amount:</strong></td>
						<td><input name="sgst_amt" type="text" id="sgst_amt" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"   value="<?php echo (isset($POST3['sgst_amt']))?$POST3['sgst_amt']:'';?>" readonly=""/></td>
						
						<td > </td>
				</tr>
				<tr>
					<td><strong>Total Tax Amount:</strong></td>
					    <td  align="left">
					
                            <input type="text" name="ftotal" id="ftotal" class="form-control" style="width:100px; text-align:right;   font-weight:bold; "  value="<?php if($POST2['discount']!='') { echo (isset($POST2['ftotal']))?$POST2['ftotal']:'';}  ?>"  readonly=""></td>	
					
						<td><strong>Taxable Value:</strong></td>
						<td><input name="tax_value" type="text" id="tax_value" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"   value="<?php echo (isset($POST3['tax_value']))?$POST3['tax_value']:'';?>" readonly="" /></td>
						<td> </td>
						<td> </td>
						
						 
				</tr>
					  <tr style="height:50px">	
						<td></td>
					</tr> 
					  </table>
					  
					  <table width="95%" border="0" align="center" cellpadding="10" cellspacing="0"  id="duplicate" >
				 <tr style="height:30px">
						
						
						<td><strong>Finance</strong></td>
						<td>
						<?php $select=mysql_query("select * from finance"); ?>
                      	<select name="finance" id="finance" class="chosen-select form-control" width="150px" >
						
						<?php   if($POST2['finance']!=0) {  while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($POST2['finance'])){if($POST2['finance']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option><?php } ?>
                        <?php } else { ?>
						<option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option  value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } } ?>
                        
                        </select></td>
						</tr> <tr> 
						<td><strong>Down <br> Payment :</strong></td>
						<td><input name="dp" type="text" id="dp" class="form-control" style="width:100px; font-weight:bold;" value="<?php echo (isset($POST2['dp']))?$POST2['dp']:'';?>"/></td>
						
						<td><strong>EMI :</strong></td>
						<td><input name="emi" type="text" id="emi" class="form-control" style="width:100px; font-weight:bold;" value="<?php echo (isset($POST2['emi']))?$POST2['emi']:'';?>"/></td>
						<td><strong>No Of EMI :</strong></td>
						<td><input name="noemi" type="text" id="noemi" class="form-control" style="width:100px; font-weight:bold;" value="<?php echo (isset($POST2['noemi']))?$POST2['noemi']:'';?>"/></td>
					   <td><!---<input  type="hidden" name="vatamt" id="discount" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" value="0"class="form-control" onKeyUp="updateTotal()" value="<?php echo (isset($POST2['discount']))?$POST2['discount']:'';?>"/>----></td>
						<td><input name="insurance" type="hidden" id="insurance" class="form-control" style="width:100px; font-weight:bold;" value="<?php echo (isset($POST2['insurance']))?$POST2['insurance']:'';?>"/></td>
						
					  </tr>
					  <tr style="height:30px">	
						<td><strong>EMI Card Payment:</strong></td>
						<td><input name="emi_payment" type="text" id="emi_payment" class="form-control" style="width:100px; font-weight:bold;text-align:right;" value="<?php echo (isset($POST2['emi_payment']))?$POST2['emi_payment']:'0';?>"/><//></td>
						<!--<td><strong>Insurance No :</strong></td>
						
						<td><strong>Final Amount :</strong></td>-->
						<td><input name="f_amount" type="hidden" id="f_amount" class="form-control" style="width:100px; font-weight:bold;" value="<?php echo (isset($POST2['ftotal']))?$POST2['ftotal']:'';?>"/><td>
					</tr>
					  
					 <tr style="height:50px">	
						<td></td>
					</tr>
                     
					  
					   
					  <tr style="height:50px">
					  
						<td ><strong>Cheque No <br>(if Cheque) :</strong></td>
						<td ><input name="cq_no" type="text" id="cq_no" class="form-control" style="width:100px; font-weight:bold;" value="<?php echo (isset($POST2['cq_no']))?$POST2['cq_no']:'';?>"/>
						<input name="cq_old" type="hidden" id="cq_old" class="form-control" style="width:100px; font-weight:bold;" value="<?php echo (isset($POST2['cq_no']))?$POST2['cq_no']:'';?>"/></td>
					    <td><div align="center"><strong>Cheque Amount <br>(if Cheque) :</strong></div></td>
						<?php $cq= mysql_fetch_assoc(mysql_query("select * from  cus_chequebook  where bill_no='$get' AND type='mobile' AND cq_no='".$POST2['cq_no']."' ")); ?>
						<td><input name="cq_amt" id="cq_amt" type="text"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" value="<?php echo (isset($cq['cq_no']))?$cq['amount']:'0';?>" class="form-control" onKeyUp="totalpayment()" ></td>
					    
					  </tr>
					   <tr>
						<td ><strong>Cash <br>(if Cash) :</strong></td>
						<td ><input name="cash" type="text" id="cash" class="form-control" value="<?php echo (isset($POST2['cash']))?$POST2['cash']:'0';?>" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" onKeyUp="totalpayment()"/></td>
						
					</tr>
					  	<tr style="height:50px">
						<td ><strong>Card No <br>(if Card) :</strong></td>
						<td ><input name="card_no" type="text" id="card_no" class="form-control" style="width:100px; font-weight:bold;" value="<?php echo (isset($POST2['card_no']))?$POST2['card_no']:'';?>"/>
						</td>
					    <td><div align="center"><strong>Card Amount <br>(if Card) :</strong></div></td>
						<td><input name="card_amt" id="card_amt" type="text"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" value="<?php echo (isset($POST2['card_amt']))?$POST2['card_amt']:'0';?>" class="form-control" onKeyUp="totalpayment()"></td>
						<td><div align="center"><strong>Card Holder<br> Name :</strong></div></td>
						<td><input name="c_holder" id="c_holder" type="text"  style="width:200px; color:#333333; font-weight:bold; font-size:16px;" value="<?php echo (isset($POST2['card_holder']))?$POST2['card_holder']:'';?>" class="form-control" ></td>
					    
					  </tr>
					  <tr style="height:50px">	
						<td></td>
					</tr>
					  <tr style="height:50px">
						
						<td><strong>Payment :</strong></td>
						<td><input type="text" name="payment" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"  id="payment"class="form-control"  onKeyUp="balanceCalc()" value="<?php echo (isset($POST2['payment']))?$POST2['payment']:'';?>"/></td>
						<input type="hidden" name="p_payment" style="width:100px; " id="p_payment"class="form-control"    value="<?php echo (isset($POST2['payment']))?$POST2['payment']:'';?>"/>
						<td><strong>Balance :</strong></td>
						<td><input name="balance" type="text" id="balance" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"   value="<?php echo (isset($POST2['balance']))?$POST2['balance']:'';?>" readonly=""/></td>
						<td ><strong>Due Date :</strong></td>
						<td ><div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy" style="width:200px;">
                                <input class="form-control" type="text" readonly=""  name="d_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						 <td> </td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  
					  
						<tr><td colspan="3">
					   <div class="col-lg-8" align="center">
					 
					  <input type="submit" name="update" value="Update"  class="btn btn-primary dropdown-toggle"/> 
					  </div>
               </td> </tr>
					   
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
