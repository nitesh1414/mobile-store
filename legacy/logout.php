<?php 
 require_once("db.php");
  
 if(isset($_SESSION['auth']['id']))
 {
  unset($_SESSION['auth']);
  header('location:index.php');
  exit;
 }
 else
 {
	  unset($_SESSION['auth']);
   header('location:index.php');
   exit; 
 }



?>