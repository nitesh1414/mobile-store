<?php
//require_once("dbcontroller.php");
//$db_handle = new DBController();
require_once("db.php");
//echo $id=$_POST["keyword"]; exit;
$imei = $_POST["keyword"];
if($imei != "") {
	
	 $id=$_POST["keyword"];
  $query ="SELECT count(*) FROM stock_entries WHERE imei_1 like '$id'  OR imei_2 like '$id'  ";
 
  $result=mysql_result(mysql_query($query),0);
 if(($result) > 0)
 {?>
 <font ><?php echo " IMEI No Already Present";?></font>
<?php  }
 } else { ?> 
 
	<font ><?php echo "Please Enter IMEI No 1";?></font>
 <?php }?>
 