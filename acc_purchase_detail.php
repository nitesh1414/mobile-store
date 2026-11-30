<?php 
require_once("db.php");
 

?>

		<script src="js/jquery.min.js" type="text/javascript"></script>
		<script type="text/javascript" src="js/jquery.date_input.js"></script>
<link rel="stylesheet" href="js/date_input.css" type="text/css">
<link rel="stylesheet" href="js/chosen.css">
<script type="text/javascript">$(function() {
  $("#datefield").date_input();
   $("#due").date_input();
    $("#order_date").date_input();
	 $("#challan_date").date_input();
});</script> 
	<link rel="stylesheet" href="jqueryui.css">
<script src="jquery.js"></script>
<script src="jqueryui.js"></script>
	<script>
	$("document").ready(function(){
	  $(function() {
					$( "#datepicker11" ).datepicker({
					  changeMonth: true,
					  changeYear: true,
					  numberOfMonths: 1,
					  showButtonPanel: true
					});
				});
				 
	  $(function() {
					$( "#datepicker12" ).datepicker({
					  changeMonth: true,
					  changeYear: true,
					  numberOfMonths: 1,
					  showButtonPanel: true
					});
				 });
});</script>

		
<?php require_once("sidebar.php");  ?>	
		<?php
				$id=$_GET['tid'];
				
				$row = mysql_fetch_array(mysql_query("SELECT * FROM acc_entries WHERE billnumber='$id'"));			
				
				?>
				<div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"> Accessories Purchase Details </h1>
                </div>
            </div>
			
			<?php if(isset($error)) { ?>
                    <p class="alert alert-danger text-center">
                    <?php echo $error; ?>
                </p>
                    <?php } ?>
					
					<?php if(isset($msg))  { ?>
                    <p class="text-center alert alert-success" >
                    <?php echo $msg;  ?>
                </p>
                    <?php } ?>
					
                <form name="salesform" method="post" >
                  
                 <table width="70%"  border="0"  align="center" cellspacing="2" cellpadding="5"   id=" ">
                    
                    <tr  >
                      
                      <td><strong>Bill No : <?php echo $row['billnumber']; ?></strong> </td>
					 <?php $r1 = mysql_fetch_array(mysql_query("SELECT * FROM supplier_details WHERE id='".$row['supplier']."'"));	?>
							  
							  <td><strong>Date : <?php $selected_date=$row['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></strong></td>   
								
								<td><strong>Supplier: <?php echo $r1['supplier_name'];?> </strong></td> 
					</tr></table>
					 </br></br><?php $select= mysql_query("select * from acc_entries where billnumber='".$row['billnumber']."'") ; ?>
				<table width="90%" class="table table-striped table-bordered table-hover" id="dataTables-example" border="0" align="center" cellspacing="2" cellpadding="5"  id=" ">
                    
                    <tr  >
                      
                      <td><strong>Accessories  </strong>
                             </td>
							  <td><strong>Company  </strong></td> 
							  <td><strong>Qty   </strong></td>
				 <td><strong>Buy Rate </strong></td>
				 <td  ><b>MRP Rate <b></td>
						  
						<td><b>Total <b></td>
					 </tr>
					 <?php while($r=mysql_fetch_array($select)){?>
					 <tr>	<td>  
					 <?php $r2 = mysql_fetch_array(mysql_query("SELECT * FROM category_details WHERE id='".$r['acc']."'"));	 
					 
					 echo $r2['category_name']; ?> </td>
					  <td>   <?php $c = mysql_fetch_array(mysql_query("SELECT * FROM company_details WHERE id='".$r['company']."'")); ?>

					  <?php echo $c['name'];?>   </td> 
					   <td>    <?php echo $r['quantity'];?>  </td> 
					    <td>    <?php echo $r['b_rate'];?>  </td> 
                    
						  <td>    <?php echo $r['mrp'];?>   </td>   
						  	 <td>    <?php echo $r['total'];?>  </td> 
					</tr>
					 <?php }?></table></br>
					 <table width="70%" border="0" align="center" cellspacing="2" cellpadding="5"  id=" ">
                    <tr style="text-align:center">
					
					 <td><strong>Sub Total </strong></td>
                       <td><b>Vat </b></td>
                       <td><b>Vat amount </b></td>
					   <td   ><b>Discount <b></td>
                       </tr>
					   <tr style="text-align:center">
					
					 <td><strong><?php echo $row['subtotal'] ?> </strong></td>
                       <td><b><?php echo $row['vat'] ?></b></td>
                       <td><b><?php echo $row['vat_amt'] ?> </b></td>
					   <td   ><b><?php echo $row['discount'];?> <b></td>
                       </tr>
					   <tr height="20px"></tr>
					<tr style="text-align:center">
						<td><b>Final Total <b></td>
					  <td><b>Payment <b></td> 
					  <td> <b>Balance </b> </td>
                    </tr>
					<tr style="text-align:center">
						<td><b><?php echo $row['ftotal']; ?><b></td>
					  <td><b><?php echo $row['payment'];?><b></td> 
					  <td> <b><?php echo $b=$row['balance'] ?></b> </td>
                    </tr>
<tr height="20px"></tr>					
					<tr style="text-align:center">
						
						  <td><b>Payment Mode<b></td>
						  <?php if($row['mode']=='cheque') { ?> <td><strong>Cheque Date </strong>  </td> <?php } ?>
						 </tr>
						<tr style="text-align:center">
						
						  <td><b><?php echo $row['mode']; ?><b></td>
						  <?php if($row['mode']=='cheque')  { ?> <td><strong><?php $selected_date= $row['due'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
						 echo $dob=$mysqldate; ?></strong>  </td> <?php } ?>
						 </tr>
						 <tr height="20px"></tr>
						<?php $cat=mysql_query("select * from  acc_transactions where bill_no='$id' AND type='entry' "); 
						while($trans=mysql_fetch_array($cat)) {  ?>
						 <tr style="text-align:center">
						<?php if($trans['cq_no']!=''){ ?>  <td colspan="3" align="center"><strong>Cheque No. :- <?php  echo $trans['payment']." Paid By Cq no - " .$trans['cq_no']; ?></strong>  </td>
						 <?php } 
						 
						else if($trans['mode']=='credit'){ ?>  <td colspan="3"><strong><?php  echo $trans['payment']."  Paid By Credit Card "; ?></strong>  </td><?php }
						
						else if($trans['mode']=='cash'){ ?>  <td colspan="3"><strong><?php  echo $trans['payment']."  Paid By Cash "; ?></strong>  </td>
						 <?php } } ?>
						    
						 </tr>
					 </table>
				</form></td>
              </tr>
            </table>
			
		</td>
        
    </table></td>
  </tr>
</table>
</div>  
     </div></div>
        
    <?php require_once('footer.php'); ?>
	<!--<script src="assets/plugins/jquery-2.0.3.min.js"></script>-->
     <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
	 <script src="assets/plugins/datepicker/js/bootstrap-datepicker.js"></script>

    <!--<script src="assets/plugins/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    
    <script src="assets/plugins/dataTables/jquery.dataTables.js"></script>
    <script src="assets/plugins/dataTables/dataTables.bootstrap.js"></script>
     <script>
         $(document).ready(function () {
             $('#dataTables-example').dataTable();
         });
    </script>
    
   
    <script src="assets/plugins/flot/jquery.flot.js"></script>
    <script src="assets/plugins/flot/jquery.flot.resize.js"></script>
    <script src="assets/plugins/flot/jquery.flot.time.js"></script>
     <script  src="assets/plugins/flot/jquery.flot.stack.js"></script>
    <script src="assets/js/for_index.js"></script>
     <!-- END PAGE LEVEL SCRIPTS -->
-->
  <script src="js/chosen.jquery.js" type="text/javascript"></script>
  <script type="text/javascript">
    var config = {
      '.chosen-select'           : {},
      '.chosen-select-deselect'  : {allow_single_deselect:true},
      '.chosen-select-no-single' : {disable_search_threshold:10},
      '.chosen-select-no-results': {no_results_text:'Oops, nothing found!'},
      '.chosen-select-width'     : {width:"95%"}
    }
    for (var selector in config) {
      $(selector).chosen(config[selector]);
    }
  </script>
    
   <!-- END GLOBAL SCRIPTS 


      <!-- PAGE LEVEL SCRIPT
 <script src="assets/js/jquery-ui.min.js"></script>
 <script src="assets/plugins/uniform/jquery.uniform.min.js"></script>
<script src="assets/plugins/inputlimiter/jquery.inputlimiter.1.3.1.min.js"></script>
<script src="assets/plugins/chosen/chosen.jquery.min.js"></script>
<script src="assets/plugins/colorpicker/js/bootstrap-colorpicker.js"></script>
<script src="assets/plugins/tagsinput/jquery.tagsinput.min.js"></script>
<script src="assets/plugins/validVal/js/jquery.validVal.min.js"></script>
<script src="assets/plugins/daterangepicker/daterangepicker.js"></script>
<script src="assets/plugins/daterangepicker/moment.min.js"></script>
<script src="assets/plugins/datepicker/js/bootstrap-datepicker.js"></script>
<script src="assets/plugins/timepicker/js/bootstrap-timepicker.min.js"></script>
<script src="assets/plugins/switch/static/js/bootstrap-switch.min.js"></script>
<script src="assets/plugins/jquery.dualListbox-1.3/jquery.dualListBox-1.3.min.js"></script>
<script src="assets/plugins/autosize/jquery.autosize.min.js"></script>
<script src="assets/plugins/jasny/js/bootstrap-inputmask.js"></script>
       <script src="assets/js/formsInit.js"></script>
        <script>
            $(function () { formInit(); });
        </script>
        
     <!--END PAGE LEVEL SCRIPT-->
     
</body>
</html>
