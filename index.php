<?php 
require_once("db.php");
	
	if(isset($_POST['login']))
	{
		
		$query = "select * from salesman_details where username = '".$_POST['username']."' and password = '".$_POST['password']."'";	
		$sql = mysqli_query($conn, $query);
		
		//$sql = mysql_query("select * from admins where username = '".$_POST['email']."' ");
		$data = mysqli_fetch_assoc($sql);
		//echo $data['username'];exit;
		//checking data is in table or not
		if(mysqli_num_rows($sql))
		{
			
				if($data['username'])
				{
					//print_r($data);
					$_SESSION['auth'] = $data;
					//print_r($_SESSION['auth']);exit;
					unset($_SESSION['auth']['password']);
					if($_SESSION['auth']['role']=='admin' ) 
					{ 
					//print_r($_SESSION['auth']);exit;
						header("location:dashboard.php");
					}
					else
					{
						header("location:sales_add.php");
					}
					
				}
			}
			else
			{
				$msg = "You are not Authorised";
			}
		}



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
     <!--[if IE]>
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <![endif]-->
    <!-- GLOBAL STYLES -->
     <!-- PAGE LEVEL STYLES -->
     <link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/css/login.css" />
    <link rel="stylesheet" href="assets/plugins/magic/magic.css" />
     <!-- END PAGE LEVEL STYLES -->
   <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
</head>
    <!-- END HEAD -->

    <!-- BEGIN BODY -->
<body >

   <!-- PAGE CONTENT --> 
    <div class="container">
    <div class="text-center">
      <!--  <img src="assets/img/logo.png" id="logoimg" alt=" Logo" />-->
    </div>
	<form  class="form-signin" method="post">
    <div class="tab-content">
        <div id="login" class="tab-pane active">
            		<?php if(isset($msg)) { ?>
                    <p class="text-center" style="color:Red">
                    <?php echo $msg; ?>
                </p>
                    <?php } ?>
            	
                <p class="text-muted text-center btn-block btn btn-primary btn-rect">
                    Enter your username and password
                </p>
                <input type="text" placeholder="Username" name="username" class="form-control" />
                <input type="password" placeholder="Password" name="password" class="form-control" />
                <input class="btn text-muted text-center btn-danger" type="submit" name="login" value="Sign in"/>
           
        </div>
        <!-- <div id="forgot" class="tab-pane">
            <form action="index.html" class="form-signin">
                <p class="text-muted text-center btn-block btn btn-primary btn-rect">Enter your valid e-mail</p>
                <input type="email"  required="required" placeholder="Your E-mail"  class="form-control" />
                <br />
                <button class="btn text-muted text-center btn-success" type="submit">Recover Password</button>
            </form>
        </div>
        <div id="signup" class="tab-pane">
            <form action="index.html" class="form-signin">
                <p class="text-muted text-center btn-block btn btn-primary btn-rect">Please Fill Details To Register</p>
                 <input type="text" placeholder="First Name" class="form-control" />
                 <input type="text" placeholder="Last Name" class="form-control" />
                <input type="text" placeholder="Username" class="form-control" />
                <input type="email" placeholder="Your E-mail" class="form-control" />
                <input type="password" placeholder="password" class="form-control" />
                <input type="password" placeholder="Re type password" class="form-control" />
                <button class="btn text-muted text-center btn-success" type="submit">Register</button>
            </form>
        </div>
    </div>
	 </form>
   <div class="text-center">
        <ul class="list-inline">
            <li><a class="text-muted" href="#login" data-toggle="tab">Login</a></li>
            <li><a class="text-muted" href="#forgot" data-toggle="tab">Forgot Password</a></li>
            <li><a class="text-muted" href="#signup" data-toggle="tab">Signup</a></li>
        </ul>
    </div>
-->

</div>

	  <!--END PAGE CONTENT -->     
	      
      <!-- PAGE LEVEL SCRIPTS -->
      <script src="assets/plugins/jquery-2.0.3.min.js"></script>
      <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
   <script src="assets/js/login.js"></script>
      <!--END PAGE LEVEL SCRIPTS -->

</body>
    <!-- END BODY -->
</html>
