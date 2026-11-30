<?php require_once("db.php");
  $q = $_REQUEST["q"];

 $sel =mysql_fetch_assoc(mysql_query("select * from product_details where id= $q  ")); 
   $select1= mysql_query("select * from company_model where product='".$sel['name']."' ORDER BY model ASC"); 
// lookup all hints from array if $q is different from "" 
/*if ($q !== "") {
    $q = strtolower($q);
    $len=strlen($q);
    foreach($a as $name) {
        if (stristr($q, substr($name, 0, $len))) {
            if ($hint === "") {
                $hint = $name;
            } else {
                $hint .= ", $name";
            }
        }
    }
}*/

// Output "no suggestion" if no hint was found or output correct values 

  while($row1=mysql_fetch_array($select1)) 
						{  
						$a=$row1['model'];
						$b=$row1['id'];
				 	$output  .= "<option value='$b'>$a</option>";
					
                         }  
					 
     echo $output;                
?>
						