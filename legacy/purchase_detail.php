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
				
				$row = mysql_fetch_array(mysql_query("SELECT * FROM stock_entries WHERE billnumber='$id'"));			
				
				?>
				<div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"> Purchase Details </h1>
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
					 <?php $r1 = mysql_fetch_array(mysql_query("SELECT * FROM supplier_details WHERE id='".$row['supplier_id']."'"));	?>
							  
							  <td><strong>Date : <?php $selected_date=$row['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></strong></td>   
								
								<td><strong>Supplier: <?php echo $r1['supplier_name'];?> </strong></td> 
					</tr></table>
					 </br></br><?php $select= mysql_query("select * from stock_entries where billnumber='".$row['billnumber']."'") ; ?>
				<table width="90%" class="table table-striped table-bordered table-hover" id="dataTables-example" border="0" align="center" cellspacing="2" cellpadding="5"  id=" ">
                    
                    <tr  >
                      
                      <td><strong>Product  </strong></td> 
					<td><strong>Model No  </strong></td>
					<td  ><b>Colour <b></td>
				  <td  ><b>IMEI No 1 <b></td>
				  <td  ><b>IMEI No 2 <b></td>
				  <td><b>MRP Cost <b></td>
				<td><b>Purchase Cost <b></td>
					 </tr>
					 <?php while($r=mysql_fetch_array($select)){?>
					 <tr>	<!--<td> <?php echo $r['bar']; ?> </td>-->
					  <td>   <?php $p = mysql_fetch_array(mysql_query("SELECT * FROM product_details WHERE id='".$r['product_id']."'")); ?>

					  <?php echo $p['name'];?>   </td> 
					   <td>    <?php $m = mysql_fetch_array(mysql_query("SELECT * FROM company_model WHERE id='".$r['model_no']."'"));
					   echo $m['model'];?>  </td> 
					   <td>    <?php echo $r['colour'];?>  </td>
                     <td>    <?php echo $r['imei_1'];?></td>  
					<td>    <?php echo $r['imei_2'];?>  </td> 
					 <td>    <?php echo $r['mrp'];?>  </td> 
							 <td>    <?php echo $r['total'];?>  </td> 
					</tr>
					 <?php }?></table></br>
					 <table width="70%" border="0" align="center" cellspacing="2" cellpadding="5"  id=" ">
                    <tr style="text-align:center">
					<?php $s = mysql_fetch_array(mysql_query("select * from transactions where bill_no='".$row['billnumber']."' and type='entry'")) ; ?>
					 <td><strong>Sub Total </strong></td>
                      <!-- <td><b>Vat :-<?php echo $s['vat'] ?></b></td>
                       <td><b>Vat amount :-<?php echo $s['vat_amt'] ?> </b></td>-->
					   <td   ><b>Discount <b></td>
					   <td><b>Final Total <b></td>
					  <td><b>Payment <b></td> 
					  </tr>
					  <tr style="text-align:center">
					  <td><strong><?php echo $s['subtotal'] ?> </strong></td>
                     <td   ><b><?php echo $s['discount'];?> <b></td>
					 <td><b><?php echo $s['ftotal']; ?><b></td>
					  <td><b><?php echo $s['payment'];?><b></td> 
					  </tr>
					  <tr height="30px">
					  </tr>
					   <?php  $c2 =mysql_result(mysql_query("select count(*) from cmp_credit where bill_no='".$row['billnumber']."' "),0);
					   
					   $c1 =(mysql_query("select * from cmp_credit where bill_no='".$row['billnumber']."' ")); 
					   
					   if($c2 != 0)
					   { ?>
				   <tr style="text-align:center">
					  <td colspan="4"><b><u>Company Credit detail</u></b></td>
					 </tr> 
						<tr style="text-align:center">
					  <td><b>Discount<b></td>
					  <td><b>Credit id  <b></td>
					  <td><b>Date <b></td>
					  <td><b>Remark <b></td>
					  </tr>   
					   
					  <?php while($cc=mysql_fetch_array($c1)) { ?>
					  <tr style="text-align:center">
					  <td><b><?php echo $cc['discount'];?> <b></td>
					  <td><b><?php echo $cc['credit_id'];?> <b></td>
					  <td><b><?php  $selected_date= $cc['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
						 echo $dob1=$mysqldate;?> <b></td>
						 <td><b><?php echo $cc['remark'];?> <b></td>
					   </tr><?php } }  ?>
					   
					   <tr height="30px">
					  </tr>
					   
					<tr style="text-align:center">
					<td> <b>Balance </b> </td>
					<td><b>Payment Mode <b></td>
					<!--	 <?php  if($b>0) { ?> <td><strong>Due Date </strong>  </td> <?php } ?>-->
						    
                    </tr> 
					<tr style="text-align:center">
					<td> <b><?php echo $b=$s['balance'] ?></b> </td>
					<td><b><?php echo $s['mode']; ?><b></td>
					<!--	 <?php  if($b>0) { ?> <td><strong> <?php $selected_date= $s['due'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
						 echo $dob=$mysqldate; ?></strong>  </td> <?php } ?> -->
						    
                    </tr> 
					<tr height="30px">
					  </tr>
						 <?php
						 $trans12=mysql_result(mysql_query("select * from  total_trans where bill_no='$id' AND type='entry' AND count=1  "),0);

						$t= (mysql_query("select * from  chequebook where bill_no='$id'   "));?>
						 <tr style="text-align:center">
						 <td><strong>Cheque No </strong></td>
						 <td><strong>Amount </strong></td>
						 <td><strong>Date</strong></td>
						 </tr>  
						<?php while($trans=mysql_fetch_assoc($t))
						 {   ?>
						
						 <tr style="text-align:center">
						 <td><strong><?php  echo $trans['cq_no'];?></strong></td>
						 <td><strong><?php  echo $trans['amount'];?></strong></td>
						 <td><strong><?php  $selected_date=$trans['date'];
												$selected_date=strtotime( $selected_date );
												$mysqldate = date( 'd-m-Y', $selected_date );
												echo  $cq1_date=$mysqldate;?></strong></td></tr>
					
						<?php }?>
						<!----	  <?php //} if($trans['cq_2']!=''){   ?> 
						 <tr style="text-align:center">
						 <td><strong><?php  echo $trans['cq_2'];?></strong></td>
						 <td><strong><?php  echo $trans['cq2_amt'];?></strong></td>
						 <td><strong><?php  $selected_date=$trans['cq2_date'];
												$selected_date=strtotime( $selected_date );
												$mysqldate = date( 'd-m-Y', $selected_date );
												echo  $cq1_date=$mysqldate;?></strong></td></tr>
												
						<?php// } if($trans['cq_3']!=''){   ?> 
						 <tr style="text-align:center">
						 <td><strong><?php  echo $trans['cq_3'];?></strong></td>
						 <td><strong><?php  echo $trans['cq3_amt'];?></strong></td>
						 <td><strong><?php  $selected_date=$trans['cq3_date'];
												$selected_date=strtotime( $selected_date );
												$mysqldate = date( 'd-m-Y', $selected_date );
												echo  $cq1_date=$mysqldate;?></strong></td></tr>
												
						<?php //} if($trans['cq_4']!=''){   ?> 
						 <tr style="text-align:center">
						 <td><strong><?php  echo $trans['cq_4'];?></strong></td>
						 <td><strong><?php  echo $trans['cq4_amt'];?></strong></td>
						 <td><strong><?php  $selected_date=$trans['cq4_date'];
												$selected_date=strtotime( $selected_date );
												$mysqldate = date( 'd-m-Y', $selected_date );
												echo  $cq1_date=$mysqldate;?></strong></td></tr>
						 
						 
						 <?php // } } ?> 
						
						<tr height="30px">
					  </tr>
						<?php 
						$trans11=(mysql_query("select * from  total_trans where bill_no='$id' AND type='entry' AND count=2  ")); while($cc2=mysql_fetch_assoc($trans11)) {
						?> 
						 <tr style="text-align:center"> <?php if($cc2['cq_no']!=''){ ?><td><strong><?php  echo $cc2['cq_no'];?></strong></td>
						 <td><strong><?php  echo $cc2['cq_amt'];?></strong></td>
						 <td><strong><?php  $selected_date=$cc2['cq1_date'];
												$selected_date=strtotime( $selected_date );
												$mysqldate = date( 'd-m-Y', $selected_date );
												echo  $cq1_date=$mysqldate;?></strong></td>
						<?php } else { ?>
						<td><strong><?php  echo $cc2['mode']." payment";?></strong></td>
						<td><strong><?php  echo $cc2['payment'];?></strong></td>
						 <td><strong><?php  $selected_date=$cc2['date'];
												$selected_date=strtotime( $selected_date );
												$mysqldate = date( 'd-m-Y', $selected_date );
												echo  $cq1_date=$mysqldate;?></strong></td></tr>

						<?php }  } ?>-----!>
<!------------->						 
						<!--<?php $dd=mysql_fetch_assoc(mysql_query("select * from  total_trans where bill_no='$id' AND type='entry' AND detail!='' ")) ?>
						 <tr>
						<?php if($dd['detail']!=''){ ?>  <td><strong>Detail :- <?php echo $dd['detail']; ?></strong>  </td>
						 <?php } ?>-->
						    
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
