<?php

if(isset($_GET['from_sales_date']) && isset($_GET['to_sales_date']) && $_GET['from_sales_date']!='' && $_GET['to_sales_date']!='' && $_GET['fin_id']!='' )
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

$fin_id = $_GET['fin_id'];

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

$result = $db->query("SELECT * FROM transactions where finance='$fin_id'  AND type='sales' AND date BETWEEN '$fromdate' AND '$todate' GROUP BY customer  ORDER BY bill_no DESC ");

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
<caption><strong>Finance Report </strong></caption>
 
                                       
       
         <tr height="35px" border="0">
                 <td   colspan="7"><strong style="padding-left:10px;">From :-</strong>&nbsp;<?php $selected1_date=$_GET['from_sales_date'];
		  	$selected1_date=strtotime( $selected1_date );
			echo $mysqldate = date( 'd-m-Y', $selected1_date );
				 ?>
                <font  style="padding-right:10px;float:right" ><strong>To :-</strong> &nbsp;<?php  $selected1_date=$_GET['to_sales_date'];
		  	$selected1_date=strtotime( $selected1_date );
			echo $mysqldate = date( 'd-m-Y', $selected1_date );?></font></td>
        </tr>
        
         <tr>
                                            <th width="7%">Bill No</th>
                                            <th width="10%">Date</th>
                                            <th>Customer</th>
											<th >Finance</th>
											<th width="9%" style="text-align:right">Total</th>
											<th width="9%" style="text-align:right">Payment</th>
											<th width="9%" style="text-align:right">Balance</th>
											
                                        </tr>
                                 
       
        
			  
			  <?php 
			  $result = $db->query("SELECT * FROM transactions where finance='$fin_id'  AND type='sales' AND date BETWEEN '$fromdate' AND '$todate' GROUP BY customer  ORDER BY bill_no DESC");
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
				 <td align="center"><?php $cid=$line->finance;
			 $result1 =mysql_fetch_assoc(mysql_query("SELECT * FROM finance where id='$cid' "));
				echo $result1['name']; ?>&nbsp;</td>
                <td align="right"><?php echo $line->ftotal; ?>&nbsp;</td>
                <td align="right"><?php echo $line->payment; ?>&nbsp;</td>
                <td align="right"><?php echo $line->balance; ?>&nbsp;</td>
               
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