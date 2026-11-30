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
	$s1 =mysql_query("select * FROM acc_entries WHERE id ='$id'");
			while($s3=mysql_fetch_assoc($s1))
			{
				$q=$s3['quantity'];
				$p_id=$s3['acc'];
				 $cat=$s3['company']; 
			$sesquant=mysql_fetch_assoc(mysql_query("select * from  acc_avail where acc_id=$p_id AND cmp_id=$cat"));
				 $quant=$sesquant['quantity'];
				  $quant=$quant - $q; 
			 $up=mysql_query("update acc_avail set quantity=$quant where acc_id=$p_id AND cmp_id=$cat");
				
			}
	$db->execute("DELETE FROM $tablename WHERE id=$id");
	
	header("location:$return");
	}
	
?>