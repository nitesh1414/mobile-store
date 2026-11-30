<?php require_once("sidebar.php"); ?>


		<link rel="stylesheet" href="js/template.css" type="text/css" media="screen" title="no title" charset="utf-8" />
		<script src="js/jquery.min.js" type="text/javascript"></script>
		<script type="text/javascript" src="js/jquery.date_input.js"></script>
<link rel="stylesheet" href="js/date_input.css" type="text/css">
<link rel="stylesheet" href="js/chosen.css">
<script type="text/javascript">$(function() {
  $("#datefield").date_input();
   $("#due").date_input();
    $("#order_date").date_input();
	 $("#challan_date").date_input();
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
			
			 $("#0").blur(function()
			{
			
				 $.post('check_sales_details.php', {stock_name: $(this).val() },
				function(data){
				
								$("#0000").val(data.availstock);
								//if(data.address!=undefined)
								//$("#0").focus();
								
							}, 'json');
			});
			
			$("#salesman").blur(function()
			{
			
				 $.post('check_emp_details.php', {stock_name1: $(this).val() },
				function(data){
				
								$("#eaddress").val(data.address);
								$("#econtact1").val(data.contact1);
								//if(data.address!=undefined)
								//$("#0").focus();
								
							}, 'json');
							
							
					

			
			});
			
			
			
		});
	</script>	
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
					
                <form name="salesform" method="post" >
                  
                 <table width="80%"  border="0" align="center" cellspacing="2" cellpadding="10"  id="dynamictable">
                    
                    <tr height="30px">
                      <td >&nbsp;</td>
					  <td >&nbsp;</td>
                      <td><strong>Bill No :</strong>
                              <?php
					  $max = $db->maxOfAll("billnumber","stock_entries");
					  $max=$max+1;
					  $autobid=$max;
					  ?>
                      </td>
					  <td><input name="bill" type="text" id="bill" class="form-control" value="<?php echo $autobid; ?>" style="width:80px;"></td>
					  <td><div align="left"><strong>Date :</strong></div></td>
					  <td><input type="text" id="datefield" name="date" class="form-control" value="<?php echo date('d-m-Y');?>" style="width:130px;"></td>
					  
                    </tr>
                    
                    
                    
                    <tr>
                      
                     
                      <td><strong>Supplier :</strong></td>
					  <td><?php $select=mysql_query("select * from supplier_details"); ?>
                      	<select name="customer1" id="customer2" class="chosen-select form-control" style="width:120px;"  >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option value="<?php echo $row['id'] ?>"><?php echo $a=$row['supplier_name']; ?></option>
                        <?php } ?>
                        </select></td>
                      
					  <td><div align="left"><strong> Address :</strong></div></td>
                      <td><textarea name="address1" id="address" style="width:100px;" class="form-control"></textarea></td>
                      <td><div align="left"><strong>Vat Tin :</strong><br>
                              <br>
                       <strong> Contact :</strong></div></td>
                      <td><input name="vat_tin" type="text" id="vat_tin"  readonly="" style="width:80px;" class="form-control">
                          <br>
                          <input name="contact1" type="text" id="contact1"  value="" style="width:80px;" class="form-control" ></td>
                    </tr>
					 
                    <!--<tr>
                      <td></td>
                      <td></td>
                      <td>&nbsp;</td>
                      <td><div align="left"><strong>Sale Man</strong></div></td>
                      <td><?php $select=mysql_query("select * from salesman_details"); ?>
                      	<select name="salesman" id="salesman" class="chosen-select form-control" >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } ?>
                        </select></td>
                      <td><div align="left">Address</div></td>
                      <td><textarea name="eaddress1" id="eaddress" style="width:100px;" class="form-control"></textarea></td>
                      <td><div align="left">Contact1
                       </td>
                      <td><input name="econtact1" type="text" id="econtact1"  value="" class="form-control" style="width:80px;">
                          </td>
                    </tr>-->
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td><div align="left"></div></td>
                      <td>&nbsp;</td>
                      <td><div align="left"></div></td>
                      <td>&nbsp;</td>
                      <td><div align="left"></div></td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                    </tr>
                   </table>
                  <br>

					<table width="90%" border="0" align="center" cellspacing="0" cellpadding="0"  id="duplicate" >
  						<tr>
                      <td ><strong>Product</strong></td>
                      <td ><?php $select=mysql_query("select * from stock_avail"); ?>
                      	<select name="name[]" id="0" class="chosen-select form-control" style="width:120px;" onFocus="callAutoComplete(this.id)"  onBlur="callAutoAsignValue(this.id)" >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } ?>
                        </select>
                       <td><strong>Bar Code</strong></div>
                      </td>
                     <td><textarea name="vat[]" id="0000000" class="form-control" style="width:150px; height:40px; "></textarea>
					<!-- <input name="vat[]" type="text"class="form-control" style="width:100px;"  onBlur ="alert('100')" >
					 </td>
					  <td><strong>Model No</strong></td>
                     <td><input name="model[]" type="text" id="0000000" class="form-control" placeholder="" style="width:50px;" ></td>-->
                      <td><div align="left"><strong>Quantity</strong></div></td>
                      <td><input name="quantity[]" type="text" id="00" class="form-control"  style="width:50px;" onKeyUp="callQKeyUp(this.id)"></td>
                      
					  <td><div align="left"><strong>Rate:</strong></div></td>
                      <td><input name="rate[]" type="text" id="000" class="form-control"  style="width:50px;" onKeyUp="callRKeyUp(this.id)"  ></td>
					  <td><strong>Model No :</strong></td>
						<td><input name="avail[]" type="text" id="0000" class="form-control" style="width:70px;"  value="" ></td>
                      <td><div align="left"><strong>Total:</strong></div></td>
                      <td><input name="total[]" type="text" id="00000" readonly="" class="form-control" value="" style="width:100px;text-align:right;" >  
                      </td>
                      <td width="50"><p><span><a id="minus" href=""  >[-]</a> <a id="plus" href="">[+]</a></span></p>
					 </td>
                    </tr>
					  <tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  </table>
					  <table width="90%" border="0" align="center" cellpadding="10" cellspacing="0"  id="duplicate" >
					  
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
                            <input type="button" name="Reset" value="Reset" style="background-color:#3399FF" >
                        </div></td>
					    <td><input type="submit" name="Submit" value="Save" style="background-color:#3399FF" onClick="updateSubtotal()" ></td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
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
</body>
</html>
