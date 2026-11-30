<?php
require_once("db.php");

$rpp=15;
	
	if(isset($_GET['page']))
	{
		$page=$_GET['page'];
	}
	else
	{
		$page=1;
	}
	$from=$page * $rpp - $rpp ;
	 
	 if( isset($_GET['id']))
		{
			$id=$_GET['id'];
			$cat1=mysql_query("select * from  transactions where  finance='$id'  AND  type='sales'  ORDER BY bill_no DESC limit $from , $rpp ");
	$total_record=mysql_result(mysql_query("select count(*) from transactions where  finance='$id'  AND  type='sales' "),0);
	//echo $total_record;
	$total_pages=ceil($total_record/$rpp);
		}
		else
		{
		}
										
									
?>
        <!--END MENU SECTION -->
		<script>
		function finance_report_fn() 
{ 
 window.open("finance_report.php?from_sales_date="+$('#f_date').val()+"&to_sales_date="+$('#t_date').val()+"&fin_id="+$('#fin_id').val(),"myNewWinsr","width=620,height=800,toolbar=0,menubar=no,status=no,resizable=yes,location=no,directories=no,scrollbars=yes"); 
   
}
		
		</script>
<?php require_once("sidebar.php"); ?>
        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2> Finance Details </h2>
						</div>
                </div>

                <hr />
				
				 <form method="post">
                 <input class="form-control" type="hidden" value="<?php echo $id; ?>" name="fin_id" id="fin_id" >
				 <table width="800" align="center" cellspacing="10px" cellpadding="10px">
					<tr>
						<th style="width:200px;text-align:center;font-size:16px"><u>Finance Report</u></th>
						<th style="width:150px;text-align:right">From :</th>
						<th style="text-align:left">
                        <div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>" >
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="f_date" id="f_date" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
                        </div></th>
						<th style="width:150px;text-align:right">To :</th>
						<th style="text-align:left"><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="t_date" id="t_date" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                            </div>
                        </th>
						<th><input name="submit" type="submit" value="Show" style="background-color:#3399FF" class="btn btn-primary dropdown-toggle" onClick='finance_report_fn();'></th>
					</tr>
					</table>
</form>

                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h3 class="text-center"><b>View Finance Details</b></h3>
                         
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th width="7%">Bill No</th>
                                            <th width="10%">Date</th>
                                            <th>Customer</th>
											<th >Finance</th>
											<th width="9%" style="text-align:right">Total</th>
											<th width="9%" style="text-align:right">Payment</th>
											<th width="9%" style="text-align:right">Balance</th>
											
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($p_t=mysql_fetch_assoc($cat1)) { 
										
										?>

                                        <tr>
                                            <td align="center"><a href="sales_detail.php?tid=<?php echo $p_t['bill_no']; ?>" style="text-decoration:none"><?php echo $p_t['bill_no']; ?></a></td>
                                            <td><?php $selected_date=$p_t['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></td>
											<td><?php echo $p_t['customer'];?></td>
											<td><?php $i=$p_t['finance']; 
											$f=mysql_fetch_assoc(mysql_query("select * from finance where id='$i'")); echo $f['name']; ?></td>
											<td align="right"><?php echo $p_t['ftotal'];?></td>
											<td align="right"><?php echo $p_t['payment'];?></td>
											<td align="right"><?php echo $bal=$p_t['balance'];?></td>
											
                                        </tr>
									<?php } ?>
									<tr style="height:30px">
				<td colspan="9" align="right">
					<?php 
						for($i=1; $i<=$total_pages; $i++)
						{
							if($i==$page)
							{
								echo $i."&nbsp;";
							}
							else
							{
								echo "<a href='finance_detail.php?page=$i&id=$id'>" .$i. " </a>&nbsp; " ;
							}
							
						}
					?>
				</td>
			</tr>
                                    </tbody>
                                </table>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
           
       <!--END PAGE CONTENT -->


    </div></div></div>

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
        
     <!--END PAGE LEVEL SCRIPT-->
     
</body>
     <!-- END BODY -->
</html>
