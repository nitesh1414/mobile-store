<?php 
require_once("db.php");
 	

		if(isset($_POST['add_new']))

            {
			 
			$product=mysql_real_escape_string($_POST['product']); 
			 
			$i=0;
			$j=1;
			 $model=$_POST['model'];
			// print_r($model); 
		foreach($model as $name)
					   {
					   
					 	$model= $_POST['model'][$i];
						 
			 
			$query1=mysql_query("insert into company_model values(NULL,'$product','$model')") ;
			$i++;
			$j++;
			 }
			 
			 }
			  
if(isset($_GET['id1']))
			{
				  $id=$_GET['id1'];
				   
				$_post=mysql_fetch_assoc(mysql_query("select * from company_model where id='$id'"));
				
			} 
if(isset($_POST['edit']))
			{
				 $edit1=mysql_query("update  company_model set model='".$_POST['model']."' where id='".$_GET['id1']."' "); 
				  header("Location:model_add.php");	
			}	
?>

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
				 
	 
});</script>
<script>
// AJAX call for autocomplete 
$(document).ready(function(){
	$("#00").change(function(){
		$.ajax({
		type: "POST",
		url: "readbillnumber.php",
		data:'keyword='+$(this).val(),
		beforeSend: function(){
			$("#00").css("background","#FFF url(LoaderIcon.gif) no-repeat 165px");
		},
		success: function(data){
			$("#suggesstion-box").show();
			$("#suggesstion-box").html(data);
			$("#00").css("background","#FFF");
		}
		});
	});
});
//To select country name

</script>

<!-- <link rel="stylesheet" type="text/css" href="jquery.autocomplete.css" />-->
  <script>
// AJAX call for autocomplete 
$(document).ready(function(){
	$("#billnumber").blur(function(){
		/*var imei1= parseFloat($("00").val());
		if(imei1 == '')
			{
				alert(1);
			}*/
		
		$.ajax({
		type: "POST",
		url: "readbillnumber.php",
		data:'keyword='+$(this).val(),
		beforeSend: function(){
			$("#billnumber").css("background","#FFF url(LoaderIcon.gif) no-repeat 165px");
		},
		success: function(data){
			$("#suggesstion-box").show();
			$("#suggesstion-box").html(data);
			$("#billnumber").css("background","#FFF");
		}
		});
	});
	 
});
//To select country name

</script>
	
<script type="text/javascript">
$().ready(function() {
	
	
	function log(event, data, formatted) {
		$("<li>").html( !data ? "No match!" : "Selected: " + formatted).appendTo("#result");
	}
	
	function formatItem(row) {
		return row[0] + " (<strong>id: " + row[1] + "</strong>)";
	}
	function formatResult(row) {
		return row[0].replace(/(<.+?>)/gi, '');
	}
	 
	
});


</script>

		
		<script type="text/javascript" src="js/jquery-dynamic-form.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){	
				$("#duplicate").dynamicForm("#plus", "#minus", {limit:50, createColor: 'yellow',removeColor: 'red'});
				
			});
		</script>
 
	 
<?php require_once("sidebar.php");  ?>	
			<div id="content">
           
                <div class="inner">
                    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Add Mobile Model No.</h1>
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
                  
                 

					<table width="400px" border="0" align="center" cellspacing="0" cellpadding="0" >
  						<tr>
                      <td ><strong>Mobile Company :</strong></td>
					  <td ><?php $select=mysql_query("select * from product_details"); ?>
                      	<select name="product" id="0" class="chosen-select form-control" style="width:120px;"  >
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	 <option <?php if(isset($_post['product'])){if($_post['product']==$row['name']){echo "selected";}} ?> value="<?php echo $row['name'] ?>"><?php echo $a=$row['name']; ?></option>
					   <?php } ?>
                        </select>
						 </td>
					   <td>&nbsp;</td>
                     </tr>
					 <tr  id="duplicate" style="height:60px;">
					  <td ><strong> &nbsp;Model No :</strong></td>
                     <td><input 
					 <?php   if(isset($_GET['id1'])){ ?> name="model"<?php } else { ?>name="model[]"<?php }?>
					 type="text"  class="form-control" placeholder="" style="width:120px;"  value="<?php echo (isset($_post['model']))?$_post['model']:'';?>" ></td>
                      <?php   if(!isset($_GET['id1'])){ ?>

					  <td width="50"><p><span><a id="minus" href=""  >[-]</a> <a id="plus" href="">[+]</a></span></p></td> 
					  <?php  }?>
					   </tr>
					  
						
					 
					   <tr style="height:100px"> 
					   <td> </td> 
					   <?php   if(isset($_GET['id1'])){ ?>
					   <td><input type="submit" name="edit" value="Update" class="form-control" style="background-color:#3399FF;color:white"  ></td> 
					    <?php  } else { ?>
						
						  <td><input type="submit" name="add_new" value="Add" class="form-control" style="background-color:#3399FF;color:white"  ></td> 
						 <?php }?>
					    <td>&nbsp;</td>
					    </tr>
					  </table>
					  
					  
					  
                </form>
				
				 <!--TABLE, PANEL, ACCORDION AND MODAL  -->
                          <div class="row" width="300px" align="center">
                    <div class="col-lg-12">
                        <div class="box" >
                            <header>
                               <label class="text-center"> <h5 class="text-center">View Mobile Models</h5></label>
                                <div class="toolbar">
                                    <div class="btn-group">
                                        <a href="#sortableTable" data-toggle="collapse" class="btn btn-default btn-sm accordion-toggle minimize-box">
                                            <i class="icon-chevron-up"></i>
                                        </a>
                                    </div>
                                </div>
                            </header>
                            <div id="sortableTable" class="body collapse in">
                                <table class="table table-bordered sortableTable responsive-table table-striped table-hover" id="dataTables-example" align="center" >
                                    <thead>
                                        <tr>
                                            <th width="8%">Sr No<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                            <th>Name<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th>Model No<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											 
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
                                            <th width="8%">Delete<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th width="8%">Edit<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th><?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
										<?php $cat=mysql_query("select * from company_model order by product");
										$sr =1;
									while($row=mysql_fetch_assoc($cat)) { ?>

                                        <tr>
                                            <td><?php echo $sr; ?></td>
                                            <td><?php echo $row['product']; ?></td>
											<td><?php echo $row['model']; ?></td>
											 
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
                                            <td><a onclick="return confirm('Do You really want to delete?')" href="delete.php?id=<?php echo $row['id']; ?>&table=company_model&return=model_add.php"><img src="assets/img/delete.png"  alt="delete"></a></td>
											
											  <td><a   href="model_add.php?id1=<?php echo $row['id'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>
											   <?php } ?>
                                        </tr>
									<?php $sr++ ; } ?>
                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>
                       
                    </div>

                </div>
                 <!--TABLE, PANEL, ACCORDION AND MODAL  -->
				
				</td>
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
  <script src="assets/plugins/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    
    <script src="assets/plugins/dataTables/jquery.dataTables.js"></script>
    <script src="assets/plugins/dataTables/dataTables.bootstrap.js"></script>
     <script>
         $(document).ready(function () {
             $('#dataTables-example').dataTable();
         });
    </script>
    
   
    <!--  <script src="assets/plugins/flot/jquery.flot.js"></script>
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
   <!-- GLOBAL SCRIPTS 
    <script src="assets/plugins/jquery-2.0.3.min.js"></script>
     <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/modernizr-2.6.2-respond-1.1.0.min.js"></script>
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
