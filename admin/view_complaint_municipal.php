<?php
session_start();
if (!isset($_SESSION['department_admin_id']) || $_SESSION['department_name'] !== 'municipal') {
    header("Location: subadmin_login.php");
    exit();
}

include("db.php");

if (!isset($_GET['id'])) {
    die("Complaint ID not provided.");
}

$complaint_id = intval($_GET['id']);
//$query = "
//SELECT c.*, u.email, u.phone_number 
//FROM complaints c
//JOIN users u ON c.user_id = u.id
//WHERE c.id = $complaint_id AND c.department = 'municipal'
//";

$query = "
SELECT c.*, u.full_name, u.cnic, u.email, u.phone_number 
FROM complaints c
JOIN users u ON c.user_id = u.id
WHERE c.id = $complaint_id AND c.department = 'municipal'
";

$result = mysqli_query($conn, $query);
if (!$result || mysqli_num_rows($result) === 0) {
    die("Complaint not found.");
}

$complaint = mysqli_fetch_assoc($result);

function hasValidCoords($lat, $lng) {
    return isset($lat, $lng) && is_numeric($lat) && is_numeric($lng) && $lat != 0 && $lng != 0;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Municipal Complaint Details</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 850px;
            margin: 60px auto;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #002147;
            font-size: 28px;
            margin-bottom: 30px;
        }
        .details {
            margin-top: 20px;
            padding: 10px 0;
        }
        .details p {
            margin: 12px 0;
            font-size: 16px;
            line-height: 1.7;
            border-bottom: 1px solid #e6e6e6;
            padding-bottom: 8px;
        }
        .label {
            font-weight: 600;
            color: #002147;
            display: inline-block;
            min-width: 160px;
        }
        .actions {
            margin-top: 40px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .btn, .back-btn {
            padding: 12px 26px;
            font-size: 15px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn {
            background-color: #ffcc00;
            color: #002147;
        }
        .btn:hover {
            background-color: #002147;
            color: #ffffff;
        }
        .back-btn {
            background-color: #ffffff;
            color: #002147;
            border: 2px solid #002147;
        }
        .back-btn:hover {
            background-color: #002147;
            color: #ffffff;
        }
        #map {
            height: 300px;
            border-radius: 12px;
            margin-top: 30px;
        }
        @media print {
            .actions {
                display: none;
            }
            body {
                background: #fff;
            }
            .container {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 0;
            }
            .details p {
                border-bottom: none;
            }
        }
    </style>
</head>
<body>

<div class="container" id="print-area">
    <h2>Municipal Complaint Details</h2>
    <div class="details">
        <p><span class="label">Complaint ID:</span> <?= $complaint['id'] ?></p>
             <p><span class="label">Full Name:</span> <?= htmlspecialchars($complaint['full_name']) ?></p>

     <p><span class="label">CNIC:</span> <?= htmlspecialchars($complaint['cnic']) ?></p>
        
        <p><span class="label">Phone:</span> <?= htmlspecialchars($complaint['phone_number']) ?></p>
        <p><span class="label">Email:</span> <?= htmlspecialchars($complaint['email']) ?></p>
        <p><span class="label">Issue Type:</span> <?= htmlspecialchars($complaint['complaint_type']) ?></p>
        <p><span class="label">Area:</span> <?= htmlspecialchars($complaint['area']) ?></p>
        <p><span class="label">Latitude:</span> <?= htmlspecialchars($complaint['latitude']) ?></p>
        <p><span class="label">Longitude:</span> <?= htmlspecialchars($complaint['longitude']) ?></p>
        <p><span class="label">Description:</span> <?= nl2br(htmlspecialchars($complaint['description'])) ?></p>
        <p><span class="label">Date Submitted:</span> <?= $complaint['date_submitted'] ?></p>
        <p><span class="label">Status:</span> <?= ucfirst($complaint['status']) ?></p>
    </div>

    <?php if (hasValidCoords($complaint['latitude'], $complaint['longitude'])): ?>
        <h3 style="margin-top: 30px; color: #002147;">Complaint Location</h3>
        <div id="map"></div>
    <?php else: ?>
        <p style="margin-top: 30px;"><strong>Location data not available.</strong></p>
    <?php endif; ?>

    <div class="actions">
        <a href="municipal_dashboard.php" class="back-btn">← Back to Dashboard</a>
        <button class="btn" onclick="window.print()">Print</button>
        <button class="btn" onclick="downloadPDF()">Download as PDF</button>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const lat = <?= json_encode(floatval($complaint['latitude'])) ?>;
    const lng = <?= json_encode(floatval($complaint['longitude'])) ?>;
    let map = null;

    if (!isNaN(lat) && !isNaN(lng) && lat !== 0 && lng !== 0) {
        map = L.map('map').setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map).bindPopup("Complaint Location").openPopup();

        // Ensure map renders correctly after display
        setTimeout(() => {
            map.invalidateSize();
        }, 500);
    }

    window.downloadPDF = async function () {
        const { jsPDF } = window.jspdf;
        const element = document.getElementById('print-area');

        // Wait for map tiles to fully load
        if (map) {
            await new Promise(resolve => {
                const checkTiles = () => {
                    const tiles = document.querySelectorAll("#map img");
                    const allLoaded = Array.from(tiles).every(img => img.complete);
                    if (allLoaded) resolve();
                    else setTimeout(checkTiles, 300);
                };
                checkTiles();
            });
        }

        html2canvas(element, { scale: 2 }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const doc = new jsPDF('p', 'pt', 'a4');
            const imgWidth = 595;
            const imgHeight = canvas.height * imgWidth / canvas.width;

            doc.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
            doc.save("complaint_report.pdf");
        });
    };
});
</script>

</body>
</html>
