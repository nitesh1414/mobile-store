<?php
include "db.php";

$line = $db->queryUniqueObject("SELECT * FROM salesman_details  WHERE id='".$_POST['stock_name1']."'");
$contact1=$line->contact1;
$address=$line->address;

if($line!=NULL)
{

$arr12 = array ("address"=>"$address","contact1"=>"$contact1");
echo json_encode($arr12);

}
else
{
$arr2 = array ("no"=>"no");
echo json_encode($arr2);

}
?>