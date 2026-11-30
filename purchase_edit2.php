<?php  
require_once("db.php");

if(isset($_POST['update']))

            {
				//print_r($_POST);
			$bill=mysql_real_escape_string($_POST['bill']);
			$bill1=mysql_real_escape_string($_POST['bill1']);
			
			$supplier=mysql_real_escape_string($_POST['supplier']);
			$subtotal=mysql_real_escape_string($_POST['subtotal']);
			$vat=mysql_real_escape_string($_POST['vat']);
			$vat_amt=mysql_real_escape_string($_POST['vat_amt']);
			$balance=mysql_real_escape_string($_POST['balance']);
			 $discount=mysql_real_escape_string($_POST['vatamt']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$mode=mysql_real_escape_string($_POST['mode']);
			$ftotal=mysql_real_escape_string($_POST['ftotal']);
			//$cq_no=mysql_real_escape_string($_POST['cq_no']);
			$p_payment=mysql_real_escape_string($_POST['p_payment']);
			$cq_no=mysql_real_escape_string($_POST['cq_no']);
			$c_amt1=mysql_real_escape_string($_POST['c_amt1']);
			$cq_no2=mysql_real_escape_string($_POST['cq_no2']);
			$c_amt2=mysql_real_escape_string($_POST['c_amt2']);
			$cq_no3=mysql_real_escape_string($_POST['cq_no3']);
			$c_amt3=mysql_real_escape_string($_POST['c_amt3']);
			$cq_no4=mysql_real_escape_string($_POST['cq_no4']);
			$c_amt4=mysql_real_escape_string($_POST['c_amt4']);
			
			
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
			
			$count = $db->countOf("transactions", "bill_no='$bill1' AND type='entry' ");
		if($count!=0)
			{ 
			$sesquant=mysql_fetch_assoc(mysql_query("select * from bank_account"));
			$quant=$sesquant['f_amount'];
			$p=$quant + $p_payment;
			$quant=$p - $payment;
			$up=mysql_query("update bank_account set f_amount=$quant ");
			
			// $query="insert into transactions values(NULL,'$bill','entry','','$supplier','$subtotal','$vat','$vat_amt','$discount','$ftotal','$payment','$balance','$quant','$d_date','$mode','$t_date','$cq_no','','','','','')" ;
		 	 $edit1=   mysql_query("update  transactions set supplier='$supplier', subtotal='$subtotal',vat='$vat',vat_amt='$vat_amt',discount='$discount',ftotal='$ftotal',payment='$payment',balance='$balance',bank_balance='$quant',due='$d_date',mode='$mode',cq_no='$cq_no', bill_no='$bill'   where bill_no='$bill1' && type='entry' ");
			 
			  $edit3=mysql_query("update  stock_entries set supplier_id='$supplier',billnumber='$bill'  where billnumber='$bill1' ");
			 
		 	  $edit2= mysql_query("update  total_trans set bill_no='$bill', supplier='$supplier', subtotal='$ftotal', payment='$payment' ,bank_balance='$quant', cq_no='$cq_no',cq_2='$cq_no2',cq_3='$cq_no3',cq_4='$cq_no4',cq_amt='$c_amt1',cq2_amt='$c_amt2',cq3_amt='$c_amt3',cq4_amt='$c_amt4',cq1_date='$cq1_date',cq2_date='$cq2_date',cq3_date='$cq3_date',cq4_date='$cq4_date',supplier='$supplier'   where bill_no='$bill1' && type='entry' && count=1 "); 
			// $trans1=(mysql_query("select * from  total_trans where bill_no='$id' AND type='entry' AND count=2  ")); while($cc2=mysql_fetch_assoc($trans1)) {
			// $trans11=(mysql_query("update total_trans set bill_no='$id', supplier='$supplier', subtotal='$ftotal', payment='$payment' ,bank_balance='$quant', cq_no='$cq_no',cq_amt='$c_amt1',cq1_date='$cq1_date',supplier='$supplier'   where bill_no='$bill1' && type='entry' && count=2 && id='".$trans1['id']."'  ")); 
			// }
			 //  $dquery = mysql_query("DELETE FROM chequebook WHERE bill_no ='$bill1' AND type='mobile'");
			  
		 	 $ccc= mysql_query("update chequebook set supplier='$supplier',cq_no='$cq_no',amount='$c_amt1',date='$cq1_date' where id='".$_POST['id1']."' ");
		  $ccc2=mysql_query("update chequebook set supplier='$supplier',cq_no='$cq_no2',amount='$c_amt2',date='$cq2_date' where  id='".$_POST['id2']."' ");
			 $ccc3=mysql_query("update chequebook set supplier='$supplier',cq_no='$cq_no3',amount='$c_amt3',date='$cq3_date' where id='".$_POST['id3']."' ");
			 $ccc4=mysql_query("update chequebook set supplier='$supplier',cq_no='$cq_no4',amount='$c_amt4',date='$cq4_date' where id='".$_POST['id4']."' ");  
			 
			  $gst_r=mysql_real_escape_string($_POST['gst_r']);
				$cgst_amt=mysql_real_escape_string($_POST['cgst_amt']);
				$sgst_amt=mysql_real_escape_string($_POST['sgst_amt']);
			  $count1 = $db->countOf("gst_pur_trans", "billno='$bill1'");
		if($count1!=0)
			{ 
			$query2=mysql_query("update gst_pur_trans set  gst_r='$gst_r', cgst_amt='$cgst_amt', sgst_amt='$sgst_amt', total= '$ftotal',supplier= '$supplier' where billno='$bill1'") ; 
			}
			else{
			
			$query2=mysql_query("insert into gst_pur_trans set billno='$bill1', gst_r='$gst_r', cgst_amt='$cgst_amt', sgst_amt='$sgst_amt', total= '$ftotal',supplier= '$supplier' ") ; 
			}
			}
			else
			{
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from bank_account"));
			$quant=$sesquant['f_amount'];
			$quant=$quant - $payment;
			$up=mysql_query("update bank_account set f_amount=$quant ");
			
			  $edit3=mysql_query("update  stock_entries set supplier_id='$supplier',billnumber='$bill'  where billnumber='$bill1' ");
			 
			  $query="insert into transactions values(NULL,'$bill','entry','','$supplier','$subtotal','$vat','$vat_amt','$discount','$ftotal','$payment','$balance','$quant','$d_date','$mode','$t_date','$cq_no','','','','','','','','','','','','','','','')" ;
			if(mysql_query($query))
			{
				  $edit2=mysql_query("insert into total_trans values(NULL,'$bill','entry','$ftotal','$payment','$quant','1','$supplier','','$t_date','$bill','$mode','$cq_no','$c_amt1','$cq_no2','$c_amt2','$cq_no3','$c_amt3','$cq_no4','$c_amt4','','$cq1_date','$cq2_date','$cq3_date','$cq4_date')") ; 
				
			} 
			
			  $gst_r=mysql_real_escape_string($_POST['gst_r']);
				$cgst_amt=mysql_real_escape_string($_POST['cgst_amt']);
				$sgst_amt=mysql_real_escape_string($_POST['sgst_amt']);
			  $query2=mysql_query("insert into gst_pur_trans set billno='$bill' , gst_r='$gst_r', cgst_amt='$cgst_amt', sgst_amt='$sgst_amt', total= '$ftotal',supplier= '$supplier' ") ; 
			}
				 $c1=mysql_fetch_assoc(mysql_query("select * from chequebook  where cq_no='$cq_no'")) ; 
			  if($c1=='')
				{  
				 if($cq_no!='')
				{ $ccc=mysql_query("insert into chequebook values(NULL,'$cq_no','$cq1_date','$c_amt1','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no2!='')
				{ $ccc1=mysql_query("insert into chequebook values(NULL,'$cq_no2','$cq2_date','$c_amt2','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no3!='')
				{ $ccc2=mysql_query("insert into chequebook values(NULL,'$cq_no3','$cq3_date','$c_amt3','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no4!='')
				{ $ccc3=mysql_query("insert into chequebook values(NULL,'$cq_no4','$cq3_date','$c_amt4','$supplier','0','$bill','mobile','','')") ;}
				 header("Location:purchase_incmp.php");
			 
			 // $query1=mysql_query("insert into total_trans values(NULL,'$bill','entry','$ftotal','$payment','$quant','1','$supplier','','$t_date','$bill','$cq_no')") ;
				 }
				 
			}

if(isset($_GET['id1']))
			{
				  $id=$_GET['id1'];
				$_post=mysql_fetch_assoc(mysql_query("select * from stock_entries where billnumber='$id'"));
				 $select1=mysql_fetch_row(mysql_query("select sum(total) from stock_entries where billnumber='$id'"));
				   $amt=$select1[0];
					//echo $_post['date'];
				 $sid=$_post['supplier_id'];
				 $POST1=mysql_fetch_assoc(mysql_query("select * from supplier_details where id=$sid"));
				   $POST1['supplier_name'];
				   $edit= mysql_fetch_assoc(mysql_query("select * from  stock_entries  where billnumber='$id'"));
				    $edit23= mysql_fetch_assoc(mysql_query("select * from  gst_pur_trans  where billno='$id'"));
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
				 
	 $("#gst_r").change(function()
			{
				
				var  gst_r = parseFloat($("#gst_r").val());
				var ftotal = parseFloat($("#ftotal").val());
				
				var temp = parseFloat(ftotal) / (1+(parseFloat((gst_r)/100)));
				
				var sc = ftotal - temp;
				
				var cgst_amt = parseFloat( sc )/ 2;
				
				//var tot=(parseFloat(ftotal)* parseFloat(cgst_r)*2)/100;
				cgst_amt=Math.round(cgst_amt * 100) / 100;
				temp=Math.round(temp * 100) / 100; 
				$("#cgst_amt").val(cgst_amt); 
				$("#sgst_amt").val(cgst_amt);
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
	{		//if(parseFloat($("#payment").val()) > parseFloat($("#ftotal").val()))
			//$("#payment").val(parseFloat($("#ftotal").val()));
			
			var result= parseFloat($("#ftotal").val()) - parseFloat( $("#payment").val() );
			result=result.toFixed(2);
			$("#balance").val(result);
			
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
	</script>	
		
<?php require_once("sidebar.php");  ?>		<div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Edit Purchase</h1>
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
							  <input name="customer_name" type="hidden" class="form-control" style="width:130px;" value="<?php echo (isset($edit['custmer_name']))?$edit['custmer_name']:'';?>"/>
					  <td><input name="bill" type="text" id="bill" class="form-control" value="<?php echo $_GET['id1'];?>" style="width:80px;">
					  <input name="bill1" type="hidden" id="bill1" class="form-control" value="<?php echo $_GET['id1'];?>"></td>
					  <td><strong>Date :</strong></td>
					  <td> 
                            <div class="input-group input-append date"  data-date="<?php echo date('d-m-Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input name="t_date" class="form-control" readonly type="text"  value="<?php $selected_date=$_post['date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'm/d/Y', $selected_date );
			echo $t_date=$mysqldate;?>" />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div>
                       
					  </td>
                            
                     
                     
                      <td><strong>Supplier :</strong></td>
					  <td><?php $select=mysql_query("select * from supplier_details"); ?>
                      	<select name="supplier" id="customer2" readonly="" class="chosen-select form-control" style="width:120px;"  >
                       
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($POST1['id'])){if($POST1['id']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['supplier_name']; ?></option>
                        <?php } ?>
                        </select></td>
                      
					   
                    </tr>
					</table><br><br>
			<table width="90%" border="0" align="center" cellpadding="10" cellspacing="0"  id="duplicate" >
			
			  <?php   $POST2=mysql_fetch_assoc(mysql_query("select * from transactions where bill_no='".$edit['billnumber']."' && type='entry'")); ?>
			  
				 <tr style="height:30px">
						<td><strong>SubTotal :</strong></td>
						<td ><input name="subtotal" id="subtotal" type="text" value="<?php echo $amt; ?>" readonly="" class="form-control" style="width:100px; text-align:right;   font-weight:bold; "/></td>
						<td><div align="center"><strong>Discount :</strong></div></td>
						<td><input  type="text" name="vatamt" id="discount" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"class="form-control" onKeyUp="updateTotal()" value="<?php echo (isset($POST2['discount']))?$POST2['discount']:'';?>" /></td>
						<td   align="center">
                              <div align="center"><strong>Final Total :</strong></div></td>
						<td><input name="ftotal" id="ftotal" type="text"  value="<?php echo (isset($POST2['ftotal']))?$POST2['ftotal']:'';?>"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control" onKeyUp="balanceCalc()"  onClick="updateTotal()"> 
                        </td>
				</tr>
						<tr>
						<!--<td><strong>Vat% :</strong></td>-->
						<td><input name="vat" type="hidden" id="vat" class="form-control"  style="width:100px; font-weight:bold;" value="<?php echo (isset($POST2['vat']))?$POST2['vat']:'';?>"  onKeyUp="updateTotal()"/></td>
						<!--<td><strong>Vat Amount :</strong></td>-->
						<td><input name="vat_amt" type="hidden" id="vat_amt" class="form-control" style="width:100px; font-weight:bold;" value="<?php echo (isset($POST2['vat_amt']))?$POST2['vat_amt']:'';?>" /></td>
					  </tr>
					  
					   <tr style="height:30px">
					 <td><div align="right"><strong>GST Rate :</strong></div></td>
						<td><input  type="text" name="gst_r" id="gst_r" value="<?php echo (isset($edit23['gst_r']))?$edit23['gst_r']:'0';?>"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control"  /></td>
						<td><div align="right"><strong>Cgst Amount :</strong></div></td>
						<td><input  type="text"  name="cgst_amt"  id="cgst_amt" value="<?php echo (isset($edit23['cgst_amt']))?$edit23['cgst_amt']:'0';?>" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control" > </td>
						
						 <td   align="center">
                              <align="right"><strong>Sgst Amount :</strong></div></td>
						<td><input name="sgst_amt" id="sgst_amt" type="text"  value="<?php echo (isset($edit23['sgst_amt']))?$edit23['sgst_amt']:'0';?>" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control"  > 
                        </td>
						
						
						
						</tr>
						
						
                     <tr style="height:30px">
						<td><strong>Payment :</strong></td>
						<td><input type="text" name="payment" style="width:100px; " id="payment"class="form-control"  onKeyUp="balanceCalc()" value="<?php echo (isset($POST2['payment']))?$POST2['payment']:'';?>" /></td>
						<input type="hidden" name="p_payment" style="width:100px; " id="p_payment"class="form-control"    value="<?php echo (isset($POST2['payment']))?$POST2['payment']:'';?>"/>
						
						<td><strong>Balance :</strong></td>
						<td><input name="balance" type="text" id="balance" class="form-control" style="width:100px; " value="<?php echo (isset($POST2['balance']))?$POST2['balance']:'';?>"  readonly=""/></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr style="height:30px">
					  <td ><strong>Due Date :</strong></td>
						<td width="200px"><div  class="input-group input-append date"  data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" id="datepicker11" name="d_date" />
                            </div></td>
					    <td ><strong>Mode :</strong></td>
						<td ><select name="mode" class="form-control" style="width:100px;">
						<?php if(isset($POST2['mode'])) {  ?><option <?php if(isset($POST2['mode'])) {echo "selected";}  ?> value="<?php echo $POST2['mode'] ?>"><?php echo  $a=$POST2['mode']; ?></option>
							<?php }?>
						<option value="cash"  >Cash</option>
						<option value="cheque">Cheque</option>
						<option value="credit">Credit Card</option>
						<option value="others">others</option>
						</tr>
						 <?php  $t1=mysql_result(mysql_query("select max(id) from  total_trans where bill_no='".$edit['billnumber']."' && type='entry'  "),0);
						 $t =mysql_fetch_assoc(mysql_query("select * from  total_trans where id='$t1'"));
						  $tt =mysql_fetch_assoc(mysql_query("select * from  chequebook where bill_no='".$t['bill_no']."'")); ?>
					  <tr>
						<td align="right" ><strong>Cheque No 1<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no" type="text" class="form-control" style="width:150px; font-weight:bold;" value="<?php echo (isset($tt['cq_no']))?$tt['cq_no']:'';?>"/>
						<input name="cq1" type="hidden" class="form-control" value="<?php echo (isset($tt['cq_no']))?$tt['cq_no']:'';?>"/>
						<input name="id1" type="hidden" class="form-control" value="<?php echo (isset($tt['id']))?$tt['id']:'';?>"/>
						</td>
						<td align="right"><strong>Cheque Date :</strong></td>
						<td width="200px"><div  class="input-group input-append date" id="dp5" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="200px" class="form-control" type="text" readonly="" name="cq1_date" value="<?php if($tt['cq_no']!=''){ $selected_date=$tt['date'];
		  			$selected_date=strtotime( $selected_date );
					$mysqldate = date( 'm/d/Y', $selected_date );
					echo  $cq1_date=$mysqldate;} ?>"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 1 Amount :</strong></td>
						<td><input name="c_amt1" type="text" class="form-control" style="width:100px;" value="<?php echo (isset($tt['amount']))?$tt['amount']:'';?>" />
						</td>
					    
					    
					    </tr>
					    <?php  if(isset($tt['id'])) {  $tt1 =mysql_fetch_assoc(mysql_query("select * from  chequebook where bill_no='".$t['bill_no']."' and id>'".$tt['id']."' ")); }?>
						<tr>
						<td align="right" ><strong>Cheque No 2<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no2" type="text"  class="form-control" style="width:150px; font-weight:bold;" value="<?php echo (isset($tt1['cq_no']))?$tt1['cq_no']:'';?>"/>
						<input name="cq2" type="hidden"  class="form-control" value="<?php echo (isset($tt1['cq_no']))?$tt1['cq_no']:'';?>"/>
						<input name="id2" type="hidden" class="form-control" value="<?php echo (isset($tt1['id']))?$tt1['id']:'';?>"/>
						</td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq2_date"  value="<?php if($tt1['cq_no']!=''){ $selected_date=$tt1['date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'm/d/Y', $selected_date );
			echo  $cq2_date=$mysqldate;} ?>"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 2 Amount :</strong></td>
						<td><input name="c_amt2" type="text" class="form-control" style="width:100px;" value="<?php echo (isset($tt1['amount']))?$tt1['amount']:'';?>"/></td>
					    </tr>
						 <?php if(isset($tt1['id'])) { $tt2 =mysql_fetch_assoc(mysql_query("select * from  chequebook where bill_no='".$t['bill_no']."' and id>'".$tt1['id']."' ")); } ?>
						<tr>
					   <td align="right" ><strong>Cheque No 3<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no3" type="text" class="form-control" style="width:150px; font-weight:bold;" value="<?php echo (isset($tt2['cq_no']))?$tt2['cq_no']:'';?>"/>
						<input name="cq3" type="hidden" class="form-control" value="<?php echo (isset($tt2['cq_no']))?$tt2['cq_no']:'';?>"/>
						<input name="id3" type="hidden" class="form-control" value="<?php echo (isset($tt2['id']))?$tt2['id']:'';?>"/>
						</td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq3_date" value="<?php if($tt2['cq_no']!=''){ $selected_date=$tt['date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'm/d/Y', $selected_date );
			echo  $cq3_date=$mysqldate;} ?>"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 3 Amount :</strong></td>
						<td><input name="c_amt3" type="text" class="form-control" style="width:100px;" value="<?php echo (isset($tt2['amount']))?$tt2['amount']:'';?>" /></td>
					    </tr>
						 <?php if(isset($tt2['id'])) { $tt3 =mysql_fetch_assoc(mysql_query("select * from  chequebook where bill_no='".$t['bill_no']."' and id>'".$tt2['id']."' ")); } ?>
						<tr>
					  <td align="right" ><strong>Cheque No 4<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no4" type="text" class="form-control" style="width:150px; font-weight:bold;" value="<?php echo (isset($tt3['cq_no']))?$tt3['cq_no']:'';?>"/>
						<input name="cq4" type="hidden" class="form-control"  value="<?php echo (isset($tt3['cq_no']))?$tt3['cq_no']:'';?>"/>
						<input name="id4" type="hidden" class="form-control" value="<?php echo (isset($tt3['id']))?$tt3['id']:'';?>"/>
						</td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp4" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq4_date" value="<?php if($tt3['cq_no']!=''){ $selected_date=$tt3['date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'm/d/Y', $selected_date );
			echo  $cq4_date=$mysqldate;} ?>"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 4 Amount :</strong></td>
						<td><input name="c_amt4" type="text" class="form-control" style="width:100px;" value="<?php echo (isset($tt3['amount']))?$tt3['amount']:'';?>" /></td>
					    </tr>
					  <tr>
						<!--<tr>
						<td align="right" ><strong>Cheque No 1<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no" type="text" class="form-control" style="width:100px; font-weight:bold;"/></td>
						<td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp5" data-date="<?php echo date('d-m-Y');?>" data-date-format="dd-mm-yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq1_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 1 Amount :</strong></td>
						<td><input name="c_amt1" type="text" class="form-control" style="width:100px;" /></td>
					    
					    
					    </tr>
						<tr>
						<td align="right" ><strong>Cheque No 2<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no2" type="text"  class="form-control" style="width:100px; font-weight:bold;"/></td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp1" data-date="<?php echo date('d-m-Y');?>" data-date-format="dd-mm-yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq2_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 2 Amount :</strong></td>
						<td><input name="c_amt2" type="text" class="form-control" style="width:100px;" /></td>
					    </tr>
						<tr>
					   <td align="right" ><strong>Cheque No 3<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no3" type="text" class="form-control" style="width:100px; font-weight:bold;"/></td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp2" data-date="<?php echo date('d-m-Y');?>" data-date-format="dd-mm-yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq3_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 3 Amount :</strong></td>
						<td><input name="c_amt3" type="text" class="form-control" style="width:100px;" /></td>
					    </tr>
						<tr>
					  <td align="right" ><strong>Cheque No 4<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no4" type="text" class="form-control" style="width:100px; font-weight:bold;"/></td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp4" data-date="<?php echo date('d-m-Y');?>" data-date-format="dd-mm-yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq4_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 4 Amount :</strong></td>
						<td><input name="c_amt4" type="text" class="form-control" style="width:100px;" /></td>
					    </tr>
					  <tr>-->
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
