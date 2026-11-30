<?php 
require_once("db.php");
if(!isset($_SESSION['auth']['id']))
{
	header("location:index.php");
	exit;
} $u=$_SESSION['auth']['id'];
	$select_mem=mysqli_fetch_assoc(mysqli_query($conn, "select * from salesman_details where id='$u' "));
?>
  



<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
<!-- BEGIN HEAD -->
<head>
    <meta charset="UTF-8" />
   <title>BHAWNA MOBS , Nagpur</title>
	<link rel="icon" href="../led.png" type="image/x-icon">
  
     <meta content="width=device-width, initial-scale=1.0" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />
	<style>
	body 
	{
    text-transform: uppercase;
	background-image:url(../head_bg.png); background-repeat:repeat;
	}
	</style>
     <!--[if IE]>
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <![endif]-->
    <!-- GLOBAL STYLES -->
	 <link rel="stylesheet" href="js/chosen.css">
    <link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="assets/css/theme.css" />
    <link rel="stylesheet" href="assets/css/MoneAdmin.css" />
    <link rel="stylesheet" href="assets/plugins/Font-Awesome/css/font-awesome.css" />
    <!--END GLOBAL STYLES -->
	<link rel="stylesheet" href="assets/plugins/daterangepicker/daterangepicker-bs3.css" />
	<link rel="stylesheet" href="assets/plugins/datepicker/css/datepicker.css" />
    <!-- PAGE LEVEL STYLES -->
    <link href="assets/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <!-- END PAGE LEVEL  STYLES -->
    <!--<link href="assets/css/layout2.css" rel="stylesheet" />-->
       <link href="assets/plugins/flot/examples/examples.css" rel="stylesheet" />
       <link rel="stylesheet" href="assets/plugins/timeline/timeline.css" />
	   <link rel="stylesheet" href="assets/plugins/social-buttons/social-buttons.css" />
    <!-- END PAGE LEVEL  STYLES -->
     <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
</head>

    <!-- END HEAD -->
	
	


    <!-- BEGIN BODY -->
<body class="padTop53 " >

    <!-- MAIN WRAPPER -->
    <div id="wrap">
        

        <!-- HEADER SECTION -->
        <div id="top">
 

            <nav class="navbar navbar-inverse navbar-fixed-top " style=" ">
                <a data-original-title="Show/Hide Menu" data-placement="bottom" data-tooltip="tooltip" class="accordion-toggle btn btn-primary btn-sm visible-xs" data-toggle="collapse" href="#menu" id="menu-toggle">
                    <i class="icon-align-justify"></i>
                </a>
                <!-- LOGO SECTION  -->
                <div style="background:url(../bill_bg.png) repeat-x" >

                    <a href="dashboard.php" class="navbar-brand">
				  <img src="../mobile.png" height="100px" width="100%" alt="" />
                        
                        </a>
                </div>
				
                <!-- END LOGO SECTION -->
                <ul class="nav navbar-top-links navbar-right">

                    <!-- MESSAGES SECTION -->
                 <!--   <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <span class="label  "> </span>    <i class="icon-envelope-alt"></i> <i class="icon-chevron-down"></i>
                        </a>

                        <ul class="dropdown-menu dropdown-messages">
                            <li>
                                <a href="#">
                                    
									<div>
                                       <strong></strong>
                                        <span class="pull-right text-muted">
                                            <em>Birthday Today</em>
                                        </span>
                                    </div>
									<div>
                                          </br>
                                        <span class="label label-success"> </span> 
                                    </div>
                                    
                                </a>
                            </li>
                            <li class="divider"></li>
							</ul>
                            <li>
                                <a href="#">
                                    <div>
                                        <strong>Raphel Jonson</strong>
                                        <span class="pull-right text-muted">
                                            <em>Yesterday</em>
                                        </span>
                                    </div>
                                    <div>Lorem ipsum dolor sit amet, consectetur adipiscing.
                                         <br />
                                        <span class="label label-success"> Moderate </span> 
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#">
                                    <div>
                                        <strong>Chi Ley Suk</strong>
                                        <span class="pull-right text-muted">
                                            <em>26 Jan 2014</em>
                                        </span>
                                    </div>
                                    <div>Lorem ipsum dolor sit amet, consectetur adipiscing.
                                         <br />
                                        <span class="label label-danger"> Low </span> 
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a class="text-center" href="#">
                                    <strong>Read All Messages</strong>
                                    <i class="icon-angle-right"></i>
                                </a>
                            </li>
                        

                    </li>
                    <!--END MESSAGES SECTION -->

                    <!--TASK SECTION -->
                   <!-- <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <span class="label label-danger">5</span>   <i class="icon-tasks"></i>&nbsp; <i class="icon-chevron-down"></i>
                        </a>

                        <ul class="dropdown-menu dropdown-tasks">
                            <li>
                                <a href="#">
                                    <div>
                                        <p>
                                            <strong> Profile </strong>
                                            <span class="pull-right text-muted">40% Complete</span>
                                        </p>
                                        <div class="progress progress-striped active">
                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 40%">
                                                <span class="sr-only">40% Complete (success)</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#">
                                    <div>
                                        <p>
                                            <strong> Pending Tasks </strong>
                                            <span class="pull-right text-muted">20% Complete</span>
                                        </p>
                                        <div class="progress progress-striped active">
                                            <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 20%">
                                                <span class="sr-only">20% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#">
                                    <div>
                                        <p>
                                            <strong> Work Completed </strong>
                                            <span class="pull-right text-muted">60% Complete</span>
                                        </p>
                                        <div class="progress progress-striped active">
                                            <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%">
                                                <span class="sr-only">60% Complete (warning)</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#">
                                    <div>
                                        <p>
                                            <strong> Summary </strong>
                                            <span class="pull-right text-muted">80% Complete</span>
                                        </p>
                                        <div class="progress progress-striped active">
                                            <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" style="width: 80%">
                                                <span class="sr-only">80% Complete (danger)</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a class="text-center" href="#">
                                    <strong>See All Tasks</strong>
                                    <i class="icon-angle-right"></i>
                                </a>
                            </li>
                        </ul>

                    </li>
                    <!--END TASK SECTION -->

                    <!--ALERTS SECTION -->
                   <!-- <li class="chat-panel dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <span class="label label-info">8</span>   <i class="icon-comments"></i>&nbsp; <i class="icon-chevron-down"></i>
                        </a>

                        <ul class="dropdown-menu dropdown-alerts">

                            <li>
                                <a href="#">
                                    <div>
                                        <i class="icon-comment" ></i> New Comment
                                    <span class="pull-right text-muted small"> 4 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="icon-twitter info"></i> 3 New Follower
                                    <span class="pull-right text-muted small"> 9 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="icon-envelope"></i> Message Sent
                                    <span class="pull-right text-muted small" > 20 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="icon-tasks"></i> New Task
                                    <span class="pull-right text-muted small"> 1 Hour ago</span>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="icon-upload"></i> Server Rebooted
                                    <span class="pull-right text-muted small"> 2 Hour ago</span>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a class="text-center" href="#">
                                    <strong>See All Alerts</strong>
                                    <i class="icon-angle-right"></i>
                                </a>
                            </li>
                        </ul>

                    </li> -->
                    <!-- END ALERTS SECTION -->

                    <!--ADMIN SETTINGS SECTIONS -->

                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="icon-user "></i>&nbsp; <i class="icon-chevron-down "></i>
                        </a>

                        <ul class="dropdown-menu dropdown-user">
                            <li><a href="profile.php"><i class="icon-user"></i> User Profile </a>
                            </li>
                            <li><a href="change_psw.php"><i class="icon-exchange"></i> Change Password </a>
                            </li>
                            <li class="divider"></li>
                            <li><a href="logout.php"><i class="icon-signout"></i> Logout </a>
                            </li>
                        </ul>

                    </li>
                    <!--END ADMIN SETTINGS -->
                </ul>

            </nav>



        </div>
        <!-- END HEADER SECTION -->


<br>
<p>&nbsp;</p>        <!-- MENU SECTION -->
       <div id="left" style="padding-top:30px" >
            <div class="media user-media well-small">
                <a class="user-link" href="#">
					
                    <img class="media-object img-thumbnail user-img" alt="User Picture" src="assets/img/<?php echo $select_mem['img']?>" width="100px" height="80px"/>
                </a>
                <br />
                <div class="media-body">
                    <h5 class="media-heading"> <?php echo $select_mem['username'];?></h5>
                    <ul class="list-unstyled user-info">
                        <li>
                             <a class="btn btn-success btn-xs btn-circle" style="width: 10px;height: 12px;"></a> Online
                           
                        </li>
                       
                    </ul>
                </div>
                <br />
            </div>

            <ul id="menu" class="collapse">
			<?php if($_SESSION['auth']['role']=='admin' ) { ?>
					<li class="panel ">
                    <a href="dashboard.php" >
                        <i class="icon-table"></i> Dashboard
	   
                    </a>                   
                </li>
				<li class="panel">
                    <a href="#" data-parent="#menu" data-toggle="collapse" class="accordion-toggle" data-target="#component-nav">
                        <i class="icon-plus-sign"> </i>Master  
						<span class="pull-right">
                            <i class="icon-angle-left"></i>
                        </span>
					</a>
                    <ul class="collapse" id="component-nav">
                       <li class=""><a href="hsn_mobile.php"><i class="icon-angle-right"></i> Mobile HSN </a></li>
					    <li class=""><a href="gst_mobile.php"><i class="icon-angle-right"></i> Mobile GST </a></li>
					   <li class=""><a href="product_add.php"><i class="icon-angle-right"></i> Mobile Company </a></li>
					    <li class=""><a href="model_add.php"><i class="icon-angle-right"></i> Mobile Model No. </a></li>
                        <li class=""><a href="category_add.php"><i class="icon-angle-right"></i> Accessories </a></li>
						 <li class=""><a href="company_add.php"><i class="icon-angle-right"></i> Accessories Company</a></li>
                        <li class=""><a href="supplier_add.php"><i class="icon-angle-right"></i> Supplier </a></li>
                       <li class=""><a href="salesman_add.php"><i class="icon-angle-right"></i>Salesman </a></li>
					  <!-- <li class=""><a href="customer_add.php"><i class="icon-angle-right"></i>Customer </a></li>-->
                        <li class=""><a href="finance_add.php"><i class="icon-angle-right"></i>Finance Company </a></li>
						 <li class=""><a href="wishesh.php"><i class="icon-angle-right"></i>Wishesh</a></li>
                         <li class=""><a href="vat.php"><i class="icon-angle-right"></i>Vat</a></li>
                    </ul>
                </li>
                <li class="panel ">
                    <a href="#" data-parent="#menu" data-toggle="collapse" class="accordion-toggle collapsed" data-target="#form-nav">
                        <i class="icon-list-ol"></i> View Data
	   
                        <span class="pull-right">
                            <i class="icon-angle-left"></i>
                        </span>
                    </a>
                    <ul class="collapse" id="form-nav">
						<!--<li class=""><a href="category_view.php"><i class="icon-angle-right"></i>View Category </a></li>-->
                         <li class=""><a href="product_view.php"><i class="icon-angle-right"></i>View Available Mobiles </a></li>
						 <li class=""><a href="acc_view.php"><i class="icon-angle-right"></i>View Available Accessories </a></li>
                        <li class=""><a href="supplier_view.php"><i class="icon-angle-right"></i>View Supplier List </a></li>
						 <li class=""><a href="salesman_view.php"><i class="icon-angle-right"></i>View Salesman List </a></li>
                       <!-- <li class=""><a href="customer_view.php"><i class="icon-angle-right"></i>View Customer </a></li>
                        <li class=""><a href="finance_view.php"><i class="icon-angle-right"></i>View Finance Company </a></li> -->
                    </ul>
                </li>
			<?php } if($_SESSION['auth']['role']=='admin' ) { ?>
                <li class="panel">
                    <a href="#" data-parent="#menu" data-toggle="collapse" class="accordion-toggle" data-target="#chart-nav">
                        <i class="icon-mobile-phone"></i> Mobile Purchase
	   
                        <span class="pull-right">
                            <i class="icon-angle-left"></i>
                        </span>
                    </a>
                    <ul class="collapse" id="chart-nav">
						<li><a href="purchase_add.php"><i class="icon-angle-right"></i> Add Mobile Purchase </a></li>
                        <li><a href="purchase_incmp.php"><i class="icon-angle-right"></i> View Mobile Stock Purchase </a></li>
						<li><a href="cmp_credit_view.php"><i class="icon-angle-right"></i> View Company Credit</a></li>
						<!--<li><a href="purchase_incmp2.php"><i class="icon-angle-right"></i>Incompleted Purchase Bill</a></li>-->
                    </ul>
                </li>
				 <?php } ?>

                <li class="panel">
                    <a href="#" data-parent="#menu" data-toggle="collapse" class="accordion-toggle" data-target="#pagesr-nav">
                        <i class="icon-mobile-phone"></i> Mobile Sales
	   
                        <span class="pull-right">
                            <i class="icon-angle-left"></i>
                        </span>
                    </a>
                    <ul class="collapse" id="pagesr-nav">
                        <li><a href="sales_add.php"><i class="icon-angle-right"></i> Add Mobile Sales </a></li>
						<?php if($_SESSION['auth']['role']=='admin' ) { ?>
                        <li><a href="sales_view.php"><i class="icon-angle-right"></i> View Mobile Stock Sales </a></li> <?php } ?>
					</ul>
                </li>
				  <?php if($_SESSION['auth']['role']=='admin' ) { ?>
				<li class="panel">
                    <a href="#" data-parent="#menu" data-toggle="collapse" class="accordion-toggle" data-target="#v-nav">
                        <i class="icon-th"></i> Accessories Purchase
	   
                        <span class="pull-right">
                            <i class="icon-angle-left"></i>
                        </span>
                    </a>
                    <ul class="collapse" id="v-nav">
						<li><a href="acc_purchase.php"><i class="icon-angle-right"></i> Add Accessories Purchase </a></li>
                        <li><a href="acc_purchase_view.php"><i class="icon-angle-right"></i> View Accessories Stock Purchase </a></li>
                    </ul>
                </li>
				 <?php } ?>
				 <li class="panel">
                    <a href="#" data-parent="#menu" data-toggle="collapse" class="accordion-toggle" data-target="#a-nav">
                        <i class="icon-th"></i> Accessories Sales
	   
                        <span class="pull-right">
                            <i class="icon-angle-left"></i>
                        </span>
                    </a>
                    <ul class="collapse" id="a-nav">
						<li><a href="acc_sales.php"><i class="icon-angle-right"></i> Add Accessories Sales </a></li>  <?php if($_SESSION['auth']['role']=='admin' ) { ?>
                        <li><a href="acc_sales_view.php"><i class="icon-angle-right"></i> View Accessories Stock Sales </a></li> <?php } ?>
                    </ul>
                </li>
				<?php if($_SESSION['auth']['role']=='admin' ) { ?>
				<li class="panel">
                    <a href="#" data-parent="#menu" data-toggle="collapse" class="accordion-toggle" data-target="#d-nav">
                        <i class="icon-money"></i>&nbsp;Credit Debit Note
	   
                        <span class="pull-right">
                            <i class="icon-angle-left"></i>
                        </span>
                    </a>
                    <ul class="collapse" id="d-nav">
						<li><a href="credit_debit_note.php"><i class="icon-angle-right"></i>&nbsp;Credit Debit Note </a></li>
                        <li><a href="c_d_view.php"><i class="icon-angle-right"></i> View Credit Debit Note </a></li>
                    </ul>
                </li>
				 <li><a href="scheme.php"><i class="icon-screenshot"></i>Scheme </a></li>
				<li><a href="daily_report.php"><i class="icon-print"></i> Daily Mobile Report</a></li>
				<li><a href="all_transaction.php"><i class="icon-exchange"></i> Total Mobile Transaction </a></li>
				<li><a href="all_acc_transaction.php"><i class="icon-exchange"></i> Total Accessories Transaction </a></li> <?php } ?>

				 <?php if($_SESSION['auth']['role']=='admin' ) { ?>
				<li><a href="profit_loss.php"><i class="icon-money"></i>&nbsp;Report </a></li>
				<li><a href="cheque_book.php"><i class="icon-money"></i>&nbsp;Supplier Cheque Book </a></li>
				<li><a href="cus_cheque_book.php"><i class="icon-money"></i>&nbsp;Customer Cheque Book </a></li>
				<!--<li><a href="add_user.php"><i class="icon-user"></i> Add User </a></li>-->
				 <?php } ?>

			
			<?php if($_SESSION['auth']['role']=='admin' ) { ?>
				<li class="panel">
                    <a href="#" data-parent="#menu" data-toggle="collapse" class="accordion-toggle" data-target="#f-nav">
                        <i class="icon-th"></i> Finance
	   
                        <span class="pull-right">
                            <i class="icon-angle-left"></i>
                        </span>
                    </a>
                    <ul class="collapse" id="f-nav">
						<?php $cat=mysqli_query($conn, "select * from finance");
							while($row=mysqli_fetch_assoc($cat)) { ?> 
						<li><a href="finance_detail.php?id=<?php echo $row['id']; ?>"><i class="icon-angle-right"></i><?php echo $row['name']; ?> </a></li>
									<?php } ?>
                    </ul>
                </li>
				 <?php } ?>
				 <?php if($_SESSION['auth']['role']=='admin' ) { ?>
				<li><a href="cust_detail.php"><i class="icon-money"></i>&nbsp;Customer Details </a></li> 
				<!--<li><a href="add_user.php"><i class="icon-user"></i> Add User </a></li>-->
				 <?php } ?>
				             </ul>
        </div>
        <!--END MENU SECTION -->
</br>

		
		
    
   