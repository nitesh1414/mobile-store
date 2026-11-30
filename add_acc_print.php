<?php

	include_once "db.php"; 
	error_reporting (E_ALL ^ E_NOTICE);
	if(isset($_GET['bid']))
	{
		  $bid=$_GET['bid'];
		   $sales =mysql_query("SELECT * FROM acc_sales where billnumber='$bid' ");
		    $c=mysql_fetch_assoc($sales);
			
	}
		 
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
	<style>
	body 
	{
    text-transform: capitalize;
	font-family:arial;
	}
	</style>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
<!--<style type="text/css">
body
{
	text-transform:uppercase;	
}-->
</style>
</head>

<body>
<input name="print" type="button" value="Print" id="printButton" onClick="printpage()"></br></br>
<table width="100%" border="1" cellspacing="0" cellpadding="0" align="center">
 <tr>
    <td align="center" valign="top">
	
	<table width="100%"  cellspacing="0" cellpadding="0"  border="0">
      <tr>
        <td align="center" style="font-size:12px; width:40px"><strong>
		<font style="font-size:10px; text-decoration:underline"></font> </strong>
          <table width="100%" border="0" cellspacing="0" cellpadding="5">
            <tr style=" font-weight:bold;font-size:14px;" valign="top"  >
				<td width="40%" align="left"  style="text-align:left;padding-left:10px">VAT TIN: 27230315508 V Dt. 01-04-2006<br/> NMC LBT 091314P013105 </td>
				<td width="35%"><u>Subject to Nagpur Jurisdiction</u><br/><font style="padding-left:40px;color:red">CASH MEMO<font> </td>
				<td width="35%" style="text-align:right;padding-right:10px">
				M : 9028376789 <br/> 9923070070<br/>ph.:0712-2715423</td>
			</tr>
			
			<tr>
            <!--<td  colspan="3" style="background:url(../bill_bg.png) repeat"><div align="center"><strong><img src="../mobile.png" height="90" width="100%"/></strong> </div></td>-->
			<td colspan="3" align="center">
					<strong style="font-size:40px">BHAWNA MOBS</strong><br>
					<strong style="font-size:20px">ELECTRONICS & ELECTRICALS</strong><br>
		<strong style="font-size:14px">214, G.S.-1,Sai Shraddha Appt., Nandanwan Main Road, NAGPUR-09.</strong><BR>
					<strong style="font-size:14px">e-mail: bhawnamobsvishal@gmail.com</strong>
			</td>
            </tr>
			
          </table><hr></td>
      </tr>
      <tr>
        <td align="left" valign="top">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr width="30px" >
			<td  style="font-size:14px; padding-left:20px" align="left">Bill No.- <strong ><?php echo $bid;?></strong></td>
			<td  align="right" style="font-size:14px; padding-right:20px">Date: <strong ><?php $mysqldate=$c['date'];
		
					$phpdate = strtotime( $mysqldate );
					echo $phpdate = date("d/m/Y",$phpdate);?></strong>
			</td>
			</tr>
			<tr>
			<td colspan="2" style="font-size:14px; padding-right:20px" align="right">Sales Man - <strong ><?php 
			$s=$c['salesman'];
			$p=mysql_fetch_assoc(mysql_query("select * from salesman_details where id=$s"));
			echo $p['name'];	?></td>
			</tr>
			<tr>
			<td colspan="2"  style="font-size:14px; padding-left:20px">M/S -
             <strong> <?php  echo $c['customer_name'];?></strong></td>
			
			</tr>
			<tr>
			<td width="60%"  style="font-size:14px; padding-left:50px"><strong>  <?php  echo $c['address'];?></strong></td>
			</tr>
			<tr>
             <td colspan="2"  style="font-size:14px; padding-left:20px" align="left"> Mob.: <strong><?php  echo $c['contact'];?></strong></td>
			</tr>
			       
                </table>
                 
                </td>
            </tr>
          </table></td>
      </tr>
      <tr>
        <td><table width="100%" border="1" cellspacing="0" cellpadding="0" align="center" height="">
          <tr bgcolor="#CCCCCC" height="40px">
			 <td width="2%" align="center" bgcolor="#CCCCCC"><strong>Sr</strong></td>
            <td width="" align="left" bgcolor="#CCCCCC">&nbsp;&nbsp;<strong>PARTICULARS</strong></td>
            <td width="10%"  align="right" bgcolor="#CCCCCC"><strong>Qty.&nbsp;</strong></td>
            <td width="10%" align="right" bgcolor="#CCCCCC"><strong>Rate &nbsp;</strong></td>
            <td width="12%" align="right" bgcolor="#CCCCCC"><strong>Total &nbsp;</strong></td>
          </tr>
		  <?php
		  $sr=1;
			$query=mysql_query("SELECT * FROM acc_sales where billnumber='$bid' ");
		  while($row=mysql_fetch_array($query)){
			 
			 $a=$row['acc'];
			 $cs=$row['company'];
			$a_detail =mysql_fetch_assoc(mysql_query("SELECT * FROM  category_details where id=$a "));
			$c_detail =mysql_fetch_assoc(mysql_query("SELECT * FROM   company_details where id=$cs "));

		  ?>
          <tr style="border-bottom:no; height:40px;">
			<td><?php echo $sr; ?></td>
            <td align="left">&nbsp;&nbsp;<strong><?php echo $a_detail['category_name']; 
			if($cs!='0'){ echo " ( ".$c_detail['name']." ) " ; } ?></strong></td>
            <td width="10%"  align="right" ><strong><?php echo $row['quantity']; ?> &nbsp;</strong></td>
            <td width="15%" align="right" ><strong><?php echo $row['s_rate']; ?> &nbsp;</strong></td>
            <td width="15%" align="right" ><strong><?php echo $row['total']; ?> &nbsp;</strong></td>
          </tr>
		  <?php $sr++; }  ?>
		  <?php for($i=$sr;$i<=10;$i++){ ?>
			<tr style="border-bottom:no; height:30px;">
			<td></td><td></td><td></td><td></td><td></td>
          </tr><?php  } ?>

          <tr style="Font-weight:bold;">
            <td colspan="3">&nbsp;</td>
            <td  align="center">TOTAL</td>
            <td align="right"><?php echo $c['subtotal']; ?>&nbsp;</td>
          </tr >
		  <!--<tr style="Font-weight:bold">
            <td colspan="4" align="left" style="padding-left:10px;font-size:10px;">
			Service Center Address:-&nbsp;&nbsp;<?php echo $p_detail['s_address'];  ?><br>
			Service Center Contact No:-&nbsp;&nbsp;<?php echo $p_detail['s_no1']; if($p_detail['s_no2']!=''){echo " , ".$p_detail['s_no2'];}  ?>
			</td>
          </tr>-->
		  <tr style="Font-weight:bold">
            <td colspan="5" align="left" style="padding-left:10px;font-size:10px;"><b>Note: WARANTEE</b> is covered by the Company & Company's Service Center. It is not our risk and <br>responsibility. The Goods have been sold with this condition.Goods once sold will not be taken back. payment strictly Within 5 days. </td>
          </tr>
		  <tr style="Font-weight:bold">
          <td colspan="5" align="left" style="border:0;padding-left:10px;font-size:10px;">I/We hereby certify that my/our registration certificate under the Maharastra Value Added TAx Act, 2002 is in force on the date on which the sale of goods specified in this Tax Invoice is made by me/us & that the transaction of sale covered by this Tax Invoice has been effected by me/us & it shall be accounted for in the turn over of sale while filling of returns & the due tax. if any payable on the sale has been paid or shall be paid.  </td>
		  </tr>
		  <tr style="border:0;" style="Font-weight:bold">
	  <td style="font-size:9px;border:0;padding-left:15px"  colspan="3" > Customer's Sign </td>
		<td colspan="2" align="right" style="border:0;padding-right:15px"><br><br>
            <font style="color:red;font-size:9px;">For BHAWNA MOBS &nbsp;&nbsp;</font><br>
             <font style="font-size:9px;"> Signature&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font></td>
      </tr>
	  <tr style="Font-weight:bold">
      <td align="center" colspan="5" bgcolor="#CCCCCC">Thank you for Business with Us </td>
       </tr>
        </table></td>
		</tr>
	</table>
	
	<table width="48%" border="1" cellspacing="0" cellpadding="0" align="right" style="display:none">
 <tr>
    <td align="center" valign="top">
	
	<table width="100%"  cellspacing="0" cellpadding="0"  border="0">
      <tr>
        <td align="center" style="font-size:12px; width:40px"><strong>
		<font style="font-size:10px; text-decoration:underline"></font> </strong>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr style=" font-weight:bold;font-size:10px;" valign="top"  >
				<td width="40%" align="left"  style="text-align:left;padding-left:10px">VAT TIN: 27230315508 V Dt. 01-04-2006<br/> NMC LBT 091314P013105 </td>
				<td width="35%"><u>Subject to Nagpur Jurisdiction</u><br/><font style="padding-left:30px;color:red">CASH MEMO<font> </td>
				<td width="35%" style="text-align:right;padding-right:10px">
				M : 9028376789 <br/> 9422737866<br/>ph.:0712-2715423</td>
			</tr>
			<tr>
            <td  style="padding-right:01px" colspan="3" style="background:url(../bill_bg.png) repeat"><div align="center"><strong><img src="../mobile.png" height="90" width="100%"/></strong> 
              	
              </div><td></tr>
          </table><hr></td>
      </tr>
      <tr>
        <td align="left" valign="top">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
			<td style="font-size:12px; padding-left:20px" align="left">Bill No.- <strong ><?php echo $bid;?></strong></td>
			<td align="right" style="font-size:12px; padding-right:20px">Date: <strong ><?php $mysqldate=$c['date'];
		
					$phpdate = strtotime( $mysqldate );
					echo $phpdate = date("d/m/Y",$phpdate);?></strong>
			</td>
			</tr>
			
						<tr>
			<td  style="font-size:12px; padding-left:20px">M/S -
             <strong> <?php  echo $c['customer_name'];?></strong></td>
			<td  style="font-size:12px; padding-right:20px" align="right">Sales Man - <strong ><?php 
			$s=$c['salesman'];
			$p=mysql_fetch_assoc(mysql_query("select * from salesman_details where id=$s"));
			echo $p['name'];	?></td>
			</tr>
			<tr>
								<td style="font-size:12px; padding-left:40px"><strong>  <?php  echo $c['address'];?></strong></td>

             <td style="font-size:12px; padding-right:20px" align="right"> Mob.: <strong><?php  echo $c['contact'];?></strong></td>
			</tr>
			       
                    
                </table>
                 
                </td>
            </tr>
          </table></td>
      </tr>
      <tr>
        <td><table width="100%" border="1" cellspacing="0" cellpadding="0" align="center">
          <tr bgcolor="#CCCCCC">
			 <td width="2%" align="center" bgcolor="#CCCCCC"><strong>Sr</strong></td>
            <td width="" align="left" bgcolor="#CCCCCC">&nbsp;&nbsp;<strong>PARTICULARS</strong></td>
            <td width="10%"  align="right" bgcolor="#CCCCCC"><strong>Qty.&nbsp;</strong></td>
            <td width="15%" align="right" bgcolor="#CCCCCC"><strong>Rate &nbsp;</strong></td>
            <td width="15%" align="right" bgcolor="#CCCCCC"><strong>Total &nbsp;</strong></td>
          </tr>
		  <?php
		  $sr=1;
			$query=mysql_query("SELECT * FROM acc_sales where billnumber='$bid' ");
		  while($row=mysql_fetch_array($query)){
			 
			 $a=$row['acc'];
			 $cs=$row['company'];
			$a_detail =mysql_fetch_assoc(mysql_query("SELECT * FROM  category_details where id=$a "));
			$c_detail =mysql_fetch_assoc(mysql_query("SELECT * FROM   company_details where id=$cs "));

		  ?>
          <tr style="height:40px;">
			<td><?php echo $sr; ?></td>
            <td align="left">&nbsp;&nbsp;<strong><?php echo $a_detail['category_name']; 
			if($cs!='0'){ echo " ( ".$c_detail['name']." ) " ; } ?></strong></td>
            <td width="10%"  align="right" ><strong><?php echo $row['quantity']; ?> &nbsp;</strong></td>
            <td width="10%" align="right" ><strong><?php echo $row['s_rate']; ?> &nbsp;</strong></td>
            <td width="10%" align="right" ><strong><?php echo $row['total']; ?> &nbsp;</strong></td>
          </tr>
		  <?php $sr++; } ?>
			

          <tr style="Font-weight:bold">
            <td colspan="3">&nbsp;</td>
            <td  align="center">TOTAL</td>
            <td align="right"><?php echo $c['subtotal']; ?>&nbsp;</td>
          </tr >
		  <!--<tr style="Font-weight:bold">
            <td colspan="4" align="left" style="padding-left:10px;font-size:10px;">
			Service Center Address:-&nbsp;&nbsp;<?php echo $p_detail['s_address'];  ?><br>
			Service Center Contact No:-&nbsp;&nbsp;<?php echo $p_detail['s_no1']; if($p_detail['s_no2']!=''){echo " , ".$p_detail['s_no2'];}  ?>
			</td>
          </tr>-->
		  <tr>
            <td colspan="5" align="left" style="padding-left:10px;font-size:10px;"><b>Note: WARANTEE</b> is covered by the Company & Company's Service Center. It is not our risk and <br>responsibility. The Goods have been sold with this condition.Goods once sold will not be taken back. payment strictly Within 5 days. </td>
          </tr>
		  <tr>
          <td colspan="5" align="left" style="border:0;padding-left:10px;font-size:10px;">I/We hereby certify that my/our registration certificate under the Maharastra Value Added TAx Act, 2002 is in force on the date on which the sale of goods specified in this Tax Invoice is made by me/us & that the transaction of sale covered by this Tax Invoice has been effected by me/us & it shall be accounted for in the turn over of sale while filling of returns & the due tax. if any payable on the sale has been paid or shall be paid.  </td>
		  </tr>
		  <tr style="border:0;">
	  <td style="font-size:9px;border:0;padding-left:15px"  colspan="3" > Customer's Sign </td>
		<td colspan="2" align="right" style="border:0;padding-right:15px"><br><br>
            <font style="color:red;font-size:9px;">For BHAWNA MOBS &nbsp;&nbsp;</font><br>
             <font style="font-size:9px;"> Signature&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font></td>
      </tr>
	  <tr >
      <td align="center" colspan="5" bgcolor="#CCCCCC">Thank you for Business with Us </td>
       </tr>
        </table></td>
		</tr>
	  
	  
    </table>
</body>
</html>
