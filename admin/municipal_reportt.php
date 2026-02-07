<?php
session_start();
if (!isset($_SESSION['master_admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require 'db.php'; // Database connection
?>
<?php
//session_start();
include 'db.php';

// Allow only Municipal admin (you can enable in production)
// if (!isset($_SESSION['username']) || $_SESSION['department'] !== 'Municipal') {
//     header("Location: login.php");
//     exit();
// }

// Filters
$where = "WHERE department = 'Municipal'";
$filterClause = "";
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$type = $_GET['type'] ?? '';

if (!empty($from) && !empty($to)) {
    $where .= " AND date_submitted BETWEEN '$from' AND '$to'";
    $filterClause .= " AND date_submitted BETWEEN '$from' AND '$to'";
}
if (!empty($type)) {
    $where .= " AND complaint_type = '$type'";
    $filterClause .= " AND complaint_type = '$type'";
}

// Fetch complaints
$query = "SELECT complaints.*, users.full_name, users.cnic 
          FROM complaints 
          JOIN users ON complaints.user_id = users.id 
          $where 
          ORDER BY complaints.date_submitted DESC";
$result = mysqli_query($conn, $query);

// Chart data
// Fetch filtered chart data
$chartQuery = "SELECT complaint_type, COUNT(*) as count FROM complaints $where GROUP BY complaint_type";
$chartResult = mysqli_query($conn, $chartQuery);

$chartData = [];
while ($row = mysqli_fetch_assoc($chartResult)) {
    $chartData[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Municipal Reports - Complaint HUB</title>
<!--    <link rel="stylesheet" href="../css/styles.css" />-->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
</head>
<body>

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

<section class="form-container">
    <div class="form-section">
        <h2>Complaint Report of Municipal Department</h2>
        <form method="GET" class="filter-form" autocomplete="off">
            <label>From: <input type="date" name="from" value="<?= htmlspecialchars($from) ?>"></label>
            <label>To: <input type="date" name="to" value="<?= htmlspecialchars($to) ?>"></label>
            <label>Type:
                <select name="type">
                    <option value="">All</option>
                    <option value="Garbage Collection" <?= ($type === 'Garbage Collection') ? 'selected' : '' ?>>Garbage Collection</option>
                    <option value="Sewerage Overflow" <?= ($type === 'Sewerage Overflow') ? 'selected' : '' ?>>Sewerage Overflow</option>
                    <option value="Road Damage" <?= ($type === 'Road Damage') ? 'selected' : '' ?>>Road Damage</option>
                    <option value="Street Light" <?= ($type === 'Street Light') ? 'selected' : '' ?>>Street Light</option>
                    <option value="Others" <?= ($type === 'Others') ? 'selected' : '' ?>>Others</option>
                </select>
            </label>
            <button type="submit">Filter</button>
        </form>

        <div class="buttons">
            <button onclick="window.print()">🖨️ Print</button>
            <button onclick="exportToExcel()">📥 Export Excel</button>
            <button onclick="exportToPDF()">📄 Export PDF</button>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
                <div id="reportContent">
        
        <table id="reportTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>CNIC</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Area</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= htmlspecialchars($row['cnic']) ?></td>
                            <td><?= htmlspecialchars($row['complaint_type']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= htmlspecialchars($row['area']) ?></td>
                            <td><?= ucfirst(htmlspecialchars($row['status'])) ?></td>
                            <td><?= htmlspecialchars($row['date_submitted']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #555; font-weight: 600;">No complaints found for selected criteria.</p>
        <?php endif; ?>
    </div>
        </div>
</section>

<section class="chart-container">
    <h2>Complaint Types Overview</h2>
    <?php if (!empty($chartData)): ?>
        <canvas id="typeChart"></canvas>
    <?php else: ?>
        <p style="text-align:center; color: #777;">No chart data available for selected filters.</p>
    <?php endif; ?>
</section>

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
<script>
function exportToExcel() {
    const table = document.getElementById("reportTable");
    const tableHTML = table.outerHTML.replace(/ /g, '%20');

    const filename = 'municipal_complaint_report.xls';
    const dataType = 'application/vnd.ms-excel';

    // Create a download link
    const downloadLink = document.createElement("a");
    document.body.appendChild(downloadLink);

    // Create a blob for Excel
    const blob = new Blob(['\ufeff', table.outerHTML], { type: dataType });

    const url = URL.createObjectURL(blob);
    downloadLink.href = url;
    downloadLink.download = filename;
    downloadLink.click();

    document.body.removeChild(downloadLink);
}
    
    <?php if (!empty($chartData)): ?>
    const chartData = <?= json_encode($chartData) ?>;
    const labels = chartData.map(item => item.complaint_type);
    const counts = chartData.map(item => item.count);

    const ctx = document.getElementById('typeChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Number of Complaints',
                data: counts,
                backgroundColor: '#002147'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
    <?php endif; ?>

</script>
<script>
function exportToPDF() {
    const element = document.getElementById('reportContent');
    
    if (!element) {
        alert("Report content not found!");
        return;
    }

    const opt = {
        margin:       0.5,
        filename:     'municipal_complaint_report.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };

    html2pdf().set(opt).from(element).save();
}
</script>


</body>
     <style>
        /* Reset & base */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            color: #333;
            margin: 0; padding: 0;
        }
        header {
            background-color: #002147;
            color: #fff;
            padding: 35px 30px;
            box-shadow: 0 3px 5px rgba(0,0,0,0.1);
        }
        header h1 {
            margin: 0;
            font-size: 1.8rem;
            letter-spacing: 1px;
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

   
        .form-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .form-section h2 {
            color: #002147;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.6rem;
            border-bottom: 3px solid #002147;
            padding-bottom: 8px;
        }
        form.filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: center;
            margin-bottom: 25px;
            background: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgb(0 33 71 / 0.15);
        }
        form.filter-form label {
            font-weight: 600;
            color: #002147;
        }
        form.filter-form input[type="date"],
        form.filter-form select {
            margin-left: 8px;
            padding: 7px 10px;
            border: 1.8px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s ease;
            min-width: 140px;
        }
        form.filter-form input[type="date"]:focus,
        form.filter-form select:focus {
            border-color: #002147;
            outline: none;
        }
        form.filter-form button {
            padding: 9px 20px;
            background-color: #002147;
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        form.filter-form button:hover {
            background-color: #ffcc00;
            color: #002147;
        }

        .buttons {
            margin-bottom: 15px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .buttons button {
            padding: 10px 18px;
            border: none;
            background-color: #002147;
            color: white;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: background-color 0.3s ease;
        }
        .buttons button:hover {
            background-color: #ffcc00;
            color: #002147;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgb(0 0 0 / 0.1);
        }
        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: top;
            font-size: 0.95rem;
        }
        th {
            background-color: #002147;
            color: #fff;
            font-weight: 700;
        }
        tbody tr:hover {
            background-color: #f2f9ff;
        }
        td {
            color: #555;
        }

        .chart-container {
            max-width: 700px;
            margin: 40px auto 60px;
            background: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgb(0 0 0 / 0.15);
        }
        .chart-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #002147;
            font-weight: 700;
        }

       footer {
      background-color: #1c2331;
      color: #ccc;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      margin-top: 50px;
    }
        /* Responsive */
        @media (max-width: 768px) {
            form.filter-form {
                flex-direction: column;
                align-items: flex-start;
            }
            .buttons {
                justify-content: center;
            }
            .chart-container {
                width: 95%;
            }
        }
    </style>
</html>
