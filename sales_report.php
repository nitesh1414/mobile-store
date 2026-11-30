<?php

if(isset($_GET['from_sales_date']) && isset($_GET['to_sales_date']) && $_GET['from_sales_date']!='' && $_GET['to_sales_date']!='' )
{
	include_once "db.php"; 
	error_reporting (E_ALL ^ E_NOTICE);
			$selected_date=$_GET['from_sales_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d H:i:s', $selected_date );
$fromdate=$mysqldate;
			$selected_date=$_GET['to_sales_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d H:i:s', $selected_date );

$todate=$mysqldate;

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Sale Report</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<style type="text/css" media="print">
.hide{display:none} 
</style>
 <style type="text/css">
body
{
	text-transform:uppercase;	
}
</style> 
<script type="text/javascript">
function printpage() {
document.getElementById('printButton').style.visibility="hidden";
window.print();
document.getElementById('printButton').style.visibility="visible";  
}
</script>

<?php
$ftotal = 0;
$payment = 0;
$balance = 0;

$result = $db->query("SELECT * FROM transactions where type='sales' AND date BETWEEN '$fromdate' AND '$todate'   ORDER BY bill_no DESC ");

$num_rows = mysql_num_rows($result);

for($i=0;$i<$num_rows;$i++)
{
		$ftotal = $ftotal + mysql_result($result,$i,9);
		$payment = $payment + mysql_result($result,$i,10);
		$balance = $balance + mysql_result($result,$i,11);
}

?>
<body>
<input name="print" type="button" value="Print" id="printButton" onClick="printpage()">
<table width="1000"  border="1" bordercolor="#ccc" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td height="30" colspan="11" align="center"><strong>Sales Report </strong></td>
   </tr>
   <tr><td align="right" colspan="11">
   <table width="350" border="0" cellspacing="0" cellpadding="0">
          <tr>
         	 <td width="200"><strong>Total Sales:-</strong></td>
              <td width="150" align="right"><?php echo $ftotal.".00"; ?></td>
           </tr>
           <tr>
              <td><strong>Received Amount:-</strong></td>
              <td align="right"><?php echo $payment.".00";?></td>
           </tr>
           <tr>
              <td width="200"><strong>Total OutStanding:-</strong></td>
              <td align="right"><?php echo $balance.".00"; ?></td>
            </tr>
    </table></td>
        </tr>
       
         <tr height="35px" border="0">
                 <td   colspan="11"><strong style="padding-left:10px;">From :-</strong><?php $selected1_date=$_GET['from_sales_date'];
		  	$selected1_date=strtotime( $selected1_date );
			echo $mysqldate = date( 'd-m-Y', $selected1_date );
				 ?>
                <font  style="padding-right:10px;float:right" ><strong>To :-</strong><?php  $selected1_date=$_GET['to_sales_date'];
		  	$selected1_date=strtotime( $selected1_date );
			echo $mysqldate = date( 'd-m-Y', $selected1_date );?></font></td>
        </tr>
       
        <tr  height="25px">
          
                 <td align="center" width="80"><strong>Bill No</strong></td>
                <td align="center" width="90"><strong>Date</strong></td>
               <td align="center"><strong>Customer</strong></td>
               <td align="center"><strong>GST NO</strong></td>
			   <td align="right" width="80"><strong>Total</strong></td>
                <td align="right" width="80"><strong>CGST</strong></td>
                <td align="right" width="80"><strong>SGST</strong></td>
                <td align="right" Colspan="2" width="80"><strong>Taxable value</strong></td> 
                <td align="right" width="80"><strong>Paid</strong></td>
                <td align="right" width="80"><strong>Balance</strong></td>
                
        </tr>
			  
			  <?php 
			  $result = $db->query("SELECT * FROM transactions where type='sales' AND date BETWEEN '$fromdate' AND '$todate'   ORDER BY bill_no DESC ");
while ($line = $db->fetchNextObject($result)) {
?>
			
		<tr height="25px">
				<td align="center"><?php echo $line->bill_no; ?></td>
                <td align="center"><?php  $mysqldate=$line->date;
 		$phpdate = strtotime( $mysqldate );
 		$phpdate = date("d-m-Y",$phpdate);
		echo $phpdate; ?></td>
                <td align="center"><?php  $cid=$line->bill_no;
			 $result1 =mysql_fetch_assoc(mysql_query("SELECT * FROM stock_sales where billnumber='$cid' "));
				echo $result1['custmer_name'];
			 ?></td>
        <td align="center"><?php ;
        echo $result1['bar'];
       ?></td>
				 <td align="right"><?php echo $line->ftotal; ?></td>
                 <td align="right"><?php 
				 $result2 =mysql_fetch_assoc(mysql_query("SELECT * FROM gst_transaction where billno='$cid' "));
				 echo $result2['cgst_amt']; ?></td>
                  <td align="right"><?php echo    $result2['sgst_amt']; ?></td>
                  <td align="right" colspan="2"><?php  echo $result2['tax_value']; ?></td> 
                <td align="right"><?php echo $line->payment; ?></td>
                <td align="right"><?php echo $line->balance; ?></td>
               
              </tr>
			  	

<?php
}
			  ?>
          </table>
</body>
</html>
<?php
}
else {
echo "Please from and to date to process report";
}
?>