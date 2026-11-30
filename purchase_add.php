<?php 
require_once("db.php");



if(isset($_POST['submit'])) 
            {
			
			  //print_r($_POST); 
			$bill=mysql_real_escape_string($_POST['bill']);
			$supplier=mysql_real_escape_string($_POST['supplier']);
		 	$product= ($_POST['product']);
			$cat=mysql_real_escape_string($_POST['cat']);
			
			
			
			
			
			//$bar=mysql_real_escape_string($_POST['bar']);
	 //$model=mysql_real_escape_string($_POST['model']);
			//$imei1=mysql_real_escape_string($_POST['imei1']);
			//$imei2=mysql_real_escape_string($_POST['imei2']);
	 //$battery=mysql_real_escape_string($_POST['battery']);
	 //$charge=mysql_real_escape_string($_POST['charge']);
	 //	$total=mysql_real_escape_string($_POST['total']);
	 //	$mrp=mysql_real_escape_string($_POST['mrp']);
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			
			 $imei1=$_POST['imei1'];
			 $imei2=$_POST['imei2'];
			  $bar=$_POST['bar'];
			   $color1=$_POST['color1'];
			$model= ($_POST['model']);
		 $battery= ($_POST['battery']);
			$charge= ($_POST['charge']);
			$total= ($_POST['total']);
			$mrp= ($_POST['mrp']);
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
				 	   $product= ($_POST['product'][$i]);
					   
					   if($product == 0 || $model==0)
					   {
							echo "<script>alert('Please Select All Model Properly')</script>";			
							exit();		   
					   }
						 $imei2=$_POST['imei2'][$i];
						 $bar='';
						 $color1=$_POST['color1'][$i];
		 	 $model= ($_POST['model'][$i]); 
			$battery= ($_POST['battery'][$i]);
			$charge= ($_POST['charge'][$i]);
			$total= ($_POST['total'][$i]);
			$mrp= ($_POST['mrp'][$i]);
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
			
			/* code for payment*/
		 	$subtotal=mysql_real_escape_string($_POST['subtotal']);
			$vat=mysql_real_escape_string($_POST['vat']);
			$vat_amt=mysql_real_escape_string($_POST['vat_amt']);
			$balance=mysql_real_escape_string($_POST['balance']);
			 $discount=mysql_real_escape_string($_POST['vatamt']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$mode=mysql_real_escape_string($_POST['mode']);
			$ftotal=mysql_real_escape_string($_POST['ftotal']);
			$cq_no=mysql_real_escape_string($_POST['cq_no']);
			$c_amt1=mysql_real_escape_string($_POST['c_amt1']);
			$cq_no2=mysql_real_escape_string($_POST['cq_no2']);
			$c_amt2=mysql_real_escape_string($_POST['c_amt2']);
			$cq_no3=mysql_real_escape_string($_POST['cq_no3']);
			$c_amt3=mysql_real_escape_string($_POST['c_amt3']);
			$cq_no4=mysql_real_escape_string($_POST['cq_no4']);
			$c_amt4=mysql_real_escape_string($_POST['c_amt4']);
			
			$detail=mysql_real_escape_string($_POST['detail']);
			
			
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
			
			 $sesquant=mysql_fetch_assoc(mysql_query("select * from bank_account"));
			$quant=$sesquant['f_amount'];
			$quant=$quant - $payment;
			$up=mysql_query("update bank_account set f_amount=$quant ");
			
		   $query2="insert into transactions values(NULL,'$bill','entry','','$supplier','$subtotal','$vat','$vat_amt','$discount','$ftotal','$payment','$balance','$quant','$d_date','$mode','$t_date','$cq_no','','','','','','','','','','','','','','','','')" ; 
		 
			if(mysql_query($query2))
			{
			 	  $query1=mysql_query("insert into total_trans values(NULL,'$bill','entry','$ftotal','$payment','$quant','1','$supplier','','$t_date','$bill','$mode','$cq_no','$c_amt1','$cq_no2','$c_amt2','$cq_no3','$c_amt3','$cq_no4','$c_amt4','$detail','$cq1_date','$cq2_date','$cq3_date','$cq4_date')") ; 
				  	 $gst_r=mysql_real_escape_string($_POST['gst_r']);
				$cgst_amt=mysql_real_escape_string($_POST['cgst_amt']);
				$sgst_amt=mysql_real_escape_string($_POST['sgst_amt']);
			  $query2=mysql_query("insert into gst_pur_trans set billno='$bill' , gst_r='$gst_r', cgst_amt='$cgst_amt', sgst_amt='$sgst_amt', total= '$ftotal',supplier= '$supplier' ") ; 
			
			
				//echo "<script>window.open('p_add.php?bid=$bill');</script>";
				//header("location:purchase_add.php?bill=$bill ");
				 
				if($cq_no!='')
				{ $ccc=mysql_query("insert into chequebook values(NULL,'$cq_no','$cq1_date','$c_amt1','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no2!='')
				{ $ccc1=mysql_query("insert into chequebook values(NULL,'$cq_no2','$cq2_date','$c_amt2','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no3!='')
				{ $ccc2=mysql_query("insert into chequebook values(NULL,'$cq_no3','$cq3_date','$c_amt3','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no4!='')
				{ $ccc3=mysql_query("insert into chequebook values(NULL,'$cq_no4','$cq3_date','$c_amt4','$supplier','0','$bill','mobile','','')") ;}
				  header("Location:purchase_incmp.php");
			 }
			/* code for payment*/
			}
			else
			{
if(is_array($imei1) || is_object($imei1)) { 
				foreach($imei1 as $name)
					   {
					     $product= ($_POST['product'][$i]);
					    $model= ($_POST['model'][$i]); 
					   if($product == 0 || $model==0)
					   {
							echo "<script>alert('Please Select All Model Properly')</script>";			
							exit();		   
					   }
						 $imei2=$_POST['imei2'][$i];
						 $bar='';
						 $color1=$_POST['color1'][$i];
			
			$battery= ($_POST['battery'][$i]);
			$charge= ($_POST['charge'][$i]);
			$total= ($_POST['total'][$i]);
			$mrp= ($_POST['mrp'][$i]);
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
			} } }  } 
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
			
				
			
			} }  
			if($error==''){
		/* code for payment*/
		 	$subtotal=mysql_real_escape_string($_POST['subtotal']);
			$vat=mysql_real_escape_string($_POST['vat']);
			$vat_amt=mysql_real_escape_string($_POST['vat_amt']);
			$balance=mysql_real_escape_string($_POST['balance']);
			 $discount=mysql_real_escape_string($_POST['vatamt']);
			$payment=mysql_real_escape_string($_POST['payment']);
			$mode=mysql_real_escape_string($_POST['mode']);
			$ftotal=mysql_real_escape_string($_POST['ftotal']);
			$cq_no=mysql_real_escape_string($_POST['cq_no']);
			$c_amt1=mysql_real_escape_string($_POST['c_amt1']);
			$cq_no2=mysql_real_escape_string($_POST['cq_no2']);
			$c_amt2=mysql_real_escape_string($_POST['c_amt2']);
			$cq_no3=mysql_real_escape_string($_POST['cq_no3']);
			$c_amt3=mysql_real_escape_string($_POST['c_amt3']);
			$cq_no4=mysql_real_escape_string($_POST['cq_no4']);
			$c_amt4=mysql_real_escape_string($_POST['c_amt4']);
			
			$detail=mysql_real_escape_string($_POST['detail']);
			
			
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
			
			 $sesquant=mysql_fetch_assoc(mysql_query("select * from bank_account"));
			$quant=$sesquant['f_amount'];
			$quant=$quant - $payment;
			$up=mysql_query("update bank_account set f_amount=$quant ");
			
		   $query2="insert into transactions values(NULL,'$bill','entry','','$supplier','$subtotal','$vat','$vat_amt','$discount','$ftotal','$payment','$balance','$quant','$d_date','$mode','$t_date','$cq_no','','','','','','','','','','','','','','','','')" ; 
		 
			if(mysql_query($query2))
			{
			 	  $query1=mysql_query("insert into total_trans values(NULL,'$bill','entry','$ftotal','$payment','$quant','1','$supplier','','$t_date','$bill','$mode','$cq_no','$c_amt1','$cq_no2','$c_amt2','$cq_no3','$c_amt3','$cq_no4','$c_amt4','$detail','$cq1_date','$cq2_date','$cq3_date','$cq4_date')") ; 
				     $gst_r=mysql_real_escape_string($_POST['gst_r']);
				$cgst_amt=mysql_real_escape_string($_POST['cgst_amt']);
				$sgst_amt=mysql_real_escape_string($_POST['sgst_amt']);
			  $query2=mysql_query("insert into gst_pur_trans set billno='$bill' , gst_r='$gst_r', cgst_amt='$cgst_amt', sgst_amt='$sgst_amt', total= '$ftotal',supplier= '$supplier' ") ; 
				//echo "<script>window.open('p_add.php?bid=$bill');</script>";
				//header("location:purchase_add.php?bill=$bill ");
				 
				if($cq_no!='')
				{ $ccc=mysql_query("insert into chequebook values(NULL,'$cq_no','$cq1_date','$c_amt1','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no2!='')
				{ $ccc1=mysql_query("insert into chequebook values(NULL,'$cq_no2','$cq2_date','$c_amt2','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no3!='')
				{ $ccc2=mysql_query("insert into chequebook values(NULL,'$cq_no3','$cq3_date','$c_amt3','$supplier','0','$bill','mobile','','')") ;}
			if($cq_no4!='')
				{ $ccc3=mysql_query("insert into chequebook values(NULL,'$cq_no4','$cq3_date','$c_amt4','$supplier','0','$bill','mobile','','')") ;}
				  header("Location:purchase_incmp.php");
			 }
			/* code for payment*/	 
			}
	/* for ADD NEW Product

	if(isset($_POST['add_new']))

            {
			$bill=mysql_real_escape_string($_POST['bill']);
			$supplier=mysql_real_escape_string($_POST['supplier']);
			$product=mysql_real_escape_string($_POST['product']);
			$cat=mysql_real_escape_string($_POST['cat']);
			//$bar=mysql_real_escape_string($_POST['bar']);
			$model= ($_POST['model']);
			//$imei1=mysql_real_escape_string($_POST['imei1']);
			//$imei2=mysql_real_escape_string($_POST['imei2']);
			$battery= ($_POST['battery']);
			$charge= ($_POST['charge']);
			$total= ($_POST['total']);
			$mrp= ($_POST['mrp']);
			
			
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
		  $model= ($_POST['model'][$i]); 
			$battery= ($_POST['battery'][$i]);
			$charge= ($_POST['charge'][$i]);
			$total= ($_POST['total'][$i]);
			$mrp= ($_POST['mrp'][$i]);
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
			 $model= ($_POST['model'][$i]); 
			$battery= ($_POST['battery'][$i]);
			$charge= ($_POST['charge'][$i]);
			$total= ($_POST['total'][$i]);
			$mrp= ($_POST['mrp'][$i]);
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
	*/			
} 

 
			
} 	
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

<link rel="stylesheet" href="jqueryui.css">
<script src="jquery.js"></script>
<script src="jqueryui.js"></script>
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
	<script type="text/javascript" src="js/jquery-ui-1.7.2.custom.min.js"></script>
		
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
		});
	/*	function callM(idn)
	{
	var id = parseInt(idn,10);
	 var id1=$("#"+id).val();
			 
	$.getJSON("p_model.php",function(data){

    $.each(data,function(index,item) 
    {
      items+="<option value='"+item.model+"'>"+item.model+"</option>";
    });
    $("#0000000").html(items); 
  });				
	}*/
	</script>
	
	
	<script>
		 
		function updateSubtotal(tt)
	{			//	alert(tt);	
			  var ttt = parseInt(tt,10);
			 // alert(ttt);
			  var temp=0;
					for(i=9;i<=500;i=i+10)
					{
					$a=parseFloat($("#0000000").val()) ;
					// alert(a);
					if($("#0000000"+i).length>0)
					{
					
					 temp=parseFloat(temp)+parseFloat($("#0000000"+i).val());
				 	// alert(temp);
					}
					}
				
			
			var subtotal=parseFloat(temp);
			
			if($("#0000000").length>0)
			{
			var firstrowvalue=$("#0000000").val();
			
			subtotal=parseFloat(subtotal)+parseFloat(firstrowvalue);
			}
			subtotal=subtotal.toFixed(2);
			$("#subtotal").val(subtotal);
			$("#ftotal").val(subtotal);
			$("#balance").val(subtotal);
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
			var fvatamt = parseFloat(subtot) - parseFloat(vatper)  ;
			//var ftotal1 = parseFloat(subtot) + parseFloat(fvatamt);
			//fvat=fvatamt.toFixed(2);
		//	$("#v_amt").val(fvat);
			ftotal1=fvatamt.toFixed(2);
			$("#ftotal").val(ftotal1);
			 
		//	var ftotal2 = parseFloat(ftotal1) - parseFloat($("#dis").val());
		//	ftotal2=ftotal2.toFixed(2);
			
		//	$("#ftotal").val(ftotal2);
			balanceCalc();
	}
	function balanceCalc()
	{		if(parseFloat($("#payment").val()) > parseFloat($("#ftotal").val()))
			$("#payment").val(parseFloat($("#ftotal").val()));
			
			var result= parseFloat($("#ftotal").val()) - parseFloat( $("#payment").val() );
			result=result.toFixed(2);
			$("#balance").val(result);
	}
	</script>
<script>
function showHint(str,id) {
 
 var id = parseInt(id,10);
 if(id==0)
{
	{
	    var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("a0").innerHTML = this.responseText; 
            } 
        };
        xmlhttp.open("GET", "gethint.php?q=" + str, true);
        xmlhttp.send();
    }
} 
else{  
var i=id+1; 
{
	    var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("a0"+i).innerHTML = this.responseText; 
            } 
        };
        xmlhttp.open("GET", "gethint.php?q=" + str, true);
        xmlhttp.send();
    }
}
 
    
	document.getElementById("m1").innerHTML = this.hide(); 
    
}
/*
function showHint(countryId) { 
alert(1);
    var strURL="gethint.php?country="+countryId;
  var req = getXMLHTTP();
  if (req) {
   req.onreadystatechange = function() {
    if (req.readyState == 4) {
     // only if "OK"
     if (req.status == 200) {      
      document.getElementById('statediv').innerHTML=req.responseText;
      
     } else {
      alert("Problem while using XMLHTTP:\n" + req.statusText);
     }
    }    
   }   
   req.open("GET", strURL, true);
   req.send(null);
  }  
 }
*/ 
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
                       
					  </td>  <td >&nbsp;</td>
					  <td align="right"><strong>&nbsp;Category : </strong> <input name="cat" value="Mobile" readonly class="form-control" style="width:120px; "/></td>
					  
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
                      <td><div align="left"><strong>GST :</strong><br>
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

					<table width="800px" border="0" align="center" cellspacing="0" cellpadding="5" >
  						<tr>
                      <td align="center"><strong>Mobile Company  </strong></td> 
					<!-- <input name="vat[]" type="text"class="form-control" style="width:100px;"  onBlur ="alert('100')" >
					 </td>-->
					  <td align="center" ><strong > Model No  </strong></td> 
					 <td align="center" >   <strong>IMEI No 1 </strong> 
						<div id="suggesstion-box" style="list-style-type:none;font-size:14px; color:#F00;">
					 </td>
					  <td align="center" >   <strong>IMEI No 2</strong> 
                     </td> 
					    <td align="center"><strong>Color  </strong></td> 
						<td align="center"><strong>HSN </strong></td> 
					 <td align="center"><strong> </strong></td> 
						<td  align="center"><strong>MRP Rate </strong> </td>
					 <td  align="center"> <strong> Purchase Cost </strong></td>
                    </tr>
					 <tr id="duplicate">
					   
					 <td ><?php $select=mysql_query("select * from product_details"); ?>
                      	<select name="product[]" id="0" class=" form-control" style="width:120px;"  required="required" onChange="showHint(this.value,this.id)" >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option <?php if(isset($_post['product_id'])){if($_post['product_id']==$row['id']){echo "selected";}} ?> value="<?php echo $row['id'] ?>"><?php echo $a=$row['name']; ?></option>
                        <?php } ?>
                        </select></td>
					 
					 <td  >
					 <select name="model[]"   id="a0" class=" form-control" style="width:120px;"  required="required" >
                        
                        </select>
					 
						</td>
						<td><input name="imei1[]" type="text" placeholder="IMEI No 1" id="000" class="form-control"  style="width:100px;" value="" onBlur="if(this.value == '') document.getElementById('suggesstion-box').innerHTML = 'Please Enter IMEI No 1';" required="required"> </td>
						<td>
					  <input name="imei2[]" type="text" id="000" placeholder="IMEI No 2" class="form-control"  style="width:100px;" required="required"><input name="bar" id="0000" type="hidden" class="form-control" /></td>
					  <td>
					  <input name="color1[]" type="text" id="color1"  class="form-control" placeholder="Colour"  style="width:100px;" required="required"></td>
					  <td><input name="battery[]" type="text" id="00000" class="form-control"  style="width:100px;"  value="<?php $hsn = mysql_fetch_assoc(mysql_query("SELECT * FROM mobile_hsn")); echo $hsn['hsn'];?>" ></td>
					  <td><input name="charge[]" type="hidden" id="000000" class="form-control" style="width:100px;"  value="" ></td>
					  <td><input name="mrp[]" type="text" id="mrp"   style="width:120px;" class="form-control" required="required" />
                         </td>
					  <td>  
                          <input name="total[]" type="text" id="0000000" class="form-control" value="" style="width:120px;" onKeyUp="updateSubtotal(this.id)"  required="required"></td>  
                       <td width="50"><p><span><a id="minus" href=""  >[-]</a> <a id="plus" href="">[+]</a></span></p></td>
						</tr>
						
					 <!---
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
					    </tr>--->
					  </table>
					  
					  <br><br>
					  <table width="90%" border="0" align="center" cellpadding="10" cellspacing="0"   >
				 <tr style="height:30px">
						<td align="right"><strong>SubTotal :</strong></td>
						<td ><input name="subtotal" id="subtotal" type="text" value="0" readonly="" class="form-control" style="width:100px; text-align:right;   font-weight:bold; "/></td>
						<td align="right"><strong></strong></td>
						<td><input name="vat" type="hidden" id="vat" class="form-control" value="no" style="width:100px; font-weight:bold;"   onKeyUp="updateTotal()"/></td>
						<td align="right"><strong></strong></td>
						<td><input name="vat_amt" type="hidden" id="vat_amt" class="form-control" style="width:100px; font-weight:bold;"/></td>
					  </tr>
                     <tr style="height:30px">
					 <td><div align="right"><strong>Discount :</strong></div></td>
						<td><input  type="text" name="vatamt" id="vatt" value="0" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;"class="form-control" onKeyUp="updateTotal()"/></td>
						<td><div align="right"><strong>Detail :</strong></div></td>
						<td><textarea  name="detail" style="width:180px;" class="form-control" ></textarea></td>
						
						 <td   align="center">
                              <align="right"><strong>Final Total :</strong></div></td>
						<td><input name="ftotal" id="ftotal" type="text"  value="0.00"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control" onKeyUp="balanceCalc()"> 
                        </td>
						
						
						
						</tr>
						
						 <tr style="height:30px">
					 <td><div align="right"><strong>GST Rate :</strong></div></td>
						<td><input  type="text" name="gst_r" id="gst_r" value="0"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control"  /></td>
						<td><div align="right"><strong>Cgst Amount :</strong></div></td>
						<td><input  type="text"  id="cgst_amt" name="cgst_amt" value="0.00" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control" > </td>
						
						 <td   align="center">
                              <align="right"><strong>Sgst Amount :</strong></div></td>
						<td><input name="sgst_amt" id="sgst_amt" type="text"  value="0.00"  style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" class="form-control"  > 
                        </td>
						
						
						
						</tr>
					  <tr style="height:30px">
					    
						<td align="right"><strong>Payment :</strong></td>
						<td><input type="text" name="payment" style="width:100px; text-align:right; color:#333333; font-weight:bold; font-size:16px;" id="payment" value="0" class="form-control"  onKeyUp="balanceCalc()"/></td>
						<td align="right"><strong>Balance :</strong></td>
						<td><input name="balance" type="text" id="balance" class="form-control" style="width:150px; " value="0.00" readonly=""/></td>
						
						</tr>
					   <tr>
					   <td align="right"><strong>Due Date :</strong></td>
						<td width="200px"> <div class="input-group input-append date" id="dp1" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input name="d_date" class="form-control" id="datepicker11" type="text"  />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div>
						<!--<div  class="input-group input-append date" id="dp1" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="200px" class="form-control" type="text" readonly="" name="d_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>--></td>
						<td align="right"><strong>Mode :</strong></td>
						<td ><select name="mode" class="form-control" style="width:150px;">
						<option value="cash" selected>Cash</option>
						<option value="cheque">Cheque</option>
						<option value="credit">Credit Card</option>
						<option value="others">others</option>
						</select></td>
						</tr>
					   <tr>
						<td align="right" ><strong>Cheque No 1<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no" type="text" class="form-control" style="width:150px; font-weight:bold;"/></td>
						<td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp5" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq1_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 1 Amount :</strong></td>
						<td><input name="c_amt1" id="c_amt1" type="text" class="form-control" style="width:100px;" onKeyUp="balanceCalc1()" value="0.00"/></td>
					    
					    
					    </tr>
						<tr>
						<td align="right" ><strong>Cheque No 2<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no2" type="text"  class="form-control" style="width:150px; font-weight:bold;"/></td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq3_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 2 Amount :</strong></td>
						<td><input name="c_amt2" type="text" id="c_amt2" class="form-control" style="width:100px;" onKeyUp="balanceCalc2()" value="0.00"/></td>
					    </tr>
						<tr>
					   <td align="right" ><strong>Cheque No 3<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no3" type="text" class="form-control" style="width:150px; font-weight:bold;"/></td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp4" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq3_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 3 Amount :</strong></td>
						<td><input name="c_amt3" type="text" id="c_amt3" class="form-control" style="width:100px;" onKeyUp="balanceCalc3()" value="0.00"/></td>
					    </tr>
						<tr>
					  <td align="right" ><strong>Cheque No 4<br>(if Cheque) :</strong></td>
						<td ><input name="cq_no4" type="text" class="form-control" style="width:150px; font-weight:bold;"/></td>
						 <td align="right"><strong>Cheque Date :</strong></td>
						<td width="150px"><div  class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>" data-date-format="mm/dd/yyyy">
                                <input width="150px" class="form-control" type="text" readonly="" name="cq4_date"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div></td>
						<td align="right"><strong>Cheque 4 Amount :</strong></td>
						<td><input name="c_amt4" id="c_amt4" type="text" class="form-control" style="width:100px;" onKeyUp="balanceCalc4()"value="0.00"/></td>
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


       PAGE LEVEL SCRIPT -->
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
