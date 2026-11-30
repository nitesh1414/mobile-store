<?php
include_once "db.php"; 
	error_reporting (E_ALL ^ E_NOTICE);
	if(isset($_GET['bid']))
	{
		  $bid=$_GET['bid'];
		 
		   $sales =mysql_query("SELECT * FROM stock_sales where billnumber='$bid'");
		    $c=mysql_fetch_assoc($sales);
			$p=$c['product'];
			$p_detail =mysql_fetch_assoc(mysql_query("SELECT * FROM  product_details where name='$p' "));
		   $trans =mysql_fetch_assoc(mysql_query("SELECT * FROM transactions where bill_no='$bid' AND type='sales' "));
		   $f=$trans['finance']; 
		   $gst =mysql_fetch_assoc(mysql_query("SELECT * FROM gst_transaction where billno='$bid'"));
		 
	}
	
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Sales Print</title>
<style type="text/css" media="print">
.hide{display:none}

</style>
<script type="text/javascript">
function printpage() {
document.getElementById('printButton').style.visibility="hidden";
window.print();
document.getElementById('printButton').style.visibility="visible";  
}
</script>
<style type="text/css">
<!--
.style1 {font-size: 10px}
-->
</style>
</head>

<body>
<input name="print" type="button" value="Print" id="printButton" onClick="printpage()">




<table width="100%" border="1" cellspacing="0" cellpadding="0">
	 <tr><font size="5" face="arial" ><td > <center>BHAWNA MOBS</br>
	 ELECTRONICS & ELECTRICALS</br>
		214, G.S.-1,Sai Shraddha Appt., Nandanwan Main Road, NAGPUR-09. </br>
		e-mail: bhawnamobsvishal@gmail.com</br>
		M : 9028376789,  
9923070070, 
Ph.:0712-2715423</br>
		
		GSTIN/UIN: 27AHTPD1183F1ZB</center>    
		</td></font>
		<font size="2" face="arial" >
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
	<table width="100%" border="1" cellspacing="0" cellpadding="0">
	
		<td  width="70%"><center><h3>INVOICE</h3></center></td>
		<td><table width="100%" border="1" cellspacing="0" cellpadding="0">
		<tr><td width="5%"></td><td>Original for Receipient</td></tr>
		<tr><td></td><td>Duplicate for Supplier/Transporter</td></tr>
		<tr><td></td><td>Triplicate for Supplier</td></tr>
		</table></td></table>
	</tr>
	<tr >
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td width="10%"  style="border-left:solid 2px #000">Reverse Charge</td><td>:</td><td width="20%"></td>
		<td width="10%"></td><td width="10%"></td>
		<td  width="10%" >Transportation Mode</td><td>:</td><td width="40%" style="border-right:solid 2px #000"></td>
	</tr>
	
	<tr>
		<td style="border-left:solid 2px #000">Invoice No.</td><td>:</td><td><?php echo $bid;?></td>
		<td></td><td></td>
		<td>Vehicle Number</td><td>:</td><td style="border-right:solid 2px #000"></td>
	</tr>
	
	<tr>
		<td style="border-left:solid 2px #000">Invoice Date</td><td>:</td><td ><?php $mysqldate=$c['date'];
		
					$phpdate = strtotime( $mysqldate );
					echo $phpdate = date("d-m-Y",$phpdate);?></td>
		<td></td><td></td>
		<td>Date Of Supply</td><td>:</td><td style="border-right:solid 2px #000"></td>
	</tr>
	
	<tr>
	<td style="border-left:solid 2px #000">State</td><td>:</td><td>Maharashtra</td><td>State Code :</td><td></td><td>Place Of Supply</td><td>:</td><td style="border-right:solid 2px #000"></td>
	</tr>
	
	</table>
	</tr>
	
	
	
	<tr>
	<td><table width="100%" border="1" cellspacing="0" cellpadding="0"><tr><center><th width="50%">Details Of Receiver | Billed To : </th></center><th width="50%">Details Of Consignee | Shipped To :</th></tr></table></td></tr>
	<tr>
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
	
	
	
	<tr>
	<td width="10%" style="border-left:solid 2px #000">Name</td><td>:</td><td width="20%"><?php  echo $c['custmer_name'];?></td><td width="10%"></td><td width="10%"></td>
	<td  width="10%" >Name</td><td>:</td><td width="20%">Bhawana Mobile</td><td width="10%"></td><td width="10%"
	style="border-right:solid 2px #000"></td>
	</tr>
	
	<tr><td style="border-left:solid 2px #000">Address</td><td>:</td><td><?php  echo $c['address'];?><br><?php  echo $c['contact'];?></td><td></td><td></td><td>Address</td><td>:</td><td>214, G.S.-1,Sai Shraddha Appt., Nandanwan Main Road, NAGPUR-09.</td><td width="10%"></td><td style="border-right:solid 2px #000"></td></tr>
	
	<tr><td style="border-left:solid 2px #000">GSTIN</td><td>:</td><td></td><td></td><td></td><td>GSTIN</td><td>:</td><td></td><td width="10%"></td><td style="border-right:solid 2px #000"></td ></tr>
	
	<tr><td style="border-left:solid 2px #000">State</td><td>:</td><td>Maharashtra</td><td>State Code :</td><td></td><td>State</td><td>:</td><td>Maharashtra</td><td width="10%">State Code :</td><td style="border-right:solid 2px #000"></td></tr>
	
	</table>
	</tr>
	
	
	
	
	<tr>
	 <table width="100%" border="1" cellspacing="0" cellpadding="0" style="font-size:10px">
		<tr>
			
			<th>Model</th>
			<th>EMIE NO.</th>
			
			<th>HSN ACS</th>
			<th>UOM</th>
			<th>QTY</th>
			<th>Rate</th>
			<th>Amount</th>
			<th>Less:Discount</th>
			<th>Taxable Value</th>
			<th >CGST <br>
			<span style="text-align:left">Rate </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Amount</th>
			<th >SGST <br>
			Rate &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Amount</th>
			
			<th >Total</th>
		</tr>
		
		<tr>
		
			
			<td><?php echo $c['product']." ".$c['model_no']; if($c['colour']!=''){ echo "  ".$c['colour'];} ?></td>
			<td><?php echo $c['imei1']." ".$c['imei2'];?></td>
			<td align="center"></td>
			<td align="center"></td>
			<td align="center">1</td>
			<td align="right"><?php echo $c['price'];?></td>
			<td align="right"><?php echo $trans['subtotal'];?></td>
			<td align="right"><?php echo $trans['discount'];?></td>
			<td align="right"><?php echo $trans['subtotal'];?></td>
			
			<td align="center">12.00 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $gst['cgst_amt'];?></td>
			<td align="center">12.00 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $gst['sgst_amt'];?></td>
			
			<td align="right"><?php echo $gst['total'];?></td>
			
		</tr>
		
		<tr>
			
			
			<td></td>
			<td></td>
			<td></td>
			<td>Total</td>
			<td align="center">-</td>
			<td></td>
			
			
			<td align="right"><?php $sum1 = mysql_result(mysql_query("SELECT SUM(subtotal) FROM transactions where bill_no='$bid' AND type='sales' "),0); echo $sum1;?></td>
			<td align="center">-</td>
			
			<td align="right"><?php $sum1 = mysql_result(mysql_query("SELECT SUM(subtotal) FROM transactions where bill_no='$bid' AND type='sales' "),0); echo $sum1;?></td>
			
			<td  align="right"><?php $sum3 = mysql_result(mysql_query("SELECT SUM(cgst_amt) FROM gst_transaction where billno='$bid'"),0); echo $sum3;?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
			
			<td  align="right"><?php $sum4 = mysql_result(mysql_query("SELECT SUM(sgst_amt) FROM gst_transaction where billno='$bid'"),0);?><?php echo $sum4;?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
			
			<td align="right"><?php $sum5 = mysql_result(mysql_query("SELECT SUM(total) FROM gst_transaction where billno='$bid'"),0); echo $sum5;?></td>
		</tr>
		
	</table>
	</tr>
	<tr><table width="100%" border="1" cellspacing="0" cellpadding="0" style="font-size:10px">
		<td  width="50%"><table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr><td width="35%">Total GST In Words</td><td width="1%">:</td><td>
		<?php $sum211 = mysql_result(mysql_query("select SUM(cgst_amt) from gst_transaction where billno='$bid'"),0);
		 $sum311 = mysql_result(mysql_query("select SUM(sgst_amt) from gst_transaction where billno='$bid'"),0);
		 ?>
		
		<?php  
 $nwords = array("", "ONE", "TWO", "THREE", "FOUR", "FIVE", "SIX", 
	      	  "SEVEN", "EIGHT", "NINE", "TEN", "ELEVEN", "TWELVE", "THIRTEEN", 
	      	  "FOURTEEN", "FIFTEEN", "SISXTEEN", "SEVENTEEN", "EIGHTEEN", 
	     	  "NINETEEN", "TWENTY", 30 => "THIRTY", 40 => "FOURTY",
                     50 => "FIFTY", 60 => "SIXTY", 70 => "SEVENTY", 80 => "EIGHTY",
                     90 => "NINETY" );
function decimal_to_words($x)
{
	$x = str_replace(',','',$x);
	$pos = strpos((string)$x, ".");
	if ($pos !== false) { $decimalpart= substr($x, $pos+1, 2); $x = substr($x,0,$pos); }
	$tmp_str_rtn = number_to_words ($x);
	if($decimalpart>0)
		$tmp_str_rtn .= ' AND '  . number_to_words($decimalpart) . ' PAISE only';
		else
		$tmp_str_rtn .= ' RUPEES only';
	return   $tmp_str_rtn;
} 

function number_to_words ($x)
{
     global $nwords; 
     if(!is_numeric($x))
     {
         $w = '#';
     }else if(fmod($x, 1) != 0)
     {
         $w = '#';
     }else{
         if($x < 0)
         {
             $w = 'minus ';
             $x = -$x;
         }else{
             $w = '';
         }
         if($x < 21)
         {
             $w .= $nwords[$x];
         }else if($x < 100)
         {
             $w .= $nwords[10 * floor($x/10)];
             $r = fmod($x, 10);
             if($r > 0)
             {
                 $w .= ' '. $nwords[$r];
             }
         } else if($x < 1000)
         {
		
             $w .= $nwords[floor($x/100)] .' HUNDRED';
             $r = fmod($x, 100);
             if($r > 0)
             {
                 $w .= ' '. number_to_words($r);
             }
         } else if($x < 100000)
         {
         	$w .= number_to_words(floor($x/1000)) .' THOUSAND';
             $r = fmod($x, 1000);
             if($r > 0)
             {
                 $w .= ' ';
                 if($r < 100)
                 {
                     $w .= ' ';
                 }
                 $w .= number_to_words($r);
             }
         } else {
             $w .= number_to_words(floor($x/100000)) .' LACKS';
             $r = fmod($x, 100000);
             if($r > 0)
             {
                 $w .= ' ';
                 if($r < 100)
                 {
                     $word .= ' ';
                 }
                 $w .= number_to_words($r);
             }
         }
     }
     return $w;
}
$dectoword = decimal_to_words($sum211+$sum311);
 
echo $dectoword ; 

?> </td></tr>
		<tr><td>Total Invoice Amount In Words</td><td>:</td><td ><i><font size="1" face="verdana" >
		
		<?php $sum5 = mysql_result(mysql_query("SELECT SUM(total) FROM gst_transaction where billno='$bid'"),0); ?>
		
		<?php  
 $nwords = array("", "ONE", "TWO", "THREE", "FOUR", "FIVE", "SIX", 
	      	  "SEVEN", "EIGHT", "NINE", "TEN", "ELEVEN", "TWELVE", "THIRTEEN", 
	      	  "FOURTEEN", "FIFTEEN", "SISXTEEN", "SEVENTEEN", "EIGHTEEN", 
	     	  "NINETEEN", "TWENTY", 30 => "THIRTY", 40 => "FOURTY",
                     50 => "FIFTY", 60 => "SIXTY", 70 => "SEVENTY", 80 => "EIGHTY",
                     90 => "NINETY" );
function decimal_to_word($y)
{
	$y = str_replace(',','',$y);
	$pos = strpos((string)$y, ".");
	if ($pos !== false) { $decimalpart= substr($y, $pos+1, 2); $y = substr($y,0,$pos); }
	$tmp_str_rtn = number_to_word ($y);
	if($decimalpart>0)
		$tmp_str_rtn .= ' AND '  . number_to_word($decimalpart) . ' PAISE only';
		else
		$tmp_str_rtn .= ' RUPEES only';
	return   $tmp_str_rtn;
} 

function number_to_word ($y)
{
     global $nwords; 
     if(!is_numeric($y))
     {
         $w = '#';
     }else if(fmod($y, 1) != 0)
     {
         $w = '#';
     }else{
         if($y < 0)
         {
             $w = 'minus ';
             $y = -$y;
         }else{
             $w = '';
         }
         if($y < 21)
         {
             $w .= $nwords[$y];
         }else if($y < 100)
         {
             $w .= $nwords[10 * floor($y/10)];
             $r = fmod($y, 10);
             if($r > 0)
             {
                 $w .= ' '. $nwords[$r];
             }
         } else if($y < 1000)
         {
		
             $w .= $nwords[floor($y/100)] .' HUNDRED';
             $r = fmod($y, 100);
             if($r > 0)
             {
                 $w .= ' '. number_to_word($r);
             }
         } else if($y < 100000)
         {
         	$w .= number_to_word(floor($y/1000)) .' THOUSAND';
             $r = fmod($y, 1000);
             if($r > 0)
             {
                 $w .= ' ';
                 if($r < 100)
                 {
                     $w .= ' ';
                 }
                 $w .= number_to_word($r);
             }
         } else {
             $w .= number_to_word(floor($y/100000)) .' LACKS';
             $r = fmod($y, 100000);
             if($r > 0)
             {
                 $w .= ' ';
                 if($r < 100)
                 {
                     $word .= ' ';
                 }
                 $w .= number_to_word($r);
             }
         }
     }
     return $w;
}
$dectowords = decimal_to_word($sum5);
 
echo $dectowords ; 

?> 
		
		</font></i></td></tr>
		</table></td>
		
		
		
		<td  width="50%"><table width="100%" border="0" cellspacing="0" cellpadding="0">
		
		<tr><td  >Total Amount Before Tax</td><td width="38%" align="right"><?php $sum12 = mysql_result(mysql_query("SELECT SUM(subtotal) FROM gst_transaction where billno='$bid'"),0); echo $sum12;?></td></tr>
		
		<tr><td>Add : CGST</td><td align="right"><?php $sum13 = mysql_result(mysql_query("SELECT SUM(cgst_amt) FROM gst_transaction where billno='$bid'"),0); echo $sum13;?></td></tr>
		
		<tr><td>Add : SGST</td><td align="right"><?php $sum14 = mysql_result(mysql_query("SELECT SUM(sgst_amt) FROM gst_transaction where billno='$bid'"),0); echo $sum14;?></td></tr>
		
		
		
		<tr><td>Tax Amount: GST</td><td align="right">
		<?php $sum21 = mysql_result(mysql_query("select SUM(cgst_amt) from gst_transaction where billno='$bid'"),0);
		 $sum31 = mysql_result(mysql_query("select SUM(sgst_amt) from gst_transaction where billno='$bid'"),0);echo $sum21+$sum31;
		 ?>
		
		</td></tr>
		
		<tr><td>Total Amount After Tax</td><td align="right"> <?php $sum5 = mysql_result(mysql_query("SELECT SUM(total) FROM gst_transaction where billno='$bid'"),0); echo $sum5;?></td></tr>
		
		<tr><td>GST Payble On Reverse Charge </td><td></td></tr>
		</table></td></table>
	</tr>
	
	
	<tr>
		<table width="100%" border="0" cellspacing="0" cellpadding="0">
			<td style="border-left:solid 2px #000"><table width="100%" border="1" cellspacing="0" cellpadding="0">
			<tr><td colspan="4"><center>: Bank Details :</center></td></tr>
		<tr><td width="20%" >Bank Account Number</td><td width="40%"></td><td rowspan="2"><center>Common Seal </center></td></tr>
		<tr><td>Bank Branch IFSC</td><td></td></tr>
		<tr><td colspan="4"><center>: Terms and Conditions :</center></td></tr>
			
			
			
				</table>
			</td>
			<td width="50%" style="border-right:solid 2px #000"><center>Certified that the particulars given above are true and correct</br>
<h4><center>For,BHAWNA MOBS.</center></h4>
<h6><center>Authorised Signitory</center></h6></td>
		</table>
	</tr>
	
	
	<tr><table width="100%" border="1" cellspacing="0" cellpadding="0"><tr><td style="align:right" colspan="2">[E&OE]</td></tr></table></td>
	
</table	>
</font>
</table	>

	

</body>
</html>
