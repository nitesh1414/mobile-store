<?php 
require_once("db.php");



if(isset($_POST['submit']))

            {
			$bill=mysql_real_escape_string($_POST['bill']);
			 $salesman=$_SESSION['auth']['id']; 
			//$salesman=mysql_real_escape_string($_POST['salesman']);
			$customer=mysql_real_escape_string($_POST['customer_name']);
			$address=mysql_real_escape_string($_POST['customer_address']);
			$contact=mysql_real_escape_string($_POST['ph_no']);
			$salesman=mysql_real_escape_string($_POST['salesman']);
			$sale_address=mysql_real_escape_string($_POST['sale_address']);
			$sale_contact=mysql_real_escape_string($_POST['sale_contact']);
			$mode=mysql_real_escape_string($_POST['mode']);
			$subtotal=mysql_real_escape_string($_POST['subtotal']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$discount=mysql_real_escape_string($_POST['discount']);
			$detail=mysql_real_escape_string($_POST['detail']);
			$balance=mysql_real_escape_string($_POST['balance']);
			$ftotal=mysql_real_escape_string($_POST['ftotal']);
			$cq_no=mysql_real_escape_string($_POST['cq_no']);
			$cq_amt=mysql_real_escape_string($_POST['cq_amt']);
			
			
			$selected_date=$_POST['due'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$due=$mysqldate;
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			
			$acc=$_POST['acc'];
			$company=$_POST['company'];
			$quantity=$_POST['quantity'];
			$brate=$_POST['brate'];
			$total=$_POST['total'];
			$mrp=$_POST['mrp'];
			
			$i=0;
			$j=1;
			
			$count = $db->countOf("acc_transactions", "bill_no='$bill' AND type='sales' ");
		if($count!=0)
			{
		$error="Dublicat Entry. Please Verify";
			}
			else
			{	
				foreach($acc as $name)
			   {
			   
			$quantity=$_POST['quantity'][$i];
			$company=$_POST['company'][$i];
			$brate=$_POST['brate'][$i];
			$total=$_POST['total'][$i];
			$mrp=$_POST['mrp'][$i];
			
			$ses=mysql_result(mysql_query("select count(*) from acc_avail where acc_id=$name AND cmp_id=$company"),0); 
			 if($ses>0)
			 {
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from acc_avail where acc_id=$name AND cmp_id=$company"));
				 $quant=$sesquant['quantity'];
				$quant=$quant - $quantity;
			 $up=mysql_query("update acc_avail set quantity=$quant where acc_id=$name AND cmp_id=$company");
			 
			 $query=mysql_query("INSERT INTO acc_sales(billnumber,customer_name,address,contact,salesman, date, due, acc,company,quantity,s_rate, mrp, total, subtotal ,discount,payment, balance,ftotal, mode,count) VALUES ( '$bill','$customer','$address','$contact','$salesman','$t_date','$due','$name','$company','$quantity','$brate', '$mrp','$total','$subtotal','$discount','$payment', '$balance','$ftotal','$mode',$j)"); 
			
			
			$i++;
			$j++;
			
			}
			   }
			$query1=("insert into acc_transactions values(NULL,'$bill','sales','$ftotal','$payment','1','','$customer','$t_date','$mode','$cq_no','$detail','$discount')") ;
				if(mysql_query($query1))
					{
						if($cq_no!='')
						{ $ccc=mysql_query("insert into cus_chequebook values(NULL,'$cq_no','$t_date','$cq_amt','$customer','0','$bill','acc')") ;}
						echo "<script>window.open('add_acc_print.php?bid=$bill');</script>";
						$msg="Sales Detail  Added !" ;
					}
			} } 

?>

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


<!-- <link rel="stylesheet" type="text/css" href="jquery.autocomplete.css" />-->
  <script>
// AJAX call for autocomplete 
$(document).ready(function(){
	$("#search-box").keyup(function(){
		$.ajax({
		type: "POST",
		url: "readcusacc.php",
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

<script>
// AJAX call for autocomplete 
$(document).ready(function(){
	$("#search-boxx").keyup(function(){
		$.ajax({
		type: "POST",
		url: "readsalesman.php",
		data:'keyword='+$(this).val(),
		beforeSend: function(){
			$("#search-boxx").css("background","#FFF url(LoaderIcon.gif) no-repeat 165px");
		},
		success: function(data){
			$("#suggesstion-boxx").show();
			$("#suggesstion-boxx").html(data);
			$("#search-boxx").css("background","#FFF");
		}
		});
	});
});
//To select country name
function selectCountry(val) {
$("#search-boxx").val(val);
$("#suggesstion-boxx").hide();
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
			/*var vatper = $(vatt).val();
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
			$("#ftotal").val(ftotal1); */
			
			var subtot = parseFloat($("#subtotal").val());			
			var ftotal2 = parseFloat(subtot) - parseFloat($("#dis").val());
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
			  $("#search-box").blur(function ()
			{
				//alert(1);
				 $.post('acc_add_cust.php', {stock_name1: $(this).val() },
				function(data){
				
								$("#address").val(data.address);
								$("#contact1").val(data.contact);
								
								
								
								//if(data.address!=undefined)
								//$("#0").focus();
								
							}, 'json');
			});	
			$("#search-boxx").blur(function ()
			{
				//alert(1);
				 $.post('salesman_acc.php', {stock_name2: $(this).val() },
				function(data){
				
								$("#address1").val(data.address);
								$("#contact2").val(data.contact1);
								
								
								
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
                    <h1 class="page-header">Add Accessories Sales</h1>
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
                  
                 <table width="80%"  border="0" align="center" cellspacing="" cellpadding="" >
                    
                    <tr height="40px">
                     <td><strong>Bill No :</strong>
                              <?php
					  $max = $db->maxOfAll("billnumber","acc_sales");
					  $max=$max+1;
					  $autobid=$max;
					  ?>
                      </td>
					  <td><input name="bill" type="text" id="bill" class="form-control" value="<?php if(isset($_GET['bill'])) {echo $id;} else {echo $autobid;} ?>" style="width:80px;"></td>
					  <td><strong>Date :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="t_date" class="form-control" id="datepicker11" type="text"  value="<?php echo date('m/d/Y');?>" />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div>
                      </td>
					<!--  <td><div align="left"><strong>Sale Man</strong></div></td>
                      <td><?php $select=mysql_query("select * from salesman_details"); ?>
                      	<select name="salesman" id="salesman" class="chosen-select form-control" >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($POST1['id'])){if($POST1['id']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } ?>
                        </select></td>-->
					  
                    </tr>
                     <tr height="60px">
                      <td><strong>Customer Name:</strong></td>
					  <td><input name="customer_name" type="text" id="search-box"   style="width:120px;" class="form-control"/>&nbsp;&nbsp;&nbsp;&nbsp;<p id="suggesstion-box" style="list-style-type: none;font-size:12px;"></p></td>
                      
					  <td><div align="left"><strong> Address :</strong></div></td>
                      <td><textarea name="customer_address" id="address" style="width:150px;" class="form-control"><?php if(isset($_POST['customer_address'])) {echo $_POST['customer_address'];} ?></textarea></td>
					  
                      <td><strong> Contact :</strong></td>
                      <td><input name="ph_no" type="text" id="contact1"   style="width:130px;" class="form-control" value="<?php if(isset($_POST['ph_no'])) {echo $_POST['ph_no'];}?>"/></td>
                    </tr>
					
                     <tr height="60px">
                      <td><strong>Salesman Name:</strong></td>
					  <td><input name="salesman" type="text" id="search-boxx"   style="width:120px;" class="form-control"/>&nbsp;&nbsp;&nbsp;&nbsp;<p id="suggesstion-boxx" style="list-style-type: none;font-size:12px;"></p></td>
                      
					  <td><div align="left"><strong> Address :</strong></div></td>
                      <td><textarea name="sale_address" id="address1" style="width:150px;" class="form-control"></textarea></td>
                      <td><strong> Contact :</strong></td>
                      <td><input name="sale_contact" type="text" id="contact2"   style="width:130px;" class="form-control" /></td>
                    </tr>
					 
                    
                   </table>
                  <br>
                  <br>

					<table width="100%" border="0" align="center" cellspacing="0" cellpadding="0"  class="mtable" >
  						<tr height="30px"   >
						
                      <td  class="mtd" ><div align="center"><strong>Name</strong></div></td> 
					  
					   <td  class="mtd"><div align="center"><strong>HSN<br>ACS</strong></div></td>
					   
					    <td  class="mtd"><div align="center"><strong>UOM</strong></div></td>
						
                    <td class="mtd"><div align="center"><strong>Discount</strong></div> </td> 
					
                    <td class="mtd"><div align="center"><strong>Quantity</strong></div></td> 
					
                      <td class="mtd"><div align="center"><strong>Rate </strong></div></td> 
					  
					  <td class="mtd"><div align="center"><strong>Avail<br> Qty</strong></div></td> 
					  
                      <td class="mtd"><div align="center"><strong>Amount </strong></div></td> 
					  
					  <td class="mtd"><div align="center"><strong>Taxable<br> Value </strong></div></td>
					  
					   <td  class="mtd"colspan="2"><div align="center" style="width:150px"><strong>CGST<br>Rate &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Amount</strong></div></td> 
					   
					    <td  class="mtd"colspan="2"><div align="center"  style="width:150px"><strong>SGST<br>Rate&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Amount</strong></div></td>
						
						
						 
					  <td class="mtd"><div align="center"><strong>Total </strong></div></td>
					  
                     <td class="mtd">&nbsp;</td> 
                    </tr>
					
					  <tr  id="duplicate" height="40px" >  
					  
                      <td class="mtd" align="center">
					  <input name="name[]" type="text" class="validate[required,length[0,100]] text-input" id="0"   onFocus="callAutoComplete(this.id)" style="width:70px;" onBlur="callAutoAsignValue(this.id)" autocomplete="off"></td>
					  
					<td class="mtd" align="center"> <input name="hsn[]" type="text" id="hsn"  style="width:40px;"   value="" style=" text-align:right;" >  </td>
					
					<td class="mtd" align="center">
						 <input name="uom[]" type="text" id="uom"  style="width:40px;" value="" style=" text-align:right;" >
					</td> 
					
				 <td class="mtd" align="center"> 
					  <input name="vat[]" type="text" id="000000" value="0.00" style="width:40px;"    class="validate[required,custom[onlyFloat],lengthCheck[6]] text-input" >
                    	  </td>	 
						  
						 <td class="mtd" align="center">
						 <input name="quantity[]" type="text" id="00" style="width:80px;"  class="validate[required,custom[onlyFloat],lengthCheck[6]] text-input"   onKeyUp="callQKeyUp(this.id)"></td>
						 
						 <td class="mtd" align="center">
						 <input name="rate[]" type="text" id="000" style="width:90px;"  class="validate[required,custom[onlyFloat],lengthCheck[6]] text-input"   onKeyUp="callRKeyUp(this.id)"  ></td>
						 
						<td class="mtd" align="center">
						<input name="avail[]" type="text" id="0000"  style="width:50px;" readonly="" value=""  ></td>
						
						 <td class="mtd" align="center"> 
						 <input name="total[]" type="text" id="00000"  style="width:70px;" readonly="" value="" style=" text-align:right;" >  </td>
						 
						 <td class="mtd" align="center">
						 <input name="tax_value[]" type="text" id="tax_value"  style="width:50px;" readonly="" value="" style=" text-align:right;" >  </td>
						 
						 <td class="mtd" align="left">
						 <input name="cgst_r[]" type="text" id="0000000"  style="width:50px;" style=" text-align:right;" class="validate[required,custom[onlyFloat],lengthCheck[6]] text-input" onKeyUp="callCGST(this.id)" >  </td>
						 
						 <td class="mtd" align="left">
						 <input name="cgst_amt[]" type="text" id="00000000"  style="width:50px;" value="" style=" text-align:right;" >  </td>
						 
						 <td class="mtd" align="left">
						 <input name="sgst_r[]" type="text" id="000000000"  style="width:50px;" value="" style=" text-align:right;" >  </td>
						 
						 <td class="mtd" align="left">
						 <input name="sgst_amt[]" type="text" id="0000000000"  style="width:50px;" value="" style=" text-align:right;" >  </td>
						 
						 
						 
						 <td class="mtd" align="center">
						 <input name="tax_total[]" type="text" id="0000000000000"  style="width:90px;" value="" style=" text-align:right;" >  </td>
						 
						 <td class="mtd" width="50"><p><span><a id="minus" href=""  >[-]</a> <a id="plus" href="">[+]</a></span></p></td>
						 
						 </tr>
						</table></br></br>
					  
					  
					  <table width="80%"  border="0" align="center" cellspacing="" cellpadding="" >
					   <tr height="60px">
                      <td><strong>Payment:</strong></td>
					  <td><input name="customer" type="text" id="customer"   style="width:120px;" class="form-control"/></td>
                      
					  <td><div align="left"><strong> Balance :</strong></div></td>
                      <td><input name="address" id="address" style="width:150px;" class="form-control"/></td>
					  
                      <td><strong> Subtotal :</strong></td>
                      <td><input name="contact" type="text" id="contact"   style="width:130px;" class="form-control" /></td>
                    </tr>
					
                     <tr height="60px">
                      <td><strong>SGST Total Amount:</strong></td>
					  <td><input name="salesman" type="text" id="salesman"   style="width:120px;" class="form-control"/></td>
                      
					  <td><div align="left"><strong> CGST Total Amount :</strong></div></td>
                      <td><input name="address" id="address" style="width:150px;" class="form-control"/></td>
					  
                      <td><strong> Total With Tax :</strong></td>
                      <td><input name="contact" type="text" id="contact"   style="width:130px;" class="form-control" /></td>
                    </tr>
					
					 <tr height="60px">
                      <td><strong>Description:</strong></td>
					  <td><textarea name="salesman" type="text" id="salesman"   style="width:120px;" class="form-control"></textarea></td>
                      
					  <td><div align="left"><strong>Payment Mode:</strong></div></td>
                     <td><select name="mode" class="form-control" style="width:130px;">
						<option value="cash" selected>Cash</option>
						<option value="cheque">Cheque</option>
						<option value="credit">Credit Card</option>
						<option value="others">others</option>
						</select></td>
					  
                      <td><strong> Final Total:</strong></td>
                      <td><input name="contact" type="text" id="contact"   style="width:130px;" class="form-control" /></td>
                    </tr>
					
					<tr height="60px">
                      <td><strong>Due Date:</strong></td>
					 <td > <div class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="due" class="form-control" id="datepicker2" type="text"  style="width:120px; " />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div></td>
					 
                    </tr>
					
					<tr height="60px">
                      <td></td>
					  <td></td>
					  <td><input type="submit" name="submit" value="Submit" class="form-control" style="background-color:#3399FF; color:white"></td>
                      
					 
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
