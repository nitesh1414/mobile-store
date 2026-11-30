<?php
require_once("dbcontroller.php");
$db_handle = new DBController();
if(!empty($_POST["keyword"])) {
$query ="SELECT distinct(custmer_name) FROM stock_sales WHERE custmer_name like '" . $_POST["keyword"] . "%' ORDER BY custmer_name LIMIT 0,6";
$result = $db_handle->runQuery($query);
if(!empty($result)) {
?>
<ul id="country-list">
<?php
foreach($result as $country) {
?>
<li onClick="selectCountry('<?php echo $country["custmer_name"]; ?>');"><?php echo $country["custmer_name"]; ?></li>
<?php } ?>
</ul>
<?php } } ?>