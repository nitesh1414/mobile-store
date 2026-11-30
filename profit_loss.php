<?php
require_once("sidebar.php");

$s=mysql_query("UPDATE stock_entries, stock_sales SET stock_entries.status =1 WHERE stock_entries.imei_1 = stock_sales.imei1");
?>
        <!--END MENU SECTION -->

	<script>
function supplier_report_fn() 
{ 
 window.open("profit_loss_report.php?from="+$('#f_date').val()+"&to="+$('#t_date').val()+"&name="+$('#name').val(),"myNewWinsr","width=620,height=800,toolbar=0,menubar=no,status=no,resizable=yes,location=no,directories=no,scrollbars=yes"); 
   
}
function p_report_fn() 
{ 
 window.open("p_report.php?from="+$('#d_date').val(),"myNewWinsr","width=620,height=800,toolbar=0,menubar=no,status=no,resizable=yes,location=no,directories=no,scrollbars=yes"); 
   
}
</script>
        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2> Profit Loss Report </h2>
						</div>
                </div>

                <hr />


                <form method="post">
				<table width="1000" align="center" cellspacing="10px" cellpadding="10px">
					<tr> 
						<th>Name:</th>
					<td><?php $select=mysql_query("select * from product_details"); ?>
                      	<select name="name" id="name" style="width:150px;" class="chosen-select form-control"">
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option value="<?php echo $row['name'] ?>"><?php echo $row['name']; ?></option>
                        <?php } ?>
                        </select></td>
						<th style="text-align:right">From </th>
						<th style="text-align:left"><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="f_date" id="f_date" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></th>
						<th style="text-align:right">To :</th>
						<th style="text-align:left"><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="t_date" id="t_date" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></th>
						<th><input name="submit" type="submit" value="Show" style="background-color:#3399FF" class="btn btn-primary dropdown-toggle" onClick='supplier_report_fn();'></th>
					</tr>
					</table>
					</form></br></br>
					
					                <div class="row">
                    <div class="col-lg-12">
					<h2> Mobile Stock Report View </h2>
						</div>
                </div>

                <hr />


                <form method="post">
				<table width="500" align="center" cellspacing="10px" cellpadding="10px">
					<tr>
						<th style="text-align:right">Date :- </th>
						<th style="text-align:left"><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp4" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="d_date" id="d_date" style="width:150px"/>
                            </div>
                        </div></th>
						
						<th><input name="submit" type="submit" value="Show" style="background-color:#3399FF" class="btn btn-primary dropdown-toggle" onClick='p_report_fn();'></th>
					</tr>
					</table>
					</form>



    </div></div>
	
	
	</div>

     <!--END MAIN WRAPPER -->

   <!-- FOOTER -->
    <?php require_once('footer.php'); ?>
	
     <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    
    <script src="assets/plugins/dataTables/jquery.dataTables.js"></script>
    <script src="assets/plugins/dataTables/dataTables.bootstrap.js"></script>
     <script>
         $(document).ready(function () {
             $('#dataTables-example').dataTable();
         });
    </script>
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
   
    <script src="assets/plugins/flot/jquery.flot.js"></script>
    <script src="assets/plugins/flot/jquery.flot.resize.js"></script>
    <script src="assets/plugins/flot/jquery.flot.time.js"></script>
     <script  src="assets/plugins/flot/jquery.flot.stack.js"></script>
    <script src="assets/js/for_index.js"></script>
     <!-- END PAGE LEVEL SCRIPTS -->
	  <!-- GLOBAL SCRIPTS -->
    <script src="assets/plugins/jquery-2.0.3.min.js"></script>
     <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    <!-- END GLOBAL SCRIPTS -->

      <!-- PAGE LEVEL SCRIPT-->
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
	 
	 </body>
     <!-- END BODY -->
</html>
