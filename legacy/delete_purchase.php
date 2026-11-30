<?php

include_once "db.php";
if(!isset($_SESSION['auth']['id']))
{
	header("location:index.php");
	exit;
} 
	 
	error_reporting (E_ALL ^ E_NOTICE);
	if(isset($_GET['id']) && isset($_GET['table']))
	{
	$id=$_GET['id'];
	$tablename=$_GET['table'];
	$return=$_GET['return'];
	
	
	$id=$_GET['id'];
	$s1 =mysql_query("select * FROM stock_entries WHERE id ='$id'");
			while($s3=mysql_fetch_assoc($s1))
			{
				$s2=$s3['total'];
				 $p_id=$s3['product_id'];
				 $cat=$s3['cat_id']; 
				$sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$p_id AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				  $quant=$quant - 1; 
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$p_id AND cat_id='$cat'");
				
			}
	
	$db->execute("DELETE FROM $tablename WHERE id=$id");
	
	header("location:$return");
	}
	
?>