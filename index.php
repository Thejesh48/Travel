<!DOCTYPE html>
<html>
<head>
	<title>Competative Hub</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
	<style>
		.anch{
			margin-bottom: 0px;
		}
		.active
		{
		position:relative;
		}
			
		
		.content1{
			background-color:#332e2e;
			height:280px;
			padding-top:40px;
			color:white;
		}
		.content2{
			background-color:#0e1c5a;
			height:280px;
			padding-top:40px;
			color:white;
		}
		
		.last{
			padding-bottom:40px;
			font-weight:bold;
			
		}
		.btn{
			border-radius:300px;
			color:black;
			padding:10px;
			
		}
		p{
		color:#FFB819;
		}
		
		.item1{
			background-image:url("img/bg1.jpg");
			background-size:cover;
			height:550px;
			width:100%;
			text-align:center;
			color:white;
			padding-top:100px;
		}
		.item2{
			background-image:url("img/bg2.jpg");
			background-size:cover;
			height:550px;
			width:100%;
		}
		.item3{
			background-image:url("img/bg3.png");
			background-size:cover;
			height:550px;
			width:100%;
		}
		
		.marg{
			margin-top: 49.5px;
		}
		
/* NAVBAR BACKGROUND */
.navbar-inverse {
   background: linear-gradient(135deg, #1e2a38, #274156);
    border: none;
    padding: 10px 0;
    box-shadow: 0 3px 12px rgba(0,0,0,0.25);
}

/* BRAND NAME */
.navbar-brand {
    font-size: 22px;
    font-weight: 700;
    color: #ffffff !important;
    letter-spacing: 0.5px;
    transition: 0.3s;
}

.navbar-brand:hover {
    color: #00d4ff !important;
}

/* NAV LINKS */
.navbar-nav > li > a {
    font-size: 15px;
    padding: 12px 18px;
    color: #d9d9d9 !important;
    font-weight: 500;
    transition: 0.3s;
}

.navbar-nav > li > a:hover {
    color: #00d4ff !important;
    background: rgba(255, 255, 255, 0.05);
}

/* ACTIVE LINK */
.navbar-nav > .active > a,
.navbar-nav > .active > a:hover {
    background: #00d4ff !important;
    color: #000 !important;
    border-radius: 4px;
    font-weight: 600;
}

/* TOGGLE BUTTON (MOBILE MENU ICON) */
.navbar-toggle {
    border: none !important;
}

.navbar-toggle .icon-bar {
    background: #fff !important;
    width: 24px;
}

/* MOBILE MENU BACKGROUND */
.navbar-collapse {
   background: linear-gradient(135deg, #1e2a38, #274156);
}

/* Smooth collapse animation */
.navbar-collapse.collapse {
    transition: height 0.3s ease;
}

/* Remove list-style */
.navbar-nav {
    list-style: none;
}

	</style>
</head>
<body>
<nav class="navbar navbar-inverse navbar-fixed-top">
    <div class="container-fluid">

        <!-- Brand + Toggle -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mainNav">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>

            <a href="index.html" class="navbar-brand">Competitive Hub</a>
        </div>

        <!-- Menu Items -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="nav navbar-nav navbar-right">
                <li class="active"><a href="index.html">Home</a></li>
                <li><a href="#pra" data-toggle="modal">Login</a></li>
            </ul>
        </div>

    </div>
</nav>





	<div class="container" >
		<div class="row">
			<div class="col-sm-12">
				<div id="pra" class="modal fade ">
				<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h1 class="modal-title" align="center">Login</h1>
					</div>
	<div class="modal-body">					
		<form method="POST" action="logindb.php">
					
					<label>User Name</label>
					<input type="text" name="username" placeholder="Enter username" class="form-control"><br/>
					<label>Password</label>
					<input type="text" name="password" placeholder="Enter password" class="form-control"><br/>	
					<select class="form-control " name="role">
						<option>--SELECT--</option>
						<option value="admin">ADMIN</option>
						<option value="subadmin">SUB-ADMIN</option>
						<option value="user">USER</option>
						<option value="trainingcenter">TRAINING CENTER</option>
					</select><br/>
					<input type="submit" value="Login" name="" class="btn btn-block btn-success">
						<br/>
					<p align="center">Create new account? &nbsp;&nbsp;&nbsp;<a href="dont.php">Sign Up</a></p>
					</div>
					</form>
					
				</div>
			</div>
		</div>
				
			</div>
			
		</div>
		
	</div>
	<div class="container-fluid marg">
		<div class="row">
			<div class="col-sm-12">
				<div id="carousel" class="carousel" data-ride="carousel">
					<ol class="carousel-indicators">
						<li data-target="#carousel" data-slide-to="0" class="active"></li>
						<li data-target="#carousel" data-slide-to="1"></li>
						<!-- <li data-target="#carousel" data-slide-to="2"></li> -->
						
					</ol>
					<div class="carousel-inner">
						<div class="item1 item active">
							
						</div>
						<div class="item2 item">
							
						</div>
						<!-- <div class="item3 item">
							
						</div> -->
						
						
					</div>
					<a href="#carousel" class="left carousel-control" data-slide="prev"><span class="glyphicon glyphicon-chevron-left"></span></a>
					<a href="#carousel" class="right carousel-control" data-slide="next"><span class="glyphicon glyphicon-chevron-right"></span></a>
				</div>
			</div>
				</div>
				</div>
				<br/>
				<br/>
				<div class="container">
						<div class="row">
									<div class="content1 col-sm-3">
									<img src="pic1.png" alt="pic1" width="320px">
									</div>
									<div class="content1 col-sm-3">
										
<h3><strong>Join Us Today<br/><br/>Get the Latest Updates on Competitive Exams</strong></h3>
												
									</div>
									<div class=" content2 col-sm-3">
									<img src="pic2.png" alt="pic2" width="280px" style="position:relative; bottom:10px;">
												
									</div>
									<div class="content2 col-sm-3">
<h3><strong>Study Resources<br/><br/>Access & Share Competitive Exam Materials</strong></h3>
									
		
									</div>
						</div>
				</div>
				
				
	<br><br>
	</body>
</html>