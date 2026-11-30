<?php 
require_once("db.php");



if(isset($_POST['add']))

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
			$total=mysql_real_escape_string($_POST['total']);
			$price=mysql_real_escape_string($_POST['price']);
			$cost=mysql_real_escape_string($_POST['cost']);
			$color1=mysql_real_escape_string($_POST['color1']);
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			 $t_date=$mysqldate;
			
			$selected_date=$_POST['b_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			 $b_date=$mysqldate; 
		$count = $db->countOf("stock_sales", "billnumber='$bill'");
		if($count>0)
			{
		$error="Dublicate Entry. Please Verify";
			}
			else
			{
				//$c=mysql_fetch_assoc(mysql_query("select * from category_details where category_name='$cat' "));
				 //$c_id=$c['id'];
				$p=mysql_fetch_assoc(mysql_query("select * from product_details where name='$product'"));
				 $p_id=$p['id']; 
			  $ses=mysql_result(mysql_query("select count(*) from stock_avail where product_id=$p_id AND cat_id='$cat'"),0); 
			 if($ses>0)
			 {
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$p_id AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				 $quant=$quant - 1;
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$p_id AND cat_id='$cat'");
			 }
			 
			 $up=mysql_query("update stock_entries set battery_no='$battery',charger_no='$charger' where imei_1='$imei1' OR imei_2='$imei1'");
			$query="insert into stock_sales values(NULL,'$bill','$bar','$model','$product','$cat','$imei1','$imei2','$charger','$battery','$total','$price','$cost','$salesman','$customer_name','$customer_address','$ph_no','$b_date','$t_date','$color1')" ;
			if(mysql_query($query))
			{
			$query12=mysql_query("update stock_entries set status='1' where imei_1='$imei1' OR imei_2='$imei1'");
				header("Location:s_add.php?bill=$bill ");
			}
			else
			$error="Problem in Adding !" ;
			} }

		/*if(isset($_POST['add_new']))

            {
			$bill=mysql_real_escape_string($_POST['bill']);
			$customer_name=mysql_real_escape_string($_POST['customer_name']);
			$customer_address=mysql_real_escape_string($_POST['customer_address']);
			$ph_no=mysql_real_escape_string($_POST['ph_no']);
			echo $salesman=$_SESSION['auth']['id']; exit;
			//$salesman=mysql_real_escape_string($_POST['salesman']);
			$product=mysql_real_escape_string($_POST['product']);
			$cat=mysql_real_escape_string($_POST['cat']);
			$bar=mysql_real_escape_string($_POST['bar']);
			$model=mysql_real_escape_string($_POST['model']);
			$imei1=mysql_real_escape_string($_POST['imei1']);
			$imei2=mysql_real_escape_string($_POST['imei2']);
			$battery=mysql_real_escape_string($_POST['battery']);
			$charger=mysql_real_escape_string($_POST['charger']);
			$total=mysql_real_escape_string($_POST['total']);
			$price=mysql_real_escape_string($_POST['price']);
			$cost=mysql_real_escape_string($_POST['cost']);
			
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
				
				echo $c=mysql_fetch_assoc(mysql_query("select * from category_details where category_name=$cat "));
				echo $c_id=$c['id'];
				$p=mysql_fetch_assoc(mysql_query("select * from product_details where name=$product"));
				echo $p_id=$p['id']; exit;
			  $ses=mysql_result(mysql_query("select count(*) from stock_avail where product_id=$p_id AND cat_id=$c_id"),0); 
			 if($ses>0)
			 {
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$p_id AND cat_id=$c_id"));
				 $quant=$sesquant['quantity'];
				$quant=$quant - 1;
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$p_id AND cat_id=$c_id");
			 }
			 
			echo $query="insert into stock_sales values(NULL,'$bill','$bar','$model','$product','$cat','$imei1','$imei2','$charger','$battery','$total','$price','$cost','$salesman','$customer_name','$customer_address','$ph_no','$t_date','$t_date')" ;
			if(mysql_query($query))
			{
				header("location:sales_add.php?bill=$bill ");
			}
			else
			$error="Problem in Adding !" ;
		} */
if(isset($_GET['bill']))
			{
				  $id=$_GET['bill'];
				   
				$_POST=mysql_fetch_assoc(mysql_query("select * from stock_sales where billnumber=$id"));
				 $tid=$_POST['custmer_name'];
				 $POST1=mysql_fetch_assoc(mysql_query("select * from stock_sales where id=$sid"));
				   $POST1['custmer_name'];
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
 <script>
// AJAX call for autocomplete 
$(document).ready(function(){
	$("#search-box").keyup(function(){
		$.ajax({
		type: "POST",
		url: "readcustomer.php",
		data:'keyword='+$(this).val(),
		beforeSend: function(){
			$("#search-box").css("background","#FFF url(LoaderIcon.gif) no-repeat 165px");
		},
		success: function(data){
			$("#suggesstion-box").show();
			$("#suggesstion-box").html(data);
			$("#search-box").css("background","#FFF");
		}
		});
	});
});
//To select country name
function selectCountry(val) {
$("#search-box").val(val);
$("#suggesstion-box").hide();
}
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
	
		
		
		$(document).ready(function() {
		$('#imei_11').hide();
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
			
			 $("#imei_1").change(function()
			{
				if(document.getElementById('imei_1').value == "") 
				{
                 $('#imei_11').css('color','red');
                 $('#imei_11').show();
                return false;
				}
				else { 
				 $.post('check_product_details.php', {stock_name: $(this).val() },
				function(data){
								$("#model_no").val(data.model_no);
								$("#imei_1").val(data.imei_1);
								$("#imei_2").val(data.imei_2);
								$("#color1").val(data.color1);
								$("#battery_no").val(data.battery_no);
								$("#charger_no").val(data.charger_no);
								$("#total").val(data.total);
								$("#price").val(data.total);
								$("#cost").val(data.cost);
								$("#product_name").val(data.product_name);
								$("#cat_name").val(data.cat_name);
								document.getElementById('total').focus(); 
								$('#imei_11').hide();
							}, 'json');
							
							}
			});
			
			function vatamt()
	{		alert(1);
			var ftotal = parseFloat($("#total").val());
				var vatper= parseFloat($("#vat").val());
				var fvatamt = parseFloat(ftotal) / (1 +( parseFloat(vatper) / 100 ));
			var ftotal1 = parseFloat(ftotal) - parseFloat(fvatamt);
			//alert(ftotal1);
			ftotal2=ftotal1.toFixed(2);
			
			$("#vat_amt").val(ftotal2);
	}
			 
		 $("#search-box").blur(function ()
			{
				//alert(1);
				 $.post('sale_add_cust.php', {stock_name1: $(this).val() },
				function(data){
				
								$("#address").val(data.address);
								$("#contact1").val(data.contact);
								$("#datepicker11").val(data.dob);
								
								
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
					
                <form name="salesform" method="post" >
                  
                 <table width="90%"  border="0" align="center" cellspacing="2" cellpadding="2"  id="dynamictable">
                    
                    <tr height="30px">
                      
                      <td><strong>Bill No :</strong>
                              <?php
					  $max = $db->maxOfAll("billnumber","stock_sales");
					  //$max=11001;
					  $max=$max+1;
					  $autobid=$max;
					  ?></td>
						<td><input name="bill" type="text" class="form-control" value="<?php if(isset($_GET['bill'])) {echo $id;} else {echo $autobid;} ?>" style="width:80px;"/></td>
						 
					  <td><strong>Date :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('d/m/Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input name="t_date"  id="datepicker12" class="form-control" style="width:100px;" type="text"  value="<?php echo date('m/d/Y');?>" />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div>
                       
				 </tr>
				  
					 
                    <tr>
					 <td align="right"><strong>Customer Name :</strong></td>
                      <td >
                      	<input type="text" name="customer_name" id="search-box" class="form-control" style="width:120px;"/>&nbsp;&nbsp;&nbsp;&nbsp;<p id="suggesstion-box" style="list-style-type: none;font-size:12px;"></p> </td>
						 
                  	</div>
						
					 <td><strong>D.O.B. :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dob" data-date="<?php echo date('d/m/Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input name="b_date"  id="datepicker11"  class="form-control" style="width:100px;" type="text"  value="<?php echo date('m/d/Y');?>" />
                               
                            </div>
                       
					  </td> 
						
						<td><b>Address :<b></td>
						<td><textarea name="customer_address" id="address" class="form-control" style="width:120px;"><?php if(isset($_POST['address'])) {echo $_POST['address'];} ?></textarea></td>
						<td> </td>
						<td> </td>
					</tr>
					<tr>
					 
						
					 <td align="right"><strong>Customer GST :</strong></td>
					  <td> 
                            <input name="bar"  id="gst"  class="form-control" style="width:100px;" type="text"    /> 
					  </td> 
						
						 
						<td><b>Contact No :<b></td>
						<td><input name="ph_no" id="contact1" type="text" class="form-control" style="width:120px;" value="<?php if(isset($_POST['contact'])) {echo $_POST['contact'];}?>"/></td>
						<td> </td>
						<td> </td>
						<td> </td>
						<td> </td>
					</tr>
					 
                  <!--  <tr>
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
                   </table>
                  <br>

					<table width="95%" border="0" align="center" cellspacing="0" cellpadding="2"  id="duplicate" >
  						<tr style="height:70px;">
                      <td align="right"><div ><strong>IMEI No :</strong></div></td>
					  <td colspan="2"><input name="imei1" type="text" placeholder="IMEI No 1" id="imei_1" class="form-control"   style="width:250px;">
					  <div id="imei_11" class="err"><h5>Please Enter Valid IMEI No</h5></div>
					  </td> 
					  <td colspan="2">
					  <input name="imei2" type="text" id="imei_2" placeholder="IMEI No 2" class="form-control"  style="width:250px;" ></td>
					  <td colspan="2">
					  <input name="color1" type="text" id="color1" placeholder="Colour" class="form-control"  style="width:250px;" ></td>
                    <!-- <td><input name="bar" id="bar_code"  class="form-control" style="width:120px; "/></td>
					<!-- <input name="vat[]" type="text"class="form-control" style="width:100px;"  onBlur ="alert('100')" >
					 </td>
					  </tr>
					<tr><td align="center" colspan="4"> <div id="suggesstion-box" style="list-style-type:none;font-size:14px; color:#F00;"></td></td>-->
					</tr>
					 <tr >
					  <td align="right"><strong>Product :</strong></td>
                      <td >
                      	<input type="text" name="product" id="product_name" class="form-control" style="width:120px;"/></td>
                       <td align="right"><strong>Category : </strong></td>
                      <td >
                      	<input type="text" name="cat" id="cat_name" class="form-control" style="width:120px;"/></td>
                        
					  <td align="right"><strong> Model No :</strong></td>
                     <td><input name="model" type="text" id="model_no" class="form-control" placeholder="" style="width:120px;" ></td>
                     </tr>
					 <tr >
					 <td align="right"><strong>Battery No :</strong></td>
                      <td><input name="battery" type="text" id="battery_no" class="form-control"  style="width:120px;"  ></td>
					 <td align="right"><strong>Charger No :</strong></td>
						<td><input name="charger" type="text" id="charger_no" class="form-control" style="width:120px;"  value="" ></td>
					<td  align="right"><strong>Subtotal :</strong></td>
                      <td><input name="cost" type="hidden" id="cost" readonly class="form-control" style="width:120px;" > 
					  <input name="price" type="hidden" id="price" readonly class="form-control" style="width:120px;" > 
					  <input name="total" type="text" id="total" onKeyUp="vatamt()" class="form-control" style="width:120px;" > 
					  <td> </td>
					  <!--<td width="50"><p><span><a id="minus" href=""  >[-]</a> <a id="plus" href="">[+]</a></span></p>
					 </td>-->
						</tr>
						<!--<tr>
						<td><strong>VAT % :</strong></td>
					    <td  align="left">
						<?php  $vat=mysql_fetch_assoc(mysql_query("select * from vat")); ?>
                            <input type="text" name="vat" id="vat" class="form-control" style="width:100px;"  Value="<?php echo $vat['vat']; ?>"></td>
						<td><strong>Sales Cost  :</strong></td>
						<td><input name="vat_amt" type="text" id="vat_amt" class="form-control" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"   readonly=""/></td>
						
					    </tr>-->
					 
					   <tr style="height:100px">
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    
					    <td><div align="center">
                            <input type="submit" name="add" value="Submit" class="form-control" style="background-color:#3399FF; color:white">
                        </div></td>
						<td>&nbsp;</td>
					    <td>&nbsp;</td>
					   <!-- <td><input type="submit" name="add_new" value="Add New Product" class="form-control" style="background-color:#3399FF;color:white"  ></td>-->
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    </tr>
					  </table>
					  
					  
					  <table width="90%" border="0" align="center" cellpadding="2" cellspacing="0"  id="duplicate" style="display:none">
					  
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
