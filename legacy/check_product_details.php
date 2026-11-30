<?php
require_once("db.php");
if(!isset($_SESSION['auth']['id']))
{
	header("location:index.php");
	exit;
} 

$line = $db->queryUniqueObject("SELECT * FROM stock_entries  WHERE status = 0 AND (imei_1='".$_POST['stock_name']."' or imei_2='".$_POST['stock_name']."')");
$model_no1=$line->model_no;
$line1 = $db->queryUniqueObject("SELECT * FROM company_model  WHERE id='".$model_no1."' ");

$model_no=$line1->model;

$imei_1=$line->imei_1;
$imei_2=$line->imei_2;
$color1=$line->colour;
$battery_no=$line->battery_no;
$charger_no=$line->charger_no;
$total=$line->mrp;
$cost=$line->total;
$product_id=$line->product_id;
$product=$db->queryUniqueObject("SELECT * FROM product_details  WHERE id=$product_id ");
$product_name=$product->name;
$cat_name=$line->cat_id;
//$cat=$db->queryUniqueObject("SELECT * FROM category_details  WHERE id=$cat_id ");
//$cat_name=$cat->category_name;
if($line!=NULL)
{

$arr = array ("model_no"=>"$model_no","imei_1"=>"$imei_1","imei_2"=>"$imei_2","color1"=>"$color1","battery_no"=>"$battery_no","charger_no"=>"$charger_no","total"=>"$total","cost"=>"$cost","product_name"=>"$product_name","cat_name"=>"$cat_name");
echo json_encode($arr);

}
else
{
$arr1 = array ("no"=>"no");
echo json_encode($arr1);

}
?>