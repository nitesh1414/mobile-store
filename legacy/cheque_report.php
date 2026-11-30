<?php

if(isset($_GET['from_purchase_date']) && isset($_GET['to_purchase_date']) && $_GET['from_purchase_date']!='' && $_GET['to_purchase_date']!='' )
{
	include_once "db.php"; 
	error_reporting (E_ALL ^ E_NOTICE);
			$selected_date=$_GET['from_purchase_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d H:i:s', $selected_date );
$fromdate=$mysqldate;
			$selected_date=$_GET['to_purchase_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d H:i:s', $selected_date );

$todate=$mysqldate;

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Cheque Report</title>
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
<table width="1000"  border="1" bordercolor="#ccc" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td height="30" colspan="6" align="center"><strong>Supplier Cheque Report </strong></td>
   </tr>
   <tr><td align="right" colspan="6"><table width="300" border="0" cellspacing="0" cellpadding="0" style="padding-right:30px">
         <!-- <tr>
			  <td width="200"><strong>Total Purchase :-</strong></td>
              <td align="right">&nbsp;<?php echo  $age = $db->queryUniqueValue("SELECT sum(ftotal) FROM transactions where type='entry' AND date BETWEEN '$fromdate' AND '$todate' ");?></td>
            </tr>
            <tr>
              <td><strong>Paid Amount :-</strong></td>
              <td align="right">&nbsp;<?php echo  $age = $db->queryUniqueValue("SELECT sum(payment) FROM transactions where  type='entry' AND date BETWEEN '$fromdate' AND '$todate' ");?></td>
            </tr>
            <tr>
              <td width="200"><strong>Pending Payment :-</strong></td>
              <td align="right">&nbsp;<?php echo  $age = $db->queryUniqueValue("SELECT sum(balance) FROM transactions where  type='entry' AND date BETWEEN '$fromdate' AND '$todate' ");?></td>
           </tr>-->
          </table></td>
        </tr>
        <tr height="35px" border="0">
                 <td   colspan="6"><strong style="padding-left:10px;">From :-</strong>&nbsp;<?php $selected1_date=$_GET['from_purchase_date'];
		  	$selected1_date=strtotime( $selected1_date );
			echo $mysqldate = date( 'd-m-Y', $selected1_date ); ?>
                <font  style="padding-right:10px;float:right" ><strong>To :-</strong> &nbsp;<?php $selected1_date=$_GET['to_purchase_date'];
		  	$selected1_date=strtotime( $selected1_date );
			echo $mysqldate = date( 'd-m-Y', $selected1_date );?></font></td>
        </tr>
        
        <tr height="25px">
					<td align="center"><strong>Bill No</strong></td>
                 <td align="center" width="200"><strong>Cheque No</strong></td>
				<td align="center" width="90px"><strong>Date</strong></td>
               <td align="center"><strong>Supplier</strong></td>
                <td align="right" width="80"><strong>Amount</strong>&nbsp;</td>
				 <td align="center" width="200"><strong>Paid Date</strong></td>
				
         </tr>
			 
			  <?php 
			  $result = $db->query("SELECT * FROM chequebook where date BETWEEN '$fromdate' AND '$todate' ORDER BY cq_no DESC ");
while ($line = $db->fetchNextObject($result)) {
?>
			
				<tr height="25px">
				 <td align="center"><?php echo $line->bill_no; ?></td>
				 <td align="center"><?php echo $line->cq_no; ?></td>
                <td align="center"><?php  $mysqldate=$line->date;
 		$phpdate = strtotime( $mysqldate );
 		$phpdate = date("d-m-Y",$phpdate);
		echo $phpdate; ?></td>
               
                <td align="center"><?php  $cid= $line->supplier; 
					$result1 =mysql_fetch_assoc(mysql_query("SELECT * FROM supplier_details where id='$cid' "));
				 echo $result1['supplier_name'];
				
				?></td>
				<td align="right"><?php echo $line->amount; ?>&nbsp;</td>
                 <td align="center"><?php  $d=$line->return_date;if($d==0000-00-00){echo "";} else { $mysqldate=$line->return_date;
 		$phpdate = strtotime( $mysqldate );
 		$phpdate = date("d-m-Y",$phpdate);
		echo $phpdate;} ?></td>
              </tr>
			  	

<?php
}
			  ?>
          </table>
</body>
</html>
<?php
}
else{
echo "Please from and to date to process report";
}
?>