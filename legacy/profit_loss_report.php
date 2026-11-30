<?php

if(isset($_GET['from']) && isset($_GET['to']) && $_GET['from']!='' && $_GET['to']!='' )
{
	include_once "db.php"; 
	error_reporting (E_ALL ^ E_NOTICE);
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
<title>Profit Loss Report</title>
<meta http-equiv="content-type" content="text/html; charset=ISO-8859-1" >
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
<table width="1024"  border="1" bordercolor="#ccc" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td height="30" colspan="6" align="center"><strong>Profit Loss Report </strong></td>
   </tr>
   <!--<tr><td align="right" colspan="6"><table width="300" border="0" cellspacing="0" cellpadding="0" style="padding-right:30px">
          <tr>
         	 <td width="200"><strong>Total Sales :-</strong></td>
              <td align="right">&nbsp;<?php echo  $age = $db->queryUniqueValue("SELECT sum(ftotal) FROM transactions where date BETWEEN '$fromdate' AND '$todate' ");?></td>
           </tr>
           <tr>
              <td><strong>Received Amount :-</strong></td>
              <td align="right">&nbsp;<?php echo   $age = $db->queryUniqueValue("SELECT sum(payment) FROM transactions where date BETWEEN '$fromdate' AND '$todate' ");?></td>
           </tr>
           <tr>
              <td width="200"><strong>Total OutStanding :-</strong></td>
              <td align="right">&nbsp;<?php echo  $age = $db->queryUniqueValue("SELECT sum(balance) FROM transactions where date BETWEEN '$fromdate' AND '$todate' ");?></td>
            </tr>
          </table></td>
        </tr>
       
         <tr height="35px" border="0">
                 <td   colspan="6"><strong style="padding-left:10px;">From :-</strong>&nbsp;<?php echo $_GET['from_sales_date']; ?>
                <font  style="padding-right:10px;float:right" ><strong>To :-</strong> &nbsp;<?php echo $_GET['to_sales_date']; ?></font></td>
        </tr>-->
       
        <tr  height="25px">
          
                 <td style="padding-left:20px"align="left" ><strong>Model</strong></td>
                 <td style="padding-left:20px"align="left" ><strong>Bill No</strong></td>
                <td width="15%" align="center" style="text-align:right"><strong>Purchase Price&nbsp;&nbsp;</strong></td>
				 <td width="15%" style="text-align:right"><strong>Sale Price &nbsp;&nbsp;</strong></td>
               <td width="15%" style="text-align:right"><strong>MRP &nbsp;&nbsp;</strong></td>
			   <td width="15%" style="text-align:right"><strong>Profit / Loss Amount &nbsp;&nbsp;</strong></td>
			  
               
        </tr>
			  
			  <?php
			  if($_GET['name']!='0'){
				$result1=mysql_query("SELECT * FROM stock_sales where date BETWEEN '$fromdate' AND '$todate' and product='".$_GET['name']."' ");
			  }
			  else {  $result1=mysql_query("SELECT * FROM stock_sales where date BETWEEN '$fromdate' AND '$todate'   ");}
			  while ($line = $db->fetchNextObject($result1)) {
?>
			
		<tr height="25px">
				<td style="padding-left:15px"align="left"><?php 
				$m = mysql_fetch_array(mysql_query("SELECT * FROM company_model WHERE id='".$line->model_no."'"));
				echo  $line->product." ".$m['model']. " ( ".  $line->colour ." )"; ?></td>
				<td style="padding-left:15px"align="left">
					
					<?php 
				
				echo  $line->billnumber; ?>

				</td>
                <td align="right"><?php echo $p2=$line->cost; /* $cid=$line->bar;
			 $c=mysql_fetch_assoc(mysql_query("SELECT * FROM stock_entries where bar='$cid' "));
				echo $c['total'];*/
			 ?>&nbsp;&nbsp;</td>
			   <td align="right"><?php echo $s2=$line->total; ?>&nbsp;&nbsp;</td>
				 <td align="right"><?php echo $line->price; ?>&nbsp;&nbsp;</td>
				 <td align="right"><?php echo $s2-$p2; ?>&nbsp;&nbsp;</td>
              
               
              </tr>
			  <?php
				}
			  ?>
			   <tr height="25px">
			   	<td></td>
				<td align="right"><b>Total :-</b>&nbsp;&nbsp;</td>
				 
                <td align="right"><b>
                <?php if($_GET['name']!='0')
                { echo  $p1=$db->queryUniqueValue("SELECT sum(cost) FROM stock_sales where date BETWEEN '$fromdate' AND '$todate'  and product='".$_GET['name']."'"); }
                else { echo  $p1=$db->queryUniqueValue("SELECT sum(cost) FROM stock_sales where date BETWEEN '$fromdate' AND '$todate' "); }?>
                &nbsp;&nbsp;</b></td>
				  <td align="right"><b>
				  <?php  if($_GET['name']!='0')
				  { echo $p2= $db->queryUniqueValue("SELECT sum(total) FROM stock_sales where date BETWEEN '$fromdate' AND '$todate'  and product='".$_GET['name']."'"); }
				  else { echo $p2= $db->queryUniqueValue("SELECT sum(total) FROM stock_sales where date BETWEEN '$fromdate' AND '$todate'"); }?>
				  &nbsp;&nbsp;</b></td>
				 <td align="right"><b>
				 <?php  if($_GET['name']!='0')
				 { echo  $db->queryUniqueValue("SELECT sum(price) FROM stock_sales where date BETWEEN '$fromdate' AND '$todate'  and product='".$_GET['name']."'");}
				 else { echo  $db->queryUniqueValue("SELECT sum(price) FROM stock_sales where date BETWEEN '$fromdate' AND '$todate' "); } ?>
				 &nbsp;&nbsp;</b></td>
				 <td align="right" colspan="4"><b>&nbsp;&nbsp;<?php echo  $p2 - $p1; ?>&nbsp;&nbsp;</b></td>
             </tr>
			<!-- <tr height="35px">
				<td align="right"><b> Total Profit / Loss Amount :-</b>&nbsp;&nbsp;</td>
                <td align="left" colspan="4"><b>&nbsp;&nbsp;<?php echo  $p2 - $p1; ?></b></td>
             </tr>-->
          </table>
</body>
</html>
<?php
}
else {
echo "Please from and to date to process report";
}
?>