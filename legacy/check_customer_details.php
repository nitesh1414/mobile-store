<?php
include "db.php";

/*echo $_POST['stock_name1'];
print_r($_POST['stock_name1']);
$data=$_POST['stock_name1'];
$row=explode(',',$data);
foreach($row as $row1)
{
	echo $row1.'<br>' ;
} */
$line = $db->queryUniqueObject("SELECT * FROM supplier_details  WHERE id='".$_POST['stock_name1']."'");
$address=$line->supplier_address;
$contact1=$line->supplier_contact1;
$vat_tin=$line->vat;


if($line!=NULL)
{

$arr = array ("address"=>"$address","contact1"=>"$contact1","vat_tin"=>"$vat_tin");
echo json_encode($arr);

}
else
{
$arr1 = array ("no"=>"no");
echo json_encode($arr1);

}
?>