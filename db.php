<?php

include("db.class.php");

// Open the base (construct the object): db_temp_mob
$base="livepros_mobile_new";
$server="localhost";
$user="root";
$pass="";
$conn = mysqli_connect($server, $user, $pass, $base);
$db = new DB($base, $server, $user, $pass, $conn);

session_start();
/*


$base="arstock";
$server="arstock.db.5298872.hostedresource.com";
$user="arstock";
$pass="Reset123";
$db = new DB($base, $server, $user, $pass);
*/
?>