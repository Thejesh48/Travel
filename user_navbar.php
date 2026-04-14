<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Navbar</title>
    <style>
        /* Navbar container */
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


/* Brand styling */
.custom-navbar .navbar-brand {
    color: #ffffff !important;
    font-size: 22px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* Menu items */
.custom-navbar .nav {
    display: flex;
    align-items: center;
    list-style: none;
    margin: 0;
    padding-left: 0;
}

.custom-navbar .nav > li {
    margin-left: 20px;
}

.custom-navbar .nav > li > a {
    color: #e4e4e4 !important;
    padding: 8px 15px;
    border-radius: 6px;
    transition: 0.3s ease;
    font-weight: 500;
}

/* Hover effect */
.custom-navbar .nav > li > a:hover,
.custom-navbar .nav > li.active > a {
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff !important;
}

/* Logout button */
.custom-navbar .logout-btn {
    background: #ff4d4d;
    color: #fff !important;
    border-radius: 6px;
    padding: 6px 12px;
}

.custom-navbar .logout-btn:hover {
    background: #e60000 !important;
}

/* Mobile toggle */
.navbar-toggle .icon-bar {
    background-color: #fff;
}

/* Responsive */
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

    </style>
</head>
<body>
    <nav class="custom-navbar navbar-fixed-top">
    <div class="container">
        <!-- Brand -->
        <a href="index.php" class="navbar-brand">Competative Hub</a>

        <!-- Mobile toggle -->
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#cl1">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="cl1">
            <ul class="nav navbar-nav navbar-right">
                <li class="active"><a href="userhome.php">Home</a></li>
                <li><a href="userprofile.php">View Profile</a></li>
                <li><a href="update_score.php">Update Score</a></li>
                <li><a href="upload_studymaterials.php">Upload Study Material</a></li>
                <li><a href="logout.php" class="logout-btn">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

</body>
</html>