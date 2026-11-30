<?php 
require_once("db.php");?>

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

		
		<script type="text/javascript" src="js/jquery-dynamic-form.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){	
				$("#duplicate").dynamicForm("#plus", "#minus", {limit:50, createColor: 'yellow',removeColor: 'red'});
				
			});
		</script>
		
		
	
		<!-- AJAX SUCCESS TEST FONCTION	
			<script>function callSuccessFunction(){alert("success executed")}
					function callFailFunction(){alert("fail executed")}
			</script>
		-->
		
		<script>	
	
		
		
		$(document).ready(function() {
			// SUCCESS AJAX CALL, replace "success: false," by:     success : function() { callSuccessFunction() }, 
			 $("#billnumber").focus();
			
			/*$("#"+quantity).keyup(function (e) {
			
			$("#"+total).val( parseInt( $("#"+qunatity).val()) * parseInt( $("#"+rate).val() ));
			if(parseInt($("#"+quantity).val()) > parseInt($("#"+avail).val()))
			$("#"+quantity).val(parseInt($("#"+avail).val()));
			
			});
			
			$("#"+rate).keyup(function (e) {
			
			$("#"+total).val( parseInt($("#"+quantity).val()) * parseInt($("#"+rate).val()) );
			if(parseInt($("#"+quantity).val()) > parseInt($("#"+avail).val()))
			$("#"+quatity).val(parseInt($("#"+avail).val()));
			
			});*/
			
			 $("#bar_code").blur(function()
			{
				
				 $.post('check_product_details.php', {stock_name: $(this).val() },
				function(data){
								$("#model_no").val(data.model_no);
								$("#imei_1").val(data.imei_1);
								$("#imei_2").val(data.imei_2);
								$("#battery_no").val(data.battery_no);
								$("#charger_no").val(data.charger_no);
								$("#total").val(data.total);
								$("#price").val(data.total);
								$("#product_name").val(data.product_name);
								$("#cat_name").val(data.cat_name);
								
							}, 'json');
			});
			
			$("#salesman").change(function()
			{
				 $.post('check_emp_details.php', {stock_name1: $(this).val() },
				function(data){
				
								$("#address").val(data.address);
								$("#contact1").val(data.contact1);
								//if(data.address!=undefined)
								//$("#0").focus();
								
							}, 'json');
			});
			
		});
	</script>
<?php require_once("sidebar.php");  ?>	
		<?php
				$id=$_GET['tid'];
				
				$row = mysql_fetch_array(mysql_query("SELECT * FROM stock_sales WHERE billnumber='$id'"));			
				
				?>
				<div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"> Sales Details </h1>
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
                  
                 <table width="80%" frame="box" border="0" align="center" cellspacing="2" cellpadding="5"  id=" ">
                    
                    <tr  >
                      
                      <td><strong>Bill No :- <?php echo $row['billnumber']; ?></strong>
                             </td>
							 <td><strong>Date :- <?php $selected_date=$row['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></strong></td>
								<td><strong>Sale Man :- <?php $select=mysql_fetch_array(mysql_query("select * from salesman_details where id='".$row['salesman']."'")); ?>
                      	 <?php echo $select['name'] ?> </strong></td>
					</tr><tr>					 
					 <td colspan="2"><b>Customer Name :- <?php echo $row['custmer_name'];?></b> </td>
                             <td><strong>D.O.B. :- <?php $selected_date=$row['dob'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></strong></td>
                                 
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                      </td> 
					  </tr><tr>
						<td  ><b>Address :- <?php echo $row['address']; ?><b></td>
						<td colspan="2"><b><?php if($row['bar']!=''){ ?>GST:<?php  echo $row['bar']; }?><b></td>
						 </tr><tr>
						 <td colspan="3"><b>Contact No :- <?php echo $row['contact'];?><b></td>
						 </tr>
					 <tr>
						
                   </table>
                  <br>
				<?php $select= mysql_query("select * from stock_sales where billnumber='".$row['billnumber']."'") ; ?>
				<table width="90%" class="table table-striped table-bordered table-hover" id="dataTables-example" border="0" align="center" cellspacing="2" cellpadding="5"  id=" ">
                    
                    <tr  >
                      
                     <!-- <td><strong>Series No   </strong>-->
                             </td>
							  <td><strong>Product  </strong></td> 
				 <td><strong>Model No  </strong></td>
				 <td  ><b>Colour<b></td>
				 <td  ><b>IMEI No 1 <b></td>
				 <td  ><b>IMEI No 2 <b></td>
				 
						 <td><b>Battery No  <b></td>
						 <td><b>Charger No <b></td>
						<td align="right"><b>Sales Cost <b></td>
					 </tr>
					 <?php while($r=mysql_fetch_array($select)){?>
					<!--  <tr>	<td> <?php echo $r['bar']; ?> </td>-->
					  <td>      <?php echo $r['product'];?>   </td> 
					    <td> <?php $m = mysql_fetch_array(mysql_query("SELECT * FROM company_model WHERE id='".$r['model_no']."'"));
					   echo $m['model'];?>  </td> 
                    <td>    <?php echo $r['colour'];?>  </td>
						  <td>    <?php echo $r['imei1'];?></td>  
							<td>    <?php echo $r['imei2'];?>  </td> 						  
						   <td>    <?php echo $r['battery'];?>  </td> 
						    <td>    <?php echo $r['charger'];?>  </td> 
							 <td align="right">    <?php echo $r['total'];?>  </td> 
					</tr>
					 <?php }?>
					  
					  <?php $abc = mysql_fetch_array(mysql_query("select * from gst_transaction where billno='".$row['billnumber']."' ")) ; ?>
                      <?php $s = mysql_fetch_array(mysql_query("select * from transactions where bill_no='".$row['billnumber']."' and type='sales'")) ; ?>
					  <table width="80%" frame="box" border="0" align="center" cellspacing="2" cellpadding="5"  id=" ">
					  <tr style="text-align:center">
                      
					  <td><b>CGST Rate</b></td>
					  <td><b>CGST Amount </b></td>
					  <td><b>SGST Rate </b></td>
						<td><b>SGST Amount </b> </td>
					 
					</tr>
					 <tr style="text-align:center">
                      
					  <td>6.00</td>
					  <td><?php echo $abc['cgst_amt']; ?></td>
					  <td>6.00</td>
						<td><?php echo $abc['sgst_amt']; ?>  </td>
					 
					</tr>
					<tr height="20px"></tr>
					
                    
                    <tr style="text-align:center">
                      <td><strong>Discount</strong></td>
					  <td   ><b>Taxable Value </b></td>
					 
					  <td><b>EMI Payment</b></td>
						<td><strong>Final Amount </strong>  </td>
					 
					</tr>
					 <tr style="text-align:center">
                      <td><strong><?php echo $s['discount'];?></strong></td>
					  <td   ><?php  echo $abc['tax_value'];?></td>
					 
					  <td> <?php echo $s['emi_payment']; ?></td>
						<td><strong><?php echo $s['ftotal']; ?></strong>  </td>
					 
					</tr>
					<tr height="20px"></tr>
					<?php if($s['finance']> 0){ ?>
					<tr style="text-align:center">					 
                     <td><b>Finance</b></td>
					  <td><strong>Down Payment</strong></td>
					  <td> <b>EMI </b> </td>
					  <td> <b>No Of EMI</b> </td>
					   
						    
						 <!--<td><strong>Insurance :- <?php echo $s['insurance'] ?>  </strong> </td>-->
					</tr>
					<tr style="text-align:center">					 
                     <td><?php  $f_id=$s['finance'];
					 $ses=mysql_fetch_assoc(mysql_query("select * from finance where id=$f_id"));
					 echo $ses['name'];
					 ?></td>
					  <td><strong><?php echo $s['dp'];?> </strong></td>
					  <td> <b><?php echo $s['emi']; ?> </b> </td>
					  <td> <b><?php if($s['noemi']!=''){echo $s['noemi']." Month";} ?> </b> </td>
					   <!--<td><strong>Insurance :- <?php echo $s['insurance'] ?>  </strong> </td>-->
					</tr>
					<?php } ?>
					<tr height="20px"></tr>
					
					<tr style="text-align:center">
						<td><strong>Payment </strong>  </td>
						<td> <b>Balance</b> </td>
						 <!-- <td><b>Mode<b></td>-->
						 <?php $b=$s['balance'];  if($b>0) { ?> <td><strong>Due Date</strong>  </td> <?php } ?> 
						    
						 </tr>
						 <tr style="text-align:center">
						 <td><strong><?php echo $s['payment']; ?></strong>  </td>
						<td> <b><?php echo $b; ?></b> </td>
						 <!-- <td><b><?php echo $s['mode']; ?><b></td>-->
						 <?php  if($b>0) { ?> <td><strong> <?php $selected_date= $s['due'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
						 echo $dob=$mysqldate; ?></strong>  </td> <?php } ?>
						    
						 </tr>
						<?php if($s['card_no']!=''){ ?> <tr style="text-align:center">
						<td colspan="3"> <b>Card Payment. :-  <?php echo $s['card_amt']." Paid By Card no - " .$s['card_no']; ?></b> </td>
						 </tr><?php } ?>
						 <tr height="20px"></tr>
						 
						<?php $cat=mysql_query("select * from  total_trans where bill_no='$id' AND type='sales' ");
						 while($trans=mysql_fetch_array($cat)) { ?>
						 
						<tr style="text-align:center">
						<?php
						 if($trans['cq_no']!=''){ ?>   
						 <td ><strong>Cheque No. :- <?php  echo $trans['payment']." Paid By Cq no - " .$trans['cq_no']; ?></strong>  </td>
						 <?php } 
						 
						else if($trans['mode']=='credit'){ ?>  <td ><strong><?php  echo $trans['payment']."  Paid By Credit Card "; ?></strong>  </td><?php }
						
						else if($trans['mode']=='cash' || $trans['mode']==''){ ?>  <td ><strong><?php  echo $trans['payment']."  Paid By Cash "; ?></strong>  </td>
						 <?php } ?>
						 <td><strong>Date:  </br><?php    $selected_date=$trans['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
						 echo $dob1=$mysqldate; ?></strong>  </td> 
						  <?php }   ?>
						     <?php $dd=mysql_fetch_assoc(mysql_query("select * from  transactions where bill_no='$id' AND type='sales' AND description!='' ")) ?>
						 
						<?php  ?> 
						  
						<td ><strong>description  </br><?php echo $dd['description']; ?></strong>  </td> </tr>
						 
						    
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
