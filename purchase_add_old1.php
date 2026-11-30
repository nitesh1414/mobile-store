<?php 
require_once("db.php");



if(isset($_POST['add']))

            {
			
			 print_r($_POST); 
			$bill=mysql_real_escape_string($_POST['bill']);
			$supplier=mysql_real_escape_string($_POST['supplier']);
			$product=mysql_real_escape_string($_POST['product']);
			$cat=mysql_real_escape_string($_POST['cat']);
			//$bar=mysql_real_escape_string($_POST['bar']);
			$model=mysql_real_escape_string($_POST['model']);
			//$imei1=mysql_real_escape_string($_POST['imei1']);
			//$imei2=mysql_real_escape_string($_POST['imei2']);
			$battery=mysql_real_escape_string($_POST['battery']);
			$charge=mysql_real_escape_string($_POST['charge']);
			$total=mysql_real_escape_string($_POST['total']);
			$mrp=mysql_real_escape_string($_POST['mrp']);
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			
			 $imei1=$_POST['imei1'];
			 $imei2=$_POST['imei2'];
			  $bar=$_POST['bar'];
			   $color1=$_POST['color1'];
			
			$i=0;
			$j=1;
			
			$count = $db->countOf("transactions", "bill_no='$bill' AND type='entry' ");
		if($count!=0)
			{
			$d1 = mysql_query("DELETE FROM transactions WHERE bill_no ='$bill' AND type='entry'");
		$d2 = mysql_query("DELETE FROM total_trans WHERE bill_no ='$bill' AND type='entry'");
		 $d3 = mysql_query("DELETE FROM chequebook WHERE bill_no ='$bill' AND type='mobile'");
		 $d4 = mysql_query("DELETE FROM cmp_credit WHERE bill_no ='$bill' ");
		 	$d5 = mysql_query("DELETE FROM stock_entries WHERE billnumber ='$bill' ");
		 echo "deleted"; 
		foreach($imei1 as $name)
					   {
					   
						 $imei2=$_POST['imei2'][$i];
						 $bar=$_POST['bar'][$i];
						 $color1=$_POST['color1'][$i];
		 $ses=mysql_result(mysql_query("select count(*) from stock_avail where product_id=$product AND cat_id='$cat'"),0); 
			 if($ses>0)
			 {
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$product AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				$quant=$quant + 1;
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$product AND cat_id='$cat'");
			 }
			 else
			 {
				 $ins=mysql_query("insert into stock_avail values(NULL,'$product','$cat',1)");
			 }
			
			 
			$query=mysql_query("insert into stock_entries values(NULL,'$bill','$supplier','$t_date','$product','$cat','$bar','$model','$name','$imei2','$battery','$charge','$total','$mrp','$color1','0')") ;
			$i++;
			$j++;
			
			}
			
			header("Location:p_add.php?bill=$bill ");
			}
			else
			{
if(is_array($imei1) || is_object($imei1)) {				
				foreach($imei1 as $name)
					   {
					   
						 $imei2=$_POST['imei2'][$i];
						 $bar=$_POST['bar'][$i];
						 $color1=$_POST['color1'][$i];
					if($name=="")
				{
					$error="Please Enter IMEI No 1";
				}
				else
				{
				$count = $db->countOf("stock_entries", "imei_1='$name' OR imei_2='$name'");
				if($count!=0)
				{
				$error="IMEI No Already Present . Please Verify";
				}
				else
				{	
			 
			 $ses=mysql_result(mysql_query("select count(*) from stock_avail where product_id=$product AND cat_id='$cat'"),0); 
			 if($ses>0)
			 {
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$product AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				$quant=$quant + 1;
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$product AND cat_id='$cat'");
			 }
			 else
			 {
				 $ins=mysql_query("insert into stock_avail values(NULL,'$product','$cat',1)");
			 }
			
			 
			$query=mysql_query("insert into stock_entries values(NULL,'$bill','$supplier','$t_date','$product','$cat','$bar','$model','$name','$imei2','$battery','$charge','$total','$mrp','$color1','0')") ;
			$i++;
			$j++;
			} } } header("Location:p_add.php?bill=$bill ");} 
			else{
				if($_POST['imei1']=="")
				{
					$error="Please Enter IMEI No 1";
				}
				else
				{
				$count = $db->countOf("stock_entries", "imei_1='$imei1' OR imei_2='$imei1'");
				if($count!=0)
				{
				$error="IMEI No Already Present . Please Verify";
				}
				else
				{	
			 
			 $ses=mysql_result(mysql_query("select count(*) from stock_avail where product_id=$product AND cat_id='$cat'"),0); 
			 if($ses>0)
			 {
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$product AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				$quant=$quant + 1;
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$product AND cat_id='$cat'");
			 }
			 else
			 {
				 $ins=mysql_query("insert into stock_avail values(NULL,'$product','$cat',1)");
			 }
			
			 
			$query=mysql_query("insert into stock_entries values(NULL,'$bill','$supplier','$t_date','$product','$cat','$bar','$model','$imei1','$imei2','$battery','$charge','$total','$mrp','$color1','0')") ;
			}
			
			} header("Location:p_add.php?bill=$bill ");
			
			} } }
			

		if(isset($_POST['add_new']))

            {
			$bill=mysql_real_escape_string($_POST['bill']);
			$supplier=mysql_real_escape_string($_POST['supplier']);
			$product=mysql_real_escape_string($_POST['product']);
			$cat=mysql_real_escape_string($_POST['cat']);
			//$bar=mysql_real_escape_string($_POST['bar']);
			$model=mysql_real_escape_string($_POST['model']);
			//$imei1=mysql_real_escape_string($_POST['imei1']);
			//$imei2=mysql_real_escape_string($_POST['imei2']);
			$battery=mysql_real_escape_string($_POST['battery']);
			$charge=mysql_real_escape_string($_POST['charge']);
			$total=mysql_real_escape_string($_POST['total']);
			$mrp=mysql_real_escape_string($_POST['mrp']);
			
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			
			$imei1=$_POST['imei1'];
			 $imei2=$_POST['imei2'];
			  $bar=$_POST['bar'];
			  $color1=$_POST['color1'];
			
			$i=0;
			$j=1;
			
			$count = $db->countOf("transactions", "bill_no='$bill' AND type='entry' ");
		if($count!=0)
			{
			$d1 = mysql_query("DELETE FROM transactions WHERE bill_no ='$bill' AND type='entry'");
		$d2 = mysql_query("DELETE FROM total_trans WHERE bill_no ='$bill' AND type='entry'");
		 $d3 = mysql_query("DELETE FROM chequebook WHERE bill_no ='$bill' AND type='mobile'");
		 $d4 = mysql_query("DELETE FROM cmp_credit WHERE bill_no ='$bill' ");
		 	$d5 = mysql_query("DELETE FROM stock_entries WHERE billnumber ='$bill' ");
		 echo "deleted"; 
		foreach($imei1 as $name)
					   {
					   
						 $imei2=$_POST['imei2'][$i];
						 $bar=$_POST['bar'][$i];
						 $color1=$_POST['color1'][$i];
		 $ses=mysql_result(mysql_query("select count(*) from stock_avail where product_id=$product AND cat_id='$cat'"),0); 
			 if($ses>0)
			 {
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$product AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				$quant=$quant + 1;
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$product AND cat_id='$cat'");
			 }
			 else
			 {
				 $ins=mysql_query("insert into stock_avail values(NULL,'$product','$cat',1)");
			 }
			
			 
			$query=mysql_query("insert into stock_entries values(NULL,'$bill','$supplier','$t_date','$product','$cat','$bar','$model','$name','$imei2','$battery','$charge','$total','$mrp','$color1','0')") ;
			$i++;
			$j++;
			
			}
			 header("location:purchase_add.php?bill=$bill ");
			}
			else
			{
if(is_array($imei1) || is_object($imei1)) {				
				foreach($imei1 as $name)
					   {
					   
						 $imei2=$_POST['imei2'][$i];
						 $bar=$_POST['bar'][$i];
						  $color1=$_POST['color1'][$i];
					if($name=="")
				{
					$error="Please Enter IMEI No 1";
				}
				else
				{
				$count = $db->countOf("stock_entries", "imei_1='$name' OR imei_2='$name'");
				if($count!=0)
				{
				$error="IMEI No Already Present . Please Verify";
				}
				else
				{	
			 
			 $ses=mysql_result(mysql_query("select count(*) from stock_avail where product_id=$product AND cat_id='$cat'"),0); 
			 if($ses>0)
			 {
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$product AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				$quant=$quant + 1;
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$product AND cat_id='$cat'");
			 }
			 else
			 {
				 $ins=mysql_query("insert into stock_avail values(NULL,'$product','$cat',1)");
			 }
			
			 
			$query=mysql_query("insert into stock_entries values(NULL,'$bill','$supplier','$t_date','$product','$cat','$bar','$model','$name','$imei2','$battery','$charge','$total','$mrp','$color1','0')") ;
			$i++;
			$j++;
			} } } header("location:purchase_add.php?bill=$bill ");} 
			else{
				if($_POST['imei1']=="")
				{
					$error="Please Enter IMEI No 1";
				}
				else
				{
				$count = $db->countOf("stock_entries", "imei_1='$imei1' OR imei_2='$imei1'");
				if($count!=0)
				{
				$error="IMEI No Already Present . Please Verify";
				}
				else
				{	
			 
			 $ses=mysql_result(mysql_query("select count(*) from stock_avail where product_id=$product AND cat_id='$cat'"),0); 
			 if($ses>0)
			 {
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$product AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				$quant=$quant + 1;
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$product AND cat_id='$cat'");
			 }
			 else
			 {
				 $ins=mysql_query("insert into stock_avail values(NULL,'$product','$cat',1)");
			 }
			
			 
			$query=mysql_query("insert into stock_entries values(NULL,'$bill','$supplier','$t_date','$product','$cat','$bar','$model','$imei1','$imei2','$battery','$charge','$total','$mrp','$color1','0')") ;
			}
			
			} header("location:purchase_add.php?bill=$bill ");
			
			} } } 
				//echo "<script>window.open('p_add.php?bid=$bill');</script>";
				 
if(isset($_GET['bill']))
			{
				  $id=$_GET['bill'];
				   
				$_post=mysql_fetch_assoc(mysql_query("select * from stock_entries where billnumber='$id'"));
				 $sid=$_post['supplier_id'];
				 $POST1=mysql_fetch_assoc(mysql_query("select * from supplier_details where id=$sid"));
				   $POST1['supplier_name'];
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
<script>
// AJAX call for autocomplete 
$(document).ready(function(){
	$("#00").change(function(){
		$.ajax({
		type: "POST",
		url: "readbillnumber.php",
		data:'keyword='+$(this).val(),
		beforeSend: function(){
			$("#00").css("background","#FFF url(LoaderIcon.gif) no-repeat 165px");
		},
		success: function(data){
			$("#suggesstion-box").show();
			$("#suggesstion-box").html(data);
			$("#00").css("background","#FFF");
		}
		});
	});
});
//To select country name

</script>

<!-- <link rel="stylesheet" type="text/css" href="jquery.autocomplete.css" />-->
  <script>
// AJAX call for autocomplete 
$(document).ready(function(){
	$("#billnumber").blur(function(){
		/*var imei1= parseFloat($("00").val());
		if(imei1 == '')
			{
				alert(1);
			}*/
		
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
			
			$("#0").change(function()
			{
					
					var id = $("#0").val(); 
					 if(id!="")
					{
						$("#a").hide();
					}
					$("#getdata123").load("p_model.php?product="+id);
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
					  <td><input name="bill" type="text" id="bill" class="form-control" value="<?php if(isset($_GET['bill'])) {echo $id;} else {echo $autobid;} ?>" style="width:80px;"></td>
					  <td><strong>Date :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="t_date" class="form-control" id="datepicker11" type="text" value="<?php if(isset($_post['date'])) { $selected_date=$_post['date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'm/d/y', $selected_date );
			echo $t_date=$mysqldate;} else {echo date('m/d/Y');} ?>"  />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div>
                       
					  </td>
					 
					  
                    </tr>
                     <tr>
                      
                     
                      <td><strong>Supplier :</strong></td>
					  <td><?php $select=mysql_query("select * from supplier_details"); ?>
                      	<select name="supplier" id="customer2" class="chosen-select form-control" style="width:120px;"  >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($POST1['id'])){if($POST1['id']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['supplier_name']; ?></option>
                        <?php } ?>
                        </select></td>
                      
					  <td><div align="left"><strong> Address :</strong></div></td>
                      <td><textarea name="address1" id="address" style="width:120px;" class="form-control"><?php if(isset($POST1['supplier_address'])) {echo $POST1['supplier_address'];} ?></textarea></td>
                      <td><div align="left"><strong>Vat Tin :</strong><br>
                              <br>
                       <strong> Contact :</strong></div></td>
                      <td><input name="vat_tin" type="text" id="vat_tin"  readonly="" style="width:120px;" class="form-control" value="<?php if(isset($POST1['vat'])) {echo $POST1['vat'];}?>"/>
                          <br>
                          <input name="contact1" type="text" id="contact1"   style="width:120px;" class="form-control" value="<?php if(isset($POST1['supplier_contact1'])) {echo $POST1['supplier_contact1'];} ?>"/></td>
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

					<table width="90%" border="0" align="center" cellspacing="0" cellpadding="0" >
  						<tr>
                      <td align="right"><strong>Mobile Company :</strong></td>
					  <td ><?php $select=mysql_query("select * from product_details"); ?>
                      	<select name="product" id="0" class="chosen-select form-control" style="width:120px;"  >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($_post['product_id'])){if($_post['product_id']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } ?>
                        </select>
						<td align="right"><strong>&nbsp;Category : </strong></td>
                      <td ><input name="cat" value="Mobile" readonly class="form-control" style="width:120px; "/></td>
                       
					<!-- <input name="vat[]" type="text"class="form-control" style="width:100px;"  onBlur ="alert('100')" >
					 </td>-->
					  <td align="right" ><strong > &nbsp;Model No :</strong></td>
                      <td id="getdata123"></td> 
					  <td id="a"> 
					 <select name="model1" id="0000000" class="chosen-select form-control" style="width:120px;"  >
                        <option value="0">---Select---</option> 
                         <?php $select1=mysql_query("select * from company_model"); 
						 while($row1=mysql_fetch_array($select1)) { ?>
						 <option  value="<?php echo $row1['model'] ?>"><?php echo  $row1['model']; ?></option>
                        <?php } ?>
                        </select>
						</td>
                     </tr>
					 <tr style="height:80px;">
					 <td colspan="6"><table border="0" align="center" cellspacing="10" cellpadding="10"  id="duplicate"><tr><td>
					 <strong>IMEI No :</strong></td>
                      <td colspan="2"><input name="imei1" type="text" placeholder="IMEI No 1" id="00" class="form-control"  style="width:220px;" value="" onBlur="if(this.value == '') document.getElementById('suggesstion-box').innerHTML = 'Please Enter IMEI No 1';" ></td>
					 
					  <td colspan="2">
					  <input name="imei2" type="text" id="000" placeholder="IMEI No 2" class="form-control"  style="width:220px;" ><input name="bar" id="0000000" type="hidden" class="form-control" /></td>
					  <td colspan="2">
					  <input name="color1" type="text" id="color1"  class="form-control" placeholder="Colour"  style="width:220px;" ></td>
                       <td width="50"><p><span><a id="minus" href=""  >[-]</a> <a id="plus" href="">[+]</a></span></p></td>
					  </tr></table></td></tr>
					 <tr><td align="center" colspan="4"> <div id="suggesstion-box" style="list-style-type:none;font-size:14px; color:#F00;"></td></td></tr>
					 <tr>
					 <td align="right"><strong>Battery No :</strong></td>
                      <td><input name="battery" type="text" id="000" class="form-control"  style="width:120px;"  ></td>
					 <td align="right"><strong>Charger No :</strong></td>
						<td><input name="charge" type="text" id="0000" class="form-control" style="width:120px;"  value="" ></td>
						<td ><strong>MRP Rate :</strong><br><br>
                       <strong> Purchase Cost :</strong></td>
                      <td><input name="mrp" type="text" id="mrp"   style="width:120px;" class="form-control"/>
                          <br>
                          <input name="total" type="text" id="00000" class="form-control" value="" style="width:120px;" ></td> 
					  <!--<td width="50"><p><span><a id="minus" href=""  >[-]</a> <a id="plus" href="">[+]</a></span></p>
					 </td>-->
						</tr>
						
					 
					   <tr style="height:100px">
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					   <td><div align="center">
                            <input type="submit" name="add" value="Proceed to payment" class="form-control" style="background-color:#3399FF; color:white">
                        </div></td>
						<td>&nbsp;</td>
					    <td><input type="submit" name="add_new" value="Add New Product" class="form-control" style="background-color:#3399FF;color:white"  ></td>
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    </tr>
					  </table>
					  
					  
					  <table width="90%" border="0" align="center" cellpadding="10" cellspacing="0"  style="display:none">
					  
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
