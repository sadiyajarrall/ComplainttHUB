<?php
session_start();
if (!isset($_SESSION['master_admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require 'db.php';

$departments = ['police', 'municipal', 'wapda'];

// Default: Fetch 2 latest complaints per department
$complaints = [];
$selected_department = $_GET['department'] ?? null;

if ($selected_department && in_array($selected_department, $departments)) {
    $query = "SELECT complaints.*, users.full_name FROM complaints JOIN users ON complaints.user_id = users.id WHERE complaints.department = '$selected_department' ORDER BY complaints.id DESC";
} else {
    $subqueries = [];
    foreach ($departments as $dept) {
        $subqueries[] = "(SELECT complaints.*, users.full_name FROM complaints JOIN users ON complaints.user_id = users.id WHERE complaints.department = '$dept' ORDER BY complaints.id DESC LIMIT 2)";
    }
    $query = implode(" UNION ", $subqueries);
}

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Error fetching complaints: " . mysqli_error($conn));
}

$complaints = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Feedbacks - Complaint HUB</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fc;
            margin: 0;
            padding: 0;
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

    nav ul {
      list-style: none;
      margin: 10px 0 0;
      padding: 0;
      text-align: center;
    }

    nav ul li {
      display: inline-block;
      margin: 0 12px;
    }

    nav ul li a {
      color: #ccc;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    nav ul li a:hover {
      color: #ffcc00;
    }

        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #002147;
            color: white;
        }
        .btn {
            background: #004080;
            color: white;
            padding: 6px 6px;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn:hover {
            background: #002147;
        }
        form {
            text-align: center;
            margin: 20px 0;
        }
        select, button {
            padding: 6px 10px;
            border-radius: 4px;
            margin-left: 6px;
        }
       footer {
      background-color: #1c2331;
      color: #ccc;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      margin-top: 125px;
    }
    </style>
</head>
<body>

  <!-- Header -->
<header>
    <span class="hamburger" onclick="toggleMenu()">☰</span>
      <!-- Hamburger Dropdown Menu -->
    <div id="menu" class="menu">
        <a href="master_dashboard.php">📋 View Complaints</a>
        <a href="view_admins.php">📋 View All Admins</a>
        <a href="create_admin.php">➕ Add New Department Admin</a>
        <a href="police_reportt.php">🚓 View Police Department Report</a>
        <a href="wapda_reportt.php">💡 View WAPDA Department Report</a>
        <a href="municipal_reportt.php">🏙️ View Municipal Department Report</a>
    </div>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['master_admin_name']) ?></h1>
    <a href="admin_login.php" class="btn">Logout</a>
</header>
<h2 style="text-align:center;">
    Viewing <?= $selected_department ? ucfirst($selected_department) . " Department" : "Latest 2 Complaints Per Department" ?>
</h2>

<style>
    .filter-form {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .filter-form label {
        font-weight: 600;
        margin-right: 5px;
    }

    .filter-form select {
        padding: 5px 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        min-width: 200px;
    }

    .filter-form button {
        padding: 6px 16px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .filter-form button:hover {
        background-color: #0056b3;
    }

    .filter-form a {
        text-decoration: none;
        color: #dc3545;
        font-weight: 500;
        margin-left: 10px;
    }

    .filter-form a:hover {
        text-decoration: underline;
    }
</style>

<form method="GET" class="filter-form">
    <label for="department">Select Department:</label>
    <select name="department" id="department">
        <option value="">-- All Departments (Latest 2 Each) --</option>
        <?php foreach ($departments as $dept): ?>
            <option value="<?= $dept ?>" <?= ($selected_department === $dept) ? 'selected' : '' ?>>
                <?= ucfirst($dept) ?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <button type="submit">View</button>
    
    <?php if ($selected_department): ?>
        <a href="master_dashboard.php">Reset</a>
    <?php endif; ?>
</form>


<table>
    <thead>
        <tr>
            <th>Complaint ID</th>
            <th>Department</th>
            <th>User</th>
            <th>Description</th>
            <th>Discussion</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($complaints)): ?>
        <tr><td colspan="5" style="text-align:center;">No complaints found.</td></tr>
    <?php else: ?>
        <?php foreach ($complaints as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= ucfirst($row['department']) ?></td>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td><a class="btn" href="view_report_chat.php?complaint_id=<?= $row['id'] ?>">View Chat</a></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
    <p>Contact: support@complainthub.com | +92 123 4567890</p>
  </footer>
<script>
function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.classList.toggle("show"); // Add or remove the 'show' class
}
</script>

</body>
</html>

