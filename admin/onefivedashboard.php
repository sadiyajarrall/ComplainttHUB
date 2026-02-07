
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['department_admin_id']) || $_SESSION['department_name'] !== 'onefive') {
    header("Location: subadmin_login.php");
    exit();
}

include("db.php");
$admin_id = $_SESSION['department_admin_id'];

$query = "SELECT complaints.*, users.full_name 
          FROM complaints 
          JOIN users ON complaints.user_id = users.id 
          WHERE complaints.department = 'onefive' 
          ORDER BY complaints.id DESC";

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Error fetching complaints: " . mysqli_error($conn));
}
$complaints = []; // This array will hold complaints for the map
$complaint_query = "SELECT complaints.id, complaints.complaint_type, complaints.area, complaints.description, complaints.latitude, complaints.longitude 
                    FROM complaints 
                    JOIN users ON complaints.user_id = users.id 
                    WHERE complaints.department = 'onefive' 
                      AND complaints.latitude IS NOT NULL 
                      AND complaints.longitude IS NOT NULL";
$complaint_result = mysqli_query($conn, $complaint_query);

if ($complaint_result) {
    while ($c = mysqli_fetch_assoc($complaint_result)) {
        $complaints[] = $c;
    }
}

// Fetch unread message flags per complaint
$unread_map = [];
$unread_result = mysqli_query($conn, "SELECT complaint_id, COUNT(*) AS unread_count FROM complaint_reports WHERE sender_role = 'user' AND complaint_id IN (SELECT id FROM complaints WHERE department_admin_id = '$admin_id') AND is_read = 0 GROUP BY complaint_id");
if ($unread_result) {
    while ($row = mysqli_fetch_assoc($unread_result)) {
        $unread_map[$row['complaint_id']] = $row['unread_count'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Emergency Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        * {
            margin: 0; padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f4f9;
            color: #333;
        }

        header {
            background: #002147;
            padding: 1.2rem 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 1.6rem;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        nav ul li a.active {
            color: #FFD700;
            font-weight: bold;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.95rem;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #002147;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #002147;
            color: white;
            text-align: left;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 1.1rem;
            font-weight: bold;
            text-transform: capitalize;
            display: inline-block;
        }

        .status-badge.pending {
            background: #f8d7da;
            color: #721c24;
        }
        .status-badge.in_progress {
            background: #fff3cd;
            color: #856404;
        }
        .status-badge.resolved {
            background: #d4edda;
            color: #155724;
        }

        select {
            padding: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 0.9rem;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 0.9rem;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-update {
            background-color: #004080;
            color: white;
        }

        .btn-update:hover {
            background-color: #002147;
        }

        .btn-view {
            background-color: #ffcc00;
            color: #002147;
        }

        .btn-view:hover {
            background-color: #e0b800;
        }

        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c0392b;
        }

        .alert {
            background: #d4edda;
            color: #155724;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 6px solid #28a745;
        }

        footer {
            text-align: center;
            padding: 15px;
            background: #002147;
            color: white;
            margin-top: 50px;
            font-size: 0.9rem;
        }
        
        
         h1 {
            background: #002147;
            color: white;
            padding: 20px;
            text-align: center;
        }

        #map {
            height: 500px;
            width: 100%;
            margin: 20px auto;
            border: 2px solid #002147;
            border-radius: 8px;
        }

        .dashboard-container {
            padding: 20px;
        }

        .legend {
            background: white;
            padding: 10px;
            border-radius: 6px;
            box-shadow: 0 0 5px rgba(0,0,0,0.3);
            position: absolute;
            top: 100px;
            right: 30px;
            z-index: 1000;
        }
        .report-btn {
    display: inline-block;
    padding: 15px 20px;
    background-color: #ffcc00;
    color: #002147;
    text-decoration: none;
    font-weight: 600;
    border-radius: 5px;
    font-size: 16px;
    position: relative;
    transition: background-color 0.3s ease;
}
.report-btn:hover {
    background-color: #f1c40f;
    color: #000;
}
.red-dot {
    position: absolute;
    top: -2px;
    right: -2px;
    height: 10px;
    width: 10px;
    background: red;
    border-radius: 50%;
    z-index: 10;
}


        @media (max-width: 768px) {
            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Municipal Admin - Complaint HUB</h1>
    <nav>
        <ul>
            
            <li><a href="municipal_dashboard.php" class="active">Dashboard</a></li>
            <li><a href="#">Reports</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h2>All One Five Complaints</h2>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
        <div class="alert">Complaint status updated successfully!</div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Citizen Name</th>
                <th>Complaint</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                   <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>
                        <span class="status-badge <?= $row['status'] ?>">
                            <?= str_replace('_', ' ', ucfirst($row['status'])) ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="update_status.php" style="display:inline-block;">
                            <input type="hidden" name="complaint_id" value="<?= $row['id'] ?>">
                            <select name="new_status">
                                <option value="pending" <?= $row['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="in_progress" <?= $row['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="resolved" <?= $row['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                            </select>
                            <div class="button-group">
                                <button type="submit" class="btn btn-update">Update</button>
                                <a href="view_complaint_municipal.php?id=<?= $row['id'] ?>" class="btn btn-view">View</a>
                                 <a href="reply_complaint_mun.php?complaint_id=<?= $row['id'] ?>" 
   class="btn btn-delete report-btn" 
   style="background-color:#6c63ff; position: relative;">
    Report
    <?php if (!empty($unread_map[$row['id']])): ?>
        <span class="red-dot"></span>
    <?php endif; ?>
</a>


                            </div>
                        </form>

                 
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No complaints found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<div id="map"></div>
<footer>&copy; 2025 Complaint HUB - Emergency Department</footer>

<script>
    const map = L.map('map').setView([33.1478, 73.7516], 13); // default view

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Complaint data from PHP
    const complaints = <?php echo json_encode($complaints); ?>;

    complaints.forEach(c => {
        const marker = L.circleMarker([c.latitude, c.longitude], {
            radius: 8,
            fillColor: "red",
            color: "#a00",
            weight: 1,
            opacity: 1,
            fillOpacity: 0.8
        }).addTo(map);

        marker.bindPopup(`
            <strong>Type:</strong> ${c.complaint_type}<br>
            <strong>Area:</strong> ${c.area}<br>
            <strong>Description:</strong> ${c.description}
        `);
    });

    if (complaints.length > 0) {
        const bounds = L.latLngBounds(complaints.map(c => [c.latitude, c.longitude]));
        map.fitBounds(bounds);
    }
</script>
    <script>
    const map = L.map('map').setView([33.1478, 73.7516], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Now JSON encode the PHP $complaints array
    const complaints = <?php echo json_encode($complaints); ?>;

    complaints.forEach(c => {
        const lat = parseFloat(c.latitude);
        const lng = parseFloat(c.longitude);

        if (!isNaN(lat) && !isNaN(lng)) {
            const marker = L.circleMarker([lat, lng], {
                radius: 8,
                fillColor: "red",
                color: "#a00",
                weight: 1,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(map);

            marker.bindPopup(`
                <strong>Type:</strong> ${c.complaint_type}<br>
                <strong>Area:</strong> ${c.area}<br>
                <strong>Description:</strong> ${c.description}
            `);
        }
    });

    if (complaints.length > 0) {
        const bounds = L.latLngBounds(complaints.map(c => [parseFloat(c.latitude), parseFloat(c.longitude)]));
        map.fitBounds(bounds);
    }
</script>

</body>
</html>
