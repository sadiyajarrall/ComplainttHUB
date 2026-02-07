<?php
session_start();
if (!isset($_SESSION['master_admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require 'db.php'; // Database connection
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Department Admins - Complaint HUB</title>
<!--    <link rel="stylesheet" href="css/styles.css">-->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f4f8;
            color: #333;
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
            font-size: 2.5rem;
            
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
      .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #004080;
            color: white;
            padding: 10px 20px;
            position: relative;
        }

     
        .hamburger {
            font-size: 24px;
            cursor: pointer;
        }

        .menu {
            display: none;
            position: absolute;
            top: 53px;
            left: 10px;
            background-color: #ffffff;
            color: #000;
            border: 1px solid #ccc;
            width: 200px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .menu a {
            display: block;
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-decoration: none;
            color: #333;
        }

        .menu a:hover {
       background-color: #ffcc00;
            color: #002147;
        }
.menu {
    display: none;
    flex-direction: column;
    background-color: white;
    border: 1px solid #ccc;
    
    padding: 10px;
    position: absolute;
    top: 70px; /* adjust as needed */
    right: 10px; /* adjust as needed */
    z-index: 999;
}

.menu a {
    padding: 8px 12px;
    text-decoration: none;
    color: #333;
}

.menu a:hover {
   background-color: #ffcc00;
            color: #002147;
}

.menu.show {
    display: flex;
}
        .btn {
            background-color: #ff3333;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #002147;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #002147;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .action-links a {
            margin: 0 5px;
            text-decoration: none;
            color: #002147;
            font-weight: bold;
        }

        .action-links a:hover {
            color: red;
        }

        .message {
            color: green;
            text-align: center;
            margin-bottom: 15px;
        }
         .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
              background-color: #ffcc00;
            color: #002147;
             border-radius: 50px;
             font-weight: bold;
             padding: 5px;
        }
      footer {
      background-color: #1c2331;
      color: #ccc;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      margin-top: 50px;
    }
    </style>
</head>
<body>
<!-- Header -->
<header>
    <span class="hamburger" onclick="toggleMenu()">☰</span>
      <!-- Hamburger Dropdown Menu -->
    <div id="menu" class="menu">
        <a href="master_dashboard.php">📋 View Feedbacks</a>
        <a href="view_admins.php">📋 View All Admins</a>
        <a href="create_admin.php">➕ Add New Department Admin</a>
        <a href="police_reportt.php">🚓 View Police Department Report</a>
        <a href="wapda_reportt.php">💡 View WAPDA Department Report</a>
        <a href="municipal_reportt.php">🏙️ View Municipal Department Report</a>
    </div>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['master_admin_name']) ?></h1>
    <a href="admin_login.php" class="btn">Logout</a>
</header>


<div class="container">
    <h2>All Department Admins</h2>

    <?php if (isset($_GET['msg'])): ?>
        <p class="message"><?= htmlspecialchars($_GET['msg']) ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php
        // Auto-inactivate admins inactive for 14+ days
mysqli_query($conn, "
    UPDATE department_admins
    SET status = 'Inactive'
    WHERE last_login IS NOT NULL
      AND status = 'Active'
      AND last_login < NOW() - INTERVAL 1 DAY
");

        $result = mysqli_query($conn, "SELECT * FROM department_admins");
        while ($admin = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$admin['id']}</td>";
            echo "<td>{$admin['full_name']}</td>";
            echo "<td>{$admin['email']}</td>";
            echo "<td>{$admin['department']}</td>";
            echo "<td>{$admin['status']}</td>";
            echo "<td class='action-links'>
                     
                    <a href='delete_admin.php?id={$admin['id']}' onclick=\"return confirm('Are you sure you want to delete this admin?');\">Delete</a>
                </td>";
            echo "</tr>";
        }
        ?>
    </table>
      <a class="back-link" href="master_dashboard.php">← Back to Dashboard</a>
</div>

<footer>
    <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
</footer>
<script>
function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.classList.toggle("show"); // Add or remove the 'show' class
}
</script>
</body>
</html>
