<?php
require_once("sidebar.php");
if(isset($_GET['delete']))
{
		$lid = $_GET['delete'];
		$s1 =mysql_query("select * FROM acc_entries WHERE billnumber ='$lid'");
			while($s3=mysql_fetch_array($s1))
			{
				$q=$s3['quantity'];
				$p_id=$s3['acc'];
				 $cat=$s3['company']; 
			$sesquant=mysql_fetch_assoc(mysql_query("select * from  acc_avail where acc_id=$p_id AND cmp_id=$cat"));
				 $quant=$sesquant['quantity'];
				  $quant=$quant - $q; 
			 $up=mysql_query("update acc_avail set quantity=$quant where acc_id=$p_id AND cmp_id=$cat");
				
			}
	 $dquery = "DELETE FROM acc_entries WHERE billnumber ='$lid'";
	
	$dresult = mysql_query($dquery);
	if($dresult)
	{
		 
		 
		$dquery1 = mysql_query("DELETE FROM acc_transactions WHERE bill_no ='$lid' AND type='entry' ");
		$dquery2 = mysql_query("DELETE FROM chequebook WHERE bill_no ='$lid' AND type='acc'");
		 //header("Location: view_stock_sales.php");	
	}
	else
	{
		$msg = "Sorry Try Again!";
	}
	
}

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
	$cat=mysql_query("select distinct(billnumber) from acc_entries ORDER BY date DESC limit $from , $rpp  ");
	//$result=mysql_query("SELECT * FROM voucher limit $from , $rpp  ");
	$total_record=mysql_result(mysql_query("select count(*) from acc_entries where count=1"),0);
	//echo $total_record;
	$total_pages=ceil($total_record/$rpp);
										

?>
        <!--END MENU SECTION -->
		<script>
		function purchase_report_fn() 
{ 
 window.open("acc_purchase_report.php?from_purchase_date="+$('#f_date').val()+"&to_purchase_date="+$('#t_date').val(),"myNewWinsr","width=620,height=800,toolbar=0,menubar=no,status=no,resizable=yes,location=no,directories=no,scrollbars=yes"); 
   
} 
		</script>

        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2> Accessories Purchase </h2>
						</div>
                </div>

                <hr />
				<form method="past">
				 <table width="800" align="center" cellspacing="10px" cellpadding="10px">
					<tr>
						<th style="width:200px;text-align:center;font-size:16px"><u>Purchase Report</u></th>
						<th style="width:150px;text-align:right">From :</th>
						<th style="text-align:left"><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp4" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="f_date" id="f_date" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></th>
						<th style="width:150px;text-align:right">To :</th>
						<th style="text-align:left"><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp5" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="t_date" id="t_date" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></th>
						<th><input name="submit" type="submit" value="Show" style="background-color:#3399FF" class="btn btn-primary dropdown-toggle" onClick='purchase_report_fn();'></th>
					</tr>
					</table>
					</form>

                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h3 class="text-center"><b>View Accessories Purchase Details</b></h3>
                            
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th width="8%">Bill No</th>
                                            <th width="11%">Date</th>
                                            <th>Supplier</th>
											<th width="10%" style="text-align:right">Total</th>
											<th width="10%" style="text-align:right">Payment</th>
											<th width="9%" style="text-align:right">Balance</th>
											<th width="9%">Add Payment</th>
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
											<th width="9%">Action </th>
											<?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                     <?php  while($r= mysql_fetch_array($cat)){ 
										 $c=$r[0]; 
				$row=mysql_fetch_assoc(mysql_query("SELECT * FROM acc_entries WHERE billnumber='$c' ")) ;										?>

                                        <tr>
                                            <td align="center"><a href="acc_purchase_detail.php?tid=<?php echo $row['billnumber']; ?>" style="text-decoration:none"><?php echo $row['billnumber']; ?></a></td>
                                            <td><?php $selected_date=$row['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></td>
											<td>
											
											<?php $id1=$row['supplier']; 
												$p=mysql_query("select * from supplier_details where id=$id1");
												$p1=mysql_fetch_assoc($p);
												echo $p1['supplier_name']; ?></td>
											<td align="right"><?php echo $row['ftotal'];?></td>
											<td align="right"><?php echo $row['payment'];?></td>
											<td align="right"><?php echo $bal=$row['balance'];?></td>
											<?php if( $bal > 0) { ?>
								<td><a href="acc_purchase_payments.php?eid=<?php echo $row['billnumber'];?>">Pay now</a></td>
							<?php } else { ?><td>Paid</td><?php } ?>
							<?php if($_SESSION['auth']['role']=='admin' ) { ?>
							<td><a onclick="return confirm('Do You really want to delete?')" href="acc_purchase_view.php?delete=<?php echo $row['billnumber']; ?>"><img src="assets/img/delete.png"  alt="delete"></a> | <a   href="acc_purchase_edit.php?id1=<?php echo $row['billnumber'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>
							<?php } ?>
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
								echo "<a href='acc_purchase_view.php?page=$i'>" .$i. " </a>&nbsp; " ;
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
