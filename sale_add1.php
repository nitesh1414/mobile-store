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
$line = $db->queryUniqueObject("SELECT * FROM stock_sales  WHERE custmer_name='".$_POST['stock_name1']."'");
$address=$line->address;
$contact=$line->contact;
echo  $dob=$line->dob;


if($line!=NULL)
{

$arr = array ("address"=>"$address","contact"=>"$contact","dob"=>"$dob");
echo json_encode($arr);

}
else
{
$arr1 = array ("no"=>"no");
echo json_encode($arr1);

}
?>