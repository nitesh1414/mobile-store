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
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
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
font-size:11px;
font-family:Arial;
}
.note{
font-family:'kruti dev 010';
font-size:14px;
}
</style>
</head>

<body>
 
<input name="print" type="button" value="Print" id="printButton" onClick="printpage()">
<table width="100%" border="1" cellspacing="0" cellpadding="0">
	 <tr>
	 <td colspan="10"> 
	  <center><b><font size="1">Subject To Nagpur Jurisdiction</center>  <br/> 
	 
	 
	 <center><b><font size="8">
	 
	 
	 BHAWNA MOBS </font></br>
	 <center><b><font size="3">ELECTRONICS & ELECTRICALS </font></br>
		214, G.S.-1,Sai Shraddha Appt., Nandanwan Main Road, NAGPUR-09. </br>
		e-mail: bhawnamobsvishal@gmail.com</br>
		M : 9028376789,  
9923070070, 
Ph.:0712-2715423</center></br>
		
		 <center><b><font size="3">GSTIN/UIN: 27AHTPD1183F1ZB</font></b></center>  <br/>  
		</td>
	</tr>
	<tr height="60px"> 
		<td colspan="6" align="left" style="font-size: 16px;" >
			To: <br> <b><?php  echo $c['custmer_name'];?><br>
			<?php  echo $c['address'];?><br><?php  echo $c['contact'];?><br><?php if($c['bar']!=''){ ?>GST:<?php  echo $c['bar']; }?><b>
		</td>
		<td colspan="3" align="right">
			<table width="100%" border="0" cellspacing="0" cellpadding="2"> 
			<tr >
				<td width="30%" style="border-bottom:solid 2px #000; font-size:14px;"><b>TAX INVOICE</b></td>
				<td width="30%" style="border-left:solid 2px #000;border-bottom:solid 2px #000; font-size:14px;"><b>CREDIT MEMO</b></td>
			</tr>
			<tr>
				<td style="border-left:none;border-bottom:solid 2px #000">Bill No</td>
					<td style="border-left:solid 2px #000;border-bottom:solid 2px #000"><?php echo $bid;?></td>
			</tr>
			<tr >
				<td style="border-left:none;border-bottom:solid 2px #000">DATE</td>
				<td style="border-left:solid 2px #000;border-bottom:solid 2px #000"><?php $mysqldate=$c['date']; 
					$phpdate = strtotime( $mysqldate );
					echo $phpdate = date("d-m-Y",$phpdate);?>
				</td>
			</tr>
			<tr >
				<td style="border-left:none;border-bottom:none">DUE DATE</td>
				<td style="border-left:solid 2px #000"><?php $mysqldate=$trans['due']; 
				
					$phpdate = strtotime( $mysqldate );
					if($phpdate)
					{
					echo $phpdate = date("d-m-Y",$phpdate);
				}?>
				</td>
			</tr> 
			</table>
		</td>
	</tr>
	<tr height="30px" style="font-size:11px;font-family:Arial;" bgcolor="#CCCCCC">
			
			<th colspan="2">ITEM NAME</th>
			
			
			<th>HSN</th>
			<th>GST %</th>
			<th>QTY</th>
			<th>AMOUNT</th>
			<th>LESS:<br/>DISCOUNT</th>
			<th>TAXABLE VALUE</th>
			<th >TOTAL</th>
		</tr>
	<tr >
		
			
			<td colspan="2">
			<table>
				<tr height="40px">
				<td>MODEL :</td><td  style="Font-weight:bold"><?php $m = mysql_fetch_array(mysql_query("SELECT * FROM company_model WHERE id='".$c['model_no']."'"));
				echo $c['product']." ".$m['model']; if($c['colour']!=''){ echo "  ".$c['colour'];} ?></td>
				</tr>
				<tr height="40px">
				<td>IMEI :</td><td style="Font-weight:bold"> <?php if($c['imei1']!=''){ echo "1) ".$c['imei1']; }?></td>
				</tr> 
				<tr height="40px">
				<td></td><td  style="Font-weight:bold"><?php if($c['imei2']!=''){ echo "2) ".$c['imei2']; } ?></td>
				</tr>
				
				
				<tr height="40px">
				<td>FINANCE :</td><td style="Font-weight:bold"> <?php $f=$trans['finance']; 
				$f_name=mysql_fetch_assoc(mysql_query("SELECT * FROM finance where id=$f "));
				echo $f_name['name'];?></td>
				</tr>
				<tr height="40px">
				<td>Dp :</td><td style="Font-weight:bold"> <?php echo $trans['dp']; ?></td>
				</tr>
				<tr height="40px">
				<td>EMI :</td><td style="Font-weight:bold"> <?php echo $trans['emi']; if($trans['noemi']!=''){ echo " x ".$trans['noemi']." MONTHS";} ?></td>
				</tr>
				<tr height="40px">
				<td>EMI Card Payment:</td><td style="Font-weight:bold"> <?php echo $trans['emi_payment']; ?></td>
				</tr>
				
				<!----<tr height="30px">
				<!--<td>INSURANCE NO :</td><td style="Font-weight:bold"> <?php echo $trans['insurance']; ?></td>
				</tr>---->
				
			</table></td>
			
			<td align="center" valign="top" ><?php echo $c["battery"]; /*$hsn = mysql_fetch_assoc(mysql_query("SELECT * FROM mobile_hsn")); echo $hsn['hsn'];*/?></td>
			<td align="center" valign="top" >12%</td>
			<td align="center" valign="top" >1</td>
			
			<td align="right" valign="top" ><?php echo $trans['subtotal'];?></td>
			<td align="right" valign="top" ><?php echo $trans['discount'];?></td>
			<td align="right" valign="top" ><?php echo $gst['tax_value'];?> </td>
			
			
			
			<td align="right" valign="top"  ><?php echo $gst['tax_value'];?></td>
			
		</tr>
		<tr height="30px">
		<td colspan="2"></td>
		<td></td>
		
		<td align="center">1</td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td align="right"><b><?php echo $gst['tax_value'];?></b></td>
		
		
		
		
		
		</tr>
		
		<tr height="30px">
			<td colspan="7"><b>REMARK&nbsp;</b><br/><br/>
				
			</td>
			<td ><b>CGST:(<?php $gst1 = mysql_fetch_assoc(mysql_query("SELECT * FROM mobile_gst")); echo $gst1['gst'];?>%)  :<?php $sum14 = mysql_result(mysql_query("SELECT SUM(sgst_amt) FROM gst_transaction where billno='$bid'"),0); 
			echo $sum14 ; ?></b><br/><br/>
			
			<b>SGST:(<?php $gst2 = mysql_fetch_assoc(mysql_query("SELECT * FROM mobile_gst")); echo $gst2['gst'];?>%)  :<?php 
				$sum15 = mysql_result(mysql_query("SELECT SUM(cgst_amt) FROM gst_transaction where billno='$bid'"),0); echo $sum15 ;?></b><br/>
			
			
			</td>
			
			<td align="right">
				
				<b>
				<?php $sum14 = mysql_result(mysql_query("SELECT SUM(sgst_amt) FROM gst_transaction where billno='$bid'"),0); 
				$sum15 = mysql_result(mysql_query("SELECT SUM(cgst_amt) FROM gst_transaction where billno='$bid'"),0); echo $sum15 + $sum14;?></b>
				
				
			
			</td>
			
		
		</tr>
		
		<tr height="30px">
		<td colspan="7"><b> Rs.:-</b><?php $sum5 = mysql_result(mysql_query("SELECT SUM(total) FROM gst_transaction where billno='$bid'"),0); ?>
		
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

?> 		</td>
		
		<td ><b>BILL AMT.</b></td>
		
		<td align="right"><b><?php echo $gst['total'];?></b></td>
		
		
		</tr>
		
		<tr height="30px"><td colspan="9" class="note1"> <b> नोट : सर्व्हिस सेन्टर जाने  की  जिम्मेदारी ग्राहक की स्वयं होगी  ।</b></td></tr>
		
		<tr height="30px"><td colspan="9"><b>Service Center Address:- ,</b><br>  
<b>Service Center Contact No:-</b></td></tr>

<tr height="30px"><td colspan="10"><b>Note:</b> WARANTEE Is Covered By The Company & Company's Service Center. It Is Not Our Risk And Responsibility. The Goods Have Been Sold With This Condition.Goods Once Sold Will Not Be Taken Back. Payment Strictly Within 5 Days.</td></tr>

<tr><td colspan="9" height="60px">
Customer's Sign&nbsp;&nbsp;:-

<div  align="right"><font style="color:red;font-size:9px;"><b>For BHAWNA MOBS </b>&nbsp;&nbsp;</font><br/>
Signature

</div></td></tr>
 <?php if($trans['wishesh']!='') { ?>
      <tr style="Font-weight:bold" height="30px">
      <td align="center" colspan="10" bgcolor="#CCCCCC"><?php  echo $trans['wishesh']; ?></td>
       </tr>
       <?php } ?>
<tr><td colspan="9" align="center" bgcolor="#CCCCCC" height="30px"><b>Thank You For Business With Us</b></td></tr>
	
	
</table>	
		
		
		</font>

