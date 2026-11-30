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
body{
font-size:12px;
font-family:Arial;
}
</style>
</head>

<body>
 
<input name="print" type="button" value="Print" id="printButton" onClick="printpage()">
<table width="100%" border="1" cellspacing="0" cellpadding="5">
	 <tr>
	 <td colspan="10"> <center><b><font size="3">BHAWNA MOBS</br>
	 ELECTRONICS & ELECTRICALS </font></br>
		214, G.S.-1,Sai Shraddha Appt., Nandanwan Main Road, NAGPUR-09. </br>
		e-mail: bhawnamobsvishal@gmail.com</br>
		M : 9028376789,  
9923070070, 
Ph.:0712-2715423</br>
		
		GSTIN/UIN: 27AHTPD1183F1ZB</b></center>    
		</td>
	</tr>
	<tr> 
		<td colspan="7" align="left" >
			To: <br> <b><?php  echo $c['custmer_name'];?><br>
			<?php  echo $c['address'];?><br><?php  echo $c['contact'];?><b><br>
			GSTIN:-&nbsp; 27AHTPD1183F1ZB
		</td>
		<td colspan="3" align="right">
			<table width="100%" border="1" cellspacing="0" cellpadding="2"> 
			<tr>
				<td width="30%"><b>TAX INVOICE</b></td>
				<td width="30%"><b>CREDIT MEMO</b></td>
			</tr>
			<tr>
				<td>Bill No</td>
					<td><?php echo $bid;?></td>
			</tr>
			<tr>
				<td>DATE</td>
				<td><?php $mysqldate=$c['date']; 
					$phpdate = strtotime( $mysqldate );
					echo $phpdate = date("d-m-Y",$phpdate);?>
				</td>
			</tr>
			<tr>
				<td>DUE DATE</td>
				<td><?php $mysqldate=$tran['due']; 
					$phpdate = strtotime( $mysqldate );
					echo $phpdate = date("d-m-Y",$phpdate);?>
				</td>
			</tr> 
			</table>
		</td>
	</tr>
	<tr style="font-size:12px;font-family:Arial;">
			
			<th>ITEM NAME</th>
			<th>EMEI NO.</th>
			
			<th>HSN</th>
			<th>GST %</th>
			<th>QTY</th>
			<th>RATE</th>
			<th>AMOUNT</th>
			<th>LESS:DISCOUNT</th>
			<th>TAXABLE VALUE</th>
			<th >TOTAL</th>
		</tr>
	<tr>
		
			
			<td><?php echo $c['product']." ".$c['model_no']; if($c['colour']!=''){ echo "  ".$c['colour'];} ?></td>
			<td><?php echo $c['imei1'].", ".$c['imei2'];?></td>
			<td align="center"></td>
			<td align="center">12.00</td>
			<td align="center">1</td>
			<td align="right"><?php echo $c['price'];?></td>
			<td align="right"><?php echo $trans['subtotal'];?></td>
			<td align="right"><?php echo $trans['discount'];?></td>
			<td align="right"><?php echo $trans['subtotal'];?></td>
			
			
			
			<td align="right"><?php echo $gst['total'];?></td>
			
		</tr>
	
	
</table>	
		
		
		</font>

