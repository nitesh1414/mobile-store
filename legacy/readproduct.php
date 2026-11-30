<?php
 
include "db.php";
$q = strtolower($_GET["q"]);
if (!$q) return;
$db->query("SELECT * FROM product_details ");
  while ($line = $db->fetchNextObject()) {
  
  	if (strpos(strtolower($line->name), $q) !== false) {
			echo "$line->name\n";
	
 }
 }

 

/*
require_once("dbcontroller.php");
$db_handle = new DBController();
if(!empty($_POST["keyword"])) {
$query ="SELECT distinct(name) FROM product_details WHERE  name like '" . $_POST["keyword"] . "%' ORDER BY  name LIMIT 0,6";
$result = $db_handle->runQuery($query);
if(!empty($result)) {
?>
<!---<ul id="country-list">
<?php
foreach($result as $country) {
?>
<li onClick="selectCountry('<?php echo $country["name"]; ?>');"><?php echo $country["name"]; ?></li>
<?php } ?>
</ul>--->
<?php } } */


?>