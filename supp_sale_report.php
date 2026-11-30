<?php

if(isset($_GET['supp_id']))
{
	include_once "db.php"; 
	error_reporting (E_ALL ^ E_NOTICE);
			
  $supp_id = $_GET['supp_id'];

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Supplier Sale Report</title>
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

$result = $db->query("SELECT * FROM `stock_sales`,  `transactions`, `stock_entries` WHERE `stock_entries`.supplier_id = $supp_id AND `stock_entries`.imei_1 = `stock_sales`.imei1 AND `transactions`.bill_no = `stock_sales`.billnumber");

$num_rows = mysql_num_rows($result);

for($i=0;$i<$num_rows;$i++)
{
		$ftotal = $ftotal + mysql_result($result,$i,29);
		$payment = $payment + mysql_result($result,$i,30);
		$balance = $balance + mysql_result($result,$i,31);
}

$supp_name = $db->queryUniqueValue("SELECT supplier_name FROM supplier_details WHERE id = $supp_id");
$sr_no = 1;
?>
<body>
<input name="print" type="button" value="Print" id="printButton" onClick="printpage()">
<table width="1000"  border="1" bordercolor="#ccc" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td height="30" colspan="11" align="center"><strong>Supplier Sales Report </strong></td>
   </tr>
   <tr><td align="right" colspan="11">
   <table width="600" border="0" cellspacing="0" cellpadding="0">
          <tr>
           <td width="200"><strong>Supplier Name:-</strong></td>
              <td width="400" align="right"><?php echo $supp_name; ?></td>
           </tr>
          <tr>
         	 <td width="200"><strong>Total Sales:-</strong></td>
              <td width="400" align="right"><?php echo $ftotal.".00"; ?></td>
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
			  $result = $db->query("SELECT * FROM `stock_sales`,  `transactions`, `stock_entries` WHERE `stock_entries`.supplier_id = $supp_id AND `stock_entries`.imei_1 = `stock_sales`.imei1 AND `transactions`.bill_no = `stock_sales`.billnumber");
while ($line = $db->fetchNextRow($result)) {
//echo"<pre>";
  //print_r($line);
  //echo"</pre>";
?>
			
		<tr height="25px">
      
				<td align="center"><?php echo $bill = $line[1]; ?></td>
                <td align="center"><?php  $mysqldate=$line[18];
 		$phpdate = strtotime( $mysqldate );
 		$phpdate = date("d-m-Y",$phpdate);
		echo $phpdate; ?></td>
                <td align="center"><?php  echo $line[14]; 
			 ?></td>
        <td align="center"><?php ;
         echo $line[2];
       ?></td>
				 <td align="right"><?php echo $line[10]; ?></td>
                 <td align="right"><?php 
				 $result2 =mysql_fetch_assoc(mysql_query("SELECT * FROM gst_transaction where billno='$bill' "));
				 echo $result2['cgst_amt']; ?></td>
                  <td align="right"><?php echo    $result2['sgst_amt']; ?></td>
                  <td align="right" colspan="2"><?php  echo $result2['tax_value']; ?></td> 
                <td align="right"><?php echo $line[11]; ?></td>
                <td align="right"><?php echo $line[12]; ?></td>
               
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