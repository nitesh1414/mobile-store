<?php

if(isset($_GET['name']) && $_GET['name']!='' )
{
	include_once "db.php"; 
	error_reporting (E_ALL ^ E_NOTICE);
			$selected_date=$_GET['name'];
			$selected1_date=$_GET['from'];
		  	$selected1_date=strtotime( $selected1_date );
			 $mysqldate = date( 'Y-m-d', $selected1_date );
 $fromdate=$mysqldate;
			$selected2_date=$_GET['to'];
		  	$selected2_date=strtotime( $selected2_date );
			$mysqldate = date( 'Y-m-d', $selected2_date );

 $todate=$mysqldate;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Supplier Purchase Report</title>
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

<?php 
 $id=$_GET['name'];
 $ses_tran=mysql_result(mysql_query("SELECT count(*) FROM transactions where type='entry' AND supplier='$id'"),0);
if($ses_tran > 0)
{
if(isset($_GET['from']) && isset($_GET['to']) && $_GET['from']!='' && $_GET['to']!='' ) { ?>

<table width="750"  border="1" bordercolor="#ccc" cellspacing="0" cellpadding="" align="center">
		  <tr>
          <td height="30" colspan="9" align="center"><strong>Supplier Report </strong></td>
        </tr>
		  <tr>
          <td align="right" colspan="9"><table width="300" border="0" align="right"  cellspacing="0" cellpadding="0" style="padding-right:30px">
          <tr>
                  <td colspan="2"><strong>Supplier Name :-</strong>&nbsp;<?php 
				  		$select=mysql_fetch_assoc(mysql_query("select * from supplier_details where id='$id'"));
						$sid=$_GET['name'];
						echo $sid1=$select['supplier_name'];
				  ?></td>
                </tr>
            <tr>
              <td width="200"><strong>Total Purchase :-</strong></td>
              <td align="right">&nbsp;<?php echo    $age = $db->queryUniqueValue("SELECT sum(ftotal) FROM transactions where type='entry' AND date BETWEEN '$fromdate' AND '$todate' AND supplier='$sid'");?></td>
            </tr>
            <tr>
              <td><strong>Paid Amount :-</strong></td>
              <td align="right">&nbsp;<?php echo   $age = $db->queryUniqueValue("SELECT sum(payment) FROM transactions where type='entry' AND date BETWEEN '$fromdate' AND '$todate' AND supplier='$sid' ");?></td>
            </tr>
            <tr>
              <td width="200"><strong>Pending Payment :-</strong></td>
              <td align="right">&nbsp;<?php echo   $age = $db->queryUniqueValue("SELECT sum(balance) FROM transactions where  type='entry' AND date BETWEEN '$fromdate' AND '$todate' AND supplier='$sid' ");?></td>
            </tr>
          </table></td>
        </tr>
		  <tr height="35px" border="0">
                <td   colspan="9"><strong style="padding-left:10px;">From :-</strong>&nbsp;<?php
			$selected1_date=$_GET['from'];
		  	$selected1_date=strtotime( $selected1_date );
			echo $mysqldate = date( 'd-m-Y', $selected1_date ); ?>
                <font  style="padding-right:10px;float:right" ><strong>To :-</strong> &nbsp;<?php $selected_date=$_GET['name'];
			$selected1_date=$_GET['to'];
		  	$selected1_date=strtotime( $selected1_date );
			echo $mysqldate = date( 'd-m-Y', $selected1_date ); ?></font></td>
          </tr>
              <tr height="25px">
				<td align="center" width="80px"><strong>Date</strong></td>
               <td align="center" width="50px"><strong>Bill No</strong></td>
               <td align="center"><strong>Stock</strong></td> 
			     <td align="center"><strong><table><tr><td > Model</td> 
									 
									<td width="10%" align="right" style="text-align:right;padding-right:5px"> Price </td></tr></table></strong></td>  
			    <td align="right" width="60px"><strong>Total&nbsp;</strong></td>
				<td align="right" width="60px"><strong>Discount&nbsp;</strong></td>
                <td align="right" width="80px"><strong>Balance&nbsp;</strong></td>
                <td align="right" width="80px"><strong>status&nbsp;</strong></td>
              </tr>
			  
			  <?php 
			  $result = $db->query("SELECT * FROM transactions where  date BETWEEN '$fromdate' AND '$todate' AND supplier='$sid' ");
while ($line = $db->fetchNextObject($result)) {?>
			
				<tr height="25px">
				<td align="center"> <?php  $mysqldate=$line->date;
 		$phpdate = strtotime( $mysqldate );
 		echo $phpdate = date("d-m-Y",$phpdate);
		 ?></td>
               <td align="center"><?php echo $b=$line->bill_no; ?></td>
                <td align="center"><?php  
				$s1=mysql_fetch_assoc(mysql_query("select * from stock_entries where billnumber='$b'"));
				$pid=$s1['product_id'];
				$select1=mysql_fetch_assoc(mysql_query("select * from product_details where id='$pid'"));
						echo $select1['name'];				?></td>
				<td align="center"><table><?php   $cat=mysql_query("Select * from stock_entries where product_id='$pid'   and billnumber='$b' ") ; 
									while($row1=mysql_fetch_assoc($cat)) { ?> 
									
									<tr><td ><?php $sel1=mysql_fetch_assoc(mysql_query("select * from company_model where id='".$row1['model_no']."'")); 
									 echo $sel1['model'];; 
									?></td> 
									<td width="10%" align="right" style="text-align:right"> <?php echo $row1['total']; ?>&nbsp;</td>
									</tr>
									<?php } ?>
									</table>
				</td>					
                 <td align="right"><?php echo $line->ftotal; ?>&nbsp;</td>
				<td align="right"><?php echo  $line->discount; ?>&nbsp;</td>
				<td align="right"><?php echo  $line->balance; ?>&nbsp;</td> 
                 <td align="right"><?php  if($line->balance>0){ echo 'Pending'; } else { echo 'Paid'; } ?>&nbsp;</td>
			  </tr>

<?php
}
			  ?>
          </table>

<?php } else { ?>
<table width="750"  border="1" bordercolor="#ccc" cellspacing="0" cellpadding="" align="center" style="display:none">
		  <tr>
          <td height="30" colspan="8" align="center"><strong>Supplier Report </strong></td>
        </tr>
		  <tr>
          <td align="right" colspan="8"><table width="300" border="0" align="right"  cellspacing="0" cellpadding="0" style="padding-right:30px">
          <tr>
                  <td width="150"><strong>Supplier Name :-</strong></td>
                  <td width="150">&nbsp;<?php  $id=$_GET['name'];
				  		$select=mysql_fetch_assoc(mysql_query("select * from supplier_details where id='$id'"));
						$sid=$select['id'];
						echo $sid1=$select['supplier_name']."<br>".$select['branch'];
				  ?></td>
                </tr>
            <tr>
              <td width="150"><strong>Total Purchase :-</strong></td>
              <td width="150" align="right">&nbsp;<?php echo  $age1 = $db->queryUniqueValue("SELECT sum(subtotal) FROM transactions where type='entry'  AND supplier='$sid' ");?></td>
            </tr>
            <tr>
              <td><strong>Paid Amount :-</strong></td>
              <td align="right">&nbsp;<?php echo  $age2 = $db->queryUniqueValue("SELECT sum(payment) FROM transactions where type='entry' AND  supplier='$sid'");?></td>
            </tr>
            <tr>
              <td width="155"><strong>Pending Payment :-</strong></td>
              <td width="150" align="right">&nbsp;<?php echo  $age3=($age1-$age2).".00";?></td>
            </tr>
          </table></td>
        </tr>
		  
              <tr height="25px">
				 <td align="center" width="80px"><strong>Date</strong></td>
               <td align="center" width="50px"><strong>Bill No</strong></td>
               <td align="center"><strong>Stock</strong></td>
               <td align="right" width="40px"><strong>Qyt&nbsp;</strong></td>
               <td align="right" width="70px"><strong> Price&nbsp;</strong></td>
			    <td align="right" width="60px"><strong> Vat&nbsp;</strong></td>
                <td align="right" width="80px"><strong>Total&nbsp;</strong></td>
              </tr>
			  
			  <?php 
			  $result = $db->query("SELECT * FROM stock_entries where supplier_id='$sid' ");
while ($line = $db->fetchNextObject($result)) {
?>
			
				<tr height="25px">
				<td align="center"> <?php  $mysqldate=$line->date;
 		$phpdate = strtotime( $mysqldate );
 		echo $phpdate = date("d/m/Y",$phpdate);
		 ?></td>
               <td align="center"><?php echo $line->billnumber; ?></td>
                <td align="center"><?php echo $line->stock_name;  ?></td>
                <td align="right"><?php echo $line->quantity;  ?>&nbsp;</td>
                <td align="right"><?php echo $line->company_price;  ?>&nbsp;</td>
				<td align="right"><?php echo $p2=$line->vat_amt;  ?>&nbsp;</td>
                 <td align="right"><?php  $p1=$line->total; echo ($p1+$p2).".00" ;?>&nbsp;</td>
			  </tr>

<?php
}
			  ?>
          </table>



<?php } ?>
</body>
</html>
<?php
}
else
{ echo "No Recort Present In This  Supplier Name to process Report";}
}
else{
echo "Please Select  Supplier Name to process Report";
}
?>