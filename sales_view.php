<?php
require_once("db.php");


if(isset($_GET['delete']))
{
		$lid = $_GET['delete'];
		$s1 = mysql_fetch_assoc(mysql_query("select * FROM stock_sales WHERE billnumber ='$lid'"));
		$s2=$s1['total'];
		 $p=$s1['product'];
		$p1=mysql_fetch_assoc(mysql_query("select * from product_details where name='$p'"));
				 $p_id=$p1['id']; 
		 $cat=$s1['category']; 
		 $sesquant=mysql_fetch_assoc(mysql_query("select * from stock_avail where product_id=$p_id AND cat_id='$cat'"));
				 $quant=$sesquant['quantity'];
				  $quant=$quant + 1; 
			 $up=mysql_query("update stock_avail set quantity=$quant where product_id=$p_id AND cat_id='$cat'");
	$ses=mysql_fetch_assoc(mysql_query("select * from stock_sales where billnumber ='$lid'"));
		$imei1=$ses['imei1'];
		 $up2=mysql_query("update stock_entries set status=0 where imei_1='$imei1' OR imei_2='$imei1'");
	 $dquery = "DELETE FROM stock_sales WHERE billnumber ='$lid'";
	
	$dresult = mysql_query($dquery);
	if($dresult)
	{
		$s = $db->queryUniqueValue("SELECT sum(payment) FROM   total_trans where bill_no ='$lid' AND type='sales' ");
		 //$s = mysql_query("select sum(payment) FROM transactions WHERE bill_no ='$lid' AND type='sales' ");
		$b = mysql_fetch_assoc(mysql_query("select * FROM bank_account"));
			 $pay=$b['f_amount'] - $s;
			$up1=mysql_query("UPDATE bank_account SET f_amount='$pay' ");
		$dquery1 = mysql_query("DELETE FROM transactions WHERE bill_no ='$lid' AND type='sales'");
		$dquery2 = mysql_query("DELETE FROM total_trans WHERE bill_no ='$lid' AND type='sales'");
		 $dquery3 = mysql_query("DELETE FROM cus_chequebook WHERE bill_no ='$lid' AND type='mobile'");
		  $dquery4 = mysql_query("DELETE FROM gst_transaction WHERE billno ='$lid' ");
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
	 
	 if(isset($_POST['search']) || isset($_GET['sb']))
		{
			if(isset($_GET['sb']))
			{
				$_POST['sb'] = $_GET['sb'];
			}
			$cat1=mysql_query("select * from  stock_sales where  custmer_name like '%".$_POST['sb']."%' || billnumber like '%".$_POST['sb']."%'  ORDER BY billnumber DESC limit $from , $rpp ");
	//$cat=mysql_query("select * from  transactions where customer like '%".$_POST['sb']."%' AND  type='sales' ORDER BY bill_no DESC limit $from , $rpp  ");
	//$result=mysql_query("SELECT * FROM voucher limit $from , $rpp  ");
	$total_record=mysql_result(mysql_query("select count(*) from stock_sales "),0);
	//echo $total_record;
	$total_pages=ceil($total_record/$rpp);
		}
		else
		{
			 $cat1=mysql_query("select * from  stock_sales  ORDER BY billnumber DESC limit $from , $rpp "); 
			//$cat=mysql_query("select * from  transactions where type='sales' ORDER BY bill_no DESC limit $from , $rpp  ");
	//$result=mysql_query("SELECT * FROM voucher limit $from , $rpp  ");
	$total_record=mysql_result(mysql_query("select count(*) from stock_sales "),0);
	//echo $total_record;
	$total_pages=ceil($total_record/$rpp);
		}
										
									
?>
        <!--END MENU SECTION -->
		<script>
		function sales_report_fn() 
{ 
 window.open("sales_report.php?from_sales_date="+$('#f_date').val()+"&to_sales_date="+$('#t_date').val(),"myNewWinsr","width=620,height=800,toolbar=0,menubar=no,status=no,resizable=yes,location=no,directories=no,scrollbars=yes"); 
   
}

function supp_sales_report_fn()
{
	window.open("supp_sale_report.php?supp_id="+$('#supplier').val(),"myNewWinsr","width=620,height=800,toolbar=0,menubar=no,status=no,resizable=yes,location=no,directories=no,scrollbars=yes");
}
		
		</script>
<?php require_once("sidebar.php"); ?>
        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2> Sales </h2>
						</div>
                </div>

                <hr />
				<form method="past">
				 <table width="800" align="center" cellspacing="10px" cellpadding="10px">
					<tr>
						<th style="width:200px;text-align:center;font-size:16px"><u>Sales Report</u></th>
						<th style="width:150px;text-align:right">From :</th>
						<th style="text-align:left"><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                            <div class="input-group input-append date" id="dp3" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="f_date" id="f_date" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></th>
						<th style="width:150px;text-align:right">To :</th>
						<th style="text-align:left"><div class="col-lg-5" align="left" style="width:150px">
                            <div class="input-group input-append date" id="dp2" data-date="<?php echo date('m/d/Y');?>"
                                 data-date-format="mm/dd/yyyy">
                                <input class="form-control" type="text" value="<?php echo date('m/d/Y');?>" readonly="" name="t_date" id="t_date" style="width:100px"/>
                                <span class="input-group-addon add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div></th>
						<th><input name="submit" type="submit" value="Show" style="background-color:#3399FF" class="btn btn-primary dropdown-toggle" onClick='sales_report_fn();'></th>
					</tr>
					</table>
					<table width="800" align="center" cellspacing="10px" cellpadding="10px">
					<tr>
						<th style="width:200px;text-align:center;font-size:16px"><u>Supplier Sales Report</u></th>
						<th style="width:150px;text-align:right">
							
							<?php $select=mysql_query("select * from supplier_details"); ?>
                      	<select name="supplier" id="supplier" style="width:150px;" class="chosen-select form-control"">
                        <option value="0">---Select---</option>
                        <?php while($row=mysql_fetch_array($select)) { ?>
                        	<option value="<?php echo $row['id'] ?>"><?php echo $row['supplier_name']; ?></option>
                        <?php } ?>
                        </select>
						</th>
						
						
						<th><input name="submit" type="submit" value="Show" style="background-color:#3399FF" class="btn btn-primary dropdown-toggle" onClick='supp_sales_report_fn();'></th>
					</tr>
					</table>

                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h3 class="text-center"><b>View Sales Details</b></h3>
                           <table cellpadding="0" cellspacing="0px" width="200px" align="right">
							<tr>
								<td ><input   type="text" name="sb" value="<?php echo isset($_POST['sb'])?$_POST['sb']:'';?>" placeholder="Search By Bill No./Customer Name" style="width:260px;text-align:center;"/></td>
								<td><input type="submit" name="search" value="Search"/></td>
							</tr>
						</table></br> </form>  
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th width="7%">Bill No</th>
                                            <th width="11%">Date</th>
                                            <th>Customer</th>
											<th width="9%" style="text-align:right">Total</th>
											<th width="9%" style="text-align:right">Payment</th>
											<th width="9%" style="text-align:right">Balance</th>
											<th width="9%">Add Payment</th>
											<th width="6%">Print</th>
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
											<th width="9%">Action </th>
											<?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row=mysql_fetch_assoc($cat1)) { 
										 $p_id=$row['billnumber'];
										$p_t=mysql_fetch_assoc(mysql_query("select * from  transactions where type='sales' AND bill_no='$p_id' "));
										
										?>

                                        <tr>
                                            <td align="center"><a href="sales_detail.php?tid=<?php echo $row['billnumber']; ?>" style="text-decoration:none"><?php echo $row['billnumber']; ?></a></td>
                                            <td><?php $selected_date=$row['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></td>
								
								<td> <a href="customer_details.php?custmer_name=<?php echo $row['custmer_name']; ?>"><?php echo $row['custmer_name']; ?></a></td>
											
											
											<td align="right"><?php echo $p_t['ftotal'];?></td>
											<td align="right"><?php echo $p_t['payment'];?></td>
											<td align="right"><?php echo $bal=$p_t['balance'];?></td>
											<?php if( $bal > 0) { ?>
								<td><a href="sales_payments.php?eid=<?php echo $row['billnumber'];?>">Pay now</a></td>
							<?php } else { ?><td>Paid</td><?php } ?>
                                            <td><a href="add_sales_print.php?bid=<?php echo $row['billnumber']; ?>" style="text-decoration:none">Print</a></td>
											
											<?php if($_SESSION['auth']['role']=='admin' ) { ?>
											<td><a onclick="return confirm('Do You really want to delete?')" href="sales_view.php?delete=<?php echo $row['billnumber']; ?>"><img src="assets/img/delete.png"  alt="delete"></a> | <a   href="sales_edit.php?id1=<?php echo $row['billnumber'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>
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
								echo "<a href='sales_view.php?page=$i'>" .$i. " </a>&nbsp; " ;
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
