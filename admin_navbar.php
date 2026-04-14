<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>navbar</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>

  <style>
.custom-navbar {
    background: linear-gradient(135deg, #1e2a38, #274156);
  padding: 10px 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    z-index: 9999;
}


.custom-navbar .navbar-brand {
  color: #fff !important;
  font-size: 22px;
  font-weight: 600;
  letter-spacing: 0.5px;
}

/* Right menu */
.custom-navbar .nav {
  display: flex;
  align-items: center;
  list-style: none;
  padding-left: 0;
  margin-bottom: 0;
}

/* Menu items */
.custom-navbar .nav > li {
  margin-left: 15px;
}

.custom-navbar .nav > li > a {
  color: #e4e4e4 !important;
  padding: 8px 12px;
  border-radius: 6px;
  transition: 0.3s ease;
}

/* Hover effect */
.custom-navbar .nav > li > a:hover {
  background: rgba(255, 255, 255, 0.12);
  color: #ffffff !important;
}

/* Dropdown Menu */
.custom-navbar .dropdown-menu {
  background: #2b2b3d;
  border-radius: 8px;
  padding: 10px 0;
  border: none;
  position: absolute;
}

.custom-navbar .dropdown-menu > li > a {
  padding: 10px 20px;
  color: #e0e0e0 !important;
}

.custom-navbar .dropdown-menu > li > a:hover {
  background: rgba(255, 255, 255, 0.12);
}

.custom-navbar .logout-btn {
  background: #ff4d4d;
  color: white !important;
  border-radius: 6px;
  padding: 6px 12px;
}

.custom-navbar .logout-btn:hover {
  background: #e60000 !important;
}

.navbar-toggle .icon-bar {
  background-color: #fff;
}

@media (max-width: 768px) {
  .custom-navbar .nav {
    flex-direction: column;
    width: 100%;
  }

  .custom-navbar .nav > li {
    margin-left: 0;
    margin-top: 5px;
  }
}
.custom-navbar .dropdown > a {
  color: #e4e4e4 !important;       
  background: transparent;        
  padding: 8px 12px;
  border-radius: 6px;
  transition: 0.3s ease;
}

.custom-navbar .dropdown > a:hover,
.custom-navbar .dropdown.open > a { 
  background: rgba(255, 255, 255, 0.12);
  color: #ffffff !important;
}

.custom-navbar .dropdown-menu > li > a {
  color: #e0e0e0 !important;      
  background: transparent;          
}

.custom-navbar .dropdown-menu > li > a:hover {
  background: rgba(255, 255, 255, 0.12);
  color: #ffffff !important;
}

.custom-navbar .dropdown:hover > a {
  color: #e4e4e4 !important;      
  background: transparent;        
}


  </style>
</head>
<body>
  <nav class="custom-navbar">
  <div class="container">
    <a href="index.php" class="navbar-brand">Competative Hub</a>

    <button class="navbar-toggle" data-toggle="collapse" data-target="#cl1">
      <span class="icon-bar"></span>
      <span class="icon-bar"></span>
      <span class="icon-bar"></span>
    </button>

    <div class="collapse navbar-collapse" id="cl1">
      <ul class="nav navbar-nav navbar-right">
        <li><a href="exam_details.php">Upload Upcoming Exams</a></li>
        <li><a href="latest_course_march5.php">View Training Center</a></li>
        <li><a href="create_sub_admin.php">Create Sub Admin</a></li>
        <li><a href="admin_view_highest_score.php">View Top Scorers</a></li>

        <li class="dropdown">
          <a href="#" data-toggle="dropdown">View Registered <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="view_trainingcenter.php">Training Center</a></li>
            <li><a href="registration_details.php">Users</a></li>
          </ul>
        </li>

        <li><a href="logout.php" class="logout-btn">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

</body>
</html>