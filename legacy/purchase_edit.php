<?php 
require_once("db.php");


if(isset($_POST['update']))
			{
				 $bill=mysql_real_escape_string($_POST['bill']);
			$supplier=mysql_real_escape_string($_POST['supplier']);
			$product=mysql_real_escape_string($_POST['product']);
			$cat=mysql_real_escape_string($_POST['cat']);
			$bar=mysql_real_escape_string($_POST['bar']);
			$model=mysql_real_escape_string($_POST['model']);
			$imei1=mysql_real_escape_string($_POST['imei1']);
			$imei2=mysql_real_escape_string($_POST['imei2']);
			$battery=mysql_real_escape_string($_POST['battery']);
			$charge=mysql_real_escape_string($_POST['charge']);
			$total=mysql_real_escape_string($_POST['total']);
			
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			 
			 $subtotal=mysql_real_escape_string($_POST['subtotal']);
			$vat=mysql_real_escape_string($_POST['vat']);
			$vat_amt=mysql_real_escape_string($_POST['vat_amt']);
			$balance=mysql_real_escape_string($_POST['balance']);
			 $discount=mysql_real_escape_string($_POST['vatamt']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$mode=mysql_real_escape_string($_POST['mode']);
			$ftotal=mysql_real_escape_string($_POST['ftotal']);
			$cq_no=mysql_real_escape_string($_POST['cq_no']);
			
			
			 
			$selected_date=$_POST['d_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			 $d_date=$mysqldate; 
			
			 $sesquant=mysql_fetch_assoc(mysql_query("select * from bank_account"));
			$quant=$sesquant['f_amount'];
			$p=$quant-$p_payment;
			
			$quant=$p + $payment;
			$up=mysql_query("update bank_account set f_amount=$quant ");
			
			  //$query="insert into stock_sales values(NULL,'$bill','$bar','$model','$product','$cat','$imei1','$imei2','$charger','$battery','$total','$price','$salesman','$customer_name','$customer_address','$ph_no','$t_date','$t_date')" ;
			  
		 	 $edit1=  mysql_query("update  stock_sales set bar='$bar',model_no='$model',product='$product',category='$cat',imei1='$imei1',imei2='$imei2',charger='$charger',battery='$battery',total='$total',price='$price',salesman='$salesman',custmer_name='$customer_name',address='$customer_address',contact='$ph_no',date='$t_date',dob='$t_date1'   where billnumber='$bill'  ");
			 
			 //$query="insert into transactions values(NULL,'$bill','sales','$customer_name','','$subtotal','','','$discount','$ftotal','$payment','$balance','$quant','$d_date','$mode','$t_date','$cq_no','$finance','$dp','$emi','$insurance','$salesman')" ;
			//				$query1=mysql_query("insert into total_trans values(NULL,'$bill','sales','$ftotal','$payment','$quant','1','','$customer_name','$t_date','$bill','$cq_no')") ;
				  $edit2= mysql_query ("update  transactions set subtotal='$subtotal',discount='$discount',ftotal='$ftotal',payment='$payment',balance='$balance',bank_balance='$quant',due='$d_date',mode='$mode',cq_no='$cq_no',finance='$finance',dp='$dp',emi='$emi',insurance='$insurance',salesman='$salesman',customer='$customer_name'   where bill_no='$bill' && type='sales' ");
			 
				  $edit2=  ("update  total_trans set subtotal='$subtotal' ,payment='$payment' ,bank_balance='$quant', cq_no='$cq_no',customer='$customer_name'  where bill_no='$bill' && type='sales' "); 


			 if(mysql_query($edit2))
			{
				header("Location:sales_view.php");
			}
				 
			}
 if(isset($_GET['delete1']))
			{
				$lid = $_GET['delete1'];
		$s1 =mysql_query("select * FROM stock_entries WHERE id='$lid'");
			}			
			
					
 if(isset($_POST['next']))
			{
				header("Location:purchase_edit2.php?id1=".$_POST['bill'] );
			}
			 
			 if(isset($_POST['add_new']))
			{
				header("Location:pur_edit_addp.php?bill=".$_POST['bill'] );
			}
			if(isset($_GET['id1']))
			 { 
			 $get=$_GET['id1'];
			//print_r($get); 
			$edit= mysql_fetch_assoc(mysql_query("select * from  stock_entries  where billnumber='$get' "));
		//	print_r($edit); 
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
					
                <form name="salesform" method="post" >
                  
                 <table width="80%"  border="0" align="center" cellspacing="2" cellpadding="10"  id="dynamictable">
                    
                    <tr height="30px">
                      <td >&nbsp;</td>
					  <td >&nbsp;</td>
                      <td><strong>Bill No :</strong>
                               </td>
					  <td><input name="bill" type="text" id="bill" class="form-control" value="<?php echo $_GET['id1'];?>" style="width:80px;"></td>
					  <td><strong>Date :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="t_date" class="form-control" id="datepicker11" type="text"  value=" <?php $selected_date=$edit['date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'm/d/Y', $selected_date );
			echo $t_date=$mysqldate;?>" />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div>
                       
					  </td>
					 
					 
                     
                      <td><strong>Supplier :</strong></td>
					  <td><?php $select=mysql_query("select * from supplier_details"); ?>
                      	<select name="supplier" id="customer2" class="chosen-select form-control" style="width:120px;"  >
                       
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($edit['supplier_id'])){if($edit['supplier_id']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['supplier_name']; ?></option>
                        <?php } ?>
                        </select></td>
                      
					  
                    </tr>
					 
                    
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
  
					 <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            
                                            <th>Mobile Company</th>
											<th   align="right">Category</th>
											<th   align="right">Model No.</th>
											 <th  >Total</th>
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
											<th  >Action </th>
											<?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php   $a= (mysql_query("select * from stock_entries where billnumber='".$edit['billnumber']."'  ")); 
  
   while($row=mysql_fetch_array($a)) {?>
                                        <tr> 
										<td  ><?php 
										$P1=mysql_fetch_assoc(mysql_query("select * from product_details where id='".$row['product_id']."'")); 
										echo $P1['name'];?></td>
											<td  >Mobile</td>
											<td  ><?php 
											$m = mysql_fetch_array(mysql_query("SELECT * FROM company_model WHERE id='".$row['model_no']."'"));
											echo $bal=$m['model'];?></td>
											 <td  ><?php echo $bal=$row['total'];?></td>
							 
							<?php if($_SESSION['auth']['role']=='admin' ) { ?>
							<td><a onclick="return confirm('Do You really want to delete?')" href="delete_purchase.php?id=<?php echo $row['id']; ?>&table=stock_entries&return=purchase_edit.php?id1=<?php echo $_GET['id1'];?>"><img src="assets/img/delete.png"  alt="delete"></a> | <a   href="purchase_edit1.php?id=<?php echo $row['billnumber'];?>&id1=<?php echo $row['id'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>
							<?php } ?>
                                        </tr>
									<?php } ?>
									</tbody>
									<tr>
									<td colspan="3" align="right">
								<input type="submit" name="add_new" value="Add New Product" class="form-control" style="background-color:#3399FF;color:white;width:200px;"  >
								</td>
								<td colspan="2"><input type="submit" name="next" value="Next" class="form-control" style="background-color:#3399FF; color:white;width:200px;">
							</td>
									
									</tr>
                                </table>
									  
                            <div  align="center">
                        </div>
                            </div>
                           
                        </div>
					 
					  
					  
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
