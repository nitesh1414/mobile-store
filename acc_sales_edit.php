<?php 
require_once("db.php");


if(isset($_GET['id1']))
			 { 
			 $get=$_GET['id1'];
			//print_r($get); 
			$edit= mysql_fetch_assoc(mysql_query("select * from  acc_sales  where billnumber='$get' "));
		//	print_r($edit); 
			  }						
 if(isset($_POST['next']))
			{
				$customer=mysql_real_escape_string($_POST['customer']);
			$address=mysql_real_escape_string($_POST['address']);
			$contact=mysql_real_escape_string($_POST['contact']);
			$edit1=    mysql_query("update  acc_sales set customer_name='$customer',address='$address',contact='$contact'  where billnumber='".$_POST['bill']."'  ");
				header("Location:acc_sales_edit2.php?id1=".$_POST['bill'] );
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


<!-- <link rel="stylesheet" type="text/css" href="jquery.autocomplete.css" />-->
  <script>
// AJAX call for autocomplete 
$(document).ready(function(){
	$("#billnumber").change(function(){
		$.ajax({
		type: "POST",
		url: "readbillnumber.php",
		data:'keyword='+$(this).val(),
		beforeSend: function(){
			$("#billnumber").css("background","#FFF url(LoaderIcon.gif) no-repeat 165px");
		},
		success: function(data){
			$("#suggesstion-box").show();
			$("#suggesstion-box").html(data);
			$("#billnumber").css("background","#FFF");
		}
		});
	});
	/* $("#customer2").autocomplete("customer.php", {
		width: 160,
		autoFill: true,
		selectFirst: false
	}); 
	
	$("#customer2").blur(function(){
					//alert(1);
					var id = $("#customer2").val();
					//alert(id);
					$("#getdata").load("rd.php?id="+id);
				});*/
				
				

});
//To select country name

</script>
	
<script type="text/javascript">
$().ready(function() {
	
	
	function log(event, data, formatted) {
		$("<li>").html( !data ? "No match!" : "Selected: " + formatted).appendTo("#result");
	}
	
	function formatItem(row) {
		return row[0] + " (<strong>id: " + row[1] + "</strong>)";
	}
	function formatResult(row) {
		return row[0].replace(/(<.+?>)/gi, '');
	}
	
	
	/*$("#vat").autocomplete("vat.php", {
		width: 160,
		autoFill: true,
		selectFirst: false
	}); 
		
	$("#salesman").autocomplete("employee.php", {
		width: 160,
		autoFill: true,
		selectFirst: false
	});	*/

	
});


</script>

		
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
		
	/*	function callAutoComplete(idname)
	{
		$("#"+idname).autocomplete("stock.php", {
		width: 160,
		autoFill: true,
		mustMatch: true,
		selectFirst: false
	});
	} */
	
	function callAutoCompleteVat(idname)
	{
	
	$("#"+idname).autocomplete("vat.php", {
		width: 160,
		autoFill: true,
		mustMatch: true,
		selectFirst: false
	});
	
	
	
	}
	
	
	function checkDublicateName()
	{	var k=0;
				for (i=0;i<=400;i=i+5)
					{
					if($("#0"+i).length>0)
					{		$k=0;
							 for (j=0;j<=400;j=j+5)
							{
							if($("#0"+j).length>0 && $("#0"+i).val()==$("#0"+j).val())
							{
							 $k++;
							 
							}
							}
						if($k>1)
					{
					alert("Dublicate stock Entry. please remove new and add stock in existing one !");
					
					}
				 	 
					}
					}
	}

	function callAutoAsignValue(idname)
	{
			
			 var name1 = parseInt(idname,10);
			 
			var quantity1 = name1+1;
			var vat1 = quantity1+1
			 var rate1 =  quantity1+1;
			 var avail1 = rate1+1;
			 var total1 = avail1+1;
			
			 if(parseInt(idname)>0)
			 {
			 quantity1="00"+quantity1;
			 vat1 = "vat0"+vat1
			 rate1="000"+rate1;
			 avail1="0000"+avail1;
			 total1="00000"+total1;
			 
			 }
			 else
			 {
			  quantity1="00";
			  vat1 = "vat0";
			  rate1="000";
			  avail1="0000";
			  total1="00000";
			  
			 }
			 
				 $.post('check_sales_details.php', {stock_name: $("#"+idname).val() },
				function(data){
								
								$("#"+rate1).val(data.rate);
								$("#"+avail1).val(data.availstock);
								//$("#"+vat1).focus();
							}, 'json');
							
						checkDublicateName();	
							
	}
	
	
	function callQKeyUp(Qidname)
	{		
				 
			 var quantity = parseInt(Qidname,10);
			 //alert(quantity);
			 
			 var vat = quantity-1;
			 
			 //alert (vat);
			 var rate =  quantity+1;
			 
			 var avail = rate+1;
			 var total = avail+1;
			 var rowcount = parseInt((total+1)/5);
			 if(rowcount==0)
			 rowcount=1;
			
			 if(parseInt(Qidname)>0)
			 {
			 quantity="00"+quantity;
			 vat = "000000"+vat;
			 rate="000"+rate;
			 avail="0000"+avail;
			 total="00000"+total
			 }
			 else
			 {
			  quantity="00";
			  vat = "000000";
			  rate="000";
			  avail="0000";
			  total="00000";
			  
			  
			 }
			 
			 //alert(vat);
			 //alert("quantity::"+quantity);
			 //alert("rate::"+rate);
			var result1= parseFloat($("#"+quantity).val()) * parseFloat( $("#"+rate).val() );
			
			/*var vatper = $("#"+vat).val();
			
			if(vatper == 'no')
			{
					vatper = 0;
			}
			
			
			var fvatamt = parseFloat(result1) * parseFloat(vatper) / 100;
			//alert(fvatamt);
			//$("#vat_amt").val(fvatamt);
			var result = parseFloat(result1) + parseFloat(fvatamt); */
			result1=result1.toFixed(2);
			$("#"+total).val(result1);
			if(parseFloat($("#"+quantity).val()) > parseFloat($("#"+avail).val()))
			$("#"+quantity).val(parseFloat($("#"+avail).val()));
			
			updateSubtotal();
			
	}
	function updateSubtotal()
	{					
					var temp=0;
					for (i=6;i<=400;i=i+7)
					{
					if($("#00000"+i).length>0)
					{
					 temp=parseFloat(temp)+parseFloat($("#00000"+i).val());
				 	 
					}
					}
				
			
			var subtotal=parseFloat(temp);
			
			if($("#00000").length>0)
			{
			var firstrowvalue=$("#00000").val();
			
			subtotal=parseFloat(subtotal)+parseFloat(firstrowvalue);
			}
			subtotal=subtotal.toFixed(2);
			$("#subtotal").val(subtotal); 
	}
	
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
			 
			 var ftotal1 = parseFloat(ftotal)- parseFloat($("#vatamt").val());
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
	function callRKeyUp(Ridname)
	{
			var rate = parseInt(Ridname,10);
			var vat = rate-2
			 var quantity =  rate-1;
			 var avail = rate+1;
			 var total = avail+1;
			 
			 if(parseInt(Ridname)>0)
			 {
			 quantity="00"+quantity;
			 vat = "000000"+vat;
			 rate="000"+rate;
			 avail="0000"+avail;
			 total="00000"+total
			 
			 }
			 else
			 {
			  quantity="00";
			  vat = "000000";
			  rate="000";
			  avail="0000";
			  total="00000";
			  
			 }
			
			var result1= parseFloat($("#"+quantity).val()) * parseFloat( $("#"+rate).val() );
			
			
			/*var vatper = $("#"+vat).val();
			
			if(vatper == 'no')
			{
					vatper = 0;
			}
			
			var fvatamt = parseFloat(result1) * parseFloat(vatper) / 100;
			//alert(fvatamt);
			//$("#vat_amt").val(fvatamt);
			var result = parseFloat(result1) + parseFloat(fvatamt); */
			result1=result1.toFixed(2);
			$("#"+total).val(result1);
			if(parseFloat($("#"+quantity).val()) > parseFloat($("#"+avail).val()))
			$("#"+quantity).val(parseFloat($("#"+avail).val()));
			
			updateSubtotal();
	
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
                      <td><strong>Bill No :</strong>
                               </td>
					  <td><input name="bill" type="text" id="bill" class="form-control"readonly="" value="<?php echo $_GET['id1'];?>" style="width:80px;"></td>
					  <td><strong>Date :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dp3"  data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="t_date" class="form-control" readonly="" id="datepicker11" type="text"  value=" <?php $selected_date=$edit['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'm/d/Y', $selected_date );
								echo $dob=$mysqldate; ?>" />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div>
                       
					  </td>
					  <!--<td><strong>Salesman :</strong></td>
					  <td><?php $select=mysql_query("select * from salesman_details"); ?>
                      	<select name="salesman" id="salesman" class="chosen-select form-control" style="width:120px;"  >
                       
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($edit['salesman'])){if($edit['salesman']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } ?>
                        </select></td>-->
					 </tr>
					 <tr>
					 
                     <td><strong>Customer Name :</strong></td>
					  <td><input name="customer" type="text"  class="form-control" value="<?php echo $edit['customer_name'];?>" style="width:100px;"></td>
                      <td><strong>Address :</strong></td>
					  <td><textarea name="address"  class="form-control" style="width:150px;"><?php echo $edit['address'];?></textarea></td>
                      <td><strong>Contact :</strong></td>
					  <td><input name="contact" type="text"  class="form-control" value="<?php echo $edit['contact'];?>" style="width:150px;"></td>
					  
                    </tr>
					 
                   </table>
                  <br>
						<div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            
                                            <th>Accessories</th>
											<th  >Company</th>
											<th  style="text-align:right">Sales Rate</th>
											<th   style="text-align:right">MRP Rate</th>
											<th style="text-align:right" >Total</th>
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
											<th  style="text-align:right">Action </th>
											<?php } ?>
                                        </tr>
                                    </thead>	
                                    <tbody>
                                       <?php   $a= (mysql_query("select * from acc_sales where billnumber='".$edit['billnumber']."'  "));  
   while($row=mysql_fetch_array($a)) {?>
                                        <tr> 
										<td  ><?php 
										$P1=mysql_fetch_assoc(mysql_query("select * from category_details where id='".$row['acc']."'")); 
										echo $P1['category_name'];?></td>
											<td  ><?php 
										$P2=mysql_fetch_assoc(mysql_query("select * from company_details where id='".$row['company']."'")); 
										echo $P2['name'];?></td>
											<td  width="10%" style="text-align:right"><?php echo  $row['s_rate'];?></td>
											 <td  width="10%"style="text-align:right"><?php echo  $row['mrp'];?></td>
											 <td  width="13%" style="text-align:right"><?php echo  $row['total'];?></td>
							 
							<?php if($_SESSION['auth']['role']=='admin' ) { ?>
							<td width="8%" align="center"><!--<a onclick="return confirm('Do You really want to delete?')" href="acc_purchase_view.php?delete=<?php echo $row['billnumber']; ?>"><img src="assets/img/delete.png"  alt="delete"></a> |--><a onclick="return confirm('Do You really want to delete?')" href="delete_s_acc.php?id=<?php echo $row['id']; ?>&table=acc_sales&return=acc_sales_edit.php?id1=<?php echo $_GET['id1'];?>"><img src="assets/img/delete.png"  alt="delete"></a> | <a   href="acc_sales_edit1.php?id=<?php echo $row['billnumber'];?>&id1=<?php echo $row['id'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>
							<?php } ?>
                                        </tr>
									<?php } ?> 
									</tbody>
                                </table>
									  
                            <div  align="center"><input type="submit" name="next" value="Next" class="form-control" style="background-color:#3399FF; color:white;width:200px;">
                        </div>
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
