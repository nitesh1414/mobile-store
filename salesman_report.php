<?php
include_once "db.php"; 
//error_reporting (E_ALL ^ E_NOTICE);
if(isset($_GET['name']) && $_GET['name']!='' )
{
			$s=$_GET['name'];
			$selected_date=$_GET['from'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
$fromdate=$mysqldate;
			$selected_date=$_GET['to'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );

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
<body>
<input name="print" type="button" value="Print" id="printButton" onClick="printpage()">
<table width="750"  border="1" bordercolor="#ccc" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td height="30" colspan="6" align="center"><strong>Sales Report </strong></td>
   </tr>
   <tr><td align="right" colspan="6"><table width="300" border="0" cellspacing="0" cellpadding="0" style="padding-right:30px">
          <tr>
         	 <td width="200"><strong>Total Sales :-</strong></td>
              <td align="right">&nbsp;<?php echo  $age = $db->queryUniqueValue("SELECT sum(ftotal) FROM transactions where salesman=$s AND date BETWEEN '$fromdate' AND '$todate' ");?></td>
           </tr>
           <tr>
              <td><strong>Received Amount :-</strong></td>
              <td align="right">&nbsp;<?php echo   $age = $db->queryUniqueValue("SELECT sum(payment) FROM transactions where salesman=$s AND date BETWEEN '$fromdate' AND '$todate' ");?></td>
           </tr>
           <tr>
              <td width="200"><strong>Total OutStanding :-</strong></td>
              <td align="right">&nbsp;<?php echo  $age = $db->queryUniqueValue("SELECT sum(balance) FROM transactions where salesman=$s AND date BETWEEN '$fromdate' AND '$todate' ");?></td>
            </tr>
          </table></td>
        </tr>
       
         <tr height="35px" border="0">
                 <td   colspan="6"><strong style="padding-left:10px;">From :-</strong>&nbsp;<?php $selected1_date=$_GET['from'];
		  	$selected1_date=strtotime( $selected1_date );
			echo $mysqldate = date( 'd-m-Y', $selected1_date );?>
                <font  style="padding-right:10px;float:right" ><strong>To :-</strong> &nbsp;<?php $selected1_date=$_GET['to'];
		  	$selected1_date=strtotime( $selected1_date );
			echo $mysqldate = date( 'd-m-Y', $selected1_date ); ?></font></td>
        </tr>
       
        <tr  height="25px">
          
                 <td align="center" width="55"><strong>Bill No</strong></td>
                <td align="center" width="80"><strong>Date</strong></td>
               <td align="center"><strong>Customer</strong></td>
			   <td align="right" width="80"><strong>Total</strong>&nbsp;</td>
                <td align="right" width="80"><strong>Paid</strong>&nbsp;</td>
                <td align="right" width="80"><strong>Balance</strong>&nbsp;</td>
                
        </tr>
			  
			  <?php 
			  $result = $db->query("SELECT * FROM transactions where type='sales' AND salesman=$s AND date BETWEEN '$fromdate' AND '$todate' ");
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