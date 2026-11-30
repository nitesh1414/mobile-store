
<?php
require_once("db.php");
/*if(isset($_SESSION['auth']['role'])=='user')
{
	header("location:index.php");
	exit;
} */
echo "hello";
require_once("sidebar.php");



//error_reporting(0);
 $sel= (mysqli_query($conn,"SELECT DISTINCT (custmer_name) FROM stock_sales
WHERE  DATE_FORMAT( dob,  '%m-%d' ) = DATE_FORMAT( NOW( ) ,  '%m-%d' ) 
LIMIT 0 , 30")) ;

/* $sel=  mysqli_query($conn,"SELECT max(id), custmer_name
, address, contact, dob
FROM stock_sales
WHERE contact='".$sel1['contact']."' ") ; */
$s1=  mysqli_query($conn,"SELECT DISTINCT custmer_name
, address, contact, dob
FROM stock_sales
WHERE DATE_FORMAT( dob,  '%m-%d' ) = DATE_FORMAT( NOW( ) ,  '%m-%d' ) 
LIMIT 0 , 30") ;

//echo $s1;

//echo $sel;exit;
  $pro= mysqli_query($conn,"select * from stock_avail where quantity=0 ") ;
?>
        <!--PAGE CONTENT -->
        <div id="content">
             
            <div class="inner" style="min-height: 700px;">
                <div class="row">
                    <div class="col-lg-12">
                        <h1> Admin Dashboard </h1>
                    </div>
                </div>
                  <hr />
                 <!--BLOCK SECTION -->
                 <div class="row">
                    <div class="col-lg-12">
                        <div style="text-align: left;padding-left:30px">
                           
                            <a class="quick-btn" href="product_view.php">
                                <i class="icon-2x icon-th-list"></i>
                                <span> Mobile </span>
                                <span class="label label-danger"><?php echo  $count = $db->countOf("stock_avail","quantity >= 0");?></span>
                            </a>
							

                            <a class="quick-btn" href="supplier_view.php">
                                <i class="icon-2x icon-user"></i>
                                <span>Supplier</span>
                                <span class="label label-success"><?php echo  $count = $db->countOfAll("supplier_details");?></span>
                            </a>
							<a class="quick-btn" href="salesman_view.php">
                                <i class="icon-2x icon-user"></i>
                                <span>Salesman</span>
                                <span class="label label-warning"><?php echo  $count = $db->countOfAll("salesman_details");?></span>
                            </a>
                          
							 
                       </div>
					     <div   style="width:600px;margin-top:-120px;float:right;color:red; ">
						 
                         <table>
                         
                         <?php 
						 
						 $presult = mysqli_query($conn,"SELECT * FROM product_details");
						 
						 $pcount = mysql_num_rows($presult);
						 
						 //echo $pcount;
						 
						 for($i=0;$i<$pcount;$i++)
						 {
								$p_id = mysql_result($presult,$i,0);
								
								//echo $p_id ." ";
								
							//echo	"Select count(*) from stock_entries where product_id='$p_id' and status='0' " . "<br>" ;
								
								$gcount=mysql_result(mysqli_query($conn,"Select count(*) from stock_entries where product_id='$p_id' and status='0' "),0);
								
								if($gcount == 0)
								{
										?> 
						 <tr>
							<td>								<u><h4>Product  <?php  echo mysql_result($presult,$i,1);?> is out of stock</h4></u></td>
						<tr>
						<?php
								}
								
								 
							}
						 
						 
						 ?>
                         
                         
						
						</table>
					    </div> 
						
											 <?php  $t_date=date('Y-m-d'); 
					  $d=mysqli_query($conn,"SELECT * FROM transactions where type='sales' and due='$t_date'  ") ;
						
						    $r1= mysql_result( mysqli_query($conn,"SELECT * FROM transactions where type='sales' and  due='$t_date' "),0 ); 
    
	if($r1 > 0){?> 
                          <div class="box" style="width:1000px;">
                            <header>
                                <center><h5 style="text-align:center">Finance Remainder</h5> </center>
                                <div class="toolbar">
                                     
                                </div>
                            </header>
                            <div id="sortableTable" class="body collapse in">
                                <table class="table table-bordered sortableTable responsive-table">
                                    <thead>
                                       <tr>
											<th>Bill No<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                            <th>Customer Name<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th>Address<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                             <th>Model<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											<th style="text-align:right">Balance<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
 <?php while($row= mysql_fetch_array($d)){ $bill=$row['bill_no']; 
 $cc=mysql_fetch_assoc(mysqli_query($conn,"SELECT * FROM  stock_sales where billnumber='$bill' ")) ;?>
										 <tr>
											<td width="8%"><a href="sales_detail.php?tid=<?php echo $cc['billnumber']; ?>" style="text-decoration:none"><?php echo $cc['billnumber'];?></a></td>
                                            <td><?php echo $cc['custmer_name']?></td>
                                              <td>Address:-<?php echo $cc['address']?></br>Mob:-<?php echo $cc['contact']?></td>
											  <td><?php echo $cc['model_no']?></td>
											  <td width="10%" align="right"><?php echo $row['balance']?></td>
                                        </tr>
<?php }?>
                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>
                       <?php }?><br><br>
						
						
						
						
						
<div class="box" style="   ">

						  <?php  $s=mysql_fetch_array($s1);
						    $r= mysql_result( mysqli_query($conn,"SELECT * FROM stock_sales WHERE  custmer_name='".$s['custmer_name']."' "),0 ); 
    
	if($r>0){?> 
                          <div class="box" style="width:600px; float:left">
                            <header>
                                <h5>Today's Birthday</h5>
                                <div class="toolbar">
                                     
                                </div>
                            </header>
                            <div id="sortableTable" class="body collapse in">
                                <table class="table table-bordered sortableTable responsive-table">
                                    <thead>
                                       <tr>
                                            <th>Name<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                               <th>Detail<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
 <?php while($row= mysql_fetch_array($sel)){ 
 $c=$row[0]; 
 $d=mysql_fetch_assoc(mysqli_query($conn,"SELECT * FROM stock_sales WHERE custmer_name='$c' ")) ;
 ?>
										 <tr>
                                            <td><?php echo $d['custmer_name']?></td>
                                              <td>Address:-<?php echo $d['address']?></br>Mob:-<?php echo $d['contact']?></td>
                                        </tr>
<?php }?>
                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>
                       <?php }?>
					 </div>
					
					<div class="box" style="   ">

						  <?php 
						  
						   $tdate = new DateTime();

$date = strtotime("-1 day", strtotime(date("Y-m-d")));
$y = date("Y-m-d", $date);

$tdate = new DateTime();

$date = strtotime("+1 day", strtotime(date("Y-m-d")));
$z = date("Y-m-d", $date);

					     $cq=     ( mysqli_query($conn,"SELECT * from  cus_chequebook where  cq_no!='' and date>='$y' and date <='$z' order by date  ")) ;
$ch=    mysql_result( mysqli_query($conn,"SELECT * from  cus_chequebook where   cq_no!='' and date>='$y' and date <='$z' "),0) ;	

//$ch = mysql_num_rows(mysql_result( mysqli_query($conn,"SELECT * from total_trans where   cq_no!='' and date>='$y' and type='sales' "),0)) ;


					 
if($ch>0){?> 
                          <div class="box" style="width:500px;float:left; ">
                             <header>
                                <h5> Customer Cheque</h5>
                                
                            </header>
                            <div id="sortableTable" class=" ">
                                <table class="table table-bordered sortableTable ">
                                    <thead>
                                       <tr>
                                            <th>Cheque No.<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                               <th>Date<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											   <th>Customer Name<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
 <?php while($row= mysql_fetch_assoc($cq)){?>
										

                                        <tr>
                                            <td><?php echo $row['cq_no']?></td>
                                              <td> <?php $selected_date= $row['date'];
									$selected_date=strtotime( $selected_date );
									$mysqldate = date( 'd-m-Y', $selected_date );
									$t_date=$mysqldate;
									echo $t_date?> </td>
									<td><?php echo $row['customer']?></td>
                                        </tr>
<?php }?>
                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>
                       <?php }?>
					   
					   <?php 
					   $tdate = new DateTime();

$date = strtotime("-1 day", strtotime(date("Y-m-d")));
$z = date("Y-m-d", $date);
					   
					   $tdate = new DateTime();

$date = strtotime("+5 day", strtotime(date("Y-m-d")));
$y = date("Y-m-d", $date);
					   
					    //$datetime=new DateTime('tomorrow');
								//$y=$datetime ->format('Y-m-d');
//$ch=    mysql_result( mysqli_query($conn,"SELECT * from total_trans where   cq_no!='' and date='$y' and type='sales' "),0) ; ?> 
                          <div class="box" style="width:500px;float:left; ">
                             <header>
                                <h5>Supplier Cheque</h5>
                                
                            </header>
                            <div id="sortableTable" class=" ">
                                <table class="table table-bordered sortableTable ">
                                    <thead>
                                       <tr>
                                            <th>Cheque No.<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                               <th>Date<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											    <th>Amount<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
											    <th>Supplier Name<i class="icon-sort"></i><i class="icon-sort-down"></i> <i class="icon-sort-up"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
 <?php  $cq=( mysqli_query($conn,"SELECT * from chequebook where  cq_no!='' and date<='$y' and date>='$z' order by date desc ")) ;
 while($row= mysql_fetch_assoc($cq)){?>
										<tr>
                                            <td><?php echo $row['cq_no']?></td>
                                              <td> <?php $selected_date= $row['date'];
									$selected_date=strtotime( $selected_date );
									$mysqldate = date( 'd-m-Y', $selected_date );
									$t_date=$mysqldate;
									echo $t_date?> </td>
									<td><?php echo $row['amount']?></td>
									<td><?php $id1=$row['supplier']; 
							$p=mysql_fetch_assoc(mysqli_query($conn,"select * from supplier_details where id=$id1"));
									echo $p['supplier_name']; ?></td>
                                        </tr>
<?php }?>

                                  </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
					

                    </div>

                </div>
                  

                
            </div>

        </div>
        <!--END PAGE CONTENT -->

         <!-- RIGHT STRIP  SECTION -->
        <div id="right">

            
            <div class="well well-small">
                <ul class="list-unstyled">
                    <li>Visitor &nbsp; : <span>23,000</span></li>
                    <li>Users &nbsp; : <span>53,000</span></li>
                    <li>Registrations &nbsp; : <span>3,000</span></li>
                </ul>
            </div>
            <div class="well well-small">
                <button class="btn btn-block"> Help </button>
                <button class="btn btn-primary btn-block"> Tickets</button>
                <button class="btn btn-info btn-block"> New </button>
                <button class="btn btn-success btn-block"> Users </button>
                <button class="btn btn-danger btn-block"> Profit </button>
                <button class="btn btn-warning btn-block"> Sales </button>
                <button class="btn btn-inverse btn-block"> Stock </button>
            </div>
            <div class="well well-small">
                <span>Profit</span><span class="pull-right"><small>20%</small></span>

                <div class="progress mini">
                    <div class="progress-bar progress-bar-info" style="width: 20%"></div>
                </div>
                <span>Sales</span><span class="pull-right"><small>40%</small></span>

                <div class="progress mini">
                    <div class="progress-bar progress-bar-success" style="width: 40%"></div>
                </div>
                <span>Pending</span><span class="pull-right"><small>60%</small></span>

                <div class="progress mini">
                    <div class="progress-bar progress-bar-warning" style="width: 60%"></div>
                </div>
                <span>Summary</span><span class="pull-right"><small>80%</small></span>

                <div class="progress mini">
                    <div class="progress-bar progress-bar-danger" style="width: 80%"></div>
                </div>
            </div>
          
            
         

        </div>
         <!-- END RIGHT STRIP  SECTION -->
    </div>

    <!--END MAIN WRAPPER -->

    <!-- FOOTER -->
    <?php require_once('footer.php'); ?>
    <!-- END PAGE LEVEL SCRIPTS -->


   
    <script src="assets/plugins/jquery-2.0.3.min.js"></script>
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
</body>

    <!-- END BODY -->
</html>
