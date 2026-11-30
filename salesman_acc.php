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
$line = $db->queryUniqueObject("SELECT * FROM salesman_details  WHERE name='".$_POST['stock_name2']."'");
$address=$line->address;
$contact1=$line->contact1;




if($line!=NULL)
{

$arr = array ("address"=>"$address","contact1"=>"$contact1");
echo json_encode($arr);

}
else
{
$arr1 = array ("no"=>"no");
echo json_encode($arr1);

}
?>