<?php
require_once("db.php");
//error_reporting(0);
$count_p=mysql_query("SELECT * FROM stock_avail where quantity > 0");
 
		$selected_date=$_GET['from'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'd-m-Y', $selected_date );
			$fromdate=$mysqldate;


?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Mobile Stock Report</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<style type="text/css" media="print">
.hide{display:none}
</style>
<!--<style type="text/css">
body
{
	text-transform:uppercase;	
}
</style>-->
<script type="text/javascript">
function printpage() {
document.getElementById('printButton').style.visibility="hidden";
window.print();
document.getElementById('printButton').style.visibility="visible";  
}
</script>
<body>
<input name="print" type="button" value="Print" id="printButton" onClick="printpage()">
<table width="700"  border="1" bordercolor="#ccc" cellspacing="0" cellpadding="0" align="center">
  <tr  height="25px">
    <td height="30" colspan="5" align="center">
	<strong style="font-size:40px">BHAWNA MOBS</strong><br>
				<!--	<strong style="font-size:20px">ELECTRONICS & ELECTRICALS</strong><br>
		<strong style="font-size:14px">214, G.S.-1,Sai Shraddha Appt., Nandanwan Main Road, NAGPUR-09.</strong><BR>
					<strong style="font-size:14px">e-mail: bhawnamobsvishal@gmail.com</strong>-->
   </tr>

  <tr>
    <td height="" colspan="5" align="center"><strong style="font-size:20px">Mobile Stock Report </strong>
	<p  style="text-align:right"><strong>Date :- <?php echo  $fromdate;?>&nbsp;&nbsp;</strong></p></td>
   </tr>
			<tr  height="25px">
				<td width="4%" align="center" ><strong>Sr</strong></td>
                <td width="6%" align="left" ><strong>&nbsp;&nbsp;Product</strong></td>
               <td width="4%" ><strong> Quantity </strong></td>
			   <td ><strong><table><tr><td > Model</td> 
									<td width="20%" align="left" style="text-align:left;padding-left:5px"> Color</td>
									<td width="10%" align="right" style="text-align:right;padding-right:5px"> Price </td></tr></table></strong></td>
			   <td width="14%" style="text-align:right"><strong>Total Price &nbsp;&nbsp;</strong></td>
               
        </tr>
			  <?php  $sr=1;
			 while($row=mysql_fetch_array($count_p)) {  ?>
		<tr height="25px">
				<td align="center" valign="top"><?php echo $sr; ?></td>
                <td align="left" valign="top">&nbsp;&nbsp;<?php $id1=$row['product_id']; 
												$p=mysql_query("select * from product_details where id=$id1");
												$p1=mysql_fetch_assoc($p);
												echo $p1['name']; ?>&nbsp;&nbsp;</td>
				 <td align="right" valign="top"><?php 
				 echo $count=mysql_result(mysql_query("Select count(*) from stock_entries where product_id='$id1' and status='0' "),0) ; ?>&nbsp;&nbsp;&nbsp;</td>
				  <td  valign="top"><table><?php   $cat=mysql_query("Select * from stock_entries where product_id='$id1' and status='0' ") ; 
									while($row1=mysql_fetch_assoc($cat)) { ?> 
									
									<tr><td ><?php 
									$m = mysql_fetch_array(mysql_query("SELECT * FROM company_model WHERE id='".$row1['model_no']."'")); 
									echo $m['model']; ?></td>
									<td  width="20%" align="left" style="text-align:left;padding-left:5px"><?php echo $row1['colour']; ?> </td>
									<td width="10%" align="right" style="text-align:right"> <?php echo $row1['total']; ?>&nbsp;</td>
									</tr>
									<?php } ?>
									</table></td>
				  <td align="right" valign="top"><?php echo $p2=$db->queryUniqueValue("select sum(total) from stock_entries where product_id=$id1 AND status=0");?>&nbsp;&nbsp;</td>
         </tr>
			 <?php  $sr++; } ?>
			 <tr height="25px">
				<td align="right" colspan="3"><b>Total :</b>&nbsp;&nbsp;</td>
                <td align="right" colspan="2"><b><?php echo  $db->queryUniqueValue("select sum(total) from stock_entries where status=0");?>&nbsp;&nbsp;</b></td>
         </tr>
			</table>
</body>
</html>
<?php


?>