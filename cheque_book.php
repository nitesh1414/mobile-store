<?php
require_once("db.php");
if(isset($_GET['mid']))
{
	$lid = $_GET['mid'];
	$id = $_GET['id'];
		$s1 =mysql_fetch_assoc(mysql_query("select * FROM chequebook WHERE id=$lid"));
	if($id==0){$up1=mysql_query("UPDATE chequebook SET status=1 where id=$lid ");}	
	
	if($id==1){ $up1=mysql_query("UPDATE chequebook SET status=0 where id=$lid ");}
	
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
	$cat1=mysql_query("select * from  chequebook where  cq_no like '%".$_POST['sb']."%'  ORDER BY cq_no DESC limit $from , $rpp ");
	//$result=mysql_query("SELECT * FROM voucher limit $from , $rpp  ");
	  $total_record1=mysql_result(mysql_query("select * from  chequebook"),0);
	// $total_pages=$total_record1[0];
	$total_pages=ceil($total_record1/$rpp);
		}
		else
		{
	  $cat1=mysql_query("select * from  chequebook ORDER BY cq_no DESC limit $from , $rpp  ");
	 //$result=mysql_query("SELECT * FROM voucher limit $from , $rpp  ");
	 $total_record1=mysql_result(mysql_query("select  count(*)  from  chequebook"),0);
	// $total_pages=$total_record1[0];
	$total_pages=ceil($total_record1/$rpp);
		}
?>
        <!--END MENU SECTION -->
<script>
		function purchase_report_fn() 
{ 
 window.open("cheque_report.php?from_purchase_date="+$('#f_date').val()+"&to_purchase_date="+$('#t_date').val(),"myNewWinsr","width=620,height=800,toolbar=0,menubar=no,status=no,resizable=yes,location=no,directories=no,scrollbars=yes"); 
   
} 
		</script>
<?php
require_once("sidebar.php"); ?>
        <!--PAGE CONTENT -->
        <div id="content">

            <div class="inner">
                <div class="row">
                    <div class="col-lg-12">
					<h2>Supplier Cheque Book</h2>
						</div>
                </div>

                <hr />
				<form method="past">
				 <table width="800" align="center" cellspacing="10px" cellpadding="10px">
					<tr>
						<th style="width:200px;text-align:center;font-size:16px"><u>Cheque Report</u></th>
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

                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
						 <h3 class="text-center"><b>Supplier Cheque Book Details</b></h3>
                          <table cellpadding="0" cellspacing="0px" width="200px" align="right">
							<tr>
								<td ><input type="text" name="sb" value="<?php echo isset($_POST['sb'])?$_POST['sb']:'';?>" placeholder="Search By Cheque No" style="text-align:center;"/></td>
								<td><input type="submit" name="search" value="Search"/></td>
							</tr>
						</table></br> </form>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="">
                                    <thead>
                                       <tr>
											<th width="8%">Bill No</th>
											<th width="10%">Cheque No</th>
                                            <th width="10%">Date</th>
											<th width="8%">Amount</th>
											<th>Supplier</th>
											<th>Paid Date</th>
											<th>Detail</th>
											<th width="8%">Cash</th>
											<th>Edit</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $sr=1;
										while($row=mysql_fetch_assoc($cat1)) { ?> 
                                      <tr>
											<td><?php echo $row['bill_no'];  ?></td>
											<td><?php echo $row['cq_no']; ?></td>
                                            <td><?php  $selected_date=$row['date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
								echo $dob=$mysqldate; ?></td>
								<td><?php echo $row['amount']; ?></td>
										<td><?php $id1=$row['supplier']; 
												$p=mysql_query("select * from supplier_details where id=$id1");
												$p1=mysql_fetch_assoc($p);
												echo $p1['supplier_name']; ?></td>
											<td><?php $mid=$row['id'];
											if($row['status']==1){
											$selected_date=$row['return_date'];
										$selected_date=strtotime( $selected_date );
								$mysqldate = date( 'd-m-Y', $selected_date );
											echo $dob=$mysqldate; } ?></td>
								<td><?php echo $row['detail']; ?></td>
											<td ><?php $mid=$row['id'];
											if($row['status']==0){echo "<a href='cheque_book.php?mid=$mid&&id=0'>Not paid</a>";}else{echo "<a href='cheque_book.php?mid=$mid&&id=1'>Paid</a>";}?></td>
											<td><a   href="cq_edit.php?id1=<?php echo $row['id'];?>"><img src="assets/img/edit-icon.png"  alt="edit"></a></td>
										</tr>
									<?php $sr++; } ?>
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
								echo "<a href='cheque_book.php?page=$i'>" .$i. " </a>&nbsp; " ;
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
