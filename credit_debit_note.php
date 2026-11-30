<?php 
require_once("db.php");



if(isset($_POST['add']))

            {
			$p_name=mysql_real_escape_string($_POST['p_name']);
			$contact=mysql_real_escape_string($_POST['contact']);
			$product=mysql_real_escape_string($_POST['product']);
			$cat=mysql_real_escape_string($_POST['cat']);
			$bar=mysql_real_escape_string($_POST['bar']);
			$model=mysql_real_escape_string($_POST['model']);
			$imei1=mysql_real_escape_string($_POST['imei1']);
			$imei2=mysql_real_escape_string($_POST['imei2']);
			$color1=mysql_real_escape_string($_POST['color1']);
			
			$selected_date=$_POST['t_date'];
		  	$selected_date=strtotime( $selected_date );
			$mysqldate = date( 'Y-m-d', $selected_date );
			$t_date=$mysqldate;
			
			//$c=mysql_fetch_assoc(mysql_query("select * from category_details where category_name='$cat' "));
				 //$c_id=$c['id'];
				$p=mysql_fetch_assoc(mysql_query("select * from product_details where name='$product'"));
				 $p_id=$p['id']; 
			   
			 
				 $sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$p_id AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				 $quant=$quant - 1;
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$p_id AND cat_id='$cat'");
			 
			// $up=mysql_query("update stock_entries set battery_no='$battery',charger_no='$charger' where bar='$bar'");
			$query="insert into  c_d_note values(NULL,'$t_date','$p_name','$contact','$bar','$product','$cat','$imei1','$imei2','$model','','balance','$color1')" ;
			if(mysql_query($query))
			{
				header("Location:c_d_view.php");
			}
			else
			$error="Problem in Adding !" ;
			}

?>


		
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
			
			 $("#imei_1").blur(function()
			{
				if(document.getElementById('imei_1').value == "")
				{
					alert("Please enter IMEI NO 1");
					document.getElementById('imei_1').focus(); 
				}
				else
				{
				 $.post('check_product_details.php', {stock_name: $(this).val() },
				function(data){
								$("#model_no").val(data.model_no);
								$("#imei_1").val(data.imei_1);
								$("#imei_2").val(data.imei_2);
								$("#color1").val(data.color1);
								$("#battery_no").val(data.battery_no);
								$("#charger_no").val(data.charger_no);
								$("#total").val(data.total);
								$("#price").val(data.total);
								$("#cost").val(data.cost);
								$("#product_name").val(data.product_name);
								$("#cat_name").val(data.cat_name);
								document.getElementById('model_no').focus(); 
								
							}, 'json');
							}
			});
			
			$("#imei_2").blur(function()
			{
				if(document.getElementById('imei_1').value == "")
				{
					alert("Please enter IMEI NO 1");
					document.getElementById('imei_1').focus(); 
				}
				/*else
				{
					
				 $.post('check_product_details2.php', {stock_name: $(this).val() },
				function(data){
								$("#model_no").val(data.model_no);
								$("#imei_1").val(data.imei_1);
								$("#imei_2").val(data.imei_2);
								$("#battery_no").val(data.battery_no);
								$("#charger_no").val(data.charger_no);
								$("#total").val(data.total);
								$("#price").val(data.total);
								$("#cost").val(data.cost);
								$("#product_name").val(data.product_name);
								$("#cat_name").val(data.cat_name);
								
				}, 'json'); } */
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
			<div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Credit Debit Note </h1>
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
                  
                 <table width="90%"  border="0" align="center" cellspacing="2" cellpadding="10"  id="dynamictable">
                    
                    <tr height="30px">
                   
					 <td><strong>Date :</strong></td>
					  <td> 
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('d/m/Y');?>"
                                 data-date-format="dd-mm-yyyy">
                                <input name="t_date"  id="datepicker12" class="form-control" style="width:100px;" type="text"  value="<?php echo date('m/d/Y');?>" />
                               <!-- <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>-->
                            </div></td>
                       
					 </tr>
                     <tr>
					 <td style="width:200px;"><b>Person/Shop Name :<b></td>
						<td><input name="p_name" type="text" class="form-control" style="width:200px;" value=""/>
					</tr>
					 <tr>
					 <td style="width:200px;"><b>Contact No :<b></td>
						<td><input name="contact" type="text" class="form-control" style="width:200px;" value=""/>
					</tr>
                  
                   </table>
                  <br>

					<table width="95%" border="0" align="center" cellspacing="0" cellpadding="10"  id="duplicate" >
  						<tr style="height:70px;">
					 <td><div align="left"><strong>IMEI No :</strong></div></td>
                      <td colspan="2"><input name="imei1" type="text" placeholder="IMEI No 1" id="imei_1" class="form-control"  style="width:200px;" ></td><td colspan="2">
					  <input name="imei2" type="text" id="imei_2" placeholder="IMEI No 2" class="form-control"  style="width:200px;" ></td><td colspan="2">
					  <input name="color1" type="text" id="color1" placeholder="Colour" class="form-control"  style="width:250px;" ></td>
						</tr>
						<tr>
                       <td ><strong>Product :</strong></td>
                      <td >
                      	<input type="text" name="product" id="product_name" class="form-control" style="width:120px;"/></td>
                       <td ><strong>Category : </strong></td>
                      <td >
                      	<input type="text" name="cat" id="cat_name" class="form-control" style="width:120px;"/></td>
                        
					  <td><strong> Model No :</strong></td>
                     <td><input name="model" type="text" id="model_no" class="form-control" placeholder="" style="width:200px;" ></td>
                    
					 
                     <td><input name="bar" id="bar_code" type="hidden" class="form-control" style="width:120px; "/></td>
					  </tr>
					<!-- <input name="vat[]" type="text"class="form-control" style="width:100px;"  onBlur ="alert('100')" >
					 </td>-->
					 
						</tr>
						
					 
					   <tr style="height:100px">
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    
					    <td><div align="center">
                            <input type="submit" name="add" value="Submit" class="form-control" style="background-color:#3399FF; color:white">
                        </div></td>
						<td>&nbsp;</td>
					    <td>&nbsp;</td>
					   <!-- <td><input type="submit" name="add_new" value="Add New Product" class="form-control" style="background-color:#3399FF;color:white"  ></td>-->
					    <td>&nbsp;</td>
					    <td>&nbsp;</td>
					    </tr>
					  </table>
					  
					  
					  
				
                </form></td>
             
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
