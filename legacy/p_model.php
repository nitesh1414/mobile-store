<?php
require_once("db.php"); 
$sel= mysql_fetch_assoc(mysql_query("select * from product_details where id='".$_GET['product']."'"));
		
$q = "select model from company_model where product='".$sel['name']."' ";
$sql = mysql_query($q);
$data = array();
while($row = mysql_fetch_array($sql, true)){
    $data[] = $row; 
};
echo json_encode($data);

/*

if(!isset($_SESSION['auth']['id']))
{
	header("location:index.php");
	exit;
} 
$sel= mysql_fetch_assoc(mysql_query("select * from product_details where id='".$_GET['product']."'"));
		
$line = $db->queryUniqueObject("SELECT * FROM company_model where product='".$sel['name']."' ");


$model =$line->model ; 
//$cat=$db->queryUniqueObject("SELECT * FROM category_details  WHERE id=$cat_id ");
//$cat_name=$cat->category_name;
if($line!=NULL)
{

$arr = array ("model"=>"$model");
echo json_encode($arr);

}
else
{
$arr1 = array ("no"=>"no");
echo json_encode($arr1);

}*/
?>              
                     
   