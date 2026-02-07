<?php
session_start();
if (!isset($_SESSION['master_admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Master Admin Dashboard - Complaint HUB</title>
    <link rel="stylesheet" href="css/styles.css"> <!-- Keep your existing styles if needed -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f4f8;
            color: #333;
            text-align: center;
        }

        header {
            background-color: #002147;
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 1.5rem;
        }

        header .btn {
            background-color: red;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            transition: 0.3s ease-in-out;
        }

        header .btn:hover {
            background-color: #ffcc00;
            color: white;
        }

        .form-container {
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            max-width: 500px;
        }

        .form-container h2  {
            margin-bottom: 20px;
            color: #002147;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        ul li {
            margin: 15px 0;
        }

        ul li a {
            display: inline-block;
            padding: 12px 25px;
            background-color: #002147;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.3s ease-in-out;
        }

        ul li a:hover {
            background-color: #ffcc00;
            color: #002147;
        }

        footer {
            margin-top: 40px;
            background-color: #002147;
            color: white;
            padding: 15px;
            font-size: 0.9rem;
        }
/*
   .submenu-parent {
    position: relative;
}

.submenu {
    display: none;
    list-style: none;
    margin: 10px 0 0;
    padding-left: 0;
}

.submenu li {
    margin: 8px 0 0 20px;
}

.submenu li a {
    background-color: #004080;
    color: white;
    display: block;
    padding: 10px 20px;
    border-radius: 6px;
    text-align: left;
    transition: 0.3s ease-in-out;
}

.submenu li a:hover {
    background-color: #ffcc00;
    color: #002147;
}
*/
        @media (max-width: 600px) {
    header {
        flex-direction: column;
        align-items: flex-start;
    }

    .form-container {
        width: 90%;
    }

    ul li a {
        width: 100%;
        box-sizing: border-box;
    }
}


    </style> 
</head>
<body>
<header>
  <div class="welcome">
    <span class="hamburger" onclick="toggleMenu()">☰</span>
    <h1 style="margin: 0;">Welcome, <?= htmlspecialchars($_SESSION['master_admin_name']) ?></h1>
  </div>
  <a href="admin_login.php" class="btn">Logout</a>
</header>

<!-- Sidebar Menu -->
<div id="sidebar" class="sidebar">
  <section class="form-container">
    <h2 style="color: #fff;">Department Admins Management</h2>
    <ul>
      <li><a href="view_feedbacks.php">📋 View Feedbacks</a></li>
      <li><a href="view_admins.php">📋 View All Admins</a></li>
      <li><a href="create_admin.php">➕ Add New Department Admin</a></li>
      <li><a href="police_reportt.php">🚓 View Police Department Report</a></li>
      <li><a href="wapda_reportt.php">💡 View WAPDA Department Report</a></li>
      <li><a href="municipal_reportt.php">🏙️ View Municipal Department Report</a></li>
    </ul>
  </section>
</div>

<footer>
    <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
</footer>
<script>
function toggleSubmenu() {
    const submenu = document.getElementById("report-submenu");
    submenu.style.display = submenu.style.display === "none" ? "block" : "none";
}
</script>

</body>
</html>
